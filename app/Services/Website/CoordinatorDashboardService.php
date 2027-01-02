<?php

namespace App\Services\Website;

use App\Models\Coordinator;
use App\Models\TrainingNomination;
use App\Models\TrainingNominee;
use Carbon\CarbonInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/** منطق لوحة المنسق: حساب المؤشرات، تجميع الموظفين عبر الدورات، وتصفية النتائج لكل جهة */
class CoordinatorDashboardService
{
    private const WEEKDAYS = [
        0 => 'الأحد',
        1 => 'الإثنين',
        2 => 'الثلاثاء',
        3 => 'الأربعاء',
        4 => 'الخميس',
        5 => 'الجمعة',
        6 => 'السبت',
    ];

    private const MONTHS = [
        1 => 'يناير',
        2 => 'فبراير',
        3 => 'مارس',
        4 => 'أبريل',
        5 => 'مايو',
        6 => 'يونيو',
        7 => 'يوليو',
        8 => 'أغسطس',
        9 => 'سبتمبر',
        10 => 'أكتوبر',
        11 => 'نوفمبر',
        12 => 'ديسمبر',
    ];

    /** @return array<string, mixed> */
    public function homeData(Coordinator $coordinator, string $search = ''): array
    {
        $nominations = $this->loadNominations($coordinator);
        $employees = $this->aggregateEmployees($nominations);

        $searchTerm = trim($search);
        $filteredCourses = $nominations->filter(function (TrainingNomination $nomination) use ($searchTerm) {
            if ($searchTerm === '') {
                return true;
            }

            return mb_stripos($nomination->course_title, $searchTerm) !== false
                || mb_stripos((string) $nomination->course_date, $searchTerm) !== false;
        });

        $latestCourses = $filteredCourses
            ->take($searchTerm === '' ? 3 : 12)
            ->values()
            ->map(fn (TrainingNomination $n) => $this->formatCourseRow($n))
            ->all();

        return [
            'today_label' => $this->formatArabicDate(now(), true),
            'search' => $searchTerm,
            'kpis' => [
                'total_employees' => $employees->count(),
                'total_courses' => $nominations->count(),
                'upcoming_courses' => $nominations->where('course_status', TrainingNomination::COURSE_UPCOMING)->count(),
                'attendance_rate' => $this->overallAttendanceRate($nominations),
            ],
            'courses' => $latestCourses,
            'has_more_courses' => $nominations->count() > count($latestCourses),
        ];
    }

    /** @return array<string, mixed> */
    public function employeesData(
        Coordinator $coordinator,
        string $search = '',
        string $status = '',
        int $page = 1,
        int $perPage = 10,
        string $path = '/coordinator/employees',
        array $query = [],
    ): array {
        $nominations = $this->loadNominations($coordinator);
        $allEmployees = $this->aggregateEmployees($nominations);

        $kpis = [
            'total_employees' => $allEmployees->count(),
            'completed_training' => $allEmployees->filter(fn (array $e) => $e['has_completed_course'])->count(),
            'certified_employees' => $allEmployees->filter(fn (array $e) => $e['certificates_count'] > 0)->count(),
        ];

        $searchTerm = trim($search);
        $allowedStatuses = [
            TrainingNominee::STATUS_COMPLETED,
            TrainingNominee::STATUS_IN_PROGRESS,
            TrainingNominee::STATUS_NOT_STARTED,
        ];
        $statusFilter = in_array($status, $allowedStatuses, true) ? $status : '';

        $filtered = $allEmployees->filter(function (array $employee) use ($searchTerm, $statusFilter) {
            if ($statusFilter !== '' && $employee['status'] !== $statusFilter) {
                return false;
            }

            if ($searchTerm === '') {
                return true;
            }

            return mb_stripos($employee['full_name'], $searchTerm) !== false
                || mb_stripos($employee['short_name'], $searchTerm) !== false
                || mb_stripos($employee['national_id'], $searchTerm) !== false
                || mb_stripos($employee['email'], $searchTerm) !== false;
        })->values();

        $currentPage = max(1, $page);
        $items = $filtered->forPage($currentPage, $perPage)->values();

        $paginator = new LengthAwarePaginator(
            $items,
            $filtered->count(),
            $perPage,
            $currentPage,
            ['path' => $path, 'query' => array_filter($query, fn ($v) => $v !== null && $v !== '')]
        );

        return [
            'search' => $searchTerm,
            'status' => $statusFilter,
            'kpis' => $kpis,
            'employees' => $paginator,
        ];
    }

    /** @return array<string, mixed>|null */
    public function employeeDetails(Coordinator $coordinator, int $nomineeId): ?array
    {
        $nominations = $this->loadNominations($coordinator);
        $allNominees = $nominations->flatMap(fn (TrainingNomination $n) => $n->nominees->each(fn (TrainingNominee $m) => $m->setRelation('nomination', $n)));

        /** @var TrainingNominee|null $target */
        $target = $allNominees->firstWhere('id', $nomineeId);
        if (! $target) {
            return null;
        }

        $key = $target->employeeKey();
        $enrollments = $allNominees
            ->filter(fn (TrainingNominee $m) => $m->employeeKey() === $key)
            ->sortByDesc(fn (TrainingNominee $m) => optional($m->nomination->course_start_date)->timestamp ?? $m->created_at?->timestamp ?? 0)
            ->values();

        /** @var TrainingNominee $primary */
        $primary = $enrollments->first();

        $courses = $enrollments->map(function (TrainingNominee $m) {
            $total = $m->totalCourseDays();
            $attended = min($m->attended_days, $total);
            $absent = $m->absent_days;

            return [
                'course_title' => $m->nomination->course_title,
                'status' => $m->training_status,
                'status_label' => $this->nomineeStatusLabel($m->training_status),
                'attended_days' => $attended,
                'total_days' => $total,
                'absent_days' => $absent,
                'attendance_label' => $total > 0 ? "{$attended} / {$total} أيام" : '—',
                'absence_label' => $this->formatDaysArabic($absent),
                'is_full_attendance' => $total > 0 && $attended >= $total && $absent === 0,
                'commitment_percent' => $m->commitmentPercent(),
            ];
        })->all();

        $certificates = $enrollments
            ->filter(fn (TrainingNominee $m) => $m->certificate_issued_at !== null)
            ->map(fn (TrainingNominee $m) => [
                'nominee_id' => $m->id,
                'course_title' => $m->nomination->course_title,
                'issued_at_label' => 'صدرت في '.$this->formatArabicDate($m->certificate_issued_at),
                'url' => $m->certificate_url,
            ])
            ->values()
            ->all();

        return [
            'employee' => [
                'id' => $primary->id,
                'full_name' => $primary->fullName(),
                'short_name' => $primary->shortName(),
                'national_id' => $primary->national_id,
                'masked_national_id' => TrainingNominee::maskNationalId($primary->national_id),
                'nationality' => $primary->nationality ?: '—',
                'phone' => $primary->phone,
                'masked_phone' => TrainingNominee::maskPhone($primary->phone),
                'email' => $primary->email,
            ],
            'courses' => $courses,
            'certificates' => $certificates,
        ];
    }

    public function findCoordinatorCertificate(Coordinator $coordinator, int $nomineeId): ?TrainingNominee
    {
        $nominationIds = $coordinator->nominations()->pluck('id');
        if ($nominationIds->isEmpty()) {
            return null;
        }

        return TrainingNominee::with('nomination')
            ->whereIn('training_nomination_id', $nominationIds)
            ->whereKey($nomineeId)
            ->whereNotNull('certificate_issued_at')
            ->first();
    }

    public function formatArabicDate(CarbonInterface $date, bool $withWeekday = false): string
    {
        $month = self::MONTHS[$date->month] ?? (string) $date->month;
        $base = "{$date->day} {$month} {$date->year}";

        if (! $withWeekday) {
            return $base;
        }

        $weekday = self::WEEKDAYS[$date->dayOfWeek] ?? '';

        return "{$weekday}، {$base}";
    }

    public function formatCourseDateRange(TrainingNomination $nomination): string
    {
        if ($nomination->course_start_date && $nomination->course_end_date) {
            $start = $nomination->course_start_date;
            $end = $nomination->course_end_date;

            if ($start->year === $end->year && $start->month === $end->month) {
                $month = self::MONTHS[$end->month] ?? (string) $end->month;

                return "من {$start->day} إلى {$end->day} {$month} {$end->year}";
            }

            return 'من '.$this->formatArabicDate($start).' إلى '.$this->formatArabicDate($end);
        }

        return (string) ($nomination->course_date ?: '—');
    }

    public function courseStatusLabel(string $status): string
    {
        return match ($status) {
            TrainingNomination::COURSE_ONGOING => cms('coordinator.dashboard_home.status_ongoing', 'جارية'),
            TrainingNomination::COURSE_COMPLETED => cms('coordinator.dashboard_home.status_completed', 'مكتملة'),
            default => cms('coordinator.dashboard_home.status_upcoming', 'قادمة'),
        };
    }

    public function nomineeStatusLabel(string $status): string
    {
        return match ($status) {
            TrainingNominee::STATUS_COMPLETED => cms('coordinator.dashboard_employees.status_completed', 'مكتملة'),
            TrainingNominee::STATUS_IN_PROGRESS => cms('coordinator.dashboard_employees.status_in_progress', 'قيد التدريب'),
            default => cms('coordinator.dashboard_employees.status_not_started', 'لم يبدأ'),
        };
    }

    public function formatDaysArabic(int $days): string
    {
        return match ($days) {
            1 => '1 يوم',
            2 => 'يومان',
            default => "{$days} أيام",
        };
    }

    /** @return Collection<int, TrainingNomination> */
    private function loadNominations(Coordinator $coordinator): Collection
    {
        return $coordinator->nominations()
            ->with(['nominees' => fn ($q) => $q->orderBy('id')])
            ->orderByRaw('COALESCE(course_start_date, created_at) DESC')
            ->orderByDesc('id')
            ->get();
    }

    /**
     * @param  Collection<int, TrainingNomination>  $nominations
     * @return Collection<int, array<string, mixed>>
     */
    private function aggregateEmployees(Collection $nominations): Collection
    {
        $rows = $nominations->flatMap(function (TrainingNomination $nomination) {
            return $nomination->nominees->map(function (TrainingNominee $nominee) use ($nomination) {
                $nominee->setRelation('nomination', $nomination);

                return $nominee;
            });
        });

        return $rows
            ->groupBy(fn (TrainingNominee $m) => $m->employeeKey())
            ->map(function (Collection $group) {
                /** @var TrainingNominee $primary */
                $primary = $group->sortBy('id')->first();

                $statuses = $group->pluck('training_status');
                if ($statuses->contains(TrainingNominee::STATUS_IN_PROGRESS)) {
                    $overallStatus = TrainingNominee::STATUS_IN_PROGRESS;
                } elseif ($statuses->contains(TrainingNominee::STATUS_COMPLETED)) {
                    $overallStatus = TrainingNominee::STATUS_COMPLETED;
                } else {
                    $overallStatus = TrainingNominee::STATUS_NOT_STARTED;
                }

                $tracked = $group->filter(fn (TrainingNominee $m) => $m->attended_days > 0 || $m->absent_days > 0);
                $commitment = 0;
                if ($tracked->isNotEmpty()) {
                    $sumAttended = $tracked->sum('attended_days');
                    $sumTotal = $tracked->sum(fn (TrainingNominee $m) => $m->totalCourseDays());
                    $commitment = $sumTotal > 0 ? (int) round(min($sumAttended, $sumTotal) / $sumTotal * 100) : 0;
                }

                return [
                    'id' => $primary->id,
                    'first_id' => $primary->id,
                    'short_name' => $primary->shortName(),
                    'full_name' => $primary->fullName(),
                    'national_id' => (string) $primary->national_id,
                    'masked_national_id' => TrainingNominee::maskNationalId($primary->national_id),
                    'email' => (string) $primary->email,
                    'phone' => (string) $primary->phone,
                    'status' => $overallStatus,
                    'status_label' => $this->nomineeStatusLabel($overallStatus),
                    'commitment_percent' => $commitment,
                    'has_completed_course' => $statuses->contains(TrainingNominee::STATUS_COMPLETED),
                    'certificates_count' => $group->whereNotNull('certificate_issued_at')->count(),
                ];
            })
            ->sortBy('first_id')
            ->values();
    }

    /** @param Collection<int, TrainingNomination> $nominations */
    private function overallAttendanceRate(Collection $nominations): int
    {
        $attended = 0;
        $total = 0;

        foreach ($nominations as $nomination) {
            foreach ($nomination->nominees as $nominee) {
                $nominee->setRelation('nomination', $nomination);
                if ($nominee->attended_days === 0 && $nominee->absent_days === 0) {
                    continue;
                }
                $days = $nominee->totalCourseDays();
                $attended += min($nominee->attended_days, $days);
                $total += $days;
            }
        }

        if ($total <= 0) {
            return 0;
        }

        return (int) round($attended / $total * 100);
    }

    /** @return array<string, mixed> */
    private function formatCourseRow(TrainingNomination $nomination): array
    {
        return [
            'id' => $nomination->id,
            'title' => $nomination->course_title,
            'slug' => $nomination->course_slug,
            'date_label' => $this->formatCourseDateRange($nomination),
            'nominees_count' => $nomination->nominees->count(),
            'status' => $nomination->course_status,
            'status_label' => $this->courseStatusLabel($nomination->course_status),
        ];
    }
}

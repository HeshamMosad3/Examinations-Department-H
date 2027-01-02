<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Coordinator;
use App\Models\TrainingNomination;
use App\Models\TrainingNominee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CoordinatorDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function makeCoordinator(string $email = 'lead@entity.sa', string $name = 'خالد العتيبي'): Coordinator
    {
        return Coordinator::create([
            'name' => $name,
            'email' => $email,
            'password' => 'Secret123',
        ]);
    }

    private function makeNomination(Coordinator $coordinator, array $overrides = []): TrainingNomination
    {
        return TrainingNomination::create(array_merge([
            'entity_name' => 'الهيئة السعودية للمياه',
            'coordinator_name' => $coordinator->name,
            'email' => $coordinator->email,
            'phone' => '+966550001234',
            'logo_path' => 'initiative/logos/logo.png',
            'course_slug' => 'pmp',
            'course_title' => 'إدارة المشاريع الاحترافية PMP',
            'course_date' => 'من 5 إلى 9 يناير 2027',
            'course_start_date' => '2027-01-05',
            'course_end_date' => '2027-01-09',
            'total_days' => 5,
            'entry_method' => 'file',
            'status' => 'approved',
            'course_status' => TrainingNomination::COURSE_UPCOMING,
        ], $overrides));
    }

    private function addNominee(TrainingNomination $nomination, array $overrides = []): TrainingNominee
    {
        return $nomination->nominees()->create(array_merge([
            'first_name' => 'ريم',
            'father_name' => 'محمد',
            'grandfather_name' => 'بن حمد',
            'last_name' => 'القحطاني',
            'national_id' => '1012344217',
            'nationality' => 'سعودية',
            'email' => 'reem@gmail.com',
            'phone' => '545678128',
            'training_status' => TrainingNominee::STATUS_COMPLETED,
            'attended_days' => 5,
            'absent_days' => 0,
            'certificate_issued_at' => '2026-12-20',
        ], $overrides));
    }

    public function test_unauthenticated_trainee_and_admin_cannot_access_coordinator_dashboard(): void
    {
        foreach (['/coordinator/dashboard', '/coordinator/employees', '/coordinator/employees/1', '/coordinator/certificates/1'] as $uri) {
            $this->get($uri)->assertRedirect('/coordinator/login');
            $this->getJson($uri)->assertUnauthorized();
        }

        $trainee = User::create(['name' => 'متدرب', 'email' => 'u@example.test', 'password' => 'Secret123']);
        $this->actingAs($trainee, 'web')->get('/coordinator/dashboard')->assertRedirect('/coordinator/login');

        $admin = Admin::create(['name' => 'أدمن', 'email' => 'a@example.test', 'password' => 'Secret123']);
        $this->actingAs($admin, 'admin')->get('/coordinator/dashboard')->assertRedirect('/coordinator/login');
    }

    public function test_home_renders_kpis_courses_and_supports_course_search(): void
    {
        $coordinator = $this->makeCoordinator();

        $hr = $this->makeNomination($coordinator, [
            'course_slug' => 'cbp-hr',
            'course_title' => 'إدارة الموارد البشرية الحديثة',
            'course_start_date' => '2026-12-13',
            'course_end_date' => '2026-12-17',
            'course_status' => TrainingNomination::COURSE_COMPLETED,
        ]);
        $this->addNominee($hr, ['attended_days' => 5, 'absent_days' => 0]);

        $pmp = $this->makeNomination($coordinator, [
            'course_slug' => 'pmp',
            'course_title' => 'إدارة المشاريع الاحترافية PMP',
            'course_start_date' => '2027-01-05',
            'course_end_date' => '2027-01-09',
            'course_status' => TrainingNomination::COURSE_UPCOMING,
        ]);
        // Same national_id enrolled in second course should not double-count total employees
        $this->addNominee($pmp, ['attended_days' => 0, 'absent_days' => 0, 'training_status' => TrainingNominee::STATUS_NOT_STARTED, 'certificate_issued_at' => null]);
        $this->addNominee($pmp, [
            'first_name' => 'سارة', 'last_name' => 'الغامدي', 'national_id' => '1099998888',
            'email' => 'sara@gmail.com', 'training_status' => TrainingNominee::STATUS_IN_PROGRESS,
            'attended_days' => 3, 'absent_days' => 2, 'certificate_issued_at' => null,
        ]);

        // Another entity's data must never leak into this coordinator's dashboard
        $other = $this->makeCoordinator('other@entity.sa', 'منسق آخر');
        $otherCourse = $this->makeNomination($other, ['course_title' => 'دورة سرية لجهة أخرى']);
        $this->addNominee($otherCourse, ['national_id' => '1088887777', 'email' => 'secret@other.sa']);

        $this->actingAs($coordinator, 'coordinator')
            ->get('/coordinator/dashboard')
            ->assertOk()
            ->assertSee('مرحبًا خالد العتيبي')
            ->assertSee('إدارة المشاريع الاحترافية PMP')
            ->assertSee('إدارة الموارد البشرية الحديثة')
            ->assertSee('قادمة')
            ->assertSee('مكتملة')
            ->assertSee('80%') // (5 + 3) / (5 + 5) = 80%
            ->assertDontSee('دورة سرية لجهة أخرى');

        $this->actingAs($coordinator, 'coordinator')
            ->get('/coordinator/dashboard?q=الموارد')
            ->assertOk()
            ->assertSee('إدارة الموارد البشرية الحديثة')
            ->assertDontSee('إدارة المشاريع الاحترافية PMP');
    }

    public function test_employees_page_lists_filters_searches_and_paginates_entity_employees(): void
    {
        $coordinator = $this->makeCoordinator();
        $course = $this->makeNomination($coordinator, ['course_status' => TrainingNomination::COURSE_COMPLETED]);

        $reem = $this->addNominee($course, [
            'first_name' => 'ريم', 'last_name' => 'القحطاني', 'national_id' => '1012344217',
            'email' => 'reem@gmail.com', 'training_status' => TrainingNominee::STATUS_COMPLETED,
            'attended_days' => 5, 'absent_days' => 0, 'certificate_issued_at' => '2026-12-20',
        ]);
        $this->addNominee($course, [
            'first_name' => 'عبد الله', 'last_name' => 'السبيعي', 'national_id' => '1023454217',
            'email' => 'abdalla@gmail.com', 'training_status' => TrainingNominee::STATUS_IN_PROGRESS,
            'attended_days' => 3, 'absent_days' => 2, 'certificate_issued_at' => null,
        ]);
        $this->addNominee($course, [
            'first_name' => 'محمد', 'last_name' => 'الدوسري', 'national_id' => '1045674217',
            'email' => 'mohamed@gmail.com', 'training_status' => TrainingNominee::STATUS_NOT_STARTED,
            'attended_days' => 0, 'absent_days' => 5, 'certificate_issued_at' => null,
        ]);

        $this->actingAs($coordinator, 'coordinator')
            ->get('/coordinator/employees')
            ->assertOk()
            ->assertSee('قائمة الموظفين')
            ->assertSee('ريم القحطاني')
            ->assertSee('10••••4217')
            ->assertSee('عبد الله السبيعي')
            ->assertSee('محمد الدوسري')
            ->assertSee(route('coordinator.employees.show', $reem->id));

        // Filter by status
        $this->actingAs($coordinator, 'coordinator')
            ->get('/coordinator/employees?status=in_progress')
            ->assertOk()
            ->assertSee('عبد الله السبيعي')
            ->assertDontSee('ريم القحطاني')
            ->assertDontSee('محمد الدوسري');

        // Search by national ID
        $this->actingAs($coordinator, 'coordinator')
            ->get('/coordinator/employees?q=1045674217')
            ->assertOk()
            ->assertSee('محمد الدوسري')
            ->assertDontSee('ريم القحطاني');
    }

    public function test_employee_detail_shows_all_courses_certificates_and_blocks_cross_entity_access(): void
    {
        $coordinator = $this->makeCoordinator();
        $hr = $this->makeNomination($coordinator, [
            'course_title' => 'إدارة الموارد البشرية الحديثة',
            'course_start_date' => '2026-12-13',
            'total_days' => 5,
            'course_status' => TrainingNomination::COURSE_COMPLETED,
        ]);
        $pmp = $this->makeNomination($coordinator, [
            'course_title' => 'إدارة المشاريع الاحترافية PMP',
            'course_start_date' => '2026-12-20',
            'total_days' => 6,
            'course_status' => TrainingNomination::COURSE_COMPLETED,
        ]);

        $reemHr = $this->addNominee($hr, ['attended_days' => 5, 'absent_days' => 0, 'certificate_issued_at' => '2026-12-20']);
        $this->addNominee($pmp, ['attended_days' => 5, 'absent_days' => 1, 'certificate_issued_at' => null]);

        $this->actingAs($coordinator, 'coordinator')
            ->get(route('coordinator.employees.show', $reemHr->id))
            ->assertOk()
            ->assertSee('ريم محمد بن حمد القحطاني')
            ->assertSee('1012344217')
            ->assertSee('سعودية')
            ->assertSee('إدارة الموارد البشرية الحديثة')
            ->assertSee('إدارة المشاريع الاحترافية PMP')
            ->assertSee('5 / 5 أيام')
            ->assertSee('1 يوم')
            ->assertSee('صدرت في 20 ديسمبر 2026')
            ->assertSee('عرض الشهادة');

        // Certificate preview works for certified record
        $this->actingAs($coordinator, 'coordinator')
            ->get(route('coordinator.certificates.show', $reemHr->id))
            ->assertOk()
            ->assertSee('شهادة إتمام برنامج تدريبي')
            ->assertSee('ريم محمد بن حمد القحطاني');

        // Another coordinator gets 404 on foreign employee & certificate
        $other = $this->makeCoordinator('other@entity.sa', 'منسق آخر');
        $this->actingAs($other, 'coordinator')
            ->get(route('coordinator.employees.show', $reemHr->id))
            ->assertNotFound();

        $this->actingAs($other, 'coordinator')
            ->get(route('coordinator.certificates.show', $reemHr->id))
            ->assertNotFound();
    }
}

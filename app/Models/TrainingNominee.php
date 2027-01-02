<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingNominee extends Model
{
    public const STATUS_NOT_STARTED = 'not_started';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'first_name', 'father_name', 'grandfather_name', 'last_name',
        'national_id', 'nationality', 'email', 'phone',
        'training_status', 'attended_days', 'absent_days',
        'certificate_issued_at', 'certificate_url',
    ];

    protected $casts = [
        'attended_days' => 'integer',
        'absent_days' => 'integer',
        'certificate_issued_at' => 'date',
    ];

    public function nomination(): BelongsTo
    {
        return $this->belongsTo(TrainingNomination::class, 'training_nomination_id');
    }

    public function fullName(): string
    {
        return implode(' ', array_filter([
            trim((string) $this->first_name),
            trim((string) $this->father_name),
            trim((string) $this->grandfather_name),
            trim((string) $this->last_name),
        ], fn (string $part) => $part !== ''));
    }

    public function shortName(): string
    {
        $parts = array_filter([
            trim((string) $this->first_name),
            trim((string) $this->last_name),
        ], fn (string $part) => $part !== '');

        return $parts ? implode(' ', $parts) : $this->fullName();
    }

    public function employeeKey(): string
    {
        $id = preg_replace('/\s+/', '', (string) $this->national_id);
        if ($id !== '') {
            return 'id:'.$id;
        }

        $email = mb_strtolower(trim((string) $this->email));

        return $email !== '' ? 'email:'.$email : 'row:'.$this->id;
    }

    public static function maskNationalId(?string $nationalId): string
    {
        $clean = trim((string) $nationalId);
        $len = mb_strlen($clean);
        if ($len <= 4) {
            return $clean !== '' ? $clean : '—';
        }
        if ($len <= 6) {
            return mb_substr($clean, 0, 2).'••••';
        }

        return mb_substr($clean, 0, 2).'••••'.mb_substr($clean, -4);
    }

    public static function maskPhone(?string $phone): string
    {
        $clean = preg_replace('/^\+?966|^0/', '', trim((string) $phone)) ?? '';
        $len = mb_strlen($clean);
        if ($len <= 4) {
            return $clean !== '' ? $clean : '—';
        }

        return mb_substr($clean, 0, 1).'•••••'.mb_substr($clean, -3);
    }

    public function totalCourseDays(): int
    {
        $courseDays = (int) ($this->nomination->total_days ?? 0);
        $recorded = $this->attended_days + $this->absent_days;

        return max($courseDays, $recorded);
    }

    public function commitmentPercent(): int
    {
        $total = $this->totalCourseDays();
        if ($total <= 0) {
            return 0;
        }

        return (int) round(min($this->attended_days, $total) / $total * 100);
    }
}

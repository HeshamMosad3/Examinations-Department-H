<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** ترشيح جهة لموظفيها في دورة (صفحة مبادرة التدريب للجميع) */
class TrainingNomination extends Model
{
    public const COURSE_UPCOMING = 'upcoming';

    public const COURSE_ONGOING = 'ongoing';

    public const COURSE_COMPLETED = 'completed';

    protected $fillable = [
        'entity_name', 'coordinator_name', 'email', 'phone', 'logo_path',
        'course_slug', 'course_title', 'course_date',
        'course_start_date', 'course_end_date', 'total_days',
        'entry_method', 'status', 'course_status',
    ];

    protected $casts = [
        'course_start_date' => 'date',
        'course_end_date' => 'date',
        'total_days' => 'integer',
    ];

    public function nominees(): HasMany
    {
        return $this->hasMany(TrainingNominee::class);
    }

    /** @param Builder<self> $query */
    public function scopeForCoordinator(Builder $query, Coordinator $coordinator): Builder
    {
        return $query->whereRaw('LOWER(email) = ?', [mb_strtolower(trim($coordinator->email))]);
    }
}

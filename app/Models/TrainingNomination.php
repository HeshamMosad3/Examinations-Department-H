<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** ترشيح جهة لموظفيها في دورة (صفحة مبادرة التدريب للجميع) */
class TrainingNomination extends Model
{
    protected $fillable = [
        'entity_name', 'coordinator_name', 'email', 'phone', 'logo_path',
        'course_slug', 'course_title', 'course_date', 'entry_method',
    ];

    public function nominees(): HasMany
    {
        return $this->hasMany(TrainingNominee::class);
    }
}

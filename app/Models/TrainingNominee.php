<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingNominee extends Model
{
    protected $fillable = [
        'first_name', 'father_name', 'grandfather_name', 'last_name',
        'national_id', 'nationality', 'email', 'phone',
    ];

    public function nomination(): BelongsTo
    {
        return $this->belongsTo(TrainingNomination::class, 'training_nomination_id');
    }
}

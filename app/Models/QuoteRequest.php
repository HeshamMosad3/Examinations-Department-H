<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** طلب عرض سعر لجهة (نافذة «اطلب عرض سعر لجهتك») */
class QuoteRequest extends Model
{
    protected $fillable = [
        'name', 'job_title', 'company', 'field', 'phone', 'trainees_count',
        'course_slug', 'course_title', 'expected_date', 'method', 'city', 'notes',
    ];

    protected $casts = [
        'expected_date' => 'date',
        'trainees_count' => 'integer',
    ];
}

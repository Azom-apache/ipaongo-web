<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    protected $fillable = [
        'title',
        'organization',
        'job_type',
        'vacancy',
        'location',
        'salary',
        'age_requirement',
        'about',
        'responsibilities',
        'qualifications',
        'offers',
        'apply_email',
        'apply_subject',
        'deadline',
        'image',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'deadline' => 'date',
        'status' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Split a newline-separated text field into a clean list of items.
     */
    public function listOf(string $field): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->{$field}))));
    }
}

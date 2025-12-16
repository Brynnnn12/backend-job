<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    /** @use HasFactory<\Database\Factories\VacancyFactory> */
    use HasFactory;

    protected $fillable = [
        'company_id',
        'title',
        'job_type',
        'location',
        'is_remote',
        'salary_min',
        'salary_max',
        'is_salary_visible',
        'min_experience',
        'quota',
        'description',
        'expired_at',
    ];

    protected $casts = [
        'is_remote' => 'boolean',
        'is_salary_visible' => 'boolean',
        'expired_at' => 'date',
        'salary_min' => 'integer',
        'salary_max' => 'integer',
        'quota' => 'integer',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Scope untuk filter berdasarkan search
     */
    public function scopeSearch($query, string $search)
    {
        return $query->where('title', 'like', "%{$search}%");
    }

    /**
     * Scope untuk filter berdasarkan job_type
     */
    public function scopeByJobType($query, string $jobType)
    {
        return $query->where('job_type', $jobType);
    }

    /**
     * Scope untuk filter berdasarkan location
     */
    public function scopeByLocation($query, string $location)
    {
        return $query->where('location', 'like', "%{$location}%");
    }

    /**
     * Scope untuk filter berdasarkan is_remote
     */
    public function scopeByRemote($query, bool $isRemote)
    {
        return $query->where('is_remote', $isRemote);
    }

    /**
     * Scope untuk filter vacancies yang masih aktif (belum expired)
     */
    public function scopeActive($query)
    {
        return $query->where('expired_at', '>', now());
    }
}

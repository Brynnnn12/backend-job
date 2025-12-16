<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Company extends Model
{
    /** @use HasFactory<\Database\Factories\CompanyFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'sector',
        'size',
        'website',
        'logo',
        'about',
        'user_id',
    ];

    /**
     * Get the user that owns the company.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ACCESSORS

    /**
     * Get the full logo URL
     */
    public function getLogoUrlAttribute()
    {
        if (!$this->logo) {
            return null;
        }
        return url(Storage::url($this->logo));
    }

    /**
     * Get formatted company size
     */
    public function getFormattedSizeAttribute()
    {
        return match ($this->size) {
            '1-10' => '1-10 Karyawan',
            '11-50' => '11-50 Karyawan',
            '51-100' => '51-100 Karyawan',
            '101-500' => '101-500 Karyawan',
            '501-1000' => '501-1000 Karyawan',
            '1000+' => 'Lebih dari 1000 Karyawan',
            default => $this->size
        };
    }

    /**
     * Get full website URL
     */
    public function getWebsiteUrlAttribute()
    {
        if ($this->website && !str_starts_with($this->website, 'http')) {
            return 'https://' . $this->website;
        }
        return $this->website;
    }

    // MUTATORS

    /**
     * Set website with proper URL format
     */
    public function setWebsiteAttribute($value)
    {
        if ($value && !str_starts_with($value, 'http')) {
            $value = 'https://' . $value;
        }
        $this->attributes['website'] = $value;
    }

    /**
     * Set logo path (remove storage/ prefix if exists)
     */
    public function setLogoAttribute($value)
    {
        if ($value && str_starts_with($value, 'storage/')) {
            $value = str_replace('storage/', '', $value);
        }
        $this->attributes['logo'] = $value;
    }

    // SCOPES

    /**
     * Scope to filter companies by sector
     */
    public function scopeBySector($query, $sector)
    {
        return $query->where('sector', $sector);
    }

    /**
     * Scope to filter companies by size
     */
    public function scopeBySize($query, $size)
    {
        return $query->where('size', $size);
    }

    /**
     * Scope to search companies by name or sector
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('sector', 'like', "%{$search}%");
        });
    }

    /**     * Scope to get companies with complete profiles
     */
    public function scopeCompleteProfile($query)
    {
        return $query->whereNotNull('sector')
            ->whereNotNull('size')
            ->whereNotNull('website')
            ->whereNotNull('logo')
            ->whereNotNull('about');
    }
}

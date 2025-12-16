<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VacancyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'job_type' => $this->job_type,

            // 1. LOGIC REMOTE & LOKASI
            // Kita gabungkan biar FE tinggal tampilkan
            'location' => $this->location,
            'is_remote' => $this->is_remote,
            'location_display' => $this->is_remote
                ? 'Remote (' . $this->location . ')'
                : $this->location,

            // 2. LOGIC GAJI (BEST PRACTICE)
            // Kirim angka mentah CUMA jika visible (buat kalkulasi di FE jika perlu)
            'salary_min' => $this->when($this->is_salary_visible, $this->salary_min),
            'salary_max' => $this->when($this->is_salary_visible, $this->salary_max),

            'is_salary_visible' => $this->is_salary_visible,

            // Helper string biar FE gak pusing format Rupiah
            'salary_display' => $this->is_salary_visible
                ? 'IDR ' . number_format($this->salary_min, 0, ',', '.') . ' - ' . number_format($this->salary_max, 0, ',', '.')
                : 'Gaji Dirahasiakan',

            'min_experience' => $this->min_experience,
            'quota' => $this->quota,
            'description' => $this->description,

            // 3. LOGIC TANGGAL
            'expired_at' => $this->expired_at->format('Y-m-d'), // Format standar ISO
            'posted_at' => $this->created_at->diffForHumans(), // e.g., "2 hours ago"

            // 4. LOGIC COMPANY
            'company' => $this->whenLoaded('company', function () {
                return [
                    'id' => $this->company->id, // Penting buat link ke detail company
                    'name' => $this->company->name,
                    'sector' => $this->company->sector,
                    'logo' => $this->company->logo ? url('storage/logos/' . $this->company->logo) : null,
                ];
            }),
        ];
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VacancySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create vacancies for existing companies
        $companies = \App\Models\Company::all();

        if ($companies->isNotEmpty()) {
            // Create specific vacancies for Dicoding
            $dicoding = $companies->where('name', 'Dicoding Academy')->first();
            if ($dicoding) {
                \App\Models\Vacancy::factory()->create([
                    'company_id' => $dicoding->id,
                    'title' => 'Senior Backend Developer',
                    'job_type' => 'Full-time',
                    'location' => 'Jakarta',
                    'is_remote' => false,
                    'salary_min' => 15000000,
                    'salary_max' => 25000000,
                    'is_salary_visible' => true,
                    'min_experience' => 3,
                    'quota' => 2,
                    'description' => 'Kami mencari Senior Backend Developer yang berpengalaman dalam pengembangan aplikasi web menggunakan Laravel dan Node.js. Bertanggung jawab atas desain dan implementasi API yang scalable.',
                    'expired_at' => now()->addDays(30),
                ]);

                \App\Models\Vacancy::factory()->create([
                    'company_id' => $dicoding->id,
                    'title' => 'UI/UX Designer',
                    'job_type' => 'Full-time',
                    'location' => 'Jakarta',
                    'is_remote' => true,
                    'salary_min' => 8000000,
                    'salary_max' => 15000000,
                    'is_salary_visible' => true,
                    'min_experience' => 2,
                    'quota' => 1,
                    'description' => 'Bergabunglah dengan tim design kami untuk menciptakan pengalaman pengguna yang luar biasa. Kami mencari designer yang kreatif dan memiliki portfolio yang solid.',
                    'expired_at' => now()->addDays(45),
                ]);
            }

            // Create random vacancies for all companies
            foreach ($companies as $company) {
                \App\Models\Vacancy::factory(rand(1, 3))->create([
                    'company_id' => $company->id,
                ]);
            }
        }
    }
}

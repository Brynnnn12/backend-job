<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $recruiter = \App\Models\User::where('email', 'recruiter@dicoding.com')->first();

        if ($recruiter) {
            \App\Models\Company::factory()->create([
                'user_id' => $recruiter->id,
                'name' => 'Dicoding Academy',
                'address' => 'Jl. Teknologi No. 1, Jakarta',
                'sector' => 'Technology',
                'size' => '101-500',
                'website' => 'https://www.dicoding.com',
                'about' => 'Dicoding adalah platform edukasi teknologi terdepan di Indonesia yang membantu developer meningkatkan skill melalui kursus online.',
            ]);

            \App\Models\Company::factory()->create([
                'user_id' => $recruiter->id,
                'name' => 'Tech Startup Indonesia',
                'address' => 'Jl. Startup No. 5, Bandung',
                'sector' => 'Technology',
                'size' => '11-50',
                'website' => 'https://www.techstartup.id',
                'about' => 'Startup teknologi yang fokus pada pengembangan aplikasi mobile dan web untuk pasar Indonesia.',
            ]);
        }

        // Create additional random companies
        \App\Models\Company::factory(5)->create();
    }
}

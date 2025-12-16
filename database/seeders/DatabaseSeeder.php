<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call RoleSeeder
        $this->call(RoleSeeder::class);

        // Create users with roles
        $recruiter = User::factory()->create([
            'name' => 'Recruiter Dicoding',
            'email' => 'recruiter@dicoding.com'
        ]);
        $recruiter->assignRole('recruiter');

        $seeker = User::factory()->create([
            'name' => 'Job Seeker',
            'email' => 'seeker@dicoding.com'
        ]);
        $seeker->assignRole('seeker');

        // Seed companies and vacancies
        $this->call([
            CompanySeeder::class,
            VacancySeeder::class,
        ]);
    }
}

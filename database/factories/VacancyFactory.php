<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vacancy>
 */
class VacancyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company_id' => \App\Models\Company::factory(),
            'title' => $this->faker->jobTitle(),
            'job_type' => $this->faker->randomElement([
                'Full-time',
                'Part-time',
                'Contract',
                'Internship',
                'Freelance'
            ]),
            'location' => $this->faker->city(),
            'is_remote' => $this->faker->boolean(30), // 30% chance of being remote
            'salary_min' => $this->faker->numberBetween(3000000, 10000000),
            'salary_max' => $this->faker->numberBetween(10000000, 50000000),
            'is_salary_visible' => $this->faker->boolean(80), // 80% chance salary is visible
            'min_experience' => $this->faker->numberBetween(0, 10),
            'quota' => $this->faker->numberBetween(1, 20),
            'description' => $this->faker->paragraphs(3, true),
            'expired_at' => $this->faker->dateTimeBetween('now', '+3 months'),
        ];
    }
}

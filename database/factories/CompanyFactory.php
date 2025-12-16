<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Company>
 */
class CompanyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'name' => $this->faker->company(),
            'address' => $this->faker->address(),
            'sector' => $this->faker->randomElement([
                'Technology',
                'Finance',
                'Healthcare',
                'Education',
                'Manufacturing'
            ]),
            'size' => $this->faker->randomElement([
                '1-10',
                '11-50',
                '51-100',
                '101-500',
                '501-1000',
                '1000+'
            ]),
            'website' => $this->faker->url(),
            'logo' => 'logos/' . $this->faker->uuid() . '.png',
            'about' => $this->faker->paragraph(),
        ];
    }
}

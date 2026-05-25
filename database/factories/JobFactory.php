<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class JobFactory extends Factory
{
    public function definition(): array
    {
        $faker = \Faker\Factory::create('fr_FR');

        return [
            'title' => $faker->jobTitle(),
            'is_active' => $faker->boolean(),
            'description' => $faker->text(200),
            'department_id' => \App\Models\Department::factory(),
            'status' => $faker->randomElement(['open', 'closed']),
            'vacancies' => $faker->numberBetween(1, 10),
        ];
    }
}

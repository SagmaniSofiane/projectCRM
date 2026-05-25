<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class InterviewFactory extends Factory
{
    public function definition(): array
    {
        $faker = \Faker\Factory::create('fr_FR');

        return [
            'candidate_name' => $faker->name(),
            'position' => $faker->jobTitle(),
            'employee_id' => $faker->numberBetween(1, 50),
            'scheduled_at' => $faker->dateTimeBetween('now', '+1 month'),
            'status' => $faker->randomElement(['scheduled', 'completed', 'cancelled']),
            'notes' => $faker->text(200),
            'decision' => $faker->randomElement(['accepted', 'rejected', 'pending']),
            'rating' => $faker->numberBetween(1, 5),
        ];
    }
}

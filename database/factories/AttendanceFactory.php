<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AttendanceFactory extends Factory
{
    public function definition(): array
    {
        $faker = \Faker\Factory::create('fr_FR');

        return [
            'employee_id' => $faker->numberBetween(1, 50),
            'date' => $faker->dateTimeBetween('-1 year', 'now'),
            'status' => $faker->randomElement(['present', 'absent', 'late']),
            'note' => $faker->sentence(),
        ];
    }
}

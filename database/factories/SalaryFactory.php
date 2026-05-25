<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SalaryFactory extends Factory
{
    public function definition(): array
    {
        $faker = \Faker\Factory::create('fr_FR');

        return [
            'employee_id' => $faker->numberBetween(1, 50),
            'amount' => $faker->randomFloat(2, 3000, 10000), // salaire en MAD
            'effective_date' => $faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
}

<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        $faker = \Faker\Factory::create('fr_FR'); // 🇲🇦 maroc en français

        return [
            'prenom' => $faker->firstName(),
            'nom' => $faker->lastName(),
            'email' => $faker->unique()->safeEmail(),
            'address' => $faker->address(),
            'cin' => $faker->unique()->numerify('CIN-######'),
            'age' => $faker->numberBetween(18, 65),
            'phone' => $faker->phoneNumber(),
            'department_id' => null,
            'position' => $faker->jobTitle(),
            "date_d'embauche"=> $faker->date(),
        ];
    }
}

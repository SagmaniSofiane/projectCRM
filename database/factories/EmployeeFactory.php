<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'prenom' => $this->faker->firstName(),
            'nom' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'address' => $this->faker->address(),
            'cin' => $this->faker->unique()->numerify('CIN-######'),
            'age' => $this->faker->numberBetween(18, 65),
            'phone' => $this->faker->phoneNumber(),
            'department_id' => null,
            'position' => $this->faker->word(),
           "date_d'embauche"=> $this->faker->date(),
        ];
    }
}

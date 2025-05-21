<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Salary>
 */
class SalaryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employee_id' => $this->faker->numberBetween(1, 100),
            'amount' => $this->faker->randomFloat(2, 30000, 100000),
            'effective_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
}

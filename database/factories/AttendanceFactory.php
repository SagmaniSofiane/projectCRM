<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attendance>
 */
class AttendanceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
               "employee_id" => $this->faker->numberBetween(1, 100),
               "date" => $this->faker->dateTimeBetween('-1 year', 'now'),
               "status" => $this->faker->randomElement(['present', 'absent', 'late']),
               "note" => $this->faker->sentence(),
        ];
    }
}

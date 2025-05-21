<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Job>
 */
class JobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->jobTitle,
            'is_active' => $this->faker->boolean,
            'description' => $this->faker->text(200),
            'department_id' => \App\Models\Department::factory(),
            'status' => $this->faker->randomElement(['open', 'closed']),
            'vacancies' => $this->faker->numberBetween(1, 10),];
    }
}

<?php

// database/factories/InterviewFactory.php

namespace Database\Factories;

use App\Models\Interview;
use Illuminate\Database\Eloquent\Factories\Factory;

class InterviewFactory extends Factory
{
    protected $model = Interview::class;

    public function definition()
    {
        return [
"candidate_name" => $this->faker->name,
            "position" => $this->faker->jobTitle,
            "employee_id" => \App\Models\Employee::factory(),
            "scheduled_at" => $this->faker->dateTimeBetween('now', '+1 month'),
            "status" => $this->faker->randomElement(['scheduled', 'completed', 'cancelled']),
            "notes" => $this->faker->text(200),
"decision" => $this->faker->randomElement(['accepted', 'rejected', 'pending']),
            "rating" => $this->faker->numberBetween(1, 5),
        ];
    }
}

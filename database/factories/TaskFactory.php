<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'completed' => $this->faker->boolean(20), // 20% chance of being completed
            'created_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }
}
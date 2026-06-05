<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'priority' => $this->faker->randomElement(['low', 'medium', 'high']),
            'status' => $this->faker->randomElement(['pending', 'in_progress', 'completed']),
            'due_date' => $this->faker->date(),
            'assigned_to' => User::inRandomOrder()->first()->id ?? 1,
            'ai_summary' => $this->faker->sentence(),
            'ai_priority' => $this->faker->randomElement(['low', 'medium', 'high']),
        ];
    }
}
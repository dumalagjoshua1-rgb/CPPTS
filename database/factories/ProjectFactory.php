<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->company() . ' Project',
            'description' => $this->faker->paragraph(),
            'location' => $this->faker->city(),
            'budget' => $this->faker->numberBetween(100000, 5000000),
            'start_date' => $this->faker->date(),
            'end_date' => $this->faker->dateTimeBetween('now', '+1 year'),
            'status' => $this->faker->randomElement(['active', 'on_hold', 'completed']),
            'progress' => $this->faker->numberBetween(0, 100),
            'user_id' => \App\Models\User::factory(), // default
        ];
    }
}

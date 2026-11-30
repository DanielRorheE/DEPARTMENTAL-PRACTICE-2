<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Equipment>
 */
class EquipmentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'equipment_name' => fake()->unique()->words(2, true).' '.fake()->word,
            'category' => fake()->randomElement(['paddles', 'balls', 'nets', 'accessories']),
            'unit_price' => fake()->randomFloat(2, 199, 5999),
            'description' => fake()->sentence(12),
            'availability_status' => fake()->randomElement(['available', 'unavailable']),
        ];
    }
}

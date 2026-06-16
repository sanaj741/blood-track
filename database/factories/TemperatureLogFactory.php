<?php

namespace Database\Factories;

use App\Models\Refrigerator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TemperatureLog>
 */
class TemperatureLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'refrigerator_id' => Refrigerator::factory(),
            'temperature' => fake()->randomFloat(2, 2, 8),
            'recorded_at' => fake()->dateTimeBetween('-7 days', 'now'),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\BloodBank;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Refrigerator>
 */
class RefrigeratorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'blood_bank_id' => BloodBank::factory(),
            'name' => 'Refrigerator ' . fake()->unique()->numberBetween(1, 999),
            'location' => fake()->city(),
        ];
    }
}

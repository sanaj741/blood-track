<?php

namespace Database\Factories;

use App\Enums\BloodBagStatus;
use App\Models\Refrigerator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BloodBag>
 */
class BloodBagFactory extends Factory
{
    public function definition(): array
    {
        return [
            'refrigerator_id' => Refrigerator::factory(),
            'bag_number' => 'BB-' . fake()->unique()->numerify('#####'),
            'blood_group' => fake()->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
            'donor_name' => fake()->name(),
            'collection_date' => now()->subDays(fake()->numberBetween(1, 10))->toDateString(),
            'expiry_date' => now()->addDays(fake()->numberBetween(10, 30))->toDateString(),
            'quantity_ml' => fake()->randomElement([250, 350, 450, 500]),
            'status' => fake()->randomElement(BloodBagStatus::cases()),
        ];
    }
}

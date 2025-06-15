<?php

declare(strict_types=1);

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Truck>
 */
class TruckFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $makes = ['Peterbilt', 'Kenworth', 'Freightliner', 'Mack', 'Volvo'];
        $make = fake()->randomElement($makes);

        return [
            'truck_number' => 'VT-'.fake()->unique()->numberBetween(100, 999),
            'license_plate' => fake()->unique()->regexify('[A-Z]{2}[0-9]{4}'),
            'make' => $make,
            'model' => fake()->randomElement(['320', '379', 'Cascadia', 'Anthem', 'VNL']),
            'year' => fake()->numberBetween(2015, 2024),
            'tank_capacity' => fake()->randomElement([3000, 4000, 5000, 6000]),
            'hourly_rate' => fake()->randomFloat(2, 100, 250),
            'status' => fake()->randomElement(['active', 'maintenance', 'out_of_service']),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}

<?php

declare(strict_types=1);

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'company' => fake()->optional(0.7)->company(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'state' => fake()->stateAbbr(),
            'zip_code' => fake()->postcode(),
            'credit_limit' => fake()->randomFloat(2, 1000, 10000),
            'payment_terms' => fake()->randomElement(['net_30', 'net_15', 'due_on_receipt', 'prepaid']),
            'is_active' => fake()->boolean(90), // 90% chance of being active
            'notes' => fake()->optional()->sentence(),
        ];
    }
}

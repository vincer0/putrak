<?php

declare(strict_types=1);

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CustomerLocation>
 */
class CustomerLocationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $locationTypes = ['septic_tank', 'grease_trap', 'porta_potty', 'industrial', 'other'];
        $locationType = $this->faker->randomElement($locationTypes);

        // Generate location names based on type
        $locationNames = [
            'septic_tank' => ['Main Residence', 'Rental Property', 'Vacation Home', 'Guest House'],
            'grease_trap' => ['Main Kitchen', 'Back Kitchen', 'Prep Area', 'Dishwashing Station'],
            'porta_potty' => ['Construction Site A', 'Event Venue', 'Outdoor Festival', 'Job Site'],
            'industrial' => ['Manufacturing Plant', 'Warehouse', 'Processing Facility', 'Storage Area'],
            'other' => ['Main Location', 'Secondary Site', 'Branch Office', 'Storage Facility'],
        ];

        return [
            'name' => $this->faker->randomElement($locationNames[$locationType]),
            'location_type' => $locationType,
            'address' => $this->faker->streetAddress,
            'city' => $this->faker->city,
            'state' => $this->faker->stateAbbr,
            'zip_code' => $this->faker->postcode,
            'latitude' => $this->faker->latitude(53.35, 53.50), // Szczecin, Poland latitude range
            'longitude' => $this->faker->longitude(14.45, 14.65), // Szczecin, Poland longitude range
            'notes' => $this->faker->optional(0.3)->sentence(),
            'is_active' => $this->faker->boolean(85), // 85% chance of being active
        ];
    }
}

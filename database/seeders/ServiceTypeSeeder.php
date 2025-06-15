<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ServiceType;
use Illuminate\Database\Seeder;

class ServiceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $serviceTypes = [
            [
                'name' => 'Septic Tank Pumping',
                'description' => 'Standard residential septic tank pumping service',
                'base_rate' => 250.00,
                'rate_type' => 'flat_rate',
                'is_active' => true,
            ],
            [
                'name' => 'Grease Trap Cleaning',
                'description' => 'Commercial grease trap cleaning and maintenance',
                'base_rate' => 150.00,
                'rate_type' => 'hourly',
                'is_active' => true,
            ],
            [
                'name' => 'Porta Potty Pumping',
                'description' => 'Portable toilet waste removal and cleaning',
                'base_rate' => 75.00,
                'rate_type' => 'flat_rate',
                'is_active' => true,
            ],
            [
                'name' => 'Industrial Waste Removal',
                'description' => 'Large scale industrial liquid waste removal',
                'base_rate' => 200.00,
                'rate_type' => 'hourly',
                'is_active' => true,
            ],
            [
                'name' => 'Emergency Service',
                'description' => 'Emergency call-out service for urgent situations',
                'base_rate' => 300.00,
                'rate_type' => 'flat_rate',
                'is_active' => true,
            ],
        ];

        foreach ($serviceTypes as $serviceType) {
            ServiceType::create($serviceType);
        }
    }
}

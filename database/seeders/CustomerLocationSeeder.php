<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\CustomerLocation;
use Illuminate\Database\Seeder;

class CustomerLocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all customers
        $customers = Customer::all();

        foreach ($customers as $customer) {
            // Create 1-4 locations per customer
            $locationCount = rand(1, 4);

            CustomerLocation::factory($locationCount)->create([
                'customer_id' => $customer->id,
            ]);
        }

        // Create some specific examples for demonstration
        $customer = Customer::first();
        if ($customer) {
            CustomerLocation::create([
                'customer_id' => $customer->id,
                'name' => 'Main Restaurant Kitchen',
                'location_type' => 'grease_trap',
                'address' => '123 Main St',
                'city' => 'Downtown',
                'state' => 'CA',
                'zip_code' => '90210',
                'latitude' => 34.0522,
                'longitude' => -118.2437,
                'notes' => 'Large volume grease trap, service monthly',
                'is_active' => true,
            ]);

            CustomerLocation::create([
                'customer_id' => $customer->id,
                'name' => 'Residential Septic Tank',
                'location_type' => 'septic_tank',
                'address' => '456 Oak Avenue',
                'city' => 'Suburbia',
                'state' => 'CA',
                'zip_code' => '90211',
                'latitude' => 34.0622,
                'longitude' => -118.2537,
                'notes' => 'Standard residential septic, pump every 3 years',
                'is_active' => true,
            ]);
        }
    }
}

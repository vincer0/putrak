<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Driver;
use App\Models\Job;
use App\Models\ServiceType;
use App\Models\Truck;
use Illuminate\Database\Seeder;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create test trucks
        $trucks = Truck::factory(5)->create();

        // Create test customers
        $customers = Customer::factory(10)->create();

        // Create test drivers
        $drivers = collect([
            [
                'name' => 'John Smith',
                'email' => 'john.smith@putrak.com',
                'phone' => '555-0101',
                'license_number' => 'CDL123456',
                'license_expiry' => now()->addYears(2),
                'cdl_class' => 'A',
                'endorsements' => ['hazmat', 'passenger'],
                'hourly_rate' => 25.00,
                'is_active' => true,
            ],
            [
                'name' => 'Mike Johnson',
                'email' => 'mike.johnson@putrak.com',
                'phone' => '555-0102',
                'license_number' => 'CDL789012',
                'license_expiry' => now()->addYears(1),
                'cdl_class' => 'B',
                'endorsements' => ['hazmat'],
                'hourly_rate' => 22.50,
                'is_active' => true,
            ],
            [
                'name' => 'Sarah Wilson',
                'email' => 'sarah.wilson@putrak.com',
                'phone' => '555-0103',
                'license_number' => 'CDL345678',
                'license_expiry' => now()->addYears(3),
                'cdl_class' => 'A',
                'endorsements' => ['hazmat', 'passenger', 'school_bus'],
                'hourly_rate' => 27.00,
                'is_active' => true,
            ],
        ])->map(fn ($driver) => Driver::create($driver));

        // Create some test jobs
        $serviceTypes = ServiceType::all();

        foreach (range(1, 15) as $i) {
            Job::create([
                'job_number' => 'JOB-2025-'.mb_str_pad($i, 4, '0', \STR_PAD_LEFT),
                'customer_id' => $customers->random()->id,
                'truck_id' => $trucks->random()->id,
                'driver_id' => $drivers->random()->id,
                'service_type_id' => $serviceTypes->random()->id,
                'scheduled_date' => now()->addDays(rand(-7, 30)),
                'scheduled_time' => now()->setHour(rand(8, 17))->setMinute(rand(0, 59)),
                'job_address' => fake()->streetAddress(),
                'job_city' => fake()->city(),
                'job_state' => fake()->stateAbbr(),
                'job_zip' => fake()->postcode(),
                'job_description' => fake()->sentence(10),
                'status' => fake()->randomElement(['scheduled', 'in_progress', 'completed', 'cancelled']),
                'gallons_pumped' => rand(100, 2000),
                'hours_worked' => rand(1, 8) + (rand(0, 3) * 0.25), // 1-8 hours in 15min increments
                'total_amount' => rand(200, 800) + (rand(0, 99) * 0.01),
                'notes' => fake()->optional()->sentence(),
            ]);
        }
    }
}

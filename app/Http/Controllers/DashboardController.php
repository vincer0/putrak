<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Driver;
use App\Models\Job;
use App\Models\Truck;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_trucks' => Truck::where('status', 'active')->count(),
            'active_jobs' => Job::whereIn('status', ['scheduled', 'in_progress'])->count(),
            'total_customers' => Customer::where('is_active', true)->count(),
            'available_drivers' => Driver::where('is_active', true)->count(),
        ];

        $recentJobs = Job::with(['customer', 'truck', 'driver', 'serviceType'])
            ->latest()
            ->take(5)
            ->get();

        $todaysJobs = Job::with(['customer', 'truck', 'driver'])
            ->whereDate('scheduled_date', today())
            ->orderBy('scheduled_time')
            ->get();

        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'recentJobs' => $recentJobs,
            'todaysJobs' => $todaysJobs,
        ]);
    }
}

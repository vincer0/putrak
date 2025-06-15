<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Driver;
use App\Models\Job;
use App\Models\ServiceType;
use App\Models\Truck;
use Illuminate\Http\Request;
use Inertia\Inertia;

class JobController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Jobs/Create', [
            'customers' => Customer::where('is_active', true)->get(),
            'trucks' => Truck::where('status', 'active')->get(),
            'drivers' => Driver::where('is_active', true)->get(),
            'serviceTypes' => ServiceType::where('is_active', true)->get(),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Job $job)
    {
        $job->delete();

        return redirect()->route('jobs.index')
            ->with('success', 'Job deleted successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Job $job)
    {
        return Inertia::render('Jobs/Edit', [
            'job' => $job,
            'customers' => Customer::where('is_active', true)->get(),
            'trucks' => Truck::where('status', 'active')->get(),
            'drivers' => Driver::where('is_active', true)->get(),
            'serviceTypes' => ServiceType::where('is_active', true)->get(),
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jobs = Job::with(['customer', 'truck', 'driver', 'serviceType'])
            ->latest()
            ->paginate(15);

        return Inertia::render('Jobs/Index', [
            'jobs' => $jobs,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Job $job)
    {
        $job->load(['customer', 'truck', 'driver', 'serviceType']);

        return Inertia::render('Jobs/Show', [
            'job' => $job,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'truck_id' => 'required|exists:trucks,id',
            'driver_id' => 'required|exists:drivers,id',
            'service_type_id' => 'required|exists:service_types,id',
            'scheduled_date' => 'required|date',
            'scheduled_time' => 'required',
            'job_address' => 'required|string',
            'job_city' => 'required|string',
            'job_state' => 'required|string|max:2',
            'job_zip' => 'required|string',
            'job_description' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        // Generate job number
        $validated['job_number'] = 'JOB-'.date('Y').'-'.mb_str_pad(Job::count() + 1, 4, '0', \STR_PAD_LEFT);

        Job::create($validated);

        return redirect()->route('jobs.index')
            ->with('success', 'Job created successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Job $job)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'truck_id' => 'required|exists:trucks,id',
            'driver_id' => 'required|exists:drivers,id',
            'service_type_id' => 'required|exists:service_types,id',
            'scheduled_date' => 'required|date',
            'scheduled_time' => 'required',
            'job_address' => 'required|string',
            'job_city' => 'required|string',
            'job_state' => 'required|string|max:2',
            'job_zip' => 'required|string',
            'job_description' => 'required|string',
            'status' => 'required|in:scheduled,in_progress,completed,cancelled',
            'gallons_pumped' => 'nullable|integer|min:0',
            'hours_worked' => 'nullable|numeric|min:0',
            'total_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        if ('in_progress' === $validated['status'] && !$job->started_at) {
            $validated['started_at'] = now();
        }

        if ('completed' === $validated['status'] && !$job->completed_at) {
            $validated['completed_at'] = now();
        }

        $job->update($validated);

        return redirect()->route('jobs.index')
            ->with('success', 'Job updated successfully.');
    }
}

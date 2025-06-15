<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DriverController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Drivers/Create');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Driver $driver)
    {
        $driver->delete();

        return redirect()->route('drivers.index')
            ->with('success', 'Driver deleted successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Driver $driver)
    {
        return Inertia::render('Drivers/Edit', [
            'driver' => $driver,
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $drivers = Driver::paginate(15);

        return Inertia::render('Drivers/Index', [
            'drivers' => $drivers,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Driver $driver)
    {
        $driver->load(['jobs' => function ($query) {
            $query->with(['customer', 'truck', 'serviceType'])->latest()->take(10);
        }]);

        return Inertia::render('Drivers/Show', [
            'driver' => $driver,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:drivers|max:255',
            'phone' => 'required|string|max:20',
            'license_number' => 'required|string|max:50',
            'license_expiry' => 'required|date|after:today',
            'cdl_class' => 'required|string|in:A,B,C',
            'endorsements' => 'nullable|array',
            'hourly_rate' => 'required|numeric|min:0',
            'is_active' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        Driver::create($validated);

        return redirect()->route('drivers.index')
            ->with('success', 'Driver created successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Driver $driver)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:drivers,email,'.$driver->id.'|max:255',
            'phone' => 'required|string|max:20',
            'license_number' => 'required|string|max:50',
            'license_expiry' => 'required|date|after:today',
            'cdl_class' => 'required|string|in:A,B,C',
            'endorsements' => 'nullable|array',
            'hourly_rate' => 'required|numeric|min:0',
            'is_active' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        $driver->update($validated);

        return redirect()->route('drivers.index')
            ->with('success', 'Driver updated successfully.');
    }
}

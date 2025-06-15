<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Truck;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TruckController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Trucks/Create');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Truck $truck)
    {
        $truck->delete();

        return redirect()->route('trucks.index')
            ->with('success', 'Truck deleted successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Truck $truck)
    {
        return Inertia::render('Trucks/Edit', [
            'truck' => $truck,
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $trucks = Truck::paginate(10);

        return Inertia::render('Trucks/Index', [
            'trucks' => $trucks,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Truck $truck)
    {
        $truck->load(['jobs' => function ($query) {
            $query->with(['customer', 'driver', 'serviceType'])->latest()->take(10);
        }]);

        return Inertia::render('Trucks/Show', [
            'truck' => $truck,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'truck_number' => 'required|string|unique:trucks',
            'license_plate' => 'required|string|unique:trucks',
            'make' => 'required|string',
            'model' => 'required|string',
            'year' => 'required|integer|min:1900|max:'.(date('Y') + 1),
            'tank_capacity' => 'required|integer|min:1',
            'hourly_rate' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,maintenance,out_of_service',
            'notes' => 'nullable|string',
        ]);

        Truck::create($validated);

        return redirect()->route('trucks.index')
            ->with('success', 'Truck created successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Truck $truck)
    {
        $validated = $request->validate([
            'truck_number' => 'required|string|unique:trucks,truck_number,'.$truck->id,
            'license_plate' => 'required|string|unique:trucks,license_plate,'.$truck->id,
            'make' => 'required|string',
            'model' => 'required|string',
            'year' => 'required|integer|min:1900|max:'.(date('Y') + 1),
            'tank_capacity' => 'required|integer|min:1',
            'hourly_rate' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,maintenance,out_of_service',
            'notes' => 'nullable|string',
        ]);

        $truck->update($validated);

        return redirect()->route('trucks.index')
            ->with('success', 'Truck updated successfully.');
    }
}

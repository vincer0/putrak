<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerLocation;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CustomerLocationController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::select('id', 'name', 'company')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return Inertia::render('CustomerLocations/Create', [
            'customers' => $customers,
            'locationTypes' => [
                'septic_tank' => 'Septic Tank',
                'grease_trap' => 'Grease Trap',
                'porta_potty' => 'Porta Potty',
                'industrial' => 'Industrial',
                'other' => 'Other',
            ],
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CustomerLocation $customerLocation)
    {
        $customerLocation->delete();

        return redirect()->route('customer-locations.index')
            ->with('success', 'Customer location deleted successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CustomerLocation $customerLocation)
    {
        $customers = Customer::select('id', 'name', 'company')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return Inertia::render('CustomerLocations/Edit', [
            'location' => $customerLocation,
            'customers' => $customers,
            'locationTypes' => [
                'septic_tank' => 'Septic Tank',
                'grease_trap' => 'Grease Trap',
                'porta_potty' => 'Porta Potty',
                'industrial' => 'Industrial',
                'other' => 'Other',
            ],
        ]);
    }

    /**
     * Get locations for a specific customer (API endpoint for AJAX).
     */
    public function getCustomerLocations(Customer $customer)
    {
        $locations = $customer->activeLocations()
            ->select('id', 'name', 'location_type', 'address', 'city', 'state')
            ->get();

        return response()->json($locations);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $locations = CustomerLocation::with(['customer'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return Inertia::render('CustomerLocations/Index', [
            'locations' => $locations,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(CustomerLocation $customerLocation)
    {
        $customerLocation->load(['customer', 'serviceJobs.truck', 'serviceJobs.driver']);

        return Inertia::render('CustomerLocations/Show', [
            'location' => $customerLocation,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'name' => 'required|string|max:255',
            'location_type' => 'required|in:septic_tank,grease_trap,porta_potty,industrial,other',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:2',
            'zip_code' => 'required|string|max:10',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        CustomerLocation::create($validated);

        return redirect()->route('customer-locations.index')
            ->with('success', 'Customer location created successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CustomerLocation $customerLocation)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'name' => 'required|string|max:255',
            'location_type' => 'required|in:septic_tank,grease_trap,porta_potty,industrial,other',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:2',
            'zip_code' => 'required|string|max:10',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $customerLocation->update($validated);

        return redirect()->route('customer-locations.index')
            ->with('success', 'Customer location updated successfully.');
    }
}

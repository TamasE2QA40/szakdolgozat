<?php

namespace App\Http\Controllers\Mechanic;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        
        $vehicles = Vehicle::with('owner:id,name,email')
            ->latest()
            ->paginate(15);

        return view('mechanic.vehicles.index', compact('vehicles'));
    }

    public function create()
    {
    
        $customers = User::query()
            ->where('role', 'customer')
            ->where('status', 'approved')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('mechanic.vehicles.create', compact('customers'));
    }

    public function store(Request $request, ActivityLogger $logger)
    {
        $validated = $request->validate([
            'owner_id'     => ['required', 'exists:users,id'],
            'number_plate' => ['required', 'string', 'max:50'],
            'vin'          => ['nullable', 'string', 'max:50'],
            'make'         => ['required', 'string', 'max:100'],
            'model'        => ['required', 'string', 'max:100'],
            'year'         => ['nullable', 'integer', 'min:1950', 'max:' . (date('Y') + 1)],
            'engine'       => ['nullable', 'string', 'max:100'],
            'engine_code'  => ['nullable', 'string', 'max:50'],
        ]);

        $owner = User::query()
            ->where('id', $validated['owner_id'])
            ->where('role', 'customer')
            ->where('status', 'approved')
            ->firstOrFail();

        
        $validated['number_plate'] = strtoupper(trim($validated['number_plate']));
        $validated['vin'] = $validated['vin'] ? strtoupper(trim($validated['vin'])) : null;
        $validated['engine_code'] = $validated['engine_code'] ? strtoupper(trim($validated['engine_code'])) : null;

        $vehicle = Vehicle::create($validated);

        $logger->log('vehicle.created', $vehicle, [
            'created_vehicle' => $vehicle->number_plate,
            'owner' => $owner -> name,
        ]);

        return redirect()
            ->route('mechanic.vehicles.index')
            ->with('success', 'Vehicle created successfully.');
    }
}

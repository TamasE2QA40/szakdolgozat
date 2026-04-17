<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Models\Vehicle;
use App\Services\ActivityLogger;
use App\Models\User;
use Illuminate\Http\Request;

class ServiceRequestController extends Controller
{
    public function create()
    {
        $vehicles = Vehicle::query()
            ->where('owner_id', auth()->id())
            ->orderBy('number_plate')
            ->get(['id', 'number_plate', 'make', 'model']);

        return view('customer.service_requests.create', compact('vehicles'));
    }

    public function store(Request $request, ActivityLogger $logger)
    {

        $validated = $request->validate([
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'issue_description' => ['required', 'string', 'min:10'],
            'preferred_from' => ['nullable', 'date'],
            'preferred_to' => ['nullable', 'date', 'after_or_equal:preferred_from'],
        ]);

        // Owner can only requests his owned cars
        $vehicle = Vehicle::query()
            ->where('id', $validated['vehicle_id'])
            ->where('owner_id', auth()->id())
            ->firstOrFail();

        $serviceRequest = ServiceRequest::create([
            'vehicle_id' => $validated['vehicle_id'],
            'customer_id' => auth()->id(),
            'issue_description' => $validated['issue_description'],
            'preferred_from' => $validated['preferred_from'] ?? null,
            'preferred_to' => $validated['preferred_to'] ?? null,
            'status' => 'open',
        ]);

        $owner = optional($serviceRequest->user)->name;
        if(!$owner){
            $owner = User::whereKey($serviceRequest->customer_id)->value('name');
        }

        $logger->log('servicerequest.created', $serviceRequest,[
        'by' => $owner,
        'on' => $vehicle->number_plate,
        ]);

        return redirect()
            ->route('customer.service_requests.create')
            ->with('success', 'Service request submitted.');
    }
}

<?php

namespace App\Http\Controllers\Mechanic;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use App\Services\ActivityLogger;

class ServiceRequestSchedulingController extends Controller
{
    public function index(Request $request)
    {
        $requests = ServiceRequest::query()
            ->with(['vehicle:id,number_plate,make,model,owner_id', 'customer:id,name,email'])
            ->where('status', 'open')
            ->latest()
            ->paginate(15);

        return view('mechanic.service_requests.index', compact('requests'));
    }

    public function show(ServiceRequest $serviceRequest)
    {
        abort_unless($serviceRequest->status === 'open', 404);

        $serviceRequest->load(['vehicle', 'customer']);

        return view('mechanic.service_requests.show', compact('serviceRequest'));
    }

    public function schedule(Request $request, ServiceRequest $serviceRequest, ActivityLogger $logger)
    {
        abort_unless($serviceRequest->status === 'open', 404);

        $validated = $request->validate([
            'scheduled_at' => ['required', 'date'],
            'estimated_time_bucket' => ['nullable', 'in:lt_1w,w1,w2,gt_2w'],
        ]);

        $job = Job::create([
            'service_request_id' => $serviceRequest->id,
            'vehicle_id' => $serviceRequest->vehicle_id,
            'customer_id' => $serviceRequest->customer_id,
            'mechanic_id' => auth()->id(),
            'scheduled_at' => $validated['scheduled_at'],
            'status' => 'scheduled',
            'estimated_time_bucket' => $validated['estimated_time_bucket'] ?? null,
        ]);

        $numberPlate = optional($serviceRequest->vehicle)->number_plate;
        if (!$numberPlate) {
        $numberPlate = Vehicle::whereKey($serviceRequest->vehicle_id)->value('number_plate');
        }

        $serviceRequest->update([
            'status' => 'converted',
            'converted_job_id' => $job->id, // most még sima integer
        ]);

        $logger->log('job.scheduled', $serviceRequest, [
            'request' => $serviceRequest->id,
            'vehicle' => $numberPlate,
        ]);

        return redirect()
            ->route('mechanic.service_requests.index')
            ->with('success', 'Request scheduled and job created.');
    }

    public function reject(Request $request, ServiceRequest $serviceRequest, ActivityLogger $logger)
    {
        abort_unless($serviceRequest->status === 'open', 404);

        $validated = $request->validate([
            'rejected_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $numberPlate = optional($serviceRequest->vehicle)->number_plate;
        if (!$numberPlate) {
        $numberPlate = Vehicle::whereKey($serviceRequest->vehicle_id)->value('number_plate');
        }

        $serviceRequest->update([
            'status' => 'rejected',
            'rejected_reason' => $validated['rejected_reason'] ?? null,
        ]);

        $logger -> log('job.rejected', $serviceRequest, [
            'request' => $serviceRequest->id,
            'vehicle' => $numberPlate,
            'reason' => $validated['rejected_reason'] ?? null,
        ]);

        return redirect()
            ->route('mechanic.service_requests.index')
            ->with('success', 'Request rejected.');
    }
}

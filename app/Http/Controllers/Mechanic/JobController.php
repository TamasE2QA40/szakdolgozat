<?php

namespace App\Http\Controllers\Mechanic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Vehicle;
use App\Services\ActivityLogger;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');

        $jobs = Job::query()
            ->with(['vehicle', 'customer'])
            ->where('mechanic_id', auth()->id())
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderBy('scheduled_at', 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('mechanic.jobs.index', compact('jobs', 'status'));
    }

    public function show(Job $job)
    {
        abort_unless($job->mechanic_id === auth()->id(), 403);

        $job->load(['vehicle', 'customer', 'serviceRequest']);

        return view('mechanic.jobs.show', compact('job'));
    }

    public function updateStatus(Request $request, Job $job, ActivityLogger $logger)
    {
        abort_unless($job->mechanic_id === auth()->id(), 403);

        $validated = $request->validate([
            'status' => ['required', 'in:in_diagnosis,in_progress'],
        ]);

        if (now()->lt($job->scheduled_at)) {
            
            return back()->with('error', 'You can only start the job from the scheduled time.');
        }

        $allowed = [
        'scheduled' => ['in_diagnosis'],
        'in_diagnosis' => ['in_progress'],
        ];

        $current = $job->status;
        $next = $validated['status'];

        if (!isset($allowed[$current]) || !in_array($next, $allowed[$current], true)) {
            
            return back()->with('error', 'Invalid status transition.');
        }

        $numberPlate = optional($job->vehicle)->number_plate;
        if (!$numberPlate) {
        $numberPlate = Vehicle::whereKey($job->vehicle_id)->value('number_plate');
        }
        

        $job->update(['status' => $next]);

        $logger->log('job.updated', $job, [
            'from' => $current,
            'to' => $next,
            'vehicle' => $numberPlate,
        ]);

        return back()->with('success', 'Status updated.');
    }

    public function finish(Request $request, Job $job, ActivityLogger $logger)
    {
        abort_unless($job->mechanic_id === auth()->id(), 403);

        if ($job->status !== 'in_progress') {
        
            return back()->with('error', 'You can only finish a job that is in progress.');
        }

        $validated = $request->validate([
            'work_description' => ['required', 'string', 'min:10'],
            'mileage' => ['required', 'integer', 'min:1'],
            'total_amount' => ['required', 'integer', 'min:0'],
        ]);

        $numberPlate = optional($job->vehicle)->number_plate;
        if (!$numberPlate) {
        $numberPlate = Vehicle::whereKey($job->vehicle_id)->value('number_plate');
        }

        $job->update([
            'work_description' => $validated['work_description'],
            'mileage' => $validated['mileage'],
            'total_amount' => $validated['total_amount'],
            'status' => 'ready',
        ]);

        $logger->log('job.finished', $job, [
            'from' => 'in_progress',
            'to' => 'ready',
            'vehicle' => $numberPlate,
        ]);

        return back()->with('success', 'Job marked as ready.');
    }

    public function close(Request $request, Job $job, ActivityLogger $logger)
    {
        abort_unless($job->mechanic_id === auth()->id(), 403);

        if ($job->status !== 'ready') {
        
            return back()->with('error', 'Only ready jobs can be closed.');
        }

        $numberPlate = optional($job->vehicle)->number_plate;
        if (!$numberPlate) {
        $numberPlate = Vehicle::whereKey($job->vehicle_id)->value('number_plate');
        }

        $job->update([
            'status' => 'closed',
            'closed_at' => now(),
        ]);

        $logger->log('job.closed', $job, [
            'from' => 'ready',
            'to' => 'closed',
            'vehicle' => $numberPlate,
        ]);

        return back()->with('success', 'Job closed.');
    }
}

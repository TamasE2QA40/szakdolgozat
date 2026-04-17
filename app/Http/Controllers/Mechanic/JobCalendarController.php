<?php

namespace App\Http\Controllers\Mechanic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Job;

class JobCalendarController extends Controller
{
    public function index()
    {
        return view('mechanic.calendar.index');
    }

    public function events(Request $request)
    {
        $start = $request->query('start');
        $end = $request->query('end');
        $status = $request->query('status');
        $statusColors = [
        'scheduled'     => '#3B82F6', 
        'in_diagnosis'  => '#F97316', 
        'in_progress'   => '#EAB308', 
        'ready'         => '#22C55E', 
        'closed'        => '#6B7280',
        ];

        $jobs = Job::query()
        ->with('vehicle:id,number_plate')
        ->where('mechanic_id', auth()->id())
        ->when($status, fn($q) => $q->where('status', $status))
        ->when($start && $end, fn($q) => $q->whereBetween('scheduled_at', [$start, $end]))
        ->get();

        $bucketDurations = [
            'lt_1w' => ['days' => 5],
            'w2'    => ['weeks' => 1],
            'w2'    => ['weeks' => 2],
            'gt_2w' => ['weeks' => 4], 
        ];        

        return $jobs->map(function ($job) use ($bucketDurations, $statusColors) {
           

            $start = $job->scheduled_at?->copy()->setTimezone(config('app.timezone'));
            $end = null;

            switch ($job->estimated_time_bucket) 
            {
                case 'lt_1w': $end = $start->copy()->addDays(5); break;
                case 'w1':    $end = $start->copy()->addWeek(); break;
                case 'w2':    $end = $start->copy()->addWeeks(2); break;
                case 'gt_2w': $end = $start->copy()->addWeeks(4); break;
            }

            return 
            [
                'id' => $job->id,
                'title' => ($job->vehicle?->number_plate ?? '-') . ' • ' . $job->status . ' • ' . $job->estimated_time_bucket,
                'start' => $start?->format('Y-m-d\TH:i:sP'),
                'end' => $end?->format('Y-m-d\TH:i:sP'),
                'url' => route('mechanic.jobs.show', $job),

                'backgroundColor' => $statusColors[$job->status] ?? '#3B82F6',
                'borderColor'     => $statusColors[$job->status] ?? '#3B82F6',
            ];

        });
    }
}

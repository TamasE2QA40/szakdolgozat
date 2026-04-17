<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Job;

class MyJobController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');

        $jobs = Job::query()
            ->with(['vehicle:id,number_plate,make,model', 'mechanic:id,name', 'serviceRequest:id,issue_description'])
            ->where('customer_id', auth()->id())
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderBy('scheduled_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('customer.my_jobs.index', compact('jobs', 'status'));
    }
}

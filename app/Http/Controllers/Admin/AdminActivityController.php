<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AdminActivityLog;

class AdminActivityController extends Controller
{
    public function index(Request $request)
    {
       $logs = AdminActivityLog::with(['actor', 'subject'])
        ->latest()
        ->paginate(20)
        ->withQueryString();

        return view('admin.activity.index', compact('logs'));
    }

   
    
}
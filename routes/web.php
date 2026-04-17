<?php

use App\Models\User;
use App\Http\Controllers\Admin\UserApprovalController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminActivityController;
use App\Http\Controllers\Mechanic\VehicleController;
use App\Models\AdminActivityLog;
use App\Http\Controllers\Mechanic\ServiceRequestSchedulingController;
use App\Http\Controllers\Customer\ServiceRequestController;
use App\Http\Controllers\Mechanic\JobController;
use App\Http\Controllers\Customer\MyJobController;
use App\Http\Controllers\Customer\InvoiceController;
use App\Http\Controllers\Mechanic\JobCalendarController;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {

    return view('dashboard');
})->middleware(['auth', 'approved'])->name('dashboard');

Route::middleware('auth', 'approved')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



Route::middleware(['auth', 'approved', 'role:admin'])->prefix('admin')->group(function () {
   
    // admin dashboard
    Route::get('/dashboard', function () {
        $pendingCount = User::where('status', 'pending')->count();
        $allCount = User::whereIn('status', ['approved', 'rejected'])->count(); 
        $logCount = AdminActivityLog::count('id');   
        return view('admin.dashboard', compact('pendingCount', 'allCount', 'logCount'));
    })->name('admin.dashboard');
    
    // activity log functions
    Route::get('/activity', [AdminActivityController::class, 'index'])->name('admin.activity.index');

    // users functions
    Route::get('/users', [UserApprovalController::class, 'all'])->name('admin.users.all');
    
    Route::get('/users/pending', [UserApprovalController::class, 'index'])->name('admin.users.pending');
    
    Route::post('/users/{user}/approve', [UserApprovalController::class, 'approve'])->name('admin.users.approve');
    
    Route::post('/users/{user}/reject', [UserApprovalController::class, 'reject'])->name('admin.users.reject');
});

Route::middleware(['auth', 'approved', 'role:mechanic'])->prefix('mechanic')->group(function () {
    
    // mechanic dashboard
    Route::get('/dashboard', function () {
        return view('mechanic.dashboard');
    })->name('mechanic.dashboard');

    // job functions
    Route::get('/jobs', [JobController::class, 'index'])->name('mechanic.jobs.index');

    Route::get('/jobs/{job}', [JobController::class, 'show'])->name('mechanic.jobs.show');

    Route::post('/jobs/{job}/status', [JobController::class, 'updateStatus'])->name('mechanic.jobs.status');
    
    Route::post('/jobs/{job}/finish', [JobController::class, 'finish'])->name('mechanic.jobs.finish');
    
    Route::post('/jobs/{job}/close', [JobController::class, 'close'])->name('mechanic.jobs.close');
    
    // vehicle functions
    Route::get('/vehicles', [VehicleController::class, 'index'])->name('mechanic.vehicles.index');
    
    Route::get('/vehicles/create', [VehicleController::class, 'create'])->name('mechanic.vehicles.create');
    
    Route::post('/vehicles', [VehicleController::class, 'store'])->name('mechanic.vehicles.store');
    
    // request functions
    Route::get('/service-requests', [ServiceRequestSchedulingController::class, 'index'])
    ->name('mechanic.service_requests.index');
    
    Route::get('/service-requests/{serviceRequest}', [ServiceRequestSchedulingController::class, 'show'])
    ->name('mechanic.service_requests.show');
   
    Route::post('/service-requests/{serviceRequest}/schedule', [ServiceRequestSchedulingController::class, 'schedule'])
    ->name('mechanic.service_requests.schedule');
    
    Route::post('/service-requests/{serviceRequest}/reject', [ServiceRequestSchedulingController::class, 'reject'])
    ->name('mechanic.service_requests.reject');

    //calendar
    Route::get('/calendar', [JobCalendarController::class, 'index'])->name('mechanic.calendar.index');
    
    Route::get('/calendar/events', [JobCalendarController::class, 'events'])->name('mechanic.calendar.events');
});

Route::middleware(['auth', 'approved', 'role:customer'])->prefix('customer')->group(function () {
    
    // customer dashboard
    Route::get('/dashboard', function () {
        return view('customer.dashboard');
    })->name('customer.dashboard');
    
    // request functions
    Route::get('/service-requests/create', [ServiceRequestController::class, 'create'])->name('customer.service_requests.create');
    
    Route::post('/service-requests', [ServiceRequestController::class, 'store'])->name('customer.service_requests.store');

    // my-jobs functions
    Route::get('/my-jobs', [MyJobController::class, 'index'])->name('customer.my_jobs.index');

    // invoice functions
    Route::post('/jobs/{job}/invoice', [InvoiceController::class, 'createOrDownload'])
            ->name('customer.jobs.invoice');
});

require __DIR__.'/auth.php';

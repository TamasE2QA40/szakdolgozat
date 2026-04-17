<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Services\ActivityLogger;
use Illuminate\Validation\Rule;

class UserApprovalController extends Controller
{
    public function index()
    {
        $users = User::where('status', 'pending')->get();

        return view('admin.users.pending', compact('users'));
    }

    public function approve(User $user, Request $request, ActivityLogger $logger)
    {
        $oldStatus = $user->status;

        $request->validate([
            'role' => 'required|in:admin,mechanic,customer',
        ]);

        $user->update([
            'status' => 'approved',
            'role' => $request->role,
            'rejected_reason' => null,
            'rejected_note' => null,
            'status_changed_at' => now(),
        ]);

        $logger->log('user.approved', $user, [
        'from' => $oldStatus,
        'to' => 'approved',
    ]);

        return redirect()
            ->route('admin.users.pending')
            ->with('success', 'User approved');
    }  
    
    public function reject(User $user, Request $request, ActivityLogger $logger)
    {
         $reasons = array_keys(config('rejection_reasons'));

        $data = $request->validate([
            'rejected_reason' => ['required', Rule::in($reasons)],
            'rejected_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $oldStatus = $user->status;

        $user->update([
            'status' => 'rejected',
            'rejected_reason' => $data['rejected_reason'],
            'rejected_note' => $data['rejected_note'] ?? null,
            'status_changed_at' => now(),
        ]);

        $logger->log('user.rejected', $user, [
            'from' => $oldStatus,
            'to' => 'rejected',
            'reason' => $data['rejected_reason'],
            'note' => $data['rejected_note'] ?? null,
        ]);

        return redirect()
            ->route('admin.users.pending')
            ->with('error', 'User rejected and logged.');
    }

    public function all(Request $request)
    {
        $allowedSorts = ['name', 'role', 'status'];
        $sort = $request->get('sort', 'name');
        $direction = $request->get('direction', 'asc');
        $search = $request->get('search');
        $filterRole = $request->get('role');
        $filterStatus = $request->get('status'); 

        if(!in_array($sort, $allowedSorts)){
            $sort = 'name';
        }

         if(!in_array($direction, ['asc', 'desc'])){
            $direction = 'asc';
        }

        $users = User::whereIn('status', ['approved', 'rejected'])
        ->where('role', '!=', 'admin')
        ->where('id', '!=', auth()->id())
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        })
        ->when($filterRole, function ($query, $filterRole) {
            $query->where('role', $filterRole);
        })
        ->when($filterStatus, function ($query, $filterStatus) {
            $query->where('status', $filterStatus);
        })
        ->orderBy($sort, $direction)
        ->paginate(15)
        ->withQueryString();

        return view('admin.users.all', compact('users', 'sort', 'direction', 'search', 'filterRole', 'filterStatus'));
    }
}


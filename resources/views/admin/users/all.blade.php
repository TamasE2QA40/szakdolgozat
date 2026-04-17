@php
    function sortUrl($column, $currentSort, $currentDirection) {
        $direction = ($currentSort === $column && $currentDirection === 'asc')
            ? 'desc'
            : 'asc';

        return request()->fullUrlWithQuery([
            'sort' => $column,
            'direction' => $direction,
        ]);
    }
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-400">
            All Users
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="GET" class="mb-4 flex gap-2 relative">

                     <!-- Search bar -->
                    <input type="text" name="search" value="{{ $search }}" placeholder="Search by name, email or phone..." class="border p-2 rounded w-96">
                    
                    <!-- Role filter -->
                    <select name="role" class="border p-2 rounded w-40">
                        <option value="">All Roles</option>
                        <option value="customer" {{ $filterRole === 'customer' ? 'selected' : '' }}>Customer</option>
                        <option value="mechanic" {{ $filterRole === 'mechanic' ? 'selected' : '' }}>Mechanic</option>
                        <option value="admin" {{ $filterRole === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>

                    <!-- Status filter -->
                    <select name="status" class="border p-2 rounded w-40">
                        <option value="">All Statuses</option>
                        <option value="approved" {{ $filterStatus === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ $filterStatus === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>

                     <!-- Hidden sort parameters  -->
                    <input type="hidden" name="sort" value="{{ $sort }}">
                    <input type="hidden" name="direction" value="{{ $direction }}">
                  
                    <button class="bg-blue-600 absolute right-0 inset-y-0 text-white px-4 rounded hover:bg-blue-700">
                        Search
                    </button>

                    @if($search || $filterRole != '' || $filterStatus != '')
                    <a href="{{ route('admin.users.all') }}" class="px-4 py-2 border rounded hover:bg-gray-100">
                        Reset
                    </a>
                    @endif
                    
                </form>
                <table class="w-full border">
                    <thead>
                        <tr>
                            <th class="border p-2">ID</th>
                            <th class="border p-2">
                                <a href="{{ sortUrl('name', $sort, $direction) }}" class="hover:text-gray-500">
                                    Name
                                    @if($sort === 'name')
                                    {{ $direction === 'asc' ? '↑' : '↓' }}
                                    @endif
                                </a>
                            </th>
                            <th class="border p-2">Email</th>
                            <th class="border p-2">Phone</th>
                            <th class="border p-2"> 
                                <a href="{{ sortUrl('role', $sort, $direction) }}" class="hover:text-gray-500">
                                    Role
                                    @if($sort === 'role')
                                    {{ $direction === 'asc' ? '↑' : '↓' }}
                                    @endif
                                </a>
                            </th>
                            <th class="border p-2">
                                <a href="{{ sortUrl('status', $sort, $direction) }}" class="hover:text-gray-500">
                                    Status
                                    @if($sort === 'status')
                                    {{ $direction === 'asc' ? '↑' : '↓'  }}
                                    @endif
                                </a>
                            </th>
                            <th class="border p-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($users->isEmpty())
                            <tr>
                                <td colspan="5" class="text-center p-4 text-gray-500">
                                    No users found.
                                </td>
                            </tr>
                        @endif
                        @foreach($users as $user)
                            <tr>
                                <td class="border p-2">{{ $user->id }}</td>
                                <td class="border p-2">{{ $user->name }}</td>
                                <td class="border p-2">{{ $user->email }}</td>
                                <td class="border p-2">{{ $user->phone }}</td>
                                <td class="border p-2">{{ $user->role }}</td>
                                <td class="border p-2">
                                    <span class=" py-1 rounded text-white
                                        {{ $user->status === 'approved' ? 'bg-green-600 px-2' : 'bg-red-600 px-3' }}">
                                        {{ $user->status }}
                                    </span>
                                </td>
                                <td class="border p-2 flex gap-2">

                                    @if($user->status === 'approved')
                                        <form method="POST"
                                              action="{{ route('admin.users.reject', $user) }}">
                                            @csrf
                                            <button class="bg-red-600 text-white px-5 py-1 rounded hover:bg-red-700">
                                                Reject
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST"
                                              action="{{ route('admin.users.approve', $user) }}">
                                            @csrf
                                            <input type="hidden" name="role" value="{{ $user->role ?? 'customer' }}">
                                            <button class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">
                                                Approve
                                            </button>
                                        </form>
                                    @endif

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-400">
            Admin Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-6">

            <a href="{{ route('admin.users.pending') }}" class="block p-6 bg-white shadow rounded hover:bg-gray-100">
                <h3 class="text-lg font-semibold">
                    Pending Users
                <span>
                    ({{ $pendingCount }})
                </span>
                </h3>

                <p class="text-gray-600 mt-2">
                    Approve or reject new registrations
                </p>
            </a>
            <a href="{{ route('admin.users.all') }}" class="block p-6 bg-white shadow rounded hover:bg-gray-100">
                <h3 class="text-lg font-semibold">
                    All Users
                    <span>
                    ({{  $allCount }})
                    </span>
                </h3>

                <p class="text-gray-600 mt-2">
                    Manage approved and rejected users
                </p>
            </a>
             <a href="{{ route('admin.activity.index') }}" class="block p-6 bg-white shadow rounded hover:bg-gray-100">
                <h3 class="text-lg font-semibold">
                    Activity Log
                     <span>
                    ({{  $logCount }})
                    </span>
                </h3>

                <p class="text-gray-600 mt-2">
                    Watch activities done on the server
                </p>
            </a>
        </div>
    </div>
</x-app-layout>
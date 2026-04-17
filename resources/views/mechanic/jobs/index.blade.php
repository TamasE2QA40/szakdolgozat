<x-mechanic-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-400">
                My Jobs
            </h2>           
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                    <div class="mb-4 text-green-700 bg-green-100 border border-green-200 p-3 rounded">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 text-red-700 bg-red-100 border border-red-200 p-3 rounded">
                        {{ session('error') }}
                    </div>
                @endif
                <form method="GET" class="mb-4 lex gap-2 relative">
                     <select name="status" class="border rounded p-2">
                        <option value="">All</option>
                        @foreach(['scheduled','in_diagnosis','in_progress','ready','closed'] as $s)
                            <option value="{{ $s }}" @selected($status===$s)>{{ $s }}</option>
                        @endforeach
                    </select>
                    <button class="bg-blue-600 absolute right-0 inset-y-0 text-white px-4 rounded hover:bg-blue-700">
                        Search
                    </button>
                </form>
                <table class="w-full border">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="border p-2 text-left">Scheduled</th>
                            <th class="border p-2 text-left">Vehicle</th>
                            <th class="border p-2 text-left">Customer</th>
                            <th class="border p-2 text-left">Status</th>
                            <th class="border p-2 text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jobs as $job)
                            <tr>
                                <td class="border p-2">{{ \Carbon\Carbon::parse($job->scheduled_at)->format('Y-m-d H:i') }}</td>
                                <td class="border p-2">{{ $job->vehicle->number_plate }} | {{ $job->vehicle->make }} {{ $job->vehicle->model }}</td>
                                <td class="border p-2">{{ $job->customer->name }}</td>
                                <td class="border p-2">{{ $job->status }}</td>
                                <td class="border p-2">
                                    <a class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700" href="{{ route('mechanic.jobs.show', $job) }}">
                                        Open
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-4 text-center text-gray-500">No jobs found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-6">
                    {{ $jobs->links() }}
                </div>

            </div>
        </div>
    </div>
</x-mechanic-layout>

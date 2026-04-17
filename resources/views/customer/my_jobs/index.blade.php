<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-400">
                My Services
            </h2>

            
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="GET" class="mb-4 flex gap-2 relative">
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
                            <th class="border p-2 text-left">Vehicle (Plate)</th>
                            <th class="border p-2 text-left">Scheduled</th>
                            <th class="border p-2 text-left">Est. Repair Time</th>
                            <th class="border p-2 text-left">Status</th>
                            <th class="border p-2 text-left">Work description</th>
                             <th class="border p-2 text-left">Mileage</th>
                            <th class="border p-2 text-left">Total</th>
                            <th class="border p-2 text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jobs as $job)
                            <tr>
                                <td class="border p-2">
                                    <div class="font-semibold">{{ $job->vehicle->number_plate }}</div>
                                    <div class="text-sm text-gray-500">
                                        {{ $job->vehicle->make }} {{ $job->vehicle->model }}
                                    </div>
                                </td>

                                <td class="border p-2">
                                    {{ \Carbon\Carbon::parse($job->scheduled_at)->format('Y-m-d H:i') }}
                                </td>

                                <td class="border p-2">
                                    @php
                                        $etaMap = [
                                            'lt_1w' => 'Less than 1 week',
                                            'w1' => '1 week',
                                            'w2' => '2 weeks',
                                            'gt_2w' => 'More than 2 weeks',
                                        ];
                                    @endphp
                                    {{ $job->estimated_time_bucket ? ($etaMap[$job->estimated_time_bucket] ?? $job->estimated_time_bucket) : '-' }}
                                </td>

                                <td class="border p-2">
                                    {{ $job->status }}
                                </td>

                                <td class="border p-2">
                                    @if($job->work_description)
                                        {{ \Illuminate\Support\Str::limit($job->work_description, 80) }}
                                    @else
                                        <span class="text-gray-500">-</span>
                                    @endif
                                </td>

                                <td class="border p-2">
                                    @if(!is_null($job->mileage))
                                        {{ number_format($job->mileage, 0, '.', ' ') }} Km
                                    @else
                                        <span class="text-gray-500">-</span>
                                    @endif
                                </td>

                                <td class="border p-2">
                                    @if(!is_null($job->total_amount))
                                        {{ number_format($job->total_amount, 0, '.', ' ') }} Ft
                                    @else
                                        <span class="text-gray-500">-</span>
                                    @endif
                                </td>

                                <td class="border p-2">
                                   @if(in_array($job->status, ['ready','closed']) && $job->total_amount)
                                        <form method="POST" action="{{ route('customer.jobs.invoice', $job) }}">
                                         @csrf
                                            <button class="px-3 py-2 bg-gray-800 text-white rounded hover:bg-gray-700">
                                                Számla letöltése
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-4 text-center text-gray-500">
                                    No services found.
                                </td>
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
</x-app-layout>
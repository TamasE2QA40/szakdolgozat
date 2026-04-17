<x-mechanic-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-400">
            Open Service Requests
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                    <div class="mb-4 text-green-700 bg-green-100 border border-green-200 p-3 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="w-full border">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="border p-2 text-left">Created</th>
                            <th class="border p-2 text-left">Customer</th>
                            <th class="border p-2 text-left">Vehicle</th>
                            <th class="border p-2 text-left">Issue</th>
                            <th class="border p-2 text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $r)
                            <tr>
                                <td class="border p-2">{{ $r->created_at->format('Y-m-d H:i') }}</td>
                                <td class="border p-2">
                                    {{ $r->customer->name }}
                                    <div class="text-sm text-gray-500">{{ $r->customer->email }}</div>
                                </td>
                                <td class="border p-2">
                                    {{ $r->vehicle->number_plate }} | {{ $r->vehicle->make }} {{ $r->vehicle->model }}
                                </td>
                                <td class="border p-2">{{ \Illuminate\Support\Str::limit($r->issue_description, 60) }}</td>
                                <td class="border p-2">
                                    <a href="{{ route('mechanic.service_requests.show', $r) }}"
                                       class="underline text-blue-600">
                                        View & Schedule
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-4 text-center text-gray-500">
                                    No open requests.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-6">
                    {{ $requests->links() }}
                </div>

            </div>
        </div>
    </div>
</x-mechanic-layout>
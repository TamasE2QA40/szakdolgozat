<x-mechanic-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-400">
                Vehicles
            </h2>

            <a href="{{ route('mechanic.vehicles.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-500">
                + Add Vehicle
            </a>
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

                <table class="w-full border">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="border p-2 text-left">Plate</th>
                            <th class="border p-2 text-left">Make</th>
                            <th class="border p-2 text-left">Model</th>
                            <th class="border p-2 text-left">Year</th>
                            <th class="border p-2 text-left">Engine</th>
                            <th class="border p-2 text-left">Owner</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vehicles as $vehicle)
                            <tr>
                                <td class="border p-2 font-semibold">{{ $vehicle->number_plate }}</td>
                                <td class="border p-2">{{ $vehicle->make }}</td>
                                <td class="border p-2">{{ $vehicle->model }}</td>
                                <td class="border p-2">{{ $vehicle->year ?? '-' }}</td>
                                <td class="border p-2">
                                    {{ $vehicle->engine ?? '-' }}
                                    @if($vehicle->engine_code)
                                        <span class="text-gray-500">({{ $vehicle->engine_code }})</span>
                                    @endif
                                </td>
                                <td class="border p-2">
                                    {{ $vehicle->owner->name ?? '—' }}
                                    <div class="text-gray-500 text-sm">
                                        {{ $vehicle->owner->email ?? '' }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-4 text-center text-gray-500">
                                    No vehicles found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-6">
                    {{ $vehicles->links() }}
                </div>

            </div>
        </div>
    </div>
</x-mechanic-layout>
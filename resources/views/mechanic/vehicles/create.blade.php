<x-mechanic-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-400">
            Add Vehicle
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if($errors->any())
                    <div class="mb-4 text-red-700 bg-red-100 border border-red-200 p-3 rounded">
                        <ul class="list-disc ml-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('mechanic.vehicles.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block font-medium mb-1">Owner (Customer)</label>
                        <select name="owner_id" class="border rounded w-full p-2">
                            <option value="">Select a customer...</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" @selected(old('owner_id') == $customer->id)>
                                    {{ $customer->name }} ({{ $customer->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-medium mb-1">Number plate</label>
                        <input name="number_plate" value="{{ old('number_plate') }}"
                               class="border rounded w-full p-2" placeholder="ABC-123">
                    </div>

                    <div>
                        <label class="block font-medium mb-1">VIN (optional)</label>
                        <input name="vin" value="{{ old('vin') }}"
                               class="border rounded w-full p-2" placeholder="WVWZZZ1KZ...">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium mb-1">Make</label>
                            <input name="make" value="{{ old('make') }}"
                                   class="border rounded w-full p-2" placeholder="Volkswagen">
                        </div>

                        <div>
                            <label class="block font-medium mb-1">Model</label>
                            <input name="model" value="{{ old('model') }}"
                                   class="border rounded w-full p-2" placeholder="Golf">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-medium mb-1">Year (optional)</label>
                            <input name="year" value="{{ old('year') }}" type="number"
                                   class="border rounded w-full p-2" placeholder="2008">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block font-medium mb-1">Engine (optional)</label>
                            <input name="engine" value="{{ old('engine') }}"
                                   class="border rounded w-full p-2" placeholder="1.9 TDI">
                        </div>
                    </div>

                    <div>
                        <label class="block font-medium mb-1">Engine code (optional)</label>
                        <input name="engine_code" value="{{ old('engine_code') }}"
                               class="border rounded w-full p-2" placeholder="BKC">
                    </div>

                    <div class="flex gap-2">
                        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-500">
                            Save
                        </button>

                        <a href="{{ route('mechanic.vehicles.index') }}"
                           class="px-4 py-2 border rounded">
                            Cancel
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-mechanic-layout>
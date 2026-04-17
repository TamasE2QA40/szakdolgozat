<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-400">
            Request Service Appointment
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                    <div class="mb-4 text-green-700 bg-green-100 border border-green-200 p-3 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 text-red-700 bg-red-100 border border-red-200 p-3 rounded">
                        <ul class="list-disc ml-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('customer.service_requests.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block font-medium mb-1">Vehicle</label>
                        <select name="vehicle_id" class="border rounded w-full p-2">
                            <option value="">Select your vehicle...</option>
                            @foreach($vehicles as $v)
                                <option value="{{ $v->id }}" @selected(old('vehicle_id') == $v->id)>
                                    {{ $v->number_plate }} | {{ $v->make }} {{ $v->model }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-medium mb-1">Issue description</label>
                        <textarea name="issue_description" class="border rounded w-full p-2" rows="5"
                                  placeholder="Describe the issue...">{{ old('issue_description') }}</textarea>
                        <p class="text-sm text-gray-500 mt-1">Minimum 10 characters.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium mb-1">Preferred from (optional)</label>
                            <input type="datetime-local" name="preferred_from" class="border rounded w-full p-2"
                                   value="{{ old('preferred_from') }}">
                        </div>
                        <div>
                            <label class="block font-medium mb-1">Preferred to (optional)</label>
                            <input type="datetime-local" name="preferred_to" class="border rounded w-full p-2"
                                   value="{{ old('preferred_to') }}">
                        </div>
                    </div>

                    <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-500">
                        Submit request
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>

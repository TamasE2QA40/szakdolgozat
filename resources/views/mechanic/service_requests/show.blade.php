<x-mechanic-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-400">
            Schedule Request #{{ $serviceRequest->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-6">

                <div>
                    <div class="text-gray-700 font-semibold">Customer</div>
                    <div>{{ $serviceRequest->customer->name }} ({{ $serviceRequest->customer->email }})</div>
                </div>

                <div>
                    <div class="text-gray-700 font-semibold">Vehicle</div>
                    <div>
                        {{ $serviceRequest->vehicle->number_plate }} — {{ $serviceRequest->vehicle->make }} {{ $serviceRequest->vehicle->model }}
                    </div>
                </div>

                <div>
                    <div class="text-gray-700 font-semibold">Issue</div>
                    <div class="border rounded p-3 bg-gray-50">{{ $serviceRequest->issue_description }}</div>
                </div>

                @if($serviceRequest->preferred_from || $serviceRequest->preferred_to)
                    <div>
                        <div class="text-gray-700 font-semibold">Preferred time</div>
                        <div class="text-gray-600">
                            From: {{ $serviceRequest->preferred_from ?? '-' }} |
                            To: {{ $serviceRequest->preferred_to ?? '-' }}
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="text-red-700 bg-red-100 border border-red-200 p-3 rounded">
                        <ul class="list-disc ml-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="border-t pt-6">
                    <h3 class="font-semibold text-lg mb-3">Schedule</h3>

                    <form method="POST" action="{{ route('mechanic.service_requests.schedule', $serviceRequest) }}" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block font-medium mb-1">Scheduled at</label>
                            <input type="datetime-local" name="scheduled_at" class="border rounded w-full p-2"
                                   value="{{ old('scheduled_at') }}">
                        </div>

                        <div>
                            <label class="block font-medium mb-1">Estimated time (optional)</label>
                            <select name="estimated_time_bucket" class="border rounded w-full p-2">
                                <option value="">-</option>
                                <option value="lt_1w" @selected(old('estimated_time_bucket')==='lt_1w')>Less than 1 week</option>
                                <option value="w1" @selected(old('estimated_time_bucket')==='w1')>1 week</option>
                                <option value="w2" @selected(old('estimated_time_bucket')==='w2')>2 weeks</option>
                                <option value="gt_2w" @selected(old('estimated_time_bucket')==='gt_2w')>More than 2 weeks</option>
                            </select>
                        </div>

                        <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-500">
                            Create Job (Scheduled)
                        </button>
                    </form>
                </div>

                <div class="border-t pt-6">
                    <h3 class="font-semibold text-lg mb-3">Reject request</h3>

                    <form method="POST" action="{{ route('mechanic.service_requests.reject', $serviceRequest) }}" class="space-y-3">
                        @csrf

                        <textarea name="rejected_reason" class="border rounded w-full p-2" rows="3"
                                  placeholder="Reason (optional)">{{ old('rejected_reason') }}</textarea>

                        <button class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-500">
                            Reject
                        </button>
                    </form>
                </div>

                <div>
                    <a class="underline text-blue-600" href="{{ route('mechanic.service_requests.index') }}">
                        ← Back to list
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-mechanic-layout>

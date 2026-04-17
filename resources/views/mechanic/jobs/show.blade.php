@php
    $canStart = now()->greaterThanOrEqualTo(\Carbon\Carbon::parse($job->scheduled_at));
@endphp

<x-mechanic-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-400">
            Job #{{ $job->id }} | {{ $job->vehicle->number_plate }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-6">

                @if(session('success'))
                    <div class="text-green-700 bg-green-100 border border-green-200 p-3 rounded">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="text-red-700 bg-red-100 border border-red-200 p-3 rounded">
                        {{ session('error') }}
                    </div>
                @endif
                @if(!$canStart && $job->status === 'scheduled')
                    <div class="text-yellow-800 bg-yellow-100 border border-yellow-200 p-3 rounded">
                        You can start this job from: <b>{{ \Carbon\Carbon::parse($job->scheduled_at)->format('Y-m-d H:i') }}</b>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <div class="font-semibold">Customer</div>
                        <div>{{ $job->customer->name }} ({{ $job->customer->email }}) ({{ $job->customer->phone }})</div>
                    </div>
                    <div>
                        <div class="font-semibold">Scheduled at</div>
                        <div>{{ \Carbon\Carbon::parse($job->scheduled_at)->format('Y-m-d H:i') }}</div>
                    </div>
                </div>

                <div>
                    <div class="font-semibold">Issue</div>
                    <div class="border rounded p-3 bg-gray-50">
                        {{ $job->serviceRequest->issue_description ?? '-' }}
                    </div>
                </div>

                <div class="border-t pt-6 space-y-3">
                    <div class="font-semibold">Status: {{ $job->status }}</div>

                    <div class="flex flex-wrap gap-2">
                        @if($job->status === 'scheduled' && $canStart)
                            <form method="POST" action="{{ route('mechanic.jobs.status', $job) }}">
                                @csrf
                                <input type="hidden" name="status" value="in_diagnosis">
                                <button class="border rounded px-3 py-2">Start diagnosis</button>
                            </form>
                        @endif

                        @if($job->status === 'in_diagnosis')
                            <form method="POST" action="{{ route('mechanic.jobs.status', $job) }}">
                                @csrf
                                <input type="hidden" name="status" value="in_progress">
                                <button class="border rounded px-3 py-2">Start repair</button>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="border-t pt-6">
                    <h3 class="font-semibold text-lg mb-3">Finish job (Ready)</h3>

                    @if($job->status === 'in_progress')
                        <form method="POST" action="{{ route('mechanic.jobs.finish', $job) }}" class="space-y-3">
                            @csrf

                            <textarea name="work_description" class="border rounded w-full p-2" rows="4"
                                  placeholder="What was done?">{{ old('work_description', $job->work_description) }}</textarea>

                            <input name="mileage" type="number" class="border rounded w-full p-2"
                                   value="{{ old('mileage', $job->mileage) }}"
                                   placeholder="Mileage (Km)">

                            <input name="total_amount" type="number" class="border rounded w-full p-2"
                                   value="{{ old('total_amount', $job->total_amount) }}"
                                   placeholder="Total amount (HUF)">

                            <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                                Mark as Ready
                            </button>
                        </form>
                    @endif
                </div>

                <div class="border-t pt-6">
                    <h3 class="font-semibold text-lg mb-3">Close job (Paid / Completed)</h3>

                    @if($job->status === 'ready')
                        <form method="POST" action="{{ route('mechanic.jobs.close', $job) }}">
                            @csrf
                            <button class="bg-sky-600 text-white px-4 py-2 rounded hover:bg-sky-700">
                                Close Job
                            </button>
                        </form>
                    @endif
                </div>

                <div class=" pt-6 text-right">
                    <a class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700" href="{{ route('mechanic.jobs.index') }}">
                        ← Back to jobs
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-mechanic-layout>

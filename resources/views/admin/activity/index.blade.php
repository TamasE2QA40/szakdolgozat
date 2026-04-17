<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-400">
            Activity Log
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="p-6 text-gray-900">

                    @if($logs->count() === 0)
                        <p class="text-gray-600">There are no logged actions.</p>
                    @else
                        @php
                            $actionLabels = [
                                'user.rejected' => 'User rejected',
                                'user.approved' => 'User approved',
                                'user.registered' => 'New registration',
                                'servicerequest.created' => 'Service Requested',
                                'vehicle.created' => 'Vehicle Created',
                                'job.rejected' => 'Job Rejected',
                                'job.scheduled' => 'Job Scheduled',
                                'job.updated' => 'Job Updated',
                                'job.finished' => 'Job Finished',
                                'job.closed' => 'Job Closed',
                                
                            ];
                            $rejectionReasons = config('rejection_reasons');
                        @endphp

                        <div class="overflow-x-auto">
                            <table class="w-full border">
                                <thead>
                                    <tr>
                                        <th class="border p-2">Created At</th>
                                        <th class="border p-2">By</th>
                                        <th class="border p-2">Action</th>
                                        <th class="border p-2">On</th>
                                        <th class="border p-2">Informations</th>
                                        <th class="border p-2 text-right">Log ID</th>
                                    </tr>
                                </thead>

                                <tbody>
                                @foreach($logs as $log)
                                    @php
                                        $meta = $log->meta ?? [];
                                        $actorName = $log->actor->name ?? $log->actor->email ?? 'System';

                                        $actionText = $actionLabels[$log->action] ?? $log->action;

                                        // Subject text
                                        $subjectText ='#' . $log->subject->id . ' | ' . $log->subject->name;

                                        // Details
                                        $detailsParts = [];

                                        if (($meta['request'] ?? null)) {
                                            $detailsParts[] = '#' . ($meta['request'] ?? '-') . ' request ';
                                            $subjectText ='-';
                                        }

                                        if (($meta['created_vehicle'] ?? null) || ($meta['owner'] ?? null)) {
                                            $detailsParts[] = 'Created: ' . ($meta['created_vehicle'] ?? '-') . ' | Owner: #' . $log->subject->owner_id . ' ' . ($meta['owner'] ?? '-');
                                            $subjectText ='-';
                                        }

                                        if (($meta['by'] ?? null) || ($meta['on'] ?? null)) {
                                            $detailsParts[] = 'Requested on: ' . ($meta['on'] ?? '-') . ' | By: #' . $log->subject->customer_id . ' ' . ($meta['by'] ?? '-');
                                            $subjectText ='-';
                                        }

                                        if (($meta['from'] ?? null) || ($meta['to'] ?? null)) {
                                            $detailsParts[] = 'Status: ' . ($meta['from'] ?? '-') . ' → ' . ($meta['to'] ?? '-');
                                        }

                                        if (($meta['vehicle'] ?? null)) {
                                            $detailsParts[] = ($meta['vehicle'] ?? '-') . ' vehicle';
                                            $subjectText ='-';
                                        }

                                        if (!empty($meta['reason'])) {
                                            $detailsParts[] = 'Reason: ' . ($rejectionReasons[$meta['reason']] ?? $meta['reason']);
                                        }

                                        if (!empty($meta['note'])) {
                                            $detailsParts[] = 'Note ' . $meta['note'];
                                        }

                                        $detailsText = count($detailsParts) ? implode(' • ', $detailsParts) : '-';
                                    @endphp

                                    <tr>
                                        <td class="border p-2 text-gray-600">
                                            {{ $log->created_at->format('Y-m-d H:i') }}
                                        </td>
                                        <td class="border p-2">
                                            {{ $actorName }}
                                        </td>
                                        <td class="border p-2 font-semibold">
                                            {{ $actionText }}
                                        </td>
                                        <td class="border p-2">
                                            {{ $subjectText }}
                                        </td>
                                        <td class="border p-2 text-gray-600">
                                            {{ $detailsText }}
                                        </td>
                                        <td class="border p-2 text-right text-gray-500">
                                            #{{ $log->id }}
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $logs->links() }}
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
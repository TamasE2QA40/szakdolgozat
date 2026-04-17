
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-400">
            Calendar
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4 ">

            <div class="bg-white shadow-sm sm:rounded-lg p-4">
                <label class="text-lg text-gray-600 mr-2 font-semibold">Filter status</label>
                <select id="statusFilter" class="border rounded px-2 py-1">
                    <option value="">All</option>
                    <option value="scheduled">scheduled</option>
                    <option value="in_diagnosis">in_diagnosis</option>
                    <option value="in_progress">in_progress</option>
                    <option value="ready">ready</option>
                    <option value="closed">closed</option>
                </select>

                <div id="calendar">
                    
                </div>
                <div class="text-center grid grid-cols-1 md:grid-cols-5 gap-6 font-semibold mt-4"> 
                    <p>
                        <a style="color:#3B82F6">∎</a> Scheduled
                    </p>
                    <p>
                       <a style="color:#F97316">∎</a> In Diagnosis
                    </p>
                    <p> 
                       <a style="color:#EAB308">∎</a> In Progress
                    </p>
                    <p> 
                       <a style="color:#22C55E">∎</a> Ready
                    </p>
                    <p>
                       <a style="color:#6B7280">∎</a> Closed
                    </p>

                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const calendarEl = document.getElementById('calendar');
            const statusFilter = document.getElementById('statusFilter');

            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'timeGridWeek',
                timeZone: 'Europe/Budapest',
                firstDay: 1,
                nowIndicator: true,
                allDaySlot: false,
                slotMinTime: "8:00:00",
                slotMaxTime: "20:00:00",
                slotDuration: "00:20:00",
                slotLabelInterval: "01:00",
                slotEventOverlap: false,
                eventOverlap: false,
                height: 'auto',
                events: function(fetchInfo, successCallback, failureCallback) {
                    const url = new URL("{{ route('mechanic.calendar.events') }}", window.location.origin);
                    url.searchParams.set('start', fetchInfo.startStr);
                    url.searchParams.set('end', fetchInfo.endStr);
                    if (statusFilter.value) url.searchParams.set('status', statusFilter.value);

                    fetch(url)
                        .then(r => r.json())
                        .then(successCallback)
                        .catch(failureCallback);
                },
            });

            statusFilter.addEventListener('change', () => calendar.refetchEvents());
            calendar.render();
        });
    </script>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        {{ $header ?? '' }}
    </x-slot>


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 relative">

            {{-- MAIN --}}
            <div class="">
                {{ $slot }}
            </div>

            {{-- SIDEBAR --}}
            <aside class="hidden lg:block fixed right-0 top-28 rounded-bl-md w-[550px] h-auto py-5 bg-gray-800">
                <div class="shadow-sm p-4 text-white">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-semibold text-gray-400">Calendar</h3>
                        <a href="{{ route('mechanic.calendar.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-500">
                            Open
                        </a>
                    </div>

                    <div id="calendarSidebar"></div>
                    <div class="text-center text-sm grid grid-cols-1 md:grid-cols-5 gap-3 font-semibold mt-4"> 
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
            </aside>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const el = document.getElementById('calendarSidebar');
            if (!el) return;

            const calendar = new FullCalendar.Calendar(el, {
                initialView: 'dayGridMonth',
                firstDay: 1,
                height: 600,
                headerToolbar: { left: 'prev,next', center: 'title', right: '' },
                events: "{{ route('mechanic.calendar.events') }}",
            });

            calendar.render();
        });
    </script>
</x-app-layout>
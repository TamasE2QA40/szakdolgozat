<x-mechanic-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-400">
            Mechanic Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-12">
            <a href="{{ route('mechanic.vehicles.index') }}" class="block p-6 bg-white shadow rounded hover:bg-gray-100">
                <h3 class="text-lg font-semibold">
                    Vehicles DataBank
                

                </h3>
                <p class="text-gray-600 mt-2">
                    Lists all created vehicles 
                </p>
            </a>
            
            <a href="{{ route('mechanic.vehicles.create') }}" class="block p-6 bg-white shadow rounded hover:bg-gray-100">
                <h3 class="text-lg font-semibold">
                    Create new vehicle
                
                </h3>
                <p class="text-gray-600 mt-2">
                    Store a new vehicle with an existing owner
                </p>
            </a>
            <a href="{{ route('mechanic.service_requests.index') }}" class="block p-6 bg-white shadow rounded hover:bg-gray-100">
                <h3 class="text-lg font-semibold">
                    Open requests
                
                </h3>
                <p class="text-gray-600 mt-2">
                    Lists all opened repair requests 
                </p>
            </a>
            <a href="{{ route('mechanic.jobs.index') }}" class="block p-6 bg-white shadow rounded hover:bg-gray-100">
                <h3 class="text-lg font-semibold">
                    Scheduled Jobs
                
                </h3>
                <p class="text-gray-600 mt-2">
                    Lists all your scheduled jobs 
                </p>
            </a>
           

        </div>
    </div>
</x-mechanic-layout>
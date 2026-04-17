<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-400">
            Customer Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="{{ route('customer.service_requests.create') }}" class="block p-6 bg-white shadow rounded hover:bg-gray-100">
                <h3 class="text-lg font-semibold">
                    Request repair
                
                </h3>
                <p class="text-gray-600 mt-2">
                    Creates an open request to service your car(s) for mechanics 
                </p>
            </a>

             <a href="{{ route('customer.my_jobs.index') }}" class="block p-6 bg-white shadow rounded hover:bg-gray-100">
                <h3 class="text-lg font-semibold">
                    My services
                
                </h3>
                <p class="text-gray-600 mt-2">
                    Lists all your services done or scheduled
                </p>
            </a>
           
        </div>
    </div>
</x-app-layout>
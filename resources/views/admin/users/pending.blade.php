<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-400">
           Pending Users
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

            @if(session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                    {{ session('error') }}
                </div>
            @endif

                <table class="w-full border">
                    <thead>
                        <tr>
                            <th class="border p-2">Name</th>
                            <th class="border p-2">Email</th>
                            <th class="border p-2">Phone</th>
                            <th class="border p-2">Role</th>
                            <th class="border p-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td class="border p-2">{{ $user->name }}</td>
                                <td class="border p-2">{{ $user->email }}</td>
                                <td class="border p-2">{{ $user->phone }}</td>
                                 <form method="POST" action="{{ route('admin.users.approve', $user) }}">
                                     @csrf 
                                <td class="border p-2">
                                        <select name="role" class="border rounded">
                                            <option value="customer">Customer</option>
                                            <option value="mechanic">Mechanic</option>
                                            <option value="admin">Admin</option>
                                        </select>
                                </td>
                                <td class="border p-2 flex gap-2">   
                                        <button class="bg-green-600 text-white px-3 h-10 rounded hover:bg-green-700">
                                            Approve
                                        </button>
                                    </form>
                                     <form method="POST" action="{{ route('admin.users.reject', $user) }}">
                                     @csrf 
                                       
                                        <button class="bg-red-600 text-white px-5 py-2 rounded hover:bg-red-700">
                                            Reject
                                        </button>

                                         <select class="border rounded" name="rejected_reason">
                                            <option value="invalid_data">Invalid Data(s)</option>
                                            <option value="unknown">Unknown Registration</option>
                                            <option value="duplicate">Duplicated Registration</option>
                                            <option value="suspicious">Suspicious Registration</option>
                                            <option value="other">Other</option>
                                        </select>

                                        <!-- Popup window for Other reason -->
                                        <div id="otherReasonPopup" class="hidden fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center animate-fade-in">
                                            <div class="bg-white p-6 rounded shadow-lg animate-fade-in delay-1000">
                                                <h3 class="text-lg font-semibold mb-4">Please specify the reason for rejection:</h3>
                                                <textarea name="rejected_note" class="w-full border rounded p-2 mb-4" rows="4" placeholder="Write your reason here..."></textarea>
                                                <button type="submit" class="bg-red-600 text-white px-5 py-2 rounded hover:bg-red-700">
                                                    Submit
                                                </button>
                                            </div>
                                        </div>
                                         <script>
                                            document.querySelector('select[name="rejected_reason"]').addEventListener('change', function() {
                                                if (this.value === 'other') {
                                                    document.getElementById('otherReasonPopup').classList.remove('hidden');
                                                    document.querySelector('textarea[name="rejected_note"]').setAttribute('required', 'required');
                                                } else {
                                                    document.getElementById('otherReasonPopup').classList.add('hidden');
                                                    document.querySelector('textarea[name="rejected_note"]').removeAttribute('required');
                                                }
                                            });
                                        </script>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center p-4">
                                    There are no users to be allowed.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
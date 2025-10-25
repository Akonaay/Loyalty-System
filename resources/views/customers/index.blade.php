<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">Customers</h2>
    </x-slot>

    <div class="mt-6 mx-auto sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-4">
            <a href="{{ route('customers.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">Add Customer</a>
            <form action="{{ route('customers.index') }}" method="GET" class="flex items-center space-x-2">
                <input type="text" name="search" placeholder="Search..." value="{{ request('search') }}" class="border-gray-300 rounded-lg px-3 py-2 w-64 focus:ring-blue-500 focus:border-blue-500">
                <button class="bg-gray-700 text-white px-3 py-2 rounded-lg hover:bg-gray-800">Search</button>
            </form>
        </div>

        <div class="overflow-x-auto bg-white rounded-xl shadow border">
            <table class="min-w-full text-sm text-left text-gray-600">
                <thead class="bg-gray-100 text-gray-800 uppercase text-xs font-semibold">
                    <tr>
                        {{-- <th class="px-6 py-3">#</th> --}}
                        <th class="px-6 py-3">Title</th>
                        <th class="px-6 py-3">Name</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">Phone</th>
                        <th class="px-6 py-3">Address</th>
                        <th class="px-6 py-3">Region</th>
                        <th class="px-6 py-3">Card No</th>
                        {{-- <th class="px-6 py-3">Fav Jewellers</th> --}}
                        <th class="px-6 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- @dd($customers) --}}

                    @foreach ($customers as $customer)
                        <tr>
                            {{-- <td class="px-6 py-3">{{ $customer->id }}</td> --}}
                            <td class="px-6 py-3">{{ $customer->title }}</td>
                            <td class="px-6 py-3">{{ $customer->name }}</td>
                            <td class="px-6 py-3">{{ $customer->email }}</td>
                            <td class="px-6 py-3">{{ $customer->phone }}</td>
                            <td class="px-6 py-3">{{ $customer->address }}</td>
                            <td class="px-6 py-3">{{ $customer->region }}</td>
                            <td class="px-6 py-3 font-semibold">{{ $customer->card_number }}</td>
                            {{-- <td class="px-6 py-3">{{ $customer->favorite_jewellers }}</td> --}}

                            <td class="px-6 py-3 flex space-x-2">
                                <a href="{{ route('customers.show', $customer->id) }}" class="text-blue-600 hover:underline">View</a>
                                <a href="{{ route('customers.edit', $customer->id) }}" class="text-yellow-600 hover:underline">Edit</a>
                                <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" onsubmit="return confirm('Delete this customer?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>

                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $customers->links() }}</div>
    </div>
</x-app-layout>

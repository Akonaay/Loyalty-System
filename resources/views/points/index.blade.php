<x-app-layout>
    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-4">
            <a href="{{ route('dashboard') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Back</a>
            <h2 class="text-lg font-semibold">Customer Points Overview</h2>
            <a href="{{ route('purchases.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Add Purchase</a>
        </div>
            <div class="bg-white shadow sm:rounded-lg p-6">

                <table class="min-w-full border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left">Customer</th>
                            <th class="px-4 py-2 text-left">Email</th>
                            <th class="px-4 py-2 text-left">Total Points</th>
                            <th class="px-4 py-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customers as $customer)

                            @php
                                $totalPoints = $customer->points->sum('points_earned') - $customer->points->sum('points_redeemed');
                            @endphp
                            <tr class="border-b">
                                <td class="px-4 py-2">{{ $customer->name }}</td>
                                <td class="px-4 py-2">{{ $customer->email }}</td>
                                <td class="px-4 py-2 font-bold">{{ $totalPoints }}</td>
                                <td class="px-4 py-2 space-x-2">
                                    <a href="{{ route('points.history', $customer->id) }}" class="bg-blue-600 text-white px-3 py-1 rounded">History</a>
                                    <form method="POST" action="{{ route('points.redeem', $customer->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded">Redeem</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

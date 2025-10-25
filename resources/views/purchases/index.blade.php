
<x-app-layout>
    <x-slot name="header" >
        <h2 class="text-2xl max-w-6xl mx-auto sm:px-6 lg:px-8 font-bold text-gray-800">
            Purchases Overview
        </h2>
    </x-slot>

    <div class="py-6">


        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <a href="{{ route('dashboard') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Back</a>
                    <h3 class="text-lg font-semibold">All Purchases</h3>
                    <a href="{{ route('purchases.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Add Purchase</a>
                </div>

                <table class="min-w-full text-sm divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount (Tsh)</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Points</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($purchases as $purchase)
                            <tr>
                                <td class="px-6 py-4">{{ $purchase->customer->name }}</td>
                                <td class="px-6 py-4">{{ $purchase->name }}</td>
                                <td class="px-6 py-4">{{ $purchase->description }}</td>
                                <td class="px-6 py-4">{{ number_format($purchase->total_amount, 2) }}</td>
                                <td class="px-6 py-4 text-blue-600 font-semibold">{{ $purchase->points_earned }}</td>
                                <td class="px-6 py-4">{{ $purchase->purchased_at->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('purchases.show', $purchase->id) }}" class="text-indigo-600 hover:text-indigo-900">View</a>
                                    <form action="{{ route('purchases.destroy', $purchase->id) }}" method="POST" onsubmit="return confirm('Delete this purchase?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-6">
                    {{ $purchases->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

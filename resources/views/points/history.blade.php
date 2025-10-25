<x-app-layout>
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">
                <h2 class="text-xl font-semibold mb-4">{{ $customer->name }} - Point History</h2>

                <table class="min-w-full border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left">Points Earned</th>
                            <th class="px-4 py-2 text-left">Points Redeemed</th>
                            <th class="px-4 py-2 text-left">Discount</th>
                            <th class="px-4 py-2 text-left">Status</th>
                            <th class="px-4 py-2 text-left">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customer->points as $point)
                            <tr class="border-b">
                                <td class="px-4 py-2">{{ $point->points_earned }}</td>
                                <td class="px-4 py-2">{{ $point->points_redeemed }}</td>
                                <td class="px-4 py-2">{{ $point->discount_value }}</td>
                                <td class="px-4 py-2 capitalize">{{ $point->redemption_status }}</td>
                                <td class="px-4 py-2">{{ $point->created_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    <a href="{{ route('points.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded">Back</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

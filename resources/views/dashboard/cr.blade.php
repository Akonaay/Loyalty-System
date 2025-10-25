<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h2 class="text-2xl font-semibold text-gray-700 mb-6">Agent Dashboard</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="bg-blue-100 rounded-xl p-6 text-center shadow">
                    <h3 class="text-gray-600 text-sm uppercase mb-2">Points Earned</h3>
                    <p class="text-3xl font-bold text-blue-700">{{ $pointsEarned }}</p>
                </div>

                <div class="bg-green-100 rounded-xl p-6 text-center shadow">
                    <h3 class="text-gray-600 text-sm uppercase mb-2">Points Redeemed</h3>
                    <p class="text-3xl font-bold text-green-700">{{ $pointsRedeemed }}</p>
                </div>

                <div class="bg-yellow-100 rounded-xl p-6 text-center shadow">
                    <h3 class="text-gray-600 text-sm uppercase mb-2">Customers</h3>
                    <p class="text-3xl font-bold text-yellow-700">{{ $customersCount }}</p>
                </div>

                <div class="bg-purple-100 rounded-xl p-6 text-center shadow">
                    <h3 class="text-gray-600 text-sm uppercase mb-2">Purchases</h3>
                    <p class="text-3xl font-bold text-purple-700">{{ $purchasesCount }}</p>
                </div>
            </div>

            <div class="mt-10 bg-white p-6 rounded-xl shadow">
                <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <a href="{{ route('customers.index') }}" class="bg-blue-600 text-white px-4 py-3 rounded-lg text-center hover:bg-blue-700">
                        Customers List
                    </a>

                    <a href="{{ route('purchases.index') }}" class="bg-indigo-600 text-white px-4 py-3 rounded-lg text-center hover:bg-indigo-700">
                        Purchases List
                    </a>

                    <a href="{{ route('points.index') }}" class="bg-green-600 text-white px-4 py-3 rounded-lg text-center hover:bg-green-700">
                        Points Earned List
                    </a>

                    {{-- <a href="{{ route('points.redeem', ['id' => Auth::id()]) }}" class="bg-red-600 text-white px-4 py-3 rounded-lg text-center hover:bg-red-700">
                        Redeem Points
                    </a> --}}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">Admin Dashboard</h2>
    </x-slot>

    <div class="grid @container grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-6">
        <!-- Total Customers -->
        <div class="bg-blue-600 text-white p-6 rounded-2xl shadow-lg">
            <h3 class="text-lg font-semibold mb-2">Total Customers</h3>
            <p class="text-3xl font-bold">{{ number_format($totalCustomers) }}</p>
        </div>

        <!-- Total Purchases -->
        <div class="bg-green-600 text-white p-6 rounded-2xl shadow-lg">
            <h3 class="text-lg font-semibold mb-2">Total Purchases</h3>
            <p class="text-3xl font-bold">{{ number_format($totalPurchases) }}</p>
        </div>

        <!-- Points Earned -->
        <div class="bg-yellow-500 text-white p-6 rounded-2xl shadow-lg">
            <h3 class="text-lg font-semibold mb-2">Points Earned</h3>
            <p class="text-3xl font-bold">{{ number_format($totalPointsEarned) }}</p>
        </div>

        <!-- Points Redeemed -->
        <div class="bg-red-600 text-white p-6 rounded-2xl shadow-lg">
            <h3 class="text-lg font-semibold mb-2">Points Redeemed</h3>
            <p class="text-3xl font-bold">{{ number_format($totalPointsRedeemed) }}</p>
        </div>
    </div>

    <!-- Manage Users & Customers -->
    <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-6">


        <div class="p-6 bg-white rounded-xl shadow border">
            <h3 class="text-lg font-semibold text-gray-800 mb-3">Customer Overview</h3>
            <p class="text-gray-600 mb-4">View customer list, purchases and points data.</p>
            <a href="{{ route('customers.index') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">View Customers</a>
        </div>

        <div class="p-6 bg-white rounded-xl shadow border">
            <h3 class="text-lg font-semibold text-gray-800 mb-3">Customer Purchases</h3>
            <p class="text-gray-600 mb-4">Create or remove customer purchase.</p>
            <a href="{{ route('purchases.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">Manage Purchases</a>
        </div>

         <div class="p-6 bg-white rounded-xl shadow border">
            <h3 class="text-lg font-semibold text-gray-800 mb-3">Customer Points</h3>
            <p class="text-gray-600 mb-4">View customer list and points data.</p>
            <a href="{{ route('points.index') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">Customer Points Overview</a>
        </div>
    </div>


    </x-app-layout>

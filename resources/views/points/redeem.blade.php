<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6 text-center">
                <h2 class="text-xl font-semibold mb-4">Redeem Points</h2>
                <p class="mb-4">You currently have <strong>{{ $availablePoints }}</strong> points.</p>
                <form method="POST" action="{{ route('points.redeem', $customer->id) }}">
                    @csrf
                    <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded">Confirm Redeem</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

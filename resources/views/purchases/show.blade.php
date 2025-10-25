<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Purchase Details') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg p-6 space-y-4">
                <p><strong>Customer:</strong> {{ $purchase->customer->name }}</p>
                <p><strong>Item Name:</strong> {{ $purchase->name }}</p>
                <p><strong>Description:</strong> {{ $purchase->description }}</p>
                <p><strong>Amount (Tsh):</strong>  {{ number_format($purchase->total_amount, 2) }}</p>
                <p><strong>Points Earned:</strong> {{ $purchase->points_earned }}</p>
                <p><strong>Purchased At:</strong> {{ $purchase->purchased_at->format('d M Y, h:i A') }}</p>

                <div class="flex justify-end mt-4">
                    <a href="{{ route('purchases.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">Back</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


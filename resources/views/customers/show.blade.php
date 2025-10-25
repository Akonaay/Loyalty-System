<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Customer Details') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 space-y-4">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <strong>Title:</strong> {{ $customer->title }}
                    </div>
                    <div>
                        <strong>Name:</strong> {{ $customer->name }}
                    </div>
                    <div>
                        <strong>Email:</strong> {{ $customer->email }}
                    </div>
                    <div>
                        <strong>Phone:</strong> {{ $customer->phone }}
                    </div>
                    <div>
                        <strong>Region:</strong> {{ $customer->region }}
                    </div>
                    <div>
                        <strong>Address:</strong> {{ $customer->address }}
                    </div>
                    <div>
                        <strong>Card Number:</strong> {{ $customer->card_number }}
                    </div>
                    <div>
                        <strong>Favorite Jewellers:</strong>
                        {{ implode(', ', json_decode($customer->favorite_jewellers ?? '[]', true)) }}
                    </div>
                </div>

                <div class="flex justify-end gap-4 mt-6">
                    <a href="{{ route('customers.edit', $customer->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        Edit
                    </a>
                    <a href="{{ route('customers.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                        Back
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>

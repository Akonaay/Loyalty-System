<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl max-w-6xl mx-auto sm:px-6 lg:px-8 font-bold text-gray-800t">
            {{ __('Add Purchase') }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto sm:px-6 lg:px-8 py-5">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-4">
                <a href="{{ route('purchases.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Back</a>
                <h3 class="text-lg font-semibold">Purchase Form</h3>
                <a href="{{ route('customers.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Add Customer</a>
            </div>
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <form method="POST" action="{{ route('purchases.store') }}" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="customer_id" value="Customer" />
                        <select name="customer_id" id="customer_id" class="w-full rounded-lg border-gray-300" required>
                            <option value="">-- Select Customer --</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <x-input-label for="name" value="Item Name" />
                        <x-text-input id="name" name="name" type="text" class="w-full" required />
                    </div>


                    <div>
                        <x-input-label for="description" value="Item Description" />
                        <x-text-input id="description" name="description" type="text" class="w-full" required />
                    </div>

                    <div>
                        <x-input-label for="amount" value="Amount (Tsh)" />
                        <x-text-input id="amount" name="total_amount" type="number" step="0.01" class="w-full" required />
                    </div>

                    <div class="flex justify-end space-x-4">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Save</button>
                        <a href="{{ route('purchases.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

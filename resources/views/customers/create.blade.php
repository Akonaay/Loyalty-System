<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl max-w-6xl mx-auto sm:px-6 lg:px-8 font-bold text-gray-800">Add Customer</h2>
    </x-slot>

    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 py-5">


        <div class="flex justify-between items-center mb-4">
                    <a href="{{ route('customers.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Back</a>
                    <h3 class="text-lg font-semibold">Customer Form</h3>
                    <a href="{{ route('purchases.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Add Purchase</a>
                </div>

        <form method="POST" action="{{ route('customers.store') }}"  class="bg-white rounded-xl shadow p-6 mt-6 space-y-5">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <x-input-label for="title" value="Title" />
                <input type="radio" name="title" value="ms" id="ms" required />
                <label for="Ms">Ms</label>
                <input type="radio"  name="title" value="mrs" id="mrs" required />
                <label for="Mrs">Mrs</label>
                <input type="radio"  name="title" value="mr" id="mr"  required />
                <label for="Mr">Mr</label>

            </div>

            <div>
                <x-input-label for="name" value="Full Name" />
                <x-text-input name="name" id="name" type="text" class="w-full" required />
            </div>

            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input name="email" id="email" type="email" class="w-full" required />
            </div>

            <div>
                <x-input-label for="phone" value="Phone" />
                <x-text-input name="phone" id="phone" type="text" class="w-full" required />
            </div>

            <div>
                <x-input-label for="region" value="Region" />
                <x-text-input name="region" id="region" type="text" class="w-full" required />
            </div>

            <div>
                <x-input-label for="address" value="Address" />
                <x-text-input name="address" id="address" type="text" class="w-full" required />
            </div>

            <div>
                <x-input-label for="favorite_jewellers" value="Favorite Jewellers" />
                <select multiple name="favorite_jewellers[]" id="favorite_jewellers" class="w-full rounded-lg border-gray-300">
                    <option value="Goldsmith">Goldsmith</option>
                    <option value="Tiffany">Tiffany</option>
                    <option value="Cartier">Cartier</option>
                    <option value="Rolex">Rolex</option>
                    <option value="Pandora">Pandora</option>
                </select>
                <small class="text-gray-500">Hold Ctrl (Windows) or Command (Mac) to select multiple.</small>
            </div>
        </div>

        <div class="flex justify-end">
             <button type="submit" class="bg-blue-600 text-md text-white px-4 py-1 mr-2 rounded-lg hover:bg-blue-700 p">Save</button>
             <a href="{{ route('customers.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">Cancel</a>
        </div>

    </form>
    </div>


</x-app-layout>

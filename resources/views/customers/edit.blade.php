<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Customer') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

                <form method="POST" action="{{ route('customers.update', $customer->id) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <x-input-label for="title" value="Title" />
                            <div class="flex items-center space-x-4 mt-2">
                                <label><input type="radio" name="title" value="Ms" {{ $customer->title === 'Ms' ? 'checked' : '' }}> Ms</label>
                                <label><input type="radio" name="title" value="Mrs" {{ $customer->title === 'Mrs' ? 'checked' : '' }}> Mrs</label>
                                <label><input type="radio" name="title" value="Mr" {{ $customer->title === 'Mr' ? 'checked' : '' }}> Mr</label>
                            </div>
                        </div>

                        <div>
                            <x-input-label for="name" value="Full Name" />
                            <x-text-input name="name" id="name" type="text" value="{{ old('name', $customer->name) }}" class="w-full" required />
                        </div>

                        <div>
                            <x-input-label for="email" value="Email" />
                            <x-text-input name="email" id="email" type="email" value="{{ old('email', $customer->email) }}" class="w-full" required />
                        </div>

                        <div>
                            <x-input-label for="phone" value="Phone" />
                            <x-text-input name="phone" id="phone" type="text" value="{{ old('phone', $customer->phone) }}" class="w-full" />
                        </div>

                        <div>
                            <x-input-label for="region" value="Region" />
                            <x-text-input name="region" id="region" type="text" value="{{ old('region', $customer->region) }}" class="w-full" />
                        </div>

                        <div>
                            <x-input-label for="address" value="Address" />
                            <x-text-input name="address" id="address" type="text" value="{{ old('address', $customer->address) }}" class="w-full" />
                        </div>

                        <div>
                            <x-input-label for="favorite_jewellers" value="Favorite Jewellers" />
                            <select multiple name="favorite_jewellers[]" id="favorite_jewellers" class="w-full rounded-lg border-gray-300">
                                @php
                                    $selectedJewellers = json_decode($customer->favorite_jewellers ?? '[]', true);
                                @endphp
                                @foreach (['Goldsmith', 'Tiffany', 'Cartier', 'Rolex', 'Pandora'] as $jeweller)
                                    <option value="{{ $jeweller }}" {{ in_array($jeweller, $selectedJewellers) ? 'selected' : '' }}>
                                        {{ $jeweller }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-gray-500">Hold Ctrl (Windows) or Command (Mac) to select multiple.</small>
                        </div>

                    </div>

                    <div class="flex justify-end space-x-4">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Update</button>
                        <a href="{{ route('customers.show', $customer->id) }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">Cancel</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>

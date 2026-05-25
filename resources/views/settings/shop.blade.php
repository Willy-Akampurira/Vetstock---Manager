<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Shop Information Settings
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-4 p-3 rounded bg-green-100 text-green-700 text-xs">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow rounded p-6 space-y-6">
                <form action="{{ route('settings.shop.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <!-- Shop Name -->
                    <div>
                        <label for="shop_name" class="block text-lg font-medium text-gray-700">Shop Name</label>
                        <input type="text" name="shop_name" id="shop_name"
                               value="{{ old('shop_name', $shopName) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-l">
                        @error('shop_name')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Shop Address -->
                    <div>
                        <label for="shop_address" class="block text-lg font-medium text-gray-700">Shop Address</label>
                        <input type="text" name="shop_address" id="shop_address"
                               value="{{ old('shop_address', $shopAddress) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-l">
                        @error('shop_address')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Shop Contact -->
                    <div>
                        <label for="shop_contact" class="block text-lg font-medium text-gray-700">Shop Contact</label>
                        <input type="text" name="shop_contact" id="shop_contact"
                               value="{{ old('shop_contact', $shopContact) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-l">
                        @error('shop_contact')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button type="submit"
                                class="px-4 py-2 bg-green-600 text-white rounded-md shadow hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 text-l">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>

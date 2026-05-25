<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Receipt Settings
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
                <form action="{{ route('settings.receipt.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <!-- Business Name -->
                    <div>
                        <label for="receipt_business" class="block text-lg font-medium text-gray-700">Business Name</label>
                        <input type="text" name="receipt_business" id="receipt_business"
                               value="{{ old('receipt_business', $receiptBusiness) }}"
                               placeholder="e.g. VetStock Pharmacy"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-l">
                        @error('receipt_business')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Contact -->
                    <div>
                        <label for="receipt_contact" class="block text-lg font-medium text-gray-700">Contact</label>
                        <input type="text" name="receipt_contact" id="receipt_contact"
                               value="{{ old('receipt_contact', $receiptContact) }}"
                               placeholder="e.g. +256 700 123456"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-l">
                        @error('receipt_contact')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div>
                        <label for="receipt_address" class="block text-lg font-medium text-gray-700">Address</label>
                        <input type="text" name="receipt_address" id="receipt_address"
                               value="{{ old('receipt_address', $receiptAddress) }}"
                               placeholder="e.g. Mitooma Town, Uganda"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-l">
                        @error('receipt_address')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Footer Message -->
                    <div>
                        <label for="receipt_footer" class="block text-lg font-medium text-gray-700">Footer Message</label>
                        <input type="text" name="receipt_footer" id="receipt_footer"
                               value="{{ old('receipt_footer', $receiptFooter) }}"
                               placeholder="e.g. Thank you for your business!"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-l">
                        @error('receipt_footer')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button type="submit"
                                class="px-4 py-2 bg-green-600 text-white rounded-md shadow hover:bg-green-700 focus:outline-none text-l focus:ring-2 focus:ring-green-500">
                            Save Receipt Settings
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>

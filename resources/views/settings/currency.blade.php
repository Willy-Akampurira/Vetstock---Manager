<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Currency Settings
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
                <form action="{{ route('settings.currency.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <!-- Currency Code -->
                    <div>
                        <label for="currency_code" class="block text-lg font-medium text-gray-700">Currency Code</label>
                        <input type="text" name="currency_code" id="currency_code"
                               value="{{ old('currency_code', $currencyCode) }}"
                               placeholder="e.g. UGX, USD"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-l">
                        @error('currency_code')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Currency Symbol -->
                    <div>
                        <label for="currency_symbol" class="block text-lg font-medium text-gray-700">Currency Symbol</label>
                        <input type="text" name="currency_symbol" id="currency_symbol"
                               value="{{ old('currency_symbol', $currencySymbol) }}"
                               placeholder="e.g. Shs, $"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-l">
                        @error('currency_symbol')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button type="submit"
                                class="px-4 py-2 bg-green-600 text-white rounded-md shadow hover:bg-green-700 focus:outline-none text-l focus:ring-2 focus:ring-green-500">
                            Save Currency Settings
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>

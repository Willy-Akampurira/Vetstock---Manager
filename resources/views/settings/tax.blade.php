<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tax Settings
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
                <form action="{{ route('settings.tax.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <!-- Tax Rate -->
                    <div>
                        <label for="tax_rate" class="block text-lg font-medium text-gray-700">Tax Rate (%)</label>
                        <input type="number" step="0.01" name="tax_rate" id="tax_rate"
                               value="{{ old('tax_rate', $taxRate) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-l">
                        @error('tax_rate')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tax Inclusive -->
                    <div class="flex items-center">
                        <input type="checkbox" name="tax_inclusive" id="tax_inclusive" value="1"
                               @if(old('tax_inclusive', $taxInclusive)) checked @endif
                               class="h-5 w-5 text-green-600 border-gray-300 rounded focus:ring-green-500">
                        <label for="tax_inclusive" class="ml-2 block text-l text-gray-700">
                            Prices are tax inclusive
                        </label>
                    </div>
                    @error('tax_inclusive')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror

                    <!-- Submit Button -->
                    <div>
                        <button type="submit"
                                class="px-4 py-2 bg-green-600 text-white rounded-md shadow hover:bg-green-700 focus:outline-none text-l focus:ring-2 focus:ring-green-500">
                            Save Tax Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

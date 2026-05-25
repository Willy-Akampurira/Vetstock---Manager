<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Stock Lot
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('inventory.stock-lots.update', $lot->id) }}">
                    @csrf
                    @method('PUT')

                    {{-- Drug Name (read-only) --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium text-lg">Drug Name</label>
                        <input type="text" value="{{ $lot->drug->name }}" disabled
                               class="w-full bg-gray-100 border-gray-300 rounded-md text-gray-600 cursor-not-allowed text-l">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium text-lg">Batch No</label>
                        <input type="text" name="batch_no" value="{{ old('batch_no', $lot->batch_no) }}"
                               class="w-full border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500 text-l">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium text-lg">Expiry Date</label>
                        <input type="date" name="expiry_date"
                            value="{{ old('expiry_date', $lot->expiry_date ? $lot->expiry_date->format('Y-m-d') : '') }}"
                            class="w-full border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500 text-l" placeholder="optional">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium text-lg">Quantity</label>
                        <input type="number" step="0.01" name="quantity" value="{{ old('quantity', $lot->quantity) }}"
                               class="w-full border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500 text-l" required>
                    </div>

                    {{-- ✅ Unit of Measure --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium text-lg">Unit of Measure</label>
                        <select name="unit" class="w-full border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500 text-l" required>
                            <option value="pcs" {{ old('unit', $lot->unit) === 'pcs' ? 'selected' : '' }}>Pieces (pcs)</option>
                            <option value="kg" {{ old('unit', $lot->unit) === 'kg' ? 'selected' : '' }}>Kilograms (kg)</option>
                            <option value="g" {{ old('unit', $lot->unit) === 'g' ? 'selected' : '' }}>Grams (g)</option>
                            <option value="litre" {{ old('unit', $lot->unit) === 'litre' ? 'selected' : '' }}>Litres</option>
                            <option value="ml" {{ old('unit', $lot->unit) === 'ml' ? 'selected' : '' }}>Millilitres (ml)</option>
                            <option value="m" {{ old('unit', $lot->unit) === 'm' ? 'selected' : '' }}>Meters (m)</option>
                            <option value="bgs" {{ old('unit', $lot->unit) === 'bgs' ? 'selected' : '' }}>Bags (bgs)</option>
                        </select>
                        @error('unit')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium text-lg">Cost Price</label>
                        <input type="number" step="0.01" name="cost_price" value="{{ old('cost_price', $lot->cost_price) }}"
                               class="w-full border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500 text-l" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium text-lg">Selling Price</label>
                        <input type="number" step="0.01" name="sell_price" value="{{ old('sell_price', $lot->sell_price) }}"
                               class="w-full border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500 text-l" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium text-lg">Stock Flag</label>
                        <select name="stock_flag" class="w-full border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500 text-l" required>
                            <option value="new" {{ $lot->stock_flag === 'new' ? 'selected' : '' }}>New</option>
                            <option value="old" {{ $lot->stock_flag === 'old' ? 'selected' : '' }}>Old</option>
                        </select>
                    </div>

                    <div class="mt-6">
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 text-l">
                            Update Lot
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

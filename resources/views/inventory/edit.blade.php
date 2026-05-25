<x-app-layout>
    <div class="w-full mx-auto bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-semibold mb-6">Edit Drug</h2>

        {{-- Success message --}}
        @if(session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-700 text-xs">
                {{ session('success') }}
            </div>
        @endif

        {{-- Validation errors --}}
        @if($errors->any())
            <div class="mb-4 p-3 rounded bg-red-100 text-red-700 text-xs">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('inventory.update', $drug) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Name --}}
                <div>
                    <label class="block text-lg font-medium mb-1">Drug Name</label>
                    <input type="text" name="name" value="{{ old('name', $drug->name) }}"
                           class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500" required>
                </div>

                {{-- Category (dropdown) --}}
                <div>
                    <label class="block text-lg font-medium mb-1">Category</label>
                    <select name="category_id"
                            class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500" required>
                        <option value="">— Select category —</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id', $drug->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Batch No --}}
                <div>
                    <label class="block text-lg font-medium mb-1">Batch No.</label>
                    <input type="text" name="batch_no" value="{{ old('batch_no', $drug->batch_no) }}"
                           class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500">
                </div>

                {{-- SKU --}}
                <div>
                    <label class="block text-lg font-medium mb-1">SKU</label>
                    <input type="text" name="sku" value="{{ old('sku', $drug->sku) }}"
                           class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500">
                </div>

                {{-- Quantity --}}
                <div>
                    <label class="block text-lg font-medium mb-1">Quantity</label>
                    <input type="number" name="quantity" value="{{ old('quantity', $drug->quantity) }}"
                           min="0" step="0.01"
                           class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500" required>
                </div>

                {{-- Unit (dropdown) --}}
                <div>
                    <label class="block text-lg font-medium mb-1">Unit of Measure</label>
                    <select name="unit"
                            class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500" required>
                        <option value="">— Select unit —</option>
                        <option value="pcs" @selected(old('unit', $drug->unit) == 'pcs')>Pieces (pcs)</option>
                        <option value="kg" @selected(old('unit', $drug->unit) == 'kg')>Kilograms (kg)</option>
                        <option value="g" @selected(old('unit', $drug->unit) == 'g')>Grams (g)</option>
                        <option value="litre" @selected(old('unit', $drug->unit) == 'litre')>Litres</option>
                        <option value="ml" @selected(old('unit', $drug->unit) == 'ml')>Millilitres (ml)</option>
                        <option value="m" @selected(old('unit', $drug->unit) == 'm')>Meters (m)</option>
                        <option value="bgs" @selected(old('unit', $drug->unit) == 'bgs')>Bags (bgs)</option>
                    </select>
                    @error('unit')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Stock --}}
                <div>
                    <label class="block text-lg font-medium mb-1">Stock</label>
                    <input type="number" name="stock" value="{{ old('stock', $drug->stock) }}"
                           min="0" class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500" required>
                </div>

                {{-- Low Stock Threshold --}}
                <div>
                    <label class="block text-lg font-medium mb-1">Low Stock Threshold</label>
                    <input type="number" name="low_stock_threshold"
                           value="{{ old('low_stock_threshold', $drug->low_stock_threshold) }}" min="0"
                           class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500">
                </div>

                {{-- Expiry Date --}}
                <div>
                    <label class="block text-lg font-medium mb-1">Expiry Date</label>
                    <input type="date" name="expiry_date"
                           value="{{ old('expiry_date', optional($drug->expiry_date)->toDateString()) }}"
                           class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500">
                </div>

                {{-- Received Date --}}
                <div>
                    <label class="block text-lg font-medium mb-1">Received Date</label>
                    <input type="date" name="received_date"
                           value="{{ old('received_date', optional($drug->received_date)->toDateString()) }}"
                           class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500">
                </div>

                {{-- Cost Price --}}
                <div>
                    <label class="block text-lg font-medium mb-1">Cost Price</label>
                    <input type="number" step="0.01" name="cost_price"
                           value="{{ old('cost_price', $drug->cost_price) }}" min="0"
                           class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500" required>
                </div>

                {{-- Sell Price --}}
                <div>
                    <label class="block text-lg font-medium mb-1">Sell Price</label>
                    <input type="number" step="0.01" name="sell_price"
                           value="{{ old('sell_price', $drug->sell_price) }}" min="0"
                           class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500" required>
                </div>
            </div>

            {{-- Actions --}}
            <div class="mt-6 flex items-center gap-3">
                <button type="submit"
                        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 text-l">
                    Update Drug
                </button>
                <a href="{{ route('inventory.index') }}"
                   class="text-gray-600 hover:text-gray-800 text-l">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>

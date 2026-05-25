<x-app-layout>
    <div class="w-full mx-auto bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-semibold mb-6">Restock Drug: {{ $drug->name }}</h2>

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

        <form method="POST" action="{{ route('inventory.restock.store', $drug->id) }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Drug Name (read-only) --}}
                <div>
                    <label class="block text-lg font-medium mb-1">Drug Name</label>
                    <input type="text" value="{{ $drug->name }}"
                           class="w-full border rounded p-2 text-l bg-gray-100" readonly>
                </div>

                {{-- Category (read-only) --}}
                <div>
                    <label class="block text-lg font-medium mb-1">Category</label>
                    <input type="text" value="{{ $drug->category->name ?? 'N/A' }}"
                           class="w-full border rounded p-2 text-l bg-gray-100" readonly>
                </div>

                {{-- Batch No --}}
                <div>
                    <label class="block text-lg font-medium mb-1">Batch No.</label>
                    <input type="text" name="batch_no" value="{{ old('batch_no') }}"
                           class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500" required>
                </div>

                {{-- Quantity --}}
                <div>
                    <label class="block text-lg font-medium mb-1">Quantity</label>
                    <input type="number" name="quantity" value="{{ old('quantity', 0) }}"
                           min="1" class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500" required>
                </div>

                {{-- Expiry Date --}}
                <div>
                    <label class="block text-lg font-medium mb-1">Expiry Date</label>
                    <input type="date" name="expiry_date" value="{{ old('expiry_date') }}"
                           class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500" required>
                </div>

                {{-- Received Date --}}
                <div>
                    <label class="block text-lg font-medium mb-1">Received Date</label>
                    <input type="date" name="received_date"
                           value="{{ old('received_date', now()->toDateString()) }}"
                           class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500" required>
                    <p class="text-xs text-gray-500 mt-1">Defaults to today.</p>
                </div>

                {{-- Cost Price --}}
                <div>
                    <label class="block text-lg font-medium mb-1">Cost Price</label>
                    <input type="number" step="0.01" name="cost_price"
                           value="{{ old('cost_price', 0.00) }}" min="0"
                           class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500" required>
                </div>

                {{-- Sell Price --}}
                <div>
                    <label class="block text-lg font-medium mb-1">Sell Price</label>
                    <input type="number" step="0.01" name="sell_price"
                           value="{{ old('sell_price', 0.00) }}" min="0"
                           class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500" required>
                </div>
            </div>

            {{-- Actions --}}
            <div class="mt-6 flex items-center gap-3">
                <button type="submit"
                        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 text-l">
                    Restock
                </button>
                <a href="{{ route('inventory.index') }}"
                   class="text-gray-600 hover:text-gray-800 text-l">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>

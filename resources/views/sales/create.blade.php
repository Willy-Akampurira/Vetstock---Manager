<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Record New Sale') }}
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto bg-white p-6 rounded-lg shadow">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Search Form (GET) --}}
                <form action="{{ route('sales.create') }}" method="GET" class="mb-6">
                    <label for="lotSearch" class="block font-medium text-lg text-gray-700">Search Drug or Batch</label>
                    <div class="relative mt-1">
                        <input type="text" name="lotSearch" id="lotSearch"
                               value="{{ old('lotSearch', $query ?? '') }}"
                               class="form-input block w-full rounded text-l focus:border-green-500 focus:ring-green-500 pr-10"
                               placeholder="Type drug name or batch number and press Enter">
                        <button type="submit"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 hover:text-green-600"
                                aria-label="Search">
                            <!-- Search Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                            </svg>
                        </button>
                    </div>
                </form>

                {{-- Sale Form (POST) --}}
                <form action="{{ route('sales.store') }}" method="POST">
                    @csrf

                    {{-- Results Section injected into sale form --}}
                    @if(!empty($query))
                        <div class="mt-4">
                            @if($noResults)
                                <p class="text-red-600 text-sm">{{ $noResults }}</p>
                            @else
                                <div class="mb-4">
                                    <label for="stock_lot_id" class="block font-medium text-lg text-gray-700">
                                        Select Stock Lot
                                    </label>
                                    <select name="stock_lot_id" id="stock_lot_id"
                                            class="form-select mt-1 block w-full rounded text-lg focus:border-green-500 focus:ring-green-500"
                                            required>
                                        <option value="">-- Choose Lot --</option>
                                        @foreach($lots as $lot)
                                            <option value="{{ $lot->id }}">
                                                {{ optional($lot->drug)->name ?? 'Unknown Drug' }} —
                                                Batch {{ $lot->batch_no }} —
                                                {{ $lot->quantity }} units left —
                                                Expires {{ $lot->expiry_date?->format('Y-m-d') ?? '—' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- Payment Type --}}
                    <div class="mb-4">
                        <label for="payment_type" class="block font-medium text-lg text-gray-700">Payment Type</label>
                        <select name="payment_type" id="payment_type"
                                class="form-select mt-1 block w-full rounded text-l focus:border-green-500 focus:ring-green-500"
                                required onchange="this.form.submit()">
                            <option value="cash" {{ old('payment_type') === 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="credit" {{ old('payment_type') === 'credit' ? 'selected' : '' }}>Credit</option>
                        </select>
                    </div>

                    {{-- Customer Name (only rendered if Credit is selected) --}}
                    @if(old('payment_type') === 'credit')
                        <div class="mb-4">
                            <label for="customer_name" class="block font-medium text-lg text-gray-700">Customer Name</label>
                            <input type="text" name="customer_name" id="customer_name"
                                   class="form-input mt-1 block w-full rounded text-l focus:border-green-500 focus:ring-green-500"
                                   value="{{ old('customer_name') }}"
                                   placeholder="Enter customer name">
                        </div>
                    @endif

                    {{-- Quantity --}}
                    <div class="mb-4">
                        <label for="quantity" class="block font-medium text-lg text-gray-700">Quantity</label>
                        <input type="number" step="0.01" name="quantity" id="quantity"
                               class="form-input mt-1 block w-full rounded text-l focus:border-green-500 focus:ring-green-500"
                               min="0.01" required>
                    </div>

                    {{-- Unit of Measure --}}
                    <div class="mb-4">
                        <label for="unit" class="block font-medium text-lg text-gray-700">Unit of Measure</label>
                        <select name="unit" id="unit"
                                class="form-select mt-1 block w-full rounded text-l focus:border-green-500 focus:ring-green-500"
                                required>
                            <option value="pcs">Pieces (pcs)</option>
                            <option value="kg">Kilograms (kg)</option>
                            <option value="g">Grams (g)</option>
                            <option value="litre">Litres</option>
                            <option value="ml">Millilitres (ml)</option>
                            <option value="m">Meters (m)</option>
                            <option value="bgs">Bags (bgs)</option>
                        </select>
                    </div>

                    {{-- Override: Cost & Selling Price --}}
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="cost_price" class="block font-medium text-lg text-gray-700">Cost Price (optional)</label>
                            <input type="number" step="0.01" name="cost_price" id="cost_price"
                                   class="form-input mt-1 block w-full rounded text-l focus:border-green-500 focus:ring-green-500"
                                   placeholder="Leave blank to use stocked cost price">
                        </div>
                        <div>
                            <label for="selling_price" class="block font-medium text-lg text-gray-700">Selling Price (optional)</label>
                            <input type="number" step="0.01" name="selling_price" id="selling_price"
                                   class="form-input mt-1 block w-full rounded text-l focus:border-green-500 focus:ring-green-500"
                                   placeholder="Leave blank to use stocked selling price">
                        </div>
                    </div>

                    {{-- Discount & Tax --}}
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="discount" class="block font-medium text-lg text-gray-700">Discount</label>
                            <input type="number" step="0.01" name="discount" id="discount"
                                   class="form-input mt-1 block w-full rounded text-l focus:border-green-500 focus:ring-green-500"
                                   value="0">
                        </div>
                        <div>
                            <label for="tax" class="block font-medium text-lg text-gray-700">Tax</label>
                            <input type="number" step="0.01" name="tax" id="tax"
                                   class="form-input mt-1 block w-full rounded text-l focus:border-green-500 focus:ring-green-500"
                                   value="0">
                        </div>
                    </div>

                    {{-- Sale Date --}}
                    <div class="mb-4">
                        <label for="sale_date" class="block font-medium text-lg text-gray-700">Sale Date</label>
                        <input type="date" name="sale_date" id="sale_date"
                               class="form-input mt-1 block w-full rounded text-l focus:border-green-500 focus:ring-green-500"
                               value="{{ now()->toDateString() }}">
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="btn bg-green-600 text-white px-4 py-2 rounded text-l">
                        Record Sale
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

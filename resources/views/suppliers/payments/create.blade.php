<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Supplier Payment') }}
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ isset($supplier) ? route('suppliers.payments.store', $supplier->id) : route('suppliers.payments.store', ['supplier' => 0]) }}" method="POST">
                    @csrf

                    <!-- Supplier Info -->
                    @if(isset($supplier))
                        <div class="mb-4">
                            <label class="block text-lg font-medium text-gray-700">Supplier</label>
                            <input type="text" value="{{ $supplier->name }}" disabled
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-l focus:border-green-500 focus:ring-green-500">
                            <input type="hidden" name="supplier_id" value="{{ $supplier->id }}">
                        </div>
                    @else
                        <div class="mb-4">
                            <label for="supplier_id" class="block text-lg font-medium text-gray-700">Select Supplier</label>
                            <select name="supplier_id" id="supplier_id" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-l focus:border-green-500 focus:ring-green-500"
                                    onchange="if(this.value){ window.location.href='/suppliers/' + this.value + '/payments/create'; }">
                                <option value="">-- Choose Supplier --</option>
                                @foreach($suppliers as $s)
                                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <!-- Purchase Order (optional) -->
                    <div class="mb-4">
                        <label for="purchase_order_id" class="block text-lg font-medium text-gray-700">Purchase Order (optional)</label>
                        <select name="purchase_order_id" id="purchase_order_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-l focus:border-green-500 focus:ring-green-500">
                            <option value="">-- Select PO --</option>
                            @if(isset($purchaseOrders))
                                @foreach($purchaseOrders as $po)
                                    <option value="{{ $po->id }}">
                                        {{ $po->po_number }} (Total: {{ number_format($po->grand_total, 2) }})
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <!-- Amount -->
                    <div class="mb-4">
                        <label for="amount" class="block text-lg font-medium text-gray-700">Amount</label>
                        <input type="number" step="0.01" name="amount" id="amount" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-l focus:border-green-500 focus:ring-green-500">
                    </div>

                    <!-- Payment Date -->
                    <div class="mb-4">
                        <label for="payment_date" class="block text-lg font-medium text-gray-700">Payment Date</label>
                        <input type="date" name="payment_date" id="payment_date" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-l focus:border-green-500 focus:ring-green-500">
                    </div>

                    <!-- Method -->
                    <div class="mb-4">
                        <label for="method" class="block text-lg font-medium text-gray-700">Payment Method</label>
                        <input type="text" name="method" id="method" placeholder="e.g. Cash, Bank Transfer"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-l focus:border-green-500 focus:ring-green-500">
                    </div>

                    <!-- Reference -->
                    <div class="mb-4">
                        <label for="reference" class="block text-lg font-medium text-gray-700">Reference</label>
                        <input type="text" name="reference" id="reference" placeholder="e.g. Receipt No."
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-l focus:border-green-500 focus:ring-green-500">
                    </div>

                    <!-- Notes -->
                    <div class="mb-4">
                        <label for="notes" class="block text-lg font-medium text-gray-700">Notes</label>
                        <textarea name="notes" id="notes" rows="3"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-l focus:border-green-500 focus:ring-green-500"></textarea>
                    </div>

                    <!-- Actions -->
                    <div class="flex justify-between text-l">
                        @if(isset($supplier))
                            <a href="{{ route('suppliers.payments.index', $supplier->id) }}"
                               class="inline-flex items-center px-4 py-2 bg-gray-200 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-300">
                                Cancel
                            </a>
                        @else
                            <a href="{{ route('suppliers.payments') }}"
                               class="inline-flex items-center px-4 py-2 bg-gray-200 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-300">
                                Cancel
                            </a>
                        @endif

                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-white hover:bg-green-700">
                            Save Payment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

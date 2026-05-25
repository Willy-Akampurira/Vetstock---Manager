<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Supplier Payment') }}
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <!-- ✅ Only pass $payment->id to update route -->
                <form action="{{ route('suppliers.payments.update', $payment->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Supplier Info -->
                    <div class="mb-4">
                        <label class="block text-lg font-medium text-gray-700">Supplier</label>
                        <input type="text" value="{{ $payment->supplier->name }}" disabled
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-l focus:border-green-500 focus:ring-green-500">
                        <input type="hidden" name="supplier_id" value="{{ $payment->supplier_id }}">
                    </div>

                    <!-- Purchase Order (optional) -->
                    <div class="mb-4">
                        <label for="purchase_order_id" class="block text-lg font-medium text-gray-700">Purchase Order (optional)</label>
                        <select name="purchase_order_id" id="purchase_order_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-l focus:border-green-500 focus:ring-green-500">
                            <option value="">-- Select PO --</option>
                            @if(isset($purchaseOrders))
                                @foreach($purchaseOrders as $po)
                                    <option value="{{ $po->id }}" @selected($payment->purchase_order_id == $po->id)>
                                        {{ $po->po_number }} (Total: {{ number_format($po->grand_total, 2) }})
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <!-- Amount -->
                    <div class="mb-4">
                        <label for="amount" class="block text-lg font-medium text-gray-700">Amount</label>
                        <input type="number" step="0.01" name="amount" id="amount"
                               value="{{ old('amount', $payment->amount) }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-l focus:border-green-500 focus:ring-green-500">
                    </div>

                    <!-- Payment Date -->
                    <div class="mb-4">
                        <label for="payment_date" class="block text-lg font-medium text-gray-700">Payment Date</label>
                        <input type="date" name="payment_date" id="payment_date"
                               value="{{ old('payment_date', \Carbon\Carbon::parse($payment->payment_date)->format('Y-m-d')) }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-l focus:border-green-500 focus:ring-green-500">
                    </div>

                    <!-- Method -->
                    <div class="mb-4">
                        <label for="method" class="block text-lg font-medium text-gray-700">Payment Method</label>
                        <input type="text" name="method" id="method"
                               value="{{ old('method', $payment->method) }}"
                               placeholder="e.g. Cash, Bank Transfer"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-l focus:border-green-500 focus:ring-green-500">
                    </div>

                    <!-- Reference -->
                    <div class="mb-4">
                        <label for="reference" class="block text-lg font-medium text-gray-700">Reference</label>
                        <input type="text" name="reference" id="reference"
                               value="{{ old('reference', $payment->reference) }}"
                               placeholder="e.g. Receipt No."
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-l focus:border-green-500 focus:ring-green-500">
                    </div>

                    <!-- Notes -->
                    <div class="mb-4">
                        <label for="notes" class="block text-lg font-medium text-gray-700">Notes</label>
                        <textarea name="notes" id="notes" rows="3"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-l focus:border-green-500 focus:ring-green-500">{{ old('notes', $payment->notes) }}</textarea>
                    </div>

                    <!-- Actions -->
                    <div class="flex justify-between text-l">
                        <a href="{{ route('suppliers.payments.index', $payment->supplier_id) }}"
                           class="inline-flex items-center px-4 py-2 bg-gray-200 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-300">
                            Cancel
                        </a>

                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-white hover:bg-green-700">
                            Update Payment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

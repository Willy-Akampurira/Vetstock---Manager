<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Supplier Payment #{{ $payment->id }}
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-6">

                {{-- Supplier Info --}}
                <div class="text-l">
                    <strong>Supplier:</strong> {{ $payment->supplier->name }}
                </div>

                {{-- Payment Details --}}
                <div class="grid grid-cols-2 gap-4 text-lg">
                    <div><strong>Date:</strong> {{ \Carbon\Carbon::parse($payment->payment_date)->format('Y-m-d') }}</div>
                    <div><strong>Amount:</strong> UGX {{ number_format($payment->amount, 2) }}</div>
                    <div><strong>Method:</strong> {{ ucfirst($payment->method ?? 'N/A') }}</div>
                    <div><strong>Reference:</strong> {{ $payment->reference ?? '—' }}</div>
                    <div class="col-span-2"><strong>Notes:</strong> {{ $payment->notes ?? '—' }}</div>
                </div>

                {{-- Linked PO --}}
                @if($payment->purchaseOrder)
                    <div class="mt-4 text-l">
                        <strong>Linked PO:</strong>
                        <a href="{{ route('suppliers.purchase-orders.show', $payment->purchaseOrder->id) }}" class="text-blue-600 underline">
                            {{ $payment->purchaseOrder->po_number }}
                        </a>
                    </div>
                @endif

                {{-- Action Buttons --}}
                <div class="flex gap-4 mt-6 text-l">
                    <!-- ✅ Only pass $payment->id -->
                    <a href="{{ route('suppliers.payments.edit', $payment->id) }}"
                       class="px-3 py-1 text-lg rounded border text-blue-600 hover:bg-blue-50">
                        Edit Payment
                    </a>
                    <form action="{{ route('suppliers.payments.destroy', $payment->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1 text-lg rounded border text-red-600 hover:bg-red-50"
                                onclick="return confirm('Are you sure you want to delete this payment?')">
                            Delete Payment
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>

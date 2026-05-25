<x-app-layout>
    <div class="container">
        <!-- Header + actions -->
        <div class="flex items-center justify-between mb-4">
            <div>
                <h1 class="text-xl font-bold">Receipt #{{ $receipt->receipt_no }}</h1>
                <p>
                    <strong>Issued At:</strong>
                    {{ optional($receipt->issued_at)->format('d M Y H:i') ?? '—' }}
                </p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('receipts.index') }}"
                   class="bg-gray-200 text-gray-800 px-3 py-2 rounded hover:bg-gray-300 text-l">
                    Back to Receipts
                </a>
                <a href="{{ route('receipts.print', $receipt->id) }}"
                   target="_blank"
                   class="bg-green-500 text-white px-3 py-2 rounded hover:bg-green-600 text-l">
                    Print Receipt
                </a>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <!-- Sales table -->
            <table class="min-w-full border rounded-md text-left">
                <thead>
                    <tr class="bg-gray-100 text-lg">
                        <th class="border px-4 py-2">Drug</th>
                        <th class="border px-4 py-2">Quantity</th>
                        <th class="border px-4 py-2">Unit Price</th>
                        <th class="border px-4 py-2">Discount</th>
                        <th class="border px-4 py-2">Tax</th>
                        <th class="border px-4 py-2">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($receipt->sales as $sale)
                        <tr class="text-l">
                            <td class="border px-4 py-2">{{ $sale->drug->name ?? '—' }}</td>
                            <td class="border px-4 py-2">{{ $sale->quantity }}</td>
                            <td class="border px-4 py-2"> UGX {{ number_format($sale->selling_price, 2) }}</td>
                            <td class="border px-4 py-2"> UGX {{ number_format($sale->discount, 2) }}</td>
                            <td class="border px-4 py-2"> UGX {{ number_format($sale->tax, 2) }}</td>
                            <td class="border px-4 py-2"> UGX {{ number_format($sale->total_amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="border px-4 py-2 text-center text-gray-600">
                                No sales linked to this receipt.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Totals -->
        <div class="mt-4 grid grid-cols-2 gap-2 max-w-md text-l">
            <p><strong>Total Units:</strong> {{ $receipt->units_sold }}</p>
            <p><strong>Total Discount:</strong> UGX {{ number_format($receipt->total_discount, 2) }}</p>
            <p><strong>Total Tax:</strong> UGX {{ number_format($receipt->total_tax, 2) }}</p>
            <p><strong>Grand Total:</strong> UGX  {{ number_format($receipt->total_amount, 2) }}</p>
        </div>
    </div>
</x-app-layout>
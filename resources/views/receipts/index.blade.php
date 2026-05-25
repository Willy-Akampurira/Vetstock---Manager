<x-app-layout>
    <div class="container">
        <h1 class="text-xl font-bold mb-4">Receipts</h1>
        
        <div class="w-full max-auto overflow-x-auto">
            <table class="min-w-full border rounded-md text-left">
                <thead>
                    <tr class="bg-gray-100 text-lg">
                        <th class="border px-4 py-2">Receipt No</th>
                        <th class="border px-4 py-2">Issued At</th>
                        <th class="border px-4 py-2">Units Sold</th>
                        <th class="border px-4 py-2">Total Amount</th>
                        <th class="border px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($receipts as $receipt)
                        <tr class="text-l">
                            <td class="border px-4 py-2">{{ $receipt->receipt_no }}</td>
                            <td class="border px-4 py-2">{{ $receipt->issued_at->format('d M Y H:i') }}</td>
                            <td class="border px-4 py-2">{{ $receipt->units_sold }}</td>
                            <td class="border px-4 py-2">UGX {{ number_format($receipt->total_amount, 2) }}</td>
                            <td class="border px-4 py-2">
                                <a href="{{ route('receipts.show', $receipt->id) }}" class="text-green-600 hover:underline">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $receipts->links() }}
        </div>
    </div>
</x-app-layout>
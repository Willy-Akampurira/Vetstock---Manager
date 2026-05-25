<x-app-layout>
    <div class="container">
        <!-- Header + Receipts button -->
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-xl font-bold">Create Receipt</h1>

            <!-- ✅ View Receipts button -->
            <a href="{{ route('receipts.index') }}"
               class="bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300 text-l">
                View Receipts
            </a>
        </div>

        <form action="{{ route('receipts.store') }}" method="POST">
            @csrf
            
            <div class="w-full max-auto overflow-x-auto">
                <table class="min-w-full border rounded-md text-left">
                    <thead>
                        <tr class="bg-gray-100 text-lg">
                            <th class="border px-4 py-2">Select</th>
                            <th class="border px-4 py-2">Drug</th>
                            <th class="border px-4 py-2">Quantity</th>
                            <th class="border px-4 py-2">Unit Price</th>
                            <th class="border px-4 py-2">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sales as $sale)
                            <tr class="text-l">
                                <td class="border px-4 py-2 text-center">
                                    <input type="checkbox" name="sale_ids[]" value="{{ $sale->id }}">
                                </td>
                                <td class="border px-4 py-2">{{ $sale->drug->name }}</td>
                                <td class="border px-4 py-2">{{ $sale->quantity }}</td>
                                <td class="border px-4 py-2">{{ number_format($sale->selling_price, 2) }}</td>
                                <td class="border px-4 py-2">{{ number_format($sale->total_amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4">
                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 text-l">
                    Generate Receipt
                </button>
            </div>
        </form>

        <div class="mt-4">
            {{ $sales->links() }}
        </div>
    </div>
</x-app-layout>
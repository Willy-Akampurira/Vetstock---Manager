<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Trashed Supplier Payments') }}
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @if($trashedPayments->isEmpty())
                    <p class="text-lg text-gray-600 text-xs">No trashed payments found.</p>
                @else
                
                <div class="overflow-x-auto"> 
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr class="text-lg">
                                <th class="px-4 py-2 text-left font-medium text-gray-700">ID</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-700">Supplier</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-700">Amount</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-700">Date</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-700">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($trashedPayments as $payment)
                                <tr class="text-l">
                                    <td class="px-4 py-2">{{ $payment->id }}</td>
                                    <td class="px-4 py-2">{{ $payment->supplier->name ?? '—' }}</td>
                                    <td class="px-4 py-2">UGX {{ number_format($payment->amount, 2) }}</td>
                                    <td class="px-4 py-2">{{ \Carbon\Carbon::parse($payment->payment_date)->format('Y-m-d') }}</td>
                                    <td class="px-4 py-2 flex gap-2">
                                        <!-- ✅ Restore -->
                                        <form action="{{ route('suppliers.payments.restore', $payment->id) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                    class="px-3 py-1 rounded border text-blue-600 hover:bg-blue-50">
                                                Restore
                                            </button>
                                        </form>

                                        <!-- ❌ Force Delete -->
                                        <form action="{{ route('suppliers.payments.forceDelete', $payment->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1 rounded border text-red-600 hover:bg-red-50"
                                                    onclick="return confirm('Permanently delete this payment?')">
                                                Force Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Supplier Payments') }}
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">

            <!-- Top action bar -->
            <div class="flex justify-between mb-4">
                <a href="{{ route('suppliers.payments.create') }}"
                class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-white hover:bg-green-700 text-l">
                    Add Payment
                </a>
                <a href="{{ route('suppliers.payments.trash') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-white hover:bg-gray-700 text-l">
                    View Trash
                </a>
            </div>

            {{-- Search bar --}}
            <form method="GET" action="{{ route('suppliers.payments') }}" class="mb-6">
                <div class="relative">
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Search by supplier, PO, method, reference..."
                        class="w-full rounded-full border pl-5 pr-12 py-2 shadow-sm text-l focus:border-green-500 focus:ring-green-500"
                    />
                    <button type="submit"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-green-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1110.5 3a7.5 7.5 0 016.15 13.65z" />
                        </svg>
                    </button>

                    @if(request('q'))
                        <a href="{{ route('suppliers.payments') }}"
                        class="absolute right-12 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700 text-sm">
                            Clear
                        </a>
                    @endif
                </div>
            </form>

            <!-- Payments table -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-lg font-medium text-gray-700">Supplier</th>
                            <th class="px-4 py-2 text-left text-lg font-medium text-gray-700">PO Number</th>
                            <th class="px-4 py-2 text-left text-lg font-medium text-gray-700">Date</th>
                            <th class="px-4 py-2 text-left text-lg font-medium text-gray-700">Amount</th>
                            <th class="px-4 py-2 text-left text-lg font-medium text-gray-700">Method</th>
                            <th class="px-4 py-2 text-left text-lg font-medium text-gray-700">Reference</th>
                            <th class="px-4 py-2 text-left text-lg font-medium text-gray-700">Notes</th>
                            <th class="px-4 py-2 text-left text-lg font-medium text-gray-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($payments as $payment)
                            <tr class="text-l text-left">
                                <td class="px-4 py-2">{{ $payment->supplier->name ?? '—' }}</td>
                                <td class="px-4 py-2">{{ $payment->purchaseOrder->po_number ?? '—' }}</td>
                                <td class="px-4 py-2">{{ $payment->payment_date->format('Y-m-d') }}</td>
                                <td class="px-4 py-2">{{ number_format($payment->amount, 2) }}</td>
                                <td class="px-4 py-2">{{ $payment->method }}</td>
                                <td class="px-4 py-2">{{ $payment->reference }}</td>
                                <td class="px-4 py-2">{{ $payment->notes }}</td>
                                <td class="px-4 py-2 flex space-x-2">
                                    <a href="{{ route('suppliers.payments.show', $payment->id) }}"
                                       class="px-3 py-1 text-l rounded border text-green-600 hover:bg-green-50">View</a>
                                    <a href="{{ route('suppliers.payments.edit', $payment->id) }}"
                                       class="px-3 py-1 text-l rounded border text-blue-600 hover:bg-blue-50">Edit</a>
                                    <form action="{{ route('suppliers.payments.destroy', $payment->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this payment?');">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1 text-l rounded border text-red-600 hover:bg-red-50">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-2 text-center text-gray-500 text-xs">No payments recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $payments->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Purchase Order #{{ $po->po_number }}
        </h2>
    
    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-6">

                {{-- PO Summary --}}
                <div class="grid grid-cols-2 gap-4 text-l">
                    <div><strong>Supplier:</strong> {{ $po->supplier->name }}</div>
                    <div><strong>Status:</strong>
                        <span class="px-2 py-1 rounded
                            @if($po->status === 'approved') bg-green-200 text-green-800
                            @elseif($po->status === 'draft') bg-yellow-200 text-yellow-800
                            @elseif($po->status === 'received') bg-blue-200 text-blue-800
                            @elseif($po->status === 'rejected') bg-red-200 text-red-800
                            @else bg-gray-200 text-gray-800 @endif">
                            {{ ucfirst($po->status) }}
                        </span>
                    </div>
                    <div><strong>Ordered At:</strong> {{ $po->ordered_at->format('Y-m-d') }}</div>
                    <div><strong>Expected At:</strong> {{ optional($po->expected_at)->format('Y-m-d') }}</div>
                    <div><strong>Currency:</strong> {{ $po->currency }}</div>

                    {{-- Audit Trail --}}
                    @if($po->approved_at)
                        <div><strong>Approved At:</strong> {{ $po->approved_at->format('Y-m-d H:i') }}</div>
                        <div><strong>Approved By:</strong> {{ optional($po->approver)->name ?? 'N/A' }}</div>
                    @endif

                    @if($po->rejected_at)
                        <div><strong>Rejected At:</strong> {{ $po->rejected_at->format('Y-m-d H:i') }}</div>
                        <div><strong>Rejected By:</strong> {{ optional($po->rejector)->name ?? 'N/A' }}</div>
                    @endif

                    @if($po->received_at)
                        <div><strong>Received At:</strong> {{ $po->received_at->format('Y-m-d H:i') }}</div>
                        <div><strong>Received By:</strong> {{ optional($po->receiver)->name ?? 'N/A' }}</div>
                    @endif
                </div>

                {{-- Notes --}}
                @if($po->notes)
                    <div class="text-lg">
                        <strong>Notes:</strong> {{ $po->notes }}
                    </div>
                @endif

                {{-- Items Table --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-300 text-left mt-4">
                        <thead class="bg-gray-100">
                            <tr class="text-lg">
                                <th class="px-3 py-2 border">Drug</th>
                                <th class="px-3 py-2 border">Description</th>
                                <th class="px-3 py-2 border">Unit</th>
                                <th class="px-3 py-2 border">Quantity</th>
                                <th class="px-3 py-2 border">Unit Price</th>
                                <th class="px-3 py-2 border">Line Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($po->items as $item)
                                <tr class="text-l">
                                    <td class="px-3 py-2 border">{{ $item->drug->name ?? '-' }}</td>
                                    <td class="px-3 py-2 border">{{ $item->description }}</td>
                                    <td class="px-3 py-2 border">{{ $item->unit }}</td>
                                    <td class="px-3 py-2 border">{{ $item->quantity }}</td>
                                    <td class="px-3 py-2 border">{{ number_format($item->unit_price, 2) }}</td>
                                    <td class="px-3 py-2 border">{{ number_format($item->line_total ?? ($item->quantity * $item->unit_price), 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Financial Summary --}}
                <div class="mt-6 space-y-2 text-lg">
                    <div><strong>Grand Total:</strong> UGX {{ number_format($po->grand_total, 2) }}</div>
                    <div class="text-green-700"><strong>Total Paid:</strong> UGX {{ number_format($po->total_paid, 2) }}</div>
                    <div class="text-red-700"><strong>Outstanding Balance:</strong> UGX {{ number_format($po->outstanding_balance, 2) }}</div>
                </div>

                {{-- Payments History --}}
                @if($po->payments->count())
                    <div class="mt-4">
                        <h3 class="text-l font-semibold">Payments</h3>
                        <ul class="list-disc pl-6">
                            @foreach($po->payments as $payment)
                                <li>
                                    {{ $payment->payment_date->format('Y-m-d') }} —
                                    UGX {{ number_format($payment->amount, 2) }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Action Buttons --}}
                <div class="flex gap-4 mt-6">
                    @if($po->status === 'draft')
                        <form action="{{ route('suppliers.purchase-orders.approve', $po->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-1 text-l rounded border text-green-700 hover:bg-green-100">
                                Approve
                            </button>
                        </form>
                        <form action="{{ route('suppliers.purchase-orders.reject', $po->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-1 text-l rounded border text-red-700 hover:bg-red-100">
                                Reject
                            </button>
                        </form>
                        <a href="{{ route('suppliers.purchase-orders.edit', $po->id) }}"
                           class="px-3 py-1 text-l rounded border text-blue-600 hover:bg-blue-50">
                            Edit
                        </a>
                    @elseif($po->status === 'approved')
                        <form action="{{ route('suppliers.purchase-orders.receive', $po->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded text-l">
                                Mark as Received
                            </button>
                        </form>
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
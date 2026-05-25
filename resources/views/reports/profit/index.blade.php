<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Profits Reports
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">

            <!-- Filters + PDF -->
            <div class="flex items-center justify-between mb-4 overflow-x-auto">
                <div class="flex items-center gap-2 text-l">
                    <a href="{{ route('reports.profit', ['filter' => 'daily']) }}"
                       class="px-3 py-1 rounded {{ $filter==='daily' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-800' }}">
                       Daily
                    </a>
                    <a href="{{ route('reports.profit', ['filter' => 'weekly']) }}"
                       class="px-3 py-1 rounded {{ $filter==='weekly' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-800' }}">
                       Weekly
                    </a>
                    <a href="{{ route('reports.profit', ['filter' => 'monthly']) }}"
                       class="px-3 py-1 rounded {{ $filter==='monthly' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-800' }}">
                       Monthly
                    </a>

                    <a href="{{ route('reports.profit.pdf', ['filter' => $filter]) }}"
                       class="ml-3 px-3 py-1 rounded bg-blue-600 text-white">
                       Download PDF
                    </a>
                </div>
            </div>

            <!-- KPI Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="p-4 rounded bg-white shadow">
                    <div class="text-gray-500 text-sm">Period</div>
                    <div class="text-lg font-semibold">{{ $label }}</div>
                    <div class="text-xs text-gray-500">
                        {{ $start->format('Y-m-d') }} — {{ $end->format('Y-m-d') }}
                    </div>
                </div>
                <div class="p-4 rounded bg-white shadow">
                    <div class="text-gray-500 text-sm">Total Amount</div>
                    <div class="text-lg font-bold">UGX {{ number_format($totalAmount) }}</div>
                </div>
                <div class="p-4 rounded bg-white shadow">
                    <div class="text-gray-500 text-sm">Total Cost</div>
                    <div class="text-lg font-bold">UGX {{ number_format($totalCost) }}</div>
                </div>
                <div class="p-4 rounded bg-white shadow">
                    <div class="text-gray-500 text-sm">Total Gross Profit</div>
                    <div class="text-lg font-bold">UGX {{ number_format($totalProfit) }}</div>
                </div>
                <div class="p-4 rounded bg-white shadow">
                    <div class="text-gray-500 text-sm">Gross Profit Margin</div>
                    @php
                        $margin = $totalAmount > 0 ? ($totalProfit / $totalAmount) * 100 : 0;
                    @endphp
                    <div class="text-lg font-bold">{{ number_format($margin, 2) }}%</div>
                </div>
            </div>

            <!-- Profits Table -->
            <div class="bg-white rounded shadow overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-100">
                        <tr class="text-lg">
                            <th class="px-4 py-2 text-left">Date</th>
                            <th class="px-4 py-2 text-left">Drug</th>
                            <th class="px-4 py-2 text-left">Batch No</th>
                            <th class="px-4 py-2 text-left">Quantity</th>
                            <th class="px-4 py-2 text-left">Total Cost</th>
                            <th class="px-4 py-2 text-left">Total Amount</th>
                            <th class="px-4 py-2 text-left">Profit</th>
                            <th class="px-4 py-2 text-left">Entered By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                            @php
                                // Fallback profit if not precomputed on the model
                                $rowProfit = isset($sale->profit)
                                    ? $sale->profit
                                    : (($sale->total_amount ?? 0) - ($sale->total_cost ?? 0));
                            @endphp
                            <tr class="border-t text-l">
                                <td class="px-4 py-2">{{ optional($sale->created_at)->format('Y-m-d') }}</td>
                                <td class="px-4 py-2">{{ $sale->drug->name ?? '—' }}</td>
                                <td class="px-4 py-2">{{ $sale->batch_no ?? '—' }}</td>
                                <td class="px-4 py-2">
                                    {{ number_format($sale->quantity ?? 0, 2) }} {{ $sale->unit ?? '' }}
                                </td>
                                <td class="px-4 py-2">UGX {{ number_format($sale->total_cost ?? 0) }}</td>
                                <td class="px-4 py-2">UGX {{ number_format($sale->total_amount ?? 0) }}</td>
                                <td class="px-4 py-2">UGX {{ number_format($rowProfit) }}</td>
                                <td class="px-4 py-2">{{ $sale->user->name ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-4 py-6 text-center text-gray-500 text-xs" colspan="8">
                                    No profit records found for {{ strtolower($label) }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    <!-- Totals Row -->
                    <tfoot>
                        <tr class="bg-gray-50 font-semibold">
                            <td class="px-4 py-2" colspan="4">Totals</td>
                            <td class="px-4 py-2 text-left">UGX {{ number_format($totalCost) }}</td>
                            <td class="px-4 py-2 text-left">UGX {{ number_format($totalAmount) }}</td>
                            <td class="px-4 py-2 text-left">UGX {{ number_format($totalProfit) }}</td>
                            <td class="px-4 py-2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>

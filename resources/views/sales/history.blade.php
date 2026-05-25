<x-app-layout>
    
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Sales History') }}
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Filters --}}
                @role ('Super Admin|Admin')
                <form method="GET" action="{{ route('sales.history') }}" class="mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                        <div>
                            <label class="block text-l font-medium text-gray-700">From</label>
                            <input type="date" name="from" value="{{ request('from') }}"
                                   class="form-input mt-1 block w-full rounded-md focus:border-green-500 focus:ring-green-500">
                        </div>
                        <div>
                            <label class="block text-l font-medium text-gray-700">To</label>
                            <input type="date" name="to" value="{{ request('to') }}"
                                   class="form-input mt-1 block w-full rounded-md focus:border-green-500 focus:ring-green-500">
                        </div>
                        <div>
                            <button type="submit"
                                    class="px-4 py-2 bg-green-600 text-white text-l rounded hover:bg-green-700 text-l">
                                Filter
                            </button>
                        </div>
                    </div>
                </form>
                @endrole

                {{-- Preset quick filters --}}
                @role ('Super Admin|Admin')
                <div class="flex flex-wrap gap-2 mb-6">
                    <a href="{{ route('sales.history', ['from' => now()->startOfWeek()->toDateString(), 'to' => now()->toDateString()]) }}"
                       class="px-3 py-1 bg-gray-100 rounded-md text-sm hover:bg-gray-200">This week</a>
                    <a href="{{ route('sales.history', ['from' => now()->subDays(6)->toDateString(), 'to' => now()->toDateString()]) }}"
                       class="px-3 py-1 bg-gray-100 rounded-md text-sm hover:bg-gray-200">Last 7 days</a>
                    <a href="{{ route('sales.history', ['from' => now()->startOfMonth()->toDateString(), 'to' => now()->toDateString()]) }}"
                       class="px-3 py-1 bg-gray-100 rounded-md text-sm hover:bg-gray-200">This month</a>
                </div>
                @endrole

                {{-- Summary KPIs --}}
                @role ('Super Admin|Admin')
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
                    <div class="p-4 bg-gray-50 rounded-md">
                        <div class="text-sm text-gray-600">Total sales amount</div>
                        <div class="text-lg font-semibold">UGX {{ number_format($summary['total_amount'], 2) }}</div>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-md">
                        <div class="text-sm text-gray-600">Total cash sales</div>
                        <div class="text-lg font-semibold">UGX {{ number_format($summary['total_cash_sales'], 2) }}</div>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-md">
                        <div class="text-sm text-gray-600">Total cost</div>
                        <div class="text-lg font-semibold">UGX {{ number_format($summary['total_cost'], 2) }}</div>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-md">
                        <div class="text-sm text-gray-600">Total Gross Profit</div>
                        <div class="text-lg font-semibold">UGX {{ number_format($summary['total_profit'], 2) }}</div>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-md">
                        <div class="text-sm text-gray-600">Units sold</div>
                        <div class="text-lg font-semibold">{{ number_format($summary['units_sold']) }}</div>
                    </div>
                </div>
                @endrole

                {{-- Sales table --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full border rounded-md">
                        <thead>
                            <tr class="bg-gray-100 text-left text-lg font-medium text-gray-700">
                                <th class="px-3 py-2">Date</th>
                                <th class="px-3 py-2">Drug</th>
                                <th class="px-3 py-2">Batch No</th>
                                <th class="px-3 py-2">Quantity</th>
                                <th class="px-3 py-2">Total cost</th>
                                <th class="px-3 py-2">Total amount</th>
                                <th class="px-3 py-2">Profit</th>
                                <th class="px-3 py-2">Entered by</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sales as $sale)
                                <tr class="border-t text-l">
                                    <td class="px-3 py-2">
                                        {{ \Carbon\Carbon::parse($sale->sale_date)->format('Y-m-d') }}
                                        @if($sale->credit && $sale->credit->status === 'open' && $sale->credit->balance > 0)
                                            <span class="ml-2 px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-700">
                                                Credit
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">{{ $sale->drug->name ?? '—' }}</td>
                                    <td class="px-3 py-2">{{ $sale->batch_no }}</td>
                                    <td class="px-3 py-2">{{ $sale->quantity }} {{ $sale->unit }}</td>
                                    <td class="px-3 py-2">{{ number_format($sale->total_cost, 2) }}</td>
                                    <td class="px-3 py-2">{{ number_format($sale->total_amount, 2) }}</td>
                                    <td class="px-3 py-2 font-semibold">
                                        {{ number_format(($sale->total_amount - $sale->total_cost), 2) }}
                                    </td>
                                    <td class="px-3 py-2">{{ $sale->user->name ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-3 py-4 text-center text-gray-500 text-xs">
                                        No sales found for the selected filters.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-6">
                    {{ $sales->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

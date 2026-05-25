<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Stock Lots Reports
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">

            <!-- Filter buttons + PDF download -->
            <div class="flex items-center justify-between mb-4 overflow-x-auto">
                <div class="flex items-center gap-2 text-l">
                    <a href="{{ route('reports.stock.lots', ['filter' => 'all']) }}"
                       class="px-3 py-1 rounded {{ $filter==='all' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-800' }}">
                       All
                    </a>
                    <a href="{{ route('reports.stock.lots', ['filter' => 'new']) }}"
                       class="px-3 py-1 rounded {{ $filter==='new' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-800' }}">
                       New
                    </a>
                    <a href="{{ route('reports.stock.lots', ['filter' => 'old']) }}"
                       class="px-3 py-1 rounded {{ $filter==='old' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-800' }}">
                       Old
                    </a>

                    <a href="{{ route('reports.stock.lots.pdf', ['filter' => $filter]) }}"
                       class="ml-3 px-3 py-1 rounded bg-blue-600 text-white">
                       Download PDF
                    </a>
                </div>

                <div class="ml-2 text-sm text-gray-600">
                    <span class="font-semibold">{{ $label }}</span>
                </div>
            </div>

            <!-- KPI Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div class="p-4 rounded bg-white shadow">
                    <div class="text-gray-500 text-sm">Total Lots</div>
                    <div class="text-lg font-bold">{{ number_format($totalItems) }}</div>
                </div>
                <div class="p-4 rounded bg-white shadow">
                    <div class="text-gray-500 text-sm">Total Units</div>
                    <div class="text-lg font-bold">{{ number_format($totalUnits) }}</div>
                </div>
            </div>

            <!-- Stock Lots Table -->
            <div class="bg-white rounded shadow overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-100">
                        <tr class="text-lg">
                            <th class="px-4 py-2 text-left">Lot ID</th>
                            <th class="px-4 py-2 text-left">Drug</th>
                            <th class="px-4 py-2 text-left">Batch No</th>
                            <th class="px-4 py-2 text-left">Quantity</th>
                            <th class="px-4 py-2 text-left">Unit</th>
                            <th class="px-4 py-2 text-left">Received At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lots as $lot)
                            <tr class="border-t text-l">
                                <td class="px-4 py-2">{{ $lot->id }}</td>
                                <td class="px-4 py-2">{{ $lot->drug->name ?? '—' }}</td>
                                <td class="px-4 py-2">{{ $lot->batch_no ?? '—' }}</td>
                                <td class="px-4 py-2">{{ number_format($lot->quantity ?? 0, 2) }}</td>
                                <td class="px-4 py-2">{{ $lot->unit ?? '—' }}</td>
                                <td class="px-4 py-2">{{ $lot->received_date ? $lot->received_date->format('Y-m-d') : '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-4 py-6 text-center text-gray-500 text-xs" colspan="6">
                                    No stock lots found for {{ strtolower($label) }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    <!-- Totals Row -->
                    <tfoot>
                        <tr class="bg-gray-50 font-semibold text-xl">
                            <td class="px-4 py-2" colspan="3">Totals</td>
                            <td class="px-4 py-2">{{ number_format($totalUnits) }}</td>
                            <td class="px-4 py-2" colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>

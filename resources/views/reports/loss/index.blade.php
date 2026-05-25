<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Loss/Damage Reports
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">

            <!-- Filters + PDF -->
            <div class="flex items-center gap-2 mb-4 text-l overflow-x-auto">
                <a href="{{ route('reports.loss', ['filter' => 'all']) }}"
                   class="px-3 py-1 rounded {{ $filter==='all' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-800' }}">
                   All
                </a>
                <a href="{{ route('reports.loss', ['filter' => 'loss']) }}"
                   class="px-3 py-1 rounded {{ $filter==='loss' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-800' }}">
                   Loss
                </a>
                <a href="{{ route('reports.loss', ['filter' => 'damage']) }}"
                   class="px-3 py-1 rounded {{ $filter==='damage' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-800' }}">
                   Damage
                </a>

                <a href="{{ route('reports.loss.pdf', ['filter' => $filter]) }}"
                   class="ml-3 px-3 py-1 rounded bg-blue-600 text-white">
                   Download PDF
                </a>
            </div>

            <!-- KPI Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div class="p-4 rounded bg-white shadow">
                    <div class="text-gray-500 text-sm">Total Adjustments</div>
                    <div class="text-lg font-bold">{{ number_format($totalAdjustments) }}</div>
                </div>
                <div class="p-4 rounded bg-white shadow">
                    <div class="text-gray-500 text-sm">Total Units Affected</div>
                    <div class="text-lg font-bold">{{ number_format($totalUnits) }}</div>
                </div>
            </div>

            <!-- Adjustments Table -->
            <div class="bg-white rounded shadow overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-100">
                        <tr class="text-lg">
                            <th class="px-4 py-2 text-left">Drug</th>
                            <th class="px-4 py-2 text-left">Batch No</th>
                            <th class="px-4 py-2 text-left">Adjustment</th>
                            <th class="px-4 py-2 text-left">Reason</th>
                            <th class="px-4 py-2 text-left">Note</th>
                            <th class="px-4 py-2 text-left">Adjusted By</th>
                            <th class="px-4 py-2 text-left">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($adjustments as $adj)
                            <tr class="border-t text-l">
                                <td class="px-4 py-2">{{ $adj->drug->name ?? '—' }}</td>
                                <td class="px-4 py-2">{{ $adj->lot->batch_no ?? '—' }}</td> <!-- ✅ fixed -->
                                <td class="px-4 py-2">{{ $adj->adjustment }}</td>
                                <td class="px-4 py-2 capitalize">{{ $adj->reason }}</td>
                                <td class="px-4 py-2">{{ $adj->note ?? '—' }}</td>
                                <td class="px-4 py-2">{{ $adj->user->name ?? '—' }}</td>
                                <td class="px-4 py-2">{{ optional($adj->created_at)->format('Y-m-d H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-4 py-6 text-center text-gray-500 text-xs" colspan="7">
                                    No adjustments found for {{ strtolower($label) }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    <!-- Totals Row -->
                    <tfoot>
                        <tr class="bg-gray-50 font-semibold text-lg">
                            <td class="px-4 py-2" colspan="2">Totals</td>
                            <td class="px-4 py-2 text-left">{{ number_format($totalUnits) }}</td>
                            <td class="px-4 py-2" colspan="4"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>

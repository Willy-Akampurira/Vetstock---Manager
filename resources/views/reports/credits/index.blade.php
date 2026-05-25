<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Credits Reports
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">

            <!-- Filter buttons + PDF download -->
            <div class="flex items-center justify-between mb-4 overflow-x-auto">
                <div class="flex items-center gap-2 text-l">
                    <a href="{{ route('reports.credits', ['filter' => 'daily']) }}"
                       class="px-3 py-1 rounded {{ $filter==='daily' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-800' }}">
                       Daily
                    </a>
                    <a href="{{ route('reports.credits', ['filter' => 'weekly']) }}"
                       class="px-3 py-1 rounded {{ $filter==='weekly' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-800' }}">
                       Weekly
                    </a>
                    <a href="{{ route('reports.credits', ['filter' => 'monthly']) }}"
                       class="px-3 py-1 rounded {{ $filter==='monthly' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-800' }}">
                       Monthly
                    </a>

                    <a href="{{ route('reports.credits.pdf', ['filter' => $filter]) }}"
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
                    <div class="text-gray-500 text-sm">Total Credits Issued</div>
                    <div class="text-lg font-bold">{{ number_format($totalCredits) }}</div>
                </div>
                <div class="p-4 rounded bg-white shadow">
                    <div class="text-gray-500 text-sm">Total Amount Due</div>
                    <div class="text-lg font-bold">UGX {{ number_format($totalAmountDue) }}</div>
                </div>
                <div class="p-4 rounded bg-white shadow">
                    <div class="text-gray-500 text-sm">Total Amount Paid</div>
                    <div class="text-lg font-bold">UGX {{ number_format($totalAmountPaid) }}</div>
                </div>
                <div class="p-4 rounded bg-white shadow">
                    <div class="text-gray-500 text-sm">Outstanding Balance</div>
                    <div class="text-lg font-bold">UGX {{ number_format($outstandingBalance) }}</div>
                </div>
                <div class="p-4 rounded bg-white shadow">
                    <div class="text-gray-500 text-sm">Settled Credits</div>
                    <div class="text-lg font-bold">{{ number_format($settledCredits) }}</div>
                </div>
            </div>

            <!-- Credits Table -->
            <div class="bg-white rounded shadow overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-100">
                        <tr class="text-lg">
                            <th class="px-4 py-2 text-left">Date</th>
                            <th class="px-4 py-2 text-left">Customer</th>
                            <th class="px-4 py-2 text-left">Sale Ref</th>
                            <th class="px-4 py-2 text-left">Amount Due</th>
                            <th class="px-4 py-2 text-left">Amount Paid</th>
                            <th class="px-4 py-2 text-left">Balance</th>
                            <th class="px-4 py-2 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($credits as $credit)
                            <tr class="border-t text-l">
                                <td class="px-4 py-2">
                                    {{ \Carbon\Carbon::parse($credit->created_at)->format('Y-m-d') }}
                                </td>
                                <td class="px-4 py-2">{{ $credit->customer->name ?? '—' }}</td>
                                <td class="px-4 py-2">{{ $credit->sale->id ?? '—' }}</td>
                                <td class="px-4 py-2">UGX {{ number_format($credit->amount_due, 2) }}</td>
                                <td class="px-4 py-2">UGX {{ number_format($credit->amount_paid, 2) }}</td>
                                <td class="px-4 py-2">UGX {{ number_format($credit->balance, 2) }}</td>
                                <td class="px-4 py-2">
                                    @if($credit->status === 'open')
                                        <span class="ml-2 px-2 py-1 bg-yellow-100 text-yellow-700 text-xs rounded font-semibold">
                                            Open
                                        </span>
                                    @else
                                        <span class="ml-2 px-2 py-1 bg-green-100 text-green-700 text-xs rounded font-semibold">
                                            Closed
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500 text-xs">
                                    No credits found for {{ strtolower($label) }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>

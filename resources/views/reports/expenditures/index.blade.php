<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Expenditure Reports
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">

            <!-- Filter buttons + PDF download -->
            <div class="flex items-center justify-between mb-4 overflow-x-auto">
                <div class="flex items-center gap-2 text-l">
                    <a href="{{ route('reports.expenditures', ['filter' => 'daily']) }}"
                       class="px-3 py-1 rounded {{ $filter==='daily' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-800' }}">
                       Daily
                    </a>
                    <a href="{{ route('reports.expenditures', ['filter' => 'weekly']) }}"
                       class="px-3 py-1 rounded {{ $filter==='weekly' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-800' }}">
                       Weekly
                    </a>
                    <a href="{{ route('reports.expenditures', ['filter' => 'monthly']) }}"
                       class="px-3 py-1 rounded {{ $filter==='monthly' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-800' }}">
                       Monthly
                    </a>

                    <a href="{{ route('reports.expenditures.pdf', ['filter' => $filter]) }}"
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
                    <div class="text-gray-500 text-sm">Number of Expenses</div>
                    <div class="text-lg font-bold">{{ number_format($totalExpenses) }}</div>
                </div>
                <div class="p-4 rounded bg-white shadow">
                    <div class="text-gray-500 text-sm">Total Expenses</div>
                    <div class="text-lg font-bold">UGX {{ number_format($sumExpenses) }}</div>
                </div>
                <div class="p-4 rounded bg-white shadow">
                    <div class="text-gray-500 text-sm">Average Expense</div>
                    <div class="text-lg font-bold">UGX {{ number_format($averageExpense, 2) }}</div>
                </div>
                <div class="p-4 rounded bg-white shadow">
                    <div class="text-gray-500 text-sm">Highest Expense</div>
                    <div class="text-lg font-bold">UGX {{ number_format($highestExpense, 2) }}</div>
                </div>
                <div class="p-4 rounded bg-white shadow">
                    <div class="text-gray-500 text-sm">Lowest Expense</div>
                    <div class="text-lg font-bold">UGX {{ number_format($lowestExpense, 2) }}</div>
                </div>
            </div>

            <!-- Expenditures Table -->
            <div class="overflow-x-auto">
                    <table class="min-w-full border rounded-md">
                        <thead class="bg-gray-100">
                            <tr class="text-left text-lg font-medium text-gray-700">
                                <th class="px-3 py-2">Date</th>
                                <th class="px-3 py-2">Title</th>
                                <th class="px-3 py-2">Category</th>
                                <th class="px-3 py-2">Amount</th>
                                <th class="px-3 py-2">Paid To</th>
                                <th class="px-3 py-2">Notes</th>
                                <th class="px-3 py-2">Entered By</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($expenditures as $expense)
                                <tr class="border-t text-l">
                                    <td class="px-3 py-2">{{ \Carbon\Carbon::parse($expense->date_incurred)->format('Y-m-d') }}</td>
                                    <td class="px-3 py-2">{{ $expense->title }}</td>
                                    <td class="px-3 py-2">{{ $expense->category->name ?? '—' }}</td>
                                    <td class="px-3 py-2">{{ number_format($expense->amount, 2) }}</td>
                                    <td class="px-3 py-2">{{ $expense->paid_to ?? '—' }}</td>
                                    <td class="px-3 py-2">{{ $expense->notes ?? '—' }}</td>
                                    <td class="px-3 py-2">{{ $expense->user->name ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-3 py-4 text-center text-gray-500 text-xs">
                                        No expenses found for the selected filters.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

        </div>
    </div>
</x-app-layout>

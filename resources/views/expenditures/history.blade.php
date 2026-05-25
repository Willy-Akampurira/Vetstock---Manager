<x-app-layout>

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Expense History') }}
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Filters --}}
                @role ('Super Admin|Admin')
                <form method="GET" action="{{ route('expenditures.history') }}" class="mb-6">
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
                                    class="px-4 py-2 bg-green-600 text-white text-l rounded hover:bg-green-700">
                                Filter
                            </button>
                        </div>
                    </div>
                </form>
                @endrole

                {{-- Preset quick filters --}}
                @role ('Super Admin|Admin')
                <div class="flex flex-wrap gap-2 mb-6">
                    <a href="{{ route('expenditures.history', ['from' => now()->startOfWeek()->toDateString(), 'to' => now()->toDateString()]) }}"
                       class="px-3 py-1 bg-gray-100 rounded-md text-sm hover:bg-gray-200">This week</a>
                    <a href="{{ route('expenditures.history', ['from' => now()->subDays(6)->toDateString(), 'to' => now()->toDateString()]) }}"
                       class="px-3 py-1 bg-gray-100 rounded-md text-sm hover:bg-gray-200">Last 7 days</a>
                    <a href="{{ route('expenditures.history', ['from' => now()->startOfMonth()->toDateString(), 'to' => now()->toDateString()]) }}"
                       class="px-3 py-1 bg-gray-100 rounded-md text-sm hover:bg-gray-200">This month</a>
                </div>
                @endrole

                {{-- Summary KPIs --}}
                @role ('Super Admin|Admin')
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
                    <div class="p-4 bg-gray-50 rounded-md">
                        <div class="text-sm text-gray-600">Total Expenses</div>
                        <div class="text-lg font-semibold">UGX {{ number_format($summary['total_expenses'], 2) }}</div>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-md">
                        <div class="text-sm text-gray-600">Average Expense</div>
                        <div class="text-lg font-semibold">UGX {{ number_format($summary['average_expense'], 2) }}</div>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-md">
                        <div class="text-sm text-gray-600">Highest Expense</div>
                        <div class="text-lg font-semibold">UGX {{ number_format($summary['highest_expense'], 2) }}</div>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-md">
                        <div class="text-sm text-gray-600">Lowest Expense</div>
                        <div class="text-lg font-semibold">UGX {{ number_format($summary['lowest_expense'], 2) }}</div>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-md">
                        <div class="text-sm text-gray-600">Number of Expenses</div>
                        <div class="text-lg font-semibold">{{ number_format($summary['count']) }}</div>
                    </div>
                </div>
                @endrole

                {{-- Expenses table --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full border rounded-md">
                        <thead>
                            <tr class="bg-gray-100 text-left text-lg font-medium text-gray-700">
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

                {{-- Pagination --}}
                <div class="mt-6">
                    {{ $expenditures->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Credits Management') }}
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Flash messages --}}
                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded text-xs">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Filters --}}
                @role ('Super Admin|Admin')
                <form method="GET" action="{{ route('credits.index') }}" class="mb-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 items-end">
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
                <div class="flex flex-wrap gap-2 mb-4">
                    <a href="{{ route('credits.index', ['from' => now()->startOfWeek()->toDateString(), 'to' => now()->toDateString()]) }}"
                       class="px-3 py-1 bg-gray-100 rounded-md text-sm hover:bg-gray-200">This week</a>
                    <a href="{{ route('credits.index', ['from' => now()->subDays(6)->toDateString(), 'to' => now()->toDateString()]) }}"
                       class="px-3 py-1 bg-gray-100 rounded-md text-sm hover:bg-gray-200">Last 7 days</a>
                    <a href="{{ route('credits.index', ['from' => now()->startOfMonth()->toDateString(), 'to' => now()->toDateString()]) }}"
                       class="px-3 py-1 bg-gray-100 rounded-md text-sm hover:bg-gray-200">This month</a>
                </div>
                @endrole

                {{-- Summary KPIs --}}
                @role ('Super Admin|Admin')
                <div class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-4">
                    <div class="p-3 bg-gray-50 rounded-md">
                        <div class="text-sm text-gray-600">Total Credits Issued</div>
                        <div class="text-lg font-semibold">{{ number_format($summary['total_credits']) }}</div>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-md">
                        <div class="text-sm text-gray-600">Total Credit Sales (Amount Due)</div>
                        <div class="text-lg font-semibold">UGX {{ number_format($summary['total_amount_due'], 0) }}</div>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-md">
                        <div class="text-sm text-gray-600">Total Credit Amount Paid</div>
                        <div class="text-lg font-semibold">UGX {{ number_format($summary['total_amount_paid'], 0) }}</div>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-md">
                        <div class="text-sm text-gray-600">Outstanding Balance</div>
                        <div class="text-lg font-semibold">UGX {{ number_format($summary['outstanding_balance'], 0) }}</div>
                    </div>
                </div>
                @endrole

                {{-- Credits Table --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full border rounded-md">
                        <thead>
                            <tr class="bg-gray-100 text-left text-lg text-lg">
                                <th class="px-3 py-2">Customer</th>
                                <th class="px-3 py-2">Sale ID</th>
                                <th class="px-3 py-2">Amount Due</th>
                                <th class="px-3 py-2">Amount Paid</th>
                                <th class="px-3 py-2">Balance</th>
                                <th class="px-3 py-2">Status</th>
                                <th class="px-3 py-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($credits as $credit)
                                <tr class="border-t text-md text-l">
                                    <td class="px-3 py-2">{{ $credit->customer->name ?? '—' }}</td>
                                    <td class="px-3 py-2">{{ $credit->sale_id }}</td>
                                    <td class="px-3 py-2">UGX {{ number_format($credit->amount_due, 0) }}</td>
                                    <td class="px-3 py-2">UGX {{ number_format($credit->amount_paid, 0) }}</td>
                                    <td class="px-3 py-2 font-semibold">UGX {{ number_format($credit->balance, 0) }}</td>
                                    <td class="px-3 py-2">
                                        <span class="px-2 py-1 rounded text-sm font-semibold
                                            @if($credit->status === 'open')
                                                bg-yellow-100 text-yellow-700
                                            @elseif($credit->status === 'closed')
                                                bg-green-100 text-green-700
                                            @else
                                                bg-gray-100 text-gray-700
                                            @endif">
                                            {{ ucfirst($credit->status) }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 flex gap-2">
                                        {{-- Repay --}}
                                        <a href="{{ route('credits.repay', $credit->id) }}"
                                           class="px-3 py-1 text-l rounded border text-green-600 hover:bg-green-50">
                                            Repay
                                        </a>
                                        {{-- Delete --}}
                                        <a href="{{ route('credits.destroy', $credit->id) }}"
                                           onclick="return confirm('Are you sure you want to delete this credit record?');"
                                           class="px-3 py-1 text-l rounded border text-red-600 hover:bg-red-50">
                                            Delete
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-3 py-4 text-center text-gray-500 text-xs">
                                        No credits found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-4">
                    {{ $credits->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

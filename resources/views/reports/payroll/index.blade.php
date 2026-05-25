<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Payroll Reports
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">

            <!-- Filter buttons + PDF download -->
            <div class="flex items-center justify-between mb-4 overflow-x-auto">
                <div class="flex items-center gap-2 text-l">
                    <a href="{{ route('reports.payroll', ['filter' => 'daily']) }}"
                       class="px-3 py-1 rounded {{ $filter==='daily' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-800' }}">
                       Daily
                    </a>
                    <a href="{{ route('reports.payroll', ['filter' => 'weekly']) }}"
                       class="px-3 py-1 rounded {{ $filter==='weekly' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-800' }}">
                       Weekly
                    </a>
                    <a href="{{ route('reports.payroll', ['filter' => 'monthly']) }}"
                       class="px-3 py-1 rounded {{ $filter==='monthly' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-800' }}">
                       Monthly
                    </a>

                    <a href="{{ route('reports.payroll.pdf', ['filter' => $filter]) }}"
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
                    <div class="text-gray-500 text-sm">Employees Paid</div>
                    <div class="text-lg font-bold">{{ number_format($employeesPaid) }}</div>
                </div>
                <div class="p-4 rounded bg-white shadow">
                    <div class="text-gray-500 text-sm">Total Gross Salary</div>
                    <div class="text-lg font-bold">UGX {{ number_format($totalGross) }}</div>
                </div>
                <div class="p-4 rounded bg-white shadow">
                    <div class="text-gray-500 text-sm">Total Deductions</div>
                    <div class="text-lg font-bold">UGX {{ number_format($totalDeductions) }}</div>
                </div>
                <div class="p-4 rounded bg-white shadow">
                    <div class="text-gray-500 text-sm">Total Net Salary</div>
                    <div class="text-lg font-bold">UGX {{ number_format($totalNet) }}</div>
                </div>
            </div>

            <!-- Payroll Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Serial No.</th>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Employee</th>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Position</th>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Month</th>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Gross Salary</th>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Net Salary</th>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Payment Status</th>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Created At</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($payrolls as $payroll)
                            <tr>
                                <td class="px-4 py-2 text-l text-gray-700">{{ $loop->iteration }}</td>
                                <td class="px-4 py-2 text-l text-gray-700">{{ $payroll->employee->full_name }}</td>
                                <td class="px-4 py-2 text-l text-gray-700">{{ $payroll->employee->position }}</td>
                                <!-- ✅ Format Month -->
                                <td class="px-4 py-2 text-l text-gray-700">
                                    @if($payroll->month instanceof \Carbon\Carbon)
                                        {{ $payroll->month->format('F') }}
                                    @else
                                        {{ $payroll->month }}
                                    @endif
                                </td>
                                <td class="px-4 py-2 text-l text-gray-700">{{ number_format($payroll->gross_salary, 2) }}</td>
                                <td class="px-4 py-2 text-l font-semibold text-green-600">{{ number_format($payroll->net_salary, 2) }}</td>
                                <td class="px-4 py-2 text-l 
                                    {{ $payroll->payment_status === 'Paid' ? 'text-green-600 font-semibold' : 'text-yellow-600 font-semibold' }}">
                                    {{ $payroll->payment_status }}
                                </td>
                                <td class="px-4 py-2 text-l text-gray-700">{{ $payroll->created_at->format('Y-m-d') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-4 text-center text-gray-500 text-xs">
                                    No payroll records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>

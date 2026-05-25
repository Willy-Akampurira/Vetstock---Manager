<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Payroll History
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded text-xs">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Add Payroll Button -->
            <div class="flex justify-end mb-4">
                <a href="{{ route('payrolls.create') }}"
                   class="px-4 py-2 text-l bg-green-600 text-white rounded shadow hover:bg-green-700">
                    Add Payroll
                </a>
            </div>

            <!-- Payrolls Table -->
            <div class="bg-white rounded shadow p-6 overflow-x-auto">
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

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $payrolls->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add Payroll
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded text-xs">
                    {{ session('success') }}
                </div>
            @endif

            <!-- View Payroll History Button -->
            <div class="flex justify-end mb-4">
                <a href="{{ route('payrolls.history') }}"
                   class="px-4 py-2 text-l bg-blue-600 text-white rounded shadow hover:bg-blue-700">
                    View Payroll History
                </a>
            </div>

            <!-- Form Card -->
            <div class="bg-white rounded shadow p-6">
                <form action="{{ route('payrolls.store') }}" method="POST">
                    @csrf

                    <!-- Employee -->
                    <div class="mb-4">
                        <label for="employee_id" class="block text-gray-700 font-semibold mb-2 text-lg">Employee</label>
                        <select name="employee_id" id="employee_id"
                                class="w-full border-gray-300 rounded shadow-sm text-l focus:ring-green-500 focus:border-green-500" required>
                            <option value="">-- Select Employee --</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->full_name }} ({{ $employee->position }})
                                </option>
                            @endforeach
                        </select>
                        @error('employee_id')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Month -->
                    <div class="mb-4">
                        <label for="month" class="block text-gray-700 font-semibold mb-2 text-lg">Month</label>
                        <select name="month" id="month"
                                class="w-full border-gray-300 rounded shadow-sm text-l focus:ring-green-500 focus:border-green-500" required>
                            <option value="">-- Select Month --</option>
                            @foreach(['January','February','March','April','May','June','July','August','September','October','November','December'] as $m)
                                <option value="{{ $m }}" {{ old('month') == $m ? 'selected' : '' }}>{{ $m }}</option>
                            @endforeach
                        </select>
                        @error('month')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Gross Salary -->
                    <div class="mb-4">
                        <label for="gross_salary" class="block text-gray-700 font-semibold mb-2 text-lg">Gross Salary</label>
                        <input type="number" step="0.01" name="gross_salary" id="gross_salary"
                               class="w-full border-gray-300 rounded shadow-sm text-l focus:ring-green-500 focus:border-green-500"
                               value="{{ old('gross_salary') }}" required>
                        @error('gross_salary')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Net Salary -->
                    <div class="mb-4">
                        <label for="net_salary" class="block text-gray-700 font-semibold mb-2 text-lg">Net Salary</label>
                        <input type="number" step="0.01" name="net_salary" id="net_salary"
                               class="w-full border-gray-300 rounded shadow-sm text-l focus:ring-green-500 focus:border-green-500"
                               value="{{ old('net_salary') }}" required>
                        @error('net_salary')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Payment Status -->
                    <div class="mb-4">
                        <label for="payment_status" class="block text-gray-700 font-semibold mb-2 text-lg">Payment Status</label>
                        <select name="payment_status" id="payment_status"
                                class="w-full border-gray-300 rounded shadow-sm text-l focus:ring-green-500 focus:border-green-500">
                            <option value="Pending" {{ old('payment_status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Paid" {{ old('payment_status') == 'Paid' ? 'selected' : '' }}>Paid</option>
                        </select>
                        @error('payment_status')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit -->
                    <div class="flex justify-end">
                        <button type="submit"
                                class="px-6 py-2 text-l bg-green-600 text-white rounded shadow hover:bg-green-700">
                            Save Payroll
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>

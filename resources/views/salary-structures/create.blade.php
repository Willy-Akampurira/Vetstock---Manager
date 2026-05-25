<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Set Salary Structure
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded text-xs">
                    {{ session('success') }}
                </div>
            @endif

            <!-- View Salary Structures Button -->
            <div class="flex justify-end mb-4">
                <a href="{{ route('salary-structures.index') }}"
                   class="px-4 py-2 text-l bg-blue-600 text-white rounded shadow hover:bg-blue-700">
                    View Salary Structures
                </a>
            </div>

            <!-- Form Card -->
            <div class="bg-white rounded shadow p-6">
                <form action="{{ route('salary-structures.store') }}" method="POST">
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

                    <!-- Basic Salary -->
                    <div class="mb-4">
                        <label for="basic" class="block text-gray-700 font-semibold mb-2 text-lg">Basic Salary</label>
                        <input type="number" step="0.01" name="basic" id="basic"
                               class="w-full border-gray-300 rounded shadow-sm text-lg focus:ring-green-500 focus:border-green-500"
                               value="{{ old('basic') }}" required>
                        @error('basic')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Allowances -->
                    <div class="mb-4">
                        <label for="allowances" class="block text-gray-700 font-semibold mb-2 text-lg">Allowances</label>
                        <input type="number" step="0.01" name="allowances" id="allowances"
                               class="w-full border-gray-300 rounded shadow-sm text-lg focus:ring-green-500 focus:border-green-500"
                               value="{{ old('allowances') }}">
                        @error('allowances')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deductions -->
                    <div class="mb-4">
                        <label for="deductions" class="block text-gray-700 font-semibold mb-2 text-lg">Deductions</label>
                        <input type="number" step="0.01" name="deductions" id="deductions"
                               class="w-full border-gray-300 rounded shadow-sm text-l focus:ring-green-500 focus:border-green-500"
                               value="{{ old('deductions') }}">
                        @error('deductions')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit -->
                    <div class="flex justify-end">
                        <button type="submit"
                                class="px-6 py-2 text-l bg-green-600 text-white rounded shadow hover:bg-green-700">
                            Save Salary Structure
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>

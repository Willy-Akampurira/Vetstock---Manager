<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Salary Structures
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded text-xs">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Add Salary Structure Button -->
            <div class="flex justify-end mb-4">
                <a href="{{ route('salary-structures.create') }}"
                   class="px-4 py-2 text-l bg-green-600 text-white rounded shadow hover:bg-green-700">
                    Set New Salary Structure
                </a>
            </div>

            <!-- Salary Structures Table -->
            <div class="bg-white rounded shadow p-6 overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Serial No.</th>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Employee</th>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Position</th>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Basic Salary</th>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Allowances</th>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Deductions</th>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Net Salary</th>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Created At</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($salaryStructures as $structure)
                            <tr>
                                <td class="px-4 py-2 text-l text-gray-700">{{ $loop->iteration }}</td>
                                <td class="px-4 py-2 text-l text-gray-700">
                                    {{ $structure->employee->full_name }}
                                </td>
                                <td class="px-4 py-2 text-l text-gray-700">
                                    {{ $structure->employee->position }}
                                </td>
                                <td class="px-4 py-2 text-l text-gray-700">
                                    {{ number_format($structure->basic, 2) }}
                                </td>
                                <td class="px-4 py-2 text-l text-gray-700">
                                    {{ number_format($structure->allowances, 2) }}
                                </td>
                                <td class="px-4 py-2 text-l text-gray-700">
                                    {{ number_format($structure->deductions, 2) }}
                                </td>
                                <td class="px-4 py-2 text-l font-semibold text-green-600">
                                    {{ number_format($structure->basic + $structure->allowances - $structure->deductions, 2) }}
                                </td>
                                <td class="px-4 py-2 text-l text-gray-700">
                                    {{ $structure->created_at->format('Y-m-d') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-4 text-center text-gray-500 text-xs">
                                    No salary structures found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $salaryStructures->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

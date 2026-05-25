<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Employees List
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded text-xs">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Employees Table -->
            <div class="bg-white rounded shadow p-6 overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Serial No.</th>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Full Name</th>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Email</th>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Phone</th>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Position</th>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Hire Date</th>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Status</th>
                            <th class="px-4 py-2 text-left text-lg font-semibold text-gray-600">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($employees as $employee)
                            <tr>
                                <td class="px-4 py-2 text-l text-gray-700">{{ $loop->iteration }}</td>
                                <td class="px-4 py-2 text-l text-gray-700">{{ $employee->full_name }}</td>
                                <td class="px-4 py-2 text-l text-gray-700">{{ $employee->email }}</td>
                                <td class="px-4 py-2 text-l text-gray-700">{{ $employee->phone_number }}</td>
                                <td class="px-4 py-2 text-l text-gray-700">{{ $employee->position }}</td>
                                <td class="px-4 py-2 text-l text-gray-700">{{ $employee->hire_date->format('Y-m-d') }}</td>
                                <td class="px-4 py-2 text-l">
                                    @if($employee->status === 'active')
                                        <span class="px-2 py-1 rounded text-white bg-green-500">
                                            Active
                                        </span>
                                    @elseif($employee->status === 'inactive')
                                        <span class="px-2 py-1 rounded text-white bg-yellow-500">
                                            Inactive
                                        </span>
                                    @elseif($employee->status === 'terminated')
                                        <span class="px-2 py-1 rounded text-white bg-red-600">
                                            Terminated
                                        </span>
                                    @else
                                        <span class="px-2 py-1 rounded text-white bg-gray-500">
                                            Unknown
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-2 text-sm">
                                    <!-- Change Status Dropdown -->
                                    <form action="{{ route('employees.updateStatus', $employee->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()"
                                                class="border-gray-300 rounded shadow-sm text-sm focus:ring-green-500 focus:border-green-500
                                                       @if($employee->status === 'active') text-green-600
                                                       @elseif($employee->status === 'inactive') text-yellow-600
                                                       @elseif($employee->status === 'terminated') text-red-600
                                                       @endif">
                                            <option value="active" {{ $employee->status === 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="inactive" {{ $employee->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                            <option value="terminated" {{ $employee->status === 'terminated' ? 'selected' : '' }}>Terminated</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-4 text-center text-gray-500 text-xs">
                                    No employees found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $employees->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

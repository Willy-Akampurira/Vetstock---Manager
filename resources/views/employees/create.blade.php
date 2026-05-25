<x-app-layout>

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add Employee
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">

            <!-- Form Card -->
            <div class="bg-white rounded shadow p-6">
                <form action="{{ route('employees.store') }}" method="POST">
                    @csrf

                    <!-- Full Name -->
                    <div class="mb-4">
                        <label for="full_name" class="block text-gray-700 font-semibold mb-2 text-lg">Full Name</label>
                        <input type="text" name="full_name" id="full_name"
                               class="w-full border-gray-300 rounded shadow-sm text-l focus:ring-green-500 focus:border-green-500"
                               value="{{ old('full_name') }}" required>
                        @error('full_name')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-4">
                        <label for="email" class="block text-gray-700 font-semibold mb-2 text-lg">Email</label>
                        <input type="email" name="email" id="email"
                               class="w-full border-gray-300 rounded shadow-sm text-l focus:ring-green-500 focus:border-green-500"
                               value="{{ old('email') }}" required>
                        @error('email')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone Number -->
                    <div class="mb-4">
                        <label for="phone_number" class="block text-gray-700 font-semibold mb-2 text-lg">Phone Number</label>
                        <input type="text" name="phone_number" id="phone_number"
                               class="w-full border-gray-300 rounded shadow-sm text-l focus:ring-green-500 focus:border-green-500"
                               value="{{ old('phone_number') }}">
                        @error('phone_number')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Position -->
                    <div class="mb-4">
                        <label for="position" class="block text-gray-700 font-semibold mb-2 text-lg">Position</label>
                        <input type="text" name="position" id="position"
                               class="w-full border-gray-300 rounded shadow-sm text-l focus:ring-green-500 focus:border-green-500"
                               value="{{ old('position') }}" required>
                        @error('position')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Hire Date -->
                    <div class="mb-4">
                        <label for="hire_date" class="block text-gray-700 font-semibold mb-2 text-lg">Hire Date</label>
                        <input type="date" name="hire_date" id="hire_date"
                               class="w-full border-gray-300 rounded shadow-sm text-lg focus:ring-green-500 focus:border-green-500"
                               value="{{ old('hire_date') }}" required>
                        @error('hire_date')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="mb-4">
                        <label for="status" class="block text-gray-700 font-semibold mb-2 text-lg">Status</label>
                        <select name="status" id="status"
                                class="w-full border-gray-300 rounded shadow-sm text-l focus:ring-green-500 focus:border-green-500" required>
                            <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="terminated" {{ old('status') === 'terminated' ? 'selected' : '' }}>Terminated</option>
                        </select>
                        @error('status')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit -->
                    <div class="flex justify-end">
                        <button type="submit"
                                class="px-6 py-2 text-l bg-green-600 text-white rounded shadow hover:bg-green-700">
                            Save Employee
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>

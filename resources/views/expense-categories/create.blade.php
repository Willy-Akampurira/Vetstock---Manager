<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add Category
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">

            <!-- Form Card -->
            <div class="bg-white rounded shadow p-6">
                <form action="{{ route('expense-categories.store') }}" method="POST">
                    @csrf

                    <!-- Name -->
                    <div class="mb-4">
                        <label for="name" class="block text-gray-700 font-semibold mb-2 text-lg">Category Name</label>
                        <input type="text" name="name" id="name"
                               class="w-full border-gray-300 rounded shadow-sm text-l focus:ring-green-500 focus:border-green-500"
                               value="{{ old('name') }}" required>
                        @error('name')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label for="description" class="block text-gray-700 font-semibold mb-2 text-lg">Description</label>
                        <textarea name="description" id="description" rows="3"
                                  class="w-full border-gray-300 rounded shadow-sm text-l focus:ring-green-500 focus:border-green-500">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit -->
                    <div class="flex justify-end">
                        <button type="submit"
                                class="px-6 py-2 text-l bg-green-600 text-white rounded shadow hover:bg-green-700">
                            Save Category
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>

<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add Expense
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">

            <!-- Form Card -->
            <div class="bg-white rounded shadow p-6">
                <form action="{{ route('expenditures.store') }}" method="POST">
                    @csrf

                    <!-- Title -->
                    <div class="mb-4">
                        <label for="title" class="block text-gray-700 font-semibold mb-2 text-lg">Title</label>
                        <input type="text" name="title" id="title"
                               class="w-full border-gray-300 rounded shadow-sm text-l focus:ring-green-500 focus:border-green-500"
                               value="{{ old('title') }}" required>
                        @error('title')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div class="mb-4">
                        <label for="category_id" class="block text-gray-700 font-semibold mb-2 text-lg">Category</label>
                        <select name="category_id" id="category_id"
                                class="w-full border-gray-300 rounded shadow-sm text-l focus:ring-green-500 focus:border-green-500"
                                required>
                            <option value="">-- Select Category --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Amount -->
                    <div class="mb-4">
                        <label for="amount" class="block text-gray-700 font-semibold mb-2 text-lg">Amount (UGX)</label>
                        <input type="number" step="0.01" name="amount" id="amount"
                               class="w-full border-gray-300 rounded shadow-sm text-l focus:ring-green-500 focus:border-green-500"
                               value="{{ old('amount') }}" required>
                        @error('amount')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Date Incurred -->
                    <div class="mb-4">
                        <label for="date_incurred" class="block text-gray-700 font-semibold mb-2 text-lg">Date Incurred</label>
                        <input type="date" name="date_incurred" id="date_incurred"
                               class="w-full border-gray-300 rounded shadow-sm text-l focus:ring-green-500 focus:border-green-500"
                               value="{{ old('date_incurred') }}" required>
                        @error('date_incurred')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Paid To -->
                    <div class="mb-4">
                        <label for="paid_to" class="block text-gray-700 font-semibold mb-2 text-lg">Paid To</label>
                        <input type="text" name="paid_to" id="paid_to"
                               class="w-full border-gray-300 rounded shadow-sm text-l focus:ring-green-500 focus:border-green-500"
                               value="{{ old('paid_to') }}">
                        @error('paid_to')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div class="mb-4">
                        <label for="notes" class="block text-gray-700 font-semibold mb-2 text-lg">Notes</label>
                        <textarea name="notes" id="notes" rows="3"
                                  class="w-full border-gray-300 rounded shadow-sm text-l focus:ring-green-500 focus:border-green-500">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit -->
                    <div class="flex justify-end">
                        <button type="submit"
                                class="px-6 py-2 text-l bg-green-600 text-white rounded shadow hover:bg-green-700">
                            Save Expense
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>

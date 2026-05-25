<x-app-layout>
    <h2 class="text-xl font-semibold mb-4">
            Edit Category
        </h2>

    <form method="POST" action="{{ route('inventory.categories.update', $category) }}" class="space-y-4">
        @csrf @method('PATCH')
        <div>
            <label class="block text-lg font-medium">Name</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}"
                   class="w-full mt-1 rounded-md text-l border-gray-300 focus:border-green-500 focus:ring-green-500">
            @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-lg font-medium">Description</label>
            <textarea name="description" rows="3"
                      class="w-full mt-1 rounded-md text-l border-gray-300 focus:border-green-500 focus:ring-green-500">{{ old('description', $category->description) }}</textarea>
            @error('description') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <button class="px-4 py-2 text-l bg-green-600 text-white rounded-md hover:bg-green-700">Update</button>
    </form>
</x-app-layout>

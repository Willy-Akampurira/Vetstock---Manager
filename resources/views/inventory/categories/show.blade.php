<x-app-layout>
    <x-slot name="title">Category Details</x-slot>

    <div class="bg-white shadow rounded p-4">
        <h2 class="text-xl font-semibold mb-2">{{ $category->name }}</h2>
        <p class="text-gray-600 mb-4">{{ $category->description }}</p>

        <div class="mt-4">
            <a href="{{ route('inventory.categories.edit', $category) }}" 
               class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Edit</a>
            <form method="POST" action="{{ route('inventory.categories.destroy', $category) }}" 
                  class="inline ml-2" 
                  onsubmit="return confirm('Delete this category?')">
                @csrf @method('DELETE')
                <button class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">Delete</button>
            </form>
        </div>
    </div>
</x-app-layout>

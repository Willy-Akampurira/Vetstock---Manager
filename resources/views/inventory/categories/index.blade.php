<x-app-layout>
    <h2 class="text-xl font-semibold mb-4">
            Categories
        </h2>

    {{-- WhatsApp-style Search bar with SVG icon --}}
    <form method="GET" action="{{ route('inventory.categories') }}" class="mb-4">
        <div class="relative">
            <input 
                type="text" 
                name="q" 
                value="{{ request('q') }}" 
                class="w-full pl-5 pr-12 py-2 rounded-full border border-gray-300 
                    focus:border-green-500 focus:ring-green-500 text-l" 
                placeholder="Search categories..."
            />

            {{-- SVG search icon as submit button --}}
            <button type="submit"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-green-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1110.5 3a7.5 7.5 0 016.15 13.65z" />
                </svg>
            </button>
        </div>
    </form>

    @if(session('status'))
        <div class="mb-3 text-green-700 text-xs">{{ session('status') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-3 text-red-700 text-xs">{{ session('error') }}</div>
    @endif

    <div class="mb-4">
        <a href="{{ route('inventory.categories.create') }}"
           class="px-4 py-2 text-l bg-green-600 text-white rounded-md hover:bg-green-700">
            Add category
        </a>
    </div>

    <div class="bg-white shadow rounded overflow-x-auto">
        <table class="min-w-full ">
            <thead>
                <tr class="text-left text-lg">
                    <th class="p-3">Name</th>
                    <th class="p-3">Description</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr class="border-t text-l">
                        <td class="p-3">{{ $category->name }}</td>
                        <td class="p-3 text-gray-600">{{ $category->description }}</td>
                        <td class="p-3">
                            <a href="{{ route('inventory.categories.edit', $category) }}" 
                               class="px-3 py-1 text-l rounded border text-blue-600 hover:bg-blue-50">Edit</a>
                            <form method="POST" action="{{ route('inventory.categories.destroy', $category) }}" 
                                  class="inline ml-2" 
                                  onsubmit="return confirm('Delete this category?')">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1 text-l rounded border text-red-600 hover:bg-red-50">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="p-3 text-gray-500 text-xs">No categories found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $categories->links() }}
    </div>
</x-app-layout>

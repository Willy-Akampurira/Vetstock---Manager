<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Expense Categories
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">

            <!-- Success Message -->
            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-3 rounded mb-4 text-xs">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Add Category Button -->
            <div class="flex justify-end mb-4">
                <a href="{{ route('expense-categories.create') }}"
                   class="px-4 py-2 bg-green-600 text-l text-white rounded shadow hover:bg-green-700">
                     Add Category
                </a>
            </div>

            <!-- Categories Table -->
            <div class="bg-white rounded shadow p-6 overflow-x-auto">
                <table class="min-w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-left text-l">
                            <th class="px-4 py-2 border">Name</th>
                            <th class="px-4 py-2 border">Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr class"text-l">
                                <td class="px-4 py-2 border">{{ $category->name }}</td>
                                <td class="px-4 py-2 border">{{ $category->description }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="px-4 py-2 text-center text-gray-500 text-xs">
                                    No categories found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>

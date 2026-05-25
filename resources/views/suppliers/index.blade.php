<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Suppliers') }}
        </h2>
    
    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded p-6">

                {{-- Success Message --}}
                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-xs">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Buttons row --}}
                <div class="flex justify-between mb-4 text-l">
                    <a href="{{ route('suppliers.create') }}"
                       class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                        Add Supplier
                    </a>

                    <a href="{{ route('suppliers.trash') }}"
                       class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                        View Trash
                    </a>
                </div>

                {{-- Search bar (full width, below buttons) --}}
                <form method="GET" action="{{ route('suppliers.index') }}" class="mb-6">
                    <div class="relative w-full">
                        <input
                            type="text"
                            name="search" {{-- ✅ use a clear name that matches controller --}}
                            value="{{ request('search') }}"
                            placeholder="Search suppliers by name or company..."
                            class="w-full rounded-full border pl-5 pr-12 py-3 shadow-sm text-l focus:border-green-500 focus:ring-green-500"
                        />

                        {{-- Search Icon Button (submit) --}}
                        <button type="submit"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-green-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1110.5 3a7.5 7.5 0 016.15 13.65z" />
                            </svg>
                        </button>

                        {{-- Clear Button --}}
                        @if(request('search'))
                            <a href="{{ route('suppliers.index') }}"
                            class="absolute right-12 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700 text-sm">
                                Clear
                            </a>
                        @endif
                    </div>
                </form>
                
                <div class="overflow-x-auto">
                    {{-- Suppliers table --}}
                    <table class="min-w-full border border-gray-200 text-left">
                        <thead class="bg-gray-100">
                            <tr class="text-lg">
                                <th class="px-4 py-2 border">Name</th>
                                <th class="px-4 py-2 border">Company</th>
                                <th class="px-4 py-2 border">Contact Person</th>
                                <th class="px-4 py-2 border">Contact</th>
                                <th class="px-4 py-2 border">Email</th>
                                <th class="px-4 py-2 border">Status</th>
                                <th class="px-4 py-2 border">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($suppliers as $supplier)
                                <tr class="text-l">
                                    <td class="px-4 py-2 border">{{ $supplier->name }}</td>
                                    <td class="px-4 py-2 border">{{ $supplier->company }}</td>
                                    <td class="px-4 py-2 border">{{ $supplier->contact_person }}</td>
                                    <td class="px-4 py-2 border">{{ $supplier->contact }}</td>
                                    <td class="px-4 py-2 border">{{ $supplier->email }}</td>
                                    <td class="px-4 py-2 border">
                                        <span class="{{ $supplier->status === 'active' ? 'text-yellow-600' : 'text-red-600' }}">
                                            {{ ucfirst($supplier->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 border">
                                        <div class="flex justify-left gap-2">
                                            <a href="{{ route('suppliers.show', $supplier->id) }}"
                                               class="px-3 py-1 text-l rounded border text-green-600 hover:bg-green-50">
                                                View
                                            </a>
                                            <a href="{{ route('suppliers.edit', $supplier->id) }}"
                                               class="px-3 py-1 text-l rounded border text-blue-600 hover:bg-blue-50">
                                                Edit
                                            </a>
                                            <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this supplier?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1 text-l rounded border text-red-600 hover:bg-red-50">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-2 text-center text-gray-500 text-xs">
                                        No suppliers found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                

                <div class="mt-4">
                    {{ $suppliers->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

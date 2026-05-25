<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Trashed Suppliers') }}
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

                <div class="flex justify-between mb-4">
                    <a href="{{ route('suppliers.index') }}"
                       class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 text-l">
                        ← Back to Suppliers
                    </a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 text-left">
                        <thead class="bg-gray-100">
                            <tr class="text-lg">
                                <th class="px-4 py-2 border">Name</th>
                                <th class="px-4 py-2 border">Company</th>
                                <th class="px-4 py-2 border">Contact Person</th>
                                <th class="px-4 py-2 border">Contact</th>
                                <th class="px-4 py-2 border">Email</th>
                                <th class="px-4 py-2 border">Deleted At</th>
                                <th class="px-4 py-2 border">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($suppliers as $supplier)
                                <tr class="bg-gray-50 text-l">
                                    <td class="px-4 py-2 border">{{ $supplier->name }}</td>
                                    <td class="px-4 py-2 border">{{ $supplier->company }}</td>
                                    <td class="px-4 py-2 border">{{ $supplier->contact_person }}</td>
                                    <td class="px-4 py-2 border">{{ $supplier->contact }}</td>
                                    <td class="px-4 py-2 border">{{ $supplier->email }}</td>
                                    <td class="px-4 py-2 border">{{ $supplier->deleted_at->format('Y-m-d H:i') }}</td>
                                    <td class="px-4 py-2 border">
                                        <div class="flex justify-left gap-2">
                                            {{-- Restore --}}
                                            <form action="{{ route('suppliers.restore', $supplier->id) }}" method="POST">
                                                @csrf
                                                <button type="submit"
                                                        class="px-3 py-1 rounded border text-indigo-600 hover:bg-indigo-50">
                                                    Restore
                                                </button>
                                            </form>
    
                                            {{-- Force Delete --}}
                                            <form action="{{ route('suppliers.forceDelete', $supplier->id) }}" method="POST"
                                                  onsubmit="return confirm('This will permanently delete the supplier. Continue?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1 rounded border text-red-600 hover:bg-red-50">
                                                    Force Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-2 text-center text-gray-500 text-xs">
                                        No trashed suppliers found.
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

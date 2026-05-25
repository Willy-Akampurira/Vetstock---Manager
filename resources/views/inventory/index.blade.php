<x-app-layout>
    <div class="w-full mx-auto p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-semibold">Manage Drugs</h2>
            <div class="flex items-center gap-2">
                <a href="{{ route('inventory.trash') }}"
                   class="bg-gray-600 text-l text-white px-4 py-2 rounded hover:bg-gray-700">
                    View Trash
                </a>
                <a href="{{ route('inventory.create') }}"
                   class="bg-green-600 text-l text-white px-4 py-2 rounded hover:bg-green-700">
                    Add New Drug
                </a>
            </div>
        </div>

        {{-- Search bar --}}
        <form method="GET" action="{{ route('inventory.index') }}" class="mb-6">
            <div class="relative">
                <input
                    type="text"
                    name="q"
                    value="{{ $term }}"
                    placeholder="Search by name, SKU, category, batch..."
                    class="w-full rounded-full border pl-5 pr-12 py-2 shadow-sm text-l focus:border-green-500 focus:ring-green-500"
                />
                <button type="submit"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-green-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1110.5 3a7.5 7.5 0 016.15 13.65z" />
                    </svg>
                </button>

                @if($term)
                    <a href="{{ route('inventory.index') }}"
                       class="absolute right-12 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700 text-sm">
                        Clear
                    </a>
                @endif
            </div>
        </form>

        {{-- Success message --}}
        @if(session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-700 text-xs">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-lg font-medium text-gray-500 uppercase">Name</th>
                        <th class="px-4 py-3 text-left text-lg font-medium text-gray-500 uppercase">SKU</th>
                        <th class="px-4 py-3 text-left text-lg font-medium text-gray-500 uppercase">Category</th>
                        <th class="px-4 py-3 text-left text-lg font-medium text-gray-500 uppercase">Stock</th>
                        <th class="px-4 py-3 text-left text-lg font-medium text-gray-500 uppercase">Low Threshold</th>
                        <th class="px-4 py-3 text-left text-lg font-medium text-gray-500 uppercase">Received</th>
                        <th class="px-4 py-3 text-left text-lg font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($drugs as $drug)
                        <tr @if($drug->trashed()) class="bg-gray-100" @endif>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2 text-l">
                                    <span class="font-medium">{{ $drug->name }}</span>

                                    @if($drug->expiry_date && $drug->expiry_date->isPast())
                                        <span class="text-sm px-2 py-0.5 rounded bg-red-100 text-red-700">Expired</span>
                                    @elseif(!empty($drug->isNearingExpiry) && $drug->isNearingExpiry)
                                        <span class="text-sm px-2 py-0.5 rounded bg-yellow-100 text-yellow-700">Nearing expiry</span>
                                    @endif

                                    @if($drug->stock <= ($drug->low_stock_threshold ?? 0))
                                        <span class="text-sm px-2 py-0.5 rounded bg-orange-100 text-orange-700">Low stock</span>
                                    @endif
                                </div>
                            </td>

                            <td class="px-4 py-3 text-gray-700 text-l">{{ $drug->sku ?? '—' }}</td>
                            <td class="px-4 py-3 text-gray-700 text-l">{{ $drug->category?->name ?? '—' }}</td>
                            {{-- ✅ Stock with unit --}}
                            <td class="px-4 py-3 text-gray-700 text-l">
                                {{ $drug->stock }} {{ $drug->unit ?? '' }}
                            </td>
                            <td class="px-4 py-3 text-gray-700 text-l">{{ $drug->low_stock_threshold ?? '—' }}</td>
                            <td class="px-4 py-3 text-gray-700 text-l">
                                {{ $drug->received_date ? $drug->received_date->toDateString() : '—' }}
                            </td>
                            <td class="px-4 py-3 text-left text-l">
                                <div class="flex justify-start gap-2">
                                    @if(!$drug->trashed())
                                        {{-- Edit --}}
                                        <a href="{{ route('inventory.edit', $drug) }}"
                                           class="px-3 py-1 text-l rounded border text-blue-600 hover:bg-blue-50">
                                            Edit
                                        </a>

                                        {{-- Restock --}}
                                        <a href="{{ route('inventory.restock.form', $drug->id) }}"
                                           class="px-3 py-1 text-l rounded border text-green-600 hover:bg-green-50">
                                            Restock
                                        </a>

                                        {{-- Delete (soft) --}}
                                        <form method="POST" action="{{ route('inventory.destroy', $drug) }}"
                                              onsubmit="return confirm('Soft delete this drug?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1 text-l rounded border text-red-600 hover:bg-red-50">
                                                Delete
                                            </button>
                                        </form>
                                    @else
                                        {{-- Restore --}}
                                        <form method="POST" action="{{ route('inventory.restore', $drug->id) }}">
                                            @csrf
                                            <button type="submit"
                                                    class="px-3 py-1 rounded border text-indigo-600 hover:bg-indigo-50 text-l">
                                                Restore
                                            </button>
                                        </form>

                                        {{-- Force Delete --}}
                                        <form method="POST" action="{{ route('inventory.forceDelete', $drug->id) }}"
                                              onsubmit="return confirm('Permanently delete this drug?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1 text-l rounded border text-red-600 hover:bg-red-50">
                                                Purge
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-6 text-center text-gray-500 text-xs">
                                No drugs found. Try adjusting your search.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $drugs->links() }}
        </div>
    </div>
</x-app-layout>

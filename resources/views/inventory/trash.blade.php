<x-app-layout>
    <div class="w-full mx-auto p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-semibold">Trashed Drugs</h2>
            <a href="{{ route('inventory.index') }}"
               class="bg-gray-600 text-l text-white px-4 py-2 rounded hover:bg-gray-700">
                Back to Inventory
            </a>
        </div>

        {{-- Success message --}}
        @if(session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-700 text-xs">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-hidden overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-lg font-medium text-gray-500 uppercase">Name</th>
                        <th class="px-4 py-3 text-left text-lg font-medium text-gray-500 uppercase">Batch No</th>
                        <th class="px-4 py-3 text-left text-lg font-medium text-gray-500 uppercase">Category</th>
                        <th class="px-4 py-3 text-left text-lg font-medium text-gray-500 uppercase">Quantity</th>
                        <th class="px-4 py-3 text-left text-lg font-medium text-gray-500 uppercase">Expiry Date</th>
                        <th class="px-4 py-3 text-left text-lg font-medium text-gray-500 uppercase">Deleted At</th>
                        <th class="px-4 py-3 text-left text-lg font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($drugs as $drug)
                        <tr class="bg-gray-100 text-left">
                            <td class="px-4 py-3 text-l">{{ $drug->name }}</td>
                            <td class="px-4 py-3 text-l">{{ $drug->batch_no ?? '—' }}</td>
                            <td class="px-4 py-3 text-l">{{ optional($drug->category)->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-l">
                                {{ $drug->quantity ? $drug->quantity . $drug->unit : '—' }}
                            </td>
                            <td class="px-4 py-3 text-l">{{ $drug->expiry_date?->format('Y-m-d') ?? '—' }}</td>
                            <td class="px-4 py-3 text-l">{{ $drug->deleted_at?->toDateTimeString() }}</td>
                            <td class="px-4 py-3 text-l">
                                <div class="flex justify-left gap-2">
                                    {{-- Restore --}}
                                    <form method="POST" action="{{ route('inventory.restore', $drug->id) }}">
                                        @csrf
                                        <button type="submit"
                                                class="px-3 py-1 rounded border text-indigo-600 hover:bg-indigo-50">
                                            Restore
                                        </button>
                                    </form>

                                    {{-- Force Delete --}}
                                    <form method="POST" action="{{ route('inventory.forceDelete', $drug->id) }}"
                                          onsubmit="return confirm('Permanently delete this drug?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1 rounded border text-red-600 hover:bg-red-50">
                                            Purge
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500 text-xs">
                                No trashed drugs found.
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

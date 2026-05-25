<x-app-layout>
    <div class="p-6">
        <h2 class="text-xl font-semibold mb-4">
            Trashed Stock Lots
        </h2>

        @if(session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-700 text-xs">
                {{ session('success') }}
            </div>
        @endif
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 bg-white rounded shadow text-left">
                <thead class="bg-gray-50">
                    <tr class="text-lg">
                        <th class="px-4 py-2">Drug</th>
                        <th class="px-4 py-2">Batch No</th>
                        <th class="px-4 py-2">Quantity</th>
                        <th class="px-4 py-2">Cost Price</th>
                        <th class="px-4 py-2">Sell Price</th>
                        <th class="px-4 py-2">Expiry Date</th>
                        <th class="px-4 py-2">Received Date</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lots as $lot)
                        <tr class="border-b text-l">
                            <td class="px-4 py-2">{{ $lot->drug->name ?? '—' }}</td>
                            <td class="px-4 py-2">{{ $lot->batch_no }}</td>
                            <td class="px-4 py-2">{{ $lot->quantity }}</td>
                            <td class="px-4 py-2">{{ number_format($lot->cost_price, 2) }}</td>
                            <td class="px-4 py-2">{{ number_format($lot->sell_price, 2) }}</td>
                            <td class="px-4 py-2">{{ $lot->expiry_date?->format('Y-m-d') ?? '—' }}</td>
                            <td class="px-4 py-2">{{ $lot->received_date?->format('Y-m-d') ?? '—' }}</td>
                            <td class="px-4 py-2">
                                {{-- Restore --}}
                                <form method="POST" action="{{ route('inventory.stock-lots.restore', $lot->id) }}" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class="px-3 py-1 text-l rounded border text-blue-700 hover:bg-blue-50">
                                        Restore
                                    </button>
                                </form>
                                {{-- Force Delete --}}
                                <form method="POST" action="{{ route('inventory.stock-lots.force-delete', $lot->id) }}" class="inline"
                                      onsubmit="return confirm('Permanently delete this lot? This cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1 text-l rounded border text-red-700 hover:bg-red-50">
                                        Force Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-gray-500 text-xs">
                                No trashed lots found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>

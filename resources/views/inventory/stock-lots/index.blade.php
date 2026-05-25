<x-app-layout>
    <div class="p-6">
        <h2 class="text-xl font-semibold mb-4">
            Stock Lots
        </h2>

        {{-- ✅ Filter Buttons --}}
        <div class="flex justify-between mb-6 text-l overflow-x-auto">
            {{-- Left group: New, Old, All --}}
            <div class="flex gap-4">
                <a href="{{ route('inventory.stock-lots.index', ['filter' => 'new']) }}"
                class="px-4 py-2 rounded bg-green-600 text-white hover:bg-green-700">
                    View New Stock
                </a>
                <a href="{{ route('inventory.stock-lots.index', ['filter' => 'old']) }}"
                class="px-4 py-2 rounded bg-gray-600 text-white hover:bg-gray-700">
                    View Old Stock
                </a>
                <a href="{{ route('inventory.stock-lots.index') }}"
                class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">
                    View All Lots
                </a>
            </div>

            {{-- Right group: Trash --}}
            <div>
                <a href="{{ route('inventory.stock-lots.trash', ['filter' => 'trash']) }}"
                class="px-4 py-2 rounded bg-gray-600 text-white hover:bg-gray-700">
                    View Trash
                </a>
            </div>
        </div>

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
                        <th class="px-4 py-2">Flag</th>
                        <th class="px-4 py-2 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lots as $lot)
                        <tr class="border-b text-l">
                            <td class="px-4 py-2">
                                <div class="flex items-center gap-2">
                                    <span class="font-medium">{{ $lot->drug->name ?? '—' }}</span>
    
                                    @php
                                        $threshold = \App\Models\Setting::getValue('expiry_threshold', 30);
                                    @endphp
                                    
                                    {{-- Expired --}}
                                    @if($lot->expiry_date && $lot->expiry_date->isPast())
                                        <span class="text-sm px-2 py-0.5 rounded bg-red-100 text-red-700">Expired</span>
                                    
                                    {{-- Nearing Expiry --}}
                                    @elseif($lot->expiry_date && $lot->expiry_date->between(
                                        Carbon\Carbon::today(),
                                        Carbon\Carbon::today()->addDays($threshold)
                                    ))
                                        <span class="text-sm px-2 py-0.5 rounded bg-yellow-100 text-yellow-700">Nearing expiry</span>
                                    @endif
    
                                    {{-- Low Stock --}}
                                    @php
                                        // Find the latest lot ID for this drug
                                        $latestLotId = $lot->drug->stockLots()
                                            ->orderByDesc('created_at')
                                            ->value('id');
                                    @endphp
                                    
                                    @if($lot->id === $latestLotId && $lot->quantity <= ($lot->drug->low_stock_threshold ?? 0))
                                        <span class="text-sm px-2 py-0.5 rounded bg-orange-100 text-orange-700">Low stock</span>
                                    @endif
    
                                </div>
                            </td>
                            <td class="px-4 py-2">{{ $lot->batch_no }}</td>
                            <td class="px-4 py-2">{{ number_format($lot->quantity, 2) }} {{ $lot->unit }}</td>
                            <td class="px-4 py-2">{{ $lot->cost_price }}</td>
                            <td class="px-4 py-2">{{ $lot->sell_price }}</td>
                            <td class="px-4 py-2">
                                {{ $lot->expiry_date ? $lot->expiry_date->format('Y-m-d') : '—' }}
                            </td>
                            <td class="px-4 py-2">
                                {{ $lot->received_date ? $lot->received_date->format('Y-m-d') : '—' }}
                            </td>
                            <td class="px-4 py-2">
                                @if($lot->stock_flag === 'new')
                                    <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">New Stock</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded bg-gray-200 text-gray-700">Old Stock</span>
                                @endif
                            </td>
                            <td class="px-4 py-2 text-right">
                                <a href="{{ route('inventory.stock-lots.edit', $lot->id) }}"
                                   class="px-3 py-1 text-l rounded border text-blue-600 hover:bg-blue-50">Edit</a>
                                <form method="POST" action="{{ route('inventory.stock-lots.destroy', $lot->id) }}"
                                      class="inline"
                                      onsubmit="return confirm('Delete this lot?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1 text-l rounded border text-red-600 hover:bg-red-50">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-6 text-center text-gray-500 text-xs">
                                No stock lots found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>

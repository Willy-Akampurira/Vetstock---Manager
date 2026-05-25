<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Stock Adjustment') }}
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            
            {{-- WhatsApp-style Search bar with clickable SVG icon --}}
            <form method="GET" action="{{ route('inventory.adjustPage') }}" class="mb-4">
                <div class="relative">
                    <input 
                        type="text" 
                        name="q" 
                        value="{{ request('q') }}" 
                        class="w-full pl-5 pr-12 py-2 rounded-full border border-gray-300 
                            focus:border-green-500 focus:ring-green-500 text-l" 
                        placeholder="Search lots..."
                    />

                    {{-- SVG search icon as submit button --}}
                    <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-green-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1110.5 3a7.5 7.5 0 016.15 13.65z" />
                        </svg>
                    </button>
                </div>
            </form>

            {{-- Stock Lot list --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-lg font-medium text-gray-500 uppercase">Drug</th>
                            <th class="px-4 py-2 text-left text-lg font-medium text-gray-500 uppercase">SKU</th>
                            <th class="px-4 py-2 text-left text-lg font-medium text-gray-500 uppercase">Category</th>
                            <th class="px-4 py-2 text-left text-lg font-medium text-gray-500 uppercase">Batch No</th>
                            <th class="px-4 py-2 text-left text-lg font-medium text-gray-500 uppercase">Current Stock</th>
                            <th class="px-4 py-2 text-left text-lg font-medium text-gray-500 uppercase">Flag</th>
                            <th class="px-4 py-2 text-left text-lg font-medium text-gray-500 uppercase">Adjust</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($lots as $lot)
                            <tr class="text-l">
                                <td class="px-4 py-2">{{ $lot->drug->name }}</td>
                                <td class="px-4 py-2">{{ $lot->drug->sku }}</td>
                                <td class="px-4 py-2">{{ $lot->drug->category?->name ?? '—' }}</td>
                                <td class="px-4 py-2">{{ $lot->batch_no }}</td>
                                <td class="px-4 py-2">{{ $lot->quantity }}</td>
                                <td class="px-4 py-2">
                                    @if($lot->stock_flag === 'new')
                                        <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">New Stock</span>
                                    @else
                                        <span class="px-2 py-1 text-xs rounded bg-gray-200 text-gray-700">Old Stock</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2">
                                    {{-- Adjustment form --}}
                                    <form method="POST" action="{{ route('inventory.stock-lots.adjust', $lot->id) }}" class="flex flex-wrap gap-2">
                                        @csrf
                                        @method('PATCH')

                                        <input type="number" name="adjustment"
                                            class="w-24 border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500"
                                            placeholder="+/- amount" required>

                                        <select name="reason"
                                                class="w-32 border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500"
                                                required>
                                            <option value="">-- Reason --</option>
                                            <option value="damaged">Damaged</option>
                                            <option value="expired">Expired</option>
                                            <option value="lost">Lost</option>
                                            <option value="correction">Correction</option>
                                            <option value="found">Found</option>
                                            <option value="other">Other</option>
                                        </select>

                                        <input type="text" name="note"
                                            class="flex-grow border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500"
                                            placeholder="Optional note">

                                        <button type="submit"
                                                class="px-3 py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600">
                                            Adjust
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-2 text-center text-gray-500 text-xs">No stock lots found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Pagination --}}
                <div class="mt-4">
                    {{ $lots->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

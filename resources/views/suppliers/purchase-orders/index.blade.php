<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Purchase Orders') }}
        </h2>
    
    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Filters --}}
                <form method="GET" action="{{ route('suppliers.purchase-orders.index') }}" class="mb-4">
                    <div class="flex flex-wrap items-end gap-4 justify-between">

                        {{-- Left: Filter inputs --}}
                        <div class="flex flex-wrap gap-4">
                            {{-- Supplier Filter --}}
                            <div>
                                <label for="supplier_id" class="block text-lg font-medium text-gray-700">Supplier</label>
                                <select name="supplier_id" id="supplier_id" 
                                        class="mt-1 block w-48 border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500">
                                    <option value="">-- All Suppliers --</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" 
                                            {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Date Filter --}}
                            <div>
                                <label for="date_from" class="block text-lg font-medium text-gray-700">From</label>
                                <input type="date" name="date_from" id="date_from" 
                                       value="{{ request('date_from') }}" 
                                       class="mt-1 block w-40 border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500">
                            </div>
                            <div>
                                <label for="date_to" class="block text-lg font-medium text-gray-700">To</label>
                                <input type="date" name="date_to" id="date_to" 
                                       value="{{ request('date_to') }}" 
                                       class="mt-1 block w-40 border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500">
                            </div>
                        </div>

                        {{-- Right: Actions --}}
                        <div class="flex items-end gap-3 ml-auto">
                            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded text-l">
                                Filter
                            </button>
                            <a href="{{ route('suppliers.purchase-orders.trash') }}" 
                               class="px-4 py-2 bg-gray-600 text-white rounded text-l">
                                View Trash
                            </a>
                        </div>
                    </div>
                </form>
                
                <div class="overflow-x-auto">
                    {{-- Orders Table --}}
                    <table class="min-w-full border border-gray-300 text-left">
                        <thead class="bg-gray-100">
                            <tr class="text-lg">
                                <th class="px-3 py-2 border">PO Number</th>
                                <th class="px-3 py-2 border">Supplier</th>
                                <th class="px-3 py-2 border">Ordered Date</th>
                                <th class="px-3 py-2 border">Expected Date</th>
                                <th class="px-3 py-2 border">Drug(s)</th>
                                <th class="px-3 py-2 border">Status</th>
                                <th class="px-3 py-2 border">Total Amount</th>
                                <th class="px-3 py-2 border">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr class="text-l">
                                    <td class="px-3 py-2 border">{{ $order->po_number }}</td>
                                    <td class="px-3 py-2 border">{{ $order->supplier->name }}</td>
                                    <td class="px-3 py-2 border">{{ $order->ordered_at->format('Y-m-d') }}</td>
                                    <td class="px-3 py-2 border">{{ optional($order->expected_at)->format('Y-m-d') }}</td>
                                    
                                    {{-- Drug Column --}}
                                    <td class="px-3 py-2 border">
                                        @foreach($order->items as $item)
                                            <div>
                                                {{ optional($item->drug)->name ?? 'Unknown Drug' }} 
                                                ({{ $item->quantity }} {{ $item->unit }})
                                            </div>
                                        @endforeach
                                    </td>
    
                                    {{-- Status --}}
                                    <td class="px-3 py-2 border">
                                        <span class="px-2 py-1 rounded 
                                            @if($order->status === 'approved') bg-green-200 text-green-800 
                                            @elseif($order->status === 'draft') bg-yellow-200 text-yellow-800 
                                            @elseif($order->status === 'received') bg-blue-200 text-blue-800 
                                            @elseif($order->status === 'rejected') bg-red-200 text-red-800 
                                            @else bg-gray-200 text-gray-800 @endif">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
    
                                    {{-- Total --}}
                                    <td class="px-3 py-2 border">
                                        {{ number_format($order->items->sum(fn($i) => $i->quantity * $i->unit_price), 2) }}
                                    </td>
    
                                    {{-- Actions --}}
                                    <td class="px-3 py-2 border space-x-2">
                                        <a href="{{ route('suppliers.purchase-orders.show', $order->id) }}" 
                                           class="px-3 py-1 text-l rounded border text-green-600 hover:bg-green-50">View</a>
    
                                        @if($order->status === 'draft')
                                            <a href="{{ route('suppliers.purchase-orders.edit', $order->id) }}" 
                                               class="px-3 py-1 text-l rounded border text-blue-600 hover:bg-blue-50">Edit</a>
                                            <form action="{{ route('suppliers.purchase-orders.approve', $order->id) }}" 
                                                  method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="px-3 py-1 text-l rounded border text-green-700 hover:bg-green-100">
                                                    Approve
                                                </button>
                                            </form>
                                            <form action="{{ route('suppliers.purchase-orders.reject', $order->id) }}" 
                                                  method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="px-3 py-1 text-l rounded border text-red-700 hover:bg-red-100">
                                                    Reject
                                                </button>
                                            </form>
                                        @endif
    
                                        @if($order->status === 'approved')
                                            <form action="{{ route('suppliers.purchase-orders.receive', $order->id) }}" 
                                                  method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="px-3 py-1 text-l rounded border text-blue-700 hover:bg-blue-100">
                                                    Receive
                                                </button>
                                            </form>
                                        @endif
    
                                        <form action="{{ route('suppliers.purchase-orders.destroy', $order->id) }}" 
                                              method="POST" class="inline"
                                              onsubmit="return confirm('Are you sure you want to delete this order?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 text-l rounded border text-red-600 hover:bg-red-50">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-3 py-2 border text-center text-gray-500 text-xs">
                                        No purchase orders found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-4">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Trashed Purchase Orders
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if($orders->isEmpty())
                    <div class="text-center text-gray-500 text-xs">
                        No trashed purchase orders found.
                    </div>
                @else
                
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-300 text-left">
                        <thead class="bg-gray-100">
                            <tr class="text-lg">
                                <th class="px-3 py-2 border">PO Number</th>
                                <th class="px-3 py-2 border">Supplier</th>
                                <th class="px-3 py-2 border">Status</th>
                                <th class="px-3 py-2 border">Deleted At</th>
                                <th class="px-3 py-2 border">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr class="text-l">
                                    <td class="px-3 py-2 border">{{ $order->po_number }}</td>
                                    <td class="px-3 py-2 border">{{ $order->supplier->name }}</td>
                                    <td class="px-3 py-2 border">{{ ucfirst($order->status) }}</td>
                                    <td class="px-3 py-2 border">{{ $order->deleted_at->format('Y-m-d H:i') }}</td>
                                    <td class="px-3 py-2 border space-x-2">
                                        <form action="{{ route('suppliers.purchase-orders.restore', $order->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 text-l rounded border text-blue-700 hover:bg-blue-100">
                                                Restore
                                            </button>
                                        </form>
                                        <form action="{{ route('suppliers.purchase-orders.forceDelete', $order->id) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Permanently delete this order?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 text-l rounded border text-red-700 hover:bg-red-100">
                                                Delete Permanently
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>

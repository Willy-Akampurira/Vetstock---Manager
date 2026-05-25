<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Purchase Order #{{ $po->po_number }}
        </h2>
        
    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-6">

                {{-- Validation Errors --}}
                @if($errors->any())
                    <div class="bg-red-100 text-red-700 p-4 rounded">
                        <ul class="list-disc pl-5 text-xs">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Edit Form (only for draft) --}}
                @if($po->status !== 'draft')
                    <div class="bg-yellow-100 text-yellow-800 p-4 rounded text-xs">
                        This purchase order is {{ ucfirst($po->status) }} and cannot be edited.
                    </div>
                @else
                    <form method="POST" action="{{ route('suppliers.purchase-orders.update', $po->id) }}">
                        @csrf
                        @method('PUT')

                        {{-- Supplier --}}
                        <div class="mb-4">
                            <label for="supplier_id" class="block text-lg font-medium text-gray-700">Supplier</label>
                            <select name="supplier_id" id="supplier_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-l focus:border-green-500 focus:ring-green-500">
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" 
                                        {{ (int) old('supplier_id', $po->supplier_id) === $supplier->id ? 'selected' : '' }}>
                                        {{ $supplier->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- PO Number (below Supplier) --}}
                        <div class="mb-4">
                            <label for="po_number" class="block text-lg font-medium text-gray-700">PO Number</label>
                            <input type="text" name="po_number" id="po_number"
                                   value="{{ old('po_number', $po->po_number) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-l focus:border-green-500 focus:ring-green-500">
                            <p class="text-sm text-gray-500 mt-1">Must be unique.</p>
                        </div>

                        {{-- Ordered Date --}}
                        <div class="mb-4">
                            <label for="ordered_at" class="block text-lg font-medium text-gray-700">Ordered Date</label>
                            <input type="date" name="ordered_at" id="ordered_at" 
                                   value="{{ old('ordered_at', $po->ordered_at->format('Y-m-d')) }}" 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-l focus:border-green-500 focus:ring-green-500">
                        </div>

                        {{-- Expected Date --}}
                        <div class="mb-4">
                            <label for="expected_at" class="block text-lg font-medium text-gray-700">Expected Date</label>
                            <input type="date" name="expected_at" id="expected_at" 
                                   value="{{ old('expected_at', optional($po->expected_at)->format('Y-m-d')) }}" 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-l focus:border-green-500 focus:ring-green-500">
                        </div>

                        {{-- Currency --}}
                        <div class="mb-4">
                            <label for="currency" class="block text-lg font-medium text-gray-700">Currency</label>
                            <input type="text" name="currency" id="currency" 
                                   value="{{ old('currency', $po->currency) }}" 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-l focus:border-green-500 focus:ring-green-500">
                        </div>

                        {{-- Notes --}}
                        <div class="mb-4">
                            <label for="notes" class="block text-lg font-medium text-gray-700">Notes</label>
                            <textarea name="notes" id="notes" rows="4" 
                                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-l focus:border-green-500 focus:ring-green-500">{{ old('notes', $po->notes) }}</textarea>
                        </div>

                        {{-- Items Notice --}}
                        <div class="mb-6 text-yellow-700 bg-yellow-100 p-4 rounded text-xs">
                            <strong>Note:</strong> Item editing is not supported here. To change items, delete and recreate the PO.
                        </div>

                        {{-- Submit --}}
                        <div class="flex justify-end">
                            <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded text-l">
                                Update Purchase Order
                            </button>
                        </div>
                    </form>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>

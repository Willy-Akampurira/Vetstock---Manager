<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Purchase Order') }}
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="mb-4 text-red-600 text-xs">
                        <strong>There were some problems with your input:</strong>
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Purchase Order Form --}}
                <form action="{{ route('suppliers.purchase-orders.store') }}" method="POST">
                    @csrf

                    {{-- Supplier --}}
                    <div class="mb-4">
                        <label for="supplier_id" class="block text-lg font-medium text-gray-700">Supplier</label>
                        <select name="supplier_id" id="supplier_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-l  focus:border-green-500 focus:ring-green-500" required>
                            <option value="">-- Select Supplier --</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- PO Number --}}
                    <div class="mb-4">
                        <label for="po_number" class="block text-lg font-medium text-gray-700">PO Number</label>
                        <input type="text" name="po_number" id="po_number" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-l  focus:border-green-500 focus:ring-green-500" required>
                    </div>

                    {{-- Ordered Date --}}
                    <div class="mb-4">
                        <label for="ordered_at" class="block text-lg font-medium text-gray-700">Ordered Date</label>
                        <input type="date" name="ordered_at" id="ordered_at" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-l  focus:border-green-500 focus:ring-green-500" required>
                    </div>

                    {{-- Expected Date --}}
                    <div class="mb-4">
                        <label for="expected_at" class="block text-lg font-medium text-gray-700">Expected Delivery Date</label>
                        <input type="date" name="expected_at" id="expected_at" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-l  focus:border-green-500 focus:ring-green-500">
                    </div>

                    {{-- Currency --}}
                    <div class="mb-4">
                        <label for="currency" class="block text-lg font-medium text-gray-700">Currency</label>
                        <input type="text" name="currency" id="currency" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-l  focus:border-green-500 focus:ring-green-500" value="UGX" required>
                    </div>

                    {{-- Notes --}}
                    <div class="mb-4">
                        <label for="notes" class="block text-lg font-medium text-gray-700">Notes</label>
                        <textarea name="notes" id="notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-l  focus:border-green-500 focus:ring-green-500"></textarea>
                    </div>
                    
                    <div class="overflow-x-auto">
                        {{-- Items Section --}}
                        <h3 class="text-lg font-semibold mb-2">Items</h3>
                        <table class="min-w-full border border-gray-300 mb-4 text-left" id="items-table">
                            <thead class="bg-gray-100">
                                <tr class="text-lg">
                                    <th class="px-2 py-1 border">Drug</th>
                                    <th class="px-2 py-1 border">Description</th>
                                    <th class="px-2 py-1 border">Unit</th>
                                    <th class="px-2 py-1 border">Quantity</th>
                                    <th class="px-2 py-1 border">Unit Price</th>
                                    <th class="px-2 py-1 border">Tax Rate (%)</th>
                                    <th class="px-2 py-1 border">Discount Rate (%)</th>
                                    <th class="px-2 py-1 border">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-l">
                                    <td>
                                        <select name="items[0][drug_id]" 
                                                class="w-full border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500">
                                            <option value="">-- Select Drug --</option>
                                            @foreach($drugs as $drug)
                                                <option value="{{ $drug->id }}">
                                                    {{ $drug->name }} ({{ $drug->unit }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td><input type="text" name="items[0][description]" class="w-full border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500"></td>
                                    <td><input type="text" name="items[0][unit]" class="w-full border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500" required></td>
                                    <td><input type="number" name="items[0][quantity]" class="w-full border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500" required></td>
                                    <td><input type="number" step="0.01" name="items[0][unit_price]" class="w-full border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500" required></td>
                                    <td><input type="number" step="0.01" name="items[0][tax_rate]" class="w-full border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500"></td>
                                    <td><input type="number" step="0.01" name="items[0][discount_rate]" class="w-full border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500"></td>
                                    <td><button type="button" class="px-3 py-1 text-lg rounded border text-red-600 hover:bg-red-50 remove-row focus:border-green-500 focus:ring-green-500">Remove</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <button type="button" id="add-row" class="px-3 py-1 bg-gray-600 text-white rounded text-l">Add Item</button>

                    {{-- Submit --}}
                    <div class="mt-6">
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded text-l">Create Purchase Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Dynamic row JS --}}
    @push('scripts')
    <script>
        let rowIndex = 1;
        document.getElementById('add-row').addEventListener('click', function () {
            const tableBody = document.querySelector('#items-table tbody');
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td>
                    <select name="items[${rowIndex}][drug_id]" 
                            class="w-full border-gray-300 rounded-md text-l focus:border-green-500 focus:ring-green-500">
                        <option value="">-- Select Drug --</option>
                        @foreach($drugs as $drug)
                            <option value="{{ $drug->id }}">
                                {{ $drug->name }} ({{ $drug->unit }})
                            </option>
                        @endforeach
                    </select>
                </td>
                <td><input type="text" name="items[${rowIndex}][description]" class="w-full border-gray-300 rounded-md text-l  focus:border-green-500 focus:ring-green-500"></td>
                <td><input type="text" name="items[${rowIndex}][unit]" class="w-full border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500" required></td>
                <td><input type="number" name="items[${rowIndex}][quantity]" class="w-full border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500" required></td>
                <td><input type="number" step="0.01" name="items[${rowIndex}][unit_price]" class="w-full border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500" required></td>
                <td><input type="number" step="0.01" name="items[${rowIndex}][tax_rate]" class="w-full border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500"></td>
                <td><input type="number" step="0.01" name="items[${rowIndex}][discount_rate]" class="w-full border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500"></td>
                <td><button type="button" class="px-3 py-1 text-lg border text-red-600 hover:bg-red-50 rounded remove-row focus:border-green-500 focus:ring-green-500 text-l focus:border-green-500 focus:ring-green-500">Remove</button></td>
            `;
            tableBody.appendChild(newRow);
            rowIndex++;
        });

        document.addEventListener('click', function (e) {
            if (e.target && e.target.classList.contains('remove-row')) {
                e.target.closest('tr').remove();
            }
        });
    </script>
    @endpush
</x-app-layout>

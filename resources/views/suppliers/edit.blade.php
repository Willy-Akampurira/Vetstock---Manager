<x-app-layout>
    
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Edit Supplier') }}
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

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                        <ul class="list-disc pl-5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4">
                        <label class="block font-medium text-lg">Name</label>
                        <input type="text" name="name" value="{{ old('name', $supplier->name) }}"
                               class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-lg">Company</label>
                        <input type="text" name="company" value="{{ old('company', $supplier->company) }}"
                               class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-lg">Contact Person</label>
                        <input type="text" name="contact_person" value="{{ old('contact_person', $supplier->contact_person) }}"
                               class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-lg">Contact</label>
                        <input type="text" name="contact" value="{{ old('contact', $supplier->contact) }}"
                               class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-lg">Email</label>
                        <input type="email" name="email" value="{{ old('email', $supplier->email) }}"
                               class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-lg">Address</label>
                        <input type="text" name="address" value="{{ old('address', $supplier->address) }}"
                               class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-lg">Category</label>
                        <input type="text" name="category" value="{{ old('category', $supplier->category) }}"
                               class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500" placeholder="wholesaler, distributor...">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-lg">Status</label>
                        <select name="status" class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500" required>
                            <option value="active" {{ old('status', $supplier->status) === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $supplier->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-lg">Supplier Code</label>
                        <input type="text" name="supplier_code" value="{{ old('supplier_code', $supplier->supplier_code) }}"
                               class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-lg">Notes</label>
                        <textarea name="notes" class="w-full border rounded p-2 text-l focus:border-green-500 focus:ring-green-500">{{ old('notes', $supplier->notes) }}</textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                                class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 text-l">
                            Update Supplier
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

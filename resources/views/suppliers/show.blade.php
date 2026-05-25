<x-app-layout>

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Supplier Details') }}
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

                <div class="grid grid-cols-2 gap-6 text-l">
                    <div>
                        <strong>Name:</strong>
                        <p>{{ $supplier->name }}</p>
                    </div>

                    <div>
                        <strong>Company:</strong>
                        <p>{{ $supplier->company }}</p>
                    </div>

                    <div>
                        <strong>Contact Person:</strong>
                        <p>{{ $supplier->contact_person }}</p>
                    </div>

                    <div>
                        <strong>Contact:</strong>
                        <p>{{ $supplier->contact }}</p>
                    </div>

                    <div>
                        <strong>Email:</strong>
                        <p>{{ $supplier->email }}</p>
                    </div>

                    <div>
                        <strong>Address:</strong>
                        <p>{{ $supplier->address }}</p>
                    </div>

                    <div>
                        <strong>Category:</strong>
                        <p>{{ $supplier->category }}</p>
                    </div>

                    <div>
                        <strong>Status:</strong>
                        <span class="{{ $supplier->status === 'active' ? 'text-yellow-600' : 'text-red-600' }}">
                            {{ ucfirst($supplier->status) }}
                        </span>
                    </div>

                    <div>
                        <strong>Supplier Code:</strong>
                        <p>{{ $supplier->supplier_code }}</p>
                    </div>

                    <div class="col-span-2">
                        <strong>Notes:</strong>
                        <p>{{ $supplier->notes }}</p>
                    </div>

                    <div>
                        <strong>Created At:</strong>
                        <p>{{ $supplier->created_at->format('Y-m-d H:i') }}</p>
                    </div>

                    <div>
                        <strong>Updated At:</strong>
                        <p>{{ $supplier->updated_at->format('Y-m-d H:i') }}</p>
                    </div>

                    @if($supplier->deleted_at)
                        <div class="col-span-2 text-red-600">
                            <strong>Deleted At:</strong>
                            <p>{{ $supplier->deleted_at->format('Y-m-d H:i') }}</p>
                        </div>
                    @endif
                </div>

                <div class="flex justify-left gap-2">
                    <a href="{{ route('suppliers.edit', $supplier->id) }}"
                       class="px-3 py-1 text-l rounded border text-blue-600 hover:bg-blue-50">
                        Edit
                    </a>

                    <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this supplier?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-3 py-1 text-l rounded border text-red-600 hover:bg-red-50">
                            Delete
                        </button>
                    </form>

                    <a href="{{ route('suppliers.index') }}"
                       class="bg-gray-600 text-l text-white px-4 py-2 rounded hover:bg-gray-700">
                        Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

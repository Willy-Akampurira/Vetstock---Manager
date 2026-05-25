<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Delete Credit Record') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Flash messages --}}
                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-md">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-md">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Credit Summary --}}
                <div class="mb-6 border rounded-md p-4 bg-gray-50">
                    <h3 class="text-lg font-semibold mb-2">Credit Details</h3>
                    <p><strong>Customer:</strong> {{ $credit->customer->name ?? '—' }}</p>
                    <p><strong>Sale ID:</strong> #{{ $credit->sale_id }}</p>
                    <p><strong>Amount Due:</strong> {{ number_format($credit->amount_due, 2) }}</p>
                    <p><strong>Amount Paid:</strong> {{ number_format($credit->amount_paid, 2) }}</p>
                    <p><strong>Balance:</strong> {{ number_format($credit->balance, 2) }}</p>
                    <p><strong>Status:</strong> {{ ucfirst($credit->status) }}</p>
                </div>

                {{-- Delete Confirmation (GET based) --}}
                <form action="{{ route('credits.destroy', $credit->id) }}" method="GET"
                      onsubmit="return confirm('Are you sure you want to permanently delete this credit record?');"
                      class="space-y-4">

                    <p class="text-red-600 font-medium">
                        ⚠️ This action cannot be undone. Once deleted, this credit record will be permanently removed.
                    </p>

                    <div class="flex gap-3">
                        <button type="submit"
                                class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                            Yes, Delete Credit
                        </button>
                        <a href="{{ route('credits.index') }}"
                           class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Repay Credit') }}
        </h2>
    
    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Flash messages --}}
                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-md text-xs">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-md text-xs">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Credit Summary --}}
                <div class="mb-6 border rounded-md p-4 bg-gray-50 text-l">
                    <h3 class="text-lg font-semibold mb-2">Credit Details</h3>
                    <p><strong>Customer:</strong> {{ $credit->customer->name ?? '—' }}</p>
                    <p><strong>Sale ID:</strong> #{{ $credit->sale_id }}</p>
                    <p><strong>Amount Due:</strong> {{ number_format($credit->amount_due, 2) }}</p>
                    <p><strong>Amount Paid:</strong> {{ number_format($credit->amount_paid, 2) }}</p>
                    <p><strong>Balance:</strong> {{ number_format($credit->balance, 2) }}</p>
                    <p><strong>Status:</strong> {{ ucfirst($credit->status) }}</p>
                </div>

                {{-- Repayment Form --}}
                @if($credit->status === 'closed' || $credit->balance <= 0)
                    {{-- Warning message --}}
                    <div class="mb-4 p-3 bg-yellow-100 text-yellow-800 rounded-md">
                        ⚠️ This credit is <strong>{{ ucfirst($credit->status) }}</strong> 
                        and cannot be repaid.
                    </div>

                    <div class="flex gap-3">
                        <a href="{{ route('credits.index') }}"
                           class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 text-l">
                            Back to Credits
                        </a>
                    </div>
                @else
                    <form action="{{ route('credits.repay', $credit->id) }}" method="GET" class="space-y-4">

                        <div>
                            <label for="amount" class="block font-medium text-gray-700 text-lg">Repayment Amount</label>
                            <input type="number" step="0.01" min="1" name="amount" id="amount"
                                   value="{{ old('amount') }}"
                                   class="form-input mt-1 block w-full rounded-md text-l focus:border-green-500 focus:ring-green-500"
                                   required>
                            @error('amount')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="payment_method" class="block font-medium text-gray-700 text-lg">Payment Method</label>
                            <select name="payment_method" id="payment_method"
                                    class="form-select mt-1 block w-full rounded-md text-l focus:border-green-500 focus:ring-green-500"
                                    required>
                                <option value="">-- Select Method --</option>
                                <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="mobile_money" {{ old('payment_method') == 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                                <option value="bank" {{ old('payment_method') == 'bank' ? 'selected' : '' }}>Bank</option>
                                <option value="other" {{ old('payment_method') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('payment_method')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="notes" class="block font-medium text-gray-700 text-lg">Notes (optional)</label>
                            <textarea name="notes" id="notes" rows="3"
                                      class="form-textarea mt-1 block w-full rounded-md text-l focus:border-green-500 focus:ring-green-500"
                                      placeholder="Any remarks about this repayment...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex gap-3">
                            <button type="submit"
                                    class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 text-l">
                                Record Repayment
                            </button>
                            <a href="{{ route('credits.index') }}"
                               class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 text-l">
                                Cancel
                            </a>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

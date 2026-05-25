<x-app-layout>
    <div class="mb-6">
        <h1 class="text-xl font-semibold">Set Expiry Threshold</h1>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded border border-green-200 bg-green-50 px-4 py-2 text-green-700 text-xs">
            {{ session('success') }}
        </div>
    @endif

    <div class="rounded border bg-white p-4">
        <form method="POST" action="{{ route('expiry.threshold.update') }}">
            @csrf
            @method('PATCH')

            <div class="mb-4">
                <label for="expiry_threshold" class="block text-lg font-medium text-gray-700">
                    Expiry threshold (days)
                </label>
                <input id="expiry_threshold"
                       name="expiry_threshold"
                       type="number"
                       min="1"
                       max="365"
                       value="{{ old('expiry_threshold', $current) }}"
                       class="mt-1 w-full rounded border px-3 py-2 text-l focus:border-green-500 focus:ring-green-500" />
                @error('expiry_threshold')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <p class="text-sm text-gray-600">
                    Current effective threshold: <span class="font-semibold">{{ $current }}</span> days
                </p>
                <button type="submit"
                        class="rounded bg-green-600 px-4 py-2 text-l text-white hover:bg-green-700">
                    Save threshold
                </button>
            </div>
        </form>
    </div>
</x-app-layout>

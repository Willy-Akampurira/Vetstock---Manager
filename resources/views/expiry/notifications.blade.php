<x-app-layout>
    <div class="mb-6">
        <h1 class="text-xl font-semibold mb-4">Expiry Notifications</h1>

        {{-- Long WhatsApp-style search bar (moved below header) --}}
        <form id="searchForm" method="GET" action="{{ route('expiry.notifications') }}" class="w-full">
            <div class="relative w-full">
                <input type="text"
                       name="q"
                       value="{{ $q ?? '' }}"
                       placeholder="Search drugs, SKU, batch..."
                       class="w-full rounded-full border pl-4 pr-14 py-2 text-l shadow-sm focus:border-green-500 focus:ring-green-500"
                       onkeydown="if(event.key === 'Enter'){ event.preventDefault(); document.getElementById('searchForm').submit(); }">

                {{-- Search icon at far right --}}
                <button type="submit"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-green-600"
                        aria-label="Search">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-6 w-6"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1110.5 3a7.5 7.5 0 016.15 13.65z" />
                    </svg>
                </button>
            </div>
        </form>
    </div>

    {{-- Badge counts --}}
    @php
        $expiredCount = $notifications->where('notification_type', 'expired')->count();
        $nearingCount = $notifications->where('notification_type', 'nearing')->count();
    @endphp

    <div class="flex items-center gap-4 mb-4 text-lg">
        <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 font-semibold">
            Expired: {{ $expiredCount }}
        </span>
        <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 font-semibold">
            Nearing: {{ $nearingCount }}
        </span>
        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 font-semibold">
            Total: {{ $notifications->count() }}
        </span>
    </div>

    {{-- Threshold info --}}
    <div class="mb-4 text-sm text-gray-600">
        Showing nearing expiry within <span class="font-semibold">{{ $thresholdDays }}</span> days, plus already expired.
    </div>

    {{-- Notifications table --}}
    <div class="overflow-x-auto rounded border bg-white text-left">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr class="text-lg">
                    <th class="px-4 py-2">Drug</th>
                    <th class="px-4 py-2">SKU</th>
                    <th class="px-4 py-2">Batch</th>
                    <th class="px-4 py-2">Expiry Date</th>
                    <th class="px-4 py-2">Indicator</th>
                    <th class="px-4 py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($notifications as $drug)
                    <tr class="border-t text-l">
                        <td class="px-4 py-2">{{ $drug->name }}</td>
                        <td class="px-4 py-2">{{ $drug->sku }}</td>
                        <td class="px-4 py-2">{{ $drug->batch_no }}</td>
                        <td class="px-4 py-2">
                            {{ optional($drug->expiry_date)->format('d M Y') }}
                        </td>
                        <td class="px-4 py-2">
                            @if($drug->notification_type === 'expired')
                                <span class="px-2 py-1 rounded text-xs bg-red-100 text-red-700">
                                    {{ $drug->days_since_expiry }} days ago
                                </span>
                            @else
                                <span class="px-2 py-1 rounded text-sm
                                    @if(($drug->days_to_expiry ?? 0) <= 7) bg-red-100 text-red-700
                                    @elseif(($drug->days_to_expiry ?? 0) <= 14) bg-yellow-100 text-yellow-700
                                    @else bg-green-100 text-green-700 @endif">
                                    in {{ $drug->days_to_expiry }} days
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-2">
                            @if($drug->notification_type === 'expired')
                                <span class="px-2 py-1 rounded bg-red-100 text-red-700 text-xs">Expired</span>
                            @else
                                <span class="px-2 py-1 rounded bg-yellow-100 text-yellow-700 text-xs">Nearing</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500 text-xs">
                            No expiry notifications at the moment.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>

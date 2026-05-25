<x-app-layout>
    <div class="mb-6">
        <h1 class="text-xl font-semibold mb-4">Expired Drugs</h1>

        {{-- Long WhatsApp-style search bar (moved below header) --}}
        <form id="searchForm" method="GET" action="{{ route('expiry.expired') }}" class="w-full">
            <div class="relative w-full">
                <input type="text"
                       name="q"
                       value="{{ request('q') }}"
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

    {{-- Table of expired drugs --}}
    <div class="overflow-x-auto rounded border bg-white text-left">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr class="text-lg">
                    <th class="px-4 py-2">Drug</th>
                    <th class="px-4 py-2">SKU</th>
                    <th class="px-4 py-2">Batch</th>
                    <th class="px-4 py-2">Expiry Date</th>
                    <th class="px-4 py-2">Days Since Expiry</th>
                    <th class="px-4 py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $q = trim(request('q', ''));
                @endphp

                @forelse($drugs->filter(function ($drug) use ($q) {
                    if ($q === '') return true;
                    return str_contains(strtolower($drug->name), strtolower($q))
                        || str_contains(strtolower($drug->sku ?? ''), strtolower($q))
                        || str_contains(strtolower($drug->batch_no ?? ''), strtolower($q));
                }) as $drug)
                    <tr class="border-t text-l">
                        <td class="px-4 py-2">{{ $drug->name }}</td>
                        <td class="px-4 py-2">{{ $drug->sku }}</td>
                        <td class="px-4 py-2">{{ $drug->batch_no }}</td>
                        <td class="px-4 py-2">
                            <span class="inline-flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ $drug->expiry_date->format('d M Y') }}
                            </span>
                        </td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-1 rounded text-xs bg-red-100 text-red-700">
                                {{ $drug->days_since_expiry }}
                            </span>
                        </td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-1 rounded bg-red-100 text-red-700 text-xs">Expired</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500 text-xs">
                            No expired drugs found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>

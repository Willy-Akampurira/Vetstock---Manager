<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Expiry Reports
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">

            <!-- Filters -->
            <div class="flex items-center gap-2 mb-4 text-l overflow-x-auto">
                <a href="{{ route('reports.expiry', ['filter' => 'nearing']) }}"
                   class="px-3 py-1 rounded {{ $filter==='nearing' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-800' }}">
                   Nearing Expiry
                </a>
                <a href="{{ route('reports.expiry', ['filter' => 'expired']) }}"
                   class="px-3 py-1 rounded {{ $filter==='expired' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-800' }}">
                   Expired
                </a>
                <form method="GET" action="{{ route('reports.expiry') }}" class="flex items-center gap-2">
                    <input type="hidden" name="filter" value="custom">
                    <input type="date" name="start" value="{{ $start }}" class="border rounded px-2 py-1">
                    <input type="date" name="end" value="{{ $end }}" class="border rounded px-2 py-1">
                    <button type="submit" class="px-3 py-1 rounded bg-blue-600 text-white">Custom Range</button>
                </form>

                <a href="{{ route('reports.expiry.pdf', ['filter' => $filter, 'start' => $start, 'end' => $end]) }}"
                   class="ml-3 px-3 py-1 rounded bg-blue-600 text-white">
                   Download PDF
                </a>
            </div>

            <!-- Table -->
            <div class="bg-white rounded shadow overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-100">
                        <tr class="text-lg">
                            <th class="px-4 py-2 text-left">Drug</th>
                            <th class="px-4 py-2 text-left">Batch No</th>
                            <th class="px-4 py-2 text-left">Quantity</th>
                            <th class="px-4 py-2 text-left">Unit</th>
                            <th class="px-4 py-2 text-left">Expiry Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($drugs as $drug)
                            @foreach($drug->stockLots as $lot)
                                <tr class="border-t text-l">
                                    <td class="px-4 py-2">{{ $drug->name }}</td>
                                    <td class="px-4 py-2">{{ $lot->batch_no ?? '—' }}</td>
                                    <td class="px-4 py-2">{{ number_format($lot->quantity ?? 0, 2) }}</td>
                                    <td class="px-4 py-2">{{ $lot->unit ?? '—' }}</td>
                                    <td class="px-4 py-2">{{ $drug->expiry_date ? $drug->expiry_date->format('Y-m-d') : '—' }}</td>
                                </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td class="px-4 py-6 text-center text-gray-500 text-xs" colspan="5">
                                    No drugs found for {{ strtolower($label) }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>

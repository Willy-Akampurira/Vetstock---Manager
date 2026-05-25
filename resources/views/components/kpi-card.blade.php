@props([
    'title',
    'value',
    'icon' => 'fa-circle',
    'color' => 'bg-white',
    'iconColor' => 'text-gray-500',
    'link' => null
])

<div class="col-span-1">
    <div class="{{ $color }} rounded-xl shadow-md p-6 relative hover:scale-[1.02] transition-transform duration-200">
        <div class="flex items-center space-x-4">
            <i class="fas {{ $icon }} fa-2x {{ $iconColor }}"></i>
            <div>
                <h4 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">{{ $title }}</h4>
                <div class="text-2xl font-bold text-gray-900 mt-1">
                    {{-- Handle formatting based on KPI type --}}
                    @if(in_array($title, [
                        "Today's Sales",
                        "Today's Cash Sales",
                        "Today's Profit", 
                        "Today's Gross Profit",        
                        "Today's Cash Gross Profit",   
                        "Today's Net Profit",          
                        "Today's Net Cash Profit",     {{-- ✅ newly added --}}
                        "Today's Expenses",
                        "Today's Salaries Paid",
                        "This Month's Salaries Paid",
                        "Supplier Outstanding Credit",
                        "Supplier Payments This Month",
                        "Today's Credits Issued Value",
                        "Today's Outstanding Credit Balance",
                        "Today's Credit Sales",
                        "Today's Credit Amount Paid"
                    ]))
                        UGX {{ is_numeric($value) ? number_format($value, 0) : $value }}

                    @elseif($title === "Average Payment Cycle")
                        {{ is_numeric($value) ? $value . ' Days' : $value }}

                    @elseif($title === "Top Supplier Exposure")
                        {{ $value }} {{-- already formatted with supplier name + balance in controller --}}

                    @elseif(in_array($title, [
                        "Old Stock",
                        "New Stock",
                        "Overdue Payments",
                        "Total Suppliers",
                        "Total Drugs",
                        "Low Stock",
                        "Expired",
                        "Expired Stock",
                        "Today's Settled Credits"
                    ]))
                        {{ is_numeric($value) ? number_format($value, 0) : $value }}

                    @else
                        {{ $value }}
                    @endif
                </div>
            </div>
        </div>

        @if($link)
            <a href="{{ $link }}"
               class="absolute bottom-3 right-3 text-gray-400 hover:text-gray-600 transition">
                <i class="fas fa-arrow-right fa-sm"></i>
            </a>
        @endif
    </div>
</div>

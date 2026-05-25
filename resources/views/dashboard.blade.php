<x-app-layout>

    <!-- Page Content -->
    <div class="py-8">
        <div class="px-6 lg:px-10">
            
            {{-- Welcome Banner --}}
            <div x-data="{ showBanner: true }" x-show="showBanner"
                class="bg-green-50 border border-green-200 text-green-700 rounded-lg px-6 py-4 flex items-center justify-between">
                
                <span class="font-medium text-sm">
                    Welcome Back, {{ Auth::user()->name ?? 'Admin User' }}
                </span>

                <button @click="showBanner = false"
                        class="text-gray-600 hover:text-green-900 transition text-lg"
                        title="Dismiss">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <!-- Dashboard Metrics -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
                <x-kpi-card 
                    title="Total Stock" 
                    :value="$kpis['totalDrugsStock']" 
                    icon="fa-pills" 
                    color="bg-white" 
                    iconColor="text-green-600" 
                    link="{{ route('inventory.stock-lots.index') }}" 
                />

                <x-kpi-card 
                    title="Old Stock" 
                    :value="$kpis['oldStockCount']" 
                    icon="fa-box-archive" 
                    color="bg-white" 
                    iconColor="text-yellow-600" 
                    link="{{ route('inventory.stock-lots.index') }}" 
                />

                <x-kpi-card 
                    title="New Stock" 
                    :value="$kpis['newStockCount']" 
                    icon="fa-box-open" 
                    color="bg-white" 
                    iconColor="text-blue-600" 
                    link="{{ route('inventory.stock-lots.index') }}" 
                />

                <x-kpi-card 
                    title="Total Drugs" 
                    :value="$kpis['totalDrugs']" 
                    icon="fa-capsules" 
                    color="bg-white" 
                    iconColor="text-green-800" 
                    link="{{ route('inventory.index') }}" 
                />

                <x-kpi-card 
                    title="Low Stock Alerts" 
                    :value="$kpis['lowStock']" 
                    icon="fa-exclamation-triangle" 
                    color="bg-white" 
                    iconColor="text-yellow-600" 
                    link="{{ route('inventory.lowStock') }}" 
                />

                <x-kpi-card 
                    title="Expired Stock" 
                    :value="$kpis['expiredStock']" 
                    icon="fa-skull-crossbones" 
                    color="bg-white" 
                    iconColor="text-red-700" 
                    link="{{ route('expiry.expired') }}" 
                />

                <x-kpi-card 
                    title="Expired Drugs" 
                    :value="$kpis['expired']" 
                    icon="fa-ban" 
                    color="bg-white" 
                    iconColor="text-red-600" 
                    link="{{ route('expiry.expired') }}" 
                />
                
                @role ('Super Admin|Admin')
                <x-kpi-card 
                    title="Today's Sales" 
                    :value="$kpis['salesToday']" 
                    icon="fa-cash-register" 
                    color="bg-white" 
                    iconColor="text-blue-600" 
                    link="{{ route('sales.today') }}" 
                />
                @endrole
                
                @role ('Super Admin|Admin')
                <x-kpi-card 
                    title="Today's Cash Sales" 
                    :value="$kpis['cashSalesToday']" 
                    icon="fa-money-bill-wave" 
                    color="bg-white" 
                    iconColor="text-green-600" 
                    link="{{ route('sales.today') }}" 
                />      
                @endrole
                
                <x-kpi-card 
                    title="Today's Credits" 
                    :value="$kpis['totalCredits']" 
                    icon="fa-file-invoice-dollar" 
                    color="bg-white" 
                    iconColor="text-purple-600" 
                    link="{{ route('credits.index') }}" 
                />
                
                <x-kpi-card 
                    title="Today's Credit Sales" 
                    :value="$kpis['totalAmountDue']" 
                    icon="fa-receipt" 
                    color="bg-white" 
                    iconColor="text-orange-600" 
                    link="{{ route('credits.index') }}" 
                />

                <x-kpi-card 
                    title="Today's Outstanding Credit Balance" 
                    :value="$kpis['outstandingBalance']" 
                    icon="fa-balance-scale" 
                    color="bg-white" 
                    iconColor="text-red-600" 
                    link="{{ route('credits.index') }}" 
                />
                
                <x-kpi-card 
                    title="Today's Credit Amount Paid" 
                    :value="$kpis['totalAmountPaid']" 
                    icon="fa-coins" 
                    color="bg-white" 
                    iconColor="text-green-600" 
                    link="{{ route('credits.index') }}" 
                />
                
                <x-kpi-card 
                    title="Today's Settled Credits" 
                    :value="$kpis['settledCredits']" 
                    icon="fa-check-circle" 
                    color="bg-white" 
                    iconColor="text-green-500" 
                    link="{{ route('credits.index') }}" 
                />
                
                @role ('Super Admin|Admin')
                <x-kpi-card 
                    title="Today's Salaries Paid" 
                    :value="$kpis['todaySalariesPaid']" 
                    icon="fa-hand-holding-usd" 
                    color="bg-white" 
                    iconColor="text-green-600" 
                    link="{{ route('payrolls.history') }}" 
                />
                @endrole
                
                @role ('Super Admin|Admin')
                <x-kpi-card 
                    title="This Month's Salaries Paid" 
                    :value="$kpis['thisMonthSalariesPaid']" 
                    icon="fa-hand-holding-usd" 
                    color="bg-white" 
                    iconColor="text-blue-600" 
                    link="{{ route('payrolls.history') }}" 
                />
                @endrole

                <x-kpi-card 
                    title="Today's Expenses" 
                    :value="$kpis['todayExpenses']" 
                    icon="fa-money-bill-wave" 
                    color="bg-white" 
                    iconColor="text-red-500" 
                    link="{{ route('expenditures.history') }}" 
                />

                @role ('Super Admin|Admin')
                <x-kpi-card 
                    title="Today's Gross Profit" 
                    :value="$kpis['profitDaily']" 
                    icon="fa-chart-line" 
                    color="bg-white" 
                    iconColor="text-indigo-600" 
                    link="{{ route('reports.profit') }}" 
                />
                @endrole
                
                @role ('Super Admin|Admin')
                <x-kpi-card 
                    title="Today's Cash Gross Profit" 
                    :value="$kpis['cashGrossProfitToday']" 
                    icon="fa-hand-holding-usd" 
                    color="bg-white" 
                    iconColor="text-green-600" 
                    link="{{ route('reports.profit') }}" 
                />
                @endrole
                
                @role ('Super Admin|Admin')
                <x-kpi-card 
                    title="Today's Net Profit" 
                    :value="$kpis['netProfitDaily']" 
                    icon="fa-balance-scale" 
                    color="bg-white" 
                    iconColor="text-red-600" 
                    link="{{ route('reports.profit') }}" 
                />
                @endrole
                
                @role ('Super Admin|Admin')
                <x-kpi-card 
                    title="Today's Net Cash Profit" 
                    :value="$kpis['netCashProfitDaily']" 
                    icon="fa-wallet" 
                    color="bg-white" 
                    iconColor="text-purple-600" 
                    link="{{ route('reports.profit') }}" 
                />
                @endrole

                @role ('Super Admin|Admin')
                <x-kpi-card 
                    title="Total Suppliers" 
                    :value="$kpis['totalSuppliers']" 
                    icon="fa-truck" 
                    color="bg-white" 
                    iconColor="text-gray-700" 
                    link="{{ route('suppliers.index') }}" 
                />
                @endrole

                @role ('Super Admin|Admin')
                <x-kpi-card 
                    title="Supplier Outstanding Credit" 
                    :value="number_format($kpis['outstandingCredit'])" 
                    icon="fa-credit-card" 
                    color="bg-white" 
                    iconColor="text-red-600" 
                    link="{{ route('suppliers.purchase-orders.index') }}" 
                />
                @endrole

                @role ('Super Admin|Admin')
                <x-kpi-card 
                    title="Supplier Payments This Month" 
                    :value="number_format($kpis['paymentsThisMonth'])" 
                    icon="fa-money-bill-wave" 
                    color="bg-white" 
                    iconColor="text-green-600" 
                    link="{{ route('suppliers.payments') }}" 
                />
                @endrole

                @role ('Super Admin|Admin')
                <x-kpi-card 
                    title="Supplier Overdue Payments" 
                    :value="$kpis['overduePayments']" 
                    icon="fa-exclamation-circle" 
                    color="bg-white" 
                    iconColor="text-orange-600" 
                    link="{{ route('suppliers.purchase-orders.index') }}" 
                />
                @endrole

                @role ('Super Admin|Admin')
                <x-kpi-card 
                    title="Supplier Average Payment Cycle" 
                    :value="round($kpis['avgPaymentCycle'], 1)" 
                    icon="fa-clock" 
                    color="bg-white" 
                    iconColor="text-blue-600" 
                    link="{{ route('suppliers.purchase-orders.index') }}" 
                />
                @endrole

                @role ('Super Admin|Admin')
                <x-kpi-card 
                    title="Top Supplier Exposure" 
                    :value="($kpis['topSupplierExposure'] ? $kpis['topSupplierExposure']->supplier->name : 'N/A')"
                    icon="fa-industry" 
                    color="bg-white" 
                    iconColor="text-purple-600" 
                    link="{{ route('suppliers.index') }}" 
                />
                @endrole
            </div>
            

           <!-- Metric Charts Section -->
        @role('Super Admin|Admin')
            <div class="mt-10 grid grid-cols-1 xl:grid-cols-2 gap-10">
                <!-- Sales Trend -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-4">Sales Trend (Daily)</h3>
                    <!-- Chart container must exist -->
                    <div id="salesTrendChart"></div>
                </div>

                <!-- Inventory Summary -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold">Inventory Summary</h3>
                        <div class="text-sm text-gray-500">Status breakdown</div>
                    </div>
                    <!-- Chart container must exist -->
                    <div id="inventoryPieChart"></div>
                </div>
            </div>
        @else
            <!-- Centered Inventory Summary for vet dispensers -->
            <div class="mt-10 flex justify-center">
                <div class="bg-white p-6 rounded-lg shadow w-full md:w-2/3 lg:w-1/2">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold">Inventory Summary</h3>
                        <div class="text-sm text-gray-500">Status breakdown</div>
                    </div>
                    <!-- Chart container must exist -->
                    <div id="inventoryPieChart"></div>
                </div>
            </div>
        @endrole

        <!-- Recent Sales Section -->
        <div class="mt-10 bg-white p-6 rounded-lg shadow">
            <div class="flex items-center mb-4">
                <h3 class="text-3xl font-semibold">Recent Sales</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-lg font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-4 py-2 text-left text-lg font-medium text-gray-500 uppercase">Drug</th>
                            <th class="px-4 py-2 text-left text-lg font-medium text-gray-500 uppercase">Batch No</th>
                            <th class="px-4 py-2 text-left text-lg font-medium text-gray-500 uppercase">Quantity</th>
                            <th class="px-4 py-2 text-left text-lg font-medium text-gray-500 uppercase">Total Cost</th>
                            <th class="px-4 py-2 text-left text-lg font-medium text-gray-500 uppercase">Total Amount</th>
                            <th class="px-4 py-2 text-left text-lg font-medium text-gray-500 uppercase">Profit</th>
                            <th class="px-4 py-2 text-left text-lg font-medium text-gray-500 uppercase">Entered By</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($recentSales as $sale)
                            <tr>
                                <td class="px-4 py-2 text-l text-gray-700 font-semibold">
                                    {{ $sale->sale_date->format('M d, Y') }}
                                    
                                    @if($sale->credit && $sale->credit->status === 'open' && $sale->credit->balance > 0)
                                        <span class="ml-2 px-2 py-1 text-sm rounded bg-yellow-100 text-yellow-700">
                                            Credit
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-2 text-l text-gray-700">
                                    {{ $sale->drug->name ?? '—' }}
                                </td>
                                <td class="px-4 py-2 text-l text-orange-500">
                                    {{ $sale->batch_no }}
                                </td>
                                <td class="px-4 py-2 text-l text-indigo-600">
                                    {{ $sale->quantity }} {{ $sale->unit }}
                                </td>
                                <td class="px-4 py-2 text-l text-green-600 font-semibold">
                                    UGX {{ number_format($sale->total_cost, 0) }}
                                </td>
                                <td class="px-4 py-2 text-l text-red-600">
                                    UGX {{ number_format($sale->total_amount, 0) }}
                                </td>
                                <td class="px-4 py-2 text-l font-semibold 
                                        {{ ($sale->profit >= 0) ? 'text-green-700' : 'text-red-700' }}">
                                    UGX {{ number_format($sale->profit, 0) }}
                                </td>
                                <td class="px-4 py-2 text-l text-black font-semibold">
                                    {{ $sale->user->name ?? '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-2 text-center text-gray-500 text-xs">
                                    No recent sales available.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
                    
        <div class="mt-10 grid grid-cols-1 md:grid-cols-2 gap-6">
           <!-- Weather Widget -->
        <div id="weather-widget" class="bg-white p-6 rounded-lg shadow flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold mb-2">Weather</h3>
                <!-- Condition + Icon -->
                <div class="flex items-center space-x-2">
                    <span id="weather-icon">
                        <!-- Clear / Sunny -->
                        <svg id="icon-sunny" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-500 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <circle cx="12" cy="12" r="5" stroke="currentColor" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M12 1v2m0 18v2m11-11h-2M3 12H1m16.95 6.95l-1.414-1.414M6.464 6.464L5.05 5.05m12.9 0l-1.414 1.414M6.464 17.536L5.05 18.95"/>
                        </svg>
        
                        <!-- Clouds -->
                        <svg id="icon-cloud" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-500 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M3 15a4 4 0 014-4h1a5 5 0 0110 0h1a4 4 0 010 8H7a4 4 0 01-4-4z"/>
                        </svg>
        
                        <!-- Rain -->
                        <svg id="icon-rain" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M16 13a4 4 0 00-8 0v1H7a4 4 0 000 8h10a4 4 0 000-8h-1v-1z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M8 19v2m4-2v2m4-2v2"/>
                        </svg>
        
                        <!-- Thunderstorm -->
                        <svg id="icon-thunder" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
        
                        <!-- Snow -->
                        <svg id="icon-snow" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-300 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M12 2v20m10-10H2m15.364-7.364L4.636 19.364m0-14.728l12.728 12.728"/>
                        </svg>
        
                        <!-- Mist / Fog -->
                        <svg id="icon-mist" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M3 6h18M3 10h18M3 14h18M3 18h18"/>
                        </svg>
        
                        <!-- Drizzle -->
                        <svg id="icon-drizzle" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-400 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M8 19v2m4-2v2m4-2v2"/>
                        </svg>
        
                        <!-- Default / Unknown -->
                        <svg id="icon-default" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01"/>
                        </svg>
                    </span>
                    <p id="weather-condition" class="text-gray-700">Detecting weather...</p>
                </div>
                <p id="weather-location" class="text-gray-500 text-sm">Detecting location...</p>
                <!-- Local time will be updated by JS -->
                <p id="weather-time" class="text-gray-400 text-xs">Local time: —</p>
            </div>
            <!-- Weather Temperature -->
                <div id="weather-temp" class="text-3xl font-bold text-blue-600">
                    {{ $weather['temperature'] ?? '—' }}
                </div>
        </div>

        <!-- Internet Status Widget -->
        <div class="bg-white p-6 rounded-lg shadow flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold mb-2">Internet Status</h3>
                <p id="internet-status-text" 
                class="@if($internetStatus['status'] === 'Online') text-green-600 @else text-red-600 @endif font-medium">
                    {{ $internetStatus['status'] }}
                </p>
                <p id="internet-status-quality" class="text-gray-500 text-sm">
                    Quality: {{ $internetStatus['quality'] ?? 'N/A' }}
                </p>
            </div>
            <div>
                @if($internetStatus['status'] === 'Online')
                    <i id="internet-status-icon" class="fas fa-wifi text-green-600 text-3xl"></i>
                @else
                    <i id="internet-status-icon" class="fas fa-exclamation-circle text-red-600 text-3xl"></i>
                @endif
            </div>
        </div>

        <!-- ApexCharts Scripts -->
        @push('scripts')
        <script>
            // Sales Trend Chart
            (function () {
                const el = document.querySelector("#salesTrendChart");
                if (!el) { console.error("salesTrendChart element not found"); return; }
                const options = {
                    chart: { type: 'line', height: 320, toolbar: { show: false } },
                    stroke: { width: [0, 3] },
                    dataLabels: { enabled: false },
                    series: [
                        { name: 'Amount', type: 'column', data: @json($salesAmounts) },
                        { name: 'Profit', type: 'line', data: @json($salesProfits) }
                    ],
                    xaxis: { categories: @json($salesDates), labels: { rotate: -45 } },
                    yaxis: [
                        { title: { text: 'Amount' } },
                        { opposite: true, title: { text: 'Gross Profit' } }
                    ],
                    colors: ['#3b82f6', '#10b981'],
                    legend: { position: 'top' },
                    grid: { strokeDashArray: 4 }
                };
                new ApexCharts(el, options).render();
            })();

            // Inventory Summary Pie Chart
            (function () {
                const el = document.querySelector("#inventoryPieChart");
                if (!el) { console.error("inventoryPieChart element not found"); return; }
                const options = {
                    chart: { type: 'pie', height: 320 },
                    labels: ['Expired', 'Nearing Expiry', 'Active'],
                    series: @json([$expiredCount, $nearingCount, $activeCount]),
                    colors: ['#ef4444', '#f59e0b', '#10b981'],
                    legend: { position: 'bottom' },
                    dataLabels: { enabled: true }
                };
                new ApexCharts(el, options).render();
            })();

            <!-- Weather Widget Script -->
            (function() {
                const conditionEl = document.getElementById('weather-condition');
                const locationEl  = document.getElementById('weather-location');
                const tempEl      = document.getElementById('weather-temp');
                const timeEl      = document.getElementById('weather-time');
                const iconEl      = document.getElementById('weather-icon');
            
                let clockTimer = null;
            
                if (!conditionEl || !locationEl || !tempEl || !timeEl || !iconEl) {
                    console.error("Weather widget elements not found");
                    return;
                }
            
                function setError(message) {
                    conditionEl.textContent = 'Unavailable';
                    locationEl.textContent  = message || 'Location not available';
                    tempEl.textContent      = 'N/A';
                    timeEl.textContent      = 'Local time: N/A';
                    iconEl.innerHTML        = defaultIcon();
                }
            
                function renderWeather(data) {
                    const condition = (data.condition || 'Unknown').toLowerCase();
                    conditionEl.textContent = data.condition || 'Unknown';
                    locationEl.textContent  = data.location || 'Unknown location';
                    tempEl.textContent      = data.temperature || 'N/A';
            
                    // Render icon based on condition keywords
                    iconEl.innerHTML = pickIcon(condition);
            
                    // Live ticking time logic with explicit Uganda timezone
                    if (data.local_timestamp) {
                        clearInterval(clockTimer);
                        let clock = new Date(data.local_timestamp);
                        clockTimer = setInterval(() => {
                            clock = new Date(clock.getTime() + 1000);
                            timeEl.textContent =
                                'Local time: ' + clock.toLocaleTimeString('en-US', { hour12: false, timeZone: 'Africa/Kampala' }) +
                                ', ' + clock.toLocaleDateString('en-US', { day: '2-digit', month: 'short', year: 'numeric', timeZone: 'Africa/Kampala' });
                        }, 1000);
                    } else {
                        timeEl.textContent = 'Local time: ' + (data.local_time || 'N/A');
                    }
                }
            
                function fetchWeather(lat, lon) {
                    fetch(`{{ route('dashboard.weather') }}?lat=${lat}&lon=${lon}`)
                        .then(res => {
                            if (!res.ok) throw new Error('Network response was not ok');
                            return res.json();
                        })
                        .then(data => {
                            if (data.error) { setError('Coordinates missing'); return; }
                            renderWeather(data);
                        })
                        .catch(err => {
                            console.error('Weather fetch failed:', err);
                            setError('Network error');
                        });
                }
            
                function initWeather() {
                    if (!navigator.geolocation) { setError('Geolocation unsupported'); return; }
                    navigator.geolocation.getCurrentPosition(
                        (pos) => {
                            const { latitude, longitude } = pos.coords;
                            fetchWeather(latitude, longitude);
                        },
                        (err) => {
                            console.error('Geolocation error:', err);
                            setError('Enable location to show local weather');
                        },
                        { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
                    );
                }
            
                // Icon picker
                function pickIcon(condition) {
                    if (condition.includes('clear')) return sunnyIcon();
                    if (condition.includes('cloud')) return cloudIcon();
                    if (condition.includes('rain')) return rainIcon();
                    if (condition.includes('thunder')) return thunderIcon();
                    if (condition.includes('snow')) return snowIcon();
                    if (condition.includes('mist') || condition.includes('fog')) return mistIcon();
                    if (condition.includes('drizzle')) return drizzleIcon();
                    return defaultIcon();
                }
            
                // SVG icon functions
                function sunnyIcon() {
                    return `<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <circle cx="12" cy="12" r="5" stroke="currentColor" stroke-width="2"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 1v2m0 18v2m11-11h-2M3 12H1m16.95 6.95l-1.414-1.414M6.464 6.464L5.05 5.05m12.9 0l-1.414 1.414M6.464 17.536L5.05 18.95"/>
                    </svg>`;
                }
                function cloudIcon() {
                    return `<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 014-4h1a5 5 0 0110 0h1a4 4 0 010 8H7a4 4 0 01-4-4z"/>
                    </svg>`;
                }
                function rainIcon() {
                    return `<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 13a4 4 0 00-8 0v1H7a4 4 0 000 8h10a4 4 0 000-8h-1v-1z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 19v2m4-2v2m4-2v2"/>
                    </svg>`;
                }
                function thunderIcon() {
                    return `<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>`;
                }
                function snowIcon() {
                    return `<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2v20m10-10H2m15.364-7.364L4.636 19.364m0-14.728l12.728 12.728"/>
                    </svg>`;
                }
                function mistIcon() {
                    return `<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6h18M3 10h18M3 14h18M3 18h18"/>
                    </svg>`;
                }
                function drizzleIcon() {
                    return `<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 19v2m4-2v2m4-2v2"/>
                    </svg>`;
                }
                function defaultIcon() {
                    return `<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01"/>
                    </svg>`;
                }
            
                // Initial fetch
                initWeather();
            
                // Auto‑refetch weather every 3 minutes (180000 ms)
                setInterval(initWeather, 180000);
            })();

            // Internet Status Widget Script
            (function() {
                const statusEl = document.querySelector('#internet-status-text');
                const qualityEl = document.querySelector('#internet-status-quality');
                const iconEl = document.querySelector('#internet-status-icon');

                function updateInternetStatus() {
                    fetch(`{{ route('dashboard.internet') }}`)
                        .then(res => res.json())
                        .then(data => {
                            // Update text
                            statusEl.textContent = data.status;
                            qualityEl.textContent = 'Quality: ' + (data.quality ?? 'N/A');

                            // Update styling + icon
                            if (data.status === 'Online') {
                                statusEl.classList.remove('text-red-600');
                                statusEl.classList.add('text-green-600');
                                iconEl.className = 'fas fa-wifi text-green-600 text-3xl';
                            } else {
                                statusEl.classList.remove('text-green-600');
                                statusEl.classList.add('text-red-600');
                                iconEl.className = 'fas fa-exclamation-circle text-red-600 text-3xl';
                            }
                        })
                        .catch(() => {
                            statusEl.textContent = 'Offline';
                            qualityEl.textContent = 'Quality: Unreachable';
                            statusEl.classList.remove('text-green-600');
                            statusEl.classList.add('text-red-600');
                            iconEl.className = 'fas fa-exclamation-circle text-red-600 text-3xl';
                        });
                }

                // Initial check
                updateInternetStatus();

                // Auto‑poll every 15 seconds
                setInterval(updateInternetStatus, 15000);
            })();
        </script>
        @endpush
</x-app-layout>

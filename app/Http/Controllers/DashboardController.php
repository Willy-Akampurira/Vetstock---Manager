<?php

namespace App\Http\Controllers;

use App\Models\Drug;
use App\Models\Sale;
use App\Models\Supplier;
use App\Models\PurchaseOrder;
use App\Models\SupplierPayment;
use App\Models\StockLot;
use App\Models\Setting;
use App\Models\Credit;
use App\Models\CreditPayment;
use App\Models\Expenditure;
use App\Models\Payroll;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with KPI metrics, chart data, recent sales, and placeholders.
     */
    public function index()
    {
        // === KPI Metrics ===
        $totalDrugsStock = StockLot::sum('quantity'); // total units across all lots
    
        $oldStockCount = StockLot::where('stock_flag', 'old')->sum('quantity');
        $newStockCount = StockLot::where('stock_flag', 'new')->sum('quantity');
    
        $totalDrugs      = Drug::count();
        $lowStock        = Drug::lowStock()->count();
        $expired         = Drug::whereDate('expiry_date', '<', Carbon::today())->count();
        $expiredStock    = Drug::whereDate('expiry_date', '<', Carbon::today())->sum('stock');
    
        $salesToday      = Sale::whereDate('sale_date', Carbon::today())->sum('total_amount');
    
        $todayStart = Carbon::today()->startOfDay();
        $todayEnd   = Carbon::today()->endOfDay();
    
        $directCashSalesToday = Sale::whereBetween('sale_date', [$todayStart, $todayEnd])
            ->whereDoesntHave('credit')
            ->sum('total_amount');
    
        $creditRepaymentsToday = CreditPayment::whereBetween('payment_date', [$todayStart, $todayEnd])
            ->sum('amount');
    
        $cashSalesToday = $directCashSalesToday + $creditRepaymentsToday;
    
        // === Credits KPIs (only for today) ===
        $totalCredits = Credit::whereDate('created_at', Carbon::today())->count();
    
        $outstandingBalance = Credit::whereDate('created_at', Carbon::today())
            ->where('status', 'open')
            ->sum('balance') ?? 0;
    
        $totalAmountDue = Credit::whereDate('created_at', Carbon::today())
            ->sum('amount_due') ?? 0;
    
        $totalAmountPaid = Credit::whereDate('created_at', Carbon::today())
            ->sum('amount_paid') ?? 0;
    
        $settledCredits = Credit::whereDate('created_at', Carbon::today())
            ->where('status', 'closed')
            ->count();
    
        $todayExpenses = Expenditure::whereDate('date_incurred', Carbon::today())->sum('amount');
    
        // === NEW KPI: Salaries Paid ===
        $todaySalariesPaid = Payroll::whereDate('created_at', Carbon::today())
            ->where('payment_status', 'Paid')
            ->sum('net_salary');
    
        $thisMonthSalariesPaid = Payroll::where('month', Carbon::now()->format('F'))
            ->where('payment_status', 'Paid')
            ->sum('net_salary');
    
        $profitDaily = Sale::whereDate('sale_date', Carbon::today())
            ->get()
            ->sum(fn ($sale) => (float)$sale->total_amount - (float)$sale->total_cost);
            
        // === Cash Gross Profit (Profit tied to cash inflows today) ===
        
        // 1. Profit from direct cash sales today
        $directCashProfitToday = Sale::whereBetween('sale_date', [$todayStart, $todayEnd])
            ->whereDoesntHave('credit')
            ->get()
            ->sum(fn ($sale) => (float)$sale->total_amount - (float)$sale->total_cost);
        
        // 2. Profit portion from credit repayments received today
        $creditRepaymentProfitToday = CreditPayment::whereBetween('payment_date', [$todayStart, $todayEnd])
            ->with('credit.sale') // eager load to avoid N+1 queries
            ->get()
            ->sum(fn ($payment) => $payment->profitPortion());
        
        // 3. Combine them into Cash Gross Profit
        $cashGrossProfitToday = $directCashProfitToday + $creditRepaymentProfitToday;
        
        // === Net Profit Daily (All Sales) ===
        $netProfitDaily = $profitDaily 
            - $todayExpenses 
            - $todaySalariesPaid;
        
        // === Net Cash Profit Daily (Cash inflows only) ===
        $netCashProfitDaily = $cashGrossProfitToday
            - $todayExpenses
            - $todaySalariesPaid;

        $totalSuppliers = Supplier::count();
    
        // === Supplier Payments KPIs ===
        $outstandingCredit = PurchaseOrder::withSum('payments', 'amount')
            ->get()
            ->sum(function ($po) {
                $paid = $po->payments_sum_amount ?? 0;
                return max($po->grand_total - $paid, 0);
            });
    
        $paymentsThisMonth = SupplierPayment::whereMonth('payment_date', Carbon::now()->month)
            ->whereYear('payment_date', Carbon::now()->year)
            ->sum('amount');
    
        $overduePayments = PurchaseOrder::withSum('payments', 'amount')
            ->whereDate('expected_at', '<', Carbon::today())
            ->get()
            ->filter(function ($po) {
                $paid = $po->payments_sum_amount ?? 0;
                return $po->grand_total > $paid;
            })
            ->count();
    
        $avgPaymentCycle = PurchaseOrder::with(['payments'])
            ->withSum('payments', 'amount')
            ->whereNotNull('ordered_at')
            ->get()
            ->filter(function ($po) {
                $paid = $po->payments_sum_amount ?? 0;
                return $po->grand_total <= $paid; // only fully settled POs
            })
            ->map(function ($po) {
                $lastPayment = $po->payments->max('payment_date');
                if ($lastPayment) {
                    return Carbon::parse($lastPayment)->diffInDays(Carbon::parse($po->ordered_at));
                }
                return null;
            })
            ->filter()
            ->avg() ?? 0;
    
        $topSupplierExposure = PurchaseOrder::withSum('payments', 'amount')
            ->get()
            ->groupBy('supplier_id')
            ->map(function ($group) {
                $supplier = $group->first()->supplier;
                $balance = $group->sum(function ($po) {
                    $paid = $po->payments_sum_amount ?? 0;
                    return max($po->grand_total - $paid, 0);
                });
    
                return (object)[
                    'supplier' => $supplier,
                    'balance'  => $balance
                ];
            })
            ->sortByDesc('balance')
            ->first();
    
        // === Collect KPIs ===
        $kpis = compact(
            'totalDrugsStock',
            'oldStockCount',
            'newStockCount',
            'totalDrugs',
            'lowStock',
            'expired',
            'expiredStock',
            'salesToday',
            'cashSalesToday',
            'netProfitDaily', 
            'netCashProfitDaily',
            'totalCredits',
            'outstandingBalance',
            'totalAmountDue',
            'totalAmountPaid',
            'settledCredits',
            'todayExpenses',
            'todaySalariesPaid',     // ✅ added
            'thisMonthSalariesPaid', // ✅ added
            'profitDaily',
            'cashGrossProfitToday',
            'totalSuppliers',
            'outstandingCredit',
            'paymentsThisMonth',
            'overduePayments',
            'avgPaymentCycle',
            'topSupplierExposure'
        );
    
        // === Sales Trend (last 14 days) ===
        $end    = Carbon::today();
        $start  = (clone $end)->subDays(13);
        $period = CarbonPeriod::create($start, $end);
    
        $rawSales = Sale::selectRaw('DATE(sale_date) as d, SUM(total_amount) as amount, SUM(total_cost) as cost')
            ->whereBetween('sale_date', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
            ->groupBy('d')
            ->orderBy('d')
            ->get()
            ->keyBy('d');
    
        $salesDates   = [];
        $salesAmounts = [];
        $salesProfits = [];
    
        foreach ($period as $day) {
            $key = $day->format('Y-m-d');
            $salesDates[] = $day->format('M d');
    
            $dayAmount = isset($rawSales[$key]) ? (float)$rawSales[$key]->amount : 0.0;
            $dayCost   = isset($rawSales[$key]) ? (float)$rawSales[$key]->cost   : 0.0;
    
            $salesAmounts[] = $dayAmount;
            $salesProfits[] = $dayAmount - $dayCost;
        }
    
        // === Inventory Summary ===
        $today         = Carbon::today();
        $thresholdDays = (int) Setting::getValue('expiry_threshold', 30);
        $nearingCutoff = (clone $today)->addDays($thresholdDays);
    
        $expiredCount = Drug::whereDate('expiry_date', '<', $today)->count();
        $nearingCount = Drug::whereDate('expiry_date', '>=', $today)
                            ->whereDate('expiry_date', '<=', $nearingCutoff)
                            ->count();
        $activeCount  = Drug::where(function ($q) use ($nearingCutoff) {
                                $q->whereNull('expiry_date')
                                  ->orWhereDate('expiry_date', '>', $nearingCutoff);
                            })->count();
    
        $recentSales = Sale::orderBy('sale_date', 'desc')
                        ->take(5)
                        ->get();
    
        $weather = [
            'condition'   => 'Unavailable',
            'temperature' => 'N/A',
            'location'    => 'Detecting...',
            'local_time'  => 'N/A'
        ];
    
        $internetStatus = [
            'status'  => $this->checkInternetConnection() ? 'Online' : 'Offline',
            'quality' => $this->checkInternetConnection() ? 'Reachable' : 'Unreachable'
        ];
    
        return view('dashboard', compact(
            'kpis',
            'salesDates',
            'salesAmounts',
            'salesProfits',
            'expiredCount',
            'nearingCount',
            'activeCount',
            'recentSales',
            'weather',
            'internetStatus'
        ));
    }

    /**
     * Frontend-use endpoint: returns current internet connectivity status.
     * Poll this from Blade to avoid static status.
     */
    public function getInternetStatus()
    {
        $online = $this->checkInternetConnection();

        return response()->json([
            'status'  => $online ? 'Online' : 'Offline',
            'quality' => $online ? 'Reachable' : 'Unreachable',
            'checked_at' => Carbon::now()->format('H:i:s')
        ]);
    }

    /**
     * Robust connectivity check:
     * - Tries a lightweight endpoint (Google's generate_204) with short timeout.
     * - Falls back to fsockopen if HTTP fails.
     */
    private function checkInternetConnection(): bool
    {
        try {
            // Lightweight HTTP reachability check
            $resp = Http::timeout(3)->get('https://www.google.com/generate_204');
            if ($resp->ok()) {
                return true;
            }
        } catch (\Throwable $e) {
            // ignore and try fallback
        }

        // Fallback: TCP socket to a known host
        try {
            $conn = @fsockopen('8.8.8.8', 53, $errno, $errstr, 2);
            if ($conn) {
                fclose($conn);
                return true;
            }
        } catch (\Throwable $e) {
            // unreachable
        }

        return false;
    }

         /**
     * Fetch weather dynamically based on lat/lon from client.
     */
    public function getWeather(Request $request)
    {
        $lat = $request->query('lat');
        $lon = $request->query('lon');
    
        $weather = [
            'condition'   => 'Unavailable',
            'temperature' => 'N/A',
            'location'    => 'Unknown',
            'local_time'  => 'N/A',
            'timezone'    => config('app.timezone'),
        ];
    
        try {
            $apiKey = config('services.weather.key'); // safer than env()
            $response = Http::get("https://api.openweathermap.org/data/2.5/weather", [
                'lat'   => $lat,
                'lon'   => $lon,
                'appid' => $apiKey,
                'units' => 'metric'
            ]);
    
            if ($response->successful()) {
                $data = $response->json();
    
                // Sanitize strings to ensure valid UTF-8
                $condition   = ucfirst($data['weather'][0]['description'] ?? 'Unknown');
                
                // Use raw UTF-8 degree symbol (file must be saved as UTF-8)
                $temperature = round($data['main']['temp']) . '°C';
                
                $city     = $data['name'] ?? 'Unknown';
                $country  = $data['sys']['country'] ?? '';
                $location = $city . ', ' . $country;
                
                $weather['condition']   = mb_convert_encoding($condition, 'UTF-8', 'UTF-8');
                $weather['temperature'] = mb_convert_encoding($temperature, 'UTF-8', 'UTF-8');
                $weather['location']    = mb_convert_encoding($location, 'UTF-8', 'UTF-8');

                // Use API timestamp (UTC) and let Carbon apply app timezone
                $timestamp  = $data['dt'] ?? time();  // UTC timestamp from API
                $localTime  = Carbon::createFromTimestamp($timestamp);
    
                // Return formatted string and raw UTC timestamp (ms)
                $weather['local_time']      = $localTime->format('H:i:s, d M Y');
                $weather['local_timestamp'] = $timestamp * 1000; // JS-friendly ms epoch
                $weather['timezone']        = config('app.timezone');
            }
        } catch (\Exception $e) {
            \Log::error('Weather API error: ' . $e->getMessage());
            $weather['condition']   = 'Error fetching weather';
            $weather['temperature'] = 'N/A';
            $weather['local_time']  = 'N/A';
            $weather['timezone']    = config('app.timezone');
        }
    
        // Ensure all strings are UTF-8 before returning
        $weather = array_map(function ($value) {
            return is_string($value) ? mb_convert_encoding($value, 'UTF-8', 'UTF-8') : $value;
        }, $weather);
    
        return response()->json($weather);
    }

    // Resource methods
    public function create() { return view('dashboard.create'); }
    public function store(Request $request) { return back(); }
    public function show(string $id) { return view('dashboard.show', ['id' => $id]); }
    public function edit(string $id) { return view('dashboard.edit', ['id' => $id]); }
    public function update(Request $request, string $id) { return back(); }
    public function destroy(string $id) { return back(); }
}

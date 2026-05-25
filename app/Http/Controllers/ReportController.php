<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale; // make sure you have a Sale model
use App\Models\Credit;
use App\Models\CreditPayment;
use App\Models\Expenditure;
use App\Models\Employee;
use App\Models\Payroll;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Show the Sales Report (Daily, Weekly, Monthly).
     */
    public function sales()
    {
        $filter = request()->get('filter', 'daily');
    
        switch ($filter) {
            case 'weekly':
                $start = Carbon::now()->startOfWeek();
                $end   = Carbon::now()->endOfWeek();
                $label = 'This Week';
                break;
    
            case 'monthly':
                $start = Carbon::now()->startOfMonth();
                $end   = Carbon::now()->endOfMonth();
                $label = 'This Month';
                break;
    
            default:
                $start = Carbon::today()->startOfDay();
                $end   = Carbon::today()->endOfDay();
                $label = 'Today';
                break;
        }
    
        $sales = Sale::with(['drug','credit'])
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'desc')
            ->get();
    
        // KPIs
        $totalAmount    = $sales->sum('total_amount');
        $totalCost      = $sales->sum('total_cost');
        $totalProfit    = $sales->sum(fn($s) => $s->total_amount - $s->total_cost);
    
        // Cash sales = direct cash sales + repayments against credits
        $directCashSales = $sales->whereNull('credit')->sum('total_amount');
        $creditRepayments = CreditPayment::whereBetween('payment_date', [$start, $end])->sum('amount');
        $totalCashSales   = $directCashSales + $creditRepayments;
    
        return view('reports.sales.index', compact(
            'sales', 'filter', 'label', 'start', 'end',
            'totalAmount', 'totalCost', 'totalProfit', 'totalCashSales'
        ));
    }
    
    /**
     * Download the Sales Report as PDF.
     */
    public function salesPdf()
    {
        $filter = request()->get('filter', 'daily');
    
        switch ($filter) {
            case 'weekly':
                $start = Carbon::now()->startOfWeek();
                $end   = Carbon::now()->endOfWeek();
                $label = 'This Week';
                break;
    
            case 'monthly':
                $start = Carbon::now()->startOfMonth();
                $end   = Carbon::now()->endOfMonth();
                $label = 'This Month';
                break;
    
            default:
                $start = Carbon::today()->startOfDay();
                $end   = Carbon::today()->endOfDay();
                $label = 'Today';
                break;
        }
    
        $sales = Sale::with(['drug','credit'])
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'desc')
            ->get();
    
        // KPIs
        $totalAmount    = $sales->sum('total_amount');
        $totalCost      = $sales->sum('total_cost');
        $totalProfit    = $sales->sum(fn($s) => $s->total_amount - $s->total_cost);
    
        // Cash sales = direct cash sales + repayments against credits
        $directCashSales = $sales->whereNull('credit')->sum('total_amount');
        $creditRepayments = CreditPayment::whereBetween('payment_date', [$start, $end])->sum('amount');
        $totalCashSales   = $directCashSales + $creditRepayments;
    
        $data = [
            'sales'          => $sales,
            'filter'         => $filter,
            'label'          => $label,
            'start'          => $start,
            'end'            => $end,
            'totalAmount'    => $totalAmount,
            'totalCost'      => $totalCost,
            'totalProfit'    => $totalProfit,
            'totalCashSales' => $totalCashSales,
        ];
    
        $pdf = Pdf::loadView('reports.sales.pdf', $data)->setPaper('a4', 'portrait');
    
        return $pdf->download("Sales_Report_{$filter}_{$start->format('Ymd')}_{$end->format('Ymd')}.pdf");
    }
    
        /**
     * Show the Credits Report (Daily, Weekly, Monthly).
     */
    public function credits()
    {
        $filter = request()->get('filter', 'daily');
    
        switch ($filter) {
            case 'weekly':
                $start = Carbon::now()->startOfWeek();
                $end   = Carbon::now()->endOfWeek();
                $label = 'This Week';
                break;
    
            case 'monthly':
                $start = Carbon::now()->startOfMonth();
                $end   = Carbon::now()->endOfMonth();
                $label = 'This Month';
                break;
    
            default:
                $start = Carbon::today()->startOfDay();
                $end   = Carbon::today()->endOfDay();
                $label = 'Today';
                break;
        }
    
        $credits = Credit::with(['customer','sale','payments'])
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'desc')
            ->get();
    
        // KPIs
        $totalCredits        = $credits->count();
        $totalAmountDue      = $credits->sum('amount_due');
        $totalAmountPaid     = $credits->sum('amount_paid');
        $outstandingBalance  = $credits->where('status','open')->sum('balance');
        $settledCredits      = $credits->where('status','closed')->count();
    
        return view('reports.credits.index', compact(
            'credits', 'filter', 'label', 'start', 'end',
            'totalCredits', 'totalAmountDue', 'totalAmountPaid',
            'outstandingBalance', 'settledCredits'
        ));
    }
    
    /**
     * Download the Credits Report as PDF.
     */
    public function creditsPdf()
    {
        $filter = request()->get('filter', 'daily');
    
        switch ($filter) {
            case 'weekly':
                $start = Carbon::now()->startOfWeek();
                $end   = Carbon::now()->endOfWeek();
                $label = 'This Week';
                break;
    
            case 'monthly':
                $start = Carbon::now()->startOfMonth();
                $end   = Carbon::now()->endOfMonth();
                $label = 'This Month';
                break;
    
            default:
                $start = Carbon::today()->startOfDay();
                $end   = Carbon::today()->endOfDay();
                $label = 'Today';
                break;
        }
    
        $credits = Credit::with(['customer','sale','payments'])
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'desc')
            ->get();
    
        // KPIs
        $totalCredits        = $credits->count();
        $totalAmountDue      = $credits->sum('amount_due');
        $totalAmountPaid     = $credits->sum('amount_paid');
        $outstandingBalance  = $credits->where('status','open')->sum('balance');
        $settledCredits      = $credits->where('status','closed')->count();
    
        $data = [
            'credits'           => $credits,
            'filter'            => $filter,
            'label'             => $label,
            'start'             => $start,
            'end'               => $end,
            'totalCredits'      => $totalCredits,
            'totalAmountDue'    => $totalAmountDue,
            'totalAmountPaid'   => $totalAmountPaid,
            'outstandingBalance'=> $outstandingBalance,
            'settledCredits'    => $settledCredits,
        ];
    
        $pdf = Pdf::loadView('reports.credits.pdf', $data)->setPaper('a4', 'portrait');
    
        return $pdf->download("Credits_Report_{$filter}_{$start->format('Ymd')}_{$end->format('Ymd')}.pdf");
    }
    
        /**
     * Show the Expenditure Report (Daily, Weekly, Monthly).
     */
    public function expenditures()
    {
        $filter = request()->get('filter', 'daily');
    
        switch ($filter) {
            case 'weekly':
                $start = Carbon::now()->startOfWeek();
                $end   = Carbon::now()->endOfWeek();
                $label = 'This Week';
                break;
    
            case 'monthly':
                $start = Carbon::now()->startOfMonth();
                $end   = Carbon::now()->endOfMonth();
                $label = 'This Month';
                break;
    
            default:
                $start = Carbon::today()->startOfDay();
                $end   = Carbon::today()->endOfDay();
                $label = 'Today';
                break;
        }
    
        $expenditures = Expenditure::whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'desc')
            ->get();
    
        // KPIs
        $totalExpenses     = $expenditures->count();
        $sumExpenses       = $expenditures->sum('amount');
        $averageExpense    = $expenditures->avg('amount');
        $highestExpense    = $expenditures->max('amount');
        $lowestExpense     = $expenditures->min('amount');
    
        return view('reports.expenditures.index', compact(
            'expenditures', 'filter', 'label', 'start', 'end',
            'totalExpenses', 'sumExpenses', 'averageExpense',
            'highestExpense', 'lowestExpense'
        ));
    }
    
    /**
     * Download the Expenditure Report as PDF.
     */
    public function expendituresPdf()
    {
        $filter = request()->get('filter', 'daily');
    
        switch ($filter) {
            case 'weekly':
                $start = Carbon::now()->startOfWeek();
                $end   = Carbon::now()->endOfWeek();
                $label = 'This Week';
                break;
    
            case 'monthly':
                $start = Carbon::now()->startOfMonth();
                $end   = Carbon::now()->endOfMonth();
                $label = 'This Month';
                break;
    
            default:
                $start = Carbon::today()->startOfDay();
                $end   = Carbon::today()->endOfDay();
                $label = 'Today';
                break;
        }
    
        $expenditures = Expenditure::whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'desc')
            ->get();
    
        // KPIs
        $totalExpenses     = $expenditures->count();
        $sumExpenses       = $expenditures->sum('amount');
        $averageExpense    = $expenditures->avg('amount');
        $highestExpense    = $expenditures->max('amount');
        $lowestExpense     = $expenditures->min('amount');
    
        $data = [
            'expenditures'   => $expenditures,
            'filter'         => $filter,
            'label'          => $label,
            'start'          => $start,
            'end'            => $end,
            'totalExpenses'  => $totalExpenses,
            'sumExpenses'    => $sumExpenses,
            'averageExpense' => $averageExpense,
            'highestExpense' => $highestExpense,
            'lowestExpense'  => $lowestExpense,
        ];
    
        $pdf = Pdf::loadView('reports.expenditures.pdf', $data)->setPaper('a4', 'portrait');
    
        return $pdf->download("Expenditure_Report_{$filter}_{$start->format('Ymd')}_{$end->format('Ymd')}.pdf");
    }
    
        /**
     * Show the Payroll Report (Daily, Weekly, Monthly).
     */
    public function payroll()
    {
        $filter = request()->get('filter', 'daily');
    
        switch ($filter) {
            case 'weekly':
                $start = Carbon::now()->startOfWeek();
                $end   = Carbon::now()->endOfWeek();
                $label = 'This Week';
                break;
    
            case 'monthly':
                $start = Carbon::now()->startOfMonth();
                $end   = Carbon::now()->endOfMonth();
                $label = 'This Month';
                break;
    
            default:
                $start = Carbon::today()->startOfDay();
                $end   = Carbon::today()->endOfDay();
                $label = 'Today';
                break;
        }
    
        $payrolls = Payroll::with(['employee'])
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'desc')
            ->get();
    
        // KPIs
        $employeesPaid   = $payrolls->count();
        $totalGross      = $payrolls->sum('gross_salary');
        $totalDeductions = $payrolls->sum('deductions');
        $totalNet        = $payrolls->sum('net_salary');
    
        return view('reports.payroll.index', compact(
            'payrolls', 'filter', 'label', 'start', 'end',
            'employeesPaid', 'totalGross', 'totalDeductions', 'totalNet'
        ));
    }
    
    /**
     * Download the Payroll Report as PDF.
     */
    public function payrollPdf()
    {
        $filter = request()->get('filter', 'daily');
    
        switch ($filter) {
            case 'weekly':
                $start = Carbon::now()->startOfWeek();
                $end   = Carbon::now()->endOfWeek();
                $label = 'This Week';
                break;
    
            case 'monthly':
                $start = Carbon::now()->startOfMonth();
                $end   = Carbon::now()->endOfMonth();
                $label = 'This Month';
                break;
    
            default:
                $start = Carbon::today()->startOfDay();
                $end   = Carbon::today()->endOfDay();
                $label = 'Today';
                break;
        }
    
        $payrolls = Payroll::with(['employee'])
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'desc')
            ->get();
    
        // KPIs
        $employeesPaid   = $payrolls->count();
        $totalGross      = $payrolls->sum('gross_salary');
        $totalDeductions = $payrolls->sum('deductions');
        $totalNet        = $payrolls->sum('net_salary');
    
        $data = [
            'payrolls'       => $payrolls,
            'filter'         => $filter,
            'label'          => $label,
            'start'          => $start,
            'end'            => $end,
            'employeesPaid'  => $employeesPaid,
            'totalGross'     => $totalGross,
            'totalDeductions'=> $totalDeductions,
            'totalNet'       => $totalNet,
        ];
    
        $pdf = Pdf::loadView('reports.payroll.pdf', $data)->setPaper('a4', 'portrait');
    
        return $pdf->download("Payroll_Report_{$filter}_{$start->format('Ymd')}_{$end->format('Ymd')}.pdf");
    }

        /**
     * Show the Profits Report (Daily, Weekly, Monthly).
     */
    public function profit()
    {
        $filter = request()->get('filter', 'daily');

        switch ($filter) {
            case 'weekly':
                $start = \Carbon\Carbon::now()->startOfWeek();
                $end   = \Carbon\Carbon::now()->endOfWeek();
                $label = 'This Week';
                break;

            case 'monthly':
                $start = \Carbon\Carbon::now()->startOfMonth();
                $end   = \Carbon\Carbon::now()->endOfMonth();
                $label = 'This Month';
                break;

            default:
                $start = \Carbon\Carbon::today()->startOfDay();
                $end   = \Carbon\Carbon::today()->endOfDay();
                $label = 'Today';
                break;
        }

        // Fetch sales in the period
        $sales = \App\Models\Sale::with('drug')
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate profits
        $totalAmount = $sales->sum('total_amount');
        $totalCost   = $sales->sum('total_cost');
        $totalProfit = $sales->sum(fn($s) => $s->total_amount - $s->total_cost);

        return view('reports.profit.index', compact(
            'sales', 'filter', 'label', 'start', 'end',
            'totalAmount', 'totalCost', 'totalProfit'
        ));
    }

    /**
     * Download the Profits Report as PDF.
     */
    public function profitPdf()
    {
        $filter = request()->get('filter', 'daily');

        switch ($filter) {
            case 'weekly':
                $start = \Carbon\Carbon::now()->startOfWeek();
                $end   = \Carbon\Carbon::now()->endOfWeek();
                $label = 'This Week';
                break;

            case 'monthly':
                $start = \Carbon\Carbon::now()->startOfMonth();
                $end   = \Carbon\Carbon::now()->endOfMonth();
                $label = 'This Month';
                break;

            default:
                $start = \Carbon\Carbon::today()->startOfDay();
                $end   = \Carbon\Carbon::today()->endOfDay();
                $label = 'Today';
                break;
        }

        $sales = \App\Models\Sale::with('drug')
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'desc')
            ->get();

        $data = [
            'sales'       => $sales,
            'filter'      => $filter,
            'label'       => $label,
            'start'       => $start,
            'end'         => $end,
            'totalAmount' => $sales->sum('total_amount'),
            'totalCost'   => $sales->sum('total_cost'),
            'totalProfit' => $sales->sum(fn($s) => $s->total_amount - $s->total_cost),
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.profit.pdf', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download("Profit_Report_{$filter}_{$start->format('Ymd')}_{$end->format('Ymd')}.pdf");
    }

        /**
     * Show the Stock Lots Report (Old, New, All).
     */
    public function stockLots()
    {
        $filter = request()->get('filter', 'all');

        switch ($filter) {
            case 'old':
                $label = 'Old Stock Lots';
                $lots  = \App\Models\StockLot::where('stock_flag', 'old')->get();
                break;

            case 'new':
                $label = 'New Stock Lots';
                $lots  = \App\Models\StockLot::where('stock_flag', 'new')->get();
                break;

            default:
                $label = 'All Stock Lots';
                $lots  = \App\Models\StockLot::all();
                break;
        }

        // KPIs
        $totalUnits = $lots->sum('quantity');
        $totalItems = $lots->count();

        return view('reports.stock.lots.index', compact(
            'lots', 'filter', 'label',
            'totalUnits', 'totalItems'
        ));
    }

    /**
     * Download the Stock Lots Report as PDF.
     */
    public function stockLotsPdf()
    {
        $filter = request()->get('filter', 'all');

        // Base query with eager load for drug relation
        $query = \App\Models\StockLot::with('drug');

        switch ($filter) {
            case 'old':
                $query->where('stock_flag', 'old');
                $label = 'Old Stock Lots';
                break;

            case 'new':
                $query->where('stock_flag', 'new');
                $label = 'New Stock Lots';
                break;

            default:
                $label = 'All Stock Lots';
                break;
        }

        $lots = $query->orderBy('id', 'desc')->get();

        $data = [
            'lots'       => $lots,
            'filter'     => $filter,
            'label'      => $label,
            'totalUnits' => $lots->sum('quantity'),
            'totalItems' => $lots->count(),
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.stock.lots.pdf', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download("StockLots_Report_{$filter}_" . now()->format('Ymd') . ".pdf");
    }

        /**
     * Show Expiry Reports (Nearing Expiry, Expired, Custom Range).
     */
    public function expiryReports()
    {
        $filter = request()->get('filter', 'nearing'); // default to nearing expiry
        $start  = request()->get('start');
        $end    = request()->get('end');

        $query = \App\Models\Drug::with('stockLots');

        switch ($filter) {
            case 'expired':
                $label = 'Expired Drugs';
                $query->where('expiry_date', '<', now());
                break;

            case 'custom':
                $label = 'Custom Range';
                if ($start && $end) {
                    $query->whereBetween('expiry_date', [
                        \Carbon\Carbon::parse($start)->startOfDay(),
                        \Carbon\Carbon::parse($end)->endOfDay(),
                    ]);
                }
                break;

            default:
                $label = 'Drugs Nearing Expiry';
                $query->whereBetween('expiry_date', [
                    now(),
                    now()->addMonths(3) // next 3 months
                ]);
                break;
        }

        $drugs = $query->orderBy('expiry_date', 'asc')->get();

        return view('reports.expiry.index', compact('drugs', 'filter', 'label', 'start', 'end'));
    }

    /**
     * Download Expiry Reports as PDF.
     */
    public function expiryReportsPdf()
    {
        $filter = request()->get('filter', 'nearing');
        $start  = request()->get('start');
        $end    = request()->get('end');

        $query = \App\Models\Drug::with('stockLots');

        switch ($filter) {
            case 'expired':
                $label = 'Expired Drugs';
                $query->where('expiry_date', '<', now());
                break;

            case 'custom':
                $label = 'Custom Range';
                if ($start && $end) {
                    $query->whereBetween('expiry_date', [
                        \Carbon\Carbon::parse($start)->startOfDay(),
                        \Carbon\Carbon::parse($end)->endOfDay(),
                    ]);
                }
                break;

            default:
                $label = 'Drugs Nearing Expiry';
                $query->whereBetween('expiry_date', [
                    now(),
                    now()->addMonths(3)
                ]);
                break;
        }

        $drugs = $query->orderBy('expiry_date', 'asc')->get();

        $data = [
            'drugs'  => $drugs,
            'filter' => $filter,
            'label'  => $label,
            'start'  => $start,
            'end'    => $end,
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.expiry.pdf', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download("Expiry_Report_{$filter}_" . now()->format('Ymd') . ".pdf");
    }

    /**
     * Show Loss/Damage Reports (audit-proof from stock adjustments).
     */
    public function loss()
    {
        $filter = request()->get('filter', 'all'); // default to all
        $query  = \App\Models\StockAdjustment::with(['drug', 'lot', 'user']); // ✅ use 'lot' not 'stockLot'

        // 🔎 Filter by reason (audit-proof, consistent with adjustStock logging)
        switch ($filter) {
            case 'loss':
                $label = 'Lost Stock Adjustments';
                $query->where('reason', 'lost');
                break;

            case 'damage':
                $label = 'Damaged Stock Adjustments';
                $query->where('reason', 'damaged');
                break;

            default:
                $label = 'All Loss/Damage Adjustments';
                $query->whereIn('reason', ['lost', 'damaged']);
                break;
        }

        $adjustments = $query->orderBy('created_at', 'desc')->get();

        // 📊 KPIs
        $totalAdjustments = $adjustments->count();
        $totalUnits       = $adjustments->sum('adjustment'); // sum of units lost/damaged

        return view('reports.loss.index', compact(
            'adjustments', 'filter', 'label',
            'totalAdjustments', 'totalUnits'
        ));
    }

    /**
     * Download Loss/Damage Reports as PDF.
     */
    public function lossPdf()
    {
        $filter = request()->get('filter', 'all');
        $query  = \App\Models\StockAdjustment::with(['drug', 'lot', 'user']); // ✅ use 'lot'

        switch ($filter) {
            case 'loss':
                $label = 'Lost Stock Adjustments';
                $query->where('reason', 'lost');
                break;

            case 'damage':
                $label = 'Damaged Stock Adjustments';
                $query->where('reason', 'damaged');
                break;

            default:
                $label = 'All Loss/Damage Adjustments';
                $query->whereIn('reason', ['lost', 'damaged']);
                break;
        }

        $adjustments = $query->orderBy('created_at', 'desc')->get();

        $data = [
            'adjustments'      => $adjustments,
            'filter'           => $filter,
            'label'            => $label,
            'totalAdjustments' => $adjustments->count(),
            'totalUnits'       => $adjustments->sum('adjustment'),
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.loss.pdf', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download("LossDamage_Report_{$filter}_" . now()->format('Ymd') . ".pdf");
    }
}

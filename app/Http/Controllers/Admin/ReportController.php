<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Commission;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
public function index()
    {
        $totalSales          = Order::where('payment_status', 'paid')->sum('total');
        $totalOrders         = Order::count();
        $totalCommissionPaid = Commission::where('status', 'paid')->sum('amount');
        $totalAffiliates     = User::role('affiliate')->count();

        // 1. Monthly sales — na jina la mwezi
        $monthlySales = Order::selectRaw("
                MONTH(created_at) as month,
                DATE_FORMAT(created_at, '%M %Y') as month_label,
                SUM(total) as total
            ")
            ->where('payment_status', 'paid')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month', 'month_label')
            ->orderBy('month')
            ->get();

        // 2. Weekly sales — Imerekebishwa ili kuonyesha kila wiki ndani ya mwezi (W1 hadi W4/W5)
        $weeklySalesData = Order::selectRaw("
                MONTH(created_at) as month_num,
                DATE_FORMAT(created_at, '%b') as month_name,
                (FLOOR((DAY(created_at) - 1) / 7) + 1) as week_of_month,
                SUM(total) as total
            ")
            ->where('payment_status', 'paid')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month_num', 'month_name', 'week_of_month')
            ->orderBy('month_num')
            ->orderBy('week_of_month')
            ->get();

        // Tunatengeneza labels na values hapa ili kuzuia kabisa makosa ya Blade Compiler
        $monthlyLabels = $monthlySales->map(function($r) {
            return $r->month_label ?? 'Mwezi ' . $r->month;
        })->values();
        $monthlyValues = $monthlySales->pluck('total');

        // Hapa inatengeneza muundo kama: "Jan - W1", "Jan - W2", nk.
        $weeklyLabels = $weeklySalesData->map(function($r) {
            return $r->month_name . ' - W' . $r->week_of_month;
        })->values();
        $weeklyValues = $weeklySalesData->pluck('total');

        return view('admin.reports.index', compact(
            'totalSales', 'totalOrders',
            'totalCommissionPaid', 'totalAffiliates',
            'monthlySales', 'monthlyLabels', 'monthlyValues', 'weeklyLabels', 'weeklyValues'
        ));
    }

 public function downloadSalesPDF(Request $request)
{
    $year = $request->get('year', date('Y'));

    // 1. Summary Data
    $totalSales          = Order::where('payment_status', 'paid')->whereYear('created_at', $year)->sum('total');
    $totalOrders         = Order::whereYear('created_at', $year)->count();
    $totalCommissionPaid = Commission::where('status', 'paid')->whereYear('created_at', $year)->sum('amount');

    // 2. Data ya Mauzo ya Kila Mwezi (Jedwali)
    $monthlySales = Order::where('payment_status', 'paid')
        ->whereYear('created_at', $year)
        ->select(
            DB::raw('SUM(total) as total'),
            DB::raw("DATE_FORMAT(created_at, '%M %Y') as month"),
            DB::raw('COUNT(id) as total_orders'),
            DB::raw('MIN(created_at) as sort_date')
        )
        ->groupBy(DB::raw("DATE_FORMAT(created_at, '%M %Y')"))
        ->orderBy('sort_date', 'asc')
        ->get();

    // 3. Vuta jina la Tovuti/Biashara kutoka kwenye Table ya Settings
    // Kama halipo kwenye DB kwa dharura yoyote, itatumia jina la default 'ROGERY CHICKEN'
    $siteName = \App\Models\Setting::where('key', 'site_name')->value('value') ?? 'ROGERY CHICKEN';

    // Tunashea data pamoja na $siteName kwenye view ya PDF
    $pdf = Pdf::loadView('admin.reports.sales_pdf', compact(
        'totalSales', 
        'totalOrders', 
        'totalCommissionPaid', 
        'monthlySales', 
        'year',
        'siteName' // Pasi hapa
    ));
    
    return $pdf->download('Ripoti_ya_Mauzo_'.$year.'.pdf');
}
// app/Http/Controllers/Admin/ReportController.php

        public function sales()
        {
            // 1. Pata Oda zote zilizolipwa
            $paidOrdersQuery = Order::where('payment_status', 'paid');

            // 2. Hesabu Jumla ya Pesa na Idadi ya Oda
            // Tumia clone() hapa ili query isiharibike kwa ajili ya matumizi ya baadaye
            $totalSales = (clone $paidOrdersQuery)->sum('total');
            $totalOrders = (clone $paidOrdersQuery)->count();

            // 3. Pata mauzo ya kila mwezi (Monthly Sales Trend)
            $monthlySales = Order::where('payment_status', 'paid')
                ->select(
                    DB::raw('SUM(total) as total'),
                    DB::raw("DATE_FORMAT(created_at, '%M %Y') as month"),
                    DB::raw("MIN(created_at) as sort_date") // Tunachukua tarehe ya chini kwa ajili ya kupanga
                ) 
                ->groupBy('month')
                ->orderBy('sort_date', 'desc') // Tunapanga kwa kutumia sort_date
                ->get();

            // 4. Oda kwa ajili ya list ya chini
            $orders = (clone $paidOrdersQuery)->latest()->paginate(20);

            return view('admin.reports.sales', compact('totalSales', 'totalOrders', 'monthlySales', 'orders'));
        }
// Badilisha method affiliates() kwenye ReportController

public function affiliates()
{
    // Affiliates na stats zao
    $affiliates = User::role('affiliate')
        ->withCount('commissions')
        ->withSum('commissions', 'amount')
        ->withCount(['commissions as paid_commissions_count' => fn($q) => $q->where('status', 'paid')])
        ->withSum(['commissions as paid_amount' => fn($q) => $q->where('status', 'paid')], 'amount')
        ->latest()
        ->paginate(20);

    // Summary totals
    $totalAffiliates     = User::role('affiliate')->count();
    $activeAffiliates    = User::role('affiliate')->whereHas('commissions')->count();
    $totalEarned         = DB::table('commissions')->sum('amount');
    $totalPaidOut        = DB::table('commissions')->where('status', 'paid')->sum('amount');

    // Top 10 affiliates kwa bar chart
    $topAffiliates = DB::table('commissions')
        ->join('users', 'commissions.affiliate_id', '=', 'users.id')
        ->select(
            'users.name',
            DB::raw('SUM(commissions.amount) as total_earned'),
            DB::raw('COUNT(commissions.id) as total_orders')
        )
        ->groupBy('users.id', 'users.name')
        ->orderByDesc('total_earned')
        ->limit(10)
        ->get();

    // Monthly new affiliates trend
$monthlyAffiliates = User::role('affiliate')
    ->select(
        DB::raw("DATE_FORMAT(created_at, '%M %Y') as month"),
        DB::raw("MIN(created_at) as sort_date"),
        DB::raw('COUNT(*) as total')
    )
    ->groupBy('month')
    ->orderBy('sort_date', 'desc') // <--- Badilisha hapa kuwa desc
    ->get();

    // Monthly commissions earned by affiliates
$monthlyEarnings = DB::table('commissions')
    ->select(
        DB::raw("DATE_FORMAT(created_at, '%M %Y') as month"),
        DB::raw("MIN(created_at) as sort_date"),
        DB::raw('SUM(amount) as total')
    )
    ->groupBy('month')
    ->orderBy('sort_date', 'desc') // <--- Badilisha hapa kuwa desc
    ->get();

    return view('admin.reports.affiliates', compact(
        'affiliates',
        'totalAffiliates',
        'activeAffiliates',
        'totalEarned',
        'totalPaidOut',
        'topAffiliates',
        'monthlyAffiliates',
        'monthlyEarnings'
    ));
}

public function chartData(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $period = $request->get('period', 'monthly');

        if ($period === 'weekly') {
            $weeklySalesData = Order::selectRaw("
                    MONTH(created_at) as month_num,
                    DATE_FORMAT(created_at, '%b') as month_name,
                    (FLOOR((DAY(created_at) - 1) / 7) + 1) as week_of_month,
                    SUM(total) as total
                ")
                ->where('payment_status', 'paid')
                ->whereYear('created_at', $year)
                ->groupBy('month_num', 'month_name', 'week_of_month')
                ->orderBy('month_num')
                ->orderBy('week_of_month')
                ->get();

            $labels = $weeklySalesData->map(function($r) {
                return $r->month_name . ' - W' . $r->week_of_month;
            })->values();
            $values = $weeklySalesData->pluck('total');
        } else {
            $monthlySales = Order::selectRaw("
                    MONTH(created_at) as month,
                    DATE_FORMAT(created_at, '%M %Y') as month_label,
                    SUM(total) as total
                ")
                ->where('payment_status', 'paid')
                ->whereYear('created_at', $year)
                ->groupBy('month', 'month_label')
                ->orderBy('month')
                ->get();

            $labels = $monthlySales->map(function($r) {
                return $r->month_label ?? 'Mwezi ' . $r->month;
            })->values();
            $values = $monthlySales->pluck('total');
        }

        return response()->json([
            'labels' => $labels,
            'values' => $values,
        ]);
    }


public function commissions()
{
    $commissions = Commission::with(['affiliate', 'order'])
        ->latest()->paginate(20);

    // 1. Jumla ya Commissions zote zilizozalishwa kwenye mfumo
    $totalCommissions = Commission::sum('amount');

    // 2. SULUHISHO: Zililipwa halisi zinatakiwa zitoke kwenye table ya Withdrawal ambazo zimekuwa APPROVED
    $totalPaid = \App\Models\Withdrawal::where('status', 'approved')->sum('amount');

    // 3. SULUHISHO: Zinasubiri halisi (Pending requests) zinatoka kwenye table ya Withdrawal zenye status ya PENDING
    $totalPending = \App\Models\Withdrawal::where('status', 'pending')->sum('amount');

    // 4. Idadi ya Affiliates wapekee waliowahi kupata commission
    $totalAffiliates = Commission::distinct('affiliate_id')->count('affiliate_id');

    // Data ya monthly trend chart
    $monthlyData = Commission::select(
            DB::raw("DATE_FORMAT(created_at, '%M %Y') as month"),
            DB::raw("MIN(created_at) as sort_date"),
            DB::raw('SUM(amount) as total')
        )
        ->groupBy('month')
        ->orderBy('sort_date', 'asc')
        ->get();

    // Top affiliates kwa commission kubwa
    $topAffiliates = DB::table('commissions')
        ->join('users', 'commissions.affiliate_id', '=', 'users.id')
        ->select('users.name', DB::raw('SUM(commissions.amount) as total_commission'))
        ->groupBy('users.id', 'users.name')
        ->orderByDesc('total_commission')
        ->limit(10)
        ->get();

    return view('admin.reports.commissions', compact(
        'commissions',
        'totalCommissions',
        'totalPaid',
        'totalPending',
        'totalAffiliates',
        'monthlyData',
        'topAffiliates'
    ));
}
}
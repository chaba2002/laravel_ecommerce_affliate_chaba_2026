<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $vendorId = auth()->id();

        // 1. Jumla ya mauzo yote ya vendor (kwa oda zilizofika 'delivered')
        $deliveredOrderItems = OrderItem::whereHas('product', function($query) use ($vendorId) {
            $query->where('user_id', $vendorId);
        })->whereHas('order', function($query) {
            $query->where('order_status', 'delivered');
        });

        $totalEarnings = (clone $deliveredOrderItems)->sum(DB::raw('price * quantity'));
        $totalItemsSold = (clone $deliveredOrderItems)->sum('quantity');

        // 2. Makato ya mfumo (Mfano: 10%)
        $platformFee = $totalEarnings * 0.10;
        $netBalance = $totalEarnings - $platformFee;

        // 3. Jumla ya Pesa alizowahi kutoa (Approved Withdrawals)
        $totalWithdrawn = Withdrawal::where('user_id', $vendorId)
            ->where('status', 'Approved')
            ->sum('amount');

        // 4. Mauzo ya kila mwezi ya vendor (Monthly Sales Trend)
        $monthlySales = OrderItem::whereHas('product', function($query) use ($vendorId) {
                $query->where('user_id', $vendorId);
            })
            ->whereHas('order', function($query) {
                $query->where('order_status', 'delivered');
            })
            ->select(
                DB::raw("DATE_FORMAT(order_items.created_at, '%M %Y') as month"),
                DB::raw("MIN(order_items.created_at) as sort_date"),
                DB::raw("SUM(order_items.price * order_items.quantity) as total"),
                DB::raw("SUM(order_items.quantity) as count")
            )
            ->groupBy('month')
            ->orderBy('sort_date', 'desc')
            ->get();

        // 5. Orodha ya bidhaa zake zilizouza zaidi (Top Products)
        $topProducts = OrderItem::whereHas('product', function($query) use ($vendorId) {
                $query->where('user_id', $vendorId);
            })
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select(
                'products.name',
                DB::raw('SUM(order_items.quantity) as total_qty'),
                DB::raw('SUM(order_items.price * order_items.quantity) as total_revenue')
            )
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        return view('vendor.reports.index', compact(
            'totalEarnings',
            'totalItemsSold',
            'platformFee',
            'netBalance',
            'totalWithdrawn',
            'monthlySales',
            'topProducts'
        ));
    }
}
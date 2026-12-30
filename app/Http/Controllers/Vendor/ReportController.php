<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Services\VendorBalance;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $vendorId = (int) auth()->id();

        $summary = VendorBalance::summary($vendorId);

        $deliveredQuery = OrderItem::whereHas('product', fn ($q) => $q->where('user_id', $vendorId))
            ->whereHas('order', fn ($q) => $q->where('order_status', 'delivered')->where('payment_status', 'paid'));

        $totalItemsSold = (int) (clone $deliveredQuery)->sum('quantity');

        $monthlySales = OrderItem::whereHas('product', fn ($q) => $q->where('user_id', $vendorId))
            ->whereHas('order', fn ($q) => $q->where('order_status', 'delivered')->where('payment_status', 'paid'))
            ->select(
                DB::raw("DATE_FORMAT(order_items.created_at, '%M %Y') as month"),
                DB::raw("MIN(order_items.created_at) as sort_date"),
                DB::raw("SUM(order_items.price * order_items.quantity) as total"),
                DB::raw("SUM(order_items.quantity) as count")
            )
            ->groupBy('month')
            ->orderBy('sort_date', 'desc')
            ->get();

        $topProducts = OrderItem::whereHas('product', fn ($q) => $q->where('user_id', $vendorId))
            ->whereHas('order', fn ($q) => $q->where('order_status', 'delivered')->where('payment_status', 'paid'))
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

        return view('vendor.reports.index', $summary + compact(
            'totalItemsSold',
            'monthlySales',
            'topProducts'
        ));
    }
}

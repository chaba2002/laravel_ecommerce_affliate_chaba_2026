<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $vendorId = auth()->id();

        // 1. Jumla ya bidhaa za vendor
        $totalProducts = Product::where('user_id', $vendorId)->count();

        // 2. Jumla ya oda zilizohusisha bidhaa zake
        $totalOrders = Order::whereHas('items.product', function($query) use ($vendorId) {
            $query->where('user_id', $vendorId);
        })->count();

        // 3. Bidhaa zinazofanya vizuri zaidi (Top Selling Products)
        $topProducts = Product::where('user_id', $vendorId)
            ->withCount(['orderItems as total_sold' => function($query) {
                // Kama unaweka jumla ya idadi iliyouzwa kwenye oda items
                $query->select(DB::raw('SUM(quantity)'));
            }])
            ->orderByDesc('total_sold')
            ->take(5) 
            ->get();

        // 4. Takwimu au Grafu ya Mauzo kwa mwezi (Sales Trend)
        // Hapa unaweza kuchuja data za mauzo ya miezi ya hivi karibuni kwa ajili ya Chart.js

        return view('vendor.dashboard', compact('totalProducts', 'totalOrders', 'topProducts'));
    }
}
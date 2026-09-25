<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $vendorId = auth()->id();

        // Ongeza 'user' kwenye with() ili isome taarifa za mteja aliyesajiliwa
        $orders = Order::whereHas('items.product', function($query) use ($vendorId) {
            $query->where('user_id', $vendorId);
        })->with(['user', 'items.product'])->latest()->paginate(15);

        return view('vendor.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $vendorId = auth()->id();

        $order = Order::whereHas('items.product', function($query) use ($vendorId) {
            $query->where('user_id', $vendorId);
        })->with(['user', 'items.product' => function($query) use ($vendorId) {
            $query->where('user_id', $vendorId);
        }])->findOrFail($id);

        return view('vendor.orders.show', compact('order'));
    }
}
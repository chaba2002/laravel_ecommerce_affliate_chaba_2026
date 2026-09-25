<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    /**
     * Orodha ya orders na anwani zao (kwa admin kutuma mzigo)
     */
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items.product'])
            ->whereIn('order_status', ['pending', 'processing'])
            ->latest();

        // Filter kwa mkoa
        if ($request->region) {
            $query->where('region', 'like', '%' . $request->region . '%');
        }

        // Filter kwa wilaya
        if ($request->district) {
            $query->where('district', 'like', '%' . $request->district . '%');
        }

        // Filter kwa status
        if ($request->status) {
            $query->where('order_status', $request->status);
        }

        $orders = $query->paginate(10)->withQueryString();

        // Mikoa yote iliyopo kwa filter
        $regions = Order::whereNotNull('region')->distinct()->pluck('region');

        return view('admin.addresses.index', compact('orders', 'regions'));
    }

    /**
     * Badilisha status ya delivery ya order
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'order_status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $order->update([
            'order_status' => $request->order_status,
        ]);

        // Notify customer (optional - kama una notification system)
        // $order->user?->notify(new OrderStatusUpdated($order));

        return redirect()->back()
            ->with('success', "Order #{$order->order_number} imebadilishwa kuwa: " . ucfirst($request->order_status));
    }

    /**
     * Onyesha maelezo kamili ya anwani ya order moja
     */
    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'payments']);
        return view('admin.addresses.show', compact('order'));
    }
}
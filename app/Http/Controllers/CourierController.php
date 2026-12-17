<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\DeliveryLocation;
use Illuminate\Http\Request;

class CourierController extends Controller
{
    /**
     * Orodha ya oda alizokabidhiwa msafirishaji mwenye login sasa
     */
    public function myDeliveries()
    {
        $orders = Order::where('courier_id', auth()->id())
            ->whereIn('order_status', ['processing', 'shipped'])
            ->with('items.product')
            ->latest()
            ->get();

        return view('courier.deliveries', compact('orders'));
    }

    /**
     * Msafirishaji anatuma eneo lake la sasa kwa oda fulani (GPS ping)
     */
    public function pingLocation(Request $request, Order $order)
    {
        if ($order->courier_id !== auth()->id()) {
            abort(403, 'Oda hii haijakabidhiwa kwako.');
        }

        $request->validate([
            'lat'  => 'required|numeric|between:-90,90',
            'lng'  => 'required|numeric|between:-180,180',
            'note' => 'nullable|string|max:255',
        ]);

        DeliveryLocation::create([
            'order_id' => $order->id,
            'lat'      => $request->lat,
            'lng'      => $request->lng,
            'note'     => $request->note,
        ]);

        // Ping ya kwanza baada ya kutengenezwa -> badilisha status kuwa 'shipped'
        if ($order->order_status === 'processing') {
            $order->update(['order_status' => 'shipped']);
        }

        // Ping yenye note ya "Amefika" -> badilisha status kuwa 'delivered'
        if ($request->note && str_contains(strtolower($request->note), 'amefika')) {
            $order->update(['order_status' => 'delivered']);
        }

        return response()->json(['success' => true]);
    }
}
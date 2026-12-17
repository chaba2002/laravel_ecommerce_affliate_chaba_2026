<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    /**
     * Ukurasa wa kuanzia: mteja anaweka namba ya simu (au namba ya oda)
     */
    public function index()
    {
        return view('tracking.index', ['orders' => null, 'query' => '']);
    }

    /**
     * Tafuta oda kwa namba ya simu, au nenda moja kwa moja kwa namba ya oda (ORD-XXXXXXXX)
     */
    public function search(Request $request)
    {
        $request->validate(['query' => 'required|string|max:50']);

        $input = trim($request->input('query'));

        // Ikiwa ameandika namba ya oda, mpeleke moja kwa moja kwenye ramani
        if (stripos($input, 'ORD-') === 0) {
            return redirect()->route('tracking.show', strtoupper($input));
        }

        // Sanifisha namba ya simu kama checkout inavyofanya (255XXXXXXXXX)
        $phone = preg_replace('/[^0-9]/', '', $input);
        if (str_starts_with($phone, '0')) {
            $phone = '255' . substr($phone, 1);
        } elseif (!str_starts_with($phone, '255')) {
            $phone = '255' . $phone;
        }

        if (strlen($phone) !== 12) {
            return back()->withInput()->withErrors(['query' => __('Namba ya simu si sahihi. Mfano: 0712345678')]);
        }

        // Onyesha taarifa chache tu (bila anwani wala jina) kwa faragha
        $orders = Order::where('phone', $phone)
            ->select('id', 'order_number', 'order_status', 'total', 'created_at')
            ->latest()
            ->take(20)
            ->get();

        return view('tracking.index', ['orders' => $orders, 'query' => $input]);
    }

    /**
     * Ukurasa wa umma wa kufuatilia oda kwa order_number (hauhitaji login).
     * Mteja anapata link hii kupitia SMS baada ya order kutengenezwa,
     * au anaweza kuandika order_number yake mwenyewe.
     */
    public function show(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items.product'])
            ->firstOrFail();

        $lastLocation = $order->locations()->latest()->first();

        // Historia nzima ya mwendo (kwa polyline kwenye ramani, ikiwa unataka kuonyesha njia)
        $locationHistory = $order->locations()->orderBy('created_at')->get();

        return view('tracking.show', compact('order', 'lastLocation', 'locationHistory'));
    }
}
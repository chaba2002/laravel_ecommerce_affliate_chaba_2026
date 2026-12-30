<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Commission;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
        {
            $orders = Order::with(['user', 'items.product', 'affiliate'])
                            ->latest()
                            ->paginate(15);

            $orders->getCollection()->each->hideVendorDetails();

            return view('admin.orders.index', compact('orders'));
        }

    public function show(Order $order)
        {
            $order->load(['user', 'items.product', 'affiliate', 'payments']);
            $order->hideVendorDetails();

            return view('admin.orders.show', compact('order'));
        }

public function update(Request $request, Order $order)
    {
        $request->validate([
            'order_status'   => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled',
            'payment_status' => 'required|in:pending,paid,failed,refunded',
            'notes'          => 'nullable|string',
        ]);

        $order->update([
            'order_status'   => $request->order_status,
            'payment_status' => $request->payment_status,
            'notes'          => $request->notes,
        ]);

        return redirect()->route('admin.orders.index')
                        ->with('success', 'Order imesasishwa vizuri!');
    }

    public function complete(Order $order)
{
    // 1. Badilisha status ya oda kuwa delivered
    $order->update([
        'order_status' => 'delivered' // au 'completed' kulingana na string unayotumia
    ]);

    // 2. Tafuta kamisheni iliyounganishwa na oda hii na uifanye kuwa approved
    // Hapa tunatafuta kwa kutumia order_number au order_id kulingana na muundo wa table yako
    $commission = Commission::where('order_id', $order->id)->first();
    
    // Kama hukutumia order_id bali ulitumia order_number, kodi itakuwa hivi:
    // $commission = Commission::where('order_number', $order->order_number)->first();

    if ($commission) {
        $commission->update([
            'status' => 'approved'
        ]);
    }

    return redirect()->back()->with('success', 'Oda imekamilika na kamisheni ya affiliate imeidhinishwa kwa mafanikio!');
}

public function assignCourier(Request $request, Order $order)
{
    $request->validate(['courier_id' => 'required|exists:users,id']);

    // Hakikisha aliyechaguliwa ni msafirishaji kweli (ana role 'courier')
    $courier = User::role('courier')->findOrFail($request->courier_id);

    $order->update([
        'courier_id'   => $courier->id,
        'order_status' => in_array($order->order_status, ['pending', 'confirmed'])
                            ? 'processing'
                            : $order->order_status,
    ]);

    return redirect()->back()->with('success', "Oda #{$order->order_number} imekabidhiwa kwa {$courier->name}.");
}
}

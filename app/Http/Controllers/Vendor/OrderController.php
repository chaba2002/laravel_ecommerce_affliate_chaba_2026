<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        $vendorId = (int) auth()->id();

        $orders = Order::whereHas('items.product', fn ($q) => $q->where('user_id', $vendorId))
            ->with([
                'user',
                'items' => fn ($q) => $q->whereHas('product', fn ($pq) => $pq->where('user_id', $vendorId)),
                'items.product',
            ])
            ->latest()
            ->paginate(15);

        $orders->getCollection()->each(fn (Order $order) => $this->onlyMine($order, $vendorId));

        return view('vendor.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $vendorId = (int) auth()->id();

        $order = Order::whereHas('items.product', fn ($q) => $q->where('user_id', $vendorId))
            ->with([
                'user',
                'items' => fn ($q) => $q->whereHas('product', fn ($pq) => $pq->where('user_id', $vendorId)),
                'items.product',
            ])
            ->findOrFail($id);

        $this->onlyMine($order, $vendorId);

        return view('vendor.orders.show', compact('order'));
    }

    private function onlyMine(Order $order, int $vendorId): Order
    {
        $mine = $order->items
            ->filter(fn ($item) => (int) ($item->product?->user_id) === $vendorId)
            ->values();

        $sum = (float) $mine->sum(fn ($item) => (float) ($item->vendor_price ?? $item->price) * (int) $item->quantity);

        $order->setRelation('items', $mine);
        $order->setAttribute('delivery_fee', 0);
        $order->setAttribute('subtotal', $sum);
        $order->setAttribute('total', $sum);

        return $order;
    }
}

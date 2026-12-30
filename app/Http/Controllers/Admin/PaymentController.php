<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['order.user', 'order.affiliate'])
                        ->latest()
                        ->paginate(20);

        return view('admin.payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        $payment->load(['order.user', 'order.items.product', 'order.affiliate']);

        $payment->order->hideVendorDetails();

        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Manual Payment Confirmation (Admin)
     */
    public function confirm(Payment $payment)
    {
        $payment->update([
            'status'  => 'success',
            'paid_at' => now(),
        ]);

        $order = $payment->order;
        $order->update([
            'payment_status' => 'paid',
            'order_status'   => 'processing',
        ]);

        // Generate Commission if not already generated
        if (!$order->commissions()->exists() && $order->affiliate_id) {
            app(\App\Services\PaymentService::class)->generateCommission($order);
        }

        return redirect()->back()
                        ->with('success', 'Malipo yamethibitishwa na Commission imetengenezwa!');
    }

    /**
     * Mark Payment as Failed
     */
    public function fail(Payment $payment)
    {
        $payment->update([
            'status' => 'failed',
        ]);

        $payment->order->update([
            'payment_status' => 'failed',
        ]);

        return redirect()->back()
                        ->with('error', 'Malipo yamewekwa kama yameshindwa.');
    }
}
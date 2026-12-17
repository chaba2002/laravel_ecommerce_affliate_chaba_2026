<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Cart;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    protected PaymentService $paymentService; 

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Helper ya kupata cart na kuifuta mara malipo yakikamilika
     */
    private function clearCustomerCart(Order $order)
    {
        if ($order->user_id) {
            $cart = Cart::where('user_id', $order->user_id)->first();
        } else {
            $guestToken = session()->get('guest_cart_token');
            $cart = $guestToken ? Cart::where('session_id', $guestToken)->first() : null;
        }

        if ($cart) {
            $cart->items()->delete();
        }
    }

    /**
     * Onyesha Ukurasa wa Malipo (Mteja anapobonyeza "Lipa Sasa")
     */
    public function initiate(Order $order)
    {
        $this->authorizeOrder($order);
        if (auth()->check() && $order->user_id && $order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->payment_status === 'paid') {
            return redirect()->route('payment.success', $order->id);
        }

        return view('payments.initiate', compact('order'));
    }

    /**
     * Tuma ombi la USSD Push kwenda ClickPesa
     */
    public function processClickPesa(Request $request, Order $order)
    {
        $this->authorizeOrder($order);
        $request->validate([
            'phone' => 'required|string',
            'provider' => 'nullable|string',
        ]);

        $phone = $request->input('phone', $order->phone);

        if ($request->filled('provider')) {
            $order->update(['payment_method' => $request->input('provider')]);
        }

        $result = $this->paymentService->initiateClickPesa($order, $phone);

        if (isset($result['status']) && $result['status'] === 'success') {
            return response()->json($result, 200);
        }

        return response()->json([
            'status' => 'failed',
            'message' => $result['message'] ?? 'Imeshindwa kutuma ombi la malipo.'
        ], 400);
    }

    /**
     * Internal Callback / Manual Simulation Callback
     */
    public function callback(Request $request)
    {
        $result = $this->paymentService->verifyPayment($request);

        if (isset($result['status']) && $result['status'] === 'success') {
            $orderId = $result['order_id'] ?? $request->input('order_id');
            $order = Order::find($orderId);
            
            if ($order) {
                $this->clearCustomerCart($order);
            }

            return redirect()->route('payment.success', $orderId)
                           ->with('success', 'Malipo yamefanikiwa!');
        }

        $orderId = $result['order_id'] ?? $request->input('order_id', 0);
        return redirect()->route('payment.failed', $orderId)
                       ->with('error', 'Malipo yameshindwa. Jaribu tena.');
    }

    /**
     * Webhook inayopokea majibu ya malipo moja kwa moja kutoka ClickPesa
     */
    public function clickPesaCallback(Request $request)
    {
        $result = $this->paymentService->handleClickPesaCallback($request);

        if (isset($result['status']) && $result['status'] === 'success') {
            if (isset($result['order_id'])) {
                $order = Order::find($result['order_id']);
                if ($order) {
                    $this->clearCustomerCart($order);
                }
            }

            return response()->json([
                'status'  => 'success',
                'message' => 'Payment processed successfully'
            ], 200);
        }

        return response()->json([
            'status'  => 'failed',
            'message' => $result['message'] ?? 'Payment failed or order not found'
        ], 200);
    }

    /**
     * Ukurasa wa Malipo Yaliyofanikiwa
     */
    public function success($orderId)
    {
        $order = Order::with('items.product')->findOrFail($orderId);
        $this->clearCustomerCart($order);
        
        return view('payments.success', compact('order'));
    }

    /**
     * Ukurasa wa Malipo Yaliyofeli
     */
    public function failed($orderId)
    {
        $order = Order::findOrFail($orderId);

        return view('payments.failed', compact('order'));
    }

    /**
     * Kuthibitishe Malipo kwa Mikono (Admin Only)
     */
    public function confirm(Order $order)
    {
        $this->paymentService->verifyPayment(new Request(['order_id' => $order->id]));
        $this->clearCustomerCart($order);

        return redirect()->back()
                         ->with('success', 'Order imethibitishwa na malipo yamepokelewa.');
    }

    public function verifyPayment(Request $request)
    {
        return $this->paymentService->verifyPayment($request);
    }

    public function generateCommission(Order $order)
    {
        $this->paymentService->generateCommission($order);
    }

    public function rePay(Order $order)
    {
        $this->authorizeOrder($order);
        if ($order->payment_status === 'paid') {
            return redirect()->route('orders.show', $order->id)
                ->with('info', 'Order hii tayari ishalipiwa.');
        }

        return view('payments.initiate', compact('order'));
    }
}
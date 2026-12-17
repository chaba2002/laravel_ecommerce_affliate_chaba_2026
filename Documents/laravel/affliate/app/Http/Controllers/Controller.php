<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function authorizeOrder(\App\Models\Order $order): void
{
    $owns = $order->user_id
        ? $order->user_id === auth()->id()
        : in_array($order->id, session('guest_orders', []));

    abort_unless($owns, 403);
}
}

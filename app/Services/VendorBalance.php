<?php

namespace App\Services;

use App\Models\{OrderItem, Withdrawal};
use Illuminate\Support\Facades\DB;

class VendorBalance
{
    public static function summary(int $id): array
    {
        $items = OrderItem::whereHas('product', fn ($q) => $q->where('user_id', $id))
            ->whereHas('order', fn ($q) => $q->where('order_status', 'delivered')->where('payment_status', 'paid'));

       $gross = (float) (clone $items)->sum(DB::raw('COALESCE(vendor_price, price) * quantity'));

        // Oda za zamani pekee ndizo zinakatwa ada
        $fee = (float) (clone $items)->sum(DB::raw(
            'CASE WHEN vendor_price IS NULL THEN price * quantity * COALESCE(platform_rate, 10) / 100 ELSE 0 END'
        ));

        $requests = Withdrawal::where('user_id', $id)->whereNull('affiliate_id');
        $reserved = (float) (clone $requests)->whereIn('status', ['pending', 'approved', 'paid'])->sum('amount');

        return [
            'totalEarnings'  => $gross - $fee,
            'reserved'       => $reserved,
            'platformFee'    => $fee,
            'netBalance'     => max(0, $gross - $fee - $reserved),
            'totalWithdrawn' => (float) (clone $requests)->whereIn('status', ['approved', 'paid'])->sum('amount'),
        ];
    }
}
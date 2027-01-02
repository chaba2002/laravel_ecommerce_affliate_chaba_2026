<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'vendor_price', 'product_id', 'quantity', 'price', 'total','chick_age_at_purchase','hatch_date', 'item_specifications',];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

        protected static function booted(): void
    {
        static::creating(function ($item) {
            $item->platform_rate = (float) (\App\Models\Setting::where('key', 'vendor_commission_rate')->value('value') ?? 10);
        });
    }
}
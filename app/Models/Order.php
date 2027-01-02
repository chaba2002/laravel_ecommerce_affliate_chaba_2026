<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'guest_name',
        'affiliate_id',
        'subtotal',
        'delivery_fee',
        'total',
        'commission_amount',
        'needs_shipping',
        'payment_method',
        'payment_status',
        'courier_id',
        'order_status',
        'shipping_address',
        'phone',
        'notes',
        'region',
        'district',
        'ward',
        'street',
        'address_notes',
    ];

    protected $casts = [
        'subtotal'          => 'decimal:2',
        'delivery_fee'      => 'decimal:2',
        'total'             => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'needs_shipping'    => 'boolean',
    ];

    public function user() // Buyer
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function affiliate()
    {
        return $this->belongsTo(User::class, 'affiliate_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function commissions()
    {
        return $this->hasMany(Commission::class);
    }

    public function getCustomerNameAttribute(): string
    {
        if ($this->user) {
            return $this->user->name;
        }

        if ($this->guest_name) {
            return $this->guest_name . ' (Guest)';
        }

        if ($this->notes && str_contains($this->notes, 'Customer:')) {
            preg_match('/Customer:\s*([^|]+)/', $this->notes, $matches);
            if (!empty($matches[1])) {
                return trim($matches[1]) . ' (Guest)';
            }
        }

        return 'Guest';
    }

    public function courier()
    {
        return $this->belongsTo(User::class, 'courier_id');
    }

    public function locations()
    {
        return $this->hasMany(DeliveryLocation::class);
    }

    public function hideVendorDetails(): static
{
    
    $own = 0;
    foreach ($this->items as $item) {
        if (!$item->product?->isVendorProduct()) {
            $own += $item->price * $item->quantity;
            continue;
        }
        $item->setRelation('product', (new Product)->forceFill([
            'name' => 'Mzigo wa Vendor', 'weight' => $item->product->formatted_weight,
        ]));
        $item->forceFill(['price' => 0, 'total' => 0, 'hatch_date' => null]);
    }

    return $this->forceFill(['subtotal' => $own, 'total' => $own + $this->delivery_fee]);
}

}

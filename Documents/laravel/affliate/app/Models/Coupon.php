<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code', 'discount_type', 'discount_value', 
        'expiry_date', 'is_active', 'max_uses', 'used_count'
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'is_active' => 'boolean'
    ];

    public function isValid()
    {
        return $this->is_active && $this->expiry_date >= now();
    }
}
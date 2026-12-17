<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryLocation extends Model
{
    protected $fillable = ['order_id', 'lat', 'lng', 'note'];

    protected $casts = [
        'lat' => 'float',
        'lng' => 'float',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
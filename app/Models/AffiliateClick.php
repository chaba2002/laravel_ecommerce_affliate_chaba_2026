<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AffiliateClick extends Model
{
    use HasFactory;

     protected $fillable = [
        'affiliate_id',
        'ip_address',
        'user_agent',
        'referrer_url',
        'clicked_at',
        'converted',
        'order_id'
    ];

    protected $casts = [
        'clicked_at' => 'datetime',
        'converted'  => 'boolean',
    ];

    public function affiliate()
    {
        return $this->belongsTo(User::class, 'affiliate_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
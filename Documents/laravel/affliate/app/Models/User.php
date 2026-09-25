<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
protected $fillable = [
        'name', 'email', 'password', 'phone', 'referral_code',
        'referred_by', 'status', 'commission_balance', 
        'total_earned', 'avatar', 'address', 'region', 'district'
    ];

    protected $hidden = ['password', 'remember_token']; 

    // Relationships
    public function referredBy()
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    public function referrals()
    {
        return $this->hasMany(User::class, 'referred_by');
    }

    public function orders() // Orders kama buyer
    {
        return $this->hasMany(Order::class, 'user_id');
    }

    public function affiliateOrders() // Orders alizoleta kama affiliate
    {
        return $this->hasMany(Order::class, 'affiliate_id');
    }

    public function affiliateClicks()
    {
        return $this->hasMany(AffiliateClick::class, 'affiliate_id');
    }

    public function commissions()
    {
        return $this->hasMany(Commission::class, 'affiliate_id');
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class, 'affiliate_id');
    }

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function cart()
    {
        return $this->hasOne(Cart::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'user_id');
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */


    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}

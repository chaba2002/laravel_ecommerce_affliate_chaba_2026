<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['user_id','session_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class); 
    }

    public function syncPrices(): void
{
    $this->loadMissing('items.product.owner');

    foreach ($this->items as $item) {
        if (!$item->product) {
            continue;
        }

        $item->price = $item->product->final_price;

        if ($item->isDirty('price')) {
            $item->save();
        }
    }
}
}
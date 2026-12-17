<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'name_en',
        'name_sw',
        'slug', 
        'image', 
        'description',
        'description_sw',
        'description_en', 
        'extra_shipping_cost',
        'min_qty_for_extra_cost',
        'discount_qty_threshold',
        'free_delivery_qty',
        'discount_percentage',
        'status'
    ];

    protected $appends = ['display_name', 'display_description'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function getDisplayNameAttribute()
    {
        $locale = app()->getLocale();

        if ($locale === 'en' && !empty($this->name_en)) {
            return $this->name_en;
        }

        return $this->name_sw ?? $this->name ?? '';
    }

    public function getDisplayDescriptionAttribute()
    {
        $locale = app()->getLocale();

        if ($locale === 'en' && !empty($this->description_en)) {
            return $this->description_en;
        }

        return $this->description_sw ?? $this->description ?? '';
    }
}
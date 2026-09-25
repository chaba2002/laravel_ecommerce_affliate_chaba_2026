<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'user_id',
        'parent_id', // 🌟 Imeongezwa ili kuhifadhi kitambulisho cha bidhaa mama
        'name',
        'name_en',
        'name_sw',
        'slug',
        'description',
        'description_sw',
        'description_en',
        'price',
        'discount_price',
        'stock',
        'sku',
        'unit',
        'is_active',
        'hatch_date',
        'chick_age_days',
        'average_weight',
        'featured'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'is_active' => 'boolean',
        'featured' => 'boolean',
        'hatch_date' => 'date',
        'chick_age_days' => 'integer',
        'average_weight' => 'decimal:2'
    ];

    protected $appends = ['display_name', 'display_description'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // 🌟 Mahusiano ya Bidhaa Mama na Watoto (Batches / Umri Tofauti)
    public function parent()
    {
        return $this->belongsTo(Product::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Product::class, 'parent_id');
    }

    // Accessor ya Jina kulingana na Lugha
    public function getDisplayNameAttribute()
    {
        $locale = app()->getLocale();
        if ($locale === 'en' && !empty($this->attributes['name_en'])) {
            return $this->attributes['name_en'];
        }
        return $this->attributes['name'] ?? '';
    }

    // Accessor ya Maelezo kulingana na Lugha
    public function getDisplayDescriptionAttribute()
    {
        $locale = app()->getLocale();
        if ($locale === 'en' && !empty($this->attributes['description_en'])) {
            return $this->attributes['description_en'];
        }
        return $this->attributes['description'] ?? '';
    }

    public function vendor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
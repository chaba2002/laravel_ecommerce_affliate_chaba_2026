<?php

namespace App\Models;
use Illuminate\Support\Facades\Storage;
use App\Models\Setting;
use App\Models\ProductImage;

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
        'product_attributes',
        'stock',
        'sku',
        'unit',
        'is_active',
        'hatch_date',
        'chick_age_days',
        'average_weight',
        'free_delivery',
        'video',
        'featured'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'is_active' => 'boolean',
        'featured' => 'boolean',
        'hatch_date' => 'date',
        'chick_age_days' => 'integer',
        'free_delivery' => 'boolean'
    ];

    protected $appends = ['display_name', 'display_description', 'video_url'];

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

        public function getVideoUrlAttribute()
    {
        return $this->video ? \Storage::disk('public')->url($this->video) : null;
    }
    protected static function booted()
{
    static::saved(function () {
        try {
            \Illuminate\Support\Facades\Http::withToken(config('services.portfolio.token'))
                ->timeout(3)
                ->post('https://portfolio.rodepoultry.co.tz/api/webhooks/store-refresh');
        } catch (\Throwable $e) {
            report($e);
        }
    });
}
    public function getFormattedWeightAttribute(): ?string
{
    $raw = trim((string) $this->average_weight);
    if ($raw === '') {
        return null;
    }

    // Toa namba na kipimo (kama kipo): "45g", "1.5 kg", "0,045", "45 gram"
    if (!preg_match('/(\d+(?:[.,]\d+)?)\s*([a-zA-Z]*)/', $raw, $m)) {
        return $raw; // si namba, iache kama ilivyo
    }

    $num  = (float) str_replace(',', '.', $m[1]);
    $unit = strtolower($m[2]);

    if (in_array($unit, ['g', 'gm', 'gms', 'gram', 'grams', 'gramu'])) {
        $grams = $num;
    } elseif (in_array($unit, ['kg', 'kilo', 'kilogram', 'kgs'])) {
        $grams = $num * 1000;
    } else {
        // Hakuna kipimo: 20 au zaidi = gram (mf. 45), chini ya 20 = kg (mf. 1.5)
        $grams = $num >= 20 ? $num : $num * 1000;
    }

    $trim = fn ($v, $d) => rtrim(rtrim(number_format($v, $d, '.', ''), '0'), '.');

    return $grams < 1000
        ? $trim($grams, 1) . ' g'
        : $trim($grams / 1000, 2) . ' kg';
}

         public function owner()
    { 
        return $this->belongsTo(User::class, 'user_id');
    }

        public function isVendorProduct(): bool 
    { 
    return (bool) $this->owner?->hasRole('vendor'); 
    }

        public function getBasePriceAttribute(): float
    {
        $discount = (float) $this->discount_price;

        return $discount > 0 && $discount < (float) $this->price ? $discount : (float) $this->price;
    }

        public function withMarkup(float $amount): float
    {
        if (!$this->isVendorProduct()) {
            return $amount;
        }

        $markup = (float) (Setting::where('key', 'vendor_markup_rate')->value('value') ?? 10);

        return round($amount * (1 + $markup / 100));
    }

        public function getFinalPriceAttribute(): float
    {
        return $this->withMarkup($this->base_price);
    }

    // Bei ya kabla ya punguzo (ile inayokatwa mstari)
        public function getOriginalFinalPriceAttribute(): float
    {
        return $this->withMarkup((float) $this->price);
    }

}
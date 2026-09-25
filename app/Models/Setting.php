<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    protected $casts = [
        'value' => 'array', // Inabadilisha JSON kwenda Array kiatomati
    ];

    public static function getVal(string $key, $default = '')
    {
        $setting = self::where('key', $key)->first();
        if (!$setting) {
            return $default;
        }

        $value = $setting->value;

        // Kama ni JSON (Lugha mbili)
        $decoded = json_decode($value, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $locale = app()->getLocale(); // 'sw' au 'en'
            return $decoded[$locale] ?? $decoded['sw'] ?? $decoded['en'] ?? $default;
        }

        return $value ?? $default;
    }
}
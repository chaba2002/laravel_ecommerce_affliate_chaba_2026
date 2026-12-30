<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settingsRaw = Setting::all()->pluck('value', 'key')->toArray();
        
        $settings = [];
        foreach ($settingsRaw as $key => $val) {
            $decoded = json_decode($val, true);
            $settings[$key] = (json_last_error() === JSON_ERROR_NONE) ? $decoded : $val;
        }

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            // Input za Lugha Mbili (Array)
            'site_name'            => 'required|array',
            'site_name.sw'         => 'required|string|max:100',
            'site_name.en'         => 'nullable|string|max:100',
            
            'site_description'     => 'nullable|array',
            'site_description.sw'  => 'nullable|string|max:500',
            'site_description.en'  => 'nullable|string|max:500',

            'hero_title'          => 'nullable|array',
            'hero_subtitle'       => 'nullable|array',
            'hero_btn_label'      => 'nullable|array',
            'featured_title'      => 'nullable|array',
            'latest_title'        => 'nullable|array',

            // Input za Kawaida (Ondoa shipping_percentage)
            'site_email'           => 'required|email',
            'site_phone'           => 'nullable|string|max:20',
            'site_address'         => 'nullable|string|max:255',
            'currency'             => 'nullable|string|max:10',
            'commission_rate'      => 'nullable|numeric|min:0|max:100',
            'min_withdrawal'       => 'required|numeric|min:0',
            'withdrawal_fee'       => 'nullable|numeric|min:0',
            'withdrawal_methods.*' => 'nullable|in:mpesa,tigopesa,airtelmoney,halopesa',
            'payment_methods'   => 'required|array|min:1',
            'payment_methods.*' => 'in:Mpesa,Tigo,Airtel,Halopesa',
            'vendor_commission_rate' => 'nullable|numeric|min:0|max:100',

            // Colors
            'hero_color_from'      => 'nullable|string|max:20',
            'hero_color_to'        => 'nullable|string|max:20',
            'hero_btn_bg'          => 'nullable|string|max:20',
            'hero_btn_text'        => 'nullable|string|max:20',

            // Social Links
            'facebook_url'         => 'nullable|url',
            'instagram_url'        => 'nullable|url',
            'youtube_url'          => 'nullable|url',
            'tiktok_url'           => 'nullable|url',
            'whatsapp_number'      => 'nullable|string|max:20',
            'nav_bg'              => 'nullable|string|max:20',
            'nav_link_bg'         => 'nullable|string|max:20',
            'nav_link_text'       => 'nullable|string|max:20',
            'nav_link_hover_bg'   => 'nullable|string|max:20',
            'nav_link_hover_text' => 'nullable|string|max:20',
            'logo_ring_color'     => 'nullable|string|max:20',

            // Files
            'logo'                 => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'favicon'              => 'nullable|image|mimes:png,ico,jpeg,jpg,webp|max:512',
        ]);

        DB::transaction(function () use ($request) {

            if ($request->hasFile('logo')) {
                $this->replaceUploadedFile($request, 'logo');
            }

            if ($request->hasFile('favicon')) {
                $this->replaceUploadedFile($request, 'favicon');
            }

            $fields = $request->except(['_token', '_method', 'logo', 'favicon']);

            foreach ($fields as $key => $value) {
                $formattedValue = is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value;

                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $formattedValue]
                );
            }
        });

        return redirect()->back()->with('success', 'Settings zimesasishwa vizuri!');
    }

    private function replaceUploadedFile(Request $request, string $key): void
    {
        $existingSetting = Setting::where('key', $key)->first();
        $oldPath = $existingSetting?->value;

        if (is_string($oldPath) && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        $newPath = $request->file($key)->store('settings', 'public');

        Setting::updateOrCreate(['key' => $key], ['value' => $newPath]);
    }
}
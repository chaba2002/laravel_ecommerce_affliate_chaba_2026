<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $vendor = auth()->user();
        return view('vendor.profile.edit', compact('vendor'));
    }

    public function update(Request $request)
    {
        $vendor = auth()->user();

        $request->validate([
            'store_name' => 'required|string|max:255',
            'store_description' => 'nullable|string',
            'phone' => 'required|string|max:20',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
        ]);

        // Kama ameweka logo mpya
        if ($request->hasFile('logo')) {
            // Futa ya zamani kama ipo...
            $logoPath = $request->file('logo')->store('stores/logos', 'public');
            $vendor->logo = $logoPath;
        }

        // Kama ameweka banner mpya
        if ($request->hasFile('banner')) {
            $bannerPath = $request->file('banner')->store('stores/banners', 'public');
            $vendor->banner = $bannerPath;
        }

        $vendor->store_name = $request->store_name;
        $vendor->store_description = $request->store_description;
        $vendor->phone = $request->phone;
        $vendor->save();

        return redirect()->back()->with('success', 'Taarifa za duka zimebadilishwa kikamilifu!');
    }
}
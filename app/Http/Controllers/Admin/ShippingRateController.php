<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingRate;
use App\Models\Setting;
use Illuminate\Http\Request;

class ShippingRateController extends Controller
{
    private function getTanzaniaRegions()
    {
        return [
            'Arusha', 'Dar es Salaam', 'Dodoma', 'Geita', 'Iringa', 'Kagera', 
            'Katavi', 'Kigoma', 'Kilimanjaro', 'Lindi', 'Manyara', 'Mara', 
            'Mbeya', 'Morogoro', 'Mtwara', 'Mwanza', 'Njombe', 'Pwani', 
            'Rukwa', 'Ruvuma', 'Shinyanga', 'Simiyu', 'Singida', 'Songwe', 
            'Tabora', 'Tanga', 'Kaskazini Pemba', 'Kusini Pemba', 
            'Kaskazini Unguja', 'Kusini Unguja', 'Mjini Magharibi'
        ];
    }

    public function index()
    {
        $rates = ShippingRate::orderBy('from_region')->orderBy('to_region')->paginate(15);
        $regions = $this->getTanzaniaRegions();
        $freeMinAmount = Setting::where('key', 'free_delivery_min_amount')->value('value') ?? 0;
        $freeMinQty    = Setting::where('key', 'free_delivery_min_qty')->value('value') ?? 0;

        return view('admin.shipping_rates.index', compact('rates', 'regions', 'freeMinAmount', 'freeMinQty'));

    }

    public function updateFreeDelivery(Request $request)
{
    $request->validate([
        'free_delivery_min_amount' => 'nullable|numeric|min:0',
        'free_delivery_min_qty'    => 'nullable|integer|min:0',
    ]);

    foreach (['free_delivery_min_amount', 'free_delivery_min_qty'] as $key) {
        Setting::updateOrCreate(['key' => $key], ['value' => $request->input($key) ?: 0]);
    }

    return redirect()->back()->with('success', 'Sheria za delivery ya bure zimehifadhiwa!');
}
    public function store(Request $request)
    {
        $request->validate([
            'from_region' => 'required|string|max:100',
            'to_region'   => 'required|string|max:100',
            'cost'        => 'required|numeric|min:0',
        ]);

        ShippingRate::updateOrCreate(
            [
                'from_region' => $request->from_region,
                'to_region'   => $request->to_region,
            ],
            [
                'cost' => $request->cost,
            ]
        );

        return redirect()->back()->with('success', 'Gharama ya usafiri wa mkoa imehifadhiwa kikamilifu!');
    }

    public function update(Request $request, ShippingRate $shippingRate)
    {
        $request->validate([
            'cost' => 'required|numeric|min:0',
        ]);

        $shippingRate->update([
            'cost' => $request->cost,
        ]);

        return redirect()->back()->with('success', 'Gharama imesasishwa!');
    }

    public function destroy(ShippingRate $shippingRate)
    {
        $shippingRate->delete();
        return redirect()->back()->with('success', 'Route imefutwa!');
    }
}
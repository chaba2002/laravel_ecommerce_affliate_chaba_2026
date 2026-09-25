<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = auth()->user()->addresses()->get();
        return view('addresses.index', compact('addresses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'region' => 'required|string',
            'district' => 'required|string',
            'ward' => 'required|string',
            'street' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $address = auth()->user()->addresses()->create($request->all());

        // Set as default if first address
        if (auth()->user()->addresses()->count() === 1) {
            $address->update(['is_default' => true]);
        }

        return redirect()->back()->with('success', 'Anwani imeongezwa!');
    }

    public function setDefault(Address $address)
    {
        if ($address->user_id !== auth()->id()) {
            abort(403);
        }

        auth()->user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return redirect()->back()->with('success', 'Anwani kuu imebadilishwa!');
    }

    public function destroy(Address $address)
    {
        if ($address->user_id !== auth()->id()) {
            abort(403);
        }

        $address->delete();
        return redirect()->back()->with('success', 'Anwani imefutwa!');
    }
}
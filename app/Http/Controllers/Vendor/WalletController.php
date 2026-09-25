<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    // Kuonyesha ukurasa wa pochi na historia ya malipo
    public function index()
    {
        $vendorId = auth()->id();

        // Tunachukua mapato TU kwa oda ambazo order_status yake ni 'delivered' (mzigo umefika kwa mteja)
        $totalEarnings = OrderItem::whereHas('product', function($query) use ($vendorId) {
            $query->where('user_id', $vendorId);
        })->whereHas('order', function($query) {
            $query->where('order_status', 'delivered'); // Hapa ndipo uthibitisho wa Admin unaposomwa
        })->sum(DB::raw('price * quantity'));

        // Mfano wa makato ya mfumo (Platform Commission - 10%)
        $platformFee = $totalEarnings * 0.10;

        // Pesa halisi ya vendor (Net Balance)
        $netBalance = $totalEarnings - $platformFee;

        // Historia ya malipo aliyowahi kuomba (Withdrawal History)
        $withdrawals = Withdrawal::where('user_id', $vendorId)->latest()->paginate(10);

        return view('vendor.wallet.index', compact('totalEarnings', 'platformFee', 'netBalance', 'withdrawals'));
    }

    // Kitendo cha vendor kuomba kutoa pesa (Request Payout)
    public function requestPayout(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:5000', 
            'phone_or_bank' => 'required|string',  
        ]);

        // Unaweza pia kuongeza hapa uhakiki kwamba kiasi anachotaka kutoa hakizidi salio lake halisi ($netBalance)

        Withdrawal::create([
            'user_id' => auth()->id(),
            'amount' => $request->amount,
            'destination' => $request->phone_or_bank,
            'status' => 'Pending', // Inasubiri idhini ya Admin
        ]);

        return redirect()->back()->with('success', 'Ombi lako la kutوحةoapesa limetumwa kwa Admin kwa mafanikio!');
    }
}
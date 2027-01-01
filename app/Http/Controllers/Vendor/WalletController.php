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
        $withdrawals = Withdrawal::where('user_id', auth()->id())->whereNull('affiliate_id')->latest()->paginate(10);

        //return view('vendor.wallet.index', compact('totalEarnings', 'platformFee', 'netBalance', 'withdrawals'));
        return view('vendor.wallet.index', \App\Services\VendorBalance::summary(auth()->id())
    + compact('withdrawals')
    + ['minWithdrawal' => $this->minWithdrawal()]);
    }

    // Kitendo cha vendor kuomba kutoa pesa (Request Payout)
  public function requestPayout(Request $request)
{
    $request->validate([
        'amount' => 'required|numeric|min:' . $this->minWithdrawal(),
        'method'        => 'required|in:Mpesa,Tigo,Airtel,Halopesa',
        'phone_or_bank' => ['required', 'regex:/^(?:\+?255|0)[67]\d{8}$/'],
    ]);

    $ok = DB::transaction(function () use ($request) {
        $user = \App\Models\User::lockForUpdate()->find(auth()->id());

        if ($request->amount > \App\Services\VendorBalance::summary($user->id)['netBalance']) {
            return false;
        }

        (new Withdrawal)->forceFill([
            'user_id' => $user->id,
             'amount' => $request->amount, 
             'method' => $request->method === null ? 'manual' : $request->input('method'),
            'account_number' => $request->phone_or_bank,
             'account_name' => $user->name,
            'status' => 'pending',
        ])->save();

        return true;
    });

    return back()->with($ok ? 'success' : 'error', $ok ? 'Ombi limetumwa kwa Admin.' : 'Salio halitoshi.');
}

    private function minWithdrawal(): float
{
    return max(1, (float) (\App\Models\Setting::where('key', 'min_withdrawal')->value('value') ?? 500));
}

}
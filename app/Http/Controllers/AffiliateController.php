<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Product;

class AffiliateController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        $totalReferrals = $user->referrals()->count();
        $totalSales = $user->affiliateOrders()->count();
        $totalCommission = $user->commissions()->sum('amount');
        $pendingCommission = $user->commissions()
                                ->where('status', 'pending')
                                ->sum('amount');
       $paidCommission = $user->commissions()
                            ->whereIn('status', ['approved', 'paid'])
                            ->sum('amount');

        $recentCommissions = $user->commissions()
                                ->with('order.user')
                                ->latest()
                                ->limit(5)
                                ->get();

        $recentReferrals = $user->referrals()
                                ->latest()
                                ->limit(5)
                                ->get();

        $totalReferralClicks = $user->affiliateClicks()->count();

        $referralLink = $this->getReferralLink();

        return view('affiliate.dashboard', compact(
            'totalReferrals',
            'totalSales',
            'totalCommission',
            'pendingCommission',
            'paidCommission',
            'recentCommissions',
            'recentReferrals',
            'totalReferralClicks',
            'referralLink'
        ));
    }

    public function generateLink()
    {
        $user = auth()->user();

        if (empty($user->referral_code)) {
            $user->referral_code = 'REF-' . strtoupper(Str::random(8));
            $user->save();
        }

        $referralLink = url('/?ref=' . $user->referral_code);

        return view('affiliate.link', compact('referralLink'));
    }
    
    public function products(Request $request)
    {
        $user = auth()->user();

        // Hakikisha ana referral_code
        if (empty($user->referral_code)) {
            $user->referral_code = 'REF-' . strtoupper(Str::random(8));
            $user->save();
        }

        // Pata bidhaa pamoja na search filter kama ipo
        $query = Product::where('is_active', true);

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->latest()->paginate(12);
        $referralCode = $user->referral_code;

        return view('affiliate.products', compact('products', 'referralCode'));
}

    private function getReferralLink()
    {
        $user = auth()->user();
        if (empty($user->referral_code)) {
            $user->referral_code = 'REF-' . strtoupper(Str::random(8));
            $user->save();
        }
        return url('/?ref=' . $user->referral_code);
    }
}

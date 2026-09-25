<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ReferralController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $referrals = $user->referrals()
                        ->withCount('affiliateOrders')
                        ->latest()
                        ->paginate(15);

        return view('affiliate.referrals.index', compact('referrals'));
    }

    public function stats()
    {
        $user = auth()->user();

        $topReferrals = User::where('referred_by', $user->id)
                            ->withCount('affiliateOrders')
                            ->orderBy('affiliate_orders_count', 'desc')
                            ->limit(10)
                            ->get();

        return view('affiliate.referrals.stats', compact('topReferrals'));
    }
}
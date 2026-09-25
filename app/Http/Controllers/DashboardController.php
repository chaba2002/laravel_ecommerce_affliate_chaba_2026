<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Admin Dashboard
        if ($user->hasRole('admin')) {
            return $this->adminDashboard();
        }

        // Affiliate Dashboard
        if ($user->hasRole('affiliate')) {
            return $this->affiliateDashboard();
        }

        // Default Customer Dashboard (hata kama ana role 'customer' au hana role maalum)
        return $this->customerDashboard();
    }

    private function adminDashboard()
    {
        $totalOrders = Order::count();
        $totalSales = Order::where('payment_status', 'paid')->sum('total');
        $pendingOrders = Order::where('order_status', 'pending')->count();
        $totalUsers = \App\Models\User::count();
        $totalProducts = Product::count();

        $recentOrders = Order::with(['user', 'affiliate'])
                            ->latest()
                            ->limit(5)
                            ->get();

        return view('admin.dashboard.index', compact(
            'totalOrders', 
            'totalSales', 
            'pendingOrders', 
            'totalUsers', 
            'totalProducts',
            'recentOrders'
        ));
    }

    private function affiliateDashboard()
    {
        $user = auth()->user();

        $totalReferrals = $user->referrals()->count();
        $totalSales = $user->affiliateOrders()->count();
        $totalCommission = $user->commissions()->sum('amount');
        $pendingCommission = $user->commissions()
                                ->where('status', 'pending')
                                ->sum('amount');
        $paidCommission = $user->commissions()
                            ->where('status', 'paid')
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
        $referralLink = $this->getReferralLink($user);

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

    private function customerDashboard()
    {
        $user = auth()->user();

        $recentOrders = $user->orders()
                            ->with('items.product')
                            ->latest()
                            ->limit(5)
                            ->get();

        $totalOrders = $user->orders()->count();

        return view('customer.dashboard', compact('recentOrders', 'totalOrders'));
    }

    private function getReferralLink($user)
    {
        if (empty($user->referral_code)) {
            $user->forceFill(['referral_code' => 'REF-' . strtoupper(Str::random(8))])->save();
        }

        return url('/?ref=' . $user->referral_code);
    }
}

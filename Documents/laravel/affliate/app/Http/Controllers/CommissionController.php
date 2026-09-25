<?php

namespace App\Http\Controllers;

use App\Models\Commission;
use Illuminate\Http\Request;

class CommissionController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $commissions = $user->commissions()
                            ->with('order.user')
                            ->latest()
                            ->paginate(15);

        return view('affiliate.commissions', compact('commissions'));
    }

    // Admin Only - View All Commissions
    public function adminIndex()
    {
        $commissions = Commission::with(['affiliate', 'order.user'])
                                ->latest()
                                ->paginate(20);

        return view('admin.commissions.index', compact('commissions'));
    }

    // Admin - Approve Commission
    public function approve(Commission $commission)
    {
        $commission->update([
            'status' => 'approved',
        ]);

        return redirect()->back()->with('success', 'Commission imeidhinishwa!');
    }
}
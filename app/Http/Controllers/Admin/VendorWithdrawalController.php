<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use App\Services\ClickPesaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class VendorWithdrawalController extends Controller
{
    // Admin anaona maombi ya kutoa pesa ya Vendors pekee (yenye user_id na sio affiliate)
    public function index()
    {
        $withdrawals = Withdrawal::with('user')
            ->whereNull('affiliate_id')->whereNotNull('user_id')
            ->latest()->paginate(15);

        return view('admin.vendors.withdrawals', compact('withdrawals'));
    }

        public function approve(Withdrawal $withdrawal)
    {
        abort_if($withdrawal->affiliate_id, 404);

        $updated = Withdrawal::whereKey($withdrawal->id)->where('status', 'pending')->update([
            'status'       => 'approved',
            'processed_by' => auth()->id(),
            'processed_at' => now(),
        ]);

        return back()->with($updated ? 'success' : 'error',
            $updated ? 'Ombi limeidhinishwa.' : 'Ombi hili limeshashughulikiwa.');
    }
}
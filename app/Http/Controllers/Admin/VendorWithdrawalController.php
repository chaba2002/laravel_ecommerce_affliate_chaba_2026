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
        // Tunachuja kupata tu zile zilizowekwa na Vendors halisi (user_id haijajaa sifuri na sio null)
        $withdrawals = Withdrawal::with('user')
            ->whereNotNull('user_id')
            ->where('user_id', '!=', 0)
            ->latest()
            ->paginate(15);

        return view('admin.vendors.withdrawals', compact('withdrawals'));
    }

    // Admin anaidhinisha na kutuma pesa kwa Vendor
    public function approve(Withdrawal $withdrawal, ClickPesaService $clickPesa)
    {
        if ($withdrawal->status !== 'Pending' && $withdrawal->status !== 'pending') {
            return redirect()->back()->with('error', 'Ombi hili limeshashughulikiwa tayari!');
        }

        try {
            $withdrawal->update([
                'status' => 'Approved',
                'processed_by' => auth()->id(),
                'processed_at' => now(),
            ]);

            return redirect()->back()->with('success', 'Ombi la malipo la vendor limeidhinishwa mafanikio!');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Hitilafu: ' . $e->getMessage());
        }
    }
}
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

    public function pay(Withdrawal $withdrawal, ClickPesaService $clickPesa)
    {
        $method = ['Mpesa' => 'mpesa', 'Tigo' => 'mix', 'Airtel' => 'airtel', 'Halopesa' => 'halotel'][$withdrawal->method] ?? null;
        $phone = $this->normalizePhone((string) $withdrawal->account_number);

        if (!$method || !$phone) {
            return back()->with('error', 'Mtandao au namba si sahihi. Kataa ombi hili.');
        }

        // Funga ombi kwanza, ili kubonyeza mara mbili kusitume mara mbili
        if (!$this->move($withdrawal, ['pending'], 'approved', 'HAKIKI: limetumwa ClickPesa')) {
            return back()->with('error', 'Ombi hili limeshashughulikiwa.');
        }

        try {
            $result = app()->environment('local')
                ? ['success' => true]
                : $clickPesa->payout([
                    'phone'        => $phone,
                    'amount'       => (float) $withdrawal->amount,
                    'method'       => $method,
                    'reference_id' => 'VWD' . $withdrawal->id,
                ]);
        } catch (\Throwable $e) {
            $result = ['success' => false, 'message' => $e->getMessage()];
        }

        if (($result['success'] ?? false) === true) {
            $this->move($withdrawal, ['approved'], 'paid', 'ClickPesa: VWD' . $withdrawal->id);

            return back()->with('success', 'Malipo yametumwa.');
        }

        $message = 'HAKIKI: ' . ($result['message'] ?? 'jibu halieleweki');
        $this->move($withdrawal, ['approved'], 'approved', $message);

        return back()->with('error', $message . '. Angalia dashboard ya ClickPesa kwanza.');
    }

// Admin amelipa kwa mkono, au amethibitisha malipo ClickPesa
    public function approve(Withdrawal $withdrawal)
    {
        return $this->result($this->move($withdrawal, ['pending', 'approved'], 'paid', 'Imethibitishwa na admin'));
    }

    public function reject(Request $request, Withdrawal $withdrawal)
    {
        $data = $request->validate(['reason' => 'required|string|max:255']);

        return $this->result($this->move($withdrawal, ['pending'], 'rejected', $data['reason']));
    }

    // Tumia tu ukihakikisha ClickPesa HAIKUTUMA pesa
    public function revert(Withdrawal $withdrawal)
    {
        abort_unless(str_starts_with((string) $withdrawal->notes, 'HAKIKI'), 404);

        return $this->result($this->move($withdrawal, ['approved'], 'pending', null));
    }

    private function move(Withdrawal $withdrawal, array $from, string $to, ?string $notes): bool
    {
        return (bool) Withdrawal::whereKey($withdrawal->id)
            ->whereNull('affiliate_id')
            ->whereIn('status', $from)
            ->update([
                'status' => $to, 'notes' => $notes, 'updated_at' => now(),
                'processed_by' => auth()->id(), 'processed_at' => now(),
            ]);
    }

    private function result(bool $ok)
    {
        return back()->with($ok ? 'success' : 'error', $ok ? 'Ombi limesasishwa.' : 'Ombi hili limeshashughulikiwa.');
    }
}
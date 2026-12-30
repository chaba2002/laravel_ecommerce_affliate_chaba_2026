<?php

namespace App\Http\Controllers;

use App\Models\Withdrawal;
use App\Models\Commission;
use App\Models\Setting;
use App\Services\ClickPesaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WithdrawalController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Pata min_withdrawal kutoka settings (Defaults to 10000 ikiwa haijawekwa)
        $minWithdrawal = Setting::where('key', 'min_withdrawal')->value('value') ?? 10000;

        $withdrawals = Withdrawal::where('affiliate_id', $user->id)->latest()->paginate(10);
        $totalEarned = Commission::where('affiliate_id', $user->id)->where('status', 'approved')->sum('amount');
        $totalWithdrawnOrPending = Withdrawal::where('affiliate_id', $user->id)->whereIn('status', ['pending', 'approved'])->sum('amount');
        $availableBalance = max(0, $totalEarned - $totalWithdrawnOrPending);
        $pendingWithdrawals = Withdrawal::where('affiliate_id', $user->id)->where('status', 'pending')->sum('amount');
        $totalWithdrawn = Withdrawal::where('affiliate_id', $user->id)->where('status', 'approved')->sum('amount');
        $enabledMethods = $this->enabledMethods();

        return view('affiliate.withdrawals', compact(
            'withdrawals',
            'availableBalance',
            'enabledMethods',
            'pendingWithdrawals',
            'totalWithdrawn',
            'minWithdrawal'
        ));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $enabled = $this->enabledMethods();

        if (empty($enabled)) {
            return back()->with('error', 'Utoaji wa pesa umesimamishwa kwa sasa.');
        }

        $minWithdrawal = Setting::where('key', 'min_withdrawal')->value('value') ?? 10000;

        // 1. Validations za viwango na fomu
        $request->validate([
            'amount'         => "required|numeric|min:{$minWithdrawal}",
            'method'         => 'required|in:' . implode(',', $enabled),
            'account_number' => 'required|string|max:50',
            'account_name'   => 'required|string|max:255',
        ], [
            'amount.min'      => 'Kiwango cha chini kabisa kutoa ni Tsh ' . number_format($minWithdrawal) . '.',
            'method.required' => 'Tafadhali chagua njia ya malipo.',
            'method.in'       => 'Njia hii haipatikani kwa sasa.',
        ]);

        // 2. Hesabu upya salio lililopo kulinda usalama wa database (Server-side validation)
        $totalEarned = Commission::where('affiliate_id', $user->id)->where('status', 'approved')->sum('amount');
        $totalWithdrawnOrPending = Withdrawal::where('affiliate_id', $user->id)->whereIn('status', ['pending', 'approved'])->sum('amount');
        $availableBalance = max(0, $totalEarned - $totalWithdrawnOrPending);

        if ($request->amount > $availableBalance) {
            return redirect()->back()->with('error', 'Salio lako halitoshi kutoa Tsh ' . number_format($request->amount));
        }

        // 3. Tengeneza Ombi
        Withdrawal::create([
            'affiliate_id'   => $user->id,
            'amount'         => $request->amount,
            'method'         => strtolower($request->method),
            'account_number' => $request->account_number,
            'account_name'   => $request->account_name,
            'status'         => 'pending',
        ]);

        return redirect()->route('affiliate.withdrawals')
            ->with('success', 'Ombi lako la kutoa Tsh ' . number_format($request->amount) . ' limewasilishwa!');
    }

    // Admin - Angalia miamala yote ya utoaji ya mfumo mzima
    public function adminIndex()
    {
        $withdrawals = Withdrawal::with('affiliate')
            ->latest()
            ->whereNotNull('affiliate_id')
            ->paginate(15);

        return view('admin.withdrawals.index', compact('withdrawals'));
    }

    // Admin - Idhinisha Malipo (Approve) na Kutuma Pesa Kupitia ClickPesa API
    public function approve(Withdrawal $withdrawal, ClickPesaService $clickPesa)
    {
        if ($withdrawal->status !== 'pending') {
            return redirect()->back()->with('error', 'Ombi hili lilikwisha shughulikiwa tayari!');
        }

        try {
            Log::info("Admin Approval Initiated for Withdrawal ID: {$withdrawal->id}");

            // Tuma Payout kupitia ClickPesa API
            $payoutResult = $clickPesa->payout([
                'phone'        => $withdrawal->account_number,
                'amount'       => $withdrawal->amount,
                'method'       => $withdrawal->method,
                'reference_id' => 'WD' . $withdrawal->id,
            ]);

            Log::info("ClickPesa Payout Execution Result for WD#{$withdrawal->id}:", $payoutResult);

            // Kagua kwa usalama kama key ya 'success' ipo na ni true
            $isSuccess = isset($payoutResult['success']) && $payoutResult['success'] === true;

            if (!$isSuccess) {
                $errorMessage = $payoutResult['message'] ?? 'ClickPesa imekataa kuchakata muamala huu au majibu si sahihi.';
                return redirect()->back()->with('error', 'Imeshindikana kutuma pesa kupitia ClickPesa: ' . $errorMessage);
            }

            // Pata transaction ID / reference kutoka kwenye majibu ya ClickPesa
            $txnId = $payoutResult['transaction_id']
                ?? $payoutResult['data']['id']
                ?? $payoutResult['data']['orderReference']
                ?? 'N/A';

            // Update status ikiwa malipo yamefanikiwa
            $withdrawal->update([
                'status'       => 'approved',
                'processed_by' => auth()->id(),
                'processed_at' => now(),
                'notes'        => 'ClickPesa Ref: ' . $txnId,
            ]);

            return redirect()->back()->with('success', 'Utoaji wa pesa umeidhinishwa na kutumwa kiotomatiki kwenda ' . $withdrawal->account_number);
        } catch (\Throwable $e) {
            Log::error("Withdrawal Approval Error for ID {$withdrawal->id}: " . $e->getMessage());
            return redirect()->back()->with('error', 'Hitilafu wakati wa kutengeneza ombi la ClickPesa Payout: ' . $e->getMessage());
        }
    }

    public function adminShow(Withdrawal $withdrawal)
    {
        $withdrawal->load('affiliate');
        return view('admin.withdrawals.show', compact('withdrawal'));
    }

    private function enabledMethods(): array
    {
        $map = ['mpesa' => 'mpesa', 'tigopesa' => 'mix', 'airtelmoney' => 'airtel', 'halopesa' => 'halotel'];

        $raw = Setting::where('key', 'withdrawal_methods')->value('value');
        if (is_string($raw)) {
            $raw = json_decode($raw, true);
        }

        // Setting haijawahi kuwekwa: njia zote zinaruhusiwa
        $keys = is_array($raw) ? $raw : array_keys($map);

        return array_values(array_unique(array_filter(
            array_map(fn ($k) => $map[$k] ?? null, $keys)
        )));
    }
}

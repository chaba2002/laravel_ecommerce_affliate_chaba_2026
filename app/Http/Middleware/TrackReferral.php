<?php

namespace App\Http\Middleware;

use App\Models\AffiliateClick;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class TrackReferral
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->has('ref')) {
            $referralCode = $request->get('ref');
            $affiliate = User::where('referral_code', $referralCode)->first();

            if ($affiliate) {
                session([
                    'referral' => $referralCode,
                    'referral_affiliate_id' => $affiliate->id,
                ]);

                $this->trackClick($affiliate, $request);

                if (auth()->check() && auth()->id() !== $affiliate->id && ! auth()->user()->referred_by) {
                    auth()->user()->forceFill(['referred_by' => $affiliate->id])->save();
                }
            }
        }

        return $next($request);
    }

    private function trackClick(User $affiliate, Request $request)
    {
        AffiliateClick::create([
            'affiliate_id' => $affiliate->id,
            'ip_address'   => $request->ip(),
            'user_agent'   => $request->userAgent(),
            'referrer_url' => $request->header('referer'),
            'clicked_at'   => now(),
        ]);
    }
}

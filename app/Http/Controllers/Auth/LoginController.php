<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | Controller hii inahusika na kumtambua mtumiaji kwa Namba ya Simu AU Email.
    |
    */

    use AuthenticatesUsers;

    /**
     * Mahali pa kumuelekeza mtumiaji baada ya kuingia.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Unda instance mpya ya controller.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Tambua field inayotumiwa kuingia (phone au email).
     *
     * @return string
     */
    public function username()
    {
        $login = request()->input('login') ?? request()->input('email') ?? request()->input('phone');

        // Kama mtumiaji ameingiza format ya email, tumia 'email', aksio tumia 'phone'
        $fieldType = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        request()->merge([$fieldType => $login]);

        return $fieldType;
    }

    /**
     * Thibitisha fomu ya kuingia.
     */
    protected function validateLogin(Request $request)
    {
        $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ]);
    }

    /**
     * Kazi ya kufanya baada ya mtumiaji kufanikiwa kuingia.
     */
    protected function authenticated(Request $request, $user)
    {
        if ($user->referred_by || ! session('referral')) {
            return;
        }

        $affiliateId = session('referral_affiliate_id')
            ?: User::where('referral_code', session('referral'))->value('id');

        if ($affiliateId && $affiliateId !== $user->id) {
            $user->forceFill(['referred_by' => $affiliateId])->save();
        }
    }
}
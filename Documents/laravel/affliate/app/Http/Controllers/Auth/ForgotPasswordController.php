<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $input = trim($request->input('email_or_phone'));
        $isEmail = filter_var($input, FILTER_VALIDATE_EMAIL);

        if ($isEmail) {
            $request->merge(['email' => $input]);
            $request->validate(['email' => 'required|email|exists:users,email']);

            $status = Password::broker()->sendResetLink(
                $request->only('email')
            );

            return $status === Password::RESET_LINK_SENT
                ? back()->with('status', __($status))
                : back()->withErrors(['email_or_phone' => __($status)]);
        } else {
            // Kama ni Namba ya Simu
            $phone = preg_replace('/[^0-9]/', '', $input);
            $user = User::where('phone', $phone)->first();

            if (!$user) {
                return back()->withErrors(['email_or_phone' => 'Namba hii ya simu haijajisajiliwa.']);
            }

            // Kama mtumiaji ana email pia, mtumie reset link kwa email yake
            if ($user->email) {
                Password::broker()->sendResetLink(['email' => $user->email]);
                return back()->with('status', 'Kiungo cha kureset nywila kimetumwa kwenye barua pepe yako ('.$user->email.').');
            }

            // Kama ni mfumo wa SMS OTP tu:
            // $this->sendSmsOtp($user);
            return back()->withErrors(['email_or_phone' => 'Akaunti hii haina email. Tafadhali wasiliana na usaidizi au tumia email kureset.']);
        }
    }
}
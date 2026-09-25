<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = '/dashboard';

    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Rejesha data zilizosafishwa kabla au wakati wa Validation
     */
    protected function validator(array $data)
    {
        // 1. Tambua kama input ni email au phone
        $input = trim($data['email_or_phone'] ?? '');
        $isEmail = filter_var($input, FILTER_VALIDATE_EMAIL);

        // Subiri validation rules
        $rules = [
            'name'           => ['required', 'string', 'max:255'],
            'email_or_phone' => ['required', 'string', 'max:255'],
            'password'       => ['required', 'string', 'min:8', 'confirmed'],
        ];

        if ($isEmail) {
            $rules['email_or_phone'][] = 'email';
            $rules['email_or_phone'][] = 'unique:users,email';
        } else {
            // Kama ni simu, safisha iondoe alama zisizo namba
            $cleanPhone = preg_replace('/[^0-9]/', '', $input);
            $data['phone_check'] = $cleanPhone;

            // Hakikisha namba ya simu ipo unique kwenye column ya phone
            $rules['phone_check'] = ['required', 'string', 'min:9', 'max:15', 'unique:users,phone'];
        }

        $messages = [
            'email_or_phone.required' => 'Tafadhali weka namba ya simu au barua pepe.',
            'email_or_phone.unique'   => 'Barua pepe hii tayari imeshasajiliwa.',
            'phone_check.unique'      => 'Namba hii ya simu tayari imeshasajiliwa.',
            'phone_check.min'         => 'Namba ya simu siyo sahihi.',
        ];

        return Validator::make($data, $rules, $messages);
    }

    /**
     * Tengeneza user mpya kulingana na aina ya mawasiliano yaliyowekwa
     */
    protected function create(array $data)
    {
        $input = trim($data['email_or_phone']);
        $isEmail = filter_var($input, FILTER_VALIDATE_EMAIL);

        $email = $isEmail ? $input : null;
        $phone = !$isEmail ? preg_replace('/[^0-9]/', '', $input) : null;

        $affiliateId = $this->getReferralAffiliateId();

        $user = User::create([
            'name'        => $data['name'],
            'email'       => $email,
            'phone'       => $phone,
            'password'    => Hash::make($data['password']),
            'referred_by' => $affiliateId,
        ]);

        if (method_exists($user, 'assignRole')) {
            $user->assignRole('customer');
        }

        return $user;
    }

    private function getReferralAffiliateId()
    {
        if (session('referral_affiliate_id')) {
            return session('referral_affiliate_id');
        }

        if (! session('referral')) {
            return null;
        }

        return User::where('referral_code', session('referral'))->value('id');
    }
}
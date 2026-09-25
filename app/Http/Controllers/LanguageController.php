<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function switchLanguage($locale)
    {
        if (in_array($locale, ['sw', 'en'])) {
            Session::put('locale', $locale);
            App::setLocale($locale);
            session()->save(); // Inalazimisha session kuhifadhiwa kabla ya redirect
        }

        return redirect()->back();
    }
}
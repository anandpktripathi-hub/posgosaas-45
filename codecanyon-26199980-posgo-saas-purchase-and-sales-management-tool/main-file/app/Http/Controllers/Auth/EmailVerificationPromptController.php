<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Utility;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;

class EmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    public function __invoke(Request $request)
    {   
        $default_lang = Setting::where('created_by', '=','1')->where('name','=','default_language')->first();
        $lang = $default_lang['value'];
        \App::setLocale($lang);
        return $request->user()->hasVerifiedEmail()
                    ? redirect()->intended(RouteServiceProvider::HOME)
                    : view('auth.verify-email',compact('lang'));
    }

    public function showverifyform($lang = ''){
        if ($lang == '') {
            $settings = Utility::settings();
            $lang = $settings['default_language'];
        }
        dd($lang);
        \App::setLocale($lang);
        return view('auth.verify-email',compact('lang'));
    }
}

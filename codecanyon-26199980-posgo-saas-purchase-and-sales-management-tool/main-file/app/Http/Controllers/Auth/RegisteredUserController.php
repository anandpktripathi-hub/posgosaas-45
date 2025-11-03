<?php

namespace App\Http\Controllers\Auth;

use App\Events\VerifyReCaptchaToken;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\User;
use App\Models\Utility;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     *
     * @return \Illuminate\View\View
     */

    public function __construct()
    {
        $this->middleware('guest');
        $settings = Utility::settings();
        if ($settings['recaptcha_module'] == 'yes') {
            config(['captcha.secret'  => $settings['google_recaptcha_secret']]);
            config(['captcha.sitekey' => $settings['google_recaptcha_key']]);
        }
    }

    public function create()
    {

        $referralCode = $this->generateReferralCode();
        return view('auth.register', compact('referralCode'));
    }


    /**
     * Handle an incoming registration request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {

        $settings = Utility::settings();
        //ReCpatcha
        $validation = [];

        if (isset($settings['recaptcha_module']) && $settings['recaptcha_module'] == 'yes') {
            if ($settings['google_recaptcha_version'] == 'v2-checkbox') {
                $validation['g-recaptcha-response'] = 'required';
            } elseif ($settings['google_recaptcha_version'] == 'v3') {
                $result = event(new VerifyReCaptchaToken($request));

                if (!isset($result[0]['status']) || $result[0]['status'] != true) {
                    $key = 'g-recaptcha-response';
                    $request->merge([$key => null]); // Set the key to null

                    $validation['g-recaptcha-response'] = 'required';
                }
            } else {
                $validation = [];
            }
        } else {
            $validation = [];
        }
        $this->validate($request, $validation);

        // app/models/utility.php -> fetchsettings()
        //             'google_recaptcha_version' => '',

        if (isset($request->plan)) {
            try {
                $plan = \Illuminate\Support\Facades\Crypt::decrypt($request->plan);
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                $plan = 0;
            }
        }
        $default_lang = Setting::where('created_by', '=', '1')->where('name', '=', 'default_language')->first();

        $default_language = !empty($default_lang) ? $default_lang['value'] : env('DEFAULT_LANG') ?? '';

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            // 'referral_code' => 'nullable|string|exists:users,referral_code',
        ]);

        // $referralCode = $this->generateReferralCode();


        if (Utility::getValByName('email_verification') == "on") {
            // dd($request->refreference_code);
            $owner = User::create(
                [
                    'name' => $request['name'],
                    'email' => $request['email'],
                    'password' => $request['password'],
                    'parent_id' => 1,
                    'type' => 'Owner',
                    'plan_id' => 1,
                    'is_active' => 1,
                    'user_status' => 1,
                    'reference_code' => rand(100000, 999999),
                    // 'referring_company_referral_code' => $request->reference_code,
                    'referring_company_referral_code' => $request->ref_code,
                    'lang' => $default_language,
                ]
            );

            Auth::login($owner);
            try {
                Utility::getSMTPDetails(1);
                // event(new Registered($owner));
                $owner->sendEmailVerificationNotification();
                $owner->userDefaultDataRegister($owner->id);
                $owner->assignRole('Owner');
                // $r = Role::findByName('Owner');
                // $owner->userDefaultDataRegister();
                // $owner->assignRole($r);

            } catch (\Exception $e) {
                $owner->delete();
                return redirect()->back()->with('status', __('Email SMTP settings does not configure so please contact to your site admin.'));
            }

            $lang = $default_language;
            \App::setLocale($lang);
            return view('auth.verify-email', compact('lang'));
        } else {


            $owner = User::create(
                [
                    'name' => $request['name'],
                    'email' => $request['email'],
                    'email_verified_at' => date("H:i:s"),
                    'password' => $request['password'],
                    'parent_id' => 1,
                    'type' => 'Owner',
                    'plan_id' => 1,
                    'is_active' => 1,
                    'user_status' => 1,
                    'reference_code' => rand(100000, 999999),
                    // 'referring_company_referral_code' => $request->reference_code,
                    'referring_company_referral_code' => $request->ref_code,
                    'lang' => $default_language,
                ]
            );

            Auth::login($owner);

            try {
                $admin_user = User::where('type', 'Super Admin')->first();
                $uArr = [
                    'app_name'  => env('APP_NAME'),
                    'app_url' => env('APP_URL'),
                    'owner_name' => $request->name,
                    'owner_email' => $request->email,
                    'owner_password' => $request['password'],
                ];
                $resp = Utility::sendEmailTemplate('new_owner', [$owner->id => $owner->email], $uArr, $admin_user->id);
            } catch (\Exception $e) {

                $owner->delete();
                return redirect()->back()->with('status', __('Email SMTP settings does not configure so please contact to your site admin.'));
            }

            $owner->userDefaultDataRegister($owner->id);
            $owner->assignRole('Owner');
            if (isset($plan) && !empty($plan)) {
                return redirect()->route('stripe', \Illuminate\Support\Facades\Crypt::encrypt($plan));
            }
            return redirect(RouteServiceProvider::HOME);
        }
    }

    public function showRegistrationForm(Request $request,$lang = '',$ref = '')
    {
        if (empty($lang)) {
            if (isset(Utility::settings()['default_language']) && !empty(Utility::settings()['default_language'])) {
                $lang = Utility::getValByName('default_language');
            } else {
                $lang = env('DEFAULT_LANG') ?? 'en';
            }
        }
        $langList = Utility::langList();
        $lang = array_key_exists($lang, $langList) ? $lang : 'en';


        if (empty($lang)) {
            $lang = Utility::getValByName('default_language');
        }
        $plan = null;
        if ($request->value) {
            $plan = isset($request->value) ? $request->value : null;
        }

        \App::setLocale($lang);
        if (!empty($ref)) {
            $refCode = User::where('reference_code', '=', $ref)->first();
            if ($refCode->reference_code != $ref) {
                return redirect()->route('register');
            }
        }


        if (Utility::getValByName('disable_signup_button') == 'on') {
            return view('auth.register', compact('lang', 'ref', 'plan'));
        } else {
            return abort('404', 'Page not found');
        }
    }
}

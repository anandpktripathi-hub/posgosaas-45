<?php

namespace App\Http\Controllers\Auth;

use App\Events\VerifyReCaptchaToken;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Customer;
use App\Models\Plan;
use App\Models\User;
use App\Models\Vendor;
use App\Models\Utility;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     *
     * @param  \App\Http\Requests\Auth\LoginRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */

    public function __construct()
    {
        if (!file_exists(storage_path() . "/installed")) {
            header('location:install');
            die;
        }
        $settings = Utility::settings();
        if($settings['recaptcha_module'] == 'yes')
        {
            config(['captcha.secret'  => $settings['google_recaptcha_secret']]);
            config(['captcha.sitekey' => $settings['google_recaptcha_key']]);
        }
    }

    /*protected function authenticated(Request $request, $user)
    {
        if($user->delete_status == 1)
        {
            auth()->logout();
        }

        return redirect('/check');
    }*/

    public function store(LoginRequest $request)
    {

        $settings = Utility::settings();
        //ReCpatcha
        $validation = [];
        // dd($settings);
        if(isset($settings['recaptcha_module']) && $settings['recaptcha_module'] == 'yes')
        {
            // dd($settings['recaptcha_module']);
            if($settings['google_recaptcha_version'] == 'v2-checkbox'){
                // dd($settings['google_recaptcha_version']);
                $validation['g-recaptcha-response'] = 'required';
            }
            elseif($settings['google_recaptcha_version'] == 'v3')
            {
                $result = event(new VerifyReCaptchaToken($request));
                // dd($result);
                if (!isset($result[0]['status']) || $result[0]['status'] != true) {
                    $key = 'g-recaptcha-response';
                    $request->merge([$key => null]); // Set the key to null

                    $validation['g-recaptcha-response'] = 'required';
                }
            }else{
                $validation = [];
            }
        }else{
            $validation = [];
        }
        $this->validate($request, $validation);

        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        if ($user->user_status == 0) {
            auth()->logout();
            if ($user->user_status == 0) {
                Session::flash('message', 'Your Account has been Deactivated. Please contact your Administrator.!');
                Session::flash('alert-class', 'alert-danger');
                return redirect()->back();
            }
            Session::flash('message', 'Success message !');
            Session::flash('alert-class', 'alert-success');
            return redirect()->back();
        }

        if ($user->is_login_enable == 0) {
            auth()->logout();
            if ($user->is_login_enable == 0) {
                Session::flash('message', 'Your Account is disable from company.');
                Session::flash('alert-class', 'alert-danger');
                return redirect()->back();
            }
            Session::flash('message', 'Success message !');
            Session::flash('alert-class', 'alert-success');
            return redirect()->back();
        }
        if (\Auth::user()->isOwner()) {
            $plan = plan::find($user->plan_id);

            if ($plan) {
                if ($plan->duration != 'Unlimited') {
                    $datetime1 = $user->plan_expire_date;
                    $datetime2 = date('Y-m-d');

                    // dd($datetime1, $datetime2, $datetime1 < $datetime2);
                    if (!empty($datetime1) && $datetime1 < $datetime2) {
                        $user->assignplan(1);
                        return redirect()->intended(RouteServiceProvider::HOME)->with('error', __('Your plan expired limit is over, please upgrade your plan.'));
                    }
                }
            }
        }

        $email    = $request->has('email') ? $request->email : '';
        $password    = $request->has('password') ? $request->password : '';

        $user->last_login_at = date('Y-m-d H:i:s');
        $user->save();

        $user       = $user;

        if (Auth::attempt(['email' => $email, 'password' => $password, 'is_active' => 1, 'user_status' => 1])) {
            $user = User::where('id', '=', Auth::user()->getCreatedBy())->first();

            if ($user->isOwner()) {
                $free_plan = Plan::where('price', '=', '0.0')->first();

                // if ($user->plan_id != $free_plan->id) {
                //     if (date('Y-m-d') > $user->plan_expire_date) {
                //         // dd($user->plan_expire_date , date('Y-m-d'));
                //         $user->plan_id          = $free_plan->id;
                //         $user->plan_expire_date = null;
                //         // dd($user);
                //         $user->save();

                //         $users     = User::where('parent_id', '=', Auth::user()->getCreatedBy())->get();
                //         $customers = Customer::where('created_by', '=', Auth::user()->getCreatedBy())->get();
                //         $vendors   = Vendor::where('created_by', '=', Auth::user()->getCreatedBy())->get();

                //         $userCount = 0;
                //         foreach ($users as $user) {
                //             $userCount++;
                //             $user->is_active = $free_plan->max_users == -1 || $userCount <= $free_plan->max_users ? 1 : 0;
                //             $user->save();
                //         }

                //         $customerCount = 0;
                //         foreach ($customers as $customer) {
                //             $customerCount++;
                //             $customer->is_active = $free_plan->max_customers == -1 || $customerCount <= $free_plan->max_customers ? 1 : 0;
                //             $customer->save();
                //         }

                //         $vendorCount = 0;
                //         foreach ($vendors as $vendor) {
                //             $vendorCount++;
                //             $vendor->is_active = $free_plan->max_vendors == -1 || $vendorCount <= $free_plan->max_vendors ? 1 : 0;
                //             $vendor->save();
                //         }

                //         return redirect()->route('home')->with('error', 'Your plan expired limit is over, please upgrade your plan.');
                //     }
                // }
            }

            return redirect()->intended('/');
        } else {
            return redirect()->back()->with('error', __('Your Account has been Deactivated. Please contact your Administrator.'));
        }
        return redirect()->intended(RouteServiceProvider::HOME);
    }

    public function showLoginForm($lang = '')
    {
        // if ($lang == '') {
        //     $lang = env('DEFAULT_LANG') ?? 'en';
        // }
        if(empty($lang))
        {
            if(isset(Utility::settings()['default_language']) && !empty(Utility::settings()['default_language']))
            {
                $lang = Utility::getValByName('default_language');
            // dd($lang);
            }
            else{
                $lang = env('DEFAULT_LANG') ?? 'en';
            }
        }
        $langList = Utility::langList();
	$lang = array_key_exists($lang, $langList) ? $lang : 'en';
	if (empty($lang))
	{
	$lang = Utility::getValByName('default_language');
	}

        \App::setLocale($lang);

        return view('auth.login', compact('lang'));
    }

    public function showLinkRequestForm($lang = '')
    {
        // if ($lang == '') {
        //     $lang = env('DEFAULT_LANG') ?? 'en';
        // }

        if(empty($lang))
        {
            if(isset(Utility::settings()['default_language']) && !empty(Utility::settings()['default_language']))
            {
                $lang = Utility::getValByName('default_language');
            }
            else{
                $lang = env('DEFAULT_LANG') ?? 'en';
            }
        }

        \App::setLocale($lang);

        return view('auth.forgot-password', compact('lang'));
    }

    /**
     * Destroy an authenticated session.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request)
    {

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}

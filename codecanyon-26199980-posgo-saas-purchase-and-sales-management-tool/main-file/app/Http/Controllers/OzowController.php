<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Deal;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\Order;
use App\Models\Payout;
use App\Models\Plan;
use App\Models\Referral;
use App\Models\Transactions;
use App\Models\User;
use App\Models\UserCoupon;
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class OzowController extends Controller
{
    function generate_request_hash_check($inputString)
    {
        $stringToHash = strtolower($inputString);
        // echo "Before Hashcheck: " . $stringToHash . "\n";
        return $this->get_sha512_hash($stringToHash);
    }

    function get_sha512_hash($stringToHash)
    {
        return hash('sha512', $stringToHash);
    }

    public function planPayWithOzow(Request $request)
    {
        // $planID                 = Crypt::decrypt($request->plan_id);
        $planID = \Illuminate\Support\Facades\Crypt::decrypt($request->plan_id);

        $payment_setting        = Utility::getAdminPaymentSetting();
        $currency               = $payment_setting['currency'] ?? 'ZAR';
        if ($currency != 'ZAR') {
            return redirect()->route('plans.index')->with('error', __('Your currency is not ZAR'));
        }
        $plan                   = Plan::find($planID);
        $coupon_id              = '0';
        $price = $plan->price;


        $get_amount             = intval($price);
        $coupon_code            = null;
        $discount_value         = null;
        $coupons                = Coupon::where('code', $request->coupon)->where('is_active', '1')->first();

        $admin_settings         = Utility::getAdminPaymentSetting();
        if ($request->coupon_code) {
            $plan_price         = CheckCoupon($request->coupon_code, $get_amount,$plan->id);
        }
        // $net                    = round((float)$plan->{$request->ozow_payment_frequency . '_price'});
        $price = $plan->price;

        $get_amount             = intval($price);
        // dd($get_amount);
        $orderID                = strtoupper(str_replace('.', '', uniqid('', true)));

        if ($plan) {
            // dd($plan);
            try {
                // dd($coupons);
                if ($coupons) {
                    $coupon_code = $coupons->code;
                    $usedCoupun  = $coupons->used_coupon();
                    if ($coupons->limit == $usedCoupun) {
                        $res_data['error'] = __('This coupon code has expired.');
                    } else {
                        $discount_value = ($get_amount / 100) * $coupons->discount;
                        $get_amount     = $get_amount - $discount_value;

                        if ($get_amount < 0) {
                            $get_amount = $plan->price;
                        }
                        $coupon_id = $coupons->id;
                    }
                    // dd('$price <= 0');
                    if ($get_amount <= 0) {
                        $authuser = Auth::user();
                        $authuser->plan = $plan->id;

                        $authuser->save();
                        // $assignPlan = $authuser->assignPlan($plan->id, $request->frequency);
                        $assignPlan = $authuser->assignPlan($plan->id);


                        if ($assignPlan['is_success'] == true && !empty($plan)) {
                            if (!empty($authuser->payment_subscription_id) && $authuser->payment_subscription_id != '') {
                                try {
                                    $authuser->cancel_subscription($authuser->id);
                                } catch (\Exception $exception) {
                                    \Log::debug($exception->getMessage());
                                }
                            }
                            $orderID    = strtoupper(str_replace('.', '', uniqid('', true)));
                            $userCoupon = new UserCoupon();
                            $userCoupon->user = $authuser->id;
                            $userCoupon->coupon = $coupons->id;
                            $userCoupon->order = $orderID;
                            $userCoupon->save();
                            Order::create(
                                [
                                    'order_id' => $orderID,
                                    'name' => null,
                                    'email' => null,
                                    'card_number' => null,
                                    'card_exp_month' => null,
                                    'card_exp_year' => null,
                                    'plan_name' => $plan->name,
                                    'plan_id' => $plan->id,
                                    'price' => $get_amount == null ? 0 : $get_amount,
                                    'price_currency' => $currency,
                                    'txn_id' => '',
                                    'payment_type' => 'Ozow',
                                    'payment_status' => 'succeeded',
                                    'receipt' => null,
                                    'user_id' => $authuser->id,
                                ]
                            );
                            // $assignPlan = $authuser->assignPlan($plan->id, $frequency);
                            $assignPlan = $authuser->assignPlan($plan->id , $plan->price);

                            return redirect()->route('plans.index')->with('success', __('Plan Successfully Activated'));
                        }
                    }
                }

                $siteCode       = isset($admin_settings['company_ozow_site_key']) ? $admin_settings['company_ozow_site_key'] : '';
                $privateKey     = isset($admin_settings['company_ozow_private_key']) ? $admin_settings['company_ozow_private_key'] : '';
                $apiKey         = isset($admin_settings['company_ozow_api_key']) ? $admin_settings['company_ozow_api_key'] : '';
                $isTest         = isset($admin_settings['company_ozow_mode']) && $admin_settings['company_ozow_mode'] == 'sandbox'  ? 'true' : 'false';
                $plan_id        = $plan->id;
                $countryCode    = "ZA";
                $currencyCode   = $payment_setting['currency'] ?? 'ZAR';
                $amount         = $get_amount;
                $bankReference  = time().'FKU';
                $transactionReference = time();

                $cancelUrl  = route('plan.get.ozow.status', [
                                    $plan_id,
                                    'amount' => $get_amount,
                                    'coupon_code' => $request->coupon_code,
                                ]);
                $errorUrl   = route('plan.get.ozow.status', [
                                    $plan_id,
                                    'amount' => $get_amount,
                                    'coupon_code' => $request->coupon_code,
                                ]);
                $successUrl = route('plan.get.ozow.status', [
                                    $plan_id,
                                    'amount' => $get_amount,
                                    'coupon_code' => $request->coupon_code,
                                ]);
                $notifyUrl  = route('plan.get.ozow.status', [
                                    $plan_id,
                                    'amount' => $get_amount,
                                    'coupon_code' => $request->coupon_code,
                                ]);

                // Calculate the hash with the exact same data being sent
                $inputString    = $siteCode . $countryCode . $currencyCode . $amount . $transactionReference . $bankReference . $cancelUrl . $errorUrl . $successUrl . $notifyUrl . $isTest . $privateKey;
                $hashCheck      = $this->generate_request_hash_check($inputString);

                $data = [
                    "countryCode"           => $countryCode,
                    "amount"                => $amount,
                    "transactionReference"  => $transactionReference,
                    "bankReference"         => $bankReference,
                    "cancelUrl"             => $cancelUrl,
                    "currencyCode"          => $currencyCode,
                    "errorUrl"              => $errorUrl,
                    "isTest"                => $isTest, // boolean value here is okay
                    "notifyUrl"             => $notifyUrl,
                    "siteCode"              => $siteCode,
                    "successUrl"            => $successUrl,
                    "hashCheck"             => $hashCheck,
                ];

                $curl = curl_init();
                curl_setopt_array($curl, array(
                    CURLOPT_URL             => 'https://api.ozow.com/postpaymentrequest',
                    CURLOPT_RETURNTRANSFER  => true,
                    CURLOPT_ENCODING        => '',
                    CURLOPT_MAXREDIRS       => 10,
                    CURLOPT_TIMEOUT         => 0,
                    CURLOPT_FOLLOWLOCATION  => true,
                    CURLOPT_HTTP_VERSION    => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST   => 'POST',
                    CURLOPT_POSTFIELDS      => json_encode($data),
                    CURLOPT_HTTPHEADER      => array(
                        'Accept: application/json',
                        'ApiKey: '.$apiKey,
                        'Content-Type: application/json'
                    ),
                ));

                $response = curl_exec($curl);
                curl_close($curl);
                $json_attendance = json_decode($response, true);

                if (isset($json_attendance['url']) && $json_attendance['url'] != null) {
                    return redirect()->away($json_attendance['url']);

                } else {
                    return redirect()
                        ->route('plans.index', \Illuminate\Support\Facades\Crypt::encrypt($plan->id))
                        ->with('error', $response['message'] ?? 'Something went wrong.');
                }

            } catch (\Exception $e) {

                return redirect()->route('plans.index')->with('error', __($e->getMessage()));
            }
        } else {

            return redirect()->route('plans.index')->with('error', __('Plan is deleted.'));
        }

    }




    public function planGetOzowStatus(Request $request, $plan_id)
    {
        $plan                   = Plan::find($plan_id);
        $user                   = Auth::user();
        $payment_setting        = Utility::getAdminPaymentSetting();
        $currency               = isset($payment_setting['currency']) ? $payment_setting['currency'] : '';
        // $price                  = $plan->getPrice($request->frequency);
        $orderID                = strtoupper(str_replace('.', '', uniqid('', true)));

        if ($plan) {
            $admin_settings     = Utility::getAdminPaymentSetting();
            try {
                if (isset($request['Status']) && $request['Status'] == 'Complete') {
                    $order = Order::create(
                        [
                            'order_id'          => $orderID,
                            'name'              => $user->name,
                            'email'             => $user->email,
                            'card_number'       => null,
                            'card_exp_month'    => null,
                            'card_exp_year'     => null,
                            'plan_name'         => !empty($plan->name) ? $plan->name : '',
                            'plan_id'           => $plan->id,
                            'price'             => !empty($request->amount) ? $request->amount : 0,
                            'price_currency'    => $currency,
                            'txn_id'            => '',
                            'payment_type'      => __('OZOW'),
                            'payment_status'    => __('succeeded'),
                            'receipt'           => null,
                            'user_id'           => $user->id,
                        ]
                    );

                    $type       = 'Subscription';
                    $user       = User::find($user->id);
                    $coupons    = Coupon::where('id', $request->coupon_id)->where('is_active', '1')->first();

                    if (!empty($coupons)) {
                        $userCoupon         = new UserCoupon();
                        $userCoupon->user   = $user->id;
                        $userCoupon->coupon = $coupons->id;
                        $userCoupon->order  = $order->order_id;
                        $userCoupon->save();
                        $usedCoupun = $coupons->used_coupon();
                        if ($coupons->limit <= $usedCoupun) {
                            $coupons->is_active = 0;
                            $coupons->save();
                        }
                    }

                    $plan = Plan::find($plan->id);
                    $payment = Utility::getAdminPaymentSetting();
                    // $referral = Referral::first();
                    // $payouts = Payout::first();
                    // $amount = ($price * $referral->plan_commission_rate) / 100;
                    // $transactions = Transactions::where('user_id', $user->id)->get();
                    // $total = count($transactions);

                    // if ($user->use_referral_code !== null && $total == 0) {
                    //     Transactions::create([
                    //         'referral_code' => $user->referral_code,
                    //         'use_referral_code' => $user->use_referral_code,
                    //         'company_name' => $user->name,
                    //         'plan_name' => $plan->name,
                    //         'plan_price' => $user,
                    //         'commission_percentage' => $referral->plan_commission_rate,
                    //         'commission_amount' => $amount,
                    //         'user_id' => $user->id,
                    //     ]);
                    //     $commissionAmount  = ($price * $referral->plan_commission_rate)/100;
                    //     $user = User::where('referral_code' , $user->use_referral_code)->first();
                    //     $user->commission_amount = $user->commission_amount + $commissionAmount;
                    //     $user->save();
                    // }

                    $assignPlan = $user->assignPlan($plan->id);

                    if ($assignPlan['is_success']) {
                        return redirect()->route('plans.index')->with('success', __('Plan activated Successfully.'));
                    } else {
                        return redirect()->route('plans.index')->with('error', __($assignPlan['error']));
                    }

                } else {
                    return redirect()->route('plans.index')->with('error', __('Plan is deleted.'));
                }

            } catch (\Exception $e) {
                return redirect()->route('plans.index')->with('error', __('Transaction has been failed.'));
            }

        } else {
            return redirect()->route('plans.index')->with('error', __('Plan is deleted.'));
        }
    }
}

<?php

namespace App\Http\Controllers;


use App\Models\Coupon;
use App\Models\Order;
use App\Models\Plan;
use App\Models\ReferralSetting;
use App\Models\User;
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\UsersCoupons;
use App\Models\Transaction;
use Session;
use Stripe;

class StripePaymentController extends Controller
{
    public $settings;


    public function index()
    {
        $authuser = \Auth::user();
        if ($authuser->parent_id == 0) {
            $orders = Order::with('appliedCoupon')->select(
                [
                    'orders.*',
                    'users.name as user_name',
                ]
            )->join('users', 'orders.user_id', '=', 'users.id')->orderBy('orders.created_at', 'DESC')->get();

            $userOrders = Order::select('*')
                ->whereIn('id', function ($query) {
                    $query->selectRaw('MAX(id)')
                        ->from('orders')
                        ->groupBy('user_id');
                })
                ->orderBy('created_at', 'desc')
                ->get();

            return view('orders.index', compact('orders', 'userOrders'));
        } else {
            $orders = Order::with('appliedCoupon')->select(
                [
                    'orders.*',
                    'users.name as user_name',
                ]
            )->join('users', 'orders.user_id', '=', 'users.id')->orderBy('orders.created_at', 'DESC')->where('users.id', '=', $authuser->id)->get();
        }

        return view('orders.index', compact('orders'));
    }

    public function refund(Request $request, $id, $user_id)
    {
        Order::where('id', $request->id)->update(['is_refund' => 1]);

        $user = User::find($user_id);

        $assignPlan = $user->assignPlan(1);

        return redirect()->back()->with('success', __('We successfully planned a refund and assigned a free plan.'));
    }

    public function destroy(Order $order)
    {
        // if(Auth::user()->can('Delete Coupon'))
        // {
        $order->delete();

        return redirect()->back()->with('success', __('Order deleted successfully.'));
        // }
        // else
        // {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }

    public function edit(Order $order)
    {
        // if(\Auth::user()->can('Edit Coupon'))
        // {

        $admin_payment_setting = Utility::getAdminPaymentSetting();

        $order = Order::where('id', '=', $order->id)->first();
        return view('orders.orderstatus', compact('order', 'admin_payment_setting'));
        // }
        // else
        // {
        //     return redirect()->back()->with('error', __('Permission denied.'));
        // }
    }

    public function stripe($code)
    {
        try {
            $admin_payment_setting = Utility::getAdminPaymentSetting();
            if (\Auth::user()->type == 'Owner') {
                if (!empty($admin_payment_setting) && collect($admin_payment_setting)->contains('on')) {
                    $plan_id               = \Illuminate\Support\Facades\Crypt::decrypt($code);
                    $plan                  = Plan::find($plan_id);
                    $admin_payment_setting = Utility::getAdminPaymentSetting();

                    if ($plan) {
                        return view('plans.payment', compact('plan', 'admin_payment_setting'));
                    } else {
                        return redirect()->back()->with('error', __('Plan is deleted.'));
                    }
                } else {
                    return redirect()->back()->with('error', __('The admin has not set the payment method.'));
                }
            } else {
                return redirect()->route('home')->with('error', __('Permission Denied'));
            }
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', __('Plan Not Found.'));
        }
    }


    public function stripePost(Request $request)
    {
        // dd($request->all());
        $authuser = \Auth::user();
        $planID  = \Illuminate\Support\Facades\Crypt::decrypt($request->plan_id);
        $plan    = Plan::find($planID);
        $admin_payment_setting = Utility::getAdminPaymentSetting();

        // $referralSetting = ReferralSetting::first();
        // $referringUser = User::where('reference_code', $authuser->referring_company_referral_code)->first();
        // $commissionAmount=0;

        // if ($referringUser) {
        //     $commissionAmount = $plan->price * ($referralSetting->commission_percentage / 100);
        //     $referringUser->commission_amount += $commissionAmount;
        //     $referringUser->save();
        // }


        if ($plan) {
            try {
                $price = $plan->price;
                if (!empty($request->coupon)) {

                    $coupons = Coupon::where('code', strtoupper($request->coupon))->where('is_active', '1')->first();
                    if (!empty($coupons)) {
                        $usedCoupun     = $coupons->used_coupon();
                        $discount_value = ($plan->price / 100) * $coupons->discount;
                        $price          = $plan->price - $discount_value;

                        if ($coupons->limit == $usedCoupun) {
                            return redirect()->back()->with('error', __('This coupon code has expired.'));
                        }
                    } else {
                        return redirect()->back()->with('error', __('This coupon code is invalid or has expired.'));
                    }
                }

                $orderID = strtoupper(str_replace('.', '', uniqid('', true)));
                if ($price > 0.0) {
                    Stripe\Stripe::setApiKey($admin_payment_setting['stripe_secret']);
                    $data = Stripe\Charge::create(
                        [
                            "amount" => 100 * $price,
                            "currency" => !empty($admin_payment_setting['currency']) ? $admin_payment_setting['currency'] : '',
                            "source" => $request->stripeToken,
                            "description" => " Plan - " . $plan->name,
                            "metadata" => ["order_id" => $orderID],
                            "shipping" => [
                                "name" => $request->name,
                                'address' => [
                                    "line1" => "123 Default Street",
                                    "city" => "aaaa",
                                    "state" => "bbbbbb",
                                    "postal_code" => "111111",
                                    "country" => "IN",
                                ]
                            ],

                        ]
                    );
                } else {
                    $data['amount_refunded'] = 0;
                    $data['failure_code']    = '';
                    $data['paid']            = 1;
                    $data['captured']        = 1;
                    $data['status']          = 'succeeded';
                }
                if ($data['amount_refunded'] == 0 && empty($data['failure_code']) && $data['paid'] == 1 && $data['captured'] == 1) {

                    Order::create(
                        [
                            'order_id' => $orderID,
                            'name' => $request->name,
                            'card_number' => isset($data['payment_method_details']['card']['last4']) ? $data['payment_method_details']['card']['last4'] : '',
                            'card_exp_month' => isset($data['payment_method_details']['card']['exp_month']) ? $data['payment_method_details']['card']['exp_month'] : '',
                            'card_exp_year' => isset($data['payment_method_details']['card']['exp_year']) ? $data['payment_method_details']['card']['exp_year'] : '',
                            'plan_name' => $plan->name,
                            'plan_id' => $plan->id,
                            'price' => $price,
                            'price_currency' => isset($admin_payment_setting['currency']) ? $admin_payment_setting['currency'] : 'INR',
                            'txn_id' => isset($data['balance_transaction']) ? $data['balance_transaction'] : '',
                            'payment_type' => __('STRIPE'),
                            'payment_status' => isset($data['status']) ? $data['status'] : 'succeeded',
                            'receipt' => isset($data['receipt_url']) ? $data['receipt_url'] : 'free coupon',
                            'user_id' => $authuser->id,
                        ]
                    );


                    //  $transaction= Transaction::create([
                    //         'user_id' => $authuser->id,
                    //         'plan_id' => $plan->id,
                    //         'plan_price' => $price,
                    //         'commission_percentage' => $referralSetting->commission_percentage,
                    //         'commission_amount' => $commissionAmount,
                    //     ]);


                    if (!empty($request->coupon)) {
                        $userCoupon         = new UsersCoupons();
                        $userCoupon->user_id   = $authuser->id;
                        $userCoupon->coupon_id = $coupons->id;
                        $userCoupon->order_id  = $orderID;
                        $userCoupon->save();

                        $usedCoupun = $coupons->used_coupon();
                        if ($coupons->limit <= $usedCoupun) {
                            $coupons->is_active = 0;
                            $coupons->save();
                        }
                    }
                    // dd($data['status']);
                    if ($data['status'] == 'succeeded') {
                        $assignPlan = $authuser->assignPlan($plan->id);

                        if ($assignPlan['is_success']) {

                            Utility::referraltransaction($plan);

                            return redirect()->route('plans.index')->with('success', __('Plan successfully activated.'));
                        } else {
                            return redirect()->route('plans.index')->with('error', __($assignPlan['error']));
                        }
                    } else {
                        return redirect()->route('plans.index')->with('error', __('Your payment has failed.'));
                    }
                } else {
                    return redirect()->route('plans.index')->with('error', __('Transaction has been failed.'));
                }
            } catch (\Exception $e) {
                return redirect()->route('plans.index')->with('error', __($e->getMessage()));
            }
        } else {
            return redirect()->route('plans.index')->with('error', __('Plan is deleted.'));
        }
    }
}

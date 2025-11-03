<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\User;
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Models\ReferralSetting;

class PlanController extends Controller
{
    public function index()
    {
        if (Auth::user()->can('Manage Plan')) {
            if (\Auth::user()->isSuperAdmin()) {
                $plans = Plan::get();
            } else {
                $plans = Plan::where('is_disable', 1)->get();
            }
            $admin_payment_setting = Utility::getAdminPaymentSetting();

            return view('plans.index', compact('plans', 'admin_payment_setting'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function create()
    {
        if (Auth::user()->can('Create Plan')) {

            $arrDuration = Plan::$arrDuration;

            return view('plans.create', compact('arrDuration'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function store(Request $request)
    {
        if (Auth::user()->can('Create Plan')) {
            $validator = Validator::make(
                $request->all(),
                [
                    'name' => 'required|unique:plans',
                    'price' => 'required|numeric|min:0',
                    'duration' => 'required',
                    'max_users' => 'required|numeric',
                    'max_customers' => 'required|numeric',
                    'max_vendors' => 'required|numeric',
                    'storage_limit' => 'required|numeric',
                ]
            );

            if ($validator->fails()) {
                return redirect()->back()->with('error', $validator->errors()->first());
            }
            
            $plan       = new Plan();
            $plan->name = $request->name;
            // if ($request->price > 0) {
            //         $admin_payment_setting = Utility::getAdminPaymentSetting();
            //         if (!empty($admin_payment_setting)  &&  ($admin_payment_setting['is_stripe_enabled'] == 'on' || $admin_payment_setting['is_paypal_enabled'] == 'on' || $admin_payment_setting['is_paystack_enabled'] == 'on' || $admin_payment_setting['is_flutterwave_enabled'] == 'on' || $admin_payment_setting['is_razorpay_enabled'] == 'on' || $admin_payment_setting['is_mercado_enabled'] == 'on' || $admin_payment_setting['is_paytm_enabled'] == 'on' || $admin_payment_setting['is_mollie_enabled'] == 'on' || $admin_payment_setting['is_skrill_enabled'] == 'on' || $admin_payment_setting['is_coingate_enabled'] == 'on' || $admin_payment_setting['is_toyyibpay_enabled'] == 'on')) {

            //
            //         } else {
            //             return redirect()->back()->with('error', __('Please set stripe/paypal api key & secret key for add new plan'));
            //         }
            // }
            $plan->price = $request->price;
            $plan->duration      = $request->duration;
            $plan->max_users     = $request->max_users;
            $plan->max_customers = $request->max_customers;
            $plan->max_vendors   = $request->max_vendors;
            $plan->storage_limit   = $request->storage_limit;
            $plan->description   = $request->description;
            if ($request->enable_chatgpt) {
                $plan->enable_chatgpt   = 'on';
            } else {
                $plan->enable_chatgpt   = 'off';
            }

            $plan->trial   = !empty($request->trial) ? $request->trial : 0;
            if ($request->trial == 1) {
                $plan->trial_days   = $request->trial_days;
            } else {
                $plan->trial_days   = 0;
            }

            if ($request->hasFile('image')) {
                $validator = Validator::make(
                    $request->all(),
                    [
                        'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:20480',
                    ]
                );

                if ($validator->fails()) {
                    return redirect()->back()->with('error', $validator->errors()->first());
                }

                $filenameWithExt = $request->file('image')->getClientOriginalName();
                $filename        = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                $extension       = $request->file('image')->getClientOriginalExtension();
                $fileNameToStore = $filename . '_' . time() . '.' . $extension;
                $filepath        = $request->file('image')->storeAs('plans', $fileNameToStore);
                $plan->image     = $filepath;
            }

            $plan->save();

            return redirect()->route('plans.index')->with('success', __('Plan added successfully.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function edit($plan_id)
    {
        if (Auth::user()->can('Edit Plan')) {
            $arrDuration = Plan::$arrDuration;
            $plan        = Plan::find($plan_id);

            return view('plans.edit', compact('plan', 'arrDuration'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function update(Request $request, Plan $plan)
    {
        if (Auth::user()->can('Edit Plan')) {
            if (!empty($plan)) {
                $validator = Validator::make(
                    $request->all(),
                    [
                        'name' => 'required|unique:plans,name,' . $plan->id,
                        'duration' => 'required',
                        'max_users' => 'required|numeric',
                        'max_customers' => 'required|numeric',
                        'max_vendors' => 'required|numeric',
                        'storage_limit' => 'required|numeric',

                    ]
                );

                if ($validator->fails()) {
                    return redirect()->back()->with('error', $validator->errors()->first());
                }

                $plan->name = $request->name;
                // if ($request->price > 0) {
                //     $admin_payment_setting = Utility::getAdminPaymentSetting();
                //     if ($admin_payment_setting['is_stripe_enabled'] == 'on' || $admin_payment_setting['is_paypal_enabled'] == 'on' || $admin_payment_setting['is_paystack_enabled'] == 'on' || $admin_payment_setting['is_flutterwave_enabled'] == 'on' || $admin_payment_setting['is_razorpay_enabled'] == 'on' || $admin_payment_setting['is_mercado_enabled'] == 'on' || $admin_payment_setting['is_paytm_enabled'] == 'on' || $admin_payment_setting['is_mollie_enabled'] == 'on' || $admin_payment_setting['is_skrill_enabled'] == 'on' || $admin_payment_setting['is_coingate_enabled'] == 'on') {

                //         $plan->price = $request->price;
                //     } else {
                //         return redirect()->back()->with('error', __('Please set stripe/paypal api key & secret key for add new plan'));
                //     }
                // }
                $plan->price = $request->price;
                $plan->duration      = $request->duration;
                $plan->max_users     = $request->max_users;
                $plan->max_customers = $request->max_customers;
                $plan->max_vendors   = $request->max_vendors;
                $plan->storage_limit   = $request->storage_limit;
                $plan->description   = $request->description;
                if ($request->enable_chatgpt) {
                    $plan->enable_chatgpt   = 'on';
                } else {
                    $plan->enable_chatgpt   = 'off';
                }

                $plan->trial   = !empty($request->trial) ? $request->trial : 0;
                if ($request->trial == 1) {
                    $plan->trial_days = $request->trial_days;
                } else {
                    $plan->trial_days = 0;
                }

                if ($request->hasFile('image')) {
                    $validator = Validator::make(
                        $request->all(),
                        [
                            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:20480',
                        ]
                    );

                    if ($validator->fails()) {
                        return redirect()->back()->with('error', $validator->errors()->first());
                    }

                    $oldfilepath = $plan->image;
                    if (asset(Storage::exists($oldfilepath))) {
                        asset(Storage::delete($oldfilepath));
                    }

                    $filenameWithExt = $request->file('image')->getClientOriginalName();
                    $filename        = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                    $extension       = $request->file('image')->getClientOriginalExtension();
                    $fileNameToStore = $filename . '_' . time() . '.' . $extension;
                    $filepath        = $request->file('image')->storeAs('plans', $fileNameToStore);
                    $plan->image     = $filepath;
                }

                $plan->save();


                return redirect()->route('plans.index')->with('success', __('Plan updated successfully.'));
            } else {
                return redirect()->back()->with('error', __('Plan not found.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function destroy($id)
    {
        $userPlan = User::where('plan_id', $id)->first();
        if ($userPlan != null) {
            return redirect()->back()->with('error', __('The owner has subscribed to this plan, so it cannot be deleted.'));
        }
        $plan = Plan::find($id);
        if ($plan->id == $id) {
            $plan->delete();

            return redirect()->back()->with('success', __('Plan deleted successfully'));
        } else {
            return redirect()->back()->with('error', __('Something went wrong'));
        }
    }

    public function userPlan(Request $request)
    {
        $user   = Auth::user();
        $planID = Crypt::decrypt($request->code);
        $plan   = Plan::find($planID);
        if ($plan) {
            if ($plan->price <= 0) {
                $user->assignPlan($plan->id);

                return redirect()->route('plans.index')->with('success', __('Plan Successfully activated.'));
            } else {
                return redirect()->back()->with('error', __('Something is wrong.'));
            }
        } else {
            return redirect()->back()->with('error', __('Plan not found.'));
        }
    }

    public function PlanTrial($id)
    {
        if (\Auth::user()->can('Buy Plan') && \Auth::user()->type != 'super admin') {
            if (\Auth::user()->is_trial_done == false) {
                try {
                    $id       = Crypt::decrypt($id);
                } catch (\Throwable $th) {
                    return redirect()->back()->with('error', __('Plan Not Found.'));
                }
                $plan = Plan::find($id);
                $user = User::where('id', \Auth::user()->id)->first();
                $currentDate = date('Y-m-d');
                $numberOfDaysToAdd = $plan->trial_days;
                $newDate = date('Y-m-d', strtotime($currentDate . ' + ' . $numberOfDaysToAdd . ' days'));

                if (!empty($plan->trial) == 1) {

                    $user->assignPlan($plan->id);

                    $user->trial_plan = $id;
                    $user->trial_expire_date = $newDate;
                    $user->save();
                }
                return redirect()->back()->with('success', 'Your trial has been started.');
            } else {
                return redirect()->back()->with('error', __('Your Plan trial already done.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function planDisable(Request $request)
    {
        $userPlan = User::where('plan_id', $request->id)->first();
        if ($userPlan != null) {
            return response()->json(['error' => __('The owner has subscribed to this plan, so it cannot be disabled.')]);
        }

        Plan::where('id', $request->id)->update(['is_disable' => $request->is_disable]);

        if ($request->is_disable == 1) {
            return response()->json(['success' => __('Plan successfully enable.')]);
        } else {
            return response()->json(['error' => __('Plan successfully disable.')]);
        }
    }
}

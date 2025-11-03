<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\ReferralSetting;
use App\Models\Plan;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class ReferralController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $allTransaction=Transaction::all();
        $referralTransaction = $user->reference_code;
        $referralCompany = User::where('reference_code', $referralTransaction)->first();
        $transactions = Transaction::where('referral_code', $referralTransaction)->get();
        return view('referral.transaction', compact('transactions','allTransaction','referralCompany'));
    }

    public function create()
    {
    }

    public function store(Request $request)
    {
        $user = \Auth::user();
        $validator = Validator::make($request->all(), [
            'username' => 'required',
            'plan_name' => 'required',
            'plan_price' => 'required',
            'commission_amount' => 'required',
            // 'referral_code' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('error', $validator->errors()->first());
        }

        $userName = User::where('username', $request->username)->first();

        if (!$userName) {
            return redirect()->back()->with('error', 'User with the provided username does not exist.');
        }

        $plan = Plan::where('name', $request->plan_name)->first();

        if (!$plan) {
            return redirect()->back()->with('error', 'Plan with the provided name does not exist.');
        }

        $referralSetting = ReferralSetting::first();

        Transaction::create([
            'user_id' => $userName->id,
            'plan_id' => $plan->id,
            'plan_price' => $request->plan_price,
            'commission_percentage' => $referralSetting->commission_percentage,
            'commission_amount' => $request->commission_amount,
            'referral_code' => $user->referring_company_referral_code,
        ]); 

        return redirect()->back();
    }
    public function show($id)
    {
    }

    public function edit($id)
    {
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}

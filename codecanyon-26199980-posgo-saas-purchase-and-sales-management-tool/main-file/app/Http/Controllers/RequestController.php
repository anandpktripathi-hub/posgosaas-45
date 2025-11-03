<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PayoutRequest;
use App\Models\Plan;
use App\Models\ReferralSetting;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class RequestController extends Controller
{
    public function index()
    {
        $paidCommission = PayoutRequest::all();
        $paid = $paidCommission->requested_amount;
        return view('referral.payout.index' . compact('paid'));
    }

    public function create()
    {
        $user = Auth::user();

        $SumCommission = PayoutRequest::where('user_id', $user->id)
            ->where('status', 'Approved')
            ->sum('requested_amount');

        $commissionAmount = $user->commission_amount;

        $remainingAmount = $commissionAmount - $SumCommission;

        $companyName = $user->name;
        return view('referral.payout.create', compact('companyName', 'remainingAmount'));
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'company_name' => 'required',
            'requested_amount' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('error', $validator->errors()->first());
        }

        $user = User::where('name', $request->company_name)->first();
        if (!$user) {
            return redirect()->back()->with('error', 'User with the provided username does not exist.');
        } else {
            PayoutRequest::create([
                'user_id' => $user->id,
                'requested_date' => date('Y-m-d'),
                'status' => 'In Progress',
                'requested_amount' => $request->requested_amount,
            ]);
        }

        return redirect()->back()->with('success', 'Payout request submitted successfully.');
    }

    public function approve($id)
    {
        $payoutRequest = PayoutRequest::findOrFail($id);
        $user = User::where('id', $payoutRequest->user_id)->first();
        $totalPaidCommission = PayoutRequest::where('status', 'Approved')->where('user_id', $user->id)->sum('requested_amount');
        $referralSetting = ReferralSetting::first();

        $threshold =  $referralSetting->threshold_amt;

        if ($threshold >= $payoutRequest->requested_amount) {
            $payoutRequest->status = 'Rejected';
            $payoutRequest->save();

            return redirect()->back()->with('error', 'Requested amount is less than or equal to the Threshold Amount.');
        }
        $maxCommissionAmount = $user->commission_amount;

        if ($totalPaidCommission + $payoutRequest->requested_amount > $maxCommissionAmount) {
            $payoutRequest->status = 'Rejected';
            $payoutRequest->save();
            return redirect()->back()->with('error', 'This request cannot be approved because it exceeds the commission amount.');
        }

        $payoutRequest->status = 'Approved';
        $payoutRequest->save();

        return redirect()->back()->with('success', 'Requested amount is successfully approved .');
    }

    public function reject($id)
    {
        $payoutRequest = PayoutRequest::findOrFail($id);


        $payoutRequest->status = 'Rejected';
        $payoutRequest->save();

        return redirect()->back()->with('error', 'Requested amount is less than or Equal to Threshold Amount .');
    }
}

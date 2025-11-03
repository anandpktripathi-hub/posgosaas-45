<?php

namespace App\Http\Controllers;

use App\Models\PayoutRequest;
use Illuminate\Http\Request;
use App\Models\Plan;
use App\Models\ReferralSetting;
use App\Models\User;

class PayOutRequestController extends Controller
{


    public function index()
    {
        $user = \Auth::user();
        $requests = PayoutRequest::query();


        if ($user->type == 'Super Admin') {
            $requests->where('status', 'In Progress');
        }


        $SumCommission = PayoutRequest::where('user_id', $user->id)
            ->where('status', 'Approved')
            ->sum('requested_amount');

        $requests = $requests->get();
        $payoutRequest = PayoutRequest::where('user_id', $user->id)->get();

        if ($user->type == 'Owner' || $user->type == 'Super Admin') {
            $commissionAmount = $user->commission_amount;
            return view('referral.payout.index', compact('commissionAmount', 'requests', 'SumCommission', 'payoutRequest'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }


    public function create()
    {
    }

    public function store()
    {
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

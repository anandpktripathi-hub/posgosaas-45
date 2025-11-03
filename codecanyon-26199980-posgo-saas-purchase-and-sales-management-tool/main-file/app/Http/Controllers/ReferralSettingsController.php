<?php

namespace App\Http\Controllers;

use App\Models\ReferralSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ReferralSettingsController extends Controller
{
    public function index()
    {
        $setting = ReferralSetting::first();

        $user=Auth::user();
        return view('referral.settings.index',compact('setting','user'));
    }

    public function create()
    {

    }



 public function store(Request $request)
 { 
    $validator = Validator::make($request->all(), [
        'commission_percentage' => 'required',
        'threshold_amt' => 'required',
        'settings_guidelines' => 'required',
    ]);


    if ($validator->fails()) {
        return redirect()->back()->with('error', $validator->errors()->first());
    }

    $cleanGuidelines = strip_tags($request->input('settings_guidelines'));

    ReferralSetting::updateOrCreate(
        ['created_by' => Auth::user()->id],
        [
            'setting_status' => $request->setting_status ? $request->setting_status : "off",
            'commission_percentage' => $request->commission_percentage,
            'threshold_amt' => $request->threshold_amt,
            'settings_guidelines'=> $cleanGuidelines,
            'created_by' => Auth::user()->id,
        ]
    );
        return redirect()->back()->with('success', __('Setting updated successfully!'));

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

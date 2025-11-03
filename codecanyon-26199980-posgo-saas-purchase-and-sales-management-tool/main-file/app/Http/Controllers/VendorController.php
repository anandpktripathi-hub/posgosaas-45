<?php

namespace App\Http\Controllers;

use App\Mail\VendorCreate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Models\Plan;
use App\Models\Vendor;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\VendorExport;
use App\Imports\VendorImport;
use App\Models\Utility;

class VendorController extends Controller
{
    public function index()
    {
        if (Auth::user()->can('Manage Vendor')) {
            $vendors = Vendor::where('created_by', '=', Auth::user()->getCreatedBy())->orderBy('id', 'DESC')->get();

            return view('vendors.index')->with('vendors', $vendors);
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function create()
    {
        if (Auth::user()->can('Create Vendor')) {
            return view('vendors.create');
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function store(Request $request)
    {
        if (Auth::user()->can('Create Vendor')) {
            $validator = Validator::make(
                $request->all(),
                [
                    'name' => 'required|max:120',
                    'email' => 'required|email|max:100|unique:vendors,email,NULL,id,created_by,' . Auth::user()->getCreatedBy(),
                    // 'phone_number' => 'required|min:10|max:15',
                ]
            );

            if ($validator->fails()) {
                return redirect()->back()->with('error', $validator->errors()->first());
            }

            if (!empty($request->email)) {
                $vendor_has_mail = Vendor::where('email', $request->email)->count();
                if ($vendor_has_mail != 0) {
                    return redirect()->back()->with('error', __('The email has been already taken.'));
                }
            }

            $user = User::where('id', '=', Auth::user()->getCreatedBy())->first();

            $total_vendor = Vendor::where('created_by', '=', $user->getCreatedBy())->count();

            $plan = Plan::find($user->plan_id);

            if ($plan->max_vendors == -1 || $total_vendor < $plan->max_vendors) {
                $vendor['name']         = $request->name;
                $vendor['email']        = $request->email;
                $vendor['phone_number'] = $request->phone;
                $vendor['address']      = $request->address;
                $vendor['city']         = $request->city;
                $vendor['state']        = $request->state;
                $vendor['country']      = $request->country;
                $vendor['zipcode']      = $request->zipcode;
                $vendor['is_active']    = 1;
                $vendor['created_by']   = $user->getCreatedBy();

                $vendor = Vendor::create($vendor);


                    $vendor->type = 'Vendor';

                    $uArr = [
                        'app_name'  =>env('APP_NAME'),
                        'app_url'=> env('APP_URL'),
                        'vendor_name' => $request->name,
                        'vendor_email' =>$request->email,
                        'vendor_phone_number' =>$request->phone_number,
                        'vendor_address' =>$request->address,
                        'vendor_country'=> $request->country,
                        'vendor_zipcode'=> $request->zipcode,
                      ];


                    $resp = Utility::sendEmailTemplate('new_vendor', [$vendor->id => $vendor->email], $uArr);

                // dd($resp);
                $setting  = Utility::settings(\Auth::user()->creatorId());
                if (isset($setting['twilio_vendor_notification']) && $setting['twilio_vendor_notification'] == 1) {
                    // $msg = __("New User created by") . ' ' . \Auth::user()->name . '.';
                    $uArr = [
                        'vendor_name' => $request->name,
                        'vendor_email' =>$request->email,
                        'vendor_phone_number' =>$request->phone_number,
                        'user_name'  => \Auth::user()->name,

                    ];
                    // dd($uArr);
                    Utility::send_twilio_msg($request->phone_number,'new_vendor',$uArr);
                }

                // Webhook
                $module = 'New Vendor';
                $webhook =  Utility::webhookSetting($module);
                if ($webhook) {
                    $parameter = json_encode($vendor);
                    // 1 parameter is  URL , 2 parameter is data , 3 parameter is method
                    $status = Utility::WebhookCall($webhook['url'], $parameter, $webhook['method']);
                    if ($status == true) {
                        return redirect()->route('vendors.index')->with('success', __('vendor successfully created!') . ((isset($smtp_error)) ? $smtp_error : ''));
                    } else {
                        return redirect()->back()->with('error', __('Webhook call failed.'));
                    }
                }

                return redirect()->route('vendors.index')->with('success', __('Vendor added successfully.') . ((isset($smtp_error)) ? $smtp_error : ''));
            }

            else {
                return redirect()->back()->with('error', __('Your vendor limit is over, Please upgrade plan.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function show(Vendor $vendor)
    {
        return redirect()->back()->with('error', __('Permission denied.'));
    }

    public function edit(Vendor $vendor)
    {
        if (Auth::user()->can('Edit Vendor')) {
            return view('vendors.edit', compact('vendor'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function update(Request $request, Vendor $vendor)
    {
        if (Auth::user()->can('Edit Vendor')) {
            $validator = Validator::make(
                $request->all(),
                [
                    'name' => 'required|max:120',
                    'email' => 'required|email|max:100|unique:vendors,email,' . $vendor->id . ',id,created_by,' . Auth::user()->getCreatedBy(),
                    // 'phone_number' => 'required|min:10|max:15',
                    // numeric
                ]
            );

            if ($validator->fails()) {
                return redirect()->back()->with('error', $validator->errors()->first());
            }

            if (!empty($request->email)) {
                $vendor_has_mail = Vendor::whereraw('email = "' . $request->email . ' " ')->whereraw('id != ' . $vendor->id . '')->count();
                if ($vendor_has_mail != 0) {
                    return redirect()->back()->with('error', __('The email has been already taken.'));
                }
            }

            $vendor['name']         = $request->name;
            $vendor['email']        = $request->email;
            $vendor['phone_number'] = $request->phone;
            $vendor['address']      = $request->address;
            $vendor['city']         = $request->city;
            $vendor['state']        = $request->state;
            $vendor['country']      = $request->country;
            $vendor['zipcode']      = $request->zipcode;
            $vendor->save();

            return redirect()->route('vendors.index')->with('success', __('Vendor updated successfully.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function destroy(Vendor $vendor)
    {
        if (Auth::user()->can('Delete Vendor')) {
            $vendor->delete();

            return redirect()->route('vendors.index')->with('success', __('Vendor deleted successfully.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function searchVendors(Request $request)
    {
        if (Auth::user()->can('Manage Vendor')) {
            $vendors = [];
            $search  = $request->search;
            if ($request->ajax() && isset($search) && !empty($search)) {
                $vendors = Vendor::select('id as value', 'name as label', 'email')->where('is_active', '=', 1)->where('created_by', '=', Auth::user()->getCreatedBy())->Where('name', 'LIKE', '%' . $search . '%')->orWhere('email', 'LIKE', '%' . $search . '%')->get();

                return json_encode($vendors);
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    public function export()
    {
        $name = 'vendor_' . date('Y-m-d i:h:s');
        if (ob_get_level()) {
            ob_end_clean();
        }
        $data = Excel::download(new VendorExport(), $name . '.xlsx');

        return $data;
    }

    public function importFile()
    {
        return view('vendors.import');
    }

    // public function import(Request $request)
    // {

    //     $rules = [
    //         'file' => 'required|mimes:csv,txt,xlsx',
    //     ];

    //     $validator = \Validator::make($request->all(), $rules);

    //     if ($validator->fails()) {
    //         $messages = $validator->getMessageBag();

    //         return redirect()->back()->with('error', $messages->first());
    //     }

    //     $vendors = (new VendorImport())->toArray(request()->file('file'))[0];

    //     $filteredvendors = array_filter($vendors, function ($row) {
    //         return !empty(array_filter($row, function ($value) {
    //             return $value !== null;
    //         }));
    //     });

    //     // Reset array keys to be sequential
    //     $filteredvendors = array_values($filteredvendors);

    //     $totalCustomer = count($filteredvendors) - 1;
    //     $errorArray    = [];
    //     for ($i = 1; $i <= count($filteredvendors) - 1; $i++) {
    //         $vendor = $filteredvendors[$i];

    //         $vendorByEmail = Vendor::where('email', $vendor[1])->first();

    //         if (!empty($vendorByEmail)) {
    //             $vendorData = $vendorByEmail;
    //         } else {
    //             $vendorData            = new Vendor();
    //             // $vendorData->vender_id = $this->venderNumber();
    //         }


    //         $vendorData->name             = $vendor[0];
    //         $vendorData->email            = $vendor[1];
    //         $vendorData->phone_number     = $vendor[2];
    //         $vendorData->address          = $vendor[3];
    //         $vendorData->city             = $vendor[4];
    //         $vendorData->state            = $vendor[5];
    //         $vendorData->country          = $vendor[6];
    //         $vendorData->zipcode          = $vendor[7];
    //         $vendorData->is_active        = 1;
    //         $vendorData->created_by       = \Auth::user()->getCreatedBy();
    //         if (empty($vendorData)) {
    //             $errorArray[] = $vendorData;
    //         } else {
    //             $vendorData->save();
    //         }
    //     }

    //     $errorRecord = [];
    //     if (empty($errorArray)) {
    //         $data['status'] = 'success';
    //         $data['msg']    = __('Record successfully imported');
    //     } else {
    //         $data['status'] = 'error';
    //         $data['msg']    = count($errorArray) . ' ' . __('Record imported fail out of' . ' ' . $totalCustomer . ' ' . 'record');


    //         foreach ($errorArray as $errorData) {

    //             $errorRecord[] = implode(',', $errorData);
    //         }

    //         \Session::put('errorArray', $errorRecord);
    //     }

    //     return redirect()->back()->with($data['status'], $data['msg']);
    // }

    public function vendorImportdata(Request $request)
    {
        // dd('sad');
        session_start();
        $html = '<h3 class="text-danger text-center">Below data is not inserted</h3></br>';
        $flag = 0;
        $html .= '<table class="table table-bordered"><tr>';
        try {
            $request = $request->data;
            $file_data = $_SESSION['file_data'];

            unset($_SESSION['file_data']);
        } catch (\Throwable $th) {
            $html = '<h3 class="text-danger text-center">Oops, Session Time Out!</h3></br>';
            return response()->json([
                'html' => true,
                'response' => $html,
            ]);
        }

        // dd('asdasas');

        foreach ($file_data as $key => $row) {
            $vendorByEmail = Vendor::where('email', $row[$request['email']])->first();
            try {

                if(!empty($vendorByEmail))
                {
                    $vendorData = $vendorByEmail;
                    $data['status'] = 'success';
                }
                else
                {
                    $vendorData = new Vendor();
                }
                // dd($vendorData);
                $vendorData->name             = $row[$request['name']];
                $vendorData->email            = $row[$request['email']];
                $vendorData->phone_number     = $row[$request['phone_number']];
                $vendorData->address          = $row[$request['address']];
                $vendorData->city             = $row[$request['city']];
                $vendorData->state            = $row[$request['state']];
                $vendorData->country          = $row[$request['country']];
                $vendorData->zipcode          = $row[$request['zipcode']];
                $vendorData->is_active        = 1;

                $vendorData->created_by       = \Auth::user()->getCreatedBy();
                $vendorData->save();

            } catch (\Exception $e) {
                $flag = 1;
                $html .= '<tr>';

                $html .= '<td>' . $row[$request['name']] . '</td>';
                $html .= '<td>' . $row[$request['email']] . '</td>';
                $html .= '<td>' . $row[$request['phone_number']] . '</td>';
                $html .= '<td>' . $row[$request['address']] . '</td>';
                $html .= '<td>' . $row[$request['city']] . '</td>';
                $html .= '<td>' . $row[$request['state']] . '</td>';
                $html .= '<td>' . $row[$request['country']] . '</td>';
                $html .= '<td>' . $row[$request['zipcode']] . '</td>';

                $html .= '</tr>';
            }
        }

        $html .= '
                </table>
                <br />
                ';
        if ($flag == 1) {
            return response()->json([
                'html' => true,
                'response' => $html,
            ]);
        } else {
            return response()->json([
                'html' => false,
                'response' => 'Data Imported Successfully',
            ]);
        }
    }
}

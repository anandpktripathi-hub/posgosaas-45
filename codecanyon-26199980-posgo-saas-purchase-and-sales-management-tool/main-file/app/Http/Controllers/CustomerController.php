<?php

namespace App\Http\Controllers;

use App\Mail\CustomerCreate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\Customer;
use App\Models\Plan;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CustomerExport;
use App\Imports\CustomerImport;
use Illuminate\Support\Facades\Hash;
use App\Models\Utility;


class CustomerController extends Controller
{
    public function index()
    {
        if (Auth::user()->can('Manage Customer')) {
            $customers = Customer::where('created_by', '=', Auth::user()->getCreatedBy())->orderBy('id', 'DESC')->get();

            return view('customers.index')->with('customers', $customers);
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function create()
    {
        if (Auth::user()->can('Create Customer')) {
            return view('customers.create');
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function store(Request $request)
    {
        if (Auth::user()->can('Create Customer')) {
            $validator = Validator::make(
                $request->all(),
                [
                    'name' => 'required|max:120',
                    'email' => 'required|email|max:100|unique:customers,email,NULL,id,created_by,' . Auth::user()->getCreatedBy(),
                    // 'phone_number' => 'required|min:10|max:15',
                ]
            );

            if ($validator->fails()) {
                return redirect()->back()->with('error', $validator->errors()->first());
            }

            if (!empty($request->email)) {
                $customer_has_mail = Customer::Where('email', $request->email)->count();
                if ($customer_has_mail != 0) {
                    return redirect()->back()->with('error', __('The email has already been taken.'));
                }
            }

            $user = User::where('id', '=', Auth::user()->getCreatedBy())->first();

            $total_customer = Customer::where('created_by', '=', $user->getCreatedBy())->count();

            $plan = Plan::find($user->plan_id);


            if ($plan->max_customers == -1 || $total_customer < $plan->max_customers) {
                $customer['name']         = $request->name;
                $customer['email']        = $request->email;
                $customer['phone_number'] = $request->phone;
                $customer['address']      = $request->address;
                $customer['city']         = $request->city;
                $customer['state']        = $request->state;
                $customer['country']      = $request->country;
                $customer['zipcode']      = $request->zipcode;
                $customer['is_active']    = 1;
                $customer['created_by']   = $user->getCreatedBy();

                $customer = Customer::create($customer);

                try {
                    $customer->type = 'Customer';

                    $uArr = [
                        'app_name'  =>env('APP_NAME'),
                        'app_url'=> env('APP_URL'),
                        'customer_name' => $request->name,
                        'customer_email' =>$request->email,
                        'customer_phone_number' =>$request->phone,
                        'customer_address' =>$request->address,
                        'customer_country'=> $request->country,
                        'customer_zipcode'=> $request->zipcode,
                      ];

                    //   Mail::to($customer->email)->send(new CustomerCreate($customer));
                      $resp = Utility::sendEmailTemplate('new_customer', [$customer->id => $customer->email], $uArr);
                //    dd($resp);

                } catch (\Exception $e) {

                    $smtp_error = "<br><span class='text-danger'>" . __('E-Mail has been not sent due to SMTP configuration') . '</span>';
                }

                // Twilio
                $setting  = Utility::settings(\Auth::user()->creatorId());
                if (isset($setting['twilio_customer_notification']) && $setting['twilio_customer_notification'] == 1) {
                    // $msg = __("New User created by") . ' ' . \Auth::user()->name . '.';
                    $uArr = [
                        'customer_name' => $request->name,
                        'customer_email' =>$request->email,
                        'customer_phone_number' =>$request->phone,
                        'user_name'  => \Auth::user()->name,

                    ];
                    // dd($request->phone_number,'new_customer',$uArr);
                    Utility::send_twilio_msg($request->phone,'new_customer',$uArr);
                }

                // Webhook
                $module = 'New Customer';
                $webhook =  Utility::webhookSetting($module);
                if ($webhook) {
                    $parameter = json_encode($customer);
                    // 1 parameter is  URL , 2 parameter is data , 3 parameter is method
                    $status = Utility::WebhookCall($webhook['url'], $parameter, $webhook['method']);
                    if ($status == true) {
                        return redirect()->route('customers.index')->with('success', __('customer successfully created!') . ((isset($smtp_error)) ? $smtp_error : ''));
                    } else {
                        return redirect()->back()->with('error', __('Webhook call failed.'));
                    }
                }

                return redirect()->route('customers.index')->with('success', __('Customer added successfully.') . ((isset($smtp_error)) ? $smtp_error : ''));
            } else {
                return redirect()->back()->with('error', __('Your customer limit is over, Please upgrade plan.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function show(Customer $customer)
    {
        return redirect()->back()->with('error', __('Permission denied.'));
    }

    public function edit(Customer $customer)
    {
        if (Auth::user()->can('Edit Customer')) {
            return view('customers.edit', compact('customer'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function update(Request $request, Customer $customer)
    {
        if (Auth::user()->can('Edit Customer')) {
            $validator = Validator::make(
                $request->all(),
                [
                    'name' => 'required|max:120',
                    'email' => 'required|email|max:100|unique:customers,email,' . $customer->id . ',id,created_by,' . Auth::user()->getCreatedBy(),
                    // 'phone_number' => 'required|min:10|max:15',
                ]
            );

            if ($validator->fails()) {
                return redirect()->back()->with('error', $validator->errors()->first());
            }

            if (!empty($request->email)) {
                $customer_has_mail = Customer::whereraw('email = "' . $request->email . ' " ')->whereraw('id != ' . $customer->id . '')->count();
                if ($customer_has_mail != 0) {
                    return redirect()->back()->with('error', __('The email has already been taken.'));
                }
            }

            $customer['name']         = $request->name;
            $customer['email']        = $request->email;
            $customer['phone_number'] = $request->phone;
            $customer['address']      = $request->address;
            $customer['city']         = $request->city;
            $customer['state']        = $request->state;
            $customer['country']      = $request->country;
            $customer['zipcode']      = $request->zipcode;
            $customer->save();

            return redirect()->route('customers.index')->with('success', __('Customer updated successfully.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function destroy(Customer $customer)
    {
        if (Auth::user()->can('Delete Customer')) {
            $customer->delete();

            return redirect()->route('customers.index')->with('success', __('Customer successfully deleted.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function searchCustomers(Request $request)
    {
        if (Auth::user()->can('Manage Customer')) {
            $customers = [];
            $search    = $request->search;
            if ($request->ajax() && isset($search) && !empty($search)) {
                $customers = Customer::select('id as value', 'name as label', 'email')->where('is_active', '=', 1)->where('created_by', '=', Auth::user()->getCreatedBy())->Where('name', 'LIKE', '%' . $search . '%')->orWhere('email', 'LIKE', '%' . $search . '%')->get();

                return json_encode($customers);
            }

            return $customers;
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function getCustomerEmail(Request $request)
    {
        if (Auth::user()->can('Manage Customer')) {
            $customer_email = [];
            if ($request->ajax()) {
                $customer_email = Customer::select(DB::Raw('IFNULL( email , "" ) as email'))->where('is_active', '=', 1)->where('customers.id', '=', $request->id)->where('customers.created_by', '=', Auth::user()->getCreatedBy())->get();

                return json_encode($customer_email);
            }

            return $customer_email;
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    public function export()
    {
        $name = 'customer_' . date('Y-m-d i:h:s');
        if (ob_get_level()) {
            ob_end_clean();
        }
        $data = Excel::download(new CustomerExport(), $name . '.xlsx');

        return $data;
    }

    public function importFile()
    {
        return view('customers.import');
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

    //     $customers = (new CustomerImport())->toArray(request()->file('file'))[0];

    //     $filteredcustomers = array_filter($customers, function ($row) {
    //         return !empty(array_filter($row, function ($value) {
    //             return $value !== null;
    //         }));
    //     });

    //     // Reset array keys to be sequential
    //     $filteredcustomers = array_values($filteredcustomers);

    //     $totalCustomer = count($filteredcustomers) - 1;
    //     $errorArray    = [];
    //     for ($i = 1; $i <= count($filteredcustomers) - 1; $i++) {
    //         $customer = $filteredcustomers[$i];

    //         $customerByEmail = Customer::where('email', $customer[1])->first();

    //         if (!empty($customerByEmail)) {
    //             $customerData = $customerByEmail;
    //         } else {
    //             $customerData = new Customer();
    //             // $customerData->customer_id      = $this->customerNumber();
    //         }

    //         $customerData->name             = $customer[0];
    //         $customerData->email            = $customer[1];
    //         $customerData->phone_number     = $customer[2];
    //         $customerData->address          = $customer[3];
    //         $customerData->city             = $customer[4];
    //         $customerData->state            = $customer[5];
    //         $customerData->country          = $customer[6];
    //         $customerData->zipcode          = $customer[7];
    //         $customerData->is_active        = 1;
    //         $customerData->created_by       = \Auth::user()->getCreatedBy();

    //         if (empty($customerData)) {
    //             $errorArray[] = $customerData;
    //         } else {
    //             $customerData->save();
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
    public function customerImportdata(Request $request)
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
 
        foreach ($file_data as $key => $row) {

            $customerByEmail = Customer::where('email', $row[$request['email']])->first();

            try {

                if(!empty($customerByEmail))
                {
                    $customerData = $customerByEmail;
                    $data['status'] = 'success';
                }
                else
                {
                    $customerData = new Customer();
                    // $customerData->customer_id      = $this->customerNumber();
                }

                $customerData->name             = $row[$request['name']];
                $customerData->email            = $row[$request['email']];
                $customerData->phone_number     = $row[$request['phone_number']];
                $customerData->address          = $row[$request['address']];
                $customerData->city             = $row[$request['city']];
                $customerData->state            = $row[$request['state']];
                $customerData->country          = $row[$request['country']];
                $customerData->zipcode          = $row[$request['zipcode']];
                $customerData->is_active        = 1;

                $customerData->created_by       = \Auth::user()->getCreatedBy();
                $customerData->save();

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

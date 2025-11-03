@extends('layouts.app')
@php
    $logo = \App\Models\Utility::get_file('uploads/payment_receipt/');
@endphp
@section('page-title')
    {{ __('Order Summary') }}
@endsection

@section('title')
    <div class="d-inline-block">
        <h5 class="h4 d-inline-block font-weight-400 mb-0">{{ __('Order Summary') }}</h5>
    </div>
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Home') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('plans.index') }}">{{ __('plan') }}</a></li>
    <li class="breadcrumb-item">{{ __('Order Summary') }}</li>
@endsection

@section('content')
    <div class="row">
        <!-- [ sample-page ] start -->
        <div class="col-sm-12">
            <div class="row">
                <div class="col-xl-3">
                    <div class="sticky-top" style="top:30px">
                        <div class="card ">
                            <div class="list-group list-group-flush" id="useradd-sidenav">

                                @if ($admin_payment_setting['is_manually_enabled'] == 'on')
                                    <a href="#manual_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Manually') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if ($admin_payment_setting['is_banktransfer_enabled'] == 'on' && !empty($admin_payment_setting['bank_details']))
                                    <a href="#banktransfer_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Bank Transfer') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (
                                    $admin_payment_setting['is_stripe_enabled'] == 'on' &&
                                        !empty($admin_payment_setting['stripe_key']) &&
                                        !empty($admin_payment_setting['stripe_secret']))
                                    <a href="#stripe_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Stripe') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (
                                    $admin_payment_setting['is_paypal_enabled'] == 'on' &&
                                        !empty($admin_payment_setting['paypal_client_id']) &&
                                        !empty($admin_payment_setting['paypal_secret_key']))
                                    <a href="#paypal_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Paypal') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (
                                    $admin_payment_setting['is_paystack_enabled'] == 'on' &&
                                        !empty($admin_payment_setting['paystack_public_key']) &&
                                        !empty($admin_payment_setting['paystack_secret_key']))
                                    <a href="#paystack_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Paystack') }}<div
                                            class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                                @endif


                                @if (isset($admin_payment_setting['is_flutterwave_enabled']) && $admin_payment_setting['is_flutterwave_enabled'] == 'on')
                                    <a href="#flutterwave_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Flutterwave') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (isset($admin_payment_setting['is_razorpay_enabled']) && $admin_payment_setting['is_razorpay_enabled'] == 'on')
                                    <a href="#razorpay_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Razorpay') }} <div
                                            class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                                @endif

                                @if (isset($admin_payment_setting['is_mercado_enabled']) && $admin_payment_setting['is_mercado_enabled'] == 'on')
                                    <a href="#mercado_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Mercado Pago') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (isset($admin_payment_setting['is_paytm_enabled']) && $admin_payment_setting['is_paytm_enabled'] == 'on')
                                    <a href="#paytm_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Paytm') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (isset($admin_payment_setting['is_mollie_enabled']) && $admin_payment_setting['is_mollie_enabled'] == 'on')
                                    <a href="#mollie_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Mollie') }}<div
                                            class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                                @endif



                                @if (isset($admin_payment_setting['is_skrill_enabled']) && $admin_payment_setting['is_skrill_enabled'] == 'on')
                                    <a href="#skrill_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Skrill') }}<div
                                            class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                                @endif

                                @if (isset($admin_payment_setting['is_coingate_enabled']) && $admin_payment_setting['is_coingate_enabled'] == 'on')
                                    <a href="#coingate_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Coingate') }}<div
                                            class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                                @endif

                                @if (isset($admin_payment_setting['is_paymentwall_enabled']) && $admin_payment_setting['is_paymentwall_enabled'] == 'on')
                                    <a href="#paymentwall_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Paymentwall') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (isset($admin_payment_setting['is_toyyibpay_enabled']) && $admin_payment_setting['is_toyyibpay_enabled'] == 'on')
                                    <a href="#toyyibpay_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Toyyibpay') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (isset($admin_payment_setting['is_payfast_enabled']) && $admin_payment_setting['is_payfast_enabled'] == 'on')
                                    <a href="#payfast_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('PayFast') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (isset($admin_payment_setting['is_iyzipay_enabled']) &&
                                        $admin_payment_setting['is_iyzipay_enabled'] == 'on' &&
                                        !empty($admin_payment_setting['iyzipay_api_key']) &&
                                        !empty($admin_payment_setting['iyzipay_secret_key']))
                                    <a href="#iyzipay_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('IyziPay') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (isset($admin_payment_setting['is_sspay_enabled']) &&
                                        $admin_payment_setting['is_sspay_enabled'] == 'on' &&
                                        !empty($admin_payment_setting['sspay_secret_key']) &&
                                        !empty($admin_payment_setting['sspay_category_code']))
                                    <a href="#sspay_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('SsPay') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (isset($admin_payment_setting['is_paytab_enabled']) &&
                                        $admin_payment_setting['is_paytab_enabled'] == 'on' &&
                                        !empty($admin_payment_setting['paytab_profile_id']) &&
                                        !empty($admin_payment_setting['paytab_server_key']) &&
                                        !empty($admin_payment_setting['paytab_region']))
                                    <a href="#paytab_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Paytab') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (isset($admin_payment_setting['is_benefit_enabled']) &&
                                        $admin_payment_setting['is_benefit_enabled'] == 'on' &&
                                        !empty($admin_payment_setting['benefit_api_key']) &&
                                        !empty($admin_payment_setting['benefit_secret_key']))
                                    <a href="#benefit_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Benefit') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (isset($admin_payment_setting['is_cashfree_enabled']) &&
                                        $admin_payment_setting['is_cashfree_enabled'] == 'on' &&
                                        !empty($admin_payment_setting['cashfree_api_key']) &&
                                        !empty($admin_payment_setting['cashfree_secret_key']))
                                    <a href="#cashfree_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Cashfree') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (isset($admin_payment_setting['is_aamarpay_enabled']) &&
                                        $admin_payment_setting['is_aamarpay_enabled'] == 'on' &&
                                        !empty($admin_payment_setting['aamarpay_store_id']) &&
                                        !empty($admin_payment_setting['aamarpay_signature_key']) &&
                                        !empty($admin_payment_setting['aamarpay_description']))
                                    <a href="#aamarpay_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Aamarpay') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (isset($admin_payment_setting['is_paytr_enabled']) &&
                                        $admin_payment_setting['is_paytr_enabled'] == 'on' &&
                                        !empty($admin_payment_setting['paytr_merchant_id']) &&
                                        !empty($admin_payment_setting['paytr_merchant_key']) &&
                                        !empty($admin_payment_setting['paytr_merchant_salt']))
                                    <a href="#paytr_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('PayTR') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (isset($admin_payment_setting['is_yookassa_enabled']) &&
                                        $admin_payment_setting['is_yookassa_enabled'] == 'on' &&
                                        !empty($admin_payment_setting['yookassa_shop_id']) &&
                                        !empty($admin_payment_setting['yookassa_secret']))
                                    <a href="#yookassa_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Yookassa') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (isset($admin_payment_setting['is_midtrans_enabled']) &&
                                        $admin_payment_setting['is_midtrans_enabled'] == 'on' &&
                                        !empty($admin_payment_setting['midtrans_secret']))
                                    <a href="#midtrans_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Midtrans') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (isset($admin_payment_setting['is_xendit_enabled']) &&
                                        $admin_payment_setting['is_xendit_enabled'] == 'on' &&
                                        !empty($admin_payment_setting['xendit_api']) &&
                                        !empty($admin_payment_setting['xendit_token']))
                                    <a href="#xendit_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Xendit') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (isset($admin_payment_setting['is_paiement_enabled']) && $admin_payment_setting['is_paiement_enabled'] == 'on')
                                    <a href="#paiement_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Paiement Pro') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (isset($admin_payment_setting['is_nepalste_enabled']) &&
                                        $admin_payment_setting['is_nepalste_enabled'] == 'on' &&
                                        !empty($admin_payment_setting['nepalste_public_key']) &&
                                        !empty($admin_payment_setting['nepalste_secret_key']))
                                    <a href="#nepalste_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Nepalste') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (isset($admin_payment_setting['is_cinetpay_enabled']) &&
                                        $admin_payment_setting['is_cinetpay_enabled'] == 'on' &&
                                        !empty($admin_payment_setting['cinetpay_api_key']) &&
                                        !empty($admin_payment_setting['cinetpay_secret_key']))
                                    <a href="#cinetpay_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Cinetpay') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (isset($admin_payment_setting['is_fedapay_enabled']) &&
                                        $admin_payment_setting['is_fedapay_enabled'] == 'on' &&
                                        !empty($admin_payment_setting['fedapay_secret_key']) &&
                                        !empty($admin_payment_setting['fedapay_public_key']))
                                    <a href="#fedapay_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('Fedapay') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (isset($admin_payment_setting['is_payhere_enabled']) &&
                                        $admin_payment_setting['is_payhere_enabled'] == 'on' &&
                                        !empty($admin_payment_setting['payhere_merchant_id']) &&
                                        !empty($admin_payment_setting['payhere_merchant_secret_key']) &&
                                        !empty($admin_payment_setting['payhere_app_id']) &&
                                        !empty($admin_payment_setting['payhere_app_secret_key']))
                                    <a href="#payhere_payment"
                                        class="list-group-item list-group-item-action border-0">{{ __('PayHere') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                @if (isset($admin_payment_setting['is_tap_enabled']) && $admin_payment_setting['is_tap_enabled'] == 'on')
                                    <a href="#tap_payment" class="list-group-item list-group-item-action border-0">
                                        {{ __('Tap') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                {{-- Authorizenet payment --}}
                                @if (isset($admin_payment_setting['is_authorizenet_enabled']) &&
                                        $admin_payment_setting['is_authorizenet_enabled'] == 'on')
                                    <a href="#authorizenet_payment"
                                        class="list-group-item list-group-item-action border-0">
                                        {{ __('AuthorizeNet') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                {{-- Khalti payment --}}
                                @if (isset($admin_payment_setting['is_khalti_enabled']) && $admin_payment_setting['is_khalti_enabled'] == 'on')
                                    <a href="#khalti_payment" class="list-group-item list-group-item-action border-0">
                                        {{ __('Khalti') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif

                                {{-- Ozow Payment --}}

                                @if (isset($admin_payment_setting['is_ozow_enabled']) && $admin_payment_setting['is_ozow_enabled'] == 'on')
                                    <a href="#tabs-33"
                                        class="list-group-item list-group-item-action border-0">{{ __('Ozow') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endif



                            </div>
                        </div>

                        <div class="mt-5">
                            <div class="card price-card price-1 wow animate__fadeInUp" data-wow-delay="0.2s"
                                style="
                                                                                                        visibility: visible;
                                                                                                        animation-delay: 0.2s;
                                                                                                        animation-name: fadeInUp;
                                                                                                      ">
                                <div class="card-body">
                                    <span class="price-badge bg-primary">{{ $plan->name }}</span>

                                    <span
                                        class="mb-2 f-w-600 p-price custom-p-price">{{ (isset($admin_payment_setting['currency_symbol']) ? $admin_payment_setting['currency_symbol'] : '$') . $plan->price }}<small
                                            class="text-sm">{{ __('Duration : ') . __(\App\Models\Plan::$arrDuration[$plan->duration]) }}</small></span>

                                    <ul class="list-unstyled my-5">
                                        <li>
                                            <span class="theme-avtar">
                                                <i class="text-primary ti ti-users"></i></span>
                                            {{ $plan->max_users == -1 ? __('Unlimited') : $plan->max_users }}
                                            {{ __('Users') }}
                                        </li>
                                        <li>
                                            <span class="theme-avtar">
                                                <i class="text-primary ti ti-users"></i></span>
                                            {{ $plan->max_customers == -1 ? __('Unlimited') : $plan->max_customers }}
                                            {{ __('Customers') }}
                                        </li>
                                        <li>
                                            <span class="theme-avtar">
                                                <i class="text-primary ti ti-users"></i></span>
                                            {{ $plan->max_vendors == -1 ? __('Unlimited') : $plan->max_vendors }}
                                            {{ __('Vendors') }}
                                        </li>
                                        <li>
                                            <span class="theme-avtar">
                                                <i class="text-primary ti ti-database"></i></span>
                                            {{ $plan->storage_limit == -1 ? __('Unlimited') : $plan->storage_limit . ' ' . __('MB') }}
                                            {{ __('Storage Limit') }}
                                        </li>
                                        <li>
                                            <span class="theme-avtar">
                                                <i class="text-primary fas fa-robot"></i></span>
                                            {{ $plan->enable_chatgpt == 'on' ? __('Enable') : __('Disable') }}
                                            {{ __('ChatGPT') }}
                                        </li>
                                    </ul>

                                </div>

                            </div>
                        </div>
                    </div>


                </div>
                <div class="col-xl-9">
                    @if ($admin_payment_setting['is_manually_enabled'] == 'on')
                        <div id="manual_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Manually') }}</h5>
                            </div>
                            <div class="tab-pane {{ ($admin_payment_setting['is_manually_enabled'] == 'on') == 'on' ? 'active' : '' }}"
                                id="manual_payment">
                                <div class="border p-3 mb-3 rounded stripe-payment-div">
                                    <div class="row">
                                        <div class="col-sm-8">
                                            <div class="custom-radio">
                                                <label
                                                    class="font-16 font-weight-bold">{{ __('Requesting manual payment for planned amount for the subscriptions plan.') }}</label>
                                            </div>
                                            <p class="mb-0 pt-1 text-sm">

                                            </p>
                                        </div>

                                    </div>
                                </div>

                                @if (\Auth::user()->plan_id != $plan->id)
                                    @if ($plan->id != 1)
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                @if (\Auth::user()->plan_requests != $plan->id)
                                                    <a href="{{ route('send.request', [\Illuminate\Support\Facades\Crypt::encrypt($plan->id)]) }}"
                                                        class="btn btn-xs btn-primary"
                                                        data-title="{{ __('Send Request') }}" data-bs-toggle="tooltip"
                                                        data-bs-placement="top"
                                                        data-bs-original-title="{{ __('Send Request') }}"
                                                        title="{{ __('Send Request') }}">
                                                        {{ __('Send Request') }}
                                                    </a>
                                                @else
                                                    <a href="{{ route('request.cancel', \Auth::user()->id) }}"
                                                        class="btn btn-xs btn-danger"
                                                        data-title="{{ __('Cancel Request') }}" data-bs-toggle="tooltip"
                                                        data-bs-placement="top"
                                                        data-bs-original-title="{{ __('Cancel Request') }}"
                                                        title="{{ __('Cancel Request') }}">
                                                        {{ __('Cancel Request') }}
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($admin_payment_setting['is_banktransfer_enabled'] == 'on' && !empty($admin_payment_setting['bank_details']))
                        <div id="banktransfer_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Bank Transfer') }}</h5>
                            </div>
                            <div class="tab-pane {{ ($admin_payment_setting['is_banktransfer_enabled'] == 'on' && !empty($admin_payment_setting['bank_details'])) == 'on' ? 'active' : '' }}"
                                id="banktransfer_payment">
                                <form role="form" action="{{ route('bank.post') }}" method="post"
                                    class="require-validation" enctype="multipart/form-data">
                                    @csrf

                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="custom-radio">
                                                    <b class="font-16 font-weight-bold">{{ __('Bank Details : ') }}</b>
                                                </div>
                                                <p class="mb-0 pt-1">
                                                    @if (isset($admin_payment_setting['bank_details']))
                                                        {!! $admin_payment_setting['bank_details'] !!}
                                                    @endif
                                                </p>
                                            </div>

                                            <div class="col-sm-6">
                                                <b>{{ Form::label('payment_receipt', __('Payment Receipt'), ['class' => 'col-form-label']) }}</b>
                                                <input type="file" class="form-control" name="payment_receipt"
                                                    id="file">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12 mt-2">
                                                <b>{{ __('Coupon') }} </b>
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <input type="text" id="banktransfer_coupon" name="coupon"
                                                            class="form-control coupon"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-2">
                                                        <a href="#"
                                                            class="btn btn-print-invoice btn-lg  btn-primary m-b-10 m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"> </i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-12">
                                                <div class="error" style="display: none;">
                                                    <div class='alert-danger alert'>
                                                        {{ __('Please correct the errors and try again.') }}</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <b>{{ __('Plan Price') }} :</b>
                                                {{ (isset($admin_payment_setting['currency_symbol']) ? $admin_payment_setting['currency_symbol'] : '$') . $plan->price }}
                                            </div>
                                            <div class="col-sm-6">
                                                <b>{{ __('Net Amount') }} : </b> <span
                                                    class="final-price">{{ isset($admin_payment_setting['currency_symbol']) ? $admin_payment_setting['currency_symbol'] : '$' }}{{ $plan->price }}</span>
                                                <br>
                                                <small>({{ __('After Coupon Apply') }})</small>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-sm-12 my-2 px-2">
                                        <div class="text-sm-right text-end">
                                            <input type="hidden" name="plan_id"
                                                value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                            <input type="submit" value="{{ __('Pay Now') }}"
                                                class="btn btn-xs btn-primary ">
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    @endif

                    @if (
                        $admin_payment_setting['is_stripe_enabled'] == 'on' &&
                            !empty($admin_payment_setting['stripe_key']) &&
                            !empty($admin_payment_setting['stripe_secret']))
                        <div id="stripe_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Stripe') }}</h5>
                            </div>
                            <div class="tab-pane {{ ($admin_payment_setting['is_stripe_enabled'] == 'on' && !empty($admin_payment_setting['stripe_key']) && !empty($admin_payment_setting['stripe_secret'])) == 'on' ? 'active' : '' }}"
                                id="stripe_payment">
                                <form role="form" action="{{ route('stripe.post') }}" method="post"
                                    class="require-validation" id="payment-form">
                                    @csrf
                                    <div class="border p-3 mb-3 rounded stripe-payment-div">
                                        <div class="row">
                                            <div class="col-sm-8">
                                                <div class="custom-radio">
                                                    <label
                                                        class="font-16 font-weight-bold">{{ __('Credit / Debit Card') }}</label>
                                                </div>
                                                <p class="mb-0 pt-1 text-sm">
                                                    {{ __('Safe money transfer using your bank account. We support Mastercard, Visa, Discover and American express.') }}
                                                </p>
                                            </div>

                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="card-name-on"
                                                        class="col-form-label text-dark">{{ __('Name on card') }}</label>
                                                    <input type="text" name="name" id="card-name-on"
                                                        class="form-control required"
                                                        placeholder="{{ \Auth::user()->name }}">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div id="card-element">
                                                    <!-- A Stripe Element will be inserted here. -->
                                                </div>
                                                <div id="card-errors" role="alert"></div>
                                            </div>
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <input type="text" id="stripe_coupon" name="coupon"
                                                            class="form-control coupon"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-2">
                                                        <a href="#"
                                                            class="btn btn-print-invoice btn-lg  btn-primary m-b-10 m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"> </i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-12">
                                                <div class="error" style="display: none;">
                                                    <div class='alert-danger alert'>
                                                        {{ __('Please correct the errors and try again.') }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 my-2 px-2">
                                        <div class="text-sm-right text-end">
                                            <input type="hidden" name="plan_id"
                                                value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                            <input type="submit" value="{{ __('Pay Now') }}"
                                                class="btn btn-xs btn-primary ">
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if (
                        $admin_payment_setting['is_paypal_enabled'] == 'on' &&
                            !empty($admin_payment_setting['paypal_client_id']) &&
                            !empty($admin_payment_setting['paypal_secret_key']))
                        <div id="paypal_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Paypal') }}</h5>
                            </div>
                            <div class="tab-pane {{ ($admin_payment_setting['is_stripe_enabled'] != 'on' && $admin_payment_setting['is_paypal_enabled'] == 'on' && !empty($admin_payment_setting['paypal_client_id']) && !empty($admin_payment_setting['paypal_secret_key'])) == 'on' ? 'active' : '' }}"
                                id="paypal_payment">
                                <form class="w3-container w3-display-middle w3-card-4" method="POST" id="payment-form"
                                    action="{{ route('plan.pay.with.paypal') }}">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="paypal_coupon"
                                                            class="form-control-label col-form-label">{{ __('Coupon') }}</label>
                                                        <input type="text" id="paypal_coupon" name="coupon"
                                                            class="form-control coupon"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="submit" value="{{ __('Pay Now') }}"
                                                    class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif
                    @if (
                        $admin_payment_setting['is_paystack_enabled'] == 'on' &&
                            !empty($admin_payment_setting['paystack_public_key']) &&
                            !empty($admin_payment_setting['paystack_secret_key']))
                        <div id="paystack_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Paystack') }}</h5>
                            </div>
                            <div class="tab-pane " id="paystack_payment">
                                <form class="w3-container w3-display-middle w3-card-4" method="POST"
                                    id="paystack-payment-form" action="{{ route('plan.pay.with.paystack') }}">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="paypal_coupon"
                                                            class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                        <input type="text" id="paystack_coupon" name="coupon"
                                                            class="form-control coupon" data-from="paystack"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="button" id="pay_with_paystack"
                                                    value="{{ __('Pay Now') }}" class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if (isset($admin_payment_setting['is_flutterwave_enabled']) && $admin_payment_setting['is_flutterwave_enabled'] == 'on')
                        <div id="flutterwave_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Flutterwave') }}</h5>
                            </div>
                            <div class="tab-pane " id="flutterwave_payment">
                                <form role="form" action="{{ route('plan.pay.with.flaterwave') }}" method="post"
                                    class="require-validation" id="flaterwave-payment-form">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="paypal_coupon"
                                                            class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                        <input type="text" id="flaterwave_coupon" name="coupon"
                                                            class="form-control coupon"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="button" id="pay_with_flaterwave"
                                                    value="{{ __('Pay Now') }}" class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if (isset($admin_payment_setting['is_razorpay_enabled']) && $admin_payment_setting['is_razorpay_enabled'] == 'on')
                        <div id="razorpay_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Razorpay') }} </h5>
                            </div>
                            <div class="tab-pane " id="razorpay_payment">

                                <form role="form" action="{{ route('plan.pay.with.razorpay') }}" method="post"
                                    class="require-validation" id="razorpay-payment-form">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="paypal_coupon"
                                                            class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                        <input type="text" id="razorpay_coupon" name="coupon"
                                                            class="form-control coupon" data-from="razorpay"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="button" id="pay_with_razorpay"
                                                    value="{{ __('Pay Now') }}" class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if (isset($admin_payment_setting['is_mercado_enabled']) && $admin_payment_setting['is_mercado_enabled'] == 'on')
                        <div id="mercado_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Mercado Pago') }}</h5>
                            </div>
                            <div class="tab-pane " id="mercado_payment">

                                <form role="form" action="{{ route('plan.pay.with.mercado') }}" method="post"
                                    class="require-validation" id="mercado-payment-form">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="paypal_coupon"
                                                            class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                        <input type="text" id="mercado_coupon" name="coupon"
                                                            col-form-label text-dark class="form-control coupon"
                                                            data-from="mercado"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="submit" id="pay_with_mercado" value="{{ __('Pay Now') }}"
                                                    class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif


                    @if (isset($admin_payment_setting['is_paytm_enabled']) && $admin_payment_setting['is_paytm_enabled'] == 'on')
                        <div id="paytm_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Paytm') }}</h5>
                            </div>
                            <div class="tab-pane " id="paytm_payment">

                                <form role="form" action="{{ route('plan.pay.with.paytm') }}" method="post"
                                    class="require-validation" id="paytm-payment-form">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="paypal_coupon"
                                                            class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                        <input type="text" id="paytm_coupon" name="coupon"
                                                            class="form-control coupon" data-from="paytm"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="flaterwave_coupon"
                                                        class="col-form-label text-dark">{{ __('Mobile Number') }}</label>
                                                    <input type="text" id="mobile" name="mobile"
                                                        class="form-control mobile" data-from="mobile"
                                                        placeholder="{{ __('Enter Mobile Number') }}" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="submit" id="pay_with_paytm" value="{{ __('Pay Now') }}"
                                                    class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if (isset($admin_payment_setting['is_mollie_enabled']) && $admin_payment_setting['is_mollie_enabled'] == 'on')
                        <div id="mollie_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Mollie') }}</h5>
                            </div>
                            <div class="tab-pane " id="mollie_payment">
                                <form role="form" action="{{ route('plan.pay.with.mollie') }}" method="post"
                                    class="require-validation" id="mollie-payment-form">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="d-flex align-items-center">
                                                <div class="form-group w-100">
                                                    <label for="paypal_coupon"
                                                        class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                    <input type="text" id="mollie_coupon" name="coupon"
                                                        class="form-control coupon" data-from="mollie"
                                                        placeholder="{{ __('Enter Coupon Code') }}">
                                                </div>

                                                <div class="form-group ms-3 mt-3">
                                                    <a href="#"
                                                        class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                        data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                            class="" data-feather="save"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="submit" id="pay_with_mollie" value="{{ __('Pay Now') }}"
                                                    class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif



                    @if (isset($admin_payment_setting['is_skrill_enabled']) && $admin_payment_setting['is_skrill_enabled'] == 'on')
                        <div id="skrill_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Skrill') }}</h5>
                            </div>
                            <div class="tab-pane " id="skrill_payment">
                                <form role="form" action="{{ route('plan.pay.with.skrill') }}" method="post"
                                    class="require-validation" id="skrill-payment-form">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="paypal_coupon"
                                                            class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                        <input type="text" id="skrill_coupon" name="coupon"
                                                            class="form-control coupon" data-from="skrill"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @php
                                        $skrill_data = [
                                            'transaction_id' => md5(
                                                date('Y-m-d') . strtotime('Y-m-d H:i:s') . 'user_id',
                                            ),
                                            'user_id' => 'user_id',
                                            'amount' => 'amount',
                                            'currency' => 'currency',
                                        ];
                                        session()->put('skrill_data', $skrill_data);
                                    @endphp
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="submit" id="pay_with_skrill" value="{{ __('Pay Now') }}"
                                                    class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif


                    @if (isset($admin_payment_setting['is_coingate_enabled']) && $admin_payment_setting['is_coingate_enabled'] == 'on')
                        <div id="coingate_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Coingate') }}</h5>
                            </div>
                            <div class="tab-pane " id="coingate_payment">

                                <form role="form" action="{{ route('plan.pay.with.coingate') }}" method="post"
                                    class="require-validation" id="coingate-payment-form">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="paypal_coupon"
                                                            class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                        <input type="text" id="coingate_coupon" name="coupon"
                                                            class="form-control coupon" data-from="coingate"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="submit" id="pay_with_coingate"
                                                    value="{{ __('Pay Now') }}" class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if (isset($admin_payment_setting['is_paymentwall_enabled']) && $admin_payment_setting['is_paymentwall_enabled'] == 'on')
                        <div id="paymentwall_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Paymentwall') }}</h5>
                            </div>
                            <div class="tab-pane " id="paymentwall_payment">
                                <form role="form" action="{{ route('paymentwall') }}" method="post"
                                    class="require-validation" id="coingate-payment-form">
                                    @csrf
                                    <input type="hidden" name="coupon" id="paymentwall_coupon" value="">
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <input type="hidden" name="total_price" id="paymentwall_total_price"
                                        value="{{ $plan->price }}" class="form-control">

                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="paymentwall_coupon"
                                                            class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                        <input type="text" id="paymentwall_coupon" name="coupon"
                                                            class="form-control coupon" data-from="paymentwall"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>

                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="submit" id="pay_with_paymentwall"
                                                    value="{{ __('Pay Now') }}" class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>

                            </div>
                        </div>
                    @endif

                    @if (isset($admin_payment_setting['is_toyyibpay_enabled']) && $admin_payment_setting['is_toyyibpay_enabled'] == 'on')
                        <div id="toyyibpay_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Toyyibpay') }}</h5>
                            </div>
                            <div class="tab-pane " id="toyyibpay_payment">
                                <form action="{{ route('plan.toyyibpaypayment') }}" method="post">
                                    @csrf
                                    <input type="hidden" name="coupon" id="toyyibpay_coupon" value="">
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <input type="hidden" name="total_price" value="{{ $plan->price }}"
                                        class="form-control">

                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="toyyibpay_coupon"
                                                            class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                        <input type="text" id="toyyibpay_coupon" name="coupon"
                                                            class="form-control coupon" data-from="toyyibpay"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>

                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="submit" id="pay_with_toyyibpay"
                                                    value="{{ __('Pay Now') }}" class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>

                            </div>
                        </div>
                    @endif

                    @if (isset($admin_payment_setting['is_payfast_enabled']) && $admin_payment_setting['is_payfast_enabled'] == 'on')
                        <div id="payfast_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Payfast') }}</h5>
                            </div>
                            @if (
                                $admin_payment_setting['is_payfast_enabled'] == 'on' &&
                                    !empty($admin_payment_setting['payfast_merchant_id']) &&
                                    !empty($admin_payment_setting['payfast_merchant_key']) &&
                                    !empty($admin_payment_setting['payfast_signature']) &&
                                    !empty($admin_payment_setting['payfast_mode']))
                                <div
                                    {{ ($admin_payment_setting['is_payfast_enabled'] == 'on' && !empty($admin_payment_setting['payfast_merchant_id']) && !empty($admin_payment_setting['payfast_merchant_key'])) == 'on' ? 'active' : '' }}>
                                    @php
                                        $pfHost =
                                            $admin_payment_setting['payfast_mode'] == 'sandbox'
                                                ? 'sandbox.payfast.co.za'
                                                : 'www.payfast.co.za';
                                    @endphp
                                    <div class="tab-pane " id="payfast_payment">
                                        <form role="form" action={{ 'https://' . $pfHost . '/eng/process' }}
                                            method="post" class="require-validation" id="payfast-form">
                                            <div class="border p-3 mb-3 rounded ">

                                                <div class="row mt-3">
                                                    <div class="col-md-12">
                                                        <div class="d-flex align-items-center">
                                                            <div class="form-group w-100">
                                                                <label for="payfast_coupon"
                                                                    class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                                <input type="text" id="payfast_coupon" name="coupon"
                                                                    class="form-control coupon" data-from="payfast"
                                                                    placeholder="{{ __('Enter Coupon Code') }}">
                                                            </div>

                                                            <div class="form-group apply-payfast-btn-coupon ms-3 mt-3">
                                                                <a href="#"
                                                                    class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                                    data-bs-toggle="tooltip"
                                                                    title="{{ __('Apply') }}"><i class=""
                                                                        data-feather="save"></i></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-12 text-right payfast-coupon-tr" style="display: none">
                                                <b>{{ __('Coupon Discount') }}</b> : <b class="payfast-coupon-price"></b>
                                            </div>

                                            <div id="get-payfast-inputs"></div>

                                            <div class="form-group mt-3">
                                                <div class="col-sm-12  my-2 px-2">
                                                    <div class="text-sm-right text-end">
                                                        <input type="hidden" name="plan_id" id="plan_id"
                                                            value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                                        <button class="btn btn-xs btn btn-primary " type="submit"
                                                            id="pay_with_payfast">
                                                            {{ __('Pay Now') }}
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                        </form>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif


                    @if (
                        $admin_payment_setting['is_iyzipay_enabled'] == 'on' &&
                            !empty($admin_payment_setting['iyzipay_api_key']) &&
                            !empty($admin_payment_setting['iyzipay_secret_key']))
                        <div id="iyzipay_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('IyziPay') }}</h5>
                            </div>
                            <div class="tab-pane {{ ($admin_payment_setting['is_iyzipay_enabled'] == 'on' && !empty($admin_payment_setting['iyzipay_api_key']) && !empty($admin_payment_setting['iyzipay_secret_key'])) == 'on' ? 'active' : '' }}"
                                id="iyzipay_payment">
                                <form class="w3-container w3-display-middle w3-card-4" method="POST" id="payment-form"
                                    action="{{ route('iyzipay.payment.init') }}">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="iyzipay_coupon"
                                                            class="form-control-label col-form-label">{{ __('Coupon') }}</label>
                                                        <input type="text" id="iyzipay_coupon" name="coupon"
                                                            class="form-control coupon"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="submit" value="{{ __('Pay Now') }}"
                                                    class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif


                    @if (
                        $admin_payment_setting['is_sspay_enabled'] == 'on' &&
                            !empty($admin_payment_setting['sspay_secret_key']) &&
                            !empty($admin_payment_setting['sspay_category_code']))
                        <div id="sspay_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('SsPay') }}</h5>
                            </div>
                            <div class="tab-pane {{ ($admin_payment_setting['is_sspay_enabled'] == 'on' && !empty($admin_payment_setting['sspay_secret_key']) && !empty($admin_payment_setting['sspay_category_code'])) == 'on' ? 'active' : '' }}"
                                id="sspay_payment">
                                <form class="w3-container w3-display-middle w3-card-4" method="POST" id="payment-form"
                                    action="{{ route('plan.sspaypayment') }}">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="sspay_coupon"
                                                            class="form-control-label col-form-label">{{ __('Coupon') }}</label>
                                                        <input type="text" id="sspay_coupon" name="coupon"
                                                            class="form-control coupon"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="submit" value="{{ __('Pay Now') }}"
                                                    class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif


                    @if (
                        $admin_payment_setting['is_paytab_enabled'] == 'on' &&
                            !empty($admin_payment_setting['paytab_profile_id']) &&
                            !empty($admin_payment_setting['paytab_server_key']) &&
                            !empty($admin_payment_setting['paytab_region']))
                        <div id="paytab_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Paytab') }}</h5>
                            </div>
                            <div class="tab-pane {{ ($admin_payment_setting['is_paytab_enabled'] == 'on' && !empty($admin_payment_setting['paytab_profile_id']) && !empty($admin_payment_setting['paytab_server_key']) && !empty($admin_payment_setting['paytab_region'])) == 'on' ? 'active' : '' }}"
                                id="paytab_payment">
                                <form class="w3-container w3-display-middle w3-card-4" method="POST" id="payment-form"
                                    action="{{ route('plan.pay.with.paytab') }}">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="paytab_coupon"
                                                            class="form-control-label col-form-label">{{ __('Coupon') }}</label>
                                                        <input type="text" id="paytab_coupon" name="coupon"
                                                            class="form-control coupon"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="submit" value="{{ __('Pay Now') }}"
                                                    class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif


                    @if (
                        $admin_payment_setting['is_benefit_enabled'] == 'on' &&
                            !empty($admin_payment_setting['benefit_api_key']) &&
                            !empty($admin_payment_setting['benefit_secret_key']))
                        <div id="benefit_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Benefit') }}</h5>
                            </div>
                            <div class="tab-pane {{ ($admin_payment_setting['is_benefit_enabled'] == 'on' && !empty($admin_payment_setting['benefit_api_key']) && !empty($admin_payment_setting['benefit_secret_key'])) == 'on' ? 'active' : '' }}"
                                id="benefit_payment">
                                <form class="w3-container w3-display-middle w3-card-4" method="POST" id="payment-form"
                                    action="{{ route('benefit.initiate') }}">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="benefit_coupon"
                                                            class="form-control-label col-form-label">{{ __('Coupon') }}</label>
                                                        <input type="text" id="benefit_coupon" name="coupon"
                                                            class="form-control coupon"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="submit" value="{{ __('Pay Now') }}"
                                                    class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif


                    @if (
                        $admin_payment_setting['is_cashfree_enabled'] == 'on' &&
                            !empty($admin_payment_setting['cashfree_api_key']) &&
                            !empty($admin_payment_setting['cashfree_secret_key']))
                        <div id="cashfree_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Cashfree') }}</h5>
                            </div>
                            <div class="tab-pane {{ ($admin_payment_setting['is_cashfree_enabled'] == 'on' && !empty($admin_payment_setting['cashfree_api_key']) && !empty($admin_payment_setting['cashfree_secret_key'])) == 'on' ? 'active' : '' }}"
                                id="cashfree_payment">
                                <form class="w3-container w3-display-middle w3-card-4" method="POST" id="payment-form"
                                    action="{{ route('cashfree.payment') }}">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="cashfree_coupon"
                                                            class="form-control-label col-form-label">{{ __('Coupon') }}</label>
                                                        <input type="text" id="cashfree_coupon" name="coupon"
                                                            class="form-control coupon"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="submit" value="{{ __('Pay Now') }}"
                                                    class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif


                    @if (
                        $admin_payment_setting['is_aamarpay_enabled'] == 'on' &&
                            !empty($admin_payment_setting['aamarpay_store_id']) &&
                            !empty($admin_payment_setting['aamarpay_signature_key']) &&
                            !empty($admin_payment_setting['aamarpay_description']))
                        <div id="aamarpay_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Aamarpay') }}</h5>
                            </div>
                            <div class="tab-pane {{ ($admin_payment_setting['is_aamarpay_enabled'] == 'on' && !empty($admin_payment_setting['aamarpay_store_id']) && !empty($admin_payment_setting['aamarpay_signature_key']) && !empty($admin_payment_setting['aamarpay_description'])) == 'on' ? 'active' : '' }}"
                                id="aamarpay_payment">
                                <form class="w3-container w3-display-middle w3-card-4" method="POST"
                                    id="payment-form" action="{{ route('pay.aamarpay.payment') }}">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="aamarpay_coupon"
                                                            class="form-control-label col-form-label">{{ __('Coupon') }}</label>
                                                        <input type="text" id="aamarpay_coupon" name="coupon"
                                                            class="form-control coupon"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="submit" value="{{ __('Pay Now') }}"
                                                    class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif


                    @if (
                        $admin_payment_setting['is_paytr_enabled'] == 'on' &&
                            !empty($admin_payment_setting['paytr_merchant_id']) &&
                            !empty($admin_payment_setting['paytr_merchant_key']) &&
                            !empty($admin_payment_setting['paytr_merchant_salt']))
                        <div id="paytr_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('PayTR') }}</h5>
                            </div>
                            <div class="tab-pane {{ ($admin_payment_setting['is_paytr_enabled'] == 'on' && !empty($admin_payment_setting['paytr_merchant_id']) && !empty($admin_payment_setting['paytr_merchant_key']) && !empty($admin_payment_setting['paytr_merchant_salt'])) == 'on' ? 'active' : '' }}"
                                id="paytr_payment">
                                <form class="w3-container w3-display-middle w3-card-4" method="POST"
                                    id="payment-form" action="{{ route('pay.paytr.payment') }}">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="paytr_coupon"
                                                            class="form-control-label col-form-label">{{ __('Coupon') }}</label>
                                                        <input type="text" id="paytr_coupon" name="coupon"
                                                            class="form-control coupon"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="submit" value="{{ __('Pay Now') }}"
                                                    class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if (
                        $admin_payment_setting['is_yookassa_enabled'] == 'on' &&
                            !empty($admin_payment_setting['yookassa_shop_id']) &&
                            !empty($admin_payment_setting['yookassa_secret']))
                        <div id="yookassa_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Yookassa') }}</h5>
                            </div>
                            <div class="tab-pane {{ ($admin_payment_setting['is_yookassa_enabled'] == 'on' && !empty($admin_payment_setting['yookassa_shop_id']) && !empty($admin_payment_setting['yookassa_secret'])) == 'on' ? 'active' : '' }}"
                                id="yookassa_payment">
                                <form class="w3-container w3-display-middle w3-card-4" method="POST"
                                    id="payment-form" action="{{ route('plan.pay.with.yookassa') }}">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="yookassa_coupon"
                                                            class="form-control-label col-form-label">{{ __('Coupon') }}</label>
                                                        <input type="text" id="yookassa_coupon" name="coupon"
                                                            class="form-control coupon"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="submit" value="{{ __('Pay Now') }}"
                                                    class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if ($admin_payment_setting['is_midtrans_enabled'] == 'on' && !empty($admin_payment_setting['midtrans_secret']))
                        <div id="midtrans_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Midtrans') }}</h5>
                            </div>
                            <div class="tab-pane {{ ($admin_payment_setting['is_midtrans_enabled'] == 'on' && !empty($admin_payment_setting['midtrans_secret'])) == 'on' ? 'active' : '' }}"
                                id="midtrans_payment">
                                <form class="w3-container w3-display-middle w3-card-4" method="POST"
                                    id="payment-form" action="{{ route('plan.get.midtrans') }}">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="midtrans_coupon"
                                                            class="form-control-label col-form-label">{{ __('Coupon') }}</label>
                                                        <input type="text" id="midtrans_coupon" name="coupon"
                                                            class="form-control coupon"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="submit" value="{{ __('Pay Now') }}"
                                                    class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if (
                        $admin_payment_setting['is_xendit_enabled'] == 'on' &&
                            !empty($admin_payment_setting['xendit_api']) &&
                            !empty($admin_payment_setting['xendit_token']))
                        <div id="xendit_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Xendit') }}</h5>
                            </div>
                            <div class="tab-pane {{ ($admin_payment_setting['is_xendit_enabled'] == 'on' && !empty($admin_payment_setting['xendit_api']) && !empty($admin_payment_setting['xendit_token'])) == 'on' ? 'active' : '' }}"
                                id="xendit_payment">
                                <form class="w3-container w3-display-middle w3-card-4" method="POST"
                                    id="payment-form" action="{{ route('plan.xendit.payment') }}">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="xendit_coupon"
                                                            class="form-control-label col-form-label">{{ __('Coupon') }}</label>
                                                        <input type="text" id="xendit_coupon" name="coupon"
                                                            class="form-control coupon"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="submit" value="{{ __('Pay Now') }}"
                                                    class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    {{-- paiement --}}
                    @if (isset($admin_payment_setting['is_paiement_enabled']) && $admin_payment_setting['is_paiement_enabled'] == 'on')
                        <div id="paiement_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Paiement Pro') }}</h5>
                            </div>
                            <div class="tab-pane " id="paiement_payment">
                                <form role="form" action="{{ route('plan.paiement.payment') }}" method="post"
                                    class="require-validation" id="paiement_payment-form">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">

                                        <div class="row">

                                            <div class="form-group col-md-6" id="mobile_div">
                                                {{ Form::label('mobile_number', __('Mobile Number'), ['class' => 'form-label']) }}
                                                <input type="text" name="mobile_number"
                                                    class="form-control font-style mobile_number" id="mobile_number">
                                            </div>
                                            <div class="form-group col-md-6" id="channel_div">
                                                {{ Form::label('channel', __('Channel'), ['class' => 'form-label']) }}
                                                <input type="text" name="channel"
                                                    class="form-control font-style channel" id="channel">
                                                <small class="text-danger">Example : OMCIV2,MOMO,CARD,FLOOZ
                                                    ,PAYPAL</small>
                                            </div>


                                        </div>
                                        <div class="row">
                                            <div class="col-md-12 ">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="paiement_coupon"
                                                            class="form-control-label col-form-label">{{ __('Coupon') }}</label>
                                                        <input type="text" id="paiement_coupon" name="coupon"
                                                            class="form-control coupon"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="submit" value="{{ __('Pay Now') }}"
                                                    class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif
                    {{-- paiement over --}}

                    {{-- Nepalste --}}
                    @if (isset($admin_payment_setting['is_nepalste_enabled']) &&
                            $admin_payment_setting['is_nepalste_enabled'] == 'on' &&
                            !empty($admin_payment_setting['nepalste_public_key']) &&
                            !empty($admin_payment_setting['nepalste_secret_key']))
                        <div id="nepalste_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Nepalste') }}</h5>
                            </div>
                            <div class="tab-pane {{ ($admin_payment_setting['is_nepalste_enabled'] == 'on' && !empty($admin_payment_setting['nepalste_secret_key']) && !empty($admin_payment_setting['nepalste_public_key'])) == 'on' ? 'active' : '' }}"
                                id="nepalste_payment">
                                <form class="w3-container w3-display-middle w3-card-4" method="POST"
                                    id="payment-form" action="{{ route('plan.pay.with.nepalste') }}">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="nepalste_coupon"
                                                            class="form-control-label col-form-label">{{ __('Coupon') }}</label>
                                                        <input type="text" id="nepalste_coupon" name="coupon"
                                                            class="form-control coupon"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="submit" value="{{ __('Pay Now') }}"
                                                    class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif


                    {{-- Cinetpay --}}
                    @if (isset($admin_payment_setting['is_cinetpay_enabled']) &&
                            $admin_payment_setting['is_cinetpay_enabled'] == 'on' &&
                            !empty($admin_payment_setting['cinetpay_api_key']) &&
                            !empty($admin_payment_setting['cinetpay_secret_key']))
                        <div id="cinetpay_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Cinetpay') }}</h5>
                            </div>
                            <div class="tab-pane {{ ($admin_payment_setting['is_cinetpay_enabled'] == 'on' && !empty($admin_payment_setting['cinetpay_api_key']) && !empty($admin_payment_setting['cinetpay_secret_key'])) == 'on' ? 'active' : '' }}"
                                id="cinetpay_payment">
                                <form class="w3-container w3-display-middle w3-card-4" method="POST"
                                    id="payment-form" action="{{ route('plan.cinetpay.payment') }}">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="cinetpay_coupon"
                                                            class="form-control-label col-form-label">{{ __('Coupon') }}</label>
                                                        <input type="text" id="cinetpay_coupon" name="coupon"
                                                            class="form-control coupon"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="submit" value="{{ __('Pay Now') }}"
                                                    class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    {{-- Fedapay --}}

                    @if (isset($admin_payment_setting['is_fedapay_enabled']) &&
                            $admin_payment_setting['is_fedapay_enabled'] == 'on' &&
                            !empty($admin_payment_setting['fedapay_public_key']) &&
                            !empty($admin_payment_setting['fedapay_secret_key']))
                        <div id="fedapay_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Fedapay') }}</h5>
                            </div>
                            <div class="tab-pane {{ ($admin_payment_setting['is_fedapay_enabled'] == 'on' && !empty($admin_payment_setting['fedapay_public_key']) && !empty($admin_payment_setting['fedapay_secret_key'])) == 'on' ? 'active' : '' }}"
                                id="fedapay_payment">
                                <form class="w3-container w3-display-middle w3-card-4" method="POST"
                                    id="payment-form" action="{{ route('plan.pay.with.fedapay') }}">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="fedapay_coupon"
                                                            class="form-control-label col-form-label">{{ __('Coupon') }}</label>
                                                        <input type="text" id="fedapay_coupon" name="coupon"
                                                            class="form-control coupon"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="submit" value="{{ __('Pay Now') }}"
                                                    class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    {{-- Payhere --}}

                    @if (isset($admin_payment_setting['is_payhere_enabled']) &&
                            $admin_payment_setting['is_payhere_enabled'] == 'on' &&
                            !empty($admin_payment_setting['payhere_merchant_id']) &&
                            !empty($admin_payment_setting['payhere_merchant_secret_key']) &&
                            !empty($admin_payment_setting['payhere_app_id']) &&
                            !empty($admin_payment_setting['payhere_app_secret_key']))
                        <div id="payhere_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('PayHere') }}</h5>
                            </div>
                            <div class="tab-pane {{ ($admin_payment_setting['is_payhere_enabled'] == 'on' &&
                                !empty($admin_payment_setting['payhere_merchant_id']) &&
                                !empty($admin_payment_setting['payhere_merchant_secret_key']) &&
                                !empty($admin_payment_setting['payhere_app_id']) &&
                                !empty($admin_payment_setting['payhere_app_secret_key'])) == 'on'
                                ? 'active'
                                : '' }}"
                                id="payhere_payment">
                                <form class="w3-container w3-display-middle w3-card-4" method="POST"
                                    id="payment-form" action="{{ route('plan.pay.with.payhere') }}">
                                    @csrf
                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="payhere_coupon"
                                                            class="form-control-label col-form-label">{{ __('Coupon') }}</label>
                                                        <input type="text" id="payhere_coupon" name="coupon"
                                                            class="form-control coupon"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-sm-right text-end">
                                                <input type="submit" value="{{ __('Pay Now') }}"
                                                    class="btn btn-xs btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    {{-- tap payment --}}
                    @if (isset($admin_payment_setting['is_tap_enabled']) && $admin_payment_setting['is_tap_enabled'] == 'on')
                        <div id="tap_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Tap') }}</h5>
                            </div>
                            <div class="tab-pane" id="tap_payment">
                                <form role="form" action="{{ route('plan.pay.with.tap') }}" method="post"
                                    id="tap-payment-form" class="w3-container w3-display-middle w3-card-4">
                                    @csrf

                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="tap_coupon"
                                                            class="form-control-label col-form-label">{{ __('Coupon') }}</label>
                                                        <input type="text" id="tap_coupon" name="coupon"
                                                            class="form-control coupon"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-end">
                                                <input type="hidden" name="plan_id"
                                                    value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">

                                                <button class="btn btn-primary" type="submit" id="pay_with_tap">
                                                    {{ __('Pay Now') }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    <!-- AuthorizeNet Payment -->
                    @if (isset($admin_payment_setting['is_authorizenet_enabled']) &&
                            $admin_payment_setting['is_authorizenet_enabled'] == 'on')
                        <div id="authorizenet_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('AuthorizeNet') }}</h5>
                            </div>
                            <div class="tab-pane" id="authorizenet_payment">
                                <form role="form" action="{{ route('plan.pay.with.authorizenet') }}"
                                    method="post" id="authorizenet-payment-form"
                                    class="w3-container w3-display-middle w3-card-4">
                                    @csrf

                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="authorizenet_coupon"
                                                            class="form-control-label col-form-label">{{ __('Coupon') }}</label>
                                                        <input type="text" id="authorizenet_coupon" name="coupon"
                                                            class="form-control coupon"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-end">
                                                <input type="hidden" name="plan_id"
                                                    value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">

                                                <button class="btn btn-primary" type="submit"
                                                    id="pay_with_authorizenet">
                                                    {{ __('Pay Now') }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    <!-- Khalti Payment -->
                    @if (isset($admin_payment_setting['is_khalti_enabled']) && $admin_payment_setting['is_khalti_enabled'] == 'on')
                        <div id="khalti_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Khalti') }}</h5>
                            </div>
                            <div class="tab-pane" id="khalti_payment">
                                <form role="form" action="{{ route('plan.pay.with.khalti') }}" method="post"
                                    id="khalti-payment-form" class="w3-container w3-display-middle w3-card-4">
                                    @csrf

                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="khalti_coupon"
                                                            class="form-control-label col-form-label">{{ __('Coupon') }}</label>
                                                        <input type="text" id="khalti_coupon" name="coupon"
                                                            class="form-control coupon"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-end">
                                                <input type="hidden" name="plan_id" class="khalti_plan_id"
                                                    value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">

                                                <button class="btn btn-primary" type="submit" id="pay_with_khalti">
                                                    {{ __('Pay Now') }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    {{-- Ozow Payment --}}
                    @if (isset($admin_payment_setting['is_ozow_enabled']) && $admin_payment_setting['is_ozow_enabled'] == 'on')
                        <div id="ozow_payment" class="card">
                            <div class="card-header">
                                <h5>{{ __('Ozow') }}</h5>
                            </div>
                            <div class="tab-pane" id="ozow_payment">
                                <form role="form" action="{{ route('plan.pay.with.ozow') }}" method="post"
                                    id="ozow-payment-form" class="w3-container w3-display-middle w3-card-4">
                                    @csrf

                                    <input type="hidden" name="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-group w-100">
                                                        <label for="ozow_coupon"
                                                            class="form-control-label col-form-label">{{ __('Coupon') }}</label>
                                                        <input type="text" id="ozow_coupon" name="coupon"
                                                            class="form-control coupon"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                    <div class="form-group ms-3 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  mt-4 btn-primary  m-r-10 apply-coupon"
                                                            data-bs-toggle="tooltip" title="{{ __('Apply') }}"><i
                                                                class="" data-feather="save"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="col-sm-12 my-2 px-2">
                                            <div class="text-end">
                                                <input type="hidden" name="plan_id" class="ozow_plan_id"
                                                    value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">

                                                <button class="btn btn-primary" type="submit" id="pay_with_ozow">
                                                    {{ __('Pay Now') }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif




                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://js.stripe.com/v3/"></script>
    <script src="https://js.paystack.co/v1/inline.js"></script>
    <script src="https://api.ravepay.co/flwv3-pug/getpaidx/api/flwpbf-inline.js"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            $(document).on('click', '.apply-coupon', function(e) {
                e.preventDefault();

                var ele = $(this);
                var coupon = ele.closest('.row').find('.coupon');

                if (coupon.val() == '') {
                    coupon.focus();
                    return;
                }

                $.ajax({
                    url: '{{ route('apply.coupon') }}',
                    datType: 'json',
                    data: {
                        plan_id: '{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}',
                        coupon: coupon.val()
                    },
                    success: function(data) {
                        $('.final-price').text(data.final_price);
                        $('#stripe_coupon, #paypal_coupon').val(coupon.val());
                        if (ele.closest($('#payfast-form')).length == 1) {
                            get_payfast_status(data.price, coupon.val());

                        if (data.is_success) {
                            show_toastr('Success', data.message, 'success');
                        } else {
                            show_toastr('{{ __('Error') }}', data.message, 'error');
                        }
                    }
                })
            });
        });

        @if (
            $plan->price > 0.0 &&
                $admin_payment_setting['is_stripe_enabled'] == 'on' &&
                !empty($admin_payment_setting['stripe_key']) &&
                !empty($admin_payment_setting['stripe_secret']))
            var stripe = Stripe('{{ $admin_payment_setting['stripe_key'] }}');
            var elements = stripe.elements();

            // Custom styling can be passed to options when creating an Element.
            var style = {
                base: {
                    // Add your base input styles here. For example:
                    fontSize: '14px',
                    color: '#32325d',
                },
            };

            // Create an instance of the card Element.
            var card = elements.create('card', {
                style: style
            });

            // Add an instance of the card Element into the `card-element` <div>.
            card.mount('#card-element');

            // Create a token or display an error when the form is submitted.
            var form = document.getElementById('payment-form');
            form.addEventListener('submit', function(event) {
                event.preventDefault();

                stripe.createToken(card).then(function(result) {
                    if (result.error) {
                        show_toastr('Error', result.error.message, 'error');

                    } else {
                        // Send the token to your server.
                        stripeTokenHandler(result.token);
                    }
                });
            });

            function stripeTokenHandler(token) {
                // Insert the token ID into the form so it gets submitted to the server
                var form = document.getElementById('payment-form');
                var hiddenInput = document.createElement('input');
                hiddenInput.setAttribute('type', 'hidden');
                hiddenInput.setAttribute('name', 'stripeToken');
                hiddenInput.setAttribute('value', token.id);
                form.appendChild(hiddenInput);

                // Submit the form
                form.submit();
            }
        @endif

        @if (
            !empty($admin_payment_setting['is_paystack_enabled']) &&
                isset($admin_payment_setting['is_paystack_enabled']) &&
                $admin_payment_setting['is_paystack_enabled'] == 'on')
            $(document).on("click", "#pay_with_paystack", function() {
                $('#paystack-payment-form').ajaxForm(function(res) {
                    if (res.flag == 1) {
                        var paystack_callback = "{{ url('/plan/paystack') }}";
                        var order_id = '{{ time() }}';
                        var coupon_id = res.coupon;
                        var handler = PaystackPop.setup({
                            key: '{{ $admin_payment_setting['paystack_public_key'] }}',
                            email: res.email,
                            amount: res.total_price * 100,
                            currency: res.currency,
                            ref: 'pay_ref_id' + Math.floor((Math.random() * 1000000000) +
                                1
                            ), // generates a pseudo-unique reference. Please replace with a reference you generated. Or remove the line
                            // entirely so our API will generate one for you
                            metadata: {
                                custom_fields: [{
                                    display_name: "Email",
                                    variable_name: "email",
                                    value: res.email,
                                }]
                            },

                            callback: function(response) {

                                window.location.href = paystack_callback + '/' + response
                                    .reference + '/' + '{{ encrypt($plan->id) }}' +
                                    '?coupon_id=' + coupon_id
                            },
                            onClose: function() {
                                alert('window closed');
                            }
                        });
                        handler.openIframe();
                    } else if (res.flag == 2) {

                    } else {
                        show_toastr('Error', data.message, 'msg');
                    }

                }).submit();
            });
        @endif
        //    Flaterwave Payment
        @if (
            !empty($admin_payment_setting['is_flutterwave_enabled']) &&
                isset($admin_payment_setting['is_flutterwave_enabled']) &&
                $admin_payment_setting['is_flutterwave_enabled'] == 'on')
            $(document).on("click", "#pay_with_flaterwave", function() {
                $('#flaterwave-payment-form').ajaxForm(function(res) {
                    if (res.flag == 1) {
                        var coupon_id = res.coupon;
                        var API_publicKey = '{{ $admin_payment_setting['flutterwave_public_key'] }}';
                        var nowTim = "{{ date('d-m-Y-h-i-a') }}";
                        var flutter_callback = "{{ url('/plan/flaterwave') }}";
                        var x = getpaidSetup({
                            PBFPubKey: API_publicKey,
                            customer_email: '{{ Auth::user()->email }}',
                            amount: res.total_price,
                            currency: '{{ isset($admin_payment_setting['currency']) ? $admin_payment_setting['currency'] : 'USD' }}',
                            txref: nowTim + '__' + Math.floor((Math.random() * 1000000000)) +
                                'fluttpay_online-' + {{ date('Y-m-d') }},
                            meta: [{
                                metaname: "payment_id",
                                metavalue: "id"
                            }],
                            onclose: function() {},
                            callback: function(response) {
                                var txref = response.tx.txRef;
                                if (
                                    response.tx.chargeResponseCode == "00" ||
                                    response.tx.chargeResponseCode == "0"
                                ) {
                                    window.location.href = flutter_callback + '/' + txref +
                                        '/' +
                                        '{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}?coupon_id=' +
                                        coupon_id;
                                } else {
                                    // redirect to a failure page.
                                }
                                x
                                    .close(); // use this to close the modal immediately after payment.
                            }
                        });
                    } else if (res.flag == 2) {

                    } else {
                        show_toastr('Error', data.message, 'msg');
                    }

                }).submit();
            });
        @endif
        // Razorpay Payment
        @if (
            !empty($admin_payment_setting['is_razorpay_enabled']) &&
                isset($admin_payment_setting['is_razorpay_enabled']) &&
                $admin_payment_setting['is_razorpay_enabled'] == 'on')
            $(document).on("click", "#pay_with_razorpay", function() {
                $('#razorpay-payment-form').ajaxForm(function(res) {
                    if (res.flag == 1) {

                        var razorPay_callback = '{{ url('/plan/razorpay') }}';
                        var totalAmount = res.total_price * 100;
                        var coupon_id = res.coupon;
                        var options = {
                            "key": "{{ $admin_payment_setting['razorpay_public_key'] }}", // your Razorpay Key Id
                            "amount": totalAmount,
                            "name": 'Plan',
                            "currency": '{{ isset($admin_payment_setting['currency']) ? $admin_payment_setting['currency'] : 'USD' }}',
                            "description": "",
                            "handler": function(response) {
                                window.location.href = razorPay_callback + '/' + response
                                    .razorpay_payment_id + '/' +
                                    '{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}?coupon_id=' +
                                    coupon_id;
                            },
                            "theme": {
                                "color": "#528FF0"
                            }
                        };
                        var rzp1 = new Razorpay(options);
                        rzp1.open();
                    } else if (res.flag == 2) {

                    } else {
                        show_toastr('Error', data.message, 'msg');
                    }

                }).submit();
            });
        @endif
    </script>


    <script>
        $(document).ready(function() {
            get_payfast_status(amount = 0, coupon = null);
        });

        function get_payfast_status(amount, coupon) {
            var plan_id = $('#plan_id').val();

            $.ajax({
                url: '{{ route('payfast.payment') }}',
                method: 'POST',
                data: {
                    'plan_id': plan_id,
                    'coupon_amount': amount,
                    'coupon_code': coupon
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(data) {

                    if (data.success == true) {
                        $('#get-payfast-inputs').append(data.inputs);

                    } else {
                        show_toastr('Error', data.inputs, 'error')
                    }
                }
            });
        }
    </script>


    <script>
        var type = window.location.hash.substr(1);
        $('.list-group-item').removeClass('active');
        $('.list-group-item').removeClass('text-primary');
        if (type != '') {
            $('a[href="#' + type + '"]').addClass('active').removeClass('text-primary');
        } else {
            $('.list-group-item:eq(0)').addClass('active').removeClass('text-primary');
        }

        $(document).on('click', '.list-group-item', function() {
            $('.list-group-item').removeClass('active');
            $('.list-group-item').removeClass('text-primary');
            setTimeout(() => {
                $(this).addClass('active').removeClass('text-primary');
            }, 10);
        });

        var scrollSpy = new bootstrap.ScrollSpy(document.body, {
            target: '#useradd-sidenav',
            offset: 300
        })
    </script>

    <!-- Khalti Payment -->
    @if (isset($admin_payment_setting['is_khalti_enabled']) && $admin_payment_setting['is_khalti_enabled'] == 'on')
        <script src="https://khalti.s3.ap-south-1.amazonaws.com/KPG/dist/2020.12.17.0.0.0/khalti-checkout.iffe.js"></script>

        <script>
            var config = {
                "publicKey": "{{ isset($admin_payment_setting['khalti_public_key']) ? $admin_payment_setting['khalti_public_key'] : '' }}",
                "productIdentity": "1234567890",
                "productName": "demo",
                "productUrl": "{{ env('APP_URL') }}",
                "paymentPreference": [
                    "KHALTI",
                    "EBANKING",
                    "MOBILE_BANKING",
                    "CONNECT_IPS",
                    "SCT",
                ],
                "eventHandler": {
                    onSuccess(payload) {
                        if (payload.status == 200) {
                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-Token': '{{ csrf_token() }}'
                                }
                            });
                            $.ajax({
                                url: "{{ route('plan.get.khalti.status') }}",
                                method: 'POST',
                                data: {
                                    'payload': payload,
                                    'coupon_code': $('#khalti_coupon').val(),
                                    'plan_id': $('.khalti_plan_id').val(),
                                    'plan_frequency': $('.khalti_plan_frequency').val(),
                                },
                                beforeSend: function() {
                                    $(".loader-wrapper").removeClass('d-none');
                                },
                                success: function(data) {
                                    $(".loader-wrapper").addClass('d-none');
                                    if (data.status_code === 200) {
                                        show_toastr('Success', 'Payment Done Successfully', 'success');
                                        setTimeout(() => {
                                            window.location.href = "{{ route('plans.index') }}";
                                        }, 1000);
                                    } else {
                                        show_toastr('Error', 'Payment Failed', 'msg');
                                    }
                                },
                                error: function(err) {
                                    show_toastr('Error', err.response, 'msg');
                                },
                            });
                        }
                    },
                    onError(error) {
                        show_toastr('Error', error, 'msg')
                    },
                    onClose() {}
                }

            };

            var checkout = new KhaltiCheckout(config);
            var btn = document.getElementsByClassName("payment-btn")[0];
        </script>

        <script>
            $(document).on("click", "#pay_with_khalti", function(event) {
                event.preventDefault()
                var coupon_code = $('#khalti_coupon').val();
                var plan_id = $('.khalti_plan_id').val();
                var plan_frequency = $('.khalti_plan_frequency').val();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: "{{ route('plan.pay.with.khalti') }}",
                    method: 'POST',
                    data: {
                        'coupon_code': coupon_code,
                        'plan_id': plan_id,
                        'plan_frequency': plan_frequency,
                    },

                    beforeSend: function() {
                        $(".loader-wrapper").removeClass('d-none');
                    },
                    success: function(data) {
                        console.log(data);
                        $(".loader-wrapper").addClass('d-none');
                        if (data == 0) {
                            show_toastr('Success', 'Plan Successfully Activated', 'success');
                            setTimeout(() => {
                                window.location.href = '{{ route('plans.index') }}';
                            }, 1000);
                        } else {
                            let price = data * 100;
                            checkout.show({
                                amount: price
                            });
                        }
                    }
                });
            })
        </script>
    @endif
@endpush

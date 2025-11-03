@extends('layouts.app')
@php
    $logo = \App\Models\Utility::get_file('uploads/payment_receipt/');
    $admin_payment_setting = Utility::getAdminPaymentSetting();
@endphp
@section('page-title', __('Orders'))

@section('title')
    <div class="d-inline-block">
        <h5 class="h4 d-inline-block font-weight-400 mb-0">{{ __('Orders') }}</h5>
    </div>
@endsection


@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Home') }}</a></li>
    <li class="breadcrumb-item">{{ __('Orders') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header card-body table-border-style">

                    <div class="table-responsive">
                        <table class="table" id="pc-dt-simple" role="grid">
                            <thead>
                                <tr>
                                    <th>{{ __('Order Id') }}</th>
                                    <th>{{ __('Name') }}</th>
                                    <th>{{ __('Plan Name') }}</th>
                                    <th>{{ __('Price') }}</th>
                                    <th>{{ __('Type') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Coupon') }}</th>
                                    <th>{{ __('Date') }}</th>
                                    <th class="text-right">{{ __('Invoice') }}</th>
                                    @if (\Auth::user()->isSuperAdmin())
                                        <th>{{ __('Action') }}</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                    <tr>
                                        <td>{{ $order->order_id }}</td>
                                        <td>{{ ucfirst($order->user_name) }}</td>
                                        <td>{{ $order->plan_name }}</td>
                                        <td>{{ isset($admin_payment_setting['currency_symbol']) ? $admin_payment_setting['currency_symbol'] . number_format($order->price) : '$' . number_format($order->price) }}
                                        </td>
                                        <td>{{ $order->payment_type }}</td>
                                        <td>
                                            <span
                                                class="badge p-2 px-3 @if (
                                                    $order->payment_status == 'succeeded' ||
                                                        $order->payment_status == 'success' ||
                                                        $order->payment_status == 'successfull' ||
                                                        $order->payment_status == 'approved') ) bg-success @elseif($order->payment_status == 'Fail') bg-danger @else bg-warning @endif"
                                                style="width:83px">
                                                {{ ucfirst($order->payment_status) }}
                                            </span>
                                        </td>
                                        <td>{{ !empty($order->appliedCoupon->coupon_detail) ? (!empty($order->appliedCoupon->coupon_detail->code) ? $order->appliedCoupon->coupon_detail->code : '') : '' }}
                                        </td>
                                        <td>{{ $order->created_at->format('d M Y H:i:s') }}</td>
                                        <td class="text-right">
                                            @if ($order->payment_type == 'Bank Transfer')
                                                <a href="{{ $logo }}{{ $order->receipt }}" title="Invoice"
                                                    target="_blank" class="view-icon btn btn-outline-primary"><i
                                                        class="fas fa-file-invoice" style="font-size: 18px;"></i>
                                                    {{ __('Invoice') }}
                                                </a>
                                            @elseif (!empty($order->receipt))
                                                <a href="{{ $order->receipt }}" title="Invoice" target="_blank"
                                                    class="view-icon btn btn-outline-primary"><i class="fas fa-file-invoice"
                                                        style="font-size: 18px;"></i> {{ __('Invoice') }}
                                                </a>
                                            @endif

                                        </td>

                                        @if (\Auth::user()->isSuperAdmin())
                                            <td class="Action">

                                                @if ($order->payment_type == 'Bank Transfer' && $order->payment_status == 'pending')
                                                    <div class="action-btn bg-warning ms-2">
                                                        <a href="#" data-ajax-popup="true" data-bs-toggle="tooltip"
                                                            title='edit' data-title="{{ __('Payment Status') }}"
                                                            title="{{ __('Edit') }}" data-size="lg"
                                                            data-url="{{ route('orders.edit', $order->id) }}"
                                                            class="mx-3 btn btn-sm d-inline-flex align-items-center"><i
                                                                class="ti ti-caret-right text-white"> </i></a>
                                                    </div>
                                                @endif

                                                <div class="action-btn bg-danger ms-2">
                                                    <a href="#"
                                                        class="bs-pass-para mx-3 btn btn-sm d-inline-flex align-items-center bs-pass-para"
                                                        data-bs-toggle="tooltip" title="Delete" data-toggle="sweet-alert"
                                                        data-confirm="{{ __('Are You Sure?') }}"
                                                        data-text="{{ __('This action can not be undone. Do you want to continue?') }}"
                                                        data-confirm-yes="delete-form-{{ $order->id }}"
                                                        title="{{ __('Delete') }}">
                                                        <i class="ti ti-trash text-white"></i>
                                                    </a>
                                                    {!! Form::open([
                                                        'method' => 'DELETE',
                                                        'route' => ['orders.destroy', $order->id],
                                                        'id' => 'delete-form-' . $order->id,
                                                    ]) !!}
                                                    {!! Form::close() !!}
                                                </div>
                                                @php
                                                    $user = App\Models\User::find($order->user_id);
                                                @endphp
                                                @foreach ($userOrders as $userOrder)
                                                    @if ($user->plan_id == $order->plan_id && $order->order_id == $userOrder->order_id && $order->is_refund == 0)
                                                        <div class="badge bg-warning p-2 px-3 ms-2">
                                                            <a href="{{ route('order.refund', [$order->id, $order->user_id]) }}"
                                                                class="mx-3 align-items-center" data-bs-toggle="tooltip"
                                                                title="{{ __('Refund') }}"
                                                                data-original-title="{{ __('Refund') }}">
                                                                <span class ="text-white">{{ __('Refund') }}</span>
                                                            </a>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

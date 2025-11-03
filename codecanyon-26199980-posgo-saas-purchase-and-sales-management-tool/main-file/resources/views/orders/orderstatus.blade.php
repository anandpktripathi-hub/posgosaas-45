{{Form::model($order, array('route' => array('bankPaymentApproval.response', $order->id), 'method' => 'POST')) }}
<div class="modal-body">

    <div class="row">
        <div class="col-12">
            <div class="table-responsive">
            <table class="table">
                <tr>
                    <th>Order Id</th>
                    <td>{{$order->order_id}}</td>
                </tr>
                <tr>
                    <th>Plan Name</th>
                    <td>{{$order->plan_name}}</td>
                </tr>
                <tr>
                    <th>Plan Price</th>
                    <td>{{$order->price}}</td>
                </tr>
                <tr>
                    <th>Payment Type</th>
                    <td>{{$order->payment_type}}</td>
                </tr>
                <tr>
                    <th>Payment Status</th>
                    <td>{{$order->payment_status}}</td>
                </tr>
                <tr>
                    <th>Bank Details</th>
                    <td>
                        @if(isset($admin_payment_setting['bank_details']))
                            {!! $admin_payment_setting['bank_details'] !!}
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Payment Receipt</th>
                    <td><a href="{{ asset('storage/uploads/payment_receipt/'.$order->receipt) }}" class="btn btn-primary btn-sm" download><i class="ti ti-download" title="{{ __('Download') }}"></td>
                </tr>
            </table>
            </div>
        </div>   
    </div>
<div class="col-12">
    <div class="modal-footer border-0 p-0">
        {{ Form::hidden('payment_approval',null,['class' => 'payment_approval']) }}
        <input type="submit" class="btn btn-primary approvepayment_request_button" value="{{ __('Approval') }}">
        <input type="submit" class="btn btn-danger denypayment_request_button" value="{{ __('Reject') }}">
    </div>
</div>
{{ Form::close() }}

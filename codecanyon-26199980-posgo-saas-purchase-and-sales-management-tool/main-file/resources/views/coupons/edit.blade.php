{{Form::model($coupon, array('route' => array('coupons.update', $coupon->id), 'method' => 'PUT','class'=>'needs-validation','novalidate')) }}
<div class="modal-body">
    <div class="row">

        <div class="col-md-12">
            <a href="#" class="btn btn-primary btn-sm float-end" data-size="md" data-ajax-popup-over="true" data-url="{{ route('generate',['coupon']) }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Generate Coupon Name') }}" data-title="{{ __('Generate Coupon Name') }}">
                <i class="fas fa-robot"></i> {{ __('Generate With AI')}}
            </a>
        </div>

    <div class="form-group col-md-12">
        {{Form::label('name',__('Name') ,['class' => 'col-form-label']) }}<x-required></x-required>
        {{Form::text('name',null,array('class'=>'form-control font-style','placeholder'=>'Enter Name','required'=>'required'))}}
    </div>
    <div class="form-group col-md-6">
        {{Form::label('discount',__('Discount') ,['class' => 'col-form-label']) }}<x-required></x-required>
        {{Form::number('discount',null,array('class'=>'form-control coupon-discount','placeholder'=>'Enter Discount','required'=>'required','step'=>'0.01'))}}
        <span class="small">{{__('Note: Discount in Percentage')}}</span>
    </div>
    <div class="form-group col-md-6">
        {{Form::label('limit',__('Limit') ,['class' => 'col-form-label']) }}<x-required></x-required>
        {{Form::number('limit',null,array('class'=>'form-control coupon-limit','placeholder'=>'Enter Limit','required'=>'required'))}}
    </div>

    <div class="form-group col-md-12" id="auto">
        {{Form::label('code',__('Code') ,array('class'=>'col-form-label'))}}<x-required></x-required>
        <div class="input-group">
            {{Form::text('code',null,array('class'=>'form-control','id'=>'auto-code','placeholder'=>'Enter Coupon Code','required'=>'required'))}}
            <button class="btn btn-outline-primary" type="button" id="code-generate"><i class="fa fa-history pr-1"></i>{{__(' Generate')}}</button>
        </div>
    </div>

</div>
    <div class="modal-footer pb-0 pe-0">
    <button type="button" class="btn btn-secondary btn-light" d1ata-bs-dismiss="modal">{{ __('Cancel') }}</button>
    <input class="btn btn-primary" type="submit" value="{{ __('Update') }}">
</div>

{{ Form::close() }}


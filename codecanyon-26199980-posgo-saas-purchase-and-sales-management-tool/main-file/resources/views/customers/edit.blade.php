{{ Form::model($customer, ['route' => ['customers.update', $customer->id], 'method' => 'PUT','class'=>'needs-validation','novalidate']) }}
<div class="modal-body">
<div class="row">
    <div class="form-group col-md-6">
        {{ Form::label('name', __('Name'), ['class' => 'col-form-label']) }}<x-required></x-required>
        {{ Form::text('name', null, ['class' => 'form-control', 'placeholder' => __('Enter New Customer Name'), 'required'=>'required']) }}
    </div>
    <div class="form-group col-md-6">
        {{ Form::label('email', __('Email'), ['class' => 'col-form-label']) }}<x-required></x-required>
        {{ Form::email('email', null, ['class' => 'form-control', 'placeholder' => __('Enter New Email Address'), 'required'=>'required']) }}
    </div>
    <div class="col-md-6" style="padding-top: 11px">
        <x-Mobile label="{{__('Phone number')}}" placeholder="{{__('Enter phone number')}}" value="{{ old('phone', $customer->phone_number) }}" name="phone" divClass="" required></x-Mobile>
    </div>

    <div class="form-group col-md-6">
        {{ Form::label('address', __('Address'), ['class' => 'col-form-label']) }}<x-required></x-required>
        {{ Form::text('address', null, ['class' => 'form-control', 'placeholder' => __('Enter Address'), 'required'=>'required']) }}
    </div>
    <div class="form-group col-md-6">
        {{ Form::label('city', __('City'), ['class' => 'col-form-label']) }}<x-required></x-required>
        {{ Form::text('city', null, ['class' => 'form-control', 'maxlength' => '15', 'placeholder' => __('Enter City Name'), 'required'=>'required']) }}
    </div>

    <div class="form-group col-md-6">
        {{ Form::label('state', __('State'), ['class' => 'col-form-label']) }}<x-required></x-required>
        {{ Form::text('state', null, ['class' => 'form-control', 'maxlength' => '15', 'placeholder' => __('Enter State Name'), 'required'=>'required']) }}
    </div>

    <div class="form-group col-md-6">
        {{ Form::label('country', __('Country'), ['class' => 'col-form-label']) }}<x-required></x-required>
        {{ Form::text('country', null, ['class' => 'form-control', 'maxlength' => '15', 'placeholder' => __('Enter Country Name'), 'required'=>'required']) }}
    </div>

    <div class="form-group col-md-6">
        {{ Form::label('zipcode', __('Zipcode'), ['class' => 'col-form-label']) }}<x-required></x-required>
        {{ Form::text('zipcode', null, ['class' => 'form-control', 'maxlength' => '15', 'placeholder' => __('Enter Zipcode'), 'required'=>'required']) }}
    </div>
</div>
</div>

<div class="modal-footer">
    <button type="button" class="btn btn-secondary btn-light" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
    <input class="btn btn-primary" type="submit" value="{{ __('Update') }}">
</div>

{{ Form::close() }}

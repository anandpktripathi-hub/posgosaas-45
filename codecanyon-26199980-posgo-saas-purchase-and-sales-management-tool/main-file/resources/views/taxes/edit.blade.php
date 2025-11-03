{{ Form::model($tax, ['route' => ['taxes.update', $tax->id], 'method' => 'PUT','class'=>'needs-validation','novalidate']) }}

{{ Form::open(['url' => 'taxes']) }}

<div class="modal-body">
<div class="form-group">
    {{ Form::label('name', __('Name'), ['class' => 'col-form-label']) }}<x-required></x-required>
    {{ Form::text('name', null, ['class' => 'form-control', 'placeholder' => __('Edit Tax Name'), 'required' => '']) }}
</div>

<div class="form-group">
    {{ Form::label('percentage', __('Percentage'), ['class' => 'formUnits List
    -control-label']) }}<x-required></x-required>
    {{ Form::number('percentage', null, ['class' => 'form-control', 'placeholder' => __('Edit Tax Percentage'), 'step' => '0.01', 'required' => '']) }}
</div>
</div>

 <div class="modal-footer">
    <button type="button" class="btn btn-secondary btn-light" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
    <input class="btn btn-primary" type="submit" value="{{ __('Update') }}">
</div>

{{ Form::close() }}

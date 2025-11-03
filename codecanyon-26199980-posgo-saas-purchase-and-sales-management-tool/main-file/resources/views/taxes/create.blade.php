{{ Form::open(['url' => 'taxes','class'=>'needs-validation','novalidate']) }}
 <div class="modal-body">
<div class="form-group">
    {{ Form::label('name', __('Name'), ['class' => 'col-form-label']) }}<x-required></x-required>
    {{ Form::text('name', null, ['class' => 'form-control', 'placeholder' => __('Enter Tax Name'), 'required' => '']) }}
</div>

<div class="form-group">
    {{ Form::label('percentage', __('Percentage'), ['class' => 'col-form-label']) }}<x-required></x-required>
    {{ Form::number('percentage', null, ['class' => 'form-control', 'placeholder' => __('Enter Tax Percentage'), 'step' => '0.01', 'required' => '']) }}
</div>
</div>

</div>
<div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-light" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
        <input class="btn btn-primary" type="submit" value="{{ __('Create') }}">
    </div>

{{ Form::close() }}





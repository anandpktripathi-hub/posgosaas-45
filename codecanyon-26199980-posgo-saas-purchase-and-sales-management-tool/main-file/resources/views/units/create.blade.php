{{ Form::open(['url' => 'units','class'=>'needs-validation','novalidate']) }}
<div class="modal-body">
<div class="form-group">
    {{ Form::label('name', __('Unit Name'), ['class' => 'col-form-label']) }}<x-required></x-required>
    {{ Form::text('name', null, ['class' => 'form-control', 'required'=>'required','placeholder' => __('Enter New Unit Name')]) }}
</div>

<div class="form-group">
    {{ Form::label('shortname', __('Short Name'), ['class' => 'col-form-label']) }}<x-required></x-required>
    {{ Form::text('shortname', null, ['class' => 'form-control', 'required'=>'required','placeholder' => __('Enter Unit Short Name')]) }}
</div>
</div>


<div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-light" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
        <input class="btn btn-primary" type="submit" value="{{ __('Create') }}">
    </div>

{{ Form::close() }}

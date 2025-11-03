{{ Form::open(['url' => 'branchsalestargets','class'=>'needs-validation','novalidate']) }}
<div class="modal-body">
<div class="form-group">
    {{ Form::label('month', __('Month'),['class' => 'col-form-label']) }}<x-required></x-required>
    {{ Form::text('month', null, ['class' => 'form-control','required'=>'required', 'placeholder' => __('Select Month'), 'readonly' => '']) }}
</div>

@foreach($branches as $key => $branch)
    <div class="form-group">
        {{ Form::label('branch_'.$key, ucfirst($branch),['class' => 'col-form-label']) }}<x-required></x-required>
        {{ Form::hidden('branches[]', $key) }}
        {{ Form::number('amount[]', null, ['class' => 'form-control','required'=>'required', 'id'=>'branch_'.$key, 'placeholder' => __('Enter Target Amount'), 'step' => '0.01']) }}
    </div>
@endforeach
</div>

<div class="modal-footer">
    <button type="button" class="btn btn-secondary btn-light" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
    <input class="btn btn-primary" type="submit" value="{{ __('Create') }}">
</div>

{{ Form::close() }}


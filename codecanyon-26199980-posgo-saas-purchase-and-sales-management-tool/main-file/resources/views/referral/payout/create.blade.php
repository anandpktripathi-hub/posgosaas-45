{{ Form::open(['url' => 'referral_request']) }}

<div class="modal-body ">
        <div class="form-group col-md-12">
          
            <div class="form-group">
                {{ Form::label('requested_amount', __('Requested Amount'), ['class' => 'col-form-label']) }}
                {{ Form::number('requested_amount', $remainingAmount, ['class' => 'form-control', 'placeholder' => __('Enter Request Amount'), 'required' => 'required']) }}
            </div>

            {{ Form::hidden('requested_date', now()->toDateString()) }}
            {{ Form::hidden('company_name', $companyName) }}
            {{ Form::hidden('status', 'In Progress') }}

        </div>
</div>
<div class="modal-footer">

    <button type="button" class="btn btn-secondary btn-light" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
    <input class="btn btn-primary" type="submit" value="{{ __('Send') }}">
</div>
{{ Form::close() }}

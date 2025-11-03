{{ Form::model($plan, ['route' => ['plans.update', $plan->id], 'method' => 'PUT','class'=>'needs-validation','novalidate', 'enctype' => 'multipart/form-data']) }}
<div class="modal-body">
    <div class="row">
        <div class="col-md-12">
            <a href="#" class="btn btn-primary btn-sm float-end" data-size="md" data-ajax-popup-over="true"
                data-url="{{ route('generate', ['plan']) }}" data-bs-toggle="tooltip" data-bs-placement="top"
                title="{{ __('Generate Plan Name & Description') }}" data-title="{{ __('Generate Plan Details') }}">
                <i class="fas fa-robot"></i> {{ __('Generate With AI') }}
            </a>
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('name', __('Name'), ['class' => 'col-form-label']) }}<x-required></x-required>
            {{ Form::text('name', null, ['class' => 'form-control font-style', 'placeholder' => __('Enter Plan Name'), 'required' => 'required']) }}
        </div>
        @if ($plan->id != 1)
            <div class="form-group col-md-6">
                {{ Form::label('price', __('Price'), ['class' => 'col-form-label']) }}<x-required></x-required>
                {{ Form::number('price', null, ['class' => 'form-control', 'step' => '0.01', 'placeholder' => __('Enter Plan Price'), 'required' => 'required']) }}
            </div>
        @endif
        @if($plan->name != 'Free Plan')
        <div class="form-group col-md-6">
            {{ Form::label('duration', __('Duration'), ['class' => 'col-form-label']) }}<x-required></x-required>
            {!! Form::select('duration', $arrDuration, null, [
                'class' => 'form-control',
                'required' => 'required',
                'data-toggle' => 'select',
            ]) !!}
        </div>
        @endif
        <div class="form-group col-md-6">
            {{ Form::label('max_users', __('Maximum Users'), ['class' => 'col-form-label']) }}<x-required></x-required>
            {{ Form::number('max_users', null, ['class' => 'form-control max-users', 'required' => 'required']) }}
            <span class="small">{{ __('Note: "-1" for Unlimited') }}</span>
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('max_customers', __('Maximum Customers'), ['class' => 'col-form-label']) }}<x-required></x-required>
            {{ Form::number('max_customers', null, ['class' => 'form-control max-customers', 'required' => 'required']) }}
            <span class="small">{{ __('Note: "-1" for Unlimited') }}</span>
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('max_vendors', __('Maximum Vendors'), ['class' => 'col-form-label']) }}<x-required></x-required>
            {{ Form::number('max_vendors', null, ['class' => 'form-control max-vendors', 'required' => 'required']) }}
            <span class="small">{{ __('Note: "-1" for Unlimited') }}</span>
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('storage_limit', __('Maximum Storage Limit'), ['class' => 'col-form-label']) }}<x-required></x-required>
            <div class="input-group">
                {{ Form::number('storage_limit', null, ['class' => 'form-control storage-limit', 'required' => 'required']) }}
                <div class="input-group-append">
                    <span class="input-group-text" id="basic-addon2" style="height: 41.38px;">MB</span>
                </div>
            </div>
            <span class="small">{{ __('Note: Upload size ( In MB)') }}</span>{{-- {{__('Note: "-1" for Unlimited')}} , {{__('Upload size will be counted ( In MB)')}} --}}
        </div>
        {{-- ChatGPT --}}
        <div class="form-group col-md-6">
            <div class="custom-control form-switch form-group pt-5 chat-padding">
                <input type="checkbox" class="form-check-input" name="enable_chatgpt" id="enable_chatgpt"
                    style="font-size: initial;"
                    {{ isset($plan->enable_chatgpt) && $plan->enable_chatgpt == 'on' ? 'checked="checked"' : '' }}>
                <label class="custom-control-label form-check-label ms-1"
                    for="enable_chatgpt">{{ __('Enable Chatgpt') }}</label>
            </div>
        </div>

        @if($plan->name != 'Free Plan')
        <div class="col-md-6 mt-3 plan_price_div">
            <label class="form-check-label" for="trial"></label>
            <div class="form-group">
                <label for="trial" class="form-label">{{ __('Trial is enable(on/off)') }}</label>
                <div class="form-check form-switch custom-switch-v1 float-end">
                    <input type="checkbox" name="trial" class="form-check-input input-primary pointer" value="1"
                        id="trial" {{ $plan->trial == 1 ? ' checked ' : '' }}>
                    <label class="form-check-label" for="trial"></label>
                </div>
            </div>
        </div>
        @endif

        <div class="col-md-6  {{ $plan->trial == 1 ? '  ' : 'd-none' }} plan_div plan_price_div">
            <div class="form-group">
                {{ Form::label('trial_days', __('Trial Days'), ['class' => 'form-label']) }}
                {{ Form::number('trial_days', null, ['class' => 'form-control', 'placeholder' => __('Enter Trial days'), 'id' => 'trial_days']) }}
            </div>
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('description', __('Description'), ['class' => 'col-form-label']) }}
            {!! Form::textarea('description', null, ['class' => 'form-control', 'rows' => '2']) !!}
        </div>

    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary btn-light" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
    <input class="btn btn-primary" type="submit" value="{{ __('Update') }}">
</div>

{{ Form::close() }}

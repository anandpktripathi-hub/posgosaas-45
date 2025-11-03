{{ Form::open(['url' => 'users','class'=>'needs-validation','novalidate']) }}
<div class="modal-body">
    <div class="row mb-3">
        <div class="form-group col-md-6">
            {{ Form::label('name', __('Name'), ['class' => 'col-form-label']) }}<x-required></x-required><br>
            {{ Form::text('name', null, ['class' => 'form-control','required'=>'required', 'placeholder' => __('Enter New User Name')]) }}
        </div>

        <div class="form-group col-md-6">
            {{ Form::label('email', __('Email'), ['class' => 'col-form-label']) }}<x-required></x-required><br>
            {{ Form::email('email', null, ['class' => 'form-control','required'=>'required', 'placeholder' => __('Enter New Email Address')]) }}
        </div>

        @if (Auth::user()->parent_id != 0)
            <div class='form-group col-md-12'>
                <h5>{{ __('Assign Role') }}<x-required></x-required></h5>
                {{ Form::select('role', $roles, null, ['class' => 'form-control', 'required' => '']) }}
            </div>

            <div class="form-group col-md-6">
                {{ Form::label('branch_id', __('Branch'), ['class' => 'col-form-label']) }}<x-required></x-required><br>
                <div class="input-group">
                    {{ Form::select('branch_id', $branches, null, ['class' => 'form-control','required'=>'required', 'data-toggle' => 'select']) }}
                </div>
            </div>

            <div class="form-group col-md-6">
                {{ Form::label('cash_register_id', __('Cash Register'), ['class' => 'col-form-label']) }}<x-required></x-required><br>
                <div class="input-group">
                    {{ Form::select('cash_register_id', ['' => __('Select Cash Register')], null, ['class' => 'form-control','required'=>'required', 'data-toggle' => 'select']) }}
                </div>
            </div>
        @endif
        <div class="col-md-5 mb-3">
            <label for="password_switch">{{ __('Login is enable') }}</label>
            <div class="form-check form-switch custom-switch-v1 float-end">
                <input type="checkbox" name="password_switch" class="form-check-input input-primary pointer"
                    value="on" id="password_switch">
                <label class="form-check-label" for="password_switch"></label>
            </div>
        </div>
        <div class="form-group col-md-12 ps_div d-none">
            <div class="form-group">
                {{ Form::label('password', __('Password'), ['class' => 'col-form-label']) }}<br>
                {{ Form::password('password', ['class' => 'form-control', 'placeholder' => __('Enter New Password')]) }}
            </div>
        </div>

        <div class="form-group col-md-12 ps_div d-none">
            <div class="form-group">
                {{ Form::label('password_confirmation', __('Confirm Password'), ['class' => 'col-form-label']) }}<br>
                {{ Form::password('password_confirmation', ['class' => 'form-control','placeholder' => __('Confirm Password')]) }}
            </div>
        </div>
    </div>
</div>

<div class="modal-footer">
    <button type="button" class="btn btn-secondary btn-light" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
    <input class="btn btn-primary" type="submit" value="{{ __('Create') }}">
</div>

{{ Form::close() }}

{{ Form::model($user, ['route' => ['user.password.update', $user->id], 'method' => 'post','class'=>'needs-validation','novalidate']) }}

<div class="modal-body">
    <div class="row">
        <div class="form-group col-md-6">
            {{ Form::label('password', __('Password'), ['class' => 'col-form-label']) }}<x-required></x-required>
            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                name="password" required autocomplete="new-password" placeholder="Enter New Password">
            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('password_confirmation', __('Confirm Password'), ['class' => 'col-form-label']) }}<x-required></x-required>
            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required
                autocomplete="new-password" placeholder="Enter confirm password">
        </div>
    </div>
</div>


<div class="modal-footer">
    <button type="button" class="btn btn-secondary btn-light" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
    <input class="btn btn-primary" type="submit" value="{{ __('Update') }}">
</div>




{{ Form::close() }}

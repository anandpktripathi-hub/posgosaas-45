@extends('layouts.master')

@section('page-title')
    {{ __('Login') }}
@endsection
@php
    $settings = \App\Models\Utility::settings();
@endphp
@section('content')
        <div class="card">
            <div class="card-body">
                <div>
                    <h2 class="mb-3 f-w-600">{{ __('Login') }}</h2>
                </div>
                @if (Session::has('message'))
                    <div class="alert {{ Session::get('alert-class', 'alert-info') }} alert-dismissible fade show">
                        {{ Session::get('message') }}
                        <button type="button" class="btn-close mt-3" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <div class="custom-login-form">
                    <form method="POST" action="{{ route('login') }}" id="form_data" class="needs-validation" novalidate="">
                        @csrf
                        <div class="form-group mb-3">
                            <label class="form-label">{{ __('Email') }}</label>
                            <input id="email" type="email" placeholder="{{ __('Enter Your Email') }}"
                                   class="form-control @error('email') is-invalid @enderror" name="email"
                                   required autocomplete="email" autofocus>
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group mb-3 pss-field">
                            <label class="form-label">{{ __('Password') }}</label>
                            <input id="input-password" type="password" placeholder="{{ __('Enter Your Password') }}"
                                   class="form-control @error('password') is-invalid @enderror" name="password" required
                                   autocomplete="current-password">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group mb-4">
                            <div class="d-flex flex-wrap align-items-center justify-content-between">
                                <span>
                                    @if (Route::has('password.request'))
                                        <span>
                                            <a href="{{ route('password.request') }}" tabindex="0">{{ __('Forgot Your Password?') }}</a>
                                        </span>
                                    @endif
                                </span>
                            </div>
                        </div>

                        @if ($settings['recaptcha_module'] == 'yes')
                        @if (isset($settings['google_recaptcha_version']) && $settings['google_recaptcha_version'] == 'v2-checkbox')
                            <div class="form-group mb-4">
                                {!! NoCaptcha::display($settings['cust_darklayout'] == 'on' ? ['data-theme' => 'dark'] : []) !!}
                                @error('g-recaptcha-response')
                                    <span class="small text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        @else
                            <div class="form-group mb-4">
                                <input type="hidden" id="g-recaptcha-response" name="g-recaptcha-response" class="form-control">
                                @error('g-recaptcha-response')
                                    <span class="error small text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        @endif
                    @endif

    <div class="d-grid">
        <button type="submit" class="btn btn-primary btn-block mt-2" id="login_button">{{ __('Login') }}</button>
    </div>

    @if (Utility::getValByName('disable_signup_button') == 'on')
        <div class="my-4 text-center">
            <p>{{ __("Don't have an account?") }} <a href="{{ route('register', $lang) }}">{{ __('Register') }}</a></p>
        </div>
    @endif
</form>

@endsection
<script
  src="https://code.jquery.com/jquery-3.7.1.min.js"
  integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
  crossorigin="anonymous"></script>
@if (isset($settings['recaptcha_module']) && $settings['recaptcha_module'] == 'yes')
    @if (isset($settings['google_recaptcha_version']) && $settings['google_recaptcha_version'] == 'v2-checkbox')
        {!! NoCaptcha::renderJs() !!}
    @else
        <script src="https://www.google.com/recaptcha/api.js?render={{ $settings['google_recaptcha_key'] }}"></script>
        <script>
            $(document).ready(function() {
                grecaptcha.ready(function() {
                    grecaptcha.execute('{{ $settings['google_recaptcha_key'] }}', {
                        action: 'submit'
                    }).then(function(token) {
                        $('#g-recaptcha-response').val(token);
                    });
                });
            });
        </script>
    @endif
@endif

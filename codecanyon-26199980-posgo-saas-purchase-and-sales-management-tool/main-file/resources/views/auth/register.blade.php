@extends('layouts.master')
@section('page-title')
    {{ __('Register') }}
@endsection
@php
    $settings = \App\Models\Utility::settings();
    $setting = \Modules\LandingPage\Entities\LandingPageSetting::settings();
@endphp

@push('custom-scripts')
    @if ($settings['recaptcha_module'] == 'on')
        {!! NoCaptcha::renderJs() !!}
    @endif
@endpush
@if ($settings['cust_darklayout'] == 'on')
    <style>
        .g-recaptcha {
            filter: invert(1) hue-rotate(180deg) !important;
        }
    </style>
@endif
@section('content')
    <div class="card">
        <div class="card-body">
            @if (session('status'))
                <div class="mb-4 font-medium text-lg text-green-600 text-danger">
                    {{ __('Email SMTP settings does not configured so please contact to your site admin.') }}
                </div>
            @endif
            <div class="">
                <h2 class="mb-3 f-w-600">{{ __('Register') }}</h2>
            </div>
            <div class="custom-login-form">
                <form method="POST" action="{{ route('register',['plan'=>$plan]) }}" role="form" class="needs-validation" novalidate>
                    <input type="hidden" name="ref_code" value="{{$ref}}">
                    @csrf
                    <div class="">

                        <div class="form-group mb-3">
                            <label class="form-label">{{ __('Name') }}</label>
                            <input id="name" type="text" placeholder="{{ __('Enter Your User Name') }}"
                                class="form-control @error('name') is-invalid @enderror" name="name"
                                value="{{ old('name') }}" required autocomplete="name" autofocus>
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">{{ __('Email address') }}</label>
                            <input id="email" type="email" placeholder="{{ __('Enter Your E-Mail') }}"
                                class="form-control @error('email') is-invalid @enderror" name="email"
                                value="{{ old('email') }}" required autocomplete="email">
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">{{ __('Password') }}</label>
                            <input id="password" type="password" placeholder="{{ __('Enter Your Password') }}"
                                class="form-control @error('password') is-invalid @enderror" name="password" required
                                autocomplete="new-password">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">{{ __('Confirm Password') }}</label>
                            <input id="password-confirm" type="password" class="form-control"
                                placeholder="{{ __('Enter Confirm Password') }}" name="password_confirmation" required
                                autocomplete="new-password">
                            @error('password_confirmation')
                                <span class="error invalid-password_confirmation text-danger" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-check custom-checkbox">
                            <input type="checkbox" class="form-check-input" id="termsCheckbox" name="terms" required>
                            <label class="form-check-label text-sm" for="termsCheckbox">{{ __('I agree to the ') }}
                                @if (is_array(json_decode($setting['menubar_page'])) || is_object(json_decode($setting['menubar_page'])))
                                    @foreach (json_decode($setting['menubar_page']) as $key => $value)
                                        @if (in_array($value->menubar_page_name, ['Terms and Conditions']) && isset($value->template_name))
                                            <a href="{{ $value->template_name == 'page_content' ? route('custom.page', $value->page_slug) : $value->page_url }}"
                                                target="_blank">{{ $value->menubar_page_name }}</a>
                                        @endif
                                    @endforeach
                                    {{ __('and the ') }}
                                    @foreach (json_decode($setting['menubar_page']) as $key => $value)
                                        @if (in_array($value->menubar_page_name, ['Privacy Policy']) && isset($value->template_name))
                                            <a href="{{ $value->template_name == 'page_content' ? route('custom.page', $value->page_slug) : $value->page_url }}"
                                                target="_blank">{{ $value->menubar_page_name }}</a>
                                        @endif
                                    @endforeach
                                @endif
                            </label>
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
                            <button type="submit" class="btn btn-primary btn-block mt-2"
                                id="login_button">{{ __('Register') }}</button>
                        </div>
                        @if (Utility::getValByName('disable_signup_button') == 'on')
                            <div class="my-4 text-xs text-muted text-center">
                                <p>
                                    {{ __('Already have an account?') }} <a
                                        href="{{ route('login', $lang) }}">{{ __('Login') }}</a>
                                </p>

                            </div>
                        @endif

                    </div>
                </form>
            </div>
        </div>
    </div>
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

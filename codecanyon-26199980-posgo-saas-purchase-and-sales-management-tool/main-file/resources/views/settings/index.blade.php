@extends('layouts.app')

@php
    $logo = \App\Models\Utility::get_file('uploads/logo/');

    $color = 'theme-3';
    if (!empty($settings['color'])) {
        $color = $settings['color'];
    }
    $flag = !empty($settings['color_flag']) ? $settings['color_flag'] : '';
    $google_recaptcha_version = ['v2-checkbox' => __('v2'), 'v3' => __('v3')];
    $company_logo_dark = App\Models\Utility::getValByName('company_logo_dark');
    $company_logo_light = App\Models\Utility::getValByName('company_logo_light');
    $company_favicon = App\Models\Utility::getValByName('company_favicon');

    $SITE_RTL = $settings['SITE_RTL'];
    if ($SITE_RTL == '') {
        $SITE_RTL == 'off';
    }

    $file_type = config('files_types');
    $setting = App\Models\Utility::settings();

    $local_storage_validation = $setting['local_storage_validation'];
    $local_storage_validations = explode(',', $local_storage_validation);

    $s3_storage_validation = $setting['s3_storage_validation'];
    $s3_storage_validations = explode(',', $s3_storage_validation);

    $wasabi_storage_validation = $setting['wasabi_storage_validation'];
    $wasabi_storage_validations = explode(',', $wasabi_storage_validation);

    $seo_settings = \App\Models\Utility::settings(1);

@endphp
@section('page-title')
    {{ __('Settings') }}
@endsection

@section('title')
    <div class="d-inline-block">
        <h5 class="h4 d-inline-block font-weight-400 mb-0">{{ __('Settings') }}</h5>
    </div>
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Home') }}</a></li>
    <li class="breadcrumb-item">{{ __('Settings') }}</li>
@endsection



@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="row">
                <div class="col-xl-3">
                    <div class="card sticky-top " style="top:30px">
                        <div class="list-group list-group-flush" id="useradd-sidenav">
                            @if (Auth::user()->isUsers())
                                <a href="#brand-settings"
                                    class="list-group-item list-group-item-action border-0">{{ __('Brand Settings') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endif

                            @if (Auth::user()->isSuperAdmin())
                                @can('Email Settings')
                                    <a href="#email-settings"
                                        class="list-group-item list-group-item-action border-0">{{ __('Application / Email Settings') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endcan
                            @endif



                            @if (Auth::user()->isSuperAdmin())
                                <a href="#payment-settings"
                                    class="list-group-item list-group-item-action border-0">{{ __('Payment Settings') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endif

                            @if (Auth::user()->isSuperAdmin())
                                <a href="#recaptcha-settings"
                                    class="list-group-item list-group-item-action border-0">{{ __('ReCaptcha Settings') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endif

                            @if (Auth::user()->isUsers())
                                @can('System Settings')
                                    <a href="#system-settings"
                                        class="list-group-item list-group-item-action border-0">{{ __('System Settings') }}
                                        <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                    </a>
                                @endcan
                            @endif

                            @can('Billing Settings')
                                <a href="#owner-settings"
                                    class="list-group-item list-group-item-action border-0">{{ __('Company Settings') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endcan

                            @if (Auth::user()->parent_id == 1)
                                <a href="#twilio-settings"
                                    class="list-group-item list-group-item-action border-0">{{ __('Twilio Settings') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endif

                            @if (Auth::user()->parent_id == 1)
                                <a href="#email-settings"
                                    class="list-group-item list-group-item-action border-0">{{ __('Email Settings') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endif

                            @if (Auth::user()->parent_id == 1)
                                <a href="#email-notification-settings"
                                    class="list-group-item list-group-item-action border-0">{{ __('Email Notification Settings') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endif

                            @can('Billing Settings')
                                <a href="#invoice-footer-settings"
                                    class="list-group-item list-group-item-action border-0">{{ __('Invoice Footer Details') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endcan

                            @can('Manage Purchases')
                                <a href="#purchase-invoice-settings"
                                    class="list-group-item list-group-item-action border-0">{{ __('Purchase Invoice') }} <div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endcan

                            @can('Manage Sales')
                                <a href="#sale-invoice-settings"
                                    class="list-group-item list-group-item-action border-0">{{ __('Sale Invoice') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endcan

                            @can('Manage Quotations')
                                <a href="#quotation-invoice-settings"
                                    class="list-group-item list-group-item-action border-0">{{ __('Quotation Invoice') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endcan

                            @if (Auth::user()->parent_id == 1)
                                <a href="#google-calender"
                                    class="list-group-item list-group-item-action border-0">{{ __('Google Calendar Settings') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endif



                            @if (Auth::user()->isSuperAdmin())
                                <a href="#storage-settings"
                                    class="list-group-item list-group-item-action border-0">{{ __('Storage Settings') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endif

                            @if (Auth::user()->isSuperAdmin())
                                <a href="#seo"
                                    class="list-group-item list-group-item-action border-0">{{ __('SEO Settings') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endif

                            @if (Auth::user()->isSuperAdmin())
                                <a href="#cookie-settings"
                                    class="list-group-item list-group-item-action border-0">{{ __('Cookie Settings') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endif

                            @if (Auth::user()->isSuperAdmin())
                                <a href="#chatgpt-settings"
                                    class="list-group-item list-group-item-action border-0">{{ __('ChatGPT Settings') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endif

                            @if (Auth::user()->isSuperAdmin())
                                <a href="#cache"
                                    class="list-group-item list-group-item-action border-0">{{ __('Cache Settings') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endif

                            @if (Auth::user()->parent_id == 1)
                                <a href="#webhook-settings"
                                    class="list-group-item list-group-item-action border-0">{{ __('Webhook Settings') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endif


                        </div>
                    </div>
                </div>

                <div class="col-xl-9">
                    <div id="brand-settings" class="active">
                        @if (Auth::user()->isUsers())
                            {{ Form::open(['url' => 'settings', 'method' => 'POST', 'enctype' => 'multipart/form-data']) }}
                            <div class="card ">
                                <div class="card-header">
                                    <h5>{{ __('Brand Settings') }}</h5>
                                    <small class="text-muted">{{ __('Edit your brand details') }}</small>
                                </div>
                                <div class="card-body ">
                                    <div class="row">
                                        <div class="col-lg-12 col-sm-12 col-md-12">
                                            <div class=" setting-card">
                                                <div class="row mt-2">
                                                    @if (Auth::user()->isSuperAdmin())
                                                        <div class="col-lg-4 col-sm-6 col-md-6">
                                                            <div class="card">
                                                                <div class="card-header">
                                                                    <h5>{{ __('Logo dark') }}</h5>
                                                                </div>
                                                                <div class="card-body pt-0">
                                                                    <div class=" setting-card">
                                                                        <div class="logo-content mt-4 setting-logo">
                                                                            <a href="{{ $logo . (isset($logo_dark) && !empty($logo_dark) ? $logo_dark : 'logo-dark.png') . '?timestamp=' . time() }}"
                                                                                target="_blank">
                                                                                <img id="blah" alt="your image"
                                                                                    src="{{ $logo . (isset($logo_dark) && !empty($logo_dark) ? $logo_dark : 'logo-dark.png') . '?timestamp=' . time() }}"
                                                                                    width="150px" height="47px"
                                                                                    class="big-logo">
                                                                            </a>

                                                                        </div>
                                                                        <div class="choose-files mt-5">
                                                                            <label for="logo_dark">
                                                                                <div class=" bg-primary edit-logo_dark"> <i
                                                                                        class="ti ti-upload px-1"></i>{{ __('Choose file here') }}
                                                                                </div>
                                                                                <input type="file"
                                                                                    class="form-control file d-none"
                                                                                    name="logo_dark" id="logo_dark"
                                                                                    data-filename="edit-logo_dark"
                                                                                    accept=".jpeg,.jpg,.png"
                                                                                    onchange="document.getElementById('blah').src = window.URL.createObjectURL(this.files[0])">

                                                                            </label>
                                                                        </div>
                                                                        @error('logo_dark')
                                                                            <div class="row">
                                                                                <span class="invalid-logo_light"
                                                                                    role="alert">
                                                                                    <strong
                                                                                        class="text-danger">{{ $message }}</strong>
                                                                                </span>
                                                                            </div>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-sm-6 col-md-6">
                                                            <div class="card">
                                                                <div class="card-header">
                                                                    <h5>{{ __('Logo Light') }}</h5>
                                                                </div>
                                                                <div class="card-body pt-0">
                                                                    <div class=" setting-card">
                                                                        <div class="logo-content mt-4 setting-logo">
                                                                            <a href="{{ $logo . (isset($logo_light) && !empty($logo_light) ? $logo_light : 'logo-light.png') . '?timestamp=' . time() }}"
                                                                                target="_blank">
                                                                                <img id="blah1" alt="your image"
                                                                                    src="{{ $logo . (isset($logo_light) && !empty($logo_light) ? $logo_light : 'logo-light.png') . '?timestamp=' . time() }}"
                                                                                    width="150px" height="47px"
                                                                                    class="big-logo img_setting">
                                                                            </a>

                                                                        </div>
                                                                        <div class="choose-files mt-5">
                                                                            <label for="logo_light">
                                                                                <div class=" bg-primary edit-logo_light">
                                                                                    <i
                                                                                        class="ti ti-upload px-1"></i>{{ __('Choose file here') }}
                                                                                </div>
                                                                                <input type="file"
                                                                                    class="form-control file d-none"
                                                                                    name="logo_light" id="logo_light"
                                                                                    data-filename="edit-logo_light"
                                                                                    onchange="document.getElementById('blah1').src = window.URL.createObjectURL(this.files[0])">
                                                                            </label>

                                                                        </div>
                                                                        @error('logo_light')
                                                                            <div class="row">
                                                                                <span class="invalid-logo_light"
                                                                                    role="alert">
                                                                                    <strong
                                                                                        class="text-danger">{{ $message }}</strong>
                                                                                </span>
                                                                            </div>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-4 col-sm-6 col-md-6">
                                                            <div class="card">
                                                                <div class="card-header">
                                                                    <h5>{{ __('Favicon') }}</h5>
                                                                </div>
                                                                <div class="card-body pt-0">
                                                                    <div class=" setting-card">
                                                                        <div class="logo-content mt-4 setting-logo">
                                                                            <a href="{{ $logo . (isset($company_favicon) && !empty($company_favicon) ? $company_favicon : 'favicon.png') . '?timestamp=' . time() }}"
                                                                                target="_blank">
                                                                                <img id="blah2" alt="your image"
                                                                                    src="{{ $logo . (isset($company_favicon) && !empty($company_favicon) ? $company_favicon : 'favicon.png') . '?timestamp=' . time() }}"
                                                                                    width="80px" height="70px"
                                                                                    class="big-logo img_setting">
                                                                            </a>

                                                                        </div>
                                                                        <div class="choose-files mt-5">
                                                                            <label for="favicon">
                                                                                <div class=" bg-primary favicon "> <i
                                                                                        class="ti ti-upload px-1"></i>{{ __('Choose file here') }}
                                                                                </div>
                                                                                <input type="file"
                                                                                    class="form-control file d-none"
                                                                                    name="favicon" id="favicon"
                                                                                    data-filename="edit-favicon"
                                                                                    onchange="document.getElementById('blah2').src = window.URL.createObjectURL(this.files[0])">
                                                                            </label>
                                                                        </div>
                                                                        @error('favicon')
                                                                            <div class="row">
                                                                                <span class="invalid-favicon" role="alert">
                                                                                    <strong
                                                                                        class="text-danger">{{ $message }}</strong>
                                                                                </span>
                                                                            </div>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <div class="col-lg-4 col-sm-6 col-md-6 dashboard-card">
                                                            <div class="card">
                                                                <div class="card-header">
                                                                    <h5>{{ __('Logo dark') }}</h5>
                                                                </div>
                                                                <div class="card-body pt-0">
                                                                    <div class=" setting-card">
                                                                        <div class="logo-content mt-4">
                                                                            <a href="{{ $logo . (isset($company_logo_dark) && !empty($company_logo_dark) ? $company_logo_dark : 'logo-dark.png') . '?timestamp=' . time() }}"
                                                                                target="_blank">
                                                                                <img id="blah" alt="your image"
                                                                                    src="{{ $logo . (isset($company_logo_dark) && !empty($company_logo_dark) ? $company_logo_dark : 'logo-dark.png') . '?timestamp=' . time() }}"
                                                                                    width="150px" height="47px"
                                                                                    class="big-logo">
                                                                            </a>
                                                                        </div>
                                                                        <div class="choose-files mt-5">
                                                                            <label for="company_logo">
                                                                                <div
                                                                                    class=" bg-primary company_logo_update m-auto">
                                                                                    <i
                                                                                        class="ti ti-upload px-1"></i>{{ __('Choose file here') }}
                                                                                </div>
                                                                                <input type="file"
                                                                                    name="company_logo_dark"
                                                                                    id="company_logo"
                                                                                    class="form-control file"
                                                                                    data-filename="company_logo_update"
                                                                                    onchange="document.getElementById('blah').src = window.URL.createObjectURL(this.files[0])">

                                                                                <!-- <input type="file" name="company_logo_dark" id="company_logo" class="form-control file" data-filename="company_logo_update"> -->
                                                                            </label>
                                                                        </div>
                                                                        @error('company_logo_dark')
                                                                            <div class="row">
                                                                                <span class="invalid-logo" role="alert">
                                                                                    <strong
                                                                                        class="text-danger">{{ $message }}</strong>
                                                                                </span>
                                                                            </div>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-sm-6 col-md-6 dashboard-card">
                                                            <div class="card">
                                                                <div class="card-header">
                                                                    <h5>{{ __('Logo Light') }}</h5>
                                                                </div>
                                                                <div class="card-body pt-0">
                                                                    <div class=" setting-card">
                                                                        <div class="logo-content mt-4">
                                                                            <a href="{{ $logo . (isset($company_logo_light) && !empty($company_logo_light) ? $company_logo_light : 'logo-light.png') . '?timestamp=' . time() }}"
                                                                                target="_blank">
                                                                                <img id="blah1" alt="your image"
                                                                                    src="{{ $logo . (isset($company_logo_light) && !empty($company_logo_light) ? $company_logo_light : 'logo-light.png') . '?timestamp=' . time() }}"
                                                                                    width="150px" height="47px"
                                                                                    class="big-logo img_setting">
                                                                            </a>
                                                                        </div>
                                                                        <div class="choose-files mt-5">
                                                                            <label for="company_logo_light">
                                                                                <div
                                                                                    class=" bg-primary dark_logo_update m-auto">
                                                                                    <i
                                                                                        class="ti ti-upload px-1"></i>{{ __('Choose file here') }}
                                                                                </div>
                                                                                <input type="file"
                                                                                    name="company_logo_light"
                                                                                    id="company_logo_light"
                                                                                    class="form-control file"
                                                                                    data-filename="dark_logo_update"
                                                                                    onchange="document.getElementById('blah1').src = window.URL.createObjectURL(this.files[0])">


                                                                                <!-- <input type="file" class="form-control file" name="company_logo_light" id="company_logo_light"
                                                                                                                                data-filename="dark_logo_update"> -->
                                                                            </label>
                                                                        </div>
                                                                        @error('company_logo_light')
                                                                            <div class="row">
                                                                                <span class="invalid-logo" role="alert">
                                                                                    <strong
                                                                                        class="text-danger">{{ $message }}</strong>
                                                                                </span>
                                                                            </div>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-sm-6 col-md-6 dashboard-card">
                                                            <div class="card">
                                                                <div class="card-header">
                                                                    <h5>{{ __('Favicon') }}</h5>
                                                                </div>
                                                                <div class="card-body pt-0">
                                                                    <div class=" setting-card">
                                                                        <div class="logo-content mt-4">
                                                                            <a href="{{ $logo . (isset($company_favicon) && !empty($company_favicon) ? $company_favicon : 'favicon.png') . '?timestamp=' . time() }}"
                                                                                target="_blank">
                                                                                <img id="blah2" alt="your image"
                                                                                    src="{{ $logo . (isset($company_favicon) && !empty($company_favicon) ? $company_favicon : 'favicon.png') . '?timestamp=' . time() }}"
                                                                                    width="80px" height="70px"
                                                                                    class="big-logo img_setting">
                                                                            </a>

                                                                            <!-- <img src="{{ $logo . '/' . (isset($company_favicon) && !empty($company_favicon) ? $company_favicon : 'favicon.png') }}" width="50px"
                                                                                                                            class="big-logo img_setting" width="150px"> -->
                                                                        </div>
                                                                        <div class="choose-files mt-4">
                                                                            <label for="company_favicon">
                                                                                <div
                                                                                    class="bg-primary company_favicon_update m-auto">
                                                                                    <i
                                                                                        class="ti ti-upload px-1"></i>{{ __('Choose file here') }}
                                                                                </div>
                                                                                <input type="file"
                                                                                    name="company_favicon"
                                                                                    id="company_favicon"
                                                                                    class="form-control file"
                                                                                    data-filename="company_favicon_update"
                                                                                    onchange="document.getElementById('blah2').src = window.URL.createObjectURL(this.files[0])">


                                                                                <!-- <input type="file" class="form-control file"  id="company_favicon" name="company_favicon"
                                                                                                                                data-filename="company_favicon_update"> -->
                                                                            </label>
                                                                        </div>
                                                                        @error('company_favicon')
                                                                            <div class="row">
                                                                                <span class="invalid-logo" role="alert">
                                                                                    <strong
                                                                                        class="text-danger">{{ $message }}</strong>
                                                                                </span>
                                                                            </div>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>


                                                        <div class="col-lg-4 col-sm-6 col-md-6">
                                                            <div class="form-group">
                                                                {{ Form::label('footer_text', __('Footer Text'), ['class' => 'col-form-label text-dark']) }}
                                                                {{ Form::text('footer_text', isset($settings['footer_text']) && !empty($settings['footer_text']) ? $settings['footer_text'] : env('FOOTER_TEXT'), ['class' => 'form-control', 'placeholder' => __('Footer Text')]) }}
                                                                @error('footer_text')
                                                                    <span class="invalid-footer_text" role="alert">
                                                                        <strong
                                                                            class="text-danger">{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-4 col-sm-6 col-md-6">
                                                            <div class="col switch-width">
                                                                <div class="form-group ml-2 mr-3">
                                                                    <div class="custom-control custom-switch">
                                                                        <label
                                                                            class="form-check-label col-form-label text-dark"
                                                                            for="SITE_RTL">{{ __('Enable RTL') }}</label>
                                                                        <br>
                                                                        <input type="checkbox" data-toggle="switchbutton"
                                                                            data-onstyle="primary" name="SITE_RTL"
                                                                            id="SITE_RTL"
                                                                            {{ Utility::getValByName('SITE_RTL') == 'on' ? 'checked="checked"' : '' }}>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                {{ Form::label('default_language', __('Default Language'), ['class' => 'col-form-label text-dark']) }}
                                                                <div class="changeLanguage">
                                                                    <select name="default_language" id="default_language"
                                                                        class="form-select form-control">
                                                                        @foreach (App\Models\Utility::languages() as $code => $language)
                                                                            <option
                                                                                @if (App\Models\Utility::getValByName('default_language') == $code) selected @endif
                                                                                value="{{ $code }}">
                                                                                {{ ucFirst($language) }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <h4 class="small-title">{{ __('Theme Customizer') }}</h4>
                                                        <div class="setting-card setting-logo-box p-3">
                                                            <div class="row">
                                                                <div class="col-4 ">
                                                                    <h6 class="mt-2">
                                                                        <i data-feather="credit-card"
                                                                            class="me-2"></i>{{ __('Primary color settings') }}
                                                                    </h6>
                                                                    <hr class="my-2" />
                                                                    <div class="color-wrp">
                                                                        <div class="theme-color themes-color">
                                                                            <a href="#!"
                                                                                class="themes-color-change {{ $settings['color'] == 'theme-1' ? 'active_color' : '' }}"
                                                                                data-value="theme-1"></a>
                                                                            <input type="radio"
                                                                                class="theme_color d-none" name="color"
                                                                                value="theme-1"
                                                                                {{ $settings['color'] == 'theme-1' ? 'checked' : '' }}>
                                                                            <a href="#!"
                                                                                class="themes-color-change {{ $settings['color'] == 'theme-2' ? 'active_color' : '' }}"
                                                                                data-value="theme-2"></a>
                                                                            <input type="radio"
                                                                                class="theme_color d-none" name="color"
                                                                                value="theme-2"
                                                                                {{ $settings['color'] == 'theme-2' ? 'checked' : '' }}>
                                                                            <a href="#!"
                                                                                class="themes-color-change {{ $settings['color'] == 'theme-3' ? 'active_color' : '' }}"
                                                                                data-value="theme-3"></a>
                                                                            <input type="radio"
                                                                                class="theme_color d-none" name="color"
                                                                                value="theme-3"
                                                                                {{ $settings['color'] == 'theme-3' ? 'checked' : '' }}>
                                                                            <a href="#!"
                                                                                class="themes-color-change {{ $settings['color'] == 'theme-4' ? 'active_color' : '' }}"
                                                                                data-value="theme-4"></a>
                                                                            <input type="radio"
                                                                                class="theme_color d-none" name="color"
                                                                                value="theme-4"
                                                                                {{ $settings['color'] == 'theme-4' ? 'checked' : '' }}>
                                                                            <a href="#!"
                                                                                class="themes-color-change {{ $settings['color'] == 'theme-5' ? 'active_color' : '' }}"
                                                                                data-value="theme-5"></a>
                                                                            <input type="radio"
                                                                                class="theme_color d-none" name="color"
                                                                                value="theme-5"
                                                                                {{ $settings['color'] == 'theme-5' ? 'checked' : '' }}>

                                                                            <a href="#!"
                                                                                class="themes-color-change {{ $settings['color'] == 'theme-6' ? 'active_color' : '' }}"
                                                                                data-value="theme-6"></a>
                                                                            <input type="radio"
                                                                                class="theme_color d-none" name="color"
                                                                                value="theme-6"
                                                                                {{ $settings['color'] == 'theme-6' ? 'checked' : '' }}>

                                                                            <a href="#!"
                                                                                class="themes-color-change {{ $settings['color'] == 'theme-7' ? 'active_color' : '' }}"
                                                                                data-value="theme-7"></a>
                                                                            <input type="radio"
                                                                                class="theme_color d-none" name="color"
                                                                                value="theme-7"
                                                                                {{ $settings['color'] == 'theme-7' ? 'checked' : '' }}>

                                                                            <a href="#!"
                                                                                class="themes-color-change {{ $settings['color'] == 'theme-8' ? 'active_color' : '' }}"
                                                                                data-value="theme-8"></a>
                                                                            <input type="radio"
                                                                                class="theme_color d-none" name="color"
                                                                                value="theme-8"
                                                                                {{ $settings['color'] == 'theme-8' ? 'checked' : '' }}>
                                                                            <a href="#!"
                                                                                class="themes-color-change {{ $settings['color'] == 'theme-9' ? 'active_color' : '' }}"
                                                                                data-value="theme-9"></a>
                                                                            <input type="radio"
                                                                                class="theme_color d-none" name="color"
                                                                                value="theme-9"
                                                                                {{ $settings['color'] == 'theme-9' ? 'checked' : '' }}>
                                                                            <a href="#!"
                                                                                class="themes-color-change {{ $settings['color'] == 'theme-10' ? 'active_color' : '' }}"
                                                                                data-value="theme-10"></a>
                                                                            <input type="radio"
                                                                                class="theme_color d-none" name="color"
                                                                                value="theme-10"
                                                                                {{ $settings['color'] == 'theme-10' ? 'checked' : '' }}>

                                                                        </div>

                                                                        <div class="color-picker-wrp">
                                                                            <input type="color"
                                                                                value="{{ $color ? $color : '' }}"
                                                                                class="colorPicker {{ isset($flag) && $flag == 'true' ? 'active_color' : '' }} image-input"
                                                                                name="custom_color"
                                                                                data-bs-toggle="tooltip"
                                                                                data-bs-placement="top" id="color-picker">
                                                                            <input type="hidden" name="custom-color"
                                                                                id="colorCode">
                                                                            <input type='hidden' name="color_flag"
                                                                                value={{ isset($flag) && $flag == 'true' ? 'true' : 'false' }}>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                                <div class="col-4 ">
                                                                    <h6 class="mt-2">
                                                                        <i data-feather="layout"
                                                                            class="me-2"></i>{{ __('Sidebar settings') }}
                                                                    </h6>


                                                                    <hr class="my-2 " />
                                                                    <div class="form-check form-switch p-0">
                                                                        <input type="hidden" name="cust_theme_bg"
                                                                            value="off" />
                                                                        <input type="checkbox"
                                                                            class="form-check-input ms-1"
                                                                            id="cust-theme-bg" name="cust_theme_bg"
                                                                            {{ Utility::getValByName('cust_theme_bg') == 'on' ? 'checked' : '' }} />
                                                                        <label class="form-check-label f-w-600 pl-1 ms-2"
                                                                            for="cust-theme-bg">{{ __('Transparent layout') }}</label>
                                                                    </div>
                                                                </div>

                                                                <div class="col-4">
                                                                    <h6 class="mt-2">
                                                                        <i data-feather="sun"
                                                                            class="me-2"></i>{{ __('Layout settings') }}
                                                                    </h6>
                                                                    <hr class="my-2 " />
                                                                    <div class="form-check form-switch p-0 mt-2 ">
                                                                        <input type="checkbox"
                                                                            class="form-check-input ms-1"
                                                                            id="cust-darklayout" name="cust_darklayout"
                                                                            {{ Utility::getValByName('cust_darklayout') == 'on' ? 'checked' : '' }} />
                                                                        <label class="form-check-label f-w-600 pl-1 ms-2"
                                                                            for="cust-darklayout">{{ __('Dark Layout') }}</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>


                                        </div>
                                    </div>

                                    @if (Auth::user()->isSuperAdmin())
                                        <div class="row ">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    {{ Form::label('app_name', __('App Name'), ['class' => 'col-form-label text-dark']) }}
                                                    {{ Form::text('app_name', isset($settings['app_name']) && !empty($settings['app_name']) ? $settings['app_name'] : env('APP_NAME'), ['class' => 'form-control', 'placeholder' => __('Footer Text')]) }}
                                                    @error('app_name')
                                                        <span class="invalid-app_name" role="alert">
                                                            <strong class="text-danger">{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group ">
                                                    {{ Form::label('footer_text', __('Footer Text'), ['class' => 'col-form-label text-dark']) }}
                                                    {{ Form::text('footer_text', isset($settings['footer_text']) && !empty($settings['footer_text']) ? $settings['footer_text'] : env('FOOTER_TEXT'), ['class' => 'form-control', 'placeholder' => __('Footer Text')]) }}
                                                    @error('footer_text')
                                                        <span class="invalid-footer_text" role="alert">
                                                            <strong class="text-danger">{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    {{ Form::label('default_language', __('Default Language'), ['class' => 'col-form-label text-dark']) }}
                                                    <div class="changeLanguage">
                                                        <select name="default_language" id="default_language"
                                                            class="form-select form-control">
                                                            @foreach (App\Models\Utility::languages() as $code => $language)
                                                                <option @if (App\Models\Utility::getValByName('default_language') == $code) selected @endif
                                                                    value="{{ $code }}">
                                                                    {{ ucFirst($language) }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-md-3 ">
                                                <div class="col switch-width">
                                                    <div class="form-group ml-2 mr-3">
                                                        <div class="custom-control custom-switch">
                                                            <label class="form-check-label col-form-label text-dark"
                                                                for="display_landing">{{ __('Enable Landing Page') }}</label>
                                                            <br>
                                                            <input type="checkbox" class="custom-control-input"
                                                                data-toggle="switchbutton" data-onstyle="primary"
                                                                name="display_landing" id="display_landing"
                                                                @if ($setting['display_landing'] == 'on') checked @endif>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-3 ">
                                                <div class="col switch-width">
                                                    <div class="form-group ml-2 mr-3">
                                                        <div class="custom-control custom-switch">
                                                            <label class="form-check-label col-form-label text-dark"
                                                                for="SITE_RTL">{{ __('Enable RTL') }}</label> <br>
                                                            <input type="checkbox" data-toggle="switchbutton"
                                                                data-onstyle="primary" name="SITE_RTL" id="SITE_RTL"
                                                                {{ Utility::getValByName('SITE_RTL') == 'on' ? 'checked="checked"' : '' }}>
                                                        </div>
                                                    </div>


                                                </div>
                                            </div>
                                            <div class="col-md-3 ">
                                                <div class="col switch-width">
                                                    <div class="form-group ml-2 mr-3">

                                                        <div class="custom-control custom-switch">
                                                            <label class="form-check-label col-form-label text-dark"
                                                                for="disable_signup_button">{{ __('Enable Sign-Up Page') }}</label><br>
                                                            <input type="checkbox" name="disable_signup_button"
                                                                class="form-check-input ms-0" id="disable_signup_button"
                                                                data-toggle="switchbutton"
                                                                {{ Utility::getValByName('disable_signup_button') == 'on' ? 'checked="checked"' : '' }}
                                                                data-onstyle="primary">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- <div class="col-3">
                                                                        <div class="custom-control custom-switch p-0">
                                                                            <div class="form-group ml-2 mr-3">
                                                                                <label class="col-form-label"
                                                                                    for="gdpr_cookie">{{ __('GDPR Notification') }}</label><br>
                                                                                <input type="checkbox"
                                                                                    class="form-check-input gdpr_fulltime gdpr_type"
                                                                                    data-toggle="switchbutton" data-onstyle="primary"
                                                                                    name="gdpr_cookie" id="gdpr_cookie"
                                                                                    {{ isset($settings['gdpr_cookie']) && $settings['gdpr_cookie'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            </div>
                                                                        </div>
                                                                    </div> -->

                                            <div class="col-md-3 ">
                                                <div class="col switch-width">
                                                    <div class="form-group ml-2 mr-3">
                                                        <div class="custom-control custom-switch">
                                                            <label class="form-check-label col-form-label text-dark"
                                                                for="email_verification">{{ __('Email Verification') }}</label><br>
                                                            <input type="checkbox" name="email_verification"
                                                                class="form-check-input ms-0" id="email_verification"
                                                                data-toggle="switchbutton"
                                                                {{ Utility::getValByName('email_verification') == 'on' ? 'checked="checked"' : '' }}
                                                                data-onstyle="primary">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <!-- <div class="form-group col-md-12">
                                                                    {{ Form::label('cookie_text', __('GDPR Cookie Text'), ['class' => 'gdpr_cookie_text form-label']) }}
                                                                    {!! Form::textarea(
                                                                        'cookie_text',
                                                                        isset($settings['cookie_text']) && $settings['cookie_text'] ? $settings['cookie_text'] : '',
                                                                        [
                                                                            'class' => 'form-control gdpr_cookie_text',
                                                                            'style' => 'display: hidden;resize: none;',
                                                                            'rows' => '2',
                                                                            'placeholder' => 'Enter Cookie Text',
                                                                        ],
                                                                    ) !!}
                                                                </div> -->

                                        <h4 class="small-title">{{ __('Theme Customizer') }}</h4>
                                        <div class="setting-card setting-logo-box p-3">
                                            <div class="row">
                                                <div class="col-4 my-auto">
                                                    <h6 class="mt-2">
                                                        <i data-feather="credit-card"
                                                            class="me-2"></i>{{ __('Primary color settings') }}
                                                    </h6>
                                                    <hr class="my-2" />
                                                    <div class="color-wrp">
                                                        <div class="theme-color themes-color">
                                                            <a href="#!"
                                                                class="themes-color-change {{ $settings['color'] == 'theme-1' ? 'active_color' : '' }}"
                                                                data-value="theme-1"></a>
                                                            <input type="radio" class="theme_color d-none"
                                                                name="color" value="theme-1"
                                                                {{ $settings['color'] == 'theme-1' ? 'checked' : '' }}>
                                                            <a href="#!"
                                                                class="themes-color-change {{ $settings['color'] == 'theme-2' ? 'active_color' : '' }}"
                                                                data-value="theme-2"></a>
                                                            <input type="radio" class="theme_color d-none"
                                                                name="color" value="theme-2"
                                                                {{ $settings['color'] == 'theme-2' ? 'checked' : '' }}>
                                                            <a href="#!"
                                                                class="themes-color-change {{ $settings['color'] == 'theme-3' ? 'active_color' : '' }}"
                                                                data-value="theme-3"></a>
                                                            <input type="radio" class="theme_color d-none"
                                                                name="color" value="theme-3"
                                                                {{ $settings['color'] == 'theme-3' ? 'checked' : '' }}>
                                                            <a href="#!"
                                                                class="themes-color-change {{ $settings['color'] == 'theme-4' ? 'active_color' : '' }}"
                                                                data-value="theme-4"></a>
                                                            <input type="radio" class="theme_color d-none"
                                                                name="color" value="theme-4"
                                                                {{ $settings['color'] == 'theme-4' ? 'checked' : '' }}>
                                                            <a href="#!"
                                                                class="themes-color-change {{ $settings['color'] == 'theme-5' ? 'active_color' : '' }}"
                                                                data-value="theme-5"></a>
                                                            <input type="radio" class="theme_color d-none"
                                                                name="color" value="theme-5"
                                                                {{ $settings['color'] == 'theme-5' ? 'checked' : '' }}>
                                                            <a href="#!"
                                                                class="themes-color-change {{ $settings['color'] == 'theme-6' ? 'active_color' : '' }}"
                                                                data-value="theme-6"></a>
                                                            <input type="radio" class="theme_color d-none"
                                                                name="color" value="theme-6"
                                                                {{ $settings['color'] == 'theme-6' ? 'checked' : '' }}>
                                                            <a href="#!"
                                                                class="themes-color-change {{ $settings['color'] == 'theme-7' ? 'active_color' : '' }}"
                                                                data-value="theme-7"></a>
                                                            <input type="radio" class="theme_color d-none"
                                                                name="color" value="theme-7"
                                                                {{ $settings['color'] == 'theme-7' ? 'checked' : '' }}>
                                                            <a href="#!"
                                                                class="themes-color-change {{ $settings['color'] == 'theme-8' ? 'active_color' : '' }}"
                                                                data-value="theme-8"></a>
                                                            <input type="radio" class="theme_color d-none"
                                                                name="color" value="theme-8"
                                                                {{ $settings['color'] == 'theme-8' ? 'checked' : '' }}>
                                                            <a href="#!"
                                                                class="themes-color-change {{ $settings['color'] == 'theme-9' ? 'active_color' : '' }}"
                                                                data-value="theme-9"></a>
                                                            <input type="radio" class="theme_color d-none"
                                                                name="color" value="theme-9"
                                                                {{ $settings['color'] == 'theme-9' ? 'checked' : '' }}>
                                                            <a href="#!"
                                                                class="themes-color-change {{ $settings['color'] == 'theme-10' ? 'active_color' : '' }}"
                                                                data-value="theme-10"></a>
                                                            <input type="radio" class="theme_color d-none"
                                                                name="color" value="theme-10"
                                                                {{ $settings['color'] == 'theme-10' ? 'checked' : '' }}>

                                                        </div>
                                                        <div class="color-picker-wrp ">
                                                            <input type="color" value="{{ $color ? $color : '' }}"
                                                                class="colorPicker {{ isset($flag) && $flag == 'true' ? 'active_color' : '' }}"
                                                                name="custom_color" id="color-picker">
                                                            <input type='hidden' name="color_flag"
                                                                value={{ isset($flag) && $flag == 'true' ? 'true' : 'false' }}>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-4 ">
                                                    <h6 class="mt-2">
                                                        <i data-feather="layout"
                                                            class="me-2"></i>{{ __('Sidebar settings') }}
                                                    </h6>

                                                    <hr class="my-2 " />
                                                    <div class="form-check form-switch p-0 ">
                                                        <input type="hidden" name="cust_theme_bg" value="off" />
                                                        <input type="checkbox" class="form-check-input ms-1"
                                                            id="cust-theme-bg" name="cust_theme_bg"
                                                            {{ Utility::getValByName('cust_theme_bg') == 'on' ? 'checked' : '' }} />
                                                        <label class="form-check-label f-w-600 pl-1 ms-2"
                                                            for="cust-theme-bg">{{ __('Transparent layout') }}</label>
                                                    </div>
                                                </div>
                                                <div class="col-4 ">
                                                    <h6 class="mt-2">
                                                        <i data-feather="sun"
                                                            class="me-2"></i>{{ __('Layout settings') }}
                                                    </h6>
                                                    <hr class="my-2 " />
                                                    <div class="form-check form-switch p-0 mt-2 ">
                                                        <input type="checkbox" class="form-check-input ms-1"
                                                            id="cust-darklayout" name="cust_darklayout"
                                                            {{ Utility::getValByName('cust_darklayout') == 'on' ? 'checked' : '' }} />
                                                        <label class="form-check-label f-w-600 pl-1 ms-2"
                                                            for="cust-darklayout">{{ __('Dark Layout') }}</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="card-footer pb-0 pe-0 ">
                                            <div class="col-sm-12 px-2">
                                                <div class="text-end">
                                                    {{ Form::submit(__('Save Changes'), ['class' => 'btn btn-xs btn-primary']) }}
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="card-footer pb-0 pe-0">
                                            <div class="col-sm-12 px-2 pe-0">
                                                <div class="text-end">
                                                    {{ Form::submit(__('Save Changes'), ['class' => 'btn btn-xs btn-primary']) }}
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                </div>

                            </div>
                            {{ Form::close() }}
                        @endif

                        @if (Auth::user()->isSuperAdmin())
                            @can('Email Settings')
                                <div id="email-settings" class="card">
                                    <div class="email-setting-wrap ">
                                        {{ Form::open(['route' => 'general.settings', 'method' => 'POST']) }}

                                        <div class="card-header">
                                            <h3 class="h5">{{ __('Email Settings') }}</h3>
                                            <p class="text-sm">
                                                {{ __('(This SMTP will be used for system-level email sending. Additionally, if a company user does not set their SMTP, then this SMTP will be used for sending emails.)') }}
                                            </p>
                                        </div>

                                        <div class="row card-body pb-0">
                                            <div class="form-group col-md-4">
                                                {{ Form::label('mail_driver', __('Mail Driver'), ['class' => 'col-form-label text-dark']) }}
                                                {{ Form::text('mail_driver', isset($settings['MAIL_DRIVER']) && !empty($settings['MAIL_DRIVER']) ? $settings['MAIL_DRIVER'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail Driver')]) }}
                                                @error('mail_driver')
                                                    <span class="invalid-mail_driver" role="alert">
                                                        <strong class="text-danger">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-4">
                                                {{ Form::label('mail_host', __('Mail Host'), ['class' => 'col-form-label text-dark']) }}
                                                {{ Form::text('mail_host', isset($settings['MAIL_HOST']) && !empty($settings['MAIL_HOST']) ? $settings['MAIL_HOST'] : '', ['class' => 'form-control ', 'placeholder' => __('Enter Mail Host')]) }}
                                                @error('mail_host')
                                                    <span class="invalid-mail_driver" role="alert">
                                                        <strong class="text-danger">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-4">
                                                {{ Form::label('mail_port', __('Mail Port'), ['class' => 'col-form-label text-dark']) }}
                                                {{ Form::text('mail_port', isset($settings['MAIL_PORT']) && !empty($settings['MAIL_PORT']) ? $settings['MAIL_PORT'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail Port')]) }}
                                                @error('mail_port')
                                                    <span class="invalid-mail_port" role="alert">
                                                        <strong class="text-danger">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-4">
                                                {{ Form::label('mail_username', __('Mail Username'), ['class' => 'col-form-label text-dark']) }}
                                                {{ Form::text('mail_username', isset($settings['MAIL_USERNAME']) && !empty($settings['MAIL_USERNAME']) ? $settings['MAIL_USERNAME'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail Username')]) }}
                                                @error('mail_username')
                                                    <span class="invalid-mail_username" role="alert">
                                                        <strong class="text-danger">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-4">
                                                {{ Form::label('mail_password', __('Mail Password'), ['class' => 'col-form-label text-dark']) }}
                                                {{ Form::text('mail_password', isset($settings['MAIL_PASSWORD']) && !empty($settings['MAIL_PASSWORD']) ? $settings['MAIL_PASSWORD'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail Password')]) }}
                                                @error('mail_password')
                                                    <span class="invalid-mail_password" role="alert">
                                                        <strong class="text-danger">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-4">
                                                {{ Form::label('mail_encryption', __('Mail Encryption'), ['class' => 'col-form-label text-dark']) }}
                                                {{ Form::text('mail_encryption', isset($settings['MAIL_ENCRYPTION']) && !empty($settings['MAIL_ENCRYPTION']) ? $settings['MAIL_ENCRYPTION'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail Encryption')]) }}
                                                @error('mail_encryption')
                                                    <span class="invalid-mail_encryption" role="alert">
                                                        <strong class="text-danger">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-4">
                                                {{ Form::label('mail_from_address', __('Mail From Address'), ['class' => 'col-form-label text-dark']) }}
                                                {{ Form::text('mail_from_address', isset($settings['MAIL_FROM_ADDRESS']) && !empty($settings['MAIL_FROM_ADDRESS']) ? $settings['MAIL_FROM_ADDRESS'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail From Address')]) }}
                                                @error('mail_from_address')
                                                    <span class="invalid-mail_from_address" role="alert">
                                                        <strong class="text-danger">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-4">
                                                {{ Form::label('mail_from_name', __('Mail From Name'), ['class' => 'col-form-label text-dark']) }}
                                                {{ Form::text('mail_from_name', isset($settings['MAIL_FROM_NAME']) && !empty($settings['MAIL_FROM_NAME']) ? $settings['MAIL_FROM_NAME'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail From Name')]) }}
                                                @error('mail_from_name')
                                                    <span class="invalid-mail_from_name" role="alert">
                                                        <strong class="text-danger">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row card-body py-0 ">
                                            <div class="form-group col-md-12 ">
                                                <a href="#" class="btn btn-primary float-end  send_email"
                                                    data-title="{{ __('Send Test Mail') }}"
                                                    data-url="{{ route('test.email') }}">
                                                    {{ __('Send Test Mail') }}
                                                </a>
                                            </div>
                                        </div>

                                        <div class="card-header">
                                            <h3 class="h5">{{ __('Application Settings') }}</h3>
                                        </div>
                                        <div class="row card-body">
                                            <div class="form-group col-md-6">
                                                {{ Form::label('footer_link_1', __('Footer Link Title 1'), ['class' => 'col-form-label text-dark']) }}
                                                {{ Form::text('footer_link_1', env('FOOTER_LINK_1'), ['class' => 'form-control', 'placeholder' => __('Enter Footer Link Title 1')]) }}
                                            </div>
                                            <div class="form-group col-md-6">
                                                {{ Form::label('footer_value_1', __('Footer Link href 1'), ['class' => 'col-form-label text-dark']) }}
                                                {{ Form::text('footer_value_1', env('FOOTER_VALUE_1'), ['class' => 'form-control', 'placeholder' => __('Enter Footer Link 1')]) }}
                                            </div>
                                            <div class="form-group col-md-6">
                                                {{ Form::label('footer_link_2', __('Footer Link Title 2'), ['class' => 'col-form-label text-dark']) }}
                                                {{ Form::text('footer_link_2', env('FOOTER_LINK_2'), ['class' => 'form-control', 'placeholder' => __('Enter Footer Link Title 2')]) }}
                                            </div>
                                            <div class="form-group col-md-6">
                                                {{ Form::label('footer_value_2', __('Footer Link href 2'), ['class' => 'col-form-label text-dark']) }}
                                                {{ Form::text('footer_value_2', env('FOOTER_VALUE_2'), ['class' => 'form-control', 'placeholder' => __('Enter Footer Link 2')]) }}
                                            </div>
                                            <div class="form-group col-md-6">
                                                {{ Form::label('footer_link_3', __('Footer Link Title 3'), ['class' => 'col-form-label text-dark']) }}
                                                {{ Form::text('footer_link_3', env('FOOTER_LINK_3'), ['class' => 'form-control', 'placeholder' => __('Enter Footer Link Title 3')]) }}
                                            </div>
                                            <div class="form-group col-md-6">
                                                {{ Form::label('footer_value_3', __('Footer Link href 3'), ['class' => 'col-form-label text-dark']) }}
                                                {{ Form::text('footer_value_3', env('FOOTER_VALUE_3'), ['class' => 'form-control', 'placeholder' => __('Enter Footer Link 3')]) }}
                                            </div>

                                            <div class="    text-right mt-2">
                                                {{ Form::submit(__('Save Changes'), ['class' => 'btn btn-primary float-end']) }}
                                            </div>
                                        </div>


                                        {{ Form::close() }}
                                    </div>
                                @endcan
                            </div>
                        @endif




                        @if (Auth::user()->isSuperAdmin())
                            <div id="payment-settings" class="card faq">
                                {{ Form::model($settings, ['route' => 'payment.settings', 'method' => 'POST']) }}

                                <div class="card-header">
                                    <h5>{{ 'Payment Settings' }}</h5>
                                    <small
                                        class="text-secondary font-weight-bold">{{ __('These details will be used to collect subscription plan payments.Each subscription plan will have a payment button based on the below configuration.') }}</small>
                                </div>

                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12">

                                            <div class="row">
                                                <div class="col-md-6 form-group">
                                                    <label class="col-form-label">{{ __('Currency') }} *</label>
                                                    <input type="text" name="currency" id="currency"
                                                        class="form-control"
                                                        value="{{ isset($admin_payment_setting['currency']) ? $admin_payment_setting['currency'] : '' }}"
                                                        placeholder="{{ __('Enter Currency Code') }}" required />
                                                    <small class="text-xs">
                                                        {{ __('Note: Add currency code as per three-letter ISO code') }}.
                                                        <a href="https://stripe.com/docs/currencies"
                                                            target="_blank">{{ __('You can find out how to do that here..') }}</a>
                                                    </small>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <label for="currency_symbol"
                                                        class="col-form-label">{{ __('Currency Symbol') }}</label>
                                                    <input type="text" name="currency_symbol" id="currency_symbol"
                                                        class="form-control"
                                                        placeholder="{{ __('Enter Currency Symbol') }}"
                                                        value="{{ isset($admin_payment_setting['currency_symbol']) ? $admin_payment_setting['currency_symbol'] : '' }}"
                                                        required />
                                                </div>
                                            </div>
                                            <div class="faq justify-content-center">
                                                <div class="row">
                                                    <div class="col-sm-12 col-md-10 col-xxl-12">
                                                        <div class="accordion accordion-flush setting-accordion"
                                                            id="accordionExample">

                                                            {{-- Manually --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="heading13">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse13" aria-expanded="false"
                                                                        aria-controls="collapse13">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('Manually') }}
                                                                        </span>

                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_manually_enabled" value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_manually_enabled"
                                                                                id="is_manually_enabled"
                                                                                {{ isset($admin_payment_setting['is_manually_enabled']) && $admin_payment_setting['is_manually_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:px;"
                                                                                for="enable_whatsapp">{{ __('Enable') }}</label>
                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapse13" class="accordion-collapse collapse"
                                                                    aria-labelledby="heading13"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="col-12 text-end">
                                                                            </div>

                                                                            <div class="row">
                                                                                <div class="col-md-12">
                                                                                    <div class="form-group">
                                                                                        {{ __('Requesting manual payment for planned amount for the subscriptions plan.') }}
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- Bank Transfer --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="heading14">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse14" aria-expanded="false"
                                                                        aria-controls="collapse14">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('Bank Transfer') }}
                                                                        </span>

                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_banktransfer_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_banktransfer_enabled"
                                                                                id="is_banktransfer_enabled"
                                                                                {{ isset($admin_payment_setting['is_banktransfer_enabled']) && $admin_payment_setting['is_banktransfer_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:px;"
                                                                                for="enable_whatsapp">{{ __('Enable') }}</label>
                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapse14" class="accordion-collapse collapse"
                                                                    aria-labelledby="heading14"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="col-12 text-end">
                                                                            </div>

                                                                            <div class="row">
                                                                                <div class="col-md-12">
                                                                                    <div class="form-group">
                                                                                        {{ Form::label('bank_details', __('Bank Details'), ['class' => 'col-form-label text-dark']) }}
                                                                                        {{ Form::textarea('bank_details', isset($admin_payment_setting['bank_details']) ? $admin_payment_setting['bank_details'] : '', ['class' => 'form-control', 'rows' => '5', 'placeholder' => __('Enter Bank Transfer Details')]) }}
                                                                                        {{ __('Example : Bank : bank name </br> Account Number : 0000 0000 </br>') }}
                                                                                        @if ($errors->has('bank_details'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('bank_details') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- Stripe --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="headingOne">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapseOne"
                                                                        aria-expanded="false" aria-controls="collapseOne">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('Stripe') }}
                                                                        </span>

                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden" name="is_stripe_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_stripe_enabled"
                                                                                id="is_stripe_enabled"
                                                                                {{ isset($admin_payment_setting['is_stripe_enabled']) && $admin_payment_setting['is_stripe_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:px;"
                                                                                for="enable_whatsapp">{{ __('Enable') }}</label>
                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapseOne" class="accordion-collapse collapse"
                                                                    aria-labelledby="headingOne"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="col-12 text-end">
                                                                            </div>

                                                                            <div class="row">
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        {{ Form::label('stripe_key', __('Stripe Key'), ['class' => 'col-form-label text-dark']) }}
                                                                                        {{ Form::text('stripe_key', isset($admin_payment_setting['stripe_key']) ? $admin_payment_setting['stripe_key'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Stripe Key')]) }}
                                                                                        @if ($errors->has('stripe_key'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('stripe_key') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        {{ Form::label('stripe_secret', __('Stripe Secret'), ['class' => 'col-form-label text-dark']) }}
                                                                                        {{ Form::text('stripe_secret', isset($admin_payment_setting['stripe_secret']) ? $admin_payment_setting['stripe_secret'] : '', ['class' => 'form-control ', 'placeholder' => __('Enter Stripe Secret')]) }}
                                                                                        @if ($errors->has('stripe_secret'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('stripe_secret') }}
                                                                                            </span>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- Paypal --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="headingtwo">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapsetwo"
                                                                        aria-expanded="false" aria-controls="collapsetwo">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('PayPal') }}
                                                                        </span>

                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden" name="is_paypal_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_paypal_enabled"
                                                                                id="is_paypal_enabled"
                                                                                {{ isset($admin_payment_setting['is_paypal_enabled']) && $admin_payment_setting['is_paypal_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style="margin-top:px;"
                                                                                for="is_paypal_enabled">{{ __('Enable') }}</label>
                                                                        </div>

                                                                    </button>
                                                                </h2>
                                                                <div id="collapsetwo" class="accordion-collapse collapse"
                                                                    aria-labelledby="headingtwo"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="col-md-12 pb-4">
                                                                                <label
                                                                                    class="paypal-label form-label text-dark"
                                                                                    for="paypal_mode">{{ __('Paypal Mode') }}</label>
                                                                                <br>
                                                                                <div class="d-flex">
                                                                                    <div class="mr-2"
                                                                                        style="margin-right: 15px;">
                                                                                        <div class="border card p-3">
                                                                                            <div class="form-check">
                                                                                                <label
                                                                                                    class="form-check-labe text-dark"
                                                                                                    style="margin-left:15px;">
                                                                                                    <input type="radio"
                                                                                                        name="paypal_mode"
                                                                                                        value="sandbox"
                                                                                                        class="form-check-input"
                                                                                                        {{ !isset($admin_payment_setting['paypal_mode']) || $admin_payment_setting['paypal_mode'] == '' || $admin_payment_setting['paypal_mode'] == 'sandbox' ? 'checked="checked"' : '' }}>

                                                                                                    {{ __('Sandbox') }}
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mr-2">
                                                                                        <div class="border card p-3">
                                                                                            <div class="form-check">
                                                                                                <label
                                                                                                    class="form-check-labe text-dark"
                                                                                                    style="margin-left:15px;">
                                                                                                    <input type="radio"
                                                                                                        name="paypal_mode"
                                                                                                        value="live"
                                                                                                        class="form-check-input"
                                                                                                        {{ isset($admin_payment_setting['paypal_mode']) && $admin_payment_setting['paypal_mode'] == 'live' ? 'checked="checked"' : '' }}>

                                                                                                    {{ __('Live') }}
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>


                                                                            <div class="row">
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="paypal_client_id"
                                                                                            class="form-label text-dark">{{ __('Client ID') }}</label>
                                                                                        <input type="text"
                                                                                            name="paypal_client_id"
                                                                                            id="paypal_client_id"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['paypal_client_id']) ? $admin_payment_setting['paypal_client_id'] : '' }}"
                                                                                            placeholder="{{ __('Client ID') }}" />
                                                                                        @if ($errors->has('paypal_client_id'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('paypal_client_id') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="paypal_secret_key"
                                                                                            class="form-label text-dark">{{ __('Secret Key') }}</label>
                                                                                        <input type="text"
                                                                                            name="paypal_secret_key"
                                                                                            id="paypal_secret_key"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['paypal_secret_key']) ? $admin_payment_setting['paypal_secret_key'] : '' }}"
                                                                                            placeholder="{{ __('Secret Key') }}" />
                                                                                        @if ($errors->has('paypal_secret_key'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('paypal_secret_key') }}
                                                                                            </span>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- Paystack --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="headingthree">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapsethree"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapsethree">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('Paystack') }}
                                                                        </span>

                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_paystack_enabled" value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_paystack_enabled"
                                                                                id="is_paystack_enabled"
                                                                                {{ isset($admin_payment_setting['is_paystack_enabled']) && $admin_payment_setting['is_paystack_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:px;"
                                                                                for="is_paystack_enabled">{{ __('Enable') }}</label>

                                                                        </div>

                                                                    </button>
                                                                </h2>
                                                                <div id="collapsethree"
                                                                    class="accordion-collapse collapse"
                                                                    aria-labelledby="headingthree"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="paystack_public_key"
                                                                                        class="col-form-label text-dark">{{ __('Public Key') }}</label>
                                                                                    <input type="text"
                                                                                        name="paystack_public_key"
                                                                                        id="paystack_public_key"
                                                                                        class="form-control form-control-label"
                                                                                        value="{{ isset($admin_payment_setting['paystack_public_key']) ? $admin_payment_setting['paystack_public_key'] : '' }}"
                                                                                        placeholder="{{ __('Public Key') }}" />
                                                                                    @if ($errors->has('paystack_public_key'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('paystack_public_key') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="paystack_secret_key"
                                                                                        class="col-form-label text-dark">{{ __('Secret Key') }}</label>
                                                                                    <input type="text"
                                                                                        name="paystack_secret_key"
                                                                                        id="paystack_secret_key"
                                                                                        class="form-control form-control-label"
                                                                                        value="{{ isset($admin_payment_setting['paystack_secret_key']) ? $admin_payment_setting['paystack_secret_key'] : '' }}"
                                                                                        placeholder="{{ __('Secret Key') }}" />
                                                                                    @if ($errors->has('paystack_secret_key'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('paystack_secret_key') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- FLUTTERWAVE --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="headingfour">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapsefour"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapsefour">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('Flutterwave') }}
                                                                        </span>
                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_flutterwave_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_flutterwave_enabled"
                                                                                id="is_flutterwave_enabled"
                                                                                {{ isset($admin_payment_setting['is_flutterwave_enabled']) && $admin_payment_setting['is_flutterwave_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:px;"
                                                                                for="is_flutterwave_enabled">{{ __('Enable') }}</label>
                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapsefour" class="accordion-collapse collapse"
                                                                    aria-labelledby="headingfour"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="flutterwave_public_key"
                                                                                        class="col-form-label text-dark">{{ __('Public Key') }}</label>
                                                                                    <input type="text"
                                                                                        name="flutterwave_public_key"
                                                                                        id="flutterwave_public_key"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['flutterwave_public_key']) ? $admin_payment_setting['flutterwave_public_key'] : '' }}"
                                                                                        placeholder="{{ __('Public Key') }}" />
                                                                                    @if ($errors->has('flutterwave_public_key'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('flutterwave_public_key') }}
                                                                                        </span>
                                                                                    @endif

                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="paystack_secret_key"
                                                                                        class="col-form-label text-dark">{{ __('Secret Key') }}</label>
                                                                                    <input type="text"
                                                                                        name="flutterwave_secret_key"
                                                                                        id="flutterwave_secret_key"
                                                                                        class="form-control form-control-label"
                                                                                        value="{{ isset($admin_payment_setting['flutterwave_secret_key']) ? $admin_payment_setting['flutterwave_secret_key'] : '' }}"
                                                                                        placeholder="{{ __('Secret Key') }}" />
                                                                                    @if ($errors->has('flutterwave_secret_key'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('flutterwave_secret_key') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- Razorpay --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="headingfive">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapsefive"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapsefive">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('Razorpay') }}
                                                                        </span>
                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_razorpay_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_razorpay_enabled"
                                                                                id="is_razorpay_enabled"
                                                                                {{ isset($admin_payment_setting['is_razorpay_enabled']) && $admin_payment_setting['is_razorpay_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:px;"
                                                                                for="is_razorpay_enabled">{{ __('Enable') }}</label>
                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapsefive"
                                                                    class="accordion-collapse collapse"
                                                                    aria-labelledby="headingfive"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">


                                                                            <div class="row">
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="razorpay_public_key"
                                                                                            class="col-form-label text-dark">{{ __('Public Key') }}</label>

                                                                                        <input type="text"
                                                                                            name="razorpay_public_key"
                                                                                            id="razorpay_public_key"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['razorpay_public_key']) ? $admin_payment_setting['razorpay_public_key'] : '' }}"
                                                                                            placeholder="{{ __('Public Key') }}" />
                                                                                        @if ($errors->has('razorpay_public_key'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('razorpay_public_key') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="paystack_secret_key"
                                                                                            class="col-form-label text-dark">{{ __('Secret Key') }}</label>
                                                                                        <input type="text"
                                                                                            name="razorpay_secret_key"
                                                                                            id="razorpay_secret_key"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['razorpay_secret_key']) ? $admin_payment_setting['razorpay_secret_key'] : '' }}"
                                                                                            placeholder="{{ __('Secret Key') }}" />
                                                                                        @if ($errors->has('razorpay_secret_key'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('razorpay_secret_key') }}
                                                                                            </span>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- Mercado Pago --}}

                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="headingsix">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapsesix"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapsesix">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('Mercado Pago') }}
                                                                        </span>
                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_mercado_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_mercado_enabled"
                                                                                id="is_mercado_enabled"
                                                                                {{ isset($admin_payment_setting['is_mercado_enabled']) && $admin_payment_setting['is_mercado_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:px;"
                                                                                for="is_mercado_enabled">{{ __('Enable') }}</label>
                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapsesix"
                                                                    class="accordion-collapse collapse"
                                                                    aria-labelledby="headingsix"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="col-md-12 pb-4">
                                                                                <label
                                                                                    class="coingate-label col-form-label"
                                                                                    for="mercado_mode">{{ __('Mercado Mode') }}</label>
                                                                                <br>
                                                                                <div class="d-flex">
                                                                                    <div class="mr-2"
                                                                                        style="margin-right: 15px;">
                                                                                        <div class="border card p-3">
                                                                                            <div class="form-check">
                                                                                                <label
                                                                                                    class="form-check-labe text-dark"
                                                                                                    style="margin-left:15px;">
                                                                                                    <input type="radio"
                                                                                                        name="mercado_mode"
                                                                                                        value="sandbox"
                                                                                                        class="form-check-input"
                                                                                                        {{ (isset($admin_payment_setting['mercado_mode']) && $admin_payment_setting['mercado_mode'] == '') || (isset($admin_payment_setting['mercado_mode']) && $admin_payment_setting['mercado_mode'] == 'sandbox') ? 'checked="checked"' : '' }}>
                                                                                                    {{ __('Sandbox') }}
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mr-2">
                                                                                        <div class="border card p-3">
                                                                                            <div class="form-check">
                                                                                                <label
                                                                                                    class="form-check-labe text-dark"
                                                                                                    style="margin-left:15px;">
                                                                                                    <input type="radio"
                                                                                                        name="mercado_mode"
                                                                                                        value="live"
                                                                                                        class="form-check-input"
                                                                                                        {{ isset($admin_payment_setting['mercado_mode']) && $admin_payment_setting['mercado_mode'] == 'live' ? 'checked="checked"' : '' }}>
                                                                                                    {{ __('Live') }}
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="mercado_access_token"
                                                                                        class="col-form-label">{{ __('Access Token') }}</label>
                                                                                    <input type="text"
                                                                                        name="mercado_access_token"
                                                                                        id="mercado_access_token"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['mercado_access_token']) ? $admin_payment_setting['mercado_access_token'] : '' }}"
                                                                                        placeholder="{{ __('Access Token') }}" />
                                                                                    @if ($errors->has('mercado_secret_key'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('mercado_access_token') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- Paytm --}}

                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="headingsevan">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapsesevan"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapsesevan">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('Paytm') }}
                                                                        </span>
                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_paytm_enabled" value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_paytm_enabled"
                                                                                id="is_paytm_enabled"
                                                                                {{ isset($admin_payment_setting['is_paytm_enabled']) && $admin_payment_setting['is_paytm_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:px;"
                                                                                for="is_paytm_enabled">{{ __('Enable') }}</label>

                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapsesevan"
                                                                    class="accordion-collapse collapse"
                                                                    aria-labelledby="headingsevan"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="col-md-12 pb-4">
                                                                                <label
                                                                                    class="coingate-label col-form-label"
                                                                                    for="Paytm_mode">{{ __('Paytm Environment') }}</label>
                                                                                <br>
                                                                                <div class="d-flex">
                                                                                    <div class="mr-2"
                                                                                        style="margin-right: 15px;">
                                                                                        <div class="border card p-3">
                                                                                            <div class="form-check">
                                                                                                <label
                                                                                                    class="form-check-labe text-dark"
                                                                                                    style="margin-left:15px;">
                                                                                                    <input type="radio"
                                                                                                        name="paytm_mode"
                                                                                                        value="Local"
                                                                                                        class="form-check-input"
                                                                                                        {{ (isset($admin_payment_setting['paytm_mode']) && $admin_payment_setting['paytm_mode'] == '') || (isset($admin_payment_setting['paytm_mode']) && $admin_payment_setting['paytm_mode'] == 'Local') ? 'checked="checked"' : '' }}>
                                                                                                    {{ __('Local') }}
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mr-2">
                                                                                        <div class="border card p-3">
                                                                                            <div class="form-check">
                                                                                                <label
                                                                                                    class="form-check-labe text-dark"
                                                                                                    style="margin-left:15px;">
                                                                                                    <input type="radio"
                                                                                                        name="paytm_mode"
                                                                                                        value="production"
                                                                                                        class="form-check-input"
                                                                                                        {{ isset($admin_payment_setting['mercado_mode']) && $admin_payment_setting['mercado_mode'] == 'production' ? 'checked="checked"' : '' }}>
                                                                                                    {{ __('production') }}
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>




                                                                            <div class="row">
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="paytm_public_key"
                                                                                            class="form-label text-dark">{{ __('Merchant ID') }}</label>
                                                                                        <input type="text"
                                                                                            name="paytm_merchant_id"
                                                                                            id="paytm_merchant_id"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['paytm_merchant_id']) ? $admin_payment_setting['paytm_merchant_id'] : '' }}"
                                                                                            placeholder="{{ __('Merchant ID') }}" />
                                                                                        @if ($errors->has('paytm_merchant_id'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('paytm_merchant_id') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="paytm_secret_key"
                                                                                            class="form-label text-dark">{{ __('Merchant Key') }}</label>
                                                                                        <input type="text"
                                                                                            name="paytm_merchant_key"
                                                                                            id="paytm_merchant_key"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['paytm_merchant_key']) ? $admin_payment_setting['paytm_merchant_key'] : '' }}"
                                                                                            placeholder="{{ __('Merchant Key') }}" />
                                                                                        @if ($errors->has('paytm_merchant_key'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('paytm_merchant_key') }}
                                                                                            </span>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="paytm_industry_type"
                                                                                            class="form-label text-dark">
                                                                                            {{ __('Industry Type') }}</label>
                                                                                        <input type="text"
                                                                                            name="paytm_industry_type"
                                                                                            id="paytm_industry_type"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['paytm_industry_type']) ? $admin_payment_setting['paytm_industry_type'] : '' }}"
                                                                                            placeholder="{{ __('Industry Type') }}" />
                                                                                        @if ($errors->has('paytm_industry_type'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('paytm_industry_type') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>

                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- Mollie --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="heading8">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse8"
                                                                        aria-expanded="false" aria-controls="collapse8">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('Mollie') }}
                                                                        </span>
                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_mollie_enabled" value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_mollie_enabled"
                                                                                id="is_mollie_enabled"
                                                                                {{ isset($admin_payment_setting['is_mollie_enabled']) && $admin_payment_setting['is_mollie_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:px;"
                                                                                for="is_mollie_enabled">{{ __('Enable') }}</label>
                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapse8" class="accordion-collapse collapse"
                                                                    aria-labelledby="heading8"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="mollie_api_key"
                                                                                        class="form-label text-dark">{{ __('Mollie Api Key') }}</label>
                                                                                    <input type="text"
                                                                                        name="mollie_api_key"
                                                                                        id="mollie_api_key"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['mollie_api_key']) ? $admin_payment_setting['mollie_api_key'] : '' }}"
                                                                                        placeholder="{{ __('Mollie Api Key') }}" />
                                                                                    @if ($errors->has('mollie_api_key'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('mollie_api_key') }}
                                                                                        </span>
                                                                                    @endif

                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="mollie_profile_id"
                                                                                        class="form-label text-dark">{{ __('Mollie Profile Id') }}</label>
                                                                                    <input type="text"
                                                                                        name="mollie_profile_id"
                                                                                        id="mollie_profile_id"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['mollie_profile_id']) ? $admin_payment_setting['mollie_profile_id'] : '' }}"
                                                                                        placeholder="{{ __('Mollie Profile Id') }}" />
                                                                                    @if ($errors->has('mollie_profile_id'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('mollie_profile_id') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="mollie_partner_id"
                                                                                        class="form-label text-dark">{{ __('Mollie Partner Id') }}</label>
                                                                                    <input type="text"
                                                                                        name="mollie_partner_id"
                                                                                        id="mollie_partner_id"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['mollie_partner_id']) ? $admin_payment_setting['mollie_partner_id'] : '' }}"
                                                                                        placeholder="{{ __('Mollie Partner Id') }}" />
                                                                                    @if ($errors->has('mollie_partner_id'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('mollie_partner_id') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- Skrill --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="heading9">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse9"
                                                                        aria-expanded="false" aria-controls="collapse9">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('Skrill') }}
                                                                        </span>
                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_skrill_enabled" value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_skrill_enabled"
                                                                                id="is_skrill_enabled"
                                                                                {{ isset($admin_payment_setting['is_skrill_enabled']) && $admin_payment_setting['is_skrill_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:px;"
                                                                                for="is_skrill_enabled">{{ __('Enable') }}</label>
                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapse9" class="accordion-collapse collapse"
                                                                    aria-labelledby="heading9"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="skrill_email"
                                                                                        class="form-label text-dark">{{ __('Skrill Email') }}</label>
                                                                                    <input type="email"
                                                                                        name="skrill_email"
                                                                                        id="skrill_email"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['skrill_email']) ? $admin_payment_setting['skrill_email'] : '' }}"
                                                                                        placeholder="{{ __('Skrill Email') }}" />
                                                                                    @if ($errors->has('skrill_email'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('skrill_email') }}
                                                                                        </span>
                                                                                    @endif

                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- CoinGate --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="heading10">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse10"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapse10">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('CoinGate') }}
                                                                        </span>
                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_coingate_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_coingate_enabled"
                                                                                id="is_coingate_enabled"
                                                                                {{ isset($admin_payment_setting['is_coingate_enabled']) && $admin_payment_setting['is_coingate_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:4px;"
                                                                                for="is_coingate_enabled">{{ __('Enable') }}</label>
                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapse10" class="accordion-collapse collapse"
                                                                    aria-labelledby="heading10"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="col-md-12 pb-4">
                                                                                <label
                                                                                    class="paypal-label form-label text-dark"
                                                                                    for="coingate_mode">{{ __('CoinGate Mode') }}</label>
                                                                                <br>
                                                                                <div class="d-flex">
                                                                                    <div class="mr-2"
                                                                                        style="margin-right: 15px;">
                                                                                        <div class="border card p-3">
                                                                                            <div class="form-check">
                                                                                                <label
                                                                                                    class="form-check-labe text-dark"
                                                                                                    style="margin-left:15px;">
                                                                                                    <input type="radio"
                                                                                                        name="coingate_mode"
                                                                                                        value="sandbox"
                                                                                                        class="form-check-input"
                                                                                                        {{ !isset($admin_payment_setting['coingate_mode']) || $admin_payment_setting['coingate_mode'] == '' || $admin_payment_setting['coingate_mode'] == 'sandbox' ? 'checked="checked"' : '' }}>

                                                                                                    {{ __('Sandbox') }}
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mr-2">
                                                                                        <div class="border card p-3">
                                                                                            <div class="form-check">
                                                                                                <label
                                                                                                    class="form-check-labe text-dark"
                                                                                                    style="margin-left:15px;">
                                                                                                    <input type="radio"
                                                                                                        name="coingate_mode"
                                                                                                        value="live"
                                                                                                        class="form-check-input"
                                                                                                        {{ isset($admin_payment_setting['coingate_mode']) && $admin_payment_setting['coingate_mode'] == 'live' ? 'checked="checked"' : '' }}>

                                                                                                    {{ __('Live') }}
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>


                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="coingate_auth_token"
                                                                                        class="form-label text-dark">{{ __('CoinGate Auth Token') }}</label>
                                                                                    <input type="text"
                                                                                        name="coingate_auth_token"
                                                                                        id="coingate_auth_token"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['coingate_auth_token']) ? $admin_payment_setting['coingate_auth_token'] : '' }}"
                                                                                        placeholder="{{ __('CoinGate Auth Token') }}" />
                                                                                    @if ($errors->has('coingate_auth_token'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('coingate_auth_token') }}
                                                                                        </span>
                                                                                    @endif

                                                                                </div>
                                                                            </div>

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- Paymentwall --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="heading11">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse11"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapse11">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('PaymentWall') }}
                                                                        </span>
                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_paymentwall_enabled"
                                                                                value="off">

                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_paymentwall_enabled"
                                                                                id="is_paymentwall_enabled"
                                                                                {{ isset($admin_payment_setting['is_paymentwall_enabled']) && $admin_payment_setting['is_paymentwall_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:4px;"
                                                                                for="is_paymentwall_enabled">{{ __('Enable') }}
                                                                            </label>
                                                                        </div>
                                                                    </button>
                                                                </h2>

                                                                <div id="collapse11" class="accordion-collapse collapse"
                                                                    aria-labelledby="heading11"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="row">
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="paymentwall_client_id"
                                                                                            class="form-label text-dark">{{ __('Public Key') }}</label>
                                                                                        <input type="text"
                                                                                            name="paymentwall_public_key"
                                                                                            id="paymentwall_public_key"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['paymentwall_public_key']) ? $admin_payment_setting['paymentwall_public_key'] : '' }}"
                                                                                            placeholder="{{ __('Public Key') }}" />
                                                                                        @if ($errors->has('paymentwall_public_key'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('paymentwall_public_key') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="paymentwall_client_id"
                                                                                            class="form-label text-dark">{{ __('Secret Key') }}</label>
                                                                                        <input type="text"
                                                                                            name="paymentwall_secret_key"
                                                                                            id="paymentwall_secret_key"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['paymentwall_secret_key']) ? $admin_payment_setting['paymentwall_secret_key'] : '' }}"
                                                                                            placeholder="{{ __('Secret Key') }}" />
                                                                                        @if ($errors->has('paymentwall_secret_key'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('paymentwall_secret_key') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- Toyyibpay --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="heading12">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse12"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapse12">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('Toyyibpay') }}
                                                                        </span>
                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_toyyibpay_enabled"
                                                                                value="off">

                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_toyyibpay_enabled"
                                                                                id="is_toyyibpay_enabled"
                                                                                {{ isset($admin_payment_setting['is_toyyibpay_enabled']) && $admin_payment_setting['is_toyyibpay_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:4px;"
                                                                                for="is_toyyibpay_enabled">{{ __('Enable') }}
                                                                            </label>
                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapse12" class="accordion-collapse collapse"
                                                                    aria-labelledby="heading12"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="row">
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="paypal_client_id"
                                                                                            class="form-label text-dark">{{ __('Secret Key') }}</label>
                                                                                        <input type="text"
                                                                                            name="toyyibpay_secret_key"
                                                                                            id="toyyibpay_secret_key"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['toyyibpay_secret_key']) ? $admin_payment_setting['toyyibpay_secret_key'] : '' }}"
                                                                                            placeholder="{{ __('Secret Key') }}" />
                                                                                        @if ($errors->has('toyyibpay_secret_key'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('toyyibpay_secret_key') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="paypal_client_id"
                                                                                            class="form-label text-dark">{{ __('Category Code') }}</label>
                                                                                        <input type="text"
                                                                                            name="category_code"
                                                                                            id="category_code"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['category_code']) ? $admin_payment_setting['category_code'] : '' }}"
                                                                                            placeholder="{{ __('Category Key') }}" />
                                                                                        @if ($errors->has('category_code'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('category_code') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            {{-- PayFast --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="heading15">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse15"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapse15">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('PayFast') }}
                                                                        </span>

                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_payfast_enabled"
                                                                                value="off">

                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_payfast_enabled"
                                                                                id="is_payfast_enabled"
                                                                                {{ isset($admin_payment_setting['is_payfast_enabled']) && $admin_payment_setting['is_payfast_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:4px;"
                                                                                for="is_payfast_enabled">{{ __('Enable') }}
                                                                            </label>
                                                                        </div>
                                                                    </button>
                                                                </h2>

                                                                <div id="collapse15" class="accordion-collapse collapse"
                                                                    aria-labelledby="heading15"
                                                                    data-bs-parent="#accordionExample">

                                                                    <div class="accordion-body">
                                                                        <div
                                                                            class="col-xs-12 col-sm-12 col-md-12 col-lg-12 pb-4">
                                                                            <div class="row pt-2">
                                                                                <label class="pb-2"
                                                                                    for="payfast_mode">{{ __('Payfast Mode') }}</label>
                                                                                <div class="col-lg-3">
                                                                                    <div class="border card p-3">
                                                                                        <div class="form-check">
                                                                                            <label
                                                                                                class="form-check-label text-dark"
                                                                                                style="margin-left:15px;">
                                                                                                <input type="radio"
                                                                                                    name="payfast_mode"
                                                                                                    value="sandbox"
                                                                                                    class="form-check-input"
                                                                                                    {{ !isset($admin_payment_setting['payfast_mode']) || $admin_payment_setting['payfast_mode'] == '' || $admin_payment_setting['payfast_mode'] == 'sandbox' ? 'checked="checked"' : '' }}>

                                                                                                {{ __('Sandbox') }}
                                                                                            </label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-lg-3">
                                                                                    <div class="border card p-3">
                                                                                        <div class="form-check">
                                                                                            <label
                                                                                                class="form-check-label text-dark"
                                                                                                style="margin-left:15px;">
                                                                                                <input type="radio"
                                                                                                    name="payfast_mode"
                                                                                                    value="live"
                                                                                                    class="form-check-input"
                                                                                                    {{ isset($admin_payment_setting['payfast_mode']) && $admin_payment_setting['payfast_mode'] == 'live' ? 'checked="checked"' : '' }}>

                                                                                                {{ __('Live') }}
                                                                                            </label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="payfast_merchant_id"
                                                                                        class="form-label text-dark">{{ __('Merchant Id') }}</label>
                                                                                    <input type="text"
                                                                                        name="payfast_merchant_id"
                                                                                        id="payfast_merchant_id"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['payfast_merchant_id']) ? $admin_payment_setting['payfast_merchant_id'] : '' }}"
                                                                                        placeholder="{{ __('Merchant Id') }}" />
                                                                                    @if ($errors->has('payfast_merchant_id'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('payfast_merchant_id') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="payfast_merchant_key"
                                                                                        class="form-label text-dark">{{ __('Merchant Key') }}</label>
                                                                                    <input type="text"
                                                                                        name="payfast_merchant_key"
                                                                                        id="payfast_merchant_key"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['payfast_merchant_key']) ? $admin_payment_setting['payfast_merchant_key'] : '' }}"
                                                                                        placeholder="{{ __('Merchant Key') }}" />
                                                                                    @if ($errors->has('payfast_merchant_key'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('payfast_merchant_key') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>

                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="payfast_signature"
                                                                                        class="form-label text-dark">{{ __('Salt Passphrase') }}</label>
                                                                                    <input type="text"
                                                                                        name="payfast_signature"
                                                                                        id="payfast_signature"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['payfast_signature']) ? $admin_payment_setting['payfast_signature'] : '' }}"
                                                                                        placeholder="{{ __('Salt Passphrase') }}" />
                                                                                    @if ($errors->has('payfast_signature'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('payfast_signature') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            {{-- Iyzipay --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="heading16">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse16"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapse16">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('IyziPay') }}
                                                                        </span>

                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_iyzipay_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_iyzipay_enabled"
                                                                                id="is_iyzipay_enabled"
                                                                                {{ isset($admin_payment_setting['is_iyzipay_enabled']) && $admin_payment_setting['is_iyzipay_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style="margin-top:px;"
                                                                                for="is_iyzipay_enabled">{{ __('Enable') }}</label>
                                                                        </div>

                                                                    </button>
                                                                </h2>
                                                                <div id="collapse16" class="accordion-collapse collapse"
                                                                    aria-labelledby="heading16"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">


                                                                            <div class="col-md-12 pb-4">
                                                                                <label
                                                                                    class="iyzipay-label form-label text-dark"
                                                                                    for="iyzipay_mode">{{ __('Iyzipay Mode') }}</label>
                                                                                <br>
                                                                                <div class="d-flex">
                                                                                    <div class="mr-2"
                                                                                        style="margin-right: 15px;">
                                                                                        <div class="border card p-3">
                                                                                            <div class="form-check">
                                                                                                <label
                                                                                                    class="form-check-labe text-dark"
                                                                                                    style="margin-left:15px;">
                                                                                                    <input type="radio"
                                                                                                        name="iyzipay_mode"
                                                                                                        value="sandbox"
                                                                                                        class="form-check-input"
                                                                                                        {{ !isset($admin_payment_setting['iyzipay_mode']) || $admin_payment_setting['iyzipay_mode'] == '' || $admin_payment_setting['iyzipay_mode'] == 'sandbox' ? 'checked="checked"' : '' }}>

                                                                                                    {{ __('Sandbox') }}
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mr-2">
                                                                                        <div class="border card p-3">
                                                                                            <div class="form-check">
                                                                                                <label
                                                                                                    class="form-check-labe text-dark"
                                                                                                    style="margin-left:15px;">
                                                                                                    <input type="radio"
                                                                                                        name="iyzipay_mode"
                                                                                                        value="live"
                                                                                                        class="form-check-input"
                                                                                                        {{ isset($admin_payment_setting['iyzipay_mode']) && $admin_payment_setting['iyzipay_mode'] == 'live' ? 'checked="checked"' : '' }}>

                                                                                                    {{ __('Live') }}
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>


                                                                            <div class="row">
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="iyzipay_api_key"
                                                                                            class="form-label text-dark">{{ __('Api Key') }}</label>
                                                                                        <input type="text"
                                                                                            name="iyzipay_api_key"
                                                                                            id="iyzipay_api_key"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['iyzipay_api_key']) ? $admin_payment_setting['iyzipay_api_key'] : '' }}"
                                                                                            placeholder="{{ __('Api Key') }}" />
                                                                                        @if ($errors->has('iyzipay_api_key'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('iyzipay_api_key') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="iyzipay_secret_key"
                                                                                            class="form-label text-dark">{{ __('Secret Key') }}</label>
                                                                                        <input type="text"
                                                                                            name="iyzipay_secret_key"
                                                                                            id="iyzipay_secret_key"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['iyzipay_secret_key']) ? $admin_payment_setting['iyzipay_secret_key'] : '' }}"
                                                                                            placeholder="{{ __('Secret Key') }}" />
                                                                                        @if ($errors->has('iyzipay_secret_key'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('iyzipay_secret_key') }}
                                                                                            </span>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            {{-- Sspay --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="heading17">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse17"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapse17">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('Sspay') }}
                                                                        </span>
                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_sspay_enabled" value="off">

                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_sspay_enabled"
                                                                                id="is_sspay_enabled"
                                                                                {{ isset($admin_payment_setting['is_sspay_enabled']) && $admin_payment_setting['is_sspay_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:4px;"
                                                                                for="is_sspay_enabled">{{ __('Enable') }}
                                                                            </label>
                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapse17" class="accordion-collapse collapse"
                                                                    aria-labelledby="heading17"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="row">
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="sspay_client_id"
                                                                                            class="form-label text-dark">{{ __('Sspay Category Code') }}</label>
                                                                                        <input type="text"
                                                                                            name="sspay_category_code"
                                                                                            id="sspay_category_code"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['sspay_category_code']) ? $admin_payment_setting['sspay_category_code'] : '' }}"
                                                                                            placeholder="{{ __('Category Key') }}" />
                                                                                        @if ($errors->has('sspay_category_code'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('sspay_category_code') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="sspay_client_id"
                                                                                            class="form-label text-dark">{{ __('Ssspay Secret Key') }}</label>
                                                                                        <input type="text"
                                                                                            name="sspay_secret_key"
                                                                                            id="sspay_secret_key"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['sspay_secret_key']) ? $admin_payment_setting['sspay_secret_key'] : '' }}"
                                                                                            placeholder="{{ __('Secret Key') }}" />
                                                                                        @if ($errors->has('sspay_secret_key'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('sspay_secret_key') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            {{-- Paytab --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="heading18">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse18"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapse18">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('Paytab') }}
                                                                        </span>
                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_paytab_enabled"
                                                                                value="off">

                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_paytab_enabled"
                                                                                id="is_paytab_enabled"
                                                                                {{ isset($admin_payment_setting['is_paytab_enabled']) && $admin_payment_setting['is_paytab_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:4px;"
                                                                                for="is_paytab_enabled">{{ __('Enable') }}
                                                                            </label>
                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapse18"
                                                                    class="accordion-collapse collapse"aria-labelledby="heading18"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="paytab_profile_id"
                                                                                        class="form-label text-dark">{{ __('Profile Id') }}</label>
                                                                                    <input type="text"
                                                                                        name="paytab_profile_id"
                                                                                        id="paytab_profile_id"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['paytab_profile_id']) ? $admin_payment_setting['paytab_profile_id'] : '' }}"
                                                                                        placeholder="{{ __('Profile Id') }}" />
                                                                                    @if ($errors->has('paytab_profile_id'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('paytab_profile_id') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="paytab_server_key"
                                                                                        class="form-label text-dark">{{ __('Server Key') }}</label>
                                                                                    <input type="text"
                                                                                        name="paytab_server_key"
                                                                                        id="paytab_server_key"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['paytab_server_key']) ? $admin_payment_setting['paytab_server_key'] : '' }}"
                                                                                        placeholder="{{ __('Server Key') }}" />
                                                                                    @if ($errors->has('paytab_server_key'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('paytab_server_key') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="paytab_region"
                                                                                        class="form-label text-dark">{{ __('Region') }}</label>
                                                                                    <input type="text"
                                                                                        name="paytab_region"
                                                                                        id="paytab_region"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['paytab_region']) ? $admin_payment_setting['paytab_region'] : '' }}"
                                                                                        placeholder="{{ __('Region') }}" />
                                                                                    @if ($errors->has('paytab_region'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('paytab_region') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            {{-- Benefit --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="heading19">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse19"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapse19">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('Benefit') }}
                                                                        </span>
                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_benefit_enabled"
                                                                                value="off">

                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_benefit_enabled"
                                                                                id="is_benefit_enabled"
                                                                                {{ isset($admin_payment_setting['is_benefit_enabled']) && $admin_payment_setting['is_benefit_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:4px;"
                                                                                for="is_benefit_enabled">{{ __('Enable') }}
                                                                            </label>
                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapse19" class="accordion-collapse collapse"
                                                                    aria-labelledby="heading19"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="row">
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="benefit_api_key"
                                                                                            class="form-label text-dark">{{ __('Benefit Key') }}</label>
                                                                                        <input type="text"
                                                                                            name="benefit_api_key"
                                                                                            id="benefit_api_key"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['benefit_api_key']) ? $admin_payment_setting['benefit_api_key'] : '' }}"
                                                                                            placeholder="{{ __('Benefit Key') }}" />
                                                                                        @if ($errors->has('benefit_api_key'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('benefit_api_key') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="benefit_secret_key"
                                                                                            class="form-label text-dark">{{ __('Benefit Secret Key') }}</label>
                                                                                        <input type="text"
                                                                                            name="benefit_secret_key"
                                                                                            id="benefit_secret_key"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['benefit_secret_key']) ? $admin_payment_setting['benefit_secret_key'] : '' }}"
                                                                                            placeholder="{{ __('Secret Key') }}" />
                                                                                        @if ($errors->has('benefit_secret_key'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('benefit_secret_key') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            {{-- Cashfree --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="heading20">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse20"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapse20">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('Cashfree') }}
                                                                        </span>
                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_cashfree_enabled"
                                                                                value="off">

                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_cashfree_enabled"
                                                                                id="is_cashfree_enabled"
                                                                                {{ isset($admin_payment_setting['is_cashfree_enabled']) && $admin_payment_setting['is_cashfree_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:4px;"
                                                                                for="is_cashfree_enabled">{{ __('Enable') }}
                                                                            </label>
                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapse20" class="accordion-collapse collapse"
                                                                    aria-labelledby="heading20"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="row">
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="cashfree_api_key"
                                                                                            class="form-label text-dark">{{ __('Cashfree Key') }}</label>
                                                                                        <input type="text"
                                                                                            name="cashfree_api_key"
                                                                                            id="cashfree_api_key"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['cashfree_api_key']) ? $admin_payment_setting['cashfree_api_key'] : '' }}"
                                                                                            placeholder="{{ __('Cashfree Key') }}" />
                                                                                        @if ($errors->has('cashfree_api_key'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('cashfree_api_key') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="cashfree_secret_key"
                                                                                            class="form-label text-dark">{{ __('Cashfree Secret Key') }}</label>
                                                                                        <input type="text"
                                                                                            name="cashfree_secret_key"
                                                                                            id="cashfree_secret_key"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['cashfree_secret_key']) ? $admin_payment_setting['cashfree_secret_key'] : '' }}"
                                                                                            placeholder="{{ __('Secret Key') }}" />
                                                                                        @if ($errors->has('cashfree_secret_key'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('cashfree_secret_key') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            {{-- Aamarpay --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="heading21">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse21"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapse21">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('Aamarpay') }}
                                                                        </span>
                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_aamarpay_enabled"
                                                                                value="off">

                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_aamarpay_enabled"
                                                                                id="is_aamarpay_enabled"
                                                                                {{ isset($admin_payment_setting['is_aamarpay_enabled']) && $admin_payment_setting['is_aamarpay_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:4px;"
                                                                                for="is_aamarpay_enabled">{{ __('Enable') }}
                                                                            </label>
                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapse21"
                                                                    class="accordion-collapse collapse"aria-labelledby="heading21"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="aamarpay_store_id"
                                                                                        class="form-label text-dark">{{ __('Store Id') }}</label>
                                                                                    <input type="text"
                                                                                        name="aamarpay_store_id"
                                                                                        id="aamarpay_store_id"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['aamarpay_store_id']) ? $admin_payment_setting['aamarpay_store_id'] : '' }}"
                                                                                        placeholder="{{ __('Store Id') }}" />
                                                                                    @if ($errors->has('aamarpay_store_id'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('aamarpay_store_id') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="aamarpay_signature_key"
                                                                                        class="form-label text-dark">{{ __('Signature Key') }}</label>
                                                                                    <input type="text"
                                                                                        name="aamarpay_signature_key"
                                                                                        id="aamarpay_signature_key"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['aamarpay_signature_key']) ? $admin_payment_setting['aamarpay_signature_key'] : '' }}"
                                                                                        placeholder="{{ __('Signature Key') }}" />
                                                                                    @if ($errors->has('aamarpay_signature_key'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('aamarpay_signature_key') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="aamarpay_description"
                                                                                        class="form-label text-dark">{{ __('Description') }}</label>
                                                                                    <input type="text"
                                                                                        name="aamarpay_description"
                                                                                        id="aamarpay_description"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['aamarpay_description']) ? $admin_payment_setting['aamarpay_description'] : '' }}"
                                                                                        placeholder="{{ __('Description') }}" />
                                                                                    @if ($errors->has('aamarpay_description'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('aamarpay_description') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            {{-- PayTR --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="heading22">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse22"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapse22">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('PayTR') }}
                                                                        </span>
                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_paytr_enabled" value="off">

                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_paytr_enabled"
                                                                                id="is_paytr_enabled"
                                                                                {{ isset($admin_payment_setting['is_paytr_enabled']) && $admin_payment_setting['is_paytr_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:4px;"
                                                                                for="is_paytr_enabled">{{ __('Enable') }}
                                                                            </label>
                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapse22"
                                                                    class="accordion-collapse collapse"aria-labelledby="heading22"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="paytr_merchant_id"
                                                                                        class="form-label text-dark">{{ __('Merchant Id') }}</label>
                                                                                    <input type="text"
                                                                                        name="paytr_merchant_id"
                                                                                        id="paytr_merchant_id"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['paytr_merchant_id']) ? $admin_payment_setting['paytr_merchant_id'] : '' }}"
                                                                                        placeholder="{{ __('Merchant Id') }}" />
                                                                                    @if ($errors->has('paytr_merchant_id'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('paytr_merchant_id') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="paytr_merchant_key"
                                                                                        class="form-label text-dark">{{ __('Merchant Key') }}</label>
                                                                                    <input type="text"
                                                                                        name="paytr_merchant_key"
                                                                                        id="paytr_merchant_key"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['paytr_merchant_key']) ? $admin_payment_setting['paytr_merchant_key'] : '' }}"
                                                                                        placeholder="{{ __('Merchant Key') }}" />
                                                                                    @if ($errors->has('paytr_merchant_key'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('paytr_merchant_key') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="paytr_merchant_salt"
                                                                                        class="form-label text-dark">{{ __('Merchant Salt') }}</label>
                                                                                    <input type="text"
                                                                                        name="paytr_merchant_salt"
                                                                                        id="paytr_merchant_salt"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['paytr_merchant_salt']) ? $admin_payment_setting['paytr_merchant_salt'] : '' }}"
                                                                                        placeholder="{{ __('Merchant Salt') }}" />
                                                                                    @if ($errors->has('paytr_merchant_salt'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('paytr_merchant_salt') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            {{-- Yookassa --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="heading23">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse23"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapse23">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('Yookassa') }}
                                                                        </span>
                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_yookassa_enabled"
                                                                                value="off">

                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_yookassa_enabled"
                                                                                id="is_yookassa_enabled"
                                                                                {{ isset($admin_payment_setting['is_yookassa_enabled']) && $admin_payment_setting['is_yookassa_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:4px;"
                                                                                for="is_yookassa_enabled">{{ __('Enable') }}
                                                                            </label>
                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapse23"
                                                                    class="accordion-collapse collapse"aria-labelledby="heading23"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="yookassa_shop_id"
                                                                                        class="form-label text-dark">{{ __('Shop ID Key') }}</label>
                                                                                    <input type="text"
                                                                                        name="yookassa_shop_id"
                                                                                        id="yookassa_shop_id"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['yookassa_shop_id']) ? $admin_payment_setting['yookassa_shop_id'] : '' }}"
                                                                                        placeholder="{{ __('Shop ID Key') }}" />
                                                                                    @if ($errors->has('yookassa_shop_id'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('yookassa_shop_id') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="yookassa_secret"
                                                                                        class="form-label text-dark">{{ __('Secret Key') }}</label>
                                                                                    <input type="text"
                                                                                        name="yookassa_secret"
                                                                                        id="yookassa_secret"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['yookassa_secret']) ? $admin_payment_setting['yookassa_secret'] : '' }}"
                                                                                        placeholder="{{ __('Secret Key') }}" />
                                                                                    @if ($errors->has('yookassa_secret'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('yookassa_secret') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            {{-- Midtrans --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="heading24">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse24"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapse24">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('Midtrans') }}
                                                                        </span>
                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_midtrans_enabled"
                                                                                value="off">

                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_midtrans_enabled"
                                                                                id="is_midtrans_enabled"
                                                                                {{ isset($admin_payment_setting['is_midtrans_enabled']) && $admin_payment_setting['is_midtrans_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:4px;"
                                                                                for="is_midtrans_enabled">{{ __('Enable') }}
                                                                            </label>
                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapse24"
                                                                    class="accordion-collapse collapse"aria-labelledby="heading24"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div
                                                                            class="col-xs-12 col-sm-12 col-md-12 col-lg-12 pb-4">
                                                                            <div class="row pt-2">
                                                                                <label class="pb-2"
                                                                                    for="midtrans_mode">{{ __('Midtrans Mode') }}</label>
                                                                                <div class="col-lg-3">
                                                                                    <div class="border card p-3">
                                                                                        <div class="form-check">
                                                                                            <label
                                                                                                class="form-check-label text-dark"
                                                                                                style="margin-left:15px;">
                                                                                                <input type="radio"
                                                                                                    name="midtrans_mode"
                                                                                                    value="sandbox"
                                                                                                    class="form-check-input"
                                                                                                    {{ !isset($admin_payment_setting['midtrans_mode']) || $admin_payment_setting['midtrans_mode'] == '' || $admin_payment_setting['midtrans_mode'] == 'sandbox' ? 'checked="checked"' : '' }}>

                                                                                                {{ __('Sandbox') }}
                                                                                            </label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-lg-3">
                                                                                    <div class="border card p-3">
                                                                                        <div class="form-check">
                                                                                            <label
                                                                                                class="form-check-label text-dark"
                                                                                                style="margin-left:15px;">
                                                                                                <input type="radio"
                                                                                                    name="midtrans_mode"
                                                                                                    value="live"
                                                                                                    class="form-check-input"
                                                                                                    {{ isset($admin_payment_setting['midtrans_mode']) && $admin_payment_setting['midtrans_mode'] == 'live' ? 'checked="checked"' : '' }}>

                                                                                                {{ __('Live') }}
                                                                                            </label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="midtrans_secret"
                                                                                        class="form-label text-dark">{{ __('Secret Key') }}</label>
                                                                                    <input type="text"
                                                                                        name="midtrans_secret"
                                                                                        id="midtrans_secret"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['midtrans_secret']) ? $admin_payment_setting['midtrans_secret'] : '' }}"
                                                                                        placeholder="{{ __('Secret Key') }}" />
                                                                                    @if ($errors->has('midtrans_secret'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('midtrans_secret') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            {{-- Xendit --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="heading25">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse25"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapse25">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('Xendit') }}
                                                                        </span>
                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_xendit_enabled" value="off">

                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_xendit_enabled"
                                                                                id="is_xendit_enabled"
                                                                                {{ isset($admin_payment_setting['is_xendit_enabled']) && $admin_payment_setting['is_xendit_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:4px;"
                                                                                for="is_xendit_enabled">{{ __('Enable') }}
                                                                            </label>
                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapse25"
                                                                    class="accordion-collapse collapse"aria-labelledby="heading25"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="xendit_api"
                                                                                        class="form-label text-dark">{{ __('API Key') }}</label>
                                                                                    <input type="text"
                                                                                        name="xendit_api"
                                                                                        id="xendit_api"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['xendit_api']) ? $admin_payment_setting['xendit_api'] : '' }}"
                                                                                        placeholder="{{ __('API Key') }}" />
                                                                                    @if ($errors->has('xendit_api'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('xendit_api') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="xendit_token"
                                                                                        class="form-label text-dark">{{ __('Token') }}</label>
                                                                                    <input type="text"
                                                                                        name="xendit_token"
                                                                                        id="xendit_token"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['xendit_token']) ? $admin_payment_setting['xendit_token'] : '' }}"
                                                                                        placeholder="{{ __('Token') }}" />
                                                                                    @if ($errors->has('xendit_token'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('xendit_token') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>



                                                            {{-- Paiement --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="heading26">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse26"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapse26">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('Paiement') }}
                                                                        </span>
                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_paiement_enabled"
                                                                                value="off">

                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_paiement_enabled"
                                                                                id="is_paiement_enabled"
                                                                                {{ isset($admin_payment_setting['is_paiement_enabled']) && $admin_payment_setting['is_paiement_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:4px;"
                                                                                for="is_paiement_enabled">{{ __('Enable') }}
                                                                            </label>
                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapse26"
                                                                    class="accordion-collapse collapse"aria-labelledby="heading26"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="merchant_id"
                                                                                        class="form-label text-dark">{{ __('Merchant ID') }}</label>
                                                                                    <input type="text"
                                                                                        name="merchant_id"
                                                                                        id="merchant_id"
                                                                                        class="form-control"
                                                                                        value="{{ isset($admin_payment_setting['merchant_id']) ? $admin_payment_setting['merchant_id'] : '' }}"
                                                                                        placeholder="{{ __('Merchant ID') }}" />
                                                                                    @if ($errors->has('merchant_id'))
                                                                                        <span
                                                                                            class="invalid-feedback d-block">
                                                                                            {{ $errors->first('merchant_id') }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            {{-- Nepalste --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="heading27">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse27"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapse27">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('Nepalste') }}
                                                                        </span>
                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_nepalste_enabled"
                                                                                value="off">

                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_nepalste_enabled"
                                                                                id="is_nepalste_enabled"
                                                                                {{ isset($admin_payment_setting['is_nepalste_enabled']) && $admin_payment_setting['is_nepalste_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:4px;"
                                                                                for="is_nepalste_enabled">{{ __('Enable') }}
                                                                            </label>
                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapse27" class="accordion-collapse collapse"
                                                                    aria-labelledby="heading27"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="row">
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="nepalste_public_key"
                                                                                            class="form-label text-dark">{{ __('Public Key') }}</label>
                                                                                        <input type="text"
                                                                                            name="nepalste_public_key"
                                                                                            id="nepalste_public_key"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['nepalste_public_key']) ? $admin_payment_setting['nepalste_public_key'] : '' }}"
                                                                                            placeholder="{{ __('Public Key') }}" />
                                                                                        @if ($errors->has('nepalste_public_key'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('nepalste_public_key') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="cinetpay_secret_key"
                                                                                            class="form-label text-dark">{{ __('Secret Key') }}</label>
                                                                                        <input type="text"
                                                                                            name="nepalste_secret_key"
                                                                                            id="nepalste_secret_key"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['nepalste_secret_key']) ? $admin_payment_setting['nepalste_secret_key'] : '' }}"
                                                                                            placeholder="{{ __('Secret Key') }}" />
                                                                                        @if ($errors->has('nepalste_secret_key'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('nepalste_secret_key') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            {{-- Cinetpay --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="heading28">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse28"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapse28">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('Cinetpay') }}
                                                                        </span>
                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_cinetpay_enabled"
                                                                                value="off">

                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_cinetpay_enabled"
                                                                                id="is_cinetpay_enabled"
                                                                                {{ isset($admin_payment_setting['is_cinetpay_enabled']) && $admin_payment_setting['is_cinetpay_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style ="margin-top:4px;"
                                                                                for="is_cinetpay_enabled">{{ __('Enable') }}
                                                                            </label>
                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapse28" class="accordion-collapse collapse"
                                                                    aria-labelledby="heading28"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="row">
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="cinetpay_api_key"
                                                                                            class="form-label text-dark">{{ __('Api Key') }}</label>
                                                                                        <input type="text"
                                                                                            name="cinetpay_api_key"
                                                                                            id="cinetpay_api_key"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['cinetpay_api_key']) ? $admin_payment_setting['cinetpay_api_key'] : '' }}"
                                                                                            placeholder="{{ __('Public Key') }}" />
                                                                                        @if ($errors->has('cinetpay_api_key'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('cinetpay_api_key') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="cinetpay_secret_key"
                                                                                            class="form-label text-dark">{{ __('Secret Key') }}</label>
                                                                                        <input type="text"
                                                                                            name="cinetpay_secret_key"
                                                                                            id="cinetpay_secret_key"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['cinetpay_secret_key']) ? $admin_payment_setting['cinetpay_secret_key'] : '' }}"
                                                                                            placeholder="{{ __('Secret Key') }}" />
                                                                                        @if ($errors->has('cinetpay_secret_key'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('cinetpay_secret_key') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="cinetpay_site_id"
                                                                                            class="form-label text-dark">{{ __('Site Id') }}</label>
                                                                                        <input type="text"
                                                                                            name="cinetpay_site_id"
                                                                                            id="cinetpay_site_id"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['cinetpay_site_id']) ? $admin_payment_setting['cinetpay_site_id'] : '' }}"
                                                                                            placeholder="{{ __('Secret Key') }}" />
                                                                                        @if ($errors->has('cinetpay_site_id'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('cinetpay_site_id') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- Fedapay --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="heading29">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse29"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapse29">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('Fedapay') }}
                                                                        </span>

                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_fedapay_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_fedapay_enabled"
                                                                                id="is_fedapay_enabled"
                                                                                {{ isset($admin_payment_setting['is_fedapay_enabled']) && $admin_payment_setting['is_fedapay_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style="margin-top:px;"
                                                                                for="is_fedapay_enabled">{{ __('Enable') }}</label>
                                                                        </div>

                                                                    </button>
                                                                </h2>
                                                                <div id="collapse29" class="accordion-collapse collapse"
                                                                    aria-labelledby="heading29"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="col-md-12 pb-4">
                                                                                <label
                                                                                    class="fedapay-label form-label text-dark"
                                                                                    for="payhere_mode">{{ __('Fedapay Mode') }}</label>
                                                                                <br>
                                                                                <div class="d-flex">
                                                                                    <div class="mr-2"
                                                                                        style="margin-right: 15px;">
                                                                                        <div class="border card p-3">
                                                                                            <div class="form-check">
                                                                                                <label
                                                                                                    class="form-check-labe text-dark"
                                                                                                    style="margin-left:15px;">
                                                                                                    <input type="radio"
                                                                                                        name="fedapay_mode"
                                                                                                        value="sandbox"
                                                                                                        class="form-check-input"
                                                                                                        {{ !isset($admin_payment_setting['fedapay_mode']) || $admin_payment_setting['fedapay_mode'] == '' || $admin_payment_setting['fedapay_mode'] == 'sandbox' ? 'checked="checked"' : '' }}>
                                                                                                    {{ __('Sandbox') }}
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mr-2">
                                                                                        <div class="border card p-3">
                                                                                            <div class="form-check">
                                                                                                <label
                                                                                                    class="form-check-labe text-dark"
                                                                                                    style="margin-left:15px;">
                                                                                                    <input type="radio"
                                                                                                        name="fedapay_mode"
                                                                                                        value="live"
                                                                                                        class="form-check-input"
                                                                                                        {{ isset($admin_payment_setting['fedapay_mode']) && $admin_payment_setting['fedapay_mode'] == 'live' ? 'checked="checked"' : '' }}>
                                                                                                    {{ __('Live') }}
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>


                                                                            <div class="row">
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="fedapay_client_id"
                                                                                            class="form-label text-dark">{{ __('Public Key') }}</label>
                                                                                        <input type="text"
                                                                                            name="fedapay_public_key"
                                                                                            id="fedapay_public_key"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['fedapay_public_key']) ? $admin_payment_setting['fedapay_public_key'] : '' }}"
                                                                                            placeholder="{{ __('public key') }}" />
                                                                                        @if ($errors->has('fedapay_public_key'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('fedapay_public_key') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="fedapay_secret_key"
                                                                                            class="form-label text-dark">{{ __('Secret Key') }}</label>
                                                                                        <input type="text"
                                                                                            name="fedapay_secret_key"
                                                                                            id="fedapay_secret_key"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['fedapay_secret_key']) ? $admin_payment_setting['fedapay_secret_key'] : '' }}"
                                                                                            placeholder="{{ __('Secret Key') }}" />
                                                                                        @if ($errors->has('fedapay_secret_key'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('fedapay_secret_key') }}
                                                                                            </span>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            {{-- Payhere --}}
                                                            <div class="accordion-item card">
                                                                <h2 class="accordion-header" id="heading30">
                                                                    <button class="accordion-button collapsed"
                                                                        type="button" data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse30"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapse30">
                                                                        <span
                                                                            class="d-flex align-items-center col-form-label text-dark">
                                                                            {{ __('PayHere') }}
                                                                        </span>

                                                                        <div
                                                                            class="form-check form-switch form-switch-right">
                                                                            <input type="hidden"
                                                                                name="is_payhere_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_payhere_enabled"
                                                                                id="is_payhere_enabled"
                                                                                {{ isset($admin_payment_setting['is_payhere_enabled']) && $admin_payment_setting['is_payhere_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label mx-2"
                                                                                style="margin-top:px;"
                                                                                for="is_payhere_enabled">{{ __('Enable') }}</label>
                                                                        </div>

                                                                    </button>
                                                                </h2>
                                                                <div id="collapse30" class="accordion-collapse collapse"
                                                                    aria-labelledby="heading30"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="col-md-12 pb-4">
                                                                                <label
                                                                                    class="fedapay-label form-label text-dark"
                                                                                    for="payhere_mode">{{ __('PayHere Mode') }}</label>
                                                                                <br>
                                                                                <div class="d-flex">
                                                                                    <div class="mr-2"
                                                                                        style="margin-right: 15px;">
                                                                                        <div class="border card p-3">
                                                                                            <div class="form-check">
                                                                                                <label
                                                                                                    class="form-check-labe text-dark"
                                                                                                    style="margin-left:15px;">
                                                                                                    <input type="radio"
                                                                                                        name="payhere_mode"
                                                                                                        value="sandbox"
                                                                                                        class="form-check-input"
                                                                                                        {{ !isset($admin_payment_setting['payhere_mode']) || $admin_payment_setting['payhere_mode'] == '' || $admin_payment_setting['payhere_mode'] == 'sandbox' ? 'checked="checked"' : '' }}>
                                                                                                    {{ __('Sandbox') }}
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mr-2">
                                                                                        <div class="border card p-3">
                                                                                            <div class="form-check">
                                                                                                <label
                                                                                                    class="form-check-labe text-dark"
                                                                                                    style="margin-left:15px;">
                                                                                                    <input type="radio"
                                                                                                        name="payhere_mode"
                                                                                                        value="live"
                                                                                                        class="form-check-input"
                                                                                                        {{ isset($admin_payment_setting['payhere_mode']) && $admin_payment_setting['payhere_mode'] == 'live' ? 'checked="checked"' : '' }}>
                                                                                                    {{ __('Live') }}
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>


                                                                            <div class="row">
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="payhere_merchant_id"
                                                                                            class="form-label text-dark">{{ __('Merchant Id') }}</label>
                                                                                        <input type="text"
                                                                                            name="payhere_merchant_id"
                                                                                            id="payhere_merchant_id"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['payhere_merchant_id']) ? $admin_payment_setting['payhere_merchant_id'] : '' }}"
                                                                                            placeholder="{{ __('Merchant Id') }}" />
                                                                                        @if ($errors->has('payhere_merchant_id'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('payhere_merchant_id') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label
                                                                                            for="payhere_merchant_secret_key"
                                                                                            class="form-label text-dark">{{ __('Merchant Secret') }}</label>
                                                                                        <input type="text"
                                                                                            name="payhere_merchant_secret_key"
                                                                                            id="payhere_merchant_secret_key"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['payhere_merchant_secret_key']) ? $admin_payment_setting['payhere_merchant_secret_key'] : '' }}"
                                                                                            placeholder="{{ __('Secret Key') }}" />
                                                                                        @if ($errors->has('payhere_merchant_secret_key'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('payhere_merchant_secret_key') }}
                                                                                            </span>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label for="payhere_app_id"
                                                                                            class="form-label text-dark">{{ __('App Id') }}</label>
                                                                                        <input type="text"
                                                                                            name="payhere_app_id"
                                                                                            id="payhere_app_id"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['payhere_app_id']) ? $admin_payment_setting['payhere_app_id'] : '' }}"
                                                                                            placeholder="{{ __('App Id') }}" />
                                                                                        @if ($errors->has('payhere_app_id'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('payhere_app_id') }}
                                                                                            </span>
                                                                                        @endif

                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label
                                                                                            for="payhere_app_secret_key"
                                                                                            class="form-label text-dark">{{ __('App Secret') }}</label>
                                                                                        <input type="text"
                                                                                            name="payhere_app_secret_key"
                                                                                            id="payhere_app_secret_key"
                                                                                            class="form-control"
                                                                                            value="{{ isset($admin_payment_setting['payhere_app_secret_key']) ? $admin_payment_setting['payhere_app_secret_key'] : '' }}"
                                                                                            placeholder="{{ __('Secret Key') }}" />
                                                                                        @if ($errors->has('payhere_app_secret_key'))
                                                                                            <span
                                                                                                class="invalid-feedback d-block">
                                                                                                {{ $errors->first('payhere_app_secret_key') }}
                                                                                            </span>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- //Tap payment --}}
                                                            <div class="accordion-item card shadow-none">
                                                                <h2 class="accordion-header" id="heading-2-30">
                                                                    <button class="accordion-button collapsed" type="button"
                                                                        data-bs-toggle="collapse" data-bs-target="#collapse32"
                                                                        aria-expanded="true" aria-controls="collapse32">
                                                                        <span class="d-flex align-items-center">
                                                                            {{ __('Tap') }}
                                                                        </span>

                                                                        <div class="d-flex align-items-center">
                                                                            <span class="me-2">{{ __('Enable') }}</span>
                                                                            <div class="form-check form-switch form-switch-right">
                                                                                <input type="hidden" name="is_tap_enabled"
                                                                                    value="off">
                                                                                <input type="checkbox"
                                                                                    class="form-check-input input-primary"
                                                                                    name="is_tap_enabled" id="is_tap_enabled"
                                                                                    {{ isset($admin_payment_setting['is_tap_enabled']) && $admin_payment_setting['is_tap_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                                <label class="form-check-label"
                                                                                    for="customswitchv1-2"></label>
                                                                            </div>
                                                                        </div>

                                                                    </button>
                                                                </h2>

                                                                <div id="collapse32"
                                                                    class="accordion-collapse collapse"aria-labelledby="heading-2-30"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="form-check form-group">
                                                                                    <label for="company_tap_secret_key"
                                                                                        class="form-label">{{ __('Secret Key') }}</label>
                                                                                    <input type="text" name="company_tap_secret_key"
                                                                                        id="company_tap_secret_key" class="form-control"
                                                                                        value="{{ !isset($admin_payment_setting['company_tap_secret_key']) || is_null($admin_payment_setting['company_tap_secret_key']) ? '' : $admin_payment_setting['company_tap_secret_key'] }}"
                                                                                        placeholder="{{ __('Secret Key') }}">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- AuthorizeNet payment --}}

                                                            <div class="accordion-item">
                                                                <h2 class="accordion-header" id="heading-2-27">
                                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse33" aria-expanded="true" aria-controls="collapse33">
                                                                        <span class="d-flex align-items-center">
                                                                            {{ __('AuthorizeNet') }}
                                                                        </span>
                                                                        <div class="d-flex align-items-center">
                                                                            <span class="me-2">{{__('Enable:')}}</span>
                                                                            <div class="form-check form-switch d-inline-block form-switch-right">
                                                                                <input type="hidden" name="is_authorizenet_enabled" value="off">
                                                                                <input type="checkbox" class="form-check-input" name="is_authorizenet_enabled" id="is_authorizenet_enabled" {{ isset($admin_payment_setting['is_authorizenet_enabled']) && $admin_payment_setting['is_authorizenet_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                                <label class="custom-control-label form-label" for="is_authorizenet_enabled"></label>
                                                                            </div>
                                                                        </div>
                                                                    </button>
                                                                </h2>
                                                                <div id="collapse33" class="accordion-collapse collapse" aria-labelledby="heading-2-27" data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <label for="authorizenet_mode" class="col-form-label">{{ __('AuthorizeNet Mode') }}</label>
                                                                                <div class="d-flex">
                                                                                    <div class="me-2">
                                                                                        <div class="border card p-3">
                                                                                            <div class="form-check">
                                                                                                <label class="form-check-labe text-dark {{ isset($admin_payment_setting['authorizenet_mode']) && $admin_payment_setting['authorizenet_mode'] == 'sandbox' ? 'active' : '' }}">
                                                                                                    <input type="radio" name="authorizenet_mode" value="sandbox" class="form-check-input" {{ (isset($admin_payment_setting['authorizenet_mode']) && $admin_payment_setting['authorizenet_mode'] == '') || (isset($admin_payment_setting['authorizenet_mode']) && $admin_payment_setting['authorizenet_mode'] == 'sandbox') ? 'checked="checked"' : '' }}>{{ __('Sandbox') }}
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="me-2">
                                                                                        <div class="border card p-3">
                                                                                            <div class="form-check">
                                                                                                <label class="form-check-labe text-dark {{ isset($admin_payment_setting['authorizenet_mode']) && $admin_payment_setting['authorizenet_mode'] == 'live' ? 'active' : '' }}">
                                                                                                    <input type="radio" name="authorizenet_mode" value="live" class="form-check-input" {{ isset($admin_payment_setting['authorizenet_mode']) && $admin_payment_setting['authorizenet_mode'] == 'live' ? 'checked="checked"' : '' }}>{{ __('Live') }}
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="authorizenet_merchant_login_id" class="col-form-label">{{ __('Merchant Login ID') }}</label>
                                                                                    <input class="form-control" placeholder="Enter Merchant Login ID" name="authorizenet_merchant_login_id" type="text" value="{{ $admin_payment_setting['authorizenet_merchant_login_id'] ?? '' }}">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="authorizenet_merchant_transaction_key" class="col-form-label">{{ __('Merchant Transaction Key') }}</label>
                                                                                    <input class="form-control" placeholder="Enter Merchant Transaction Key" name="authorizenet_merchant_transaction_key" type="text" value="{{ $admin_payment_setting['authorizenet_merchant_transaction_key'] ?? '' }}">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            {{-- Khalti payment --}}
                                                            <div class="accordion-item">
                                                                <h2 class="accordion-header" id="heading-2-30">
                                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse34" aria-expanded="true" aria-controls="collapse34">
                                                                        <span class="d-flex align-items-center">
                                                                            {{ __('Khalti') }}
                                                                        </span>

                                                                        <div class="d-flex align-items-center">
                                                                            <span class="me-2">{{ __('Enable: ') }}</span>
                                                                            <div class="form-check form-switch form-switch-right">
                                                                                <input type="hidden" name="is_khalti_enabled" value="off">
                                                                                <input type="checkbox" class="form-check-input input-primary" name="is_khalti_enabled" id="is_khalti_enabled" {{ isset($admin_payment_setting['is_khalti_enabled']) && $admin_payment_setting['is_khalti_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                                <label class="form-check-label" for="customswitchv1-2"></label>
                                                                            </div>
                                                                        </div>

                                                                    </button>
                                                                </h2>

                                                                <div id="collapse34" class="accordion-collapse collapse" aria-labelledby="heading-2-30" data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <label for="khalti_mode" class="col-form-label">{{ __('Khalti Mode') }}</label>
                                                                                <div class="d-flex">
                                                                                    <div class="me-2">
                                                                                        <div class="border card p-3">
                                                                                            <div class="form-check">
                                                                                                <label class="form-check-labe text-dark {{ isset($admin_payment_setting['khalti_mode']) && $admin_payment_setting['khalti_mode'] == 'sandbox' ? 'active' : '' }}">
                                                                                                    <input type="radio" name="khalti_mode" value="sandbox" class="form-check-input" {{ (isset($admin_payment_setting['khalti_mode']) && $admin_payment_setting['khalti_mode'] == '') || (isset($admin_payment_setting['khalti_mode']) && $admin_payment_setting['khalti_mode'] == 'sandbox') ? 'checked="checked"' : '' }}>{{ __('Sandbox') }}
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="me-2">
                                                                                        <div class="border card p-3">
                                                                                            <div class="form-check">
                                                                                                <label class="form-check-labe text-dark {{ isset($admin_payment_setting['khalti_mode']) && $admin_payment_setting['khalti_mode'] == 'live' ? 'active' : '' }}">
                                                                                                    <input type="radio" name="khalti_mode" value="live" class="form-check-input" {{ isset($admin_payment_setting['khalti_mode']) && $admin_payment_setting['khalti_mode'] == 'live' ? 'checked="checked"' : '' }}>{{ __('Live') }}
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="khalti_secret_key" class="col-form-label">{{ __('Secret Key') }}</label>
                                                                                    <input class="form-control" placeholder="Enter Secret Key" name="khalti_secret_key" type="text" value="{{ $admin_payment_setting['khalti_secret_key'] ?? '' }}">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="khalti_public_key" class="col-form-label">{{ __('Public Key') }}</label>
                                                                                    <input class="form-control" placeholder="Enter Public Key" name="khalti_public_key" type="text" value="{{ $admin_payment_setting['khalti_public_key'] ?? '' }}">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            {{-- Ozow --}}
                                                            <div class="accordion-item card shadow-none">
                                                                <h2 class="accordion-header" id="heading-2-35">
                                                                    <button class="accordion-button collapsed" type="button"
                                                                        data-bs-toggle="collapse" data-bs-target="#collapse35"
                                                                        aria-expanded="true" aria-controls="collapse35">
                                                                        <span class="d-flex align-items-center">
                                                                            {{ __('Ozow') }}
                                                                        </span>

                                                                        <div class="d-flex align-items-center">
                                                                            <span class="me-2">{{__('Enable:')}}</span>
                                                                            <div class="form-check form-switch d-inline-block form-switch-right">
                                                                                <input type="hidden" name="is_ozow_enabled" value="off">
                                                                                <input type="checkbox" class="form-check-input" name="is_ozow_enabled" id="is_ozow_enabled" {{ isset($admin_payment_setting['is_ozow_enabled']) && $admin_payment_setting['is_ozow_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                                <label class="custom-control-label form-label" for="is_ozow_enabled"></label>
                                                                            </div>
                                                                        </div>

                                                                    </button>
                                                                </h2>

                                                                <div id="collapse35"
                                                                    class="accordion-collapse collapse"aria-labelledby="heading-2-35"
                                                                    data-bs-parent="#accordionExample">
                                                                    <div class="accordion-body">
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <label for="company_ozow_mode" class="col-form-label">{{ __('Ozow Mode') }}</label>
                                                                                <div class="d-flex">
                                                                                    <div class="me-2">
                                                                                        <div class="border card p-3">
                                                                                            <div class="form-check">
                                                                                                <label class="form-check-labe text-dark {{ isset($payment['company_ozow_mode']) && $payment['company_ozow_mode'] == 'sandbox' ? 'active' : '' }}">
                                                                                                    <input type="radio"
                                                                                                        name="company_ozow_mode" value="sandbox"
                                                                                                        class="form-check-input"
                                                                                                        {{ (isset($payment['company_ozow_mode']) && $payment['company_ozow_mode'] == '') || (isset($payment['company_ozow_mode']) && $payment['company_ozow_mode'] == 'sandbox') ? 'checked="checked"' : '' }}>{{ __('Sandbox') }}
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="me-2">
                                                                                        <div class="border card p-3">
                                                                                            <div class="form-check">
                                                                                                <label
                                                                                                    class="form-check-labe text-dark {{ isset($payment['company_ozow_mode']) && $payment['company_ozow_mode'] == 'live' ? 'active' : '' }}">
                                                                                                    <input type="radio"
                                                                                                        name="company_ozow_mode" value="live"
                                                                                                        class="form-check-input"
                                                                                                        {{ isset($payment['company_ozow_mode']) && $payment['company_ozow_mode'] == 'live' ? 'checked="checked"' : '' }}>{{ __('Live') }}
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="company_ozow_site_key"
                                                                                        class="form-label">{{ __('Ozow Site Key') }}</label>
                                                                                    <input type="text" name="company_ozow_site_key"
                                                                                        id="company_ozow_site_key" class="form-control"
                                                                                        value="{{ !isset($payment['company_ozow_site_key']) || is_null($payment['company_ozow_site_key']) ? '' : $payment['company_ozow_site_key'] }}"
                                                                                        placeholder="{{ __('Ozow Site Key') }}">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="company_ozow_private_key"
                                                                                        class="form-label">{{ __('Ozow Private Key') }}</label>
                                                                                    <input type="text" name="company_ozow_private_key"
                                                                                        id="company_ozow_private_key" class="form-control"
                                                                                        value="{{ !isset($payment['company_ozow_private_key']) || is_null($payment['company_ozow_private_key']) ? '' : $payment['company_ozow_private_key'] }}"
                                                                                        placeholder="{{ __('Ozow Private Key') }}">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="company_ozow_api_key"
                                                                                        class="form-label">{{ __('Ozow Api Key') }}</label>
                                                                                    <input type="text" name="company_ozow_api_key"
                                                                                        id="company_ozow_api_key" class="form-control"
                                                                                        value="{{ !isset($payment['company_ozow_api_key']) || is_null($payment['company_ozow_api_key']) ? '' : $payment['company_ozow_api_key'] }}"
                                                                                        placeholder="{{ __('Ozow Api Key') }}">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="card-footer text-end">
                                    <button class="btn-submit btn btn-primary" type="submit">
                                        {{ __('Save Changes') }}
                                    </button>
                                </div>
                            </div>


                            {{ Form::close() }}
                    </div>
                    @endif

                    @if (Auth::user()->isUsers())
                        @can('System Settings')
                            <div id="system-settings" class="card">

                                <div class="email-setting-wrap">
                                    {{ Form::model($settings, ['route' => 'system.settings', 'method' => 'POST']) }}

                                    {{ Form::hidden('system_settings', '1') }}

                                    <div class="card-header">
                                        <h3 class="h5">{{ __('System Settings') }}</h3>
                                        <small class="text-muted">{{ __('Edit your system details') }}</small>
                                    </div>
                                    <div class="row card-body">
                                        <div class="form-group col-md-4">
                                            {{ Form::label('low_product_stock_threshold', __('Low Product Stock Threshold'), ['class' => 'form-label text-dark', 'id' => 'number']) }}
                                            {{ Form::number('low_product_stock_threshold', null, ['class' => 'form-control font-style']) }}
                                        </div>
                                        <div class="form-group col-md-4">
                                            {{ Form::label('barcode_type', __('Barcode Type'), ['class' => 'form-label text-dark']) }}
                                            {{ Form::select('barcode_type', ['code128' => 'code 128', 'code39' => 'Code 39', 'code93' => 'code 93', 'code93' => 'code 93', 'datamatrix' => 'Data Matrix'], null, ['class' => 'form-control', 'data-toggle' => 'select']) }}
                                        </div>
                                        <div class="form-group col-md-4">
                                            {{ Form::label('barcode_format', __('Barcode Format'), ['class' => 'form-label text-dark']) }}
                                            {{ Form::select('barcode_format', ['css' => 'CSS', 'bmp' => 'BMP'], null, ['class' => 'form-control', 'data-toggle' => 'select']) }}
                                        </div>

                                        <div class="form-group col-md-4">
                                            {{ Form::label('site_currency', __('Currency *'), ['class' => 'form-label text-dark']) }}
                                            {{ Form::text('site_currency', null, ['class' => 'form-control font-style', 'required' => 'required']) }}
                                        </div>
                                        <div class="form-group col-md-4">
                                            {{ Form::label('site_currency_symbol', __('Currency Symbol *'), ['class' => 'form-label text-dark']) }}
                                            {{ Form::text('site_currency_symbol', null, ['class' => 'form-control', 'required' => 'required']) }}
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                {{ Form::label('currencysymbolposition', __('Currency Symbol Position'), ['class' => 'form-label text-dark']) }}
                                                <div class="row mt-2">
                                                    <div class="col-md-6">
                                                        <div class="form-check-inline">
                                                            {{ Form::radio('site_currency_symbol_position', 'pre', null, ['class' => 'form-check-input', 'id' => 'presymbol']) }}
                                                            {{ Form::label('presymbol', __('Pre'), ['class' => 'form-check-label']) }}
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-check-inline">
                                                            {{ Form::radio('site_currency_symbol_position', 'post', null, ['class' => 'form-check-input', 'id' => 'postsymbol']) }}
                                                            {{ Form::label('postsymbol', __('Post'), ['class' => 'form-check-label']) }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-4">
                                            {{ Form::label('site_date_format', __('Date Format'), ['class' => 'form-label text-dark']) }}
                                            {{ Form::select('site_date_format', ['M j, Y' => date('M j, Y'), 'd-m-Y' => date('d-m-Y'), 'm-d-Y' => date('m-d-Y'), 'Y-m-d' => date('Y-m-d')], null, ['class' => 'form-control', 'data-toggle' => 'select']) }}
                                        </div>
                                        <div class="form-group col-md-4">
                                            {{ Form::label('site_time_format', __('Time Format'), ['class' => 'form-label text-dark']) }}
                                            {{ Form::select('site_time_format', ['g:i A' => date('g:i A'), 'g:i a' => date('g:i a'), 'H:i' => date('H:i')], null, ['class' => 'form-control', 'data-toggle' => 'select']) }}
                                        </div>
                                        <div class="form-group col-md-4">
                                        </div>
                                        <div class="form-group col-md-4">
                                            {{ Form::label('purchase_invoice_prefix', __('Purchase Invoice Prefix'), ['class' => 'form-label text-dark']) }}
                                            {{ Form::text('purchase_invoice_prefix', null, ['class' => 'form-control']) }}
                                        </div>
                                        <div class="form-group col-md-4">
                                            {{ Form::label('sale_invoice_prefix', __('Sale Invoice Prefix'), ['class' => 'form-label text-dark']) }}
                                            {{ Form::text('sale_invoice_prefix', null, ['class' => 'form-control']) }}
                                        </div>
                                        <div class="form-group col-md-4">
                                            {{ Form::label('quotation_invoice_prefix', __('Quotation Invoice Prefix'), ['class' => 'form-label text-dark']) }}
                                            {{ Form::text('quotation_invoice_prefix', null, ['class' => 'form-control']) }}
                                        </div>
                                    </div>
                                    <div class="card-footer text-right text-end">
                                        {{ Form::submit(__('Save Changes'), ['class' => 'btn btn-primary']) }}
                                    </div>
                                    {{ Form::close() }}
                                </div>
                            </div>
                        @endcan
                    @endif

                    @if (Auth::user()->isSuperAdmin())
                        <div id="recaptcha-settings" class="card">
                            <div class="col-md-12">
                                <form method="POST" action="{{ route('recaptcha.settings.store') }}"
                                    accept-charset="UTF-8">
                                    @csrf
                                    <div class="card-header">
                                        <div class="row">
                                            <div class="col-lg-8 col-md-8 col-sm-8">
                                                <h5 class="">{{ __('ReCaptcha settings') }}</h5>
                                                <small class="text-secondary font-weight-bold">
                                                    ({{ __('How to Get Google reCaptcha Site and Secret key') }})
                                                </small>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-4 text-end">
                                                <div class="switch-width">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" name="recaptcha_module"
                                                            id="recaptcha_module" data-toggle="switchbutton"
                                                            {{ isset($settings['recaptcha_module']) && $settings['recaptcha_module'] == 'yes' ? 'checked="checked"' : '' }}
                                                            value="yes" data-onstyle="primary">
                                                        <label class="custom-control-label form-control-label px-2"
                                                            for="recaptcha_module"></label>
                                                        <br>
                                                        <a href="https://phppot.com/php/how-to-get-google-recaptcha-site-and-secret-key/"
                                                            target="_blank" class="text-blue"></a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group col switch-width">
                                                    {{ Form::label('google_recaptcha_version', __('Google Recaptcha Version'), ['class' => ' col-form-label']) }}

                                                    {{ Form::select('google_recaptcha_version', $google_recaptcha_version, isset($setting['google_recaptcha_version']) ? $setting['google_recaptcha_version'] : 'v2-checkbox', ['id' => 'google_recaptcha_version', 'class' => 'form-control choices', 'searchEnabled' => 'true']) }}
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-6 col-sm-6 form-group">
                                                <label for="google_recaptcha_key"
                                                    class="form-label">{{ __('Google Recaptcha Key') }}</label>
                                                <input class="form-control"
                                                    placeholder="{{ __('Enter Google Recaptcha Key') }}"
                                                    name="google_recaptcha_key" type="text"
                                                    value="{{ $settings['google_recaptcha_key'] ?? '' }}"
                                                    id="google_recaptcha_key">
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-6 form-group">
                                                <label for="google_recaptcha_secret"
                                                    class="form-label">{{ __('Google Recaptcha Secret') }}</label>
                                                <input class="form-control"
                                                    placeholder="{{ __('Enter Google Recaptcha Secret') }}"
                                                    name="google_recaptcha_secret" type="text"
                                                    value="{{ $settings['google_recaptcha_secret'] ?? '' }}"
                                                    id="google_recaptcha_secret">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer text-end">
                                        {{ Form::submit(__('Save Changes'), ['class' => 'btn btn-xs btn-primary']) }}
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif


                    @can('Billing Settings')
                        <div id="owner-settings" class="card">

                            <div class="email-setting-wrap">
                                {{ Form::model($settings, ['route' => 'system.settings', 'method' => 'POST']) }}

                                <div class="card-header">
                                    <h3 class="h5">{{ __('Company Settings') }}</h3>
                                    <small class="text-muted">{{ __('Edit your company details') }}</small>
                                </div>

                                <div class="row card-body">
                                    <div class="form-group col-md-4">
                                        {{ Form::label('company_name', __('Company Name *'), ['class' => 'form-label text-dark']) }}
                                        {{ Form::text('company_name', null, ['class' => 'form-control font-style', 'required' => 'required', 'placeholder' => __('Enter Company Name')]) }}
                                    </div>
                                    <div class="form-group col-md-4">
                                        {{ Form::label('company_address', __('Address'), ['class' => 'form-label text-dark']) }}
                                        {{ Form::text('company_address', null, ['class' => 'form-control font-style', 'placeholder' => __('Enter Company Address')]) }}
                                    </div>
                                    <div class="form-group col-md-4">
                                        {{ Form::label('company_city', __('City'), ['class' => 'form-label text-dark']) }}
                                        {{ Form::text('company_city', null, ['class' => 'form-control font-style', 'placeholder' => __('Enter Company City')]) }}
                                    </div>
                                    <div class="form-group col-md-4">
                                        {{ Form::label('company_state', __('State'), ['class' => 'form-label text-dark']) }}
                                        {{ Form::text('company_state', null, ['class' => 'form-control font-style', 'placeholder' => __('Enter Company State')]) }}
                                    </div>
                                    <div class="form-group col-md-4">
                                        {{ Form::label('company_zipcode', __('Zip/Post Code'), ['class' => 'form-label text-dark']) }}
                                        {{ Form::text('company_zipcode', null, ['class' => 'form-control', 'placeholder' => __('Enter Company Zip/Post Code')]) }}
                                    </div>
                                    <div class="form-group  col-md-4">
                                        {{ Form::label('company_country', __('Country'), ['class' => 'form-label text-dark']) }}
                                        {{ Form::text('company_country', null, ['class' => 'form-control font-style', 'placeholder' => __('Enter Company Country')]) }}
                                    </div>
                                    <div class="form-group col-md-4">
                                        {{ Form::label('company_telephone', __('Telephone'), ['class' => 'form-label text-dark']) }}
                                        {{ Form::text('company_telephone', null, ['class' => 'form-control', 'placeholder' => __('Enter Company Telephone')]) }}
                                    </div>
                                    <div class="form-group col-md-4">
                                        <div class="form-group">
                                            <div class="row" style="margin-left:13px;">
                                                <div class="col-md-6">
                                                    <div class="form-check form-check-inline">
                                                        <input type="radio" id="customRadio8" name="tax_type"
                                                            value="VAT" class="form-check-input"
                                                            {{ $settings['tax_type'] == 'VAT' ? 'checked' : '' }}>
                                                        <label class="form-check-label"
                                                            for="customRadio8">{{ __('VAT Number') }}</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-check form-check-inline">
                                                        <input type="radio" id="customRadio7" name="tax_type"
                                                            value="GST" class="form-check-input"
                                                            {{ $settings['tax_type'] == 'GST' ? 'checked' : '' }}>
                                                        <label class="form-check-label"
                                                            for="customRadio7">{{ __('GST Number') }}</label>
                                                    </div>
                                                </div>
                                            </div>
                                            {{ Form::text('vat_number', null, ['class' => 'form-control mt-2', 'placeholder' => __('Enter VAT / GST Number')]) }}

                                        </div>
                                    </div>

                                </div>
                                <div class="card-footer text-right text-end">
                                    {{ Form::submit(__('Save Changes'), ['class' => 'btn btn-primary']) }}
                                </div>
                                {{ Form::close() }}

                            </div>
                        </div>
                    @endcan


                    @if (Auth::user()->parent_id == 1)
                        <div id="twilio-settings" class="card">

                            <div class="card-header">
                                <h5>{{ __('Twilio Settings') }}</h5>
                                <small class="text-muted">{{ __('Edit your Twilio settings') }}</small>
                            </div>

                            <div class="card-body">
                                {{ Form::model($settings, ['route' => 'twilio.setting', 'method' => 'post']) }}<div
                                    class="row">

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {{ Form::label('twilio_sid', __('Twilio SID '), ['class' => 'form-label']) }}
                                            {{ Form::text('twilio_sid', isset($settings['twilio_sid']) ? $settings['twilio_sid'] : '', ['class' => 'form-control w-100', 'placeholder' => __('Enter Twilio SID'), 'required' => 'required']) }}
                                            @error('twilio_sid')
                                                <span class="invalid-twilio_sid" role="alert">
                                                    <strong class="text-danger">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {{ Form::label('twilio_token', __('Twilio Token'), ['class' => 'form-label']) }}
                                            {{ Form::text('twilio_token', isset($settings['twilio_token']) ? $settings['twilio_token'] : '', ['class' => 'form-control w-100', 'placeholder' => __('Enter Twilio Token'), 'required' => 'required']) }}
                                            @error('twilio_token')
                                                <span class="invalid-twilio_token" role="alert">
                                                    <strong class="text-danger">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {{ Form::label('twilio_from', __('Twilio From'), ['class' => 'form-label']) }}
                                            {{ Form::text('twilio_from', isset($settings['twilio_from']) ? $settings['twilio_from'] : '', ['class' => 'form-control w-100', 'placeholder' => __('Enter Twilio From'), 'required' => 'required']) }}
                                            @error('twilio_from')
                                                <span class="invalid-twilio_from" role="alert">
                                                    <strong class="text-danger">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>


                                    <div class="col-md-12 mt-4 mb-2">
                                        <h5 class="small-title">{{ __('Module Settings') }}</h5>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <ul class="list-group">
                                            <li class="list-group-item">
                                                <div class=" form-switch form-switch-right">
                                                    <span>{{ __('New Customer') }}</span>
                                                    {{ Form::checkbox('twilio_customer_notification', '1', isset($settings['twilio_customer_notification']) && $settings['twilio_customer_notification'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'twilio_customer_notification']) }}
                                                    <label class="form-check-label"
                                                        for="twilio_customer_notification"></label>
                                                </div>

                                            </li>
                                            <li class="list-group-item">
                                                <div class=" form-switch form-switch-right">
                                                    <span>{{ __('New Vendor') }}</span>
                                                    {{ Form::checkbox('twilio_vendor_notification', '1', isset($settings['twilio_vendor_notification']) && $settings['twilio_vendor_notification'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'twilio_vendor_notification']) }}
                                                    <label class="form-check-label"
                                                        for="twilio_vendor_notification"></label>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <ul class="list-group">
                                            <li class="list-group-item">
                                                <div class=" form-switch form-switch-right">
                                                    <span>{{ __('New Quotation') }}</span>
                                                    {{ Form::checkbox('twilio_quotation_notification', '1', isset($settings['twilio_quotation_notification']) && $settings['twilio_quotation_notification'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'twilio_quotation_notification']) }}
                                                    <label class="form-check-label"
                                                        for="twilio_quotation_notification"></label>
                                                </div>
                                            </li>

                                            <li class="list-group-item">
                                                <div class=" form-switch form-switch-right">
                                                    <span>{{ __('New Sales') }}</span>
                                                    {{ Form::checkbox('twilio_sales_notification', '1', isset($settings['twilio_sales_notification']) && $settings['twilio_sales_notification'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'twilio_sales_notification']) }}
                                                    <label class="form-check-label"
                                                        for="twilio_sales_notification"></label>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <ul class="list-group">
                                            <li class="list-group-item">
                                                <div class=" form-switch form-switch-right">
                                                    <span>{{ __('New Return') }}</span>
                                                    {{ Form::checkbox('twilio_return_notification', '1', isset($settings['twilio_return_notification']) && $settings['twilio_return_notification'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'twilio_return_notification']) }}
                                                    <label class="form-check-label"
                                                        for="twilio_return_notification"></label>
                                                </div>
                                            </li>

                                            <li class="list-group-item">
                                                <div class=" form-switch form-switch-right">
                                                    <span>{{ __('New Purchase') }}</span>
                                                    {{ Form::checkbox('twilio_purchase_notification', '1', isset($settings['twilio_purchase_notification']) && $settings['twilio_purchase_notification'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'twilio_purchase_notification']) }}
                                                    <label class="form-check-label"
                                                        for="twilio_purchase_notification"></label>
                                                </div>
                                            </li>

                                        </ul>
                                    </div>

                                </div>
                                <div class="card-footer text-end pb-0 pe-0">
                                    <div class="form-group mb-0">
                                        <input class="btn btn-print-invoice btn-primary" type="submit"
                                            value="{{ __('Save Changes') }}">
                                    </div>
                                </div>
                                {{ Form::close() }}
                            </div>

                        </div>
                    @endif

                    @if (Auth::user()->parent_id == 1)
                        <div id="email-settings" class="card">
                            <div class="email-setting-wrap ">
                                {{ Form::open(['route' => 'general.settings', 'method' => 'POST']) }}

                                <div class="card-header">
                                    <h3 class="h5">{{ __('Email Settings') }}</h3>
                                    <p class="text-sm">(This SMTP will be used for sending your company-level email. If
                                        this field is empty, then SuperAdmin SMTP will be used for sending emails.)</p>

                                </div>

                                <div class="row card-body pb-0">
                                    <div class="form-group col-md-4">
                                        {{ Form::label('mail_driver', __('Mail Driver'), ['class' => 'col-form-label text-dark']) }}
                                        {{ Form::text('mail_driver', !empty($settings['MAIL_DRIVER']) ? $settings['MAIL_DRIVER'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail Driver')]) }}
                                        @error('mail_driver')
                                            <span class="invalid-mail_driver" role="alert">
                                                <strong class="text-danger">{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        {{ Form::label('mail_host', __('Mail Host'), ['class' => 'col-form-label text-dark']) }}
                                        {{ Form::text('mail_host', !empty($settings['MAIL_HOST']) ? $settings['MAIL_HOST'] : '', ['class' => 'form-control ', 'placeholder' => __('Enter Mail Driver')]) }}
                                        @error('mail_host')
                                            <span class="invalid-mail_driver" role="alert">
                                                <strong class="text-danger">{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        {{ Form::label('mail_port', __('Mail Port'), ['class' => 'col-form-label text-dark']) }}
                                        {{ Form::text('mail_port', !empty($settings['MAIL_PORT']) ? $settings['MAIL_PORT'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail Port')]) }}
                                        @error('mail_port')
                                            <span class="invalid-mail_port" role="alert">
                                                <strong class="text-danger">{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        {{ Form::label('mail_username', __('Mail Username'), ['class' => 'col-form-label text-dark']) }}
                                        {{ Form::text('mail_username', !empty($settings['MAIL_USERNAME']) ? $settings['MAIL_USERNAME'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail Username')]) }}
                                        @error('mail_username')
                                            <span class="invalid-mail_username" role="alert">
                                                <strong class="text-danger">{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        {{ Form::label('mail_password', __('Mail Password'), ['class' => 'col-form-label text-dark']) }}
                                        {{ Form::text('mail_password', !empty($settings['MAIL_PASSWORD']) ? $settings['MAIL_PASSWORD'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail Password')]) }}
                                        @error('mail_password')
                                            <span class="invalid-mail_password" role="alert">
                                                <strong class="text-danger">{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        {{ Form::label('mail_encryption', __('Mail Encryption'), ['class' => 'col-form-label text-dark']) }}
                                        {{ Form::text('mail_encryption', !empty($settings['MAIL_ENCRYPTION']) ? $settings['MAIL_ENCRYPTION'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail Encryption')]) }}
                                        @error('mail_encryption')
                                            <span class="invalid-mail_encryption" role="alert">
                                                <strong class="text-danger">{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        {{ Form::label('mail_from_address', __('Mail From Address'), ['class' => 'col-form-label text-dark']) }}
                                        {{ Form::text('mail_from_address', !empty($settings['MAIL_FROM_ADDRESS']) ? $settings['MAIL_FROM_ADDRESS'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail From Address')]) }}
                                        @error('mail_from_address')
                                            <span class="invalid-mail_from_address" role="alert">
                                                <strong class="text-danger">{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        {{ Form::label('mail_from_name', __('Mail From Name'), ['class' => 'col-form-label text-dark']) }}
                                        {{ Form::text('mail_from_name', !empty($settings['MAIL_FROM_NAME']) ? $settings['MAIL_FROM_NAME'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail From Name')]) }}
                                        @error('mail_from_name')
                                            <span class="invalid-mail_from_name" role="alert">
                                                <strong class="text-danger">{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="card-footer text-right">
                                    <a href="#" class="btn btn-primary send_email"
                                        data-title="{{ __('Send Test Mail') }}"
                                        data-url="{{ route('test.email') }}">
                                        {{ __('Send Test Mail') }}
                                    </a>
                                    <div class="  float-end  text-right">
                                        {{ Form::submit(__('Save Changes'), ['class' => 'btn btn-primary float-end']) }}
                                    </div>
                                </div>
                                {{ Form::close() }}
                            </div>
                        </div>
                    @endif

                    @if (Auth::user()->parent_id == 1)
                        <div id="email-notification-settings" class="card">

                            <div class="col-md-12">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-lg-8 col-md-8 col-sm-8">
                                            <h5>{{ __('Email Notification Settings') }}</h5>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <div class="row">
                                        @foreach ($EmailTemplates as $EmailTemplate)
                                            <div class="col-lg-4 col-md-6 col-sm-6 form-group">
                                                <div class="list-group">
                                                    <div class="form-switch form-switch-right">
                                                        <label class="form-label"
                                                            style="margin-left:5%;">{{ $EmailTemplate->name }}</label>

                                                        <input class="form-check-input email-template-checkbox"
                                                            id="email_tempalte_{{ $EmailTemplate->template->id }}"
                                                            type="checkbox"
                                                            @if ($EmailTemplate->template->is_active == 1) checked="checked" @endif
                                                            type="checkbox"
                                                            value="{{ $EmailTemplate->template->is_active }}"
                                                            data-url="{{ route('status.email.language', [$EmailTemplate->template->id]) }}" />
                                                        <label class="form-check-label"
                                                            for="email_tempalte_{{ $EmailTemplate->template->id }}"></label>


                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif



                    @can('Billing Settings')
                        <div id="invoice-footer-settings" class="card">

                            <div class="email-setting-wrap">
                                {{ Form::model($settings, ['route' => 'invoice.footer.settings', 'method' => 'POST']) }}

                                <div class="card-header">
                                    <h3 class="h5">{{ __('Invoice Footer Details') }}</h3>
                                    <small>{{ __('The following will be displayed in the invoice footer.') }}</small>
                                </div>

                                <div class="row card-body">
                                    <div class="form-group col-md-12">
                                        {{ Form::label('invoice_footer_title', __('Invoice Footer Title'), ['class' => 'form-label text-dark']) }}
                                        {{ Form::text('invoice_footer_title', null, ['class' => 'form-control', 'placeholder' => __('Enter Invoice Footer Title'), 'required' => 'required']) }}
                                    </div>
                                    <div class="form-group col-md-12">
                                        {{ Form::label('invoice_footer_notes', __('Invoice Footer Notes'), ['class' => 'form-label text-dark']) }}
                                        {{ Form::textarea('invoice_footer_notes', null, ['class' => 'form-control', 'placeholder' => __('Enter Invoice Footer Notes'), 'required' => 'required', 'rows' => 3, 'style' => 'resize: none']) }}
                                    </div>

                                </div>
                                <div class="card-footer text-right text-end">
                                    {{ Form::submit(__('Save Changes'), ['class' => 'btn btn-primary']) }}
                                </div>
                                {{ Form::close() }}
                            </div>
                        </div>
                    @endcan

                    @can('Manage Purchases')
                        <div id="purchase-invoice-settings" class="card">
                            <div class="card-header">
                                <h3 class="h5">{{ __('Purchase invoice') }}</h3>
                            </div>
                            <div class="row">
                                <div class="col-md-3 my-4">
                                    {{ Form::model($settings, ['route' => 'template.settings', 'method' => 'POST', 'enctype' => 'multipart/form-data', 'id' => 'purchaseForm']) }}

                                    <div class="form-group ms-3 me-2">
                                        <label for="address"
                                            class="form-label text-dark">{{ __('Invoice Template') }}</label>
                                        <select class="form-control" data-toggle="select"
                                            name="purchase_invoice_template">
                                            @foreach (\App\Models\Utility::templateData()['templates'] as $key => $template)
                                                <option value="{{ $key }}"
                                                    {{ isset($settings['purchase_invoice_template']) && $settings['purchase_invoice_template'] == $key ? 'selected' : '' }}>
                                                    {{ $template }}</option>
                                            @endforeach
                                        </select>
                                    </div>



                                    <div class="form-group d-flex align-items-center justify-content-between">
                                        <label for="address" class="col-form-label ms-3">{{ __('QR Display?') }}</label>
                                        <div class="d-flex align-items-center">
                                            <div class="form-check form-switch custom-switch-v1 mt-2">
                                                <input type="hidden" name="bill_qr_display" value="off">
                                                <input type="checkbox" class="form-check-input input-primary"
                                                    id="customswitchv1-1 bill_qr_display" name="bill_qr_display"
                                                    {{ isset($settings['bill_qr_display']) && $settings['bill_qr_display'] == 'on' ? 'checked="checked"' : '' }}>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="form-group ms-3">
                                        <label class="form-label">{{ __('Color Input') }}</label>
                                        <div class="row gutters-xs">
                                            @foreach (\App\Models\Utility::templateData()['colors'] as $key => $color)
                                                <div class="col-auto">
                                                    <label class="colorinput">
                                                        <input name="purchase_invoice_color" type="radio"
                                                            value="{{ $color }}" class="colorinput-input"
                                                            {{ isset($settings['purchase_invoice_color']) && $settings['purchase_invoice_color'] == $color ? 'checked' : '' }}>
                                                        <span class="colorinput-color"
                                                            style="background: #{{ $color }}"></span>
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="form-group ms-3">
                                        <label class="col-form-label">Purchase Invoice Logo</label>
                                        <div class="choose-files">
                                            <label for="purchase_logo">
                                                <div class="bg-primary purchase_logo_update">
                                                    <i class="ti ti-upload px-1"></i>{{ __('Choose file here') }}
                                                </div>
                                                <input type="file" name="purchase_logo" id="purchase_logo"
                                                    class="form-control file" data-filename="purchase_logo_update"
                                                    onchange="document.getElementById('blah11').src = window.URL.createObjectURL(this.files[0])">
                                                <strong>
                                                    <span id="purchaseBillError" class="text-danger"
                                                        style="display: none;"></span>
                                                </strong>
                                                <br>
                                            </label>
                                        </div>
                                    </div>

                                    <hr>

                                    {{ Form::submit(__('Save Changes'), ['class' => 'btn btn-primary float-start ms-3']) }}

                                    {{ Form::close() }}

                                </div>
                                <div class="col-md-9">
                                    <iframe id="purchase_invoice_frame" class="w-100 h-874 my-2" frameborder="0"
                                        src="{{ route('purchased.invoice.preview', [$settings['purchase_invoice_template'], $settings['purchase_invoice_color']]) }}"></iframe>
                                </div>
                            </div>
                        </div>
                    @endcan

                    @can('Manage Sales')
                        <div id="sale-invoice-settings" class="card">
                            <div class="card-header">
                                <h3 class="h5">{{ __('Sale invoice') }}</h3>
                            </div>
                            <div class="row">
                                <div class="col-md-3 my-4">
                                    {{ Form::model($settings, ['route' => 'template.settings', 'method' => 'POST', 'enctype' => 'multipart/form-data', 'id' => 'saleForm']) }}

                                    <div class="form-group ms-3 me-2">
                                        <label for="address"
                                            class='form-label text-dark'>{{ __('Invoice Template') }}</label>
                                        <select class="form-control" data-toggle="select" name="sale_invoice_template">
                                            @foreach (\App\Models\Utility::templateData()['templates'] as $key => $template)
                                                <option value="{{ $key }}"
                                                    {{ isset($setting['sale_invoice_template']) && $setting['sale_invoice_template'] == $key ? 'selected' : '' }}>
                                                    {{ $template }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group d-flex align-items-center justify-content-between">
                                        <label for="address" class="col-form-label ms-3">{{ __('QR Display?') }}</label>
                                        <div class="d-flex align-items-center">
                                            <div class="form-check form-switch custom-switch-v1 mt-2">
                                                <input type="hidden" name="sale_bill_qr_display" value="off">
                                                <input type="checkbox" class="form-check-input input-primary"
                                                    id="customswitchv1-1 bill_qr_display" name="sale_bill_qr_display"
                                                    {{ isset($settings['sale_bill_qr_display']) && $settings['sale_bill_qr_display'] == 'on' ? 'checked="checked"' : '' }}>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group ms-3">
                                        <label class="form-label form-label text-dark">{{ __('Color Input') }}</label>
                                        <div class="row gutters-xs">
                                            @foreach (\App\Models\Utility::templateData()['colors'] as $key => $color)
                                                <div class="col-auto">
                                                    <label class="colorinput">
                                                        <input name="sale_invoice_color" type="radio"
                                                            value="{{ $color }}" class="colorinput-input"
                                                            {{ isset($settings['sale_invoice_color']) && $settings['sale_invoice_color'] == $color ? 'checked' : '' }}>
                                                        <span class="colorinput-color"
                                                            style="background: #{{ $color }}"></span>
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="form-group ms-3">
                                        <label class="col-form-label">Sale Invoice Logo</label>
                                        <div class="choose-files">
                                            <label for="sale_logo">
                                                <div class="bg-primary sale_logo_update">
                                                    <i class="ti ti-upload px-1"></i>{{ __('Choose file here') }}
                                                </div>
                                                <input type="file" name="sale_logo" id="sale_logo"
                                                    class="form-control file" data-filename="sale_logo_update"
                                                    onchange="document.getElementById('blah12').src = window.URL.createObjectURL(this.files[0])">
                                                <strong>
                                                    <span id="saleBillError" class="text-danger"
                                                        style="display: none;"></span>
                                                </strong>
                                                <br>
                                            </label>
                                        </div>
                                    </div>
                                    <hr>

                                    {{ Form::submit(__('Save Changes'), ['class' => 'btn btn-primary float-start ms-3']) }}

                                    {{ Form::close() }}

                                </div>
                                <div class="col-md-9">
                                    <iframe id="sale_invoice_frame" class="w-100 h-874 my-2" frameborder="0"
                                        src="{{ route('selled.invoice.preview', [$settings['sale_invoice_template'], $settings['sale_invoice_color']]) }}"></iframe>
                                </div>
                            </div>
                        </div>
                    @endcan

                    @can('Manage Quotations')
                        <div id="quotation-invoice-settings" class="card">
                            <div class="card-header">
                                <h3 class="h5">{{ __('Quotation invoice') }}</h3>
                            </div>
                            <div class="row">
                                <div class="col-md-3 my-4">
                                    {{ Form::model($settings, ['route' => 'template.settings', 'method' => 'POST', 'enctype' => 'multipart/form-data', 'id' => 'quotationForm']) }}

                                    <div class="form-group ms-3 me-2">
                                        <label for="address"
                                            class='form-label text-dark'>{{ __('Invoice Template') }}</label>
                                        <select class="form-control" data-toggle="select"
                                            name="quotation_invoice_template">
                                            @foreach (\App\Models\Utility::templateData()['templates'] as $key => $template)
                                                <option value="{{ $key }}"
                                                    {{ isset($settings['quotation_invoice_template']) && $settings['quotation_invoice_template'] == $key ? 'selected' : '' }}>
                                                    {{ $template }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group d-flex align-items-center justify-content-between">
                                        <label for="address" class="col-form-label ms-3">{{ __('QR Display?') }}</label>
                                        <div class="d-flex align-items-center">
                                            <div class="form-check form-switch custom-switch-v1 mt-2">
                                                <input type="hidden" name="quotation_bill_qr_display" value="off">
                                                <input type="checkbox" class="form-check-input input-primary"
                                                    id="customswitchv1-1 bill_qr_display" name="quotation_bill_qr_display"
                                                    {{ isset($settings['quotation_bill_qr_display']) && $settings['quotation_bill_qr_display'] == 'on' ? 'checked="checked"' : '' }}>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group ms-3">
                                        <label class="form-label form-label text-dark">{{ __('Color Input') }}</label>
                                        <div class="row gutters-xs">
                                            @foreach (\App\Models\Utility::templateData()['colors'] as $key => $color)
                                                <div class="col-auto">
                                                    <label class="colorinput">
                                                        <input name="quotation_invoice_color" type="radio"
                                                            value="{{ $color }}" class="colorinput-input"
                                                            {{ isset($settings['quotation_invoice_color']) && $settings['quotation_invoice_color'] == $color ? 'checked' : '' }}>
                                                        <span class="colorinput-color"
                                                            style="background: #{{ $color }}"></span>
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="form-group ms-3">
                                        <label class="col-form-label">Quotation Invoice Logo</label>
                                        <div class="choose-files">
                                            <label for="quotation_logo">
                                                <div class="bg-primary quotation_logo_update">
                                                    <i class="ti ti-upload px-1"></i>{{ __('Choose file here') }}
                                                </div>
                                                <input type="file" name="quotation_logo" id="quotation_logo"
                                                    class="form-control file" data-filename="quotation_logo_update"
                                                    onchange="document.getElementById('blah13').src = window.URL.createObjectURL(this.files[0])">
                                                <strong>
                                                    <span id="quotationBillError" class="text-danger"
                                                        style="display: none;"></span>
                                                </strong>
                                                <br>
                                            </label>
                                        </div>
                                    </div>
                                    <hr>

                                    {{ Form::submit(__('Save Changes'), ['class' => 'btn btn-primary float-start ms-3']) }}

                                    {{ Form::close() }}

                                </div>
                                <div class="col-md-9">
                                    <iframe id="quotation_invoice_frame" class="w-100 h-874 my-2" frameborder="0"
                                        src="{{ route('quotation.invoice.preview', [$settings['quotation_invoice_template'], $settings['quotation_invoice_color']]) }}"></iframe>
                                </div>

                            </div>
                        </div>
                    @endcan

                    @if (Auth::user()->parent_id == 1)
                        {{ Form::open(['url' => route('google.calender.settings'), 'enctype' => 'multipart/form-data']) }}

                        <div class="" id="google-calender">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-7">
                                            <h5>{{ __('Google Calendar') }}</h5>
                                        </div>
                                        <div class="col-5">
                                            <div class="form-check custom-control custom-switch text-end">
                                                <input type="checkbox" class="form-check-input" name="is_enabled"
                                                    data-toggle="switchbutton" data-onstyle="primary" id="is_enabled"
                                                    {{ isset($settings['is_enabled']) && $settings['is_enabled'] == 'on' ? 'checked' : '' }}>
                                                <label class="custom-control-label form-label" for="is_enabled"></label>
                                            </div>
                                        </div>

                                    </div>
                                </div>


                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                            {{ Form::label('Google calendar id', __('Google Calendar Id'), ['class' => 'col-form-label']) }}
                                            {{ Form::text('google_clender_id', !empty($settings['google_clender_id']) ? $settings['google_clender_id'] : '', ['class' => 'form-control ', 'placeholder' => 'Google Calendar Id']) }}
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                            {{ Form::label('Google calendar json file', __('Google Calendar json File'), ['class' => 'col-form-label']) }}
                                            <input type="file" class="form-control"
                                                name="google_calender_json_file" id="file">
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer text-end">
                                    <button class="btn-submit btn btn-primary" type="submit">
                                        {{ __('Save Changes') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                        {{ Form::close() }}
                    @endif

                    @if (Auth::user()->isSuperAdmin())
                        <!--storage Setting-->
                        <div id="storage-settings" class="card ">
                            {{ Form::open(['route' => 'storage.setting.store', 'enctype' => 'multipart/form-data']) }}
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-lg-10 col-md-10 col-sm-10">
                                        <h5 class="">{{ __('Storage Settings') }}</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="d-flex">
                                    <div class="pe-2">
                                        <input type="radio" class="btn-check" name="storage_setting"
                                            id="local-outlined" autocomplete="off"
                                            {{ $settings['storage_setting'] == 'local' ? 'checked' : '' }}
                                            value="local" checked>
                                        <label class="btn btn-outline-primary"
                                            for="local-outlined">{{ __('Local') }}</label>
                                    </div>
                                    <div class="pe-2">
                                        <input type="radio" class="btn-check" name="storage_setting"
                                            id="s3-outlined" autocomplete="off"
                                            {{ $settings['storage_setting'] == 's3' ? 'checked' : '' }} value="s3">
                                        <label class="btn btn-outline-primary" for="s3-outlined">
                                            {{ __('AWS S3') }}</label>
                                    </div>

                                    <div class="pe-2">
                                        <input type="radio" class="btn-check" name="storage_setting"
                                            id="wasabi-outlined" autocomplete="off"
                                            {{ $settings['storage_setting'] == 'wasabi' ? 'checked' : '' }}
                                            value="wasabi">
                                        <label class="btn btn-outline-primary"
                                            for="wasabi-outlined">{{ __('Wasabi') }}</label>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <div class="local-setting row">
                                        <div class="form-group col-8 switch-width">
                                            {{ Form::label('local_storage_validation', __('Only Upload Files'), ['class' => ' form-label']) }}
                                            <select name="local_storage_validation[]" class="select2"
                                                id="local_storage_validation" multiple>
                                                @foreach ($file_type as $f)
                                                    <option @if (in_array($f, $local_storage_validations)) selected @endif>
                                                        {{ $f }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form-label"
                                                    for="local_storage_max_upload_size">{{ __('Max upload size ( In KB)') }}</label>
                                                <input type="number" name="local_storage_max_upload_size"
                                                    class="form-control"
                                                    value="{{ !isset($settings['local_storage_max_upload_size']) || is_null($settings['local_storage_max_upload_size']) ? '' : $settings['local_storage_max_upload_size'] }}"
                                                    placeholder="{{ __('Max upload size') }}">
                                            </div>
                                        </div>
                                    </div>

                                    <div
                                        class="s3-setting row {{ $settings['storage_setting'] == 's3' ? ' ' : 'd-none' }}">

                                        <div class=" row ">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="s3_key">{{ __('S3 Key') }}</label>
                                                    <input type="text" name="s3_key" class="form-control"
                                                        value="{{ !isset($settings['s3_key']) || is_null($settings['s3_key']) ? '' : $settings['s3_key'] }}"
                                                        placeholder="{{ __('S3 Key') }}">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="s3_secret">{{ __('S3 Secret') }}</label>
                                                    <input type="text" name="s3_secret" class="form-control"
                                                        value="{{ !isset($settings['s3_secret']) || is_null($settings['s3_secret']) ? '' : $settings['s3_secret'] }}"
                                                        placeholder="{{ __('S3 Secret') }}">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="s3_region">{{ __('S3 Region') }}</label>
                                                    <input type="text" name="s3_region" class="form-control"
                                                        value="{{ !isset($settings['s3_region']) || is_null($settings['s3_region']) ? '' : $settings['s3_region'] }}"
                                                        placeholder="{{ __('S3 Region') }}">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="s3_bucket">{{ __('S3 Bucket') }}</label>
                                                    <input type="text" name="s3_bucket" class="form-control"
                                                        value="{{ !isset($settings['s3_bucket']) || is_null($settings['s3_bucket']) ? '' : $settings['s3_bucket'] }}"
                                                        placeholder="{{ __('S3 Bucket') }}">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="s3_url">{{ __('S3 URL') }}</label>
                                                    <input type="text" name="s3_url" class="form-control"
                                                        value="{{ !isset($settings['s3_url']) || is_null($settings['s3_url']) ? '' : $settings['s3_url'] }}"
                                                        placeholder="{{ __('S3 URL') }}">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="s3_endpoint">{{ __('S3 Endpoint') }}</label>
                                                    <input type="text" name="s3_endpoint" class="form-control"
                                                        value="{{ !isset($settings['s3_endpoint']) || is_null($settings['s3_endpoint']) ? '' : $settings['s3_endpoint'] }}"
                                                        placeholder="{{ __('S3 Endpoint') }}">
                                                </div>
                                            </div>
                                            <div class="form-group col-8 switch-width">
                                                {{ Form::label('s3_storage_validation', __('Only Upload Files'), ['class' => ' form-label']) }}
                                                <select name="s3_storage_validation[]" class="select2"
                                                    id="s3_storage_validation" multiple>
                                                    @foreach ($file_type as $f)
                                                        <option @if (in_array($f, $s3_storage_validations)) selected @endif>
                                                            {{ $f }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="s3_max_upload_size">{{ __('Max upload size ( In KB)') }}</label>
                                                    <input type="number" name="s3_max_upload_size"
                                                        class="form-control"
                                                        value="{{ !isset($settings['s3_max_upload_size']) || is_null($settings['s3_max_upload_size']) ? '' : $settings['s3_max_upload_size'] }}"
                                                        placeholder="{{ __('Max upload size') }}">
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div
                                        class="wasabi-setting row {{ $settings['storage_setting'] == 'wasabi' ? ' ' : 'd-none' }}">
                                        <div class=" row ">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="s3_key">{{ __('Wasabi Key') }}</label>
                                                    <input type="text" name="wasabi_key" class="form-control"
                                                        value="{{ !isset($settings['wasabi_key']) || is_null($settings['wasabi_key']) ? '' : $settings['wasabi_key'] }}"
                                                        placeholder="{{ __('Wasabi Key') }}">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="s3_secret">{{ __('Wasabi Secret') }}</label>
                                                    <input type="text" name="wasabi_secret" class="form-control"
                                                        value="{{ !isset($settings['wasabi_secret']) || is_null($settings['wasabi_secret']) ? '' : $settings['wasabi_secret'] }}"
                                                        placeholder="{{ __('Wasabi Secret') }}">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="s3_region">{{ __('Wasabi Region') }}</label>
                                                    <input type="text" name="wasabi_region" class="form-control"
                                                        value="{{ !isset($settings['wasabi_region']) || is_null($settings['wasabi_region']) ? '' : $settings['wasabi_region'] }}"
                                                        placeholder="{{ __('Wasabi Region') }}">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="wasabi_bucket">{{ __('Wasabi Bucket') }}</label>
                                                    <input type="text" name="wasabi_bucket" class="form-control"
                                                        value="{{ !isset($settings['wasabi_bucket']) || is_null($settings['wasabi_bucket']) ? '' : $settings['wasabi_bucket'] }}"
                                                        placeholder="{{ __('Wasabi Bucket') }}">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="wasabi_url">{{ __('Wasabi URL') }}</label>
                                                    <input type="text" name="wasabi_url" class="form-control"
                                                        value="{{ !isset($settings['wasabi_url']) || is_null($settings['wasabi_url']) ? '' : $settings['wasabi_url'] }}"
                                                        placeholder="{{ __('Wasabi URL') }}">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="wasabi_root">{{ __('Wasabi Root') }}</label>
                                                    <input type="text" name="wasabi_root" class="form-control"
                                                        value="{{ !isset($settings['wasabi_root']) || is_null($settings['wasabi_root']) ? '' : $settings['wasabi_root'] }}"
                                                        placeholder="{{ __('Wasabi Root') }}">
                                                </div>
                                            </div>
                                            <div class="form-group col-8 switch-width">
                                                {{ Form::label('wasabi_storage_validation', __('Only Upload Files'), ['class' => 'form-label']) }}

                                                <select name="wasabi_storage_validation[]" class="select2"
                                                    id="wasabi_storage_validation" multiple>
                                                    @foreach ($file_type as $f)
                                                        <option @if (in_array($f, $wasabi_storage_validations)) selected @endif>
                                                            {{ $f }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="wasabi_root">{{ __('Max upload size ( In KB)') }}</label>
                                                    <input type="number" name="wasabi_max_upload_size"
                                                        class="form-control"
                                                        value="{{ !isset($settings['wasabi_max_upload_size']) || is_null($settings['wasabi_max_upload_size']) ? '' : $settings['wasabi_max_upload_size'] }}"
                                                        placeholder="{{ __('Max upload size') }}">
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer text-end pb-0 pe-0">
                                    <input class="btn btn-print-invoice btn-primary" type="submit"
                                        value="{{ __('Save Changes') }}">
                                </div>
                                {{ Form::close() }}
                            </div>
                        </div>
                    @endif

                    @if (Auth::user()->isSuperAdmin())
                        <!-- SEO Settings (meta-tags) -->
                        {{ Form::open(['url' => route('meta.tags.setting'), 'enctype' => 'multipart/form-data']) }}
                        <div class="" id="seo">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <h5>{{ __('SEO Settings') }}</h5>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group col-md-12">
                                                <a href="#" class="btn btn-primary btn-sm float-end"
                                                    data-size="md" data-ajax-popup-over="true"
                                                    data-url="{{ route('generate', ['seo']) }}"
                                                    data-bs-toggle="tooltip" data-bs-placement="top"
                                                    title="{{ __('Generate SEO Details') }}"
                                                    data-title="{{ __('Generate SEO Details') }}">
                                                    <i class="fas fa-robot"></i> {{ __('Generate With AI') }}
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <div class="row">

                                        <div class="col-lg-7 col-md-7 col-sm-12">


                                            <div class="form-group">
                                                {{ Form::label('meta_keywords', __('Meta Keywords'), ['class' => 'col-form-label']) }}
                                                {{ Form::text('meta_keywords', !empty($seo_settings['meta_keywords']) ? $seo_settings['meta_keywords'] : '', ['class' => 'form-control ', 'placeholder' => 'Meta Keywords']) }}
                                            </div>
                                            <div class="form-group">
                                                {{ Form::label('meta_description', __('Meta Description'), ['class' => 'form-label text-dark']) }}
                                                {{ Form::textarea('meta_description', !empty($seo_settings['meta_description']) ? $seo_settings['meta_description'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Meta Image'), 'required' => 'required', 'rows' => 7]) }}
                                            </div>
                                        </div>
                                        <!-- <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                                                        {{ Form::label('meta_image', __('Meta Image'), ['class' => 'col-form-label']) }}
                                                                        <input type="file" class="form-control" name="meta_image" id="file">
                                                                        @if (!empty($seo_settings['meta_image']))
    <img src="{{ $logo . $seo_settings['meta_image'] }}" alt="" class="img_setting mt-2" width="150px">
    @endif
                                                                    </div> -->

                                        <div class="col-lg-5 col-md-5 col-sm-12">
                                            <div class="form-group mb-0">
                                                {{ Form::label('meta_image', __('Meta Image'), ['class' => 'col-form-label']) }}
                                            </div>
                                            <div class="setting-card">
                                                <div class="logo-content">
                                                    @if (!empty($seo_settings['meta_image']) && Storage::exists('uploads/logo/' . $seo_settings['meta_image']))
                                                        <img src="{{ $logo . $seo_settings['meta_image'] }}"
                                                            alt="" class="img_setting seo_image">
                                                    @endif
                                                </div>
                                                <div class="choose-files mt-4">
                                                    <label for="meta_image">
                                                        <div class="bg-primary company_favicon_update"> <i
                                                                class="ti ti-upload px-1"></i>{{ __('Choose file here') }}
                                                        </div>

                                                        <input type="file" class="form-control file"
                                                            id="meta_image" name="meta_image"
                                                            data-filename="meta_image">
                                                        <!-- style="display: none;" -->
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-footer text-end pb-0 pe-0">
                                        <button class="btn-submit btn btn-primary" type="submit">
                                            {{ __('Save Changes') }}
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>
                        {{ Form::close() }}
                    @endif

                    @if (Auth::user()->isSuperAdmin())
                        <!-- Cookie Settings -->
                        <div class="card" id="cookie-settings">
                            {{ Form::model($settings, ['route' => 'cookie.setting', 'method' => 'post']) }}
                            <div
                                class="card-header flex-column flex-lg-row  d-flex align-items-lg-center gap-2 justify-content-between">
                                <h5>{{ __('Cookie Settings') }}</h5>
                                <div class="d-flex align-items-center">
                                    {{ Form::label('enable_cookie', __('Enable cookie'), ['class' => 'col-form-label p-0 fw-bold me-3']) }}
                                    <div class="custom-control custom-switch" onclick="enablecookie()">
                                        <input type="checkbox" data-toggle="switchbutton" data-onstyle="primary"
                                            name="enable_cookie" class="form-check-input input-primary "
                                            id="enable_cookie"
                                            {{ $settings['enable_cookie'] == 'on' ? ' checked ' : '' }}>
                                        <label class="custom-control-label mb-1" for="enable_cookie"></label>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="card-body cookieDiv {{ $settings['enable_cookie'] == 'off' ? 'disabledCookie ' : '' }}">
                                <div class="row ">

                                    <div class="col-md-12">
                                        <a href="#" class="btn btn-primary btn-sm float-end" data-size="md"
                                            data-ajax-popup-over="true" data-url="{{ route('generate', ['cookie']) }}"
                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                            title="{{ __('Generate Cookie Details') }}"
                                            data-title="{{ __('Generate Cookie Details') }}">
                                            <i class="fas fa-robot"></i> {{ __('Generate With AI') }}
                                        </a>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-check form-switch custom-switch-v1 " id="cookie_log">
                                            <input type="checkbox" name="cookie_logging"
                                                class="form-check-input input-primary cookie_setting"
                                                id="cookie_logging"{{ $settings['cookie_logging'] == 'on' ? ' checked ' : '' }}>&nbsp;&nbsp;
                                            <label class="form-check-label"
                                                for="cookie_logging">{{ __('Enable logging') }}</label>
                                        </div>
                                        <div class="form-group">
                                            {{ Form::label('cookie_title', __('Cookie Title'), ['class' => 'col-form-label']) }}
                                            {{ Form::text('cookie_title', null, ['class' => 'form-control cookie_setting']) }}
                                        </div>
                                        <div class="form-group ">
                                            {{ Form::label('cookie_description', __('Cookie Description'), ['class' => ' form-label']) }}
                                            {!! Form::textarea('cookie_description', null, ['class' => 'form-control cookie_setting', 'rows' => '3']) !!}
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check form-switch custom-switch-v1 " id="cookie_padding">
                                            <input type="checkbox" name="necessary_cookies"
                                                class="form-check-input input-primary" id="necessary_cookies" checked
                                                onclick="return false">&nbsp;&nbsp;
                                            <label class="form-check-label"
                                                for="necessary_cookies">{{ __('Strictly necessary cookies') }}</label>
                                        </div>
                                        <div class="form-group ">
                                            {{ Form::label('strictly_cookie_title', __(' Strictly Cookie Title'), ['class' => 'col-form-label']) }}
                                            {{ Form::text('strictly_cookie_title', null, ['class' => 'form-control cookie_setting']) }}
                                        </div>
                                        <div class="form-group ">
                                            {{ Form::label('strictly_cookie_description', __('Strictly Cookie Description'), ['class' => ' form-label']) }}
                                            {!! Form::textarea('strictly_cookie_description', null, [
                                                'class' => 'form-control cookie_setting ',
                                                'rows' => '3',
                                            ]) !!}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <h5>{{ __('More Information') }}</h5>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group ">
                                                {{ Form::label('more_information_description', __('Contact Us Description'), ['class' => 'col-form-label']) }}
                                                {{ Form::text('more_information_description', null, ['class' => 'form-control cookie_setting']) }}
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group ">
                                                {{ Form::label('contactus_url', __('Contact Us URL'), ['class' => 'col-form-label']) }}
                                                {{ Form::text('contactus_url', null, ['class' => 'form-control cookie_setting']) }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="card-footer d-flex align-items-center gap-2 flex-sm-column flex-lg-row justify-content-between">
                                <div>
                                    @if (isset($settings['cookie_logging']) && $settings['cookie_logging'] == 'on')
                                        <label for="file"
                                            class="form-label">{{ __('Download cookie accepted data') }}</label>
                                        <a href="{{ asset(Storage::url('uploads/sample')) . '/data.csv' }}"
                                            class="btn btn-primary mr-2 ">
                                            <i class="ti ti-download"></i>
                                        </a>
                                    @endif
                                </div>
                                <input type="submit" value="{{ __('Save Changes') }}" class="btn btn-primary">
                            </div>
                            {{ Form::close() }}
                        </div>
                    @endif


                    @if (Auth::user()->isSuperAdmin())
                        <div class="tab-pane fade show" id="pills-chatgpt-settings" role="tabpanel"
                            aria-labelledby="pills-chatgpt-tab">
                            <div class="col-xl-12 col-lg-12 col-md-12">
                                <div class="card" id="chatgpt-settings">
                                    {{ Form::model($settings, ['route' => 'settings.chatgptkey', 'method' => 'post']) }}
                                    <div class="card-header">
                                        <h5>{{ __('Chat GPT Key Settings') }}</h5>
                                        <small>{{ __('Edit your key details') }}</small>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                {{ Form::label('Chat GPT Key', __('Chat GPT Key'), ['class' => 'col-form-label']) }}
                                                {{ Form::text('chatgpt_key', isset($settings['chatgpt_key']) ? $settings['chatgpt_key'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Chatgpt Key Here')]) }}
                                            </div>

                                            <div class="form-group col-md-6">
                                                {{ Form::label('Chat GPT Model', __('Chat GPT Model'), ['class' => 'col-form-label']) }}
                                                {{ Form::text('chatgpt_model', isset($settings['chatgpt_model']) ? $settings['chatgpt_model'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Chatgpt Model Here')]) }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer text-end">
                                        <button class="btn btn-primary"
                                            type="submit">{{ __('Save Changes') }}</button>
                                    </div>
                                    {{ Form::close() }}
                                </div>
                            </div>
                        </div>
                    @endif


                    @if (Auth::user()->isSuperAdmin())
                        <!-- Cache Settings -->
                        <div class="" id="cache">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-lg-10 col-md-10 col-sm-10">
                                            <h5 class="">{{ __('Cache Settings') }}</h5>
                                            <small class="text-secondary font-weight-bold">
                                                {{ __('This is a page meant for more advanced user, simply ignore it if you don\'t understand what cache is.') }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                @php
                                    function dir_size($directory)
                                    {
                                        $size = 0;
                                        foreach (
                                            new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory))
                                            as $file
                                        ) {
                                            $size += $file->getSize();
                                        }
                                        return $size;
                                    }
                                    $size = dir_size(storage_path('framework'));
                                    function format_size($size)
                                    {
                                        $mod = 1024;
                                        $units = explode(' ', 'B KB MB GB TB PB');
                                        for ($i = 0; $size > $mod; $i++) {
                                            $size /= $mod;
                                        }
                                        return round($size, 2) . ' ' . $units[$i];
                                    }
                                    $size_number = substr(format_size($size), 0, strpos(format_size($size), ' '));
                                    $size = ltrim(strstr(format_size($size), ' '));
                                @endphp
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 form-group">

                                            {{ Form::label('current_size', __('Current Cache Size'), ['class' => 'col-form-label']) }}
                                            <div class="input-group mb-2 mr-sm-2">
                                                <input type="text" class="form-control"
                                                    id="inlineFormInputGroupUsername2"
                                                    placeholder="{{ $size_number }}" readonly>
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text" id="size-border">{{ $size }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="card-footer text-end">
                                    <a href="{{ route('cache') }}" type="submit"
                                        class="btn-submit btn btn-primary">{{ __('Clear Cache') }}</a>
                                </div>
                            </div>
                        </div>
                    @endif


                    @if (Auth::user()->parent_id == 1)
                        {{-- Webhook Setting --}}
                        <div class="" id="webhook-settings">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-lg-10 col-md-10 col-sm-10">
                                            <h5 class="">{{ __('Webhook Settings') }}</h5>
                                        </div>

                                        <div class="col-lg-2 col-md-2 text-end">
                                            <div class="form-check custom-control custom-switch">
                                                <a href="#" data-url="{{ route('webhook.create') }}"
                                                    data-size="md" data-ajax-popup="true" data-bs-toggle="tooltip"
                                                    title="{{ __('Create') }}"data-title="{{ __('Create New Webhook') }}"
                                                    class="btn btn-sm btn-primary btn-icon">
                                                    <i class="ti ti-plus"></i>
                                                </a>
                                                <label class="custom-control-label form-label" for="is_enabled"></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body table-border-style">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead class="thead-light">
                                                <tr class="">
                                                    <th scope="col" class="sort" data-sort="module">
                                                        {{ __('Module') }}</th>
                                                    <th scope="col" class="sort" data-sort="url">
                                                        {{ __('URL') }}</th>
                                                    <th scope="col" class="sort" data-sort="method">
                                                        {{ __('Method') }}</th>
                                                    <th scope="col" class="sort" data-sort="">
                                                        {{ __('Action') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if (!empty($webhooks))
                                                    @foreach ($webhooks as $webhook)
                                                        <tr class="Action">
                                                            <td>
                                                                <label for="module"
                                                                    class="control-label text-decoration-none tag-lable-{{ $webhook->id }}">{{ $webhook->module }}</label>
                                                            </td>
                                                            <td>
                                                                <label for="url"
                                                                    class="control-label text-decoration-none tag-lable-{{ $webhook->id }}">{{ $webhook->url }}</label>
                                                            </td>
                                                            <td>
                                                                <label for="method"
                                                                    class="control-label text-decoration-none tag-lable-{{ $webhook->id }}">{{ $webhook->method }}</label>
                                                            </td>
                                                            <td class="">

                                                                <div class="action-btn bg-info ms-2">
                                                                    <a class="mx-3 btn btn-sm  align-items-center"
                                                                        data-url="{{ route('webhook.edit', $webhook->id) }}"
                                                                        data-size="md" data-bs-toggle="tooltip"
                                                                        data-bs-original-title="{{ __('Edit') }}"
                                                                        data-bs-placement="top" data-ajax-popup="true"
                                                                        data-title="{{ __('Edit WebHook') }}"
                                                                        class="edit-icon"
                                                                        data-original-title="{{ __('Edit') }}"><i
                                                                            class="ti ti-pencil text-white"></i></a>
                                                                </div>
                                                                <div class="action-btn bg-danger ms-2">
                                                                    {!! Form::open(['method' => 'DELETE', 'route' => ['webhook.destroy', $webhook->id]]) !!}
                                                                    <a href="#!"
                                                                        class="mx-3 btn btn-sm align-items-center text-white show_confirm"
                                                                        data-bs-toggle="tooltip" title='Delete'>
                                                                        <i class="ti ti-trash"></i>
                                                                    </a>
                                                                    {!! Form::close() !!}
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>



    </div>
    </div>






@endsection

@push('scripts')
    <script>
        $(document).on('keypress keydown keyup', '#low_product_stock_threshold', function() {
            if ($(this).val() == '' || $(this).val() < 0) {
                $(this).val('0');
            }
        });
        $(document).on("change", "select[name='purchase_invoice_template'], input[name='purchase_invoice_color']",
            function() {
                var template = $("select[name='purchase_invoice_template']").val();
                var color = $("input[name='purchase_invoice_color']:checked").val();
                $('#purchase_invoice_frame').attr('src', '{{ url('purchased-invoices/preview') }}/' + template +
                    '/' +
                    color);
            });
        $(document).on("change", "select[name='sale_invoice_template'], input[name='sale_invoice_color']", function() {
            var template = $("select[name='sale_invoice_template']").val();
            var color = $("input[name='sale_invoice_color']:checked").val();
            $('#sale_invoice_frame').attr('src', '{{ url('selled-invoices/preview') }}/' + template + '/' +
                color);
        });
        $(document).on("change", "select[name='quotation_invoice_template'], input[name='quotation_invoice_color']",
            function() {
                var template = $("select[name='quotation_invoice_template']").val();
                var color = $("input[name='quotation_invoice_color']:checked").val();
                $('#quotation_invoice_frame').attr('src', '{{ url('quotation-invoices/preview') }}/' + template +
                    '/' + color);
            });

        $(document).on("click", '.send_email', function(e) {
            e.preventDefault();
            var title = $(this).attr('data-title');
            var size = 'md';
            var url = $(this).attr('data-url');

            if (typeof url != 'undefined') {

                $("#commonModal .modal-title").html(title);
                $("#commonModal .modal").addClass('modal-' + size);

                $.ajax({
                    url: url,
                    type: 'POST',
                    dataType: 'html',
                    data: {
                        mail_driver: $("#mail_driver").val(),
                        mail_host: $("#mail_host").val(),
                        mail_port: $("#mail_port").val(),
                        mail_username: $("#mail_username").val(),
                        mail_password: $("#mail_password").val(),
                        mail_encryption: $("#mail_encryption").val(),
                        mail_from_address: $("#mail_from_address").val(),
                        mail_from_name: $("#mail_from_name").val(),
                    },
                    cache: false,
                    success: function(data) {
                        // ipe
                        $('#commonModal .body').html(data);
                        $('#commonModal').modal('show')({
                            backdrop: 'static',
                            keyboard: false
                        });
                    },
                    error: function(data) {
                        data = data.responseJSON;
                        show_toastr('{{ __('Error') }}', data.error, 'error');
                    }
                });
            }
        });
        $(document).on('submit', '#test_email', function(e) {
            e.preventDefault();
            $("#email_sending").show();
            var post = $(this).serialize();
            var url = $(this).attr('action');
            $.ajax({
                type: "post",
                url: url,
                data: post,
                cache: false,
                success: function(data) {
                    if (data.is_success) {
                        $('#commonModal').modal('hide');
                        show_toastr('Success', data.message, 'success');
                    } else {
                        show_toastr('{{ __('Error') }}', data.message, 'error');
                    }
                    $("#email_sending").hide();
                }
            });
        });

        $(document).on('change', 'input[name="enable_stripe"]', function(e) {
            e.preventDefault();

            if ($(this).prop('checked')) {
                $('#stripe_key, #stripe_secret').attr('required', 'required');
            } else {
                $('#stripe_key, #stripe_secret').removeAttr('required');
            }
        });

        $(document).on('change', 'input[name="enable_paypal"]', function(e) {
            e.preventDefault();

            if ($(this).prop('checked')) {
                $('#paypal_client_id, #paypal_secret_key').attr('required', 'required');
            } else {
                $('#paypal_client_id, #paypal_secret_key').removeAttr('required');
            }
        });

        $('input[name="enable_stripe"], input[name="enable_paypal"]').trigger('change');

        var scrollSpy = new bootstrap.ScrollSpy(document.body, {
            target: '#useradd-sidenav',
            offset: 300
        })

        $('.colorPicker').on('click', function(e) {
            $('body').removeClass('custom-color');
            if (/^theme-\d+$/) {
                $('body').removeClassRegex(/^theme-\d+$/);
            }
            $('body').addClass('custom-color');
            $('.themes-color-change').removeClass('active_color');
            $(this).addClass('active_color');
            const input = document.getElementById("color-picker");
            setColor();
            input.addEventListener("input", setColor);

            function setColor() {
                document.documentElement.style.setProperty('--color-customColor', input.value);
            }

            $(`input[name='color_flag`).val('true');
        });

        $('.themes-color-change').on('click', function() {

            $(`input[name='color_flag`).val('false');

            var color_val = $(this).data('value');
            $('body').removeClass('custom-color');
            if (/^theme-\d+$/) {
                $('body').removeClassRegex(/^theme-\d+$/);
            }
            $('body').addClass(color_val);
            $('.theme-color').prop('checked', false);
            $('.themes-color-change').removeClass('active_color');
            $('.colorPicker').removeClass('active_color');
            $(this).addClass('active_color');
            $(`input[value=${color_val}]`).prop('checked', true);
        });

        $.fn.removeClassRegex = function(regex) {
            return $(this).removeClass(function(index, classes) {
                return classes.split(/\s+/).filter(function(c) {
                    return regex.test(c);
                }).join(' ');
            });
        };


        // Start [ Menu hide/show on scroll ]
        let ost = 0;
        document.addEventListener("scroll", function() {
            let cOst = document.documentElement.scrollTop;
            if (cOst == 0) {
                $(".navbar").addClass("top-nav-collapse");
            } else if (cOst > ost) {
                $(".navbar").addClass("top-nav-collapse");
                $(".navbar").removeClass("default");
            } else {
                $(".navbar").addClass("default");
                $(".navbar").removeClass("top-nav-collapse");
            }
            ost = cOst;
        });
        // End [ Menu hide/show on scroll ]
        var scrollSpy = new bootstrap.ScrollSpy(document.body, {
            target: "#navbar-example",
        });
    </script>

    <script>
        function check_theme(color_val) {
            $('input[value="' + color_val + '"]').prop('checked', true);
            $('input[value="' + color_val + '"]').attr('checked', true);
            $('a[data-value]').removeClass('active_color');
            $('a[data-value="' + color_val + '"]').addClass('active_color');
        }
    </script>


    <script type="text/javascript">
        $(document).on("click", ".email-template-checkbox", function() {
            var chbox = $(this);
            $.ajax({
                url: chbox.attr('data-url'),
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    status: chbox.val()
                },
                type: 'post',
                success: function(response) {
                    if (response.is_success) {


                        show_toastr('success', response.success, 'success');
                        if (chbox.val() == 1) {
                            $('#' + chbox.attr('id')).val(0);
                        } else {
                            $('#' + chbox.attr('id')).val(1);
                        }
                    } else {
                        show_toastr('Error', response.error, 'error');
                    }
                },
                error: function(response) {
                    response = response.responseJSON;
                    if (response.is_success) {
                        show_toastr('Error', response.error, 'error');
                    } else {
                    }
                }
            })
        });
    </script>


    <script>
        var scrollSpy = new bootstrap.ScrollSpy(document.body, {
            target: '#useradd-sidenav',
            offset: 300,
        })
        $(".list-group-item").click(function() {
            $('.list-group-item').filter(function() {
            }).parent().removeClass('text-primary');
        });

        // only remove below function if you want onClick active color box was selected
        function check_theme(color_val) {
            $('#theme_color').prop('checked', false);
            $('input[value="' + color_val + '"]').prop('checked', true);
        }

        $(document).on('change', '[name=storage_setting]', function() {
            if ($(this).val() == 's3') {
                $('.s3-setting').removeClass('d-none');
                $('.wasabi-setting').addClass('d-none');
                $('.local-setting').addClass('d-none');
            } else if ($(this).val() == 'wasabi') {
                $('.s3-setting').addClass('d-none');
                $('.wasabi-setting').removeClass('d-none');
                $('.local-setting').addClass('d-none');
            } else {
                $('.s3-setting').addClass('d-none');
                $('.wasabi-setting').addClass('d-none');
                $('.local-setting').removeClass('d-none');
            }
        });
    </script>


    <script type="text/javascript">
        function enablecookie() {
            const element = $('#enable_cookie').is(':checked');
            $('.cookieDiv').addClass('disabledCookie');
            if (element == true) {
                $('.cookieDiv').removeClass('disabledCookie');
                $("#cookie_logging").attr('checked', true);
            } else {
                $('.cookieDiv').addClass('disabledCookie');
                $("#cookie_logging").attr('checked', false);
            }
        }
    </script>
@endpush

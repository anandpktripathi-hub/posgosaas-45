@php
    $setting = App\Models\Utility::colorset();
    $theme_color = App\Models\Utility::getValByName('color');

    $logo = \App\Models\Utility::get_file('uploads/logo/');

    $company_logo_dark = App\Models\Utility::getValByName('company_logo_dark');
    $company_logo_light = App\Models\Utility::getValByName('company_logo_light');
    $company_favicon = App\Models\Utility::getValByName('company_favicon');
    use App\Models\Utility;
$setting_arr = Utility::file_validate();
    if (app()->getLocale() == 'ar' || app()->getLocale() == 'he') {
        $SITE_RTL = 'on';
    }
    $languages = App\Models\Utility::languages();

    $color = !empty($setting['color']) ? $setting['color'] : 'theme-3';

    if (isset($setting['color_flag']) && $setting['color_flag'] == 'true') {
        $themeColor = 'custom-color';
    } else {
        $themeColor = $color;
    }
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    dir="@if (app()->getLocale() == 'ar' || app()->getLocale() == 'he') {{ $SITE_RTL == 'on' ? 'rtl' : '' }}@else{{ Utility::getValByName('SITE_RTL') == 'on' ? 'rtl' : '' }} @endif">

<head>

    <title>{{ env('APP_NAME') }} - @yield('page-title')</title>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description" content="Dashboard Template Description" />
    <meta name="keywords" content="Dashboard Template" />
    <meta name="author" content="WorkDo" />

    <!-- Favicon icon -->
    <link rel="icon"
        href="{{ $logo . (isset($company_favicon) && !empty($company_favicon) ? $company_favicon : 'favicon.png') . '?timestamp=' . time() }}"
        type="image/png">

    <!-- font css -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fonts/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fonts/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fonts/material.css') }}">
    <!-- vendor css -->


    @if (Utility::getValByName('cust_darklayout') == 'on')
        <style>
            .g-recaptcha {
                filter: invert(1) hue-rotate(180deg) !important;
            }
        </style>
    @endif

    <link rel="stylesheet" href="{{ asset('assets/css/customizer.css') }}">
    <link rel="stylesheet" href="{{ asset('custom/css/custom.css') }}">

    @if (Utility::getValByName('cust_darklayout') == 'on')
        @if (Utility::getValByName('SITE_RTL') == 'on' || (isset($SITE_RTL) && $SITE_RTL == 'on'))
            <link rel="stylesheet" href="{{ asset('assets/css/style-rtl.css') }}" id="main-style-link">
        @endif
        <link rel="stylesheet" href="{{ asset('assets/css/style-dark.css') }}">
    @else
        @if (Utility::getValByName('SITE_RTL') == 'on' || (isset($SITE_RTL) && $SITE_RTL == 'on'))
            <link rel="stylesheet" href="{{ asset('assets/css/style-rtl.css') }}" id="main-style-link">
        @else
            <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" id="main-style-link">
        @endif
    @endif

    @if (Utility::getValByName('SITE_RTL') == 'on' || (isset($SITE_RTL) && $SITE_RTL == 'on'))
        <link rel="stylesheet" href="{{ asset('custom/css/custom-auth-rtl.css') }}" id="main-style-link">
    @else
        <link rel="stylesheet" href="{{ asset('custom/css/custom-auth.css') }}" id="main-style-link">
    @endif
    @if (Utility::getValByName('cust_darklayout') == 'on')
        <link rel="stylesheet" href="{{ asset('custom/css/custom-auth-dark.css') }}" id="main-style-link">
    @endif

    <style>
        :root {
            --color-customColor: <?=$color ?>;
        }
    </style>

    <link rel="stylesheet" href="{{ asset('custom/css/custom-color.css') }}">

    <style>
        @media (min-width: 1024px) {
            [dir="rtl"] .dash-header {
                right: 0px !important;
            }
        }

        [dir="rtl"] .ms-auto {
            margin-right: auto !important;
            margin-left: 0px !important;
        }

        [dir="rtl"] ol,
        [dir="rtl"] ul,
        [dir="rtl"] dl,
        [dir="rtl"] .list-group,
        [dir="rtl"] .list-unstyled {
            padding-right: 0;
        }
    </style>


</head>

@stack('custom-scripts')

<body class="{{ $themeColor }}">

    <!-- [ auth-signup ] start -->

    <div class="custom-login">
        <div class="login-bg-img">
            @if (strpos($themeColor, 'theme') === 0)
                <img src="{{ asset('assets/images/auth/' . $themeColor . '.svg') }}" class="login-bg-1">
            @else
                <img src="{{ asset('assets/images/auth/theme-3.svg') }}" class="login-bg-1">
            @endif

            <img src="{{ asset('assets/images/auth/common.svg') }}" class="login-bg-2">
        </div>
        <div class="bg-login bg-primary"></div>
        <div class="custom-login-inner">
            <header class="dash-header">
                <nav class="navbar navbar-expand-md default">
                    <div class="container">
                        <div class="navbar-brand">
                            <a href="#">
                                @if (Utility::getValByName('cust_darklayout') == 'on')
                                    <img src="{{ $logo . (isset($company_logo_light) && !empty($company_logo_light) ? $company_logo_light : 'logo-light.png') . '?timestamp=' . time() }}"
                                        alt="{{ config('app.name', 'POSGo Saas') }}" class="logo logo-lg"
                                        loading="lazy" width="150px" height="47px">
                                @else
                                    <img src="{{ $logo . (isset($company_logo_dark) && !empty($company_logo_dark) ? $company_logo_dark : 'logo-dark.png') . '?timestamp=' . time() }}"
                                        alt="{{ config('app.name', 'POSGo Saas') }}" class="logo logo-lg"
                                        loading="lazy" width="150px" height="47px">
                                @endif
                            </a>
                        </div>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarlogin">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarlogin">
                            <ul class="navbar-nav align-items-center ms-auto mb-2 mb-lg-0">
                                <li class="nav-item">
                                    @include('landingpage::layouts.buttons')
                                </li>
                                <div class="lang-dropdown-only-desk">
                                    <li class="dropdown dash-h-item drp-language">
                                        <a class="dash-head-link dropdown-toggle btn" href="#"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <span class="drp-text">{{ ucFirst($languages[app()->getLocale()]) }}</span>
                                        </a>
                                        <div class="dropdown-menu dash-h-dropdown dropdown-menu-end">
                                            @foreach (\App\Models\Utility::languages() as $code => $language)
                                                @if (Request::segment(1) == 'login')
                                                    <a href="{{ route('login', $code) }}"
                                                        class="dropdown-item @if ($lang == $code) active @endif">
                                                        <span>{{ ucFirst($language) }}</span>
                                                    </a>
                                                @elseif(Request::segment(1) == 'register')
                                                    <a href="{{ route('register', $code) }}"
                                                        class="dropdown-item @if ($lang == $code) active @endif">
                                                        <span>{{ ucFirst($language) }}</span>
                                                    </a>
                                                @elseif(Request::segment(1) == 'forgot-password')
                                                    <a href="{{ route('password.request', $code) }}"
                                                        class="dropdown-item @if ($lang == $code) active @endif">
                                                        <span>{{ ucFirst($language) }}</span>
                                                    </a>
                                                @elseif(Request::segment(1) == 'reset-password')
                                                    <a href="{{ route('login', $code) }}"
                                                        class="dropdown-item @if ($lang == $code) active @endif">
                                                        <span>{{ ucFirst($language) }}</span>
                                                    </a>
                                                @elseif(Request::segment(1) == 'verify-email')
                                                    <a href="{{ route('verifications.notice', $code) }}"
                                                        class="dropdown-item @if ($lang == $code) active @endif">
                                                        <span>{{ ucFirst($language) }}</span>
                                                    </a>
                                                @endif
                                            @endforeach
                                        </div>
                                    </li>
                                </div>
                            </ul>
                        </div>
                    </div>
                </nav>
            </header>
            <main class="custom-wrapper">
                <div class="custom-row">

                    @yield('content')

                </div>
            </main>
            <footer>
                <div class="auth-footer">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <span>
                                    @if (empty(\App\Models\Utility::getValByName('footer_text')))
                                        &copy; {{ date('Y') }}
                                    @endif
                                    {{ \App\Models\Utility::getValByName('footer_text') ? \App\Models\Utility::getValByName('footer_text') : config('app.name', 'POSGo Saas') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <!-- [ auth-signup ] end -->
    @if (\App\Models\Utility::settings()['enable_cookie'] == 'on')
        @include('layouts.cookie_consent')
    @endif
    <!-- Required Js -->
    <script src="{{ asset('assets/js/vendor-all.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/feather.min.js') }}"></script>

    <input type="checkbox" class="d-none" id="cust-theme-bg"
        {{ Utility::getValByName('cust_theme_bg') == 'on' ? 'checked' : '' }} />
    <input type="checkbox" class="d-none" id="cust-darklayout"
        {{ Utility::getValByName('cust_darklayout') == 'on' ? 'checked' : '' }} />

    <script>
        feather.replace();
    </script>

    <script>
        feather.replace();
        var pctoggle = document.querySelector("#pct-toggler");
        if (pctoggle) {
            pctoggle.addEventListener("click", function() {
                if (
                    !document.querySelector(".pct-customizer").classList.contains("active")
                ) {
                    document.querySelector(".pct-customizer").classList.add("active");
                } else {
                    document.querySelector(".pct-customizer").classList.remove("active");
                }
            });
        }

        var themescolors = document.querySelectorAll(".themes-color > a");
        for (var h = 0; h < themescolors.length; h++) {
            var c = themescolors[h];

            c.addEventListener("click", function(event) {
                var targetElement = event.target;
                if (targetElement.tagName == "SPAN") {
                    targetElement = targetElement.parentNode;
                }
                var temp = targetElement.getAttribute("data-value");
                removeClassByPrefix(document.querySelector("body"), "theme-");
                document.querySelector("body").classList.add(temp);
            });
        }

        var custthemebg = document.querySelector("#cust-theme-bg");
        custthemebg.addEventListener("click", function() {
            if (custthemebg.checked) {
                document.querySelector(".dash-sidebar").classList.add("transprent-bg");
                document
                    .querySelector(".dash-header:not(.dash-mob-header)")
                    .classList.add("transprent-bg");
            } else {
                document.querySelector(".dash-sidebar").classList.remove("transprent-bg");
                document
                    .querySelector(".dash-header:not(.dash-mob-header)")
                    .classList.remove("transprent-bg");
            }
        });

        function cust_darklayout() {
            var custdarklayout = document.querySelector("#cust-darklayout");

            if (custdarklayout.checked) {
                document
                    .querySelector(".m-header > .b-brand > .logo-lg")
                    .setAttribute("src", "{{ $logo . '/' . 'logo-light.png' }}");
                document
                    .querySelector("#main-style-link")
                    .setAttribute("href", "{{ asset('assets/css/style-dark.css') }}");
            } else {
                document
                    .querySelector(".m-header > .b-brand > .logo-lg")
                    .setAttribute("src", "{{ $logo . '/' . 'logo-dark.png' }}");
                document
                    .querySelector("#main-style-link")
                    .setAttribute("href", "{{ asset('assets/css/style.css') }}");
            }


        }

        function removeClassByPrefix(node, prefix) {
            for (let i = 0; i < node.classList.length; i++) {
                let value = node.classList[i];
                if (value.startsWith(prefix)) {
                    node.classList.remove(value);
                }
            }
        }
    </script>


    <script src="{{ asset('custom/js/jquery.min.js') }}"></script>

    <script>
        var file_size = "{{ $setting_arr['max_size'] }}";
        var file_types = "{{ $setting_arr['types'] }}";
        var type_err = "{{ __('Invalid file type. Please select a valid file ') }}" + "({{ $setting_arr['types'] }}).";
        var size_err = "{{ __('File size exceeds the maximum limit of ') }}" + " {{ $setting_arr['max_size'] / 1024 }} MB.";
    </script>

    <script src="{{ asset('js/custom.js') }}"></script>
    @stack('script')

    @stack('custom-scripts')


</body>

</html>

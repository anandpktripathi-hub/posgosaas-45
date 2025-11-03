@php
    $user = Auth::user();
    if ($user) {
        $currantLang = $user->lang;
        $languages = \App\Models\Utility::languages();
    }
    $cust_theme_bg = App\Models\Utility::getValByName('cust_theme_bg');

    $profile = \App\Models\Utility::get_file('uploads/profile/');

@endphp


@if (isset($cust_theme_bg) && $cust_theme_bg == 'on')
    <header class="dash-header transprent-bg">
    @else
        <header class="dash-header">
@endif

<div class="header-wrapper">
    <div class="me-auto dash-mob-drp">
        <ul class="list-unstyled">
            <li class="dash-h-item mob-hamburger">
                <a href="#!" class="dash-head-link" id="mobile-collapse">
                    <div class="hamburger hamburger--arrowturn">
                        <div class="hamburger-box">
                            <div class="hamburger-inner"></div>
                        </div>
                    </div>
                </a>
            </li>
            <li class="dropdown dash-h-item drp-company">
                <a class="dash-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
                    role="button" aria-haspopup="false" aria-expanded="false">
                    <span class="theme-avtar">
                        <img alt="#" width="35"
                            src="{{!empty($user->avatar) ? $profile . '/' . $user->avatar : $profile . '/avatar.png' }}"
                            class="img-fluid rounded-circle">
                    </span>
                    <span class="hide-mob ms-2">{{ 'Hi, ' }}{{ ucfirst(Auth::user()->name) }}</span>
                    <i class="ti ti-chevron-down drp-arrow nocolor hide-mob"></i>
                </a>



                <div class="dropdown-menu dash-h-dropdown">

                    <a href="{{ route('profile.display') }}" class="dropdown-item">
                        <i class="ti ti-user"></i>
                        <span>{{ __('Profile') }}</span>
                    </a>

                    <a href="{{ route('logout') }}" class="dropdown-item"
                        onclick="event.preventDefault(); document.getElementById('logout-form1').submit();">
                        <i class="ti ti-power"></i>
                        <span>{{ __('Logout') }}</span>
                        {!! Form::open(['method' => 'POST', 'id' => 'logout-form1', 'route' => ['logout'], 'style' => 'display:none']) !!}
                        {!! Form::close() !!}
                    </a>
                </div>
            </li>
        </ul>
    </div>
    <div class="ms-auto">
        <ul class="list-unstyled">
            @impersonating($guard = null)
                <li class="dropdown dash-h-item drp-company">
                    <a class="btn btn-danger btn-sm me-3"
                        href="{{ route('exit.owner') }}"><i class="ti ti-ban"></i>
                        {{ __('Exit Owner Login') }}
                    </a>
                </li>
            @endImpersonating
            <li class="dropdown dash-h-item drp-language">
                <a class="dash-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
                    role="button" aria-haspopup="false" aria-expanded="false">
                    <i class="ti ti-world nocolor"></i>
                    @foreach ($languages as $code => $lang)
                        @if($currantLang == $code)
                        <span class="drp-text hide-mob">{{ ucFirst($lang) }}</span>
                        @endif
                    @endforeach
                    <i class="ti ti-chevron-down drp-arrow nocolor"></i>
                </a>
                <div class="dropdown-menu dash-h-dropdown dropdown-menu-end">
                    @foreach ($languages as $code => $lang)
                        <a href="{{ route('change.language', $code) }}"
                            class="dropdown-item {{ $currantLang == $code ? 'text-primary' : '' }}">
                            <span>{{ucFirst($lang)}}</span>
                        </a>
                    @endforeach
                    @if (\Auth::user()->type == 'Super Admin')
                        <hr class="dropdown-divider">
                        @can('Manage Language')
                            <a class="dropdown-item text-primary" data-ajax-popup="true"  
                            data-bs-toggle="tooltip"  data-bs-placement="top"
                            data-title="{{ __('Create New Language') }}" data-url="{{ route('create.language') }}">{{ __('Create language') }}</a>
                        @endcan
                    @endif

                    @if (\Auth::user()->type == 'Super Admin')
                        <hr class="dropdown-divider">
                        @can('Manage Language')
                            <a class="dropdown-item text-primary"
                                href="{{ route('manage.language', [isset($currantLang) ? $currantLang : 'en']) }}">{{ __('Manage language') }}</a>
                        @endcan
                    @endif

                </div>
            </li>

        </ul>
    </div>
</div>
</header>

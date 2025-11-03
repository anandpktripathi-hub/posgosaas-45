
@extends('layouts.app')
@section('page-title')
    {{ __('Transaction') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item">{{ __('PayOut Request') }}</li>
@endsection

@push('old-datatable-css')
    <link rel="stylesheet" href="{{ asset('custom/libs/summernote/summernote-bs4.css') }}">
@endpush
@push('scripts')
    <script src="{{ asset('Module/LandingPage/Resources/assets/js/plugins/tinymce.min.js') }}" referrerpolicy="origin">
    </script>
    <script src="{{ asset('custom/libs/summernote/summernote-bs4.js') }}"></script>

    <script>
        if ($(".summernote").length) {

            $('.summernote').summernote({
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'strikethrough']],
                    ['list', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'unlink']],
                ],
                height: 250,
                tooltip: null,
            });
        }
    </script>
@endpush

@section('title')
    <div class="d-inline-block">
        <h5 class="h4 d-inline-block font-weight-400 mb-0">
            @if (Auth::user()->parent_id == 0)
                {{ __('Referral Program') }}
            @endif
        </h5>
    </div>
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item">{{ __('Referral Program') }}</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="row">
                <div class="col-xl-3">
                    <div class="card sticky-top" style="top:30px">
                        <div class="list-group list-group-flush" id="useradd-sidenav">
                            @include('referral.tab')
                        </div>
                    </div>
                </div>

                <!--superadmin side -->
                @if (Auth::user()->type == 'Super Admin')
                    <div class="col-xl-9">
                        {{--  Start for all settings tab --}}
                        {{ Form::model(null, ['route' => ['referral.store'], 'method' => 'POST','class'=>'needs-validation','novalidate']) }}
                        @csrf
                        <div class="card">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <h5 class="mb-2">{{ __('Settings') }}</h5>
                                    </div>
                                    <div class="col switch-width text-end">
                                        <div class="form-group mb-0">
                                            <div class="custom-control custom-switch" onclick="enablecookie()">
                                                <input type="checkbox" data-toggle="switchbutton" data-onstyle="primary"
                                                    class="" name="setting_status" id="setting_status"
                                                    {{ isset($setting['setting_status']) ? ($setting['setting_status'] == 'on' ? 'checked="checked"' : '') : '' }}>
                                                <label class="custom-control-label" for="setting_status"></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            {{ Form::label('Commission Percentage', __('Commission Percentage(%)'), ['class' => 'form-label']) }}<x-required></x-required>
                                            {{ Form::number(
                                                'commission_percentage',
                                                isset($setting['commission_percentage']) ? $setting['commission_percentage'] : '',
                                                [
                                                    'class' => 'form-control ',
                                                    'placeholder' => __('0'),'required'=>'required'
                                                ],
                                            ) }}
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            {{ Form::label('Threshold Amount', __('Minimum Threshold Amount'), ['class' => 'form-label']) }}<x-required></x-required>
                                            {{ Form::number('threshold_amt', isset($setting['threshold_amt']) ? $setting['threshold_amt'] : '', ['class' => 'form-control ', 'placeholder' => __('Enter Heading'),'required'=>'required']) }}
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        {{ Form::label('Guidelines', __('Guidelines'), ['class' => 'col-form-label text-dark']) }}
                                        {{ Form::textarea('settings_guidelines', isset($setting['settings_guidelines']) ? $setting['settings_guidelines'] : '', ['class' => 'summernote form-control', 'required' => 'required', 'id' => 'mytextarea']) }}
                                    </div>

                                </div>
                            </div>
                            <div class="card-footer text-end">
                                <input class="btn btn-print-invoice btn-primary m-r-10" type="submit"
                                    value="{{ __('Save Changes') }}">
                            </div>
                        </div>
                        {{ Form::close() }}
                        {{--  End for all settings tab --}}
                    </div>


                    <!-- end super admin side -->
                @else
                    <!--owner side -->
                    <div class="col-md-9">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="row align-items-center">
                                            <div class="col-6">
                                                <h5 class="mb-2">{{ __('Guidelines') }}</h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="card mb-4">
                                                    <div class="card-body">
                                                        <h4>Refer {{ isset($user->name) ? $user->name :'' }} and earn
                                                            ${{ isset($setting->threshold_amt) ? $setting->threshold_amt:'' }} per
                                                            paid sign up!</h4>
                                                        <p>{{ isset($setting->settings_guidelines) ? $setting->settings_guidelines :'' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="card mb-4">
                                                    <div class="card-body">
                                                        <h4>Share Your link</h4>
                                                        <a href="{{ route('register', ['ref' => Auth::user()->reference_code]) }}"

                                                            class="btn btn-primary btn-sm mb-1  copy_link">
                                                            {{ route('register', ['ref' => Auth::user()->reference_code]) }}
                                                            <span><i class="ti ti-copy"></i></span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection


@push('scripts')
<script>
    $('.copy_link').click(function (e) {
        e.preventDefault();
        var copyText = $(this).attr('href');

        document.addEventListener('copy', function (e) {
            e.clipboardData.setData('text/plain', copyText);
            e.preventDefault();
        }, true);

        document.execCommand('copy');
        show_toastr('Success', 'Url copied to clipboard', 'success');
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

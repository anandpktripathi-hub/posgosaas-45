@extends('layouts.app')

@section('page-title')
    {{ __('Email Templates') }}
@endsection

@section('title')
    <div class="d-inline-block">
        <h5 class="h4 d-inline-block font-weight-400 mb-0">{{ __('Email Template') }}</h5>
    </div>
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Home') }}</a></li>
    <li class="breadcrumb-item">{{ __('Email Template') }}</li>
@endsection

@push('old-datatable-css')
    <link rel="stylesheet" href="{{ asset('custom/libs/summernote/summernote-bs4.css') }}">
@endpush

@push('scripts')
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

@section('content')
    <div class="row invoice-row">
        <div class="col-md-4 col-12">
            <div class="card mb-0 h-100">
                <div class="card-header card-body">
                    <h5></h5>
                    {{ Form::model($emailTemplate, ['route' => ['email_template.update', $emailTemplate->id], 'method' => 'PUT']) }}
                    <div class="row">
                        <div class="form-group col-md-12">
                            {{ Form::label('name', __('Name'), ['class' => 'col-form-label text-dark']) }}
                            {{ Form::text('name', null, ['class' => 'form-control font-style', 'disabled' => 'disabled']) }}
                        </div>
                        <div class="form-group col-md-12">
                            {{ Form::label('from', __('From'), ['class' => 'col-form-label text-dark']) }}
                            {{ Form::text('from', null, ['class' => 'form-control font-style', 'required' => 'required', 'placeholder' => __('Enter From Name')]) }}
                        </div>
                        {{ Form::hidden('lang', $currEmailTempLang->lang, ['class' => '']) }}
                        <div class="col-12 text-end">
                            <input type="submit" value="{{ __('Save') }}"
                                class="btn btn-print-invoice  btn-primary m-r-10">
                        </div>
                    </div>
                    {{ Form::close() }}
                </div>
            </div>
        </div>
        <div class="col-md-8 col-12">
            <div class="card h-100">
                <div class=" card-header card-body">
                    <h5></h5>
                    <div class="row text-xs">
                        <h6 class="font-weight-bold mb-4">{{ __('Place Holders') }}</h6>
                        @if ($emailTemplate->slug == 'new_user')
                            <div class="row">
                                <p class="col-6">{{ __('App Name') }} : <span
                                        class="pull-end text-primary">{app_name}</span></p>
                                <p class="col-6">{{ __('App Url') }} : <span
                                        class="pull-right text-primary">{app_url}</span></p>
                                <p class="col-6">{{ __('User Name') }} : <span
                                        class="pull-right text-primary">{user_name}</span></p>
                                <p class="col-6">{{ __('User Email') }} : <span
                                        class="pull-right text-primary">{user_email}</span></p>
                                <p class="col-6">{{ __('User Password') }} : <span
                                        class="pull-right text-primary">{user_password}</span></p>
                            </div>
                        @elseif($emailTemplate->slug == 'new_owner')
                            <div class="row">
                                <p class="col-6">{{ __('App Name') }} : <span
                                        class="pull-end text-primary">{app_name}</span></p>
                                <p class="col-6">{{ __('App Url') }} : <span
                                        class="pull-right text-primary">{app_url}</span></p>
                                <p class="col-6">{{ __('Owner Name') }} : <span
                                        class="pull-right text-primary">{owner_name}</span></p>
                                <p class="col-6">{{ __('Owner Email') }} : <span
                                        class="pull-right text-primary">{owner_email}</span></p>
                                <p class="col-6">{{ __('Password') }} : <span
                                        class="pull-right text-primary">{owner_password}</span></p>

                            </div>
                        @elseif($emailTemplate->slug == 'new_customer')
                            <div class="row">
                                <p class="col-6">{{ __('App Name') }} : <span
                                        class="pull-end text-primary">{app_name}</span></p>
                                <p class="col-6">{{ __('App Url') }} : <span
                                        class="pull-right text-primary">{app_url}</span></p>
                                <p class="col-6">{{ __('Customer Name') }} : <span
                                        class="pull-right text-primary">{customer_name}</span></p>
                                <p class="col-6">{{ __('Customer Email') }} : <span
                                        class="pull-right text-primary">{customer_email}</span></p>
                                <p class="col-6">{{ __('Customer Phone number') }} : <span
                                        class="pull-right text-primary">{customer_phone_number}</span>
                                </p>
                                <p class="col-6">{{ __('Customer Address') }} : <span
                                        class="pull-right text-primary">{customer_address}</span></p>
                                <p class="col-6">{{ __('Customer Country') }} : <span
                                        class="pull-right text-primary">{customer_country}</span></p>
                                <p class="col-6">{{ __('Customer Zipcode') }} : <span
                                        class="pull-right text-primary">{customer_zipcode}</span></p>
                            </div>
                        @elseif($emailTemplate->slug == 'new_vendor')
                            <div class="row">
                                <p class="col-6">{{ __('App Name') }} : <span
                                        class="pull-end text-primary">{app_name}</span></p>
                                <p class="col-6">{{ __('App Url') }} : <span
                                        class="pull-right text-primary">{app_url}</span></p>
                                <p class="col-6">{{ __('Vendor Name') }} : <span
                                        class="pull-right text-primary">{vendor_name}</span></p>
                                <p class="col-6">{{ __('Vendor Email') }} : <span
                                        class="pull-right text-primary">{vendor_email}</span></p>
                                <p class="col-6">{{ __('Vendor Phone number') }} : <span
                                        class="pull-right text-primary">{vendor_phone_number}</span></p>
                                <p class="col-6">{{ __('Vendor Address') }} : <span
                                        class="pull-right text-primary">{vendor_address}</span></p>
                                <p class="col-6">{{ __('Vendor Country') }} : <span
                                        class="pull-right text-primary">{vendor_country}</span></p>
                                <p class="col-6">{{ __('Vendor Zipcode') }} : <span
                                        class="pull-right text-primary">{vendor_zipcode}</span></p>
                            </div>
                        @elseif($emailTemplate->slug == 'new_quote')
                            <div class="row">
                                <p class="col-6">{{ __('App Name') }} : <span
                                        class="pull-end text-primary">{app_name}</span></p>
                                <p class="col-6">{{ __('App Url') }} : <span
                                        class="pull-right text-primary">{app_url}</span></p>
                                <p class="col-6">{{ __('Quotation Date') }} : <span
                                        class="pull-right text-primary">{quotation_date}</span></p>
                                <p class="col-6">{{ __('Quotation Reference No') }} : <span
                                        class="pull-right text-primary">{quotation_reference_no}</span>
                                </p>
                                <p class="col-6">{{ __('Quotation Customers') }} : <span
                                        class="pull-right text-primary">{quotation_customers}</span></p>
                                <p class="col-6">{{ __('Customer Email') }} : <span
                                        class="pull-right text-primary">{customer_email}</span></p>

                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 mt-3">
            <h5></h5>
            <div class="row">
                <div class="col-sm-3 col-md-3 col-lg-3 col-xl-3">
                    <div class="card sticky-top language-sidebar mb-0">
                        <div class="list-group list-group-flush" id="useradd-sidenav">
                            @foreach ($languages as $key => $lang)
                                <a class="list-group-item list-group-item-action border-0 {{ $currEmailTempLang->lang == $key ? 'active' : '' }}"
                                    href="{{ route('manage.email.language', [$emailTemplate->id, $key]) }}">
                                    {{ Str::ucfirst($lang) }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-lg-9 col-md-9 col-sm-9">
                    <div class="card h-100 p-3">
                        {{ Form::model($currEmailTempLang, ['route' => ['email_template.update', $currEmailTempLang->parent_id], 'method' => 'PUT', 'class' => 'needs-validation', 'novalidate']) }}
                                <div class="row">
                                    <div class="form-group col-12">
                                        {{ Form::label('subject', __('Subject'), ['class' => 'form-control-label text-dark']) }}<x-required></x-required>
                                        {{ Form::text('subject', null, ['class' => 'form-control font-style', 'required' => 'required']) }}
                                    </div>

                                    <div class="form-group col-12">
                                        {{ Form::label('content', __('Email Message'), ['class' => 'form-control-label text-dark']) }}
                                        {{ Form::textarea('content', $currEmailTempLang->content, ['class' => 'form-control font-style summernote pc-tinymce-2', 'required' => 'required']) }}
                                    </div>

                                    <div class="col-md-12 text-end">
                                        {{ Form::hidden('lang', null) }}
                                        <input type="submit" value="{{ __('Save') }}"
                                            class="btn btn-print-invoice  btn-primary">
                                    </div>

                                </div>
                                {{ Form::close() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

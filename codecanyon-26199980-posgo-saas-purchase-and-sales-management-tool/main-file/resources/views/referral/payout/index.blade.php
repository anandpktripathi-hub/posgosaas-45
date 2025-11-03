

@extends('layouts.app')
@section('page-title')
    {{ __('Transaction') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item">{{ __('PayOut Request') }}</li>
@endsection

@php
    $logo = \App\Models\Utility::get_file('uploads/logo');
    $settings = \Modules\LandingPage\Entities\LandingPageSetting::settings();
@endphp

@push('old-datatable-css')
    <link rel="stylesheet" href="{{ asset('custom/libs/summernote/summernote-bs4.css') }}">
@endpush
@push('scripts')
    <script src="{{ asset('Module/LandingPage/Resources/assets/js/plugins/tinymce.min.js') }}" referrerpolicy="origin"></script>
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
        <div class="col-xl-3">
            <div class="card sticky-top" style="top:30px">
                <div class="list-group list-group-flush" id="useradd-sidenav">
                    @include('referral.tab')
                </div>
            </div>
        </div>

        @if (Auth::user()->type == 'Super Admin')
            <div class="col-xl-9">
                {{-- Payout Request --}}
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-2">{{ __('Payout Request') }}</h5>
                    </div>
                    @if (Auth::user()->type == 'Super Admin')
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>

                                            <th>{{ __('#') }}</th>
                                            <th>{{ __('COMPANY NAME') }}</th>
                                            <th>{{ __('REQUESTED DATE') }}</th>
                                            <th>{{ __('REQUESTED AMOUNT') }}</th>
                                            <th>{{ __('ACTION') }}</th>

                                        </tr>
                                    </thead>
                                    <tbody>

                                        @php
                                            $no = 1;
                                        @endphp
                                        @if ($requests->count() > 0)
                                            @foreach ($requests as $request)
                                                <tr>
                                                    <td>{{ $no++ }}</td>
                                                    <td>{{ $request->user->name }}</td>
                                                    <td>{{ $request->requested_date }}</td>
                                                    <td>{{ $request->requested_amount }}</td>
                                                    <td>
                                                        <a href="{{ route('payout-requests.approve', $request->id) }}"
                                                            class="action-btn bg-success ms-2">
                                                            <i class="ti ti-check"></i>
                                                        </a>
                                                        <a href="{{ route('payout-requests.reject', $request->id) }}"
                                                            class="action-btn bg-danger ms-2">
                                                            <i class="ti ti-x"></i>
                                                        </a>
                                                    </td>

                                                </tr>
                                            @endforeach
                                        @else()
                                            <th scope="col" colspan="7">
                                                <h6 class="text-center">
                                                    {{ __('No PayOut History Found!') }}</h6>
                                            </th>
                                        @endif

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        @if (Auth::user()->type == 'Owner')
            <div class="col-xl-9">
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col-6">
                                @if (Auth::user()->type == 'Super Admin')
                                    <h5 class="mb-2">{{ __('Payout Request') }}</h5>
                                @else
                                    <h5 class="mb-2">{{ __('PayOut') }}</h5>
                                @endif
                            </div>
                            <div class="col switch-width text-end">
                                <!-- Your button or link here -->
                                <a href="#" class="btn btn-sm btn-primary btn-icon m-1"
                                data-bs-toggle="tooltip" data-bs-placement="top"
                                title="{{ __('Send Request') }}" data-ajax-popup="true" data-size="md"
                                data-title="{{ __('Send Request') }}"
                                data-url="{{ route('referral_request.create') }}"><i
                                    class="ti ti-arrow-forward-up"></i>
                            </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">


                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div
                                            class="row align-items-center justify-content-between">
                                            <div class="col-auto d-flex">
                                                <div class="theme-avtar bg-primary">
                                                    <i class="ti ti-report-money"></i>
                                                </div>
                                                <div class="col-auto mb-3 mb-sm-0 px-3">
                                                    <small
                                                        class="text-muted">{{ __('Total') }}</small>
                                                    <h5>{{ __('Commission Amount') }}</h5>
                                                </div>

                                            </div>
                                            <div class="col-auto mb-3 mb-sm-0">
                                                <h3 class="m-0">$
                                                    {{ $commissionAmount }}
                                                </h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div
                                            class="row align-items-center justify-content-between">
                                            <div class="col-auto d-flex">
                                                <div class="theme-avtar bg-primary">
                                                    <i class="ti ti-report-money"></i>
                                                </div>
                                                <div class="col-auto mb-3 mb-sm-0 px-3">
                                                    <small class="text-muted">
                                                        {{ __('Paid') }}</small>
                                                    <h5>{{ __('Commission Amount') }}</h5>
                                                </div>
                                            </div>
                                            <div class="col-auto mb-3 mb-sm-0">
                                                <h3 class="m-0" id="totalexpenseamount">$
                                                    {{ $SumCommission }}
                                                </h3>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row justify-content-end m-0">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <h5 class="mb-2">{{ __('Payout History') }}</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>{{ __('#') }}</th>
                                                <th>{{ __('COMPANY NAME') }}</th>
                                                <th>{{ __('REQUESTED DATE') }}</th>
                                                <th>{{ __('STATUS') }}</th>
                                                <th>{{ __('REQUESTED AMOUNT') }}</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @php
                                                $no = 1;
                                            @endphp
                                            @if ($payoutRequest->count() > 0)
                                                @foreach ($payoutRequest as $request)
                                                    <tr>
                                                        <td>{{ $no++ }}</td>
                                                        <td>{{ $request->user->name }}</td>
                                                        <td>{{ $request->requested_date }}</td>
                                                        <td>
                                                            <div class="badge p-2 px-3 rounded
                                                    @if ($request->status == 'In Progress') bg-warning
                                                    @elseif ($request->status == 'Rejected')
                                                        bg-danger
                                                    @else
                                                        bg-success @endif"
                                                                style="width: 83px;">
                                                                {{ $request->status }}
                                                            </div>
                                                        </td>
                                                        <td>{{ $request->requested_amount }}</td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <th scope="col" colspan="5">
                                                        <h6 class="text-center">
                                                            {{ __('No PayOut History Found!') }}</h6>
                                                    </th>
                                                </tr>
                                            @endif
                                        </tbody>


                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection


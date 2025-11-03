@extends('layouts.app')
@section('page-title')
    {{ __('Transaction') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{route('home')}}">{{__('Dashboard')}}</a></li>
    <li class="breadcrumb-item">{{__('Transaction')}}</li>
@endsection

@php
    $logo=\App\Models\Utility::get_file('uploads/logo');
    $settings = \Modules\LandingPage\Entities\LandingPageSetting::settings();
@endphp

@push('old-datatable-css')
<link rel="stylesheet" href="{{asset('custom/libs/summernote/summernote-bs4.css')}}">
@endpush
@push('scripts')

<script src="{{ asset('Module/LandingPage/Resources/assets/js/plugins/tinymce.min.js')}}" referrerpolicy="origin"></script>
<script src="{{asset('custom/libs/summernote/summernote-bs4.js')}}"></script>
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
                tooltip:null,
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
    <li class="breadcrumb-item"><a href="{{route('home')}}">{{__('Dashboard')}}</a></li>
    <li class="breadcrumb-item">{{__('Referral Program')}}</li>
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

                <div class="col-xl-9">

                        <div class="card">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <h5 class="mb-2">{{ __('Transaction') }}</h5>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            @if(Auth::user()->type=='Owner')
                                            <tr>
                                                <th>{{__('#')}}</th>
                                                <th>{{__('COMPANY NAME')}}</th>
                                                <th>{{__('PLAN NAME')}}</th>
                                                <th>{{__('PLAN PRICE')}}</th>
                                                <th>{{__('COMMISION(%)')}}</th>
                                                <th>{{__('COMMISION AMOUNT')}}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                           @php
                                                $no = 1
                                            @endphp
                                            @if($transactions->count() > 0)
                                                @foreach ($transactions as $transaction)

                                                <tr>
                                                    <td>{{ $no++ }}</td>
                                                    <td>{{ isset($transaction->user->name) ? $transaction->user->name:'' }}</td>
                                                    <td>{{ $transaction->plan->name }}</td>
                                                    <td>{{ $transaction->plan_price }}</td>
                                                    <td>{{ $transaction->commission_percentage }}</td>
                                                    <td>{{ $transaction->commission_amount }}</td>
                                                </tr>
                                            @endforeach
                                            @else()
                                            <th scope="col" colspan="7">
                                                <h6 class="text-center">{{ __('No Transaction History Found!') }}</h6>
                                            </th>
                                        @endif
                                        </tbody>
                                        @endif

                                        @if(Auth::user()->type=='Super Admin')
                                        <tr>
                                            <th>{{__('#')}}</th>
                                            <th>{{__('Company Name')}}</th>
                                            <th>{{__('Referral Company Name')}}</th>
                                            <th>{{ __('Plan Name') }}</th>
                                            <th>{{__('Plan Price')}}</th>
                                            <th>{{__('Commission (%)')}}</th>
                                            <th>{{__('Commission Amount')}}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       @php
                                            $no = 1
                                        @endphp
                                        @if($allTransaction->count() > 0)
                                            @foreach ($allTransaction as $transaction)

                                            <tr>
                                                <td>{{ $no++ }}</td>
                                                <td>{{ isset($transaction->user->name) ? $transaction->user->name:'' }}</td>
                                                <td>{{ isset($transaction->getCompany) ? $transaction->getCompany->name :'-'}}</td>
                                                <td>{{ $transaction->plan->name }}</td>
                                                <td>{{ $transaction->plan_price }}</td>
                                                <td>{{ $transaction->commission_percentage }}</td>
                                                <td>{{ $transaction->commission_amount }}</td>
                                            </tr>
                                        @endforeach
                                        @else()
                                        <th scope="col" colspan="7">
                                            <h6 class="text-center">{{ __('No Transaction History Found!') }}</h6>
                                        </th>
                                    @endif
                                    </tbody>
                                    @endif
                                </table>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </div>
@endsection




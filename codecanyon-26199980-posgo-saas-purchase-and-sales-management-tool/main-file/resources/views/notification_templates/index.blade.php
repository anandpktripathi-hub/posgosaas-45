@extends('layouts.app')
@section('page-title')
    {{ __('Notification Template') }}
@endsection
@section('title')
    <div class="d-inline-block">
            <h5 class="h4 d-inline-block font-weight-400 mb-0">{{__('Notification Template')}}</h5>
    </div>
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="dashboard">{{ __('Home') }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ __('Notification Template') }}</li>
@endsection
@push('pre-purpose-css-page')
<link rel="stylesheet" href="{{asset('custom/css/summernote/summernote-bs4.css')}}">
@endpush
@push('script-page')
<script src="{{asset('custom/css/summernote/summernote-bs4.js')}}"></script>
<script src="{{asset('assets/js/plugins/tinymce/tinymce.min.js')}}"></script>
<script>
    if ($(".pc-tinymce-2").length) {
        tinymce.init({
            selector: '.pc-tinymce-2',
            height: "400",
            content_style: 'body { font-family: "Inter", sans-serif; }'
        });
    }
</script>
@endpush

@section('content')
    <div class="pt-4">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header card-body table-border-style">
                    <h5></h5>
                    <div class="table-responsive">
                        <table class="table" id="pc-dt-simple">
                            <thead>
                                <tr>
                                    <th scope="col" class="sort" data-sort="name"> {{ __('Name') }}</th>
                                    @if (\Auth::user()->parent == 0)
                                        <th class="text-end">{{ __('Action') }}</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($notification_templates as $notification_template)
                                    <tr>
                                        <td>{{ $notification_template->name }}</td>
                                        <td>
                                            @if (\Auth::user()->parent == 0)
                                                <div class="text-end">
                                                    <div class="dt-buttons">
                                                        <span>
                                                            <div class="action-btn me-2">
                                                                <a href="{{ route('manage.notification.language', [$notification_template->id, \Auth::user()->lang]) }}"
                                                                    class="mx-3 bg-warning btn btn-sm d-inline-flex align-items-center"
                                                                    data-bs-toggle="tooltip"
                                                                    data-bs-original-title="{{ __('View') }}"
                                                                    title="">
                                                                    <span class="text-white"><i
                                                                            class="ti ti-eye"></i></span>
                                                                </a>
                                                            </div>
                                                        </span>
                                                    </div>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


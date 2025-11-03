@extends('layouts.app')

@section('page-title', __('Plans'))

@section('title')
    <div class="d-inline-block">
        <h5 class="h4 d-inline-block font-weight-400 mb-0">{{ __('Manage Plans') }}</h5>
    </div>
@endsection

@section('action-btn')
    @can('Create Plan')
        <a href="#" class="btn btn-sm btn-primary btn-icon m-1" data-bs-toggle="tooltip" data-bs-placement="top"
            title="{{ __('Create') }}" data-ajax-popup="true" data-size="lg" data-title="{{ __('Add Plan') }}"
            data-url="{{ route('plans.create') }}"><i class="ti ti-plus text-white"></i></a>
    @endcan
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Home') }}</a></li>
    <li class="breadcrumb-item">{{ __('Plans') }}</li>
@endsection

@section('content')

    <div class="row">
        @foreach ($plans as $plan)
            <div class="col-lg-3 d-flex col-md-4">
                <div class="card price-card w-100 price-1 wow animate__fadeInUp" data-wow-delay="0.2s"
                    style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInUp;">
                    <div class="card-body">
                        <span class="price-badge bg-primary">{{ $plan->name }}</span>

                        <div class="d-flex flex-row-reverse m-0 p-0 ">

                            @if (\Auth::user()->isSuperAdmin() && $plan->price > 0)
                                <div class="action-btn bg-danger ms-2">
                                    {!! Form::open([
                                        'method' => 'DELETE',
                                        'route' => ['plans.destroy', $plan->id],
                                        'id' => 'delete-form-' . $plan->id,
                                    ]) !!}
                                    <a href="#" class="mx-3 btn btn-sm  align-items-center bs-pass-para"
                                        data-confirm="{{ __('Are You Sure?') }}"
                                        data-text="{{ __('This action can not be undone. Do you want to continue?') }}"
                                        data-bs-toggle="tooltip" title="" data-bs-original-title="Delete"
                                        data-confirm-yes="delete-form-{{ $plan->id }}" aria-label="Delete"><i
                                            class="ti ti-trash text-white text-white"></i></a>
                                    </form>
                                </div>
                            @endif

                            @can('Edit Plan')
                                <div class="action-btn bg-info ms-2">
                                    <a href="#" class="mx-3 btn btn-sm d-inline-flex align-items-center"
                                        data-ajax-popup="true" data-title="{{ __('Edit Plan') }}"
                                        data-url="{{ route('plans.edit', $plan->id) }}" data-size="lg" data-bs-toggle="tooltip"
                                        data-bs-original-title="{{ __('Edit') }}" data-bs-placement="top"><span
                                            class="text-white"><i class="ti ti-pencil"></i></span></a>
                                </div>
                            @endcan

                            @if (\Auth::user()->isSuperAdmin() && $plan->price > 0)
                                <div class="ms-2 mt-1 justify-content-center active-tag">
                                    <div class="form-check form-switch custom-switch-v1 float-end">
                                        <input type="checkbox" name="plan_disable"
                                            class="form-check-input input-primary is_disable" value="1"
                                            data-id='{{ $plan->id }}' data-name="{{ __('plan') }}"
                                            {{ $plan->is_disable == 1 ? 'checked' : '' }}>
                                        <label class="form-check-label" for="plan_disable"></label>
                                    </div>
                                </div>
                            @endif

                            @can('Buy Plan')
                                @if (\Auth::user()->isOwner() && \Auth::user()->plan_id == $plan->id)
                                    <span class="d-flex align-items-center ms-2">
                                        <i class="f-10 lh-1 fas fa-circle text-success"></i>
                                        <span class="ms-2">{{ __('Active') }}</span>
                                    </span>
                                @endif
                            @endcan
                        </div>


                        <span
                            class="mb-4 f-w-600 p-price">{{ isset($admin_payment_setting['currency_symbol']) ? $admin_payment_setting['currency_symbol'] : '$' }}{{ $plan->price }}<small
                                class="text-sm">/ {{ $plan->duration }}</small></span><br>
                        @if ($plan->price > 0)
                            <span>{{ __('Free Trial Days :') }}
                                <b>{{ !empty($plan->trial_days) ? $plan->trial_days : 0 }}</b>
                            </span>
                        @endif
                        <p class="mb-0 text-sm">
                            {{ $plan->description }}
                        </p>

                        <ul class="list-unstyled my-4">
                            <li>
                                <span class="theme-avtar">
                                    <i class="text-primary ti ti-circle-plus"></i></span>
                                {{ $plan->max_users == -1 ? __('Unlimited') : $plan->max_users }} {{ __('Users') }}
                            </li>
                            <li>
                                <span class="theme-avtar">
                                    <i class="text-primary ti ti-circle-plus"></i></span>
                                {{ $plan->max_customers == -1 ? __('Unlimited') : $plan->max_customers }}
                                {{ __('Customers') }}
                            </li>
                            <li>
                                <span class="theme-avtar">
                                    <i class="text-primary ti ti-circle-plus"></i></span>
                                {{ $plan->max_vendors == -1 ? __('Unlimited') : $plan->max_vendors }}
                                {{ __('Vendors') }}
                            </li>
                            <li>
                                <span class="theme-avtar">
                                    <i class="text-primary ti ti-circle-plus"></i></span>
                                {{ $plan->storage_limit == -1 ? __('Unlimited') : $plan->storage_limit . ' ' . __('MB') }}
                                {{ __('Storage Limit') }}
                            </li>
                            <li>
                                <span class="theme-avtar">
                                    <i
                                        class="{{ $plan->enable_chatgpt != 'off' ? 'text-primary' : 'text-danger' }} ti ti-circle-plus"></i></span>
                                {{ $plan->enable_chatgpt == 'on' ? __('Enable') : __('Disable') }}
                                {{ __('ChatGPT') }}
                            </li>
                        </ul>
                        <div class="row">


                            @can('Buy Plan')
                                @if ($plan->id != \Auth::user()->plan_id && \Auth::user()->isOwner())
                                    @if ($plan->price > 0)
                                        <div class="col-5">
                                            @if ($plan->price > 0 && \Auth::user()->trial_plan == 0 && \Auth::user()->plan_id != $plan->id && $plan->trial == 1)
                                                <a href="{{ route('plans.trial', \Illuminate\Support\Facades\Crypt::encrypt($plan->id)) }}"
                                                    class="btn btn-primary d-flex justify-content-center align-items-center btn-sm"
                                                    data-title="{{ __('Start Free Trial') }}" data-bs-toggle="tooltip"
                                                    data-bs-placement="top"
                                                    data-bs-original-title="{{ __('Start Free Trial') }}"
                                                    title="{{ __('Start Free Trial') }}">{{ __('Start Free Trial') }}
                                                </a>
                                            @endif
                                        </div>
                                        <div class="col-5">


                                                <a href="{{ route('stripe', \Illuminate\Support\Facades\Crypt::encrypt($plan->id)) }}"
                                                    class="btn btn-primary d-flex justify-content-center align-items-center btn-sm"
                                                    data-bs-toggle="tooltip" data-bs-placement="top"
                                                    data-bs-original-title="{{ __('Subscribe') }}"
                                                    title="{{ __('Subscribe') }}">{{ __('Subscribe') }}
                                                </a>

                                        </div>
                                    @endif
                                @endif

                                @if (\Auth::user()->plan_id != $plan->id)
                                    @if ($plan->id != 1)
                                        <div class="col-2">
                                            @if (\Auth::user()->plan_requests != $plan->id)
                                                <a href="{{ route('send.request', [\Illuminate\Support\Facades\Crypt::encrypt($plan->id)]) }}"
                                                    class="btn btn-primary btn-icon btn-sm"
                                                    data-title="{{ __('Send Request') }}" data-bs-toggle="tooltip"
                                                    data-bs-placement="top" data-bs-original-title="{{ __('Send Request') }}"
                                                    title="{{ __('Send Request') }}">
                                                    <span class="btn-inner--icon"><i class="ti ti-arrow-forward-up"></i></span>
                                                </a>
                                            @else
                                                <a href="{{ route('request.cancel', \Auth::user()->id) }}"
                                                    class="btn btn-danger btn-icon btn-sm"
                                                    data-title="{{ __('Cancel Request') }}" data-bs-toggle="tooltip"
                                                    data-bs-placement="top"
                                                    data-bs-original-title="{{ __('Cancel Request') }}"
                                                    title="{{ __('Cancel Request') }}">
                                                    <span class="btn-inner--icon"><i class="ti ti-shield-x"></i></span>
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                @endif

                                @if (\Auth::user()->isOwner() && \Auth::user()->trial_expire_date)
                                    @if (\Auth::user()->isOwner() && \Auth::user()->trial_plan == $plan->id)
                                        <b>
                                            <p class="mb-0">
                                                {{ __('Plan Trial Expired : ') }}
                                                {{ !empty(\Auth::user()->trial_expire_date) ? \Auth::user()->dateFormat(\Auth::user()->trial_expire_date) : 'lifetime' }}
                                            </p>
                                        </b>
                                    @endif
                                @else
                                    @if (\Auth::user()->isOwner() && \Auth::user()->plan_id == $plan->id)
                                        <b>
                                            <p class="mb-0">
                                                {{ __('Plan Expired : ') }}
                                                {{ \Auth::user()->plan_expire_date ? \Auth::user()->dateFormat(\Auth::user()->plan_expire_date) : __('Lifetime') }}
                                            </p>
                                        </b>
                                    @endif
                                @endif
                            @endcan

                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    </div>

@endsection

@push('scripts')
    <script src="{{ asset('js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('public/vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
    <script>
        $(document).on('change', '#trial', function() {
            if ($(this).is(':checked')) {
                $('.plan_div').removeClass('d-none');
                $('#trial').attr("required", true);
                $('#trial_days').attr("required", true);

            } else {
                $('.plan_div').addClass('d-none');
                $('#trial').removeAttr("required");
                $('#trial_days').removeAttr("required");
            }
        });
    </script>

    <script>
        $(document).on("click", ".is_disable", function() {

            var id = $(this).attr('data-id');
            var is_disable = ($(this).is(':checked')) ? $(this).val() : 0;

            $.ajax({
                url: '{{ route('plan.disable') }}',
                type: 'POST',
                data: {
                    "is_disable": is_disable,
                    "id": id,
                    "_token": "{{ csrf_token() }}",
                },
                success: function(data) {
                    if (data.success) {
                        show_toastr('success', data.success, 'success');
                    } else {
                        show_toastr('error', data.error);

                    }

                }
            });
        });
    </script>
@endpush

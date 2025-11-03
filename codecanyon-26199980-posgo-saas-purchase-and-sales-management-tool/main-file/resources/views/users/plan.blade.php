<div class="modal-body">
    <div class="card mb-2">
        <div class="card-body table-border-style">
            <div class="table-responsive">
                <table class="table datatable">
                    <tbody>
                        @php
                            $admin_payment_setting = Utility::getAdminPaymentSetting();
                        @endphp
                        @foreach ($plans as $plan)
                        <tr>
                            <td>
                                <h6>{{ $plan->name }} {{ (isset($admin_payment_setting['currency_symbol']) ? $admin_payment_setting['currency_symbol'] : '$') . $plan->price }}
                                    {{ ' / ' . $plan->duration }}</h6>
                            </td>
                            <td>{{ __('Users') }} : {{ $plan->max_users }}</td>
                            <td>{{ __('Customers') }} : {{ $plan->max_customers }}</td>
                            <td>{{ __('Vendors') }} : {{ $plan->max_vendors }}</td>


                            <td class="Action">
                                <span>
                                    @if ($user->plan_id == $plan->id)

                                        <div class="badge bg-success p-2 px-3 rounded"><i class="ti ti-checks"></i></div>

                                        @else

                                        <a href="{{ route('plan.active', [$user->id, $plan->id]) }}"
                                            class="badge bg-info p-2 px-3 rounded"
                                            title="{{ __('Click to Upgrade Plan') }}"><i class="ti ti-shopping-cart-plus"></i></a>


                                        @endif
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

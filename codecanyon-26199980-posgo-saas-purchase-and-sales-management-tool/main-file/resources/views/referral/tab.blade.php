
@if(Auth::user()->type=='Super Admin')
<a href="{{ route('referralpage.index') }}" class="list-group-item list-group-item-action border-0 {{ (Request::route()->getName() == 'referralpage.index') ? ' active' : '' }}">{{ __('Transaction') }} <div class="float-end"><i class="ti ti-chevron-right"></i></div></a>

<a href="{{ route('payout_request.index') }}" class="list-group-item list-group-item-action border-0 {{ (Request::route()->getName() == 'payout_request.index') ? ' active' : '' }}">{{ __('Payout Request') }} <div class="float-end"><i class="ti ti-chevron-right"></i></div></a>

<a href="{{ route('referral.index') }}" class="list-group-item list-group-item-action border-0 {{ (Request::route()->getName() == 'referral.index') ? ' active' : '' }}">{{ __('Settings') }} <div class="float-end"><i class="ti ti-chevron-right"></i></div></a>
@else


<a href="{{ route('referral.index') }}" class="list-group-item list-group-item-action border-0 {{ (Request::route()->getName() == 'referral.index') ? ' active' : '' }}">{{ __('GuideLine') }} <div class="float-end"><i class="ti ti-chevron-right"></i></div></a>

<a href="{{ route('referralpage.index') }}" class="list-group-item list-group-item-action border-0 {{ (Request::route()->getName() == 'referralpage.index') ? ' active' : '' }}">{{ __('Referral Transaction') }} <div class="float-end"><i class="ti ti-chevron-right"></i></div></a>

<a href="{{ route('payout_request.index') }}" class="list-group-item list-group-item-action border-0 {{ (Request::route()->getName() == 'payout_request.index') ? ' active' : '' }}">{{ __('Payout') }} <div class="float-end"><i class="ti ti-chevron-right"></i></div></a>
@endif




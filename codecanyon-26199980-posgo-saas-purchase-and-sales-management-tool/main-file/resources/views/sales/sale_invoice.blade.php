
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ Utility::getValByName('SITE_RTL') == 'on' ? 'rtl' : '' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @if(trim($__env->yieldContent('page-title')))
            @yield('page-title') -
        @endif
        {{ \App\Models\Utility::settings()['company_name'] != '' ? \App\Models\Utility::settings()['company_name'] : config('app.name', 'POSGo Saas') }}
    </title>

    @php $logo = asset(Storage::url('logo'));
         $setting = App\Models\Utility::settings();
         $settings = App\Models\Utility::settings();
    @endphp

    <link rel="icon" href="{{ $logo.'/favicon.png' }}" type="image/png">

    <link rel="stylesheet" href="{{ asset('assets/css/plugins/main.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/plugins/bootstrap-switch-button.min.css') }}">
    <link rel="stylesheet" href="{{ asset('custom/libs/animate.css/animate.min.css') }}">
    <!-- font css -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fonts/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fonts/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fonts/material.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/datepicker-bs5.min.css') }}">

    <!-- vendor css -->
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/customizer.css') }}">

    <link rel="stylesheet" href="{{ asset('custom/css/custom.css') }}">

    @if (Utility::getValByName('SITE_RTL') == 'on')
        <link rel="stylesheet" href="{{ asset('assets/css/style-rtl.css') }}">
    @endif

    @if (Utility::getValByName('cust_darklayout') == 'on')
        <link rel="stylesheet" href="{{ asset('assets/css/style-dark.css') }}">
    @else
        <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    @endif

    @stack('stylesheets')

</head>

     <div class="m-6">
        <div class="container position-relative">
            <div class="download_btn">
                <a onclick="saveAsPDF2()" class="btn btn-sm btn-primary btn-icon-only  ml-2 shadow-sm">
                    <span class="btn-inner--icon"><i class="ti ti-download"></i></span>
                </a>
            </div>
            <div class="row invoice" id="printableArea2">
                <div class="col-12 card p-4">

                    <div class="invoice-details">
                        <h1 class="invoice-id h4 text-end">{{ $details['invoice_id'] }}</h1>
                        <div class="date mb-3 text-end">{{ __('Date of Invoice') }}: {{ $details['date'] }}<br>
                            @if ($settings['tax_type'] == 'VAT')
                            {{ __('VAT Number : ')}}{{ $settings['vat_number'] }}
                        @elseif($settings['tax_type'] == 'GST')
                            {{ __('GST Number : ')}}{{ $settings['vat_number'] }}
                        @endif
                        </div>

                        @if (isset($setting['sale_bill_qr_display']) && $setting['sale_bill_qr_display'] == 'on')
                        <div class="date mb-3 float-end mt-3">{!! DNS2D::getBarcodeHTML(route('sale.link.copy',\Illuminate\Support\Facades\Crypt::encrypt($sell->id)),'QRCODE',2,2) !!}
                        </div>
                        @endif


                        <span class="clearfix" style="clear: both; display: block;"></span>
                    </div>
                    <div class="row">
                        <div class="col md-12">
                                <div class="col md-6">
                                        <div class="text-gray-light text-uppercase">{{ __('Invoice To:') }}</div>
                                        {!! $details['customer']['details']  !!}

                                </div>
                                <div class="col md-6 text-end">
                                    <div class="text-gray-light text-uppercase">{{ __('Invoice From:') }}</div>
                                    {!! $details['user']['details']  !!}
                                </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <div class="invoice-table">
                            <table class="table">
                                <thead>
                                <tr>
                                    <th class="text-left">{{ __('Items') }}</th>
                                    <th>{{ __('Quantity') }}</th>
                                    <th class="text-right">{{ __('Price') }}</th>
                                    <th class="text-right">{{ __('Tax') }}</th>
                                    <th class="text-right">{{ __('Tax Amount') }}</th>
                                    <th class="text-right">{{ __('Total') }}</th>
                                </tr>
                                </thead>
                                <tbody>


                                @foreach($sales['data'] as $key => $value)
                                    <tr>
                                        <td class="cart-summary-table text-left">
                                            {{ $value['name'] }}
                                        </td>
                                        <td class="cart-summary-table">
                                            {{ $value['quantity'] }}
                                        </td>
                                        <td class="text-right cart-summary-table">
                                            {{ $value['price'] }}
                                        </td>
                                        <td class="text-right cart-summary-table">
                                            {{ $value['tax'] }}
                                        </td>
                                        <td class="text-right cart-summary-table">
                                            {{ $value['tax_amount'] }}
                                        </td>
                                        <td class="text-right cart-summary-table">
                                            {{ $value['subtotal'] }}
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <tfoot>
                                <tr>
                                    <td class="text-left font-weight-bold">{{ __('Total') }}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-right font-weight-bold">{{ $sales['total'] }}</td>
                                </tr>
                                </tfoot>
                            </table>
                        </div>
                        @if($details['pay'] == 'show')
                            <button class="btn btn-primary btn-sm btn-done-payment text-right float-right rounded-pill" data-url="{{route('sales.store')}}">{{ __('Done Payment') }}</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
     </div>

    <script type="text/javascript" src="{{ asset('js/html2pdf.bundle.min.js') }}"></script>
    <script>

        function saveAsPDF2() {
            var element = document.getElementById('printableArea2');
            var opt = {
                margin: 0.3,
                filename:'sale_invoice',
                image: {
                    type: 'jpeg',
                    quality: 1
                },
                html2canvas: {
                    scale: 4,
                    dpi: 72,
                    letterRendering: true
                },
                jsPDF: {
                    unit: 'in',
                    format: 'A3'
                }
            };
            html2pdf().set(opt).from(element).save();
        }
    </script>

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
{{-- if any error purchase link copy invoice so above script commant and following code uncommant --}}
<script src="{{ asset('custom/js/site.core.js') }}"></script>
<script src="{{ asset('custom/libs/progressbar.js/dist/progressbar.min.js') }}"></script>
<script src="{{ asset('custom/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
<script src="{{ asset('custom/libs/moment/min/moment.min.js') }}"></script>
<script src="{{ asset('custom/libs/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
<script src="{{ asset('custom/libs/fullcalendar/dist/fullcalendar.min.js') }}"></script>
<script src="{{ asset('custom/libs/select2/dist/js/select2.min.js') }}"></script>
<script src="{{ asset('custom/libs/bootstrap-notify/bootstrap-notify.min.js') }}"></script>
<script src="{{ asset('js/jquery-ui.min.js') }}"></script>
<script src="{{ asset('js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/app.js') }}"></script>
<script src="{{ asset('js/jquery.form.js') }}"></script>

<script src="{{ asset('js/custom.js') }}"></script>

@stack('scripts')

@if(Session::has('success'))
    <script>
        show_toastr("{{__('Success') }}", "{!! session('success') !!}", 'success');
    </script>
@endif
@if(Session::has('error'))
    <script>
        show_toastr("{{__('Error') }}", "{!! session('error') !!}", 'error');
    </script>
@endif

</body>
</html>


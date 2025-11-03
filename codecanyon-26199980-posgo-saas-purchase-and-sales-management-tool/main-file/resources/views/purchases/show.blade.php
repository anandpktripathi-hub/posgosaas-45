@php

    $settings = App\Models\Utility::settings();

    $header_title= App\Models\Utility::getValByName('purchase_thermal_print_header_title');
    if(empty($header_title) || $header_title =="")
    {
        $header_title=__('Invoice Purchase');
    }
     $setting = App\Models\Utility::settings();
     $color = '#' . $setting['purchase_invoice_color'];
     $font_color = Utility::getFontColor($color);
@endphp
@if (!empty($purchases) && count($purchases) > 0)
    <div class="container">
        <div class="row invoice">
            <div class="col contacts d-flex justify-content-between pb-4">
                <div class="invoice-to mt-4">
                    <div class="text-gray-light text-uppercase">{{ __('Invoice To:') }}</div>
                    {!! $details['vendor']['details'] !!}

                            </div>
                <div class="company-details mt-4">
                    <div class="text-gray-light text-uppercase">{{ __('Invoice From:') }}</div>
                    {!! $details['user']['details'] !!}
                </div>
            </div>
            <div class="col invoice-details text-end">

                <h1 class="invoice-id h4">{{ $details['invoice_id'] }}</h1>
                <div class="date mb-3">{{ __('Date of Invoice') }}: {{ $details['date'] }}<br>
                    @if ($settings['tax_type'] == 'VAT')
                        {{ __('VAT Number : ')}}{{ $settings['vat_number'] }}
                    @elseif($settings['tax_type'] == 'GST')
                        {{ __('GST Number : ')}}{{ $settings['vat_number'] }}
                    @endif
                </div>



                @if (Utility::getValByName('SITE_RTL') == 'on')
                    <div class="date mb-3 float-start">{!! DNS2D::getBarcodeHTML(
                        route('purchase.link.copy', \Illuminate\Support\Facades\Crypt::encrypt($details['invoice_qr_id'])),
                        'QRCODE',
                        2,
                        2,
                    ) !!}</div>
                @else
                @if (isset($setting['bill_qr_display']) && $setting['bill_qr_display'] == 'on')
                    <div class="date mb-3 float-end">{!! DNS2D::getBarcodeHTML(
                        route('purchase.link.copy', \Illuminate\Support\Facades\Crypt::encrypt($details['invoice_qr_id'])),
                        'QRCODE',
                        2,
                        2,
                    ) !!}</div>
                    @endif
                @endif
                <span class="clearfix" style="clear: both; display: block;"></span>
            </div>
        </div>

        <div class="row invoice">

            <div class="col-12 col-md-12">
                <div class="table-responsive invoice-table">
                    <table class="table">
                        <thead style="background: {{ $color }};color:{{ $font_color }}">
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
                            @foreach ($purchases['data'] as $key => $value)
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
                                <td class="text-right font-weight-bold">{{ $purchases['total'] }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                @if ($details['pay'] == 'show')
                    <input type="hidden" name="purchase_id" id="purchase_id" value="{{ $purchase->id }}">
                    <button class="btn btn-primary btn-done-payment btn-sm text-right float-right mb-3 " data-url="{{ route('purchases.store') }}">
                    {{ __('Done') }}
                </button>
                @endif
            </div>
        </div>
    </div>

@endif

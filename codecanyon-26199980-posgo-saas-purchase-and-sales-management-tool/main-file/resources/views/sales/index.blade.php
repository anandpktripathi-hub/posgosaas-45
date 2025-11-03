@extends('layouts.app')

@section('page-title', __('Add Sales'))

@section('title')
    <div class="d-inline-block">
        <h5 class="h4 d-inline-block font-weight-400 mb-0">{{ __('Sales') }}</h5>
    </div>
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Home') }}</a></li>
    <li class="breadcrumb-item">{{ __('Sales List') }}</li>
@endsection
<link rel="stylesheet" href="{{ asset('css/jquery-ui.css') }}">
@section('content')
    <input type="hidden" id="sales_store" value="{{ url('/') }}">
    <div class="container-fluid px-2">
        <div class="category-wrp purchase-wrp">
            <div class="row my-3 align-center">
                <div class="col-lg-8 col-12">
                    <div class="button-list b-bottom catgory-pad">
                        <div class="form-row m-0" id="categories-listing">
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-12">
                    <div class="search-btn d-flex gap-2"> 
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="ti ti-search"></i></span>
                            </div>
                            <input id="searchproduct" type="text"
                                data-url="{{ route('search.products') }}"
                                placeholder="{{ __('Search Product') }}"
                                class="form-control pr-4 rounded-right form-control-inner">
                        </div>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="ti ti-search"></i></span>
                            </div>
                            <input id="searchproductsku" type="text"
                                data-url="{{ route('search.products.sku') }}"
                                placeholder="{{ __('Search by Barcode Scanner') }}"
                                class="form-control pr-4 rounded-right form-control-inner">
                        </div> 
                    </div> 
                    </div> 
                </div>
            </div>
        </div>
        <?php $lastsegment = request()->segment(count(request()->segments())); ?>
        <div class="mt-2 row purchase-wrp-content">
            <div class="col-xl-7 col-12">
                <div class="sop-card card mb-0"> 
                    <div class="card-body p-2">
                        <div class="right-content purchase-card"> 
                            <div class="product-body-nop">
                                <div class="form-row" id="product-listing">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-5 col-12 ps-lg-0">
                <div class="sop-card billing-table card m-0 h-100">
                    <div class="card-header p-2">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    {{ Form::label('branch_id', __('Branch'), ['class' => 'col-form-label']) }}
                                    <div class="input-group">
                                        {{ Form::select('branch_id', ['' => __('Select Branch Type')], null, ['class' => 'form-control pos_branch_id ']) }}
                                    </div>
                                    <span id="error_branch_id" style="color: red"></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {{ Form::label('cash_register_id', __('Cash Register'), ['class' => 'col-form-label']) }}
                                    <div class="input-group">
                                        {{ Form::select('cash_register_id', ['' => __('Select Cash Register')], null, ['class' => 'form-control pos_cash_register_id']) }}

                                    </div>
                                    <span id="error_cash_register_id" style="color: red"></span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="input-group search_vendor_merge_input">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i data-feather="user"></i></span>
                                    </div>
                                    {{ Form::text('searchcustomers', null, ['class' => 'form-control pr-4 rounded-right', 'id' => 'searchcustomers', 'placeholder' => __('Search Customer')]) }}
                                    <a href="#" id="clearinput">
                                        <div class="input-group-text">
                                            <i data-feather="x-square"></i>
                                        </div>
                                    </a>
                                    {{ Form::hidden('vc_name_hidden', '', ['id' => 'vc_name_hidden']) }}
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="card-body carttable cart-product-list carttable-scroll" id="carthtml">
                        @php $total = 0 @endphp
                        <div class="card-header card-body table-border-style h-100">

                            <div class="table-responsive">
                                <table class="table purchase-table">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th class="text-left">{{ __('Name') }}</th>
                                            <th class="text-center">{{ __('QTY') }}</th>
                                            <th class="text-center">{{ __('Tax') }}</th>
                                            <th class="text-center">{{ __('Price') }}</th>
                                            <th class="text-center">{{ __('Sub Total') }}</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody">
                                        @php $total = 0 @endphp
                                        @if (session()->get($lastsegment) && !empty(session($lastsegment)) && count(session($lastsegment)) > 0)
                                            @foreach (session($lastsegment) as $id => $details)
                                                @php
                                                    $product = \App\Models\Product::find($details['id']);
                                                    $image_url =
                                                        !empty($product->image) && Storage::exists($product->image)
                                                            ? $product->image
                                                            : 'logo/placeholder.png';
                                                    $total += $details['subtotal'];
                                                @endphp
                                                <tr data-product-id="{{ $id }}"
                                                    id="product-id-{{ $id }}">
                                                    <td class="col-sm-3 cart-images">
                                                        <img alt="col-sm-3 Image placeholder"
                                                            src="{{ asset(Storage::url($image_url)) }}"
                                                            class="card-image avatar sale shadow hover-shadow-lg">
                                                    </td>
                                                    <td class="col-sm-3 name">{{ $details['name'] }}</td>
                                                    <td>
                                                        <span class="col-sm-6 quantity buttons_added">
                                                            <input type="button" value="-" class="minus bg-primary">
                                                            <input type="number" step="1" min="1"
                                                                max="" name="quantity"
                                                                title="{{ __('Quantity') }}" class="input-number"
                                                                data-url="{{ url('update-cart/') }}"
                                                                data-id="{{ $id }}" size="4"
                                                                value="{{ $details['quantity'] }}">
                                                            <input type="button" value="+" class="plus bg-primary">
                                                        </span>
                                                    </td>
                                                    <td class="col-sm-3 tax">{{ $details['tax'] }}%</td>
                                                    <td class="col-sm-6 price text-center">
                                                        {{ Auth::user()->priceFormat($details['price']) }}</td>
                                                    <td class="col-sm-3 text-center">
                                                        <span
                                                            class="subtotal">{{ Auth::user()->priceFormat($details['subtotal']) }}</span>
                                                    </td>

                                                    <td class="col-sm-2 mt-2">
                                                        <a href="#" class="action-btn bg-danger bs-pass-para"
                                                            data-confirm="{{ __('Are You Sure?') }}"
                                                            data-text="{{ __('This action can not be undone. Do you want to continue?') }}"
                                                            data-confirm-yes="delete-form-{{ $id }}"
                                                            title="{{ __('Delete') }}" data-id="{{ $id }}">
                                                            <i class="ti ti-trash text-white mx-3 btn btn-sm"
                                                                title="{{ __('Delete') }}"></i>
                                                        </a>
                                                        {!! Form::open(['method' => 'delete', 'url' => ['remove-from-cart'], 'id' => 'delete-form-' . $id]) !!}
                                                        <input type="hidden" name="session_key"
                                                            value="{{ $lastsegment }}">
                                                        <input type="hidden" name="id"
                                                            value="{{ $id }}">
                                                        {!! Form::close() !!}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr class="text-center no-found">
                                                <td colspan="7">{{ __('No Data Found.!') }}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            <div class="total-section">
                                <div class="sub-total">
                                    <div class="d-flex right-inner align-items-center justify-content-between">
                                        <h4 class="purchase-value mb-0 text-gray-800">Total</h4>
                                        <h4 class="purchase-value mb-0 text-gray-800" id="displaytotal">
                                            {{ Auth::user()->priceFormat($total) }}</h4>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between" id="btn-pur">
                                        <div class="tab-content">
                                            <button type="button" class="btn btn-primary rounded pay-btn"
                                                style="width: 100%" id="pos_payment"
                                                @if (session($lastsegment) && !empty(session($lastsegment)) && count(session($lastsegment)) > 0) @else disabled="disabled" @endif>{{ __('PAY') }}</button>

                                            <a href="" id="pos_pay" data-ajax-popup="true" data-size="lg"
                                                data-align="centered" data-url="{{ route('sales.create') }}"
                                                data-title="{{ __('Sale Products') }}"></a>
                                        </div>
                                        <div class="tab-content btn-empty text-end">
                                            <a href="#" class="btn btn-danger bs-pass-para rounded m-0"
                                                data-toggle="tooltip" data-original-title="{{ __('Empty Cart') }}"
                                                data-confirm="{{ __('Are You Sure?') }}"
                                                data-text="{{ __('This action can not be undone. Do you want to continue?') }}"
                                                data-confirm-yes="delete-form-emptycart">
                                                {{ __('Empty Cart') }}
                                            </a>
                                            {!! Form::open(['method' => 'post', 'url' => ['empty-cart'], 'id' => 'delete-form-emptycart']) !!}
                                            <input type="hidden" name="session_key" value="{{ $lastsegment }}"
                                                id="empty_cart">
                                            {!! Form::close() !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>


        <div class="modal fade" id="commonModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="body">

                    </div>

                </div>
            </div>
        </div>
        <div class="modal fade" id="commonModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" id="reload_page"
                            aria-label="Close"></button>
                    </div>
                    <div class="body">

                    </div>

                </div>
            </div>
        </div>

        @push('scripts')
        <script>
            if ($("#pc-dt-simple").length > 0) {
                const dataTable = new simpleDatatables.DataTable("#pc-dt-simple");
            }
        </script>

        <!-- Apex Chart -->
        <script src="{{ asset('assets/js/plugins/apexcharts.min.js') }}"></script>
        <script>
            $('#pos_payment').on('click', function() {

                var c_id = $('.pos_cash_register_id').val();
                var b_id = $('.pos_branch_id').val();

                $('#error_branch_id').empty();
                $('#error_cash_register_id').empty();

                if (!c_id) {
                    $('#error_cash_register_id').text('Cash register is require')
                }
                if (!b_id) {
                    $('#error_branch_id').text('Branch is require')
                }

                if (b_id && c_id) {
                    $.ajax({
                            url: "{{ route('sales.create') }}",
                            method: 'GET',
                            data: {
                                vc_name: $('#vc_name_hidden').val(),
                                branch_id: $('#branch_id').val(),
                                cash_register_id: $('#cash_register_id').val(),
                            },
                            success: function(data) {
                            }

                        }).then(data => {
                            $('.modal-title').text("Sale Products");
                            $('.body').html(data);
                            $('#commonModal').modal("show");
                        })
                        .catch(error => {
                            var xhr = $.ajax();
                        })
                }

            });
        </script>
        <script>
            $(document).ready(function() {

                feather.replace();
                var pctoggle = document.querySelector("#pct-toggler");
                if (pctoggle) {
                    pctoggle.addEventListener("click", function() {
                        if (
                            !document.querySelector(".pct-customizer").classList.contains("active")
                        ) {
                            document.querySelector(".pct-customizer").classList.add("active");
                        } else {
                            document.querySelector(".pct-customizer").classList.remove("active");
                        }
                    });
                }

                var themescolors = document.querySelectorAll(".themes-color > a");
                for (var h = 0; h < themescolors.length; h++) {
                    var c = themescolors[h];

                    c.addEventListener("click", function(event) {
                        var targetElement = event.target;
                        if (targetElement.tagName == "SPAN") {
                            targetElement = targetElement.parentNode;
                        }
                        var temp = targetElement.getAttribute("data-value");
                        removeClassByPrefix(document.querySelector("body"), "theme-");
                        document.querySelector("body").classList.add(temp);
                    });
                }

                function cust_theme_bg() {
                    var custthemebg = document.querySelector("#cust-theme-bg");

                    if (custthemebg.checked) {
                        document.querySelector(".dash-sidebar").classList.add("transprent-bg");
                        document
                            .querySelector(".dash-header:not(.dash-mob-header)")
                            .classList.add("transprent-bg");
                    } else {
                        document.querySelector(".dash-sidebar").classList.remove("transprent-bg");
                        document
                            .querySelector(".dash-header:not(.dash-mob-header)")
                            .classList.remove("transprent-bg");
                    }
                }
                var custthemebg = document.querySelector("#cust-theme-bg");
                custthemebg.addEventListener("click", function() {
                    if (custthemebg.checked) {
                        document.querySelector(".dash-sidebar").classList.add("transprent-bg");
                        document
                            .querySelector(".dash-header:not(.dash-mob-header)")
                            .classList.add("transprent-bg");
                    } else {
                        document.querySelector(".dash-sidebar").classList.remove("transprent-bg");
                        document
                            .querySelector(".dash-header:not(.dash-mob-header)")
                            .classList.remove("transprent-bg");
                    }
                });

                function removeClassByPrefix(node, prefix) {
                    for (let i = 0; i < node.classList.length; i++) {
                        let value = node.classList[i];
                        if (value.startsWith(prefix)) {
                            node.classList.remove(value);
                        }
                    }
                }

            });
        </script>

        @stack('scripts')

        <script src="{{ asset('js/jquery-ui.min.js') }}"></script>
        <script src="{{ asset('js/jquery-ui.js') }}"></script>
        <script>
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $(document).ready(function() {

                $("#vc_name_hidden").val($('.customer_select').val());
                $("#brand_name_hidden").val($('#branch_id').val()); //branches

                $(function() {
                    getProductCategories();

                    var url = '{{ route('search.products') }}'
                    searchProducts(url, '', '');

                });

                $(function() {
                    getProductCategories();

                    var url = '{{ route('search.products.sku') }}'
                    searchProductsSku(url, '', '');

                });

                if ($('#searchproduct').length > 0) {
                    var url = $('#searchproduct').data('url');
                    searchProducts(url, '', '0');
                }

                if ($('#searchproductsku').length > 0) {
                    var url = $('#searchproductsku').data('url');
                    searchProductsSku(url, '', '0');
                }

                $('.pos_cash_register_id').change(function() {
                    var cash_register_id = $(".pos_cash_register_id").val();
                    searchProducts(url, '', '0', cash_register_id);
                });

                $('.pos_cash_register_id').change(function() {
                    var cash_register_id = $(".pos_cash_register_id").val();
                    searchProductsSku(url, '', '0', cash_register_id);
                });

                $('.customer_select').change(function() {
                    $("#vc_name_hidden").val($(this).val());
                });

                $('.pos_branch_id').change(function() {
                    $("#brand_name_hidden").val($(this).val());
                });

                $('.pos_cash_register_id').change(function() {
                    $("#brand_name_hidden").val($(this).val());

                    var session_key = $("#empty_cart").val();
                    $.ajax({
                        type: 'POST',
                        url: 'empty-cart',
                        data: {
                            'session_key': session_key
                        },
                        success: function(data) {
                            $("#tbody").empty();
                            $('.pay-btn').attr('disabled', 'disabled');
                            $("#tbody").html(
                                '<tr class="text-center no-found"><td colspan="7">{{ __('No Data Found.!') }}</td></tr>'
                            );

                        }
                    });
                });


                $(document).on('click', '#clearinput', function(e) {
                    var IDs = [];
                    $(this).closest('div').find("input").each(function() {
                        IDs.push('#' + this.id);
                    });
                    $(IDs.toString()).val('');
                });




                $(document).on('keyup', 'input#searchproduct', function() {
                    var url = $(this).data('url');
                    var value = this.value;
                    var cat = $('.cat-active').children().data('cat-id');
                    searchProducts(url, value, cat);
                });


                function searchProducts(url, value, cat_id, cash_register_id = '0') {
                    $('#product-listing').html('');
                    $.ajax({
                        type: 'GET',
                        url: url,
                        data: {
                            'search': value,
                            'cat_id': cat_id,
                            'cash_register_id': cash_register_id,
                            'session_key': session_key
                        },
                        success: function(data) {
                            $('#product-listing').html(data);
                        }
                    });
                }

                $(document).on('keyup', 'input#searchproductsku', function() {
                    var url = $(this).data('url');
                    var value = this.value;
                    var cat = $('.cat-active').children().data('cat-id');
                    searchProductsSku(url, value, cat);
                });


                function searchProductsSku(url, value, cat_id, cash_register_id = '0') {
                    $('#product-listing').html('');
                    $.ajax({
                        type: 'GET',
                        url: url,
                        data: {
                            'search': value,
                            'cat_id': cat_id,
                            'cash_register_id': cash_register_id,
                            'session_key': session_key
                        },
                        success: function(data) {
                            $('#product-listing').html(data);
                        }
                    });
                }

                function getProductCategories() {

                    $.ajax({
                        type: 'GET',
                        url: '{{ route('product.categories') }}',
                        success: function(data) {
                            $('#categories-listing').html(data);
                        }
                    });
                }

                $(document).on('click', '.toacart', function() {
                    var sum = 0;
                    $.ajax({
                        url: $(this).data('url'),

                        success: function(data) {

                            if (data.code == '200') {

                                $('#displaytotal').text(addCommas(data.product.subtotal));

                                if ('carttotal' in data) {
                                    $.each(data.carttotal, function(key, value) {
                                        $('#product-id-' + value.id + ' .subtotal').text(
                                            addCommas(value.subtotal));
                                        sum += value.subtotal;
                                    });
                                    $('#displaytotal').text(addCommas(sum));
                                }

                                $('#tbody').append(data.carthtml);
                                $('.no-found').addClass('d-none');
                                $('.carttable #product-id-' + data.product.id +
                                    ' input[name="quantity"]').val(data.product.quantity);
                                $('#btn-pur button').removeAttr('disabled');
                                $('.btn-empty button').addClass('btn-clear-cart');
                                loadConfirm();
                            }
                        },
                        error: function(data) {
                            data = data.responseJSON;
                            show_toastr('{{ __('Error') }}', data.error, 'error');
                        }
                    });
                });

                $(document).on('change keyup', '#carthtml input[name="quantity"]', function(e) {
                    e.preventDefault();
                    var ele = $(this);
                    var sum = 0;
                    var quantity = ele.closest('span').find('input[name="quantity"]').val();

                    if (quantity != null && quantity != 0 && quantity >= 0) {
                        $.ajax({
                            url: ele.data('url'),
                            method: "patch",
                            data: {
                                id: ele.attr("data-id"),
                                quantity: quantity,
                                session_key: session_key
                            },
                            success: function(data) {

                                if (data.code == '200') {

                                    if (quantity == 0) {
                                        ele.closest(".row").hide(250, function() {
                                            ele.closest(".row").remove();
                                        });
                                        if (ele.closest(".row").is(":last-child")) {
                                            $('#btn-pur button').attr('disabled', 'disabled');
                                            $('.btn-empty button').removeClass('btn-clear-cart');
                                        }
                                    }

                                    $.each(data.product, function(key, value) {
                                        sum += value.subtotal;
                                        $('#product-id-' + value.id + ' .subtotal').text(
                                            addCommas(value.subtotal));
                                    });

                                    $('#displaytotal').text(addCommas(sum));
                                }
                            },
                            error: function(data) {
                                data = data.responseJSON;
                                show_toastr('{{ __('Error') }}', data.error, 'error');
                            }
                        });
                    }
                });

                $(document).on('click', '.remove-from-cart', function(e) {
                    e.preventDefault();

                    var ele = $(this);
                    var sum = 0;

                    if (confirm('{{ __('Are you sure?') }}')) {
                        ele.closest(".row").hide(250, function() {
                            ele.closest(".row").parent().parent().remove();
                        });
                        if (ele.closest(".row").is(":last-child")) {
                            $('#btn-pur button').attr('disabled', 'disabled');
                            $('.btn-empty button').removeClass('btn-clear-cart');
                        }
                        $.ajax({
                            url: ele.data('url'),
                            method: "DELETE",
                            data: {
                                id: ele.attr("data-id"),
                            },
                            success: function(data) {
                                if (data.code == '200') {

                                    $.each(data.product, function(key, value) {
                                        sum += value.subtotal;
                                        $('#product-id-' + value.id + ' .subtotal').text(
                                            addCommas(value.subtotal));
                                    });

                                    $('#displaytotal').text(addCommas(sum));

                                    show_toastr('Success', data.success, 'success')
                                }
                            },
                            error: function(data) {
                                data = data.responseJSON;
                                show_toastr('{{ __('Error') }}', data.error, 'error');
                            }
                        });
                    }
                });

                $(document).on('click', '.btn-clear-cart', function(e) {
                    e.preventDefault();

                    if (confirm('{{ __('Remove all items from cart?') }}')) {

                        $.ajax({
                            url: $(this).data('url'),
                            data: {
                                session_key: session_key
                            },
                            success: function(data) {
                                location.reload();
                            },
                            error: function(data) {
                                data = data.responseJSON;
                                show_toastr('{{ __('Error') }}', data.error, 'error');
                            }
                        });
                    }
                });


                $(document).on('click', '.category-select', function(e) {
                    var cat = $(this).data('cat-id');
                    var white = 'text-white';
                    var dark = 'text-dark';
                    $('.category-select').parent().removeClass('cat-active');
                    $('.category-select').find('.card-title').removeClass('text-white').addClass('text-dark');
                    $('.category-select').find('.card-title').parent().removeClass('text-white').addClass(
                        'text-dark');
                    $(this).find('.card-title').removeClass('text-dark').addClass('text-white');
                    $(this).find('.card-title').parent().removeClass('text-dark').addClass('text-white');
                    $(this).parent().addClass('cat-active');
                    var url = '{{ route('search.products') }}'
                    var warehouse_id = $('#branch_id').val(); //branches


                    searchProducts(url, '', cat);
                });

                $(document).on('click', '.category-select', function(e) {
                    var cat = $(this).data('cat-id');
                    var white = 'text-white';
                    var dark = 'text-dark';
                    $('.category-select').parent().removeClass('cat-active');
                    $('.category-select').find('.card-title').removeClass('text-white').addClass('text-dark');
                    $('.category-select').find('.card-title').parent().removeClass('text-white').addClass(
                        'text-dark');
                    $(this).find('.card-title').removeClass('text-dark').addClass('text-white');
                    $(this).find('.card-title').parent().removeClass('text-dark').addClass('text-white');
                    $(this).parent().addClass('cat-active');
                    var url = '{{ route('search.products') }}'
                    var warehouse_id = $('#branch_id').val(); //branches


                    searchProductsSku(url, '', cat);
                });


            });


            $(document).on('click', '.btn-done-payment', function(e) {
                e.preventDefault();

                var ele = $(this);

                $.ajax({
                    url: $("#sales_store").val() + "/sales",
                    method: 'POST',
                    data: {
                        vc_name: $('#vc_name_hidden').val(),
                        branch_id: $('#branch_id').val(),
                        cash_register_id: $('#cash_register_id').val(),
                    },
                    beforeSend: function() {
                        ele.remove();
                    },
                    success: function(data) {
                        if (data.code == 200) {
                            show_toastr('Success', data.success, 'success')
                        }
                    },
                    error: function(data) {
                        data = data.responseJSON;
                        show_toastr('{{ __('Error') }}', data.error, 'error');
                    }
                });
            });

            $(document).on('click', '#reload_page', function(e) {
                e.preventDefault();

                var ele = $(this);
                setTimeout(function() {
                    window.location.reload();
                }, 1000);
            }, );


            $.ajax({
                url: '{{ route('user.type') }}',
                dataType: 'json',
                success: function(data) {
                    if (data) {
                        if ((data[0].isOwner == true) && (data[0].isUser == false)) {
                            $.ajax({
                                url: '{{ route('get.branches') }}',
                                dataType: 'json',
                                success: function(data) {

                                    if (data.length == 0) {
                                        $('#branchModal .branch-warning').show();
                                    } else {

                                        $('#branchModal ').modal('show');
                                        $.each(data, function(key, value) {
                                            $('#branch_id')
                                                .append($("<option></option>")
                                                    .attr("value", value.id)
                                                    .text(value.name));
                                        });

                                    }

                                    if ($('[data-toggle="select"]').length > 0) {
                                        $("select option[value='']").prop('disabled', !$(
                                            "select option[value='']").prop(
                                            'disabled'));
                                        $('[data-toggle="select"]').select2({});
                                    }
                                    $('#branchModal').modal({
                                        backdrop: 'static',
                                        keyboard: false
                                    })
                                },
                                error: function(data) {
                                    data = data.responseJSON;
                                    show_toastr('{{ __('Error') }}', data.error,
                                        'error');
                                }
                            });
                        } else if (data[0].isUser == true) {

                            $('#display-branch').text(data[0].branchname);
                            $('#display-cash-register').text(data[0].cashregistername);

                            $('#branch_id')
                                .append($("<option></option>")
                                    .attr("value", data[0].branch_id)
                                    .text(data[0].branchname));
                            $('#cash_register_id')
                                .append($("<option></option>")
                                    .attr("value", data[0].cash_register_id)
                                    .text(data[0].cashregistername));
                            $('#branch_id').val(data[0].branch_id);
                            $('#cash_register_id').val(data[0].cash_register_id);
                            $('#display-bnc').removeClass('d-none');
                            $('#display-bnc').show();
                        }
                    }
                },
                error: function(data) {
                    data = data.responseJSON;
                    show_toastr('{{ __('Error') }}', data.error, 'error');
                }
            });
            $(document).on('change', '#branch_id', function(e) {
                
                $.ajax({
                    url: '{{ route('get.cash.registers') }}',
                    dataType: 'json',
                    data: {
                        'branch_id': $(this).val()
                    },
                    success: function(data) {
                        $('#cash_register_id').find('option').not(':first').remove();
                        $.each(data, function(key, value) {
                            $('#cash_register_id')
                                .append($("<option></option>")
                                    .attr("value", value.id)
                                    .text(value.name));
                        });
                    },
                    error: function(data) {
                        data = data.responseJSON;
                        show_toastr('{{ __('Error') }}', data.error, 'error');
                    }
                });
            });

            $(document).on('change', '#cash_register_id', function(e) {
                if ($(this).val() != '') {
                    $('#display-branch').text($('#branch_id option:selected').text());
                    $('#display-cash-register').text($('#cash_register_id option:selected').text());
                    $('#display-bnc').removeClass('d-none');
                    $('#display-bnc').show();
                    $('#branchModal').modal('toggle');
                    var cat = $('.cat-active').children().data('cat-id');
                    searchProducts(url, '', cat);
                }
            });

            $(document).on('change', '#cash_register_id', function(e) {
                if ($(this).val() != '') {
                    $('#display-branch').text($('#branch_id option:selected').text());
                    $('#display-cash-register').text($('#cash_register_id option:selected').text());
                    $('#display-bnc').removeClass('d-none');
                    $('#display-bnc').show();
                    $('#branchModal').modal('toggle');
                    var cat = $('.cat-active').children().data('cat-id');
                    searchProductsSku(url, '', cat);
                }
            });


            $("#searchcustomers").autocomplete({
                    minLength: 0,
                    source: function(request, response) {
                        $.getJSON("{{ route('search.customers') }}", {
                            search: request.term
                        }, response);
                    },
                    search: function() {
                        var term = this.value;
                        if (term.length == 0) {
                            $("#vc_name_hidden").val('');
                        }
                        if (term.length < 2) {
                            return false;
                        }
                    },
                    focus: function(event, ui) {
                        $("#searchcustomers, #vc_name_hidden").val(ui.item.label);
                        return false;
                    },
                    select: function(event, ui) {
                        $("#searchcustomers, #vc_name_hidden").val(ui.item.label);
                        return false;
                    }
                })
                .autocomplete("instance")._renderItem = function(ul, item) {

                    return $("<li>")
                        .append("<div>" + item.label + "<br>" + item.email + "</div>")
                        .appendTo(ul);
                };
        </script>


        <script>
            var site_currency_symbol_position = '{{ \App\Models\Utility::getValByName('site_currency_symbol_position') }}';
            var site_currency_symbol = '{{ \App\Models\Utility::getValByName('site_currency_symbol') }}';
        </script>
        @endpush
    @endsection

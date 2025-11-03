{{ Form::model($product, ['route' => ['products.update', $product->id], 'method' => 'PUT','class'=>'needs-validation','novalidate', 'enctype' => 'multipart/form-data']) }}
<div class="modal-body">
    <div class="row">

        @if(Utility::get_plan_id()=="on")
        <div class="col-md-12">
            <a href="#" class="btn btn-primary btn-sm float-end" data-size="md" data-ajax-popup-over="true" data-url="{{ route('generate',['product']) }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Generate Product Name & Description') }}" data-title="{{ __('Generate Product Details') }}">
                <i class="fas fa-robot"></i> {{ __('Generate With AI')}}
            </a>
        </div>
        @endif
        <div class="form-group col-md-12">
            {{ Form::label('name', __('Product Name'), ['class' => 'col-form-label']) }}<x-required></x-required>
            {{ Form::text('name', null, ['class' => 'form-control', 'placeholder' => __('Enter New Product Name'), 'required' => '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('description', __('Description'), ['class' => 'col-form-label']) }}<x-required></x-required>
            {!! Form::textarea('description', null, ['class' => 'form-control', 'placeholder' => __('Enter Product Description'), 'rows' => 3, 'style' => 'resize: none']) !!}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('category_id', __('Category'), ['class' => 'col-form-label']) }}<x-required></x-required>
            <div class="input-group">
                {{ Form::select('category_id', $categories, null, ['class' => 'form-control', 'data-toggle' => 'select','required'=>'required']) }}
            </div>
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('brand_id', __('Brand'), ['class' => 'col-form-label']) }}<x-required></x-required>
            <div class="input-group">
                {{ Form::select('brand_id', $brands, null, ['class' => 'form-control', 'data-toggle' => 'select','required'=>'required']) }}
            </div>
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('tax_id', __('Tax'), ['class' => 'col-form-label']) }}<x-required></x-required>
            <div class="input-group">
                {{ Form::select('tax_id', $taxes, null, ['class' => 'form-control', 'data-toggle' => 'select','required'=>'required']) }}
            </div>
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('unit_id', __('Unit'), ['class' => 'col-form-label']) }}<x-required></x-required>
            <div class="input-group">
                {{ Form::select('unit_id', $units, null, ['class' => 'form-control', 'data-toggle' => 'select','required'=>'required']) }}
            </div>
        </div>

        <div class="mb-4 col-md-6">
            <div class="choose-files mt-3">
                <label for="image">
                    <div class=" bg-primary edit-product-image"> <i
                            class="ti ti-upload px-1"></i>{{ __('Choose file here') }}
                    </div>
                    <input type="file" class="form-control file-validate file d-none" name="image" id="image"
                        data-filename="edit-product-image" accept="image/*">
                        <strong class="text-danger"> <span class="text-danger file-error"></span></strong><br>
                </label>
            </div>
        </div>

        <div class="col-md-6 my-auto">
            {{ Form::hidden('imgstatus', 0) }}
            <div class="form-group" id="product-image">

                <a href="{{ \App\Models\Utility::get_file($product->image) }}" target="_blank">
             <img src="{{\App\Models\Utility::get_file($product->image) }}" class="profile-image rounded-circle-product"
                    onerror="this.onerror=null;this.src='{{ asset(Storage::url('logo/placeholder.png')) }}';">
                </a>
                <button type="button" class="action-btn bg-danger btn-xs ms-3 mt-2 product-img-btn">
                    <i class="ti ti-trash text-white btn-xs mb-1"></i>
                </button>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="form-group col-md-4">
            {{ Form::label('purchase_price', __('Purchase price') . ' (' . Auth::user()->currencySymbol() . ')', ['class' => 'col-form-label']) }}<x-required></x-required>
            {{ Form::number('purchase_price', null, ['class' => 'form-control','required'=>'required', 'placeholder' => __('Enter New Purchase Price'), 'step' => '0.01']) }}
        </div>
        <div class="form-group col-md-4">
            {{ Form::label('sale_price', __('Selling price') . ' (' . Auth::user()->currencySymbol() . ')', ['class' => 'col-form-label']) }}<x-required></x-required>
            {{ Form::number('sale_price', null, ['class' => 'form-control', 'placeholder' => __('Enter New Selling Price'), 'step' => '0.01']) }}
        </div>
        <div class="form-group col-md-4">
            {{ Form::label('sku', __('SKU'), ['class' => 'col-form-label']) }}<x-required></x-required>
            {{ Form::text('sku', null, ['class' => 'form-control','required'=>'required', 'placeholder' => __('Enter New SKU Code')]) }}
        </div>
    </div>
</div>


<div class="modal-footer">
    <button type="button" class="btn btn-secondary btn-light" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
    <input class="btn btn-primary" type="submit" value="{{ __('Update') }}">
</div>
{{ Form::close() }}

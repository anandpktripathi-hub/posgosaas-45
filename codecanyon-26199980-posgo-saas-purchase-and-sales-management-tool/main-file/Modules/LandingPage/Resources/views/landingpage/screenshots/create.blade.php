{{ Form::open(array('route' => 'screenshots_store', 'method'=>'post','class'=>'needs-validation','novalidate', 'enctype' => "multipart/form-data")) }}
    <div class="modal-body">
        @csrf
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    {{ Form::label('Heading', __('Heading'), ['class' => 'form-label']) }}<x-required></x-required>
                    {{ Form::text('screenshots_heading',null, ['class' => 'form-control ', 'required'=>'required','placeholder' => __('Enter Heading')]) }}
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    {{ Form::label('screenshots', __('Screenshots'), ['class' => 'form-label']) }}<x-required></x-required>
                    <input type="file" name="screenshots" class="form-control file-validate" required="required">
                </div>
                <strong><span class="text-danger file-error"></span></strong>
            </div>

        </div>
    </div>
    <div class="modal-footer">
        <input type="button" value="{{__('Cancel')}}" class="btn  btn-light" data-bs-dismiss="modal">
        <input type="submit" value="{{__('Create')}}" class="btn  btn-primary">
    </div>
{{ Form::close() }}


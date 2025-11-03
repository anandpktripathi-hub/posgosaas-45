{{ Form::open(array('route' => 'feature_store', 'method'=>'post','class'=>'needs-validation','novalidate', 'enctype' => "multipart/form-data")) }}
    <div class="modal-body">
        @csrf
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    {{ Form::label('Heading', __('Heading'), ['class' => 'form-label']) }}<x-required></x-required>
                    {{ Form::text('feature_heading',null, ['class' => 'form-control ','required'=>'required', 'placeholder' => __('Enter Heading')]) }}
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    {{ Form::label('Description', __('Description'), ['class' => 'form-label']) }}
                    {{ Form::textarea('feature_description', null, ['class' => 'form-control summernote', 'placeholder' => __('Enter Description'), 'id'=>'mytextarea']) }}
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    {{ Form::label('Logo', __('Logo'), ['class' => 'form-label']) }}<x-required></x-required>
                    <input type="file" name="feature_logo" class="form-control file-validate">
                    <strong class="text-danger"> <span class="text-danger file-error"></span></strong>
                </div>
            </div>

        </div>
    </div>
    <div class="modal-footer">
        <input type="button" value="{{__('Cancel')}}" class="btn  btn-light" data-bs-dismiss="modal">
        <input type="submit" value="{{__('Create')}}" class="btn  btn-primary">
    </div>
{{ Form::close() }}

{{-- <script>
    tinymce.init({
      selector: '#mytextarea',
      menubar: '',
    });
</script> --}}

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

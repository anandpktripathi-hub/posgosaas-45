{{ Form::open(array('method'=>'post', 'enctype' => "multipart/form-data",'id'=>'upload_form')) }}
<div class="modal-body">
    <div class="row">
        <div class="col-md-12 mb-6">
            <label for="file" class="form-label">Download sample vendor CSV file</label>
            <a href="{{ asset(Storage::url('uploads/sample')) . '/sample-vendor.csv' }}"
                class="btn btn-sm btn-primary ">
                <i class="ti ti-download"></i> {{ __('Download') }}
            </a>
        </div>
        <div class="choose-files mt-3">
            <label for="file">
                <div class=" bg-primary "> <i
                        class="ti ti-upload px-1"></i>{{ __('Choose file here') }}
                </div>
                <input type="file" class="form-control file"
                    name="file" id="file"
                    data-filename="file">
            </label>
            <p class="upload_file"></p>
            <input type="hidden" class="form-control" name="table" id="table" value="vendors">
        </div>

        <div class="modal-footer">
            <input type="button" value="Cancel" class="btn btn-light" data-bs-dismiss="modal">
            <input type="submit" value="{{ __('Upload') }}" class="btn btn-primary">

            <a href="" data-url="" data-ajax-popup-over="true" title="{{ __('Create') }}" data-size="xl"
                data-title="{{ __('Import vendors CSV Data') }}" class="d-none import_modal_show"></a>
        </div>
    </div>
</div>
{{ Form::close() }}

<script>
    $('#upload_form').on('submit', function(event) {
        event.preventDefault();
        let data = new FormData(this);
        data.append('_token', "{{ csrf_token() }}");
        let table = $("#table").val();
        $.ajax({
            url: "{{ route('csv.import') }}",
            method: "POST",
            data: data,
            dataType: 'json',
            contentType: false,
            cache: false,
            processData: false,
            success: function(data) {

                if (data.error != '') {
                    show_toastr('Error', data.error, 'error');
                } else {
                    let url = "{{ route('csv.import.modal') }}";
                    $('#commonModal').modal('hide');
                    $(".import_modal_show").attr("data-url", url + "?&table=" + table + "&status=" +
                        true);
                    $(".import_modal_show").trigger("click");
                    setTimeout(function() {
                        console.log(data.output, data.fields)
                        SetData(data.output, data.fields);
                    }, 700);
                }
            }
        });
    });
</script>

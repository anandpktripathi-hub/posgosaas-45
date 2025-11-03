{{ Form::model($event, ['route' => ['calendars.update', $event->id], 'method' => 'PUT','class'=>'needs-validation','novalidate']) }}
<div class="modal-body">
    <div class="row">
        @if(Utility::get_plan_id()=="on")
        <div class="col-md-12">
            <a href="#" class="btn btn-primary btn-sm float-end" data-size="md" data-ajax-popup-over="true" data-url="{{ route('generate',['calendars']) }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Generate Event Title & Description') }}" data-title="{{ __('Generate Content With Ai') }}">
                <i class="fas fa-robot"></i> {{ __('Generate With AI')}}
            </a>
        </div>
        @endif
        <div class="form-group">
            {{ Form::label('title', __('Event Title'), ['class' => 'col-form-label']) }}<x-required></x-required>
            {{ Form::text('title', null, ['class' => 'form-control', 'required'=>'required','placeholder' => __('Enter Event Title')]) }}
        </div>
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('start', __('Event start Date'), ['class' => 'col-form-label']) }}<x-required></x-required>
                {{ Form::text('start', null, ['class' => 'form-control d_week','required'=>'required', 'autocomplete' => 'off']) }}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('end', __('Event End Date'), ['class' => 'col-form-label']) }}<x-required></x-required>
                {{ Form::text('end', null, ['class' => 'form-control d_week', 'required'=>'required','autocomplete' => 'off']) }}
            </div>
        </div>
        <div class="form-group">
            {{ Form::label('className', __('Event Select Color'), ['class' => 'col-form-label d-block mb-3']) }}
            <div class=" btn-group-toggle btn-group-colors event-tag" data-toggle="buttons">

                <label class="btn bg-info p-3 {{ $event->className == 'event-info' ? 'custom_color_radio_button active': '' }} ">
                    <input type="radio" name="className" checked class="d-none" value="event-info" {{ $event->className == 'event-info' ? 'checked' : '' }} onclick="selectColor('info', this)">
                </label>

                <label class="btn bg-warning p-3 {{ $event->className == 'event-warning' ? 'custom_color_radio_button active' : '' }}">
                    <input type="radio" class="d-none" name="className" value="event-warning" {{ $event->className == 'event-warning' ? 'checked' : '' }} onclick="selectColor('warning', this)">
                </label>

                <label class="btn bg-danger p-3 {{ $event->className == 'event-danger' ? 'custom_color_radio_button active' : '' }}">
                    <input type="radio" name="className" class="d-none" value="event-danger" {{ $event->className == 'event-danger' ? 'checked' : '' }} onclick="selectColor('danger', this)">
                </label>

                <label class="btn bg-success p-3 {{ $event->className == 'event-success' ? 'custom_color_radio_button active' : '' }}">
                    <input type="radio" class="d-none" name="className" value="event-success" {{ $event->className == 'event-success' ? 'checked' : '' }} onclick="selectColor('success', this)">
                </label>

                <label class="btn p-3 {{ $event->className == 'event-primary' ? 'custom_color_radio_button active' : '' }}" style="background-color: #51459d !important">
                    <input type="radio" class="d-none" name="className" value="event-primary" {{ $event->className == 'event-primary' ? 'checked' : '' }} onclick="selectColor('primary', this)">
                </label>

            </div>
        </div>
        <div class="form-group">
            {{ Form::label('description', __('Event Description'), ['class' => 'col-form-label']) }}
            {{ Form::textarea('description', null, ['class' => 'form-control', 'rows' => '5', 'placeholder' => __('Enter Event Description')]) }}
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn  btn-light" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
    <input type="submit" value="{{ __('Update') }}" class="btn  btn-primary">

</div>
{{ Form::close() }}


<script>
    function selectColor(color, element) {
     // Remove the border from all labels in the group
     const labels = document.querySelectorAll('.btn-group-colors label');
     labels.forEach(label => {
         label.classList.remove('custom_color_radio_button');
         label.classList.remove('active');
     });

     // Add the border to the selected label
     const selectedLabel = element.closest('label');
     selectedLabel.classList.add('custom_color_radio_button');
     selectedLabel.classList.add('active');
 }
 </script>

@push('scripts')
<script>
    if ($(".datepicker").length) {
        $('.datepicker').daterangepicker({
            singleDatePicker: true,
            format: 'yyyy-mm-dd',
            locale: date_picker_locale,
        });
    }
</script>
@endpush

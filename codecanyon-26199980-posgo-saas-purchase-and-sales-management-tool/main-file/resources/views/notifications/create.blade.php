{{ Form::open(['url' => 'notifications','class'=>'needs-validation','novalidate']) }}
<div class="modal-body">
    <div class="row">
        @if (Utility::get_plan_id() == 'on')
            <div class="col-md-12">
                <a href="#" class="btn btn-primary btn-sm float-end" data-size="md" data-ajax-popup-over="true"
                    data-url="{{ route('generate', ['notifications']) }}" data-bs-toggle="tooltip" data-bs-placement="top"
                    title="{{ __('Generate Notification Description') }}"
                    data-title="{{ __('Generate Notification Description') }}">
                    <i class="fas fa-robot"></i> {{ __('Generate With AI') }}
                </a>
            </div>
        @endif

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('from', __('From'), ['class' => 'col-form-label']) }}<x-required></x-required>
                {{ Form::text('from', date('Y-m-d'), ['class' => 'form-control', 'id' => 'from', 'placeholder' => __('Select from date'), 'readonly' => '']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('to', __('To'), ['class' => 'col-form-label']) }}<x-required></x-required>
                {{ Form::text('to', date('Y-m-d'), ['class' => 'form-control', 'id' => 'to', 'placeholder' => __('Select to date'), 'readonly' => '']) }}
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                {{ Form::label('color', __('Notification Color'), ['class' => 'd-block col-form-label']) }}
                <div class="btn-group-toggle btn-group-colors event-tag mb-0" data-toggle="buttons">
                    <label class="btn bg-info p-3 active custom_color_radio_button">
                        <input type="radio" name="color" checked value="info" autocomplete="off" class="d-none" onclick="selectColor('info', this)">
                    </label>
                    <label class="btn bg-warning p-3">
                        <input type="radio" name="color" value="warning" autocomplete="off" class="d-none" onclick="selectColor('warning', this)">
                    </label>
                    <label class="btn bg-danger p-3">
                        <input type="radio" name="color" value="danger" autocomplete="off" class="d-none" onclick="selectColor('danger', this)">
                    </label>
                    <label class="btn bg-primary p-3">
                        <input type="radio" name="color" value="primary" autocomplete="off" class="d-none" onclick="selectColor('primary', this)">
                    </label>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                {{ Form::label('description', __('Description'), ['class' => 'col-form-label']) }}<x-required></x-required>
                {{ Form::textarea('description', null, ['class' => 'form-control', 'id' => 'description', 'placeholder' => __('Enter Description'), 'rows' => 3, 'style' => 'resize: none', 'required' => 'required']) }}
            </div>
        </div>
    </div>
</div>

<div class="modal-footer">
    <button type="button" class="btn btn-secondary btn-light" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
    <input class="btn btn-primary" type="submit" value="{{ __('Create') }}">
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

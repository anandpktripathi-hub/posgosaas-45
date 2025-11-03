{{ Form::model($notification, ['route' => ['notifications.update', $notification->id], 'method' => 'PUT','class'=>'needs-validation','novalidate']) }}
<div class="modal-body">
    <div class="row">
        @if(Utility::get_plan_id()=="on")
        <div class="col-md-12">
            <a href="#" class="btn btn-primary btn-sm float-end" data-size="md" data-ajax-popup-over="true" data-url="{{ route('generate',['notifications']) }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Generate Notification Description') }}" data-title="{{ __('Generate Notification Description') }}">
                <i class="fas fa-robot"></i> {{ __('Generate With AI')}}
            </a>
        </div>
        @endif

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('from', __('From'), ['class' => 'col-form-label']) }}<x-required></x-required>
                {{ Form::text('from', null, ['class' => 'form-control', 'id' => 'from', 'placeholder' => __('Select from date')]) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('to', __('To'), ['class' => 'col-form-label']) }}<x-required></x-required>
                {{ Form::text('to', null, ['class' => 'form-control', 'id' => 'to', 'placeholder' => __('Select to date')]) }}
            </div>
        </div>
        <div class="col-md-12">


            <div class="form-group">
                {{ Form::label('color', __('Notification Color'), ['class' => 'd-block col-form-label']) }}
                <div class=" btn-group-toggle btn-group-colors event-tag mb-0" data-toggle="buttons">
                    <label class="btn bg-info p-3 {{ $notification->color == 'info' ? 'custom_color_radio_button active' :'' }}">
                        <input type="radio" name="color" checked value="info" autocomplete="off" {{ $notification->color == 'info' ? 'checked' :'' }} class="d-none" onclick="selectColor('info', this)">
                    </label>

                    <label class="btn bg-warning  p-3 {{ $notification->color == 'warning' ? 'custom_color_radio_button active' :'' }}">
                        <input type="radio" name="color" value="warning" {{ $notification->color == 'warning' ? 'checked' :'' }} autocomplete="off" class="d-none" onclick="selectColor('warning', this)">
                    </label>

                    <label class="btn bg-danger  p-3  {{ $notification->color == 'danger' ? 'custom_color_radio_button active' :'' }}">
                        <input type="radio" name="color" value="danger" autocomplete="off" {{ $notification->color == 'danger' ? 'checked' :'' }} class="d-none" onclick="selectColor('danger', this)">
                    </label>

                    <label class="btn bg-primary  p-3 {{ $notification->color == 'primary' ? 'custom_color_radio_button active' :'' }}">
                        <input type="radio" name="color" value="primary" {{ $notification->color == 'primary' ? 'checked' :'' }} autocomplete="off" class="d-none" onclick="selectColor('primary', this)">
                    </label>
                </div>
            </div>

        </div>
        <div class="col-md-12">
            <div class="form-group">
                {{ Form::label('description', __('Description'), ['class' => 'col-form-label']) }}<x-required></x-required>
                {{ Form::textarea('description', null, ['class' => 'form-control', 'id' => 'description','required'=>'required', 'placeholder' => __('Enter Description'), 'rows' => 3, 'style' => 'resize: none']) }}
            </div>
        </div>
    </div>
</div>

<div class="modal-footer">
    <button type="button" class="btn btn-secondary btn-light" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
    <input class="btn btn-primary" type="submit" value="{{ __('Update') }}">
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

@extends('layouts.app_aircraft_maintenance')

@section('styles')
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <style type="text/css">
        .select-control {
            height: 36px !important;
        }

        .mt-0 {
            margin-top: 0px !important;
        }

        .red {
            color: red;
        }

        .hidden {
            visibility: hidden;
            display: none;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    @if (isset($data))
                        {!! Form::model($data, [
                            'url' => route('aircraft_maintenance.update_amo', $data->id),
                            'class' => 'form form-need-loading',
                            'enctype' => 'multipart/form-data',
                        ]) !!}
                        {{ method_field('PATCH') }}
                    @else
                        {!! Form::open([
                            'url' => route('aircraft_maintenance.store'),
                            'class' => 'form form-need-loading',
                            'enctype' => 'multipart/form-data',
                        ]) !!}
                    @endif
                    <div class="card-header card-header-primary">
                        <h4 class="card-title">AIRCRAFT MAINTENANCE ACTIVITY</h4>
                        <p class="card-category">Sila Penuhkan Ruangan Dibawah</p>
                    </div>
                    <form>
                        <div class="card-body">
                            <div class="row pr-5 mt-5 set-relative">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="pesawat_id" class="title">Aircraft<span class="red">*</span></label>
                                        <select id="pesawat_id" name="pesawat_id" class="form-control serialize-input" disabled>
                                            @foreach ($pesawats as $pesawat)
                                                <option value="{{ $pesawat['Id'] }}"
                                                    {{ isset($data->pesawat_id) ? ($data->pesawat_id == $pesawat['Id'] ? 'selected="selected"' : '') : '' }}>
                                                    {{ $pesawat['Name'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="work_order" class="title">Work Order No.</label>
                                        <input type="text" id="work_order" class="form-control" name="work_order" disabled
                                            value="{{ $data->work_order ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="man_hours" class="title">Man Hours</label>
                                        <input type="text" id="man_hours" class="form-control" name="man_hours"
                                            value="{{ $data->man_hours ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="title" for="current_hours_hour">Current</label>
                                                <input type="number" name="current_hours_hour" class="form-control serialize-input"
                                                    id="current_hours_hour" min="0" max="10000" maxlength="5" placeholder="Hours"
                                                    oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                                                    value="{{ isset($data->current_hours_hour) ? $data->current_hours_hour : '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="title" for="current_hours_min">&nbsp;</label>
                                                <input type="number" name="current_hours_min" class="form-control serialize-input"
                                                    id="current_hours_min" min="0" max="59" maxlength="2" placeholder="Minutes"
                                                    oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                                                    value="{{ isset($data->current_hours_min) ? $data->current_hours_min : '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="extra" class="row pr-5 mt-5 set-relative hidden">
                                <div class="col-md-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="title" for="engine1_hour">Engine No.1</label>
                                                <input type="number" name="engine1_hour" class="form-control serialize-input"
                                                    id="engine1_hour" min="0" max="10000" maxlength="5" placeholder="Hours"
                                                    oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                                                    value="{{ isset($data->engine1_hour) ? $data->engine1_hour : '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="title" for="engine1_min">&nbsp;</label>
                                                <input type="number" name="engine1_min" class="form-control serialize-input"
                                                    id="engine1_min" min="0" max="59" maxlength="2" placeholder="Minutes"
                                                    oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                                                    value="{{ isset($data->engine1_min) ? $data->engine1_min : '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="title" for="engine2_hour">Engine No.2</label>
                                                <input type="number" name="engine2_hour" class="form-control serialize-input"
                                                    id="engine2_hour" min="0" max="10000" maxlength="5" placeholder="Hours"
                                                    oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                                                    value="{{ isset($data->engine2_hour) ? $data->engine2_hour : '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="title" for="engine2_min">&nbsp;</label>
                                                <input type="number" name="engine2_min" class="form-control serialize-input"
                                                    id="engine2_min" min="0" max="59" maxlength="2" placeholder="Minutes"
                                                    oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                                                    value="{{ isset($data->engine2_min) ? $data->engine2_min : '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="landing_cycle" class="title">Landing Cycle</label>
                                        <input type="text" id="landing_cycle" class="form-control" name="landing_cycle"
                                            value="{{ $data->landing_cycle ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="title" for="apu_hours_hour">APU</label>
                                                <input type="number" name="apu_hours_hour" class="form-control serialize-input"
                                                    id="apu_hours_hour" min="0" max="10000" maxlength="5" placeholder="Hours"
                                                    oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                                                    value="{{ isset($data->apu_hours_hour) ? $data->apu_hours_hour : '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="title" for="apu_hours_min">&nbsp;</label>
                                                <input type="number" name="apu_hours_min" class="form-control serialize-input"
                                                    id="apu_hours_min" min="0" max="59" maxlength="2" placeholder="Minutes"
                                                    oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                                                    value="{{ isset($data->apu_hours_min) ? $data->apu_hours_min : '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row pr-5 mt-5 set-relative">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="work_type" class="title">Work Type</label>
                                        <select id="work_type" name="work_type" class="form-control serialize-input" disabled>
                                            <option value="0"
                                                {{ isset($data->work_type) ? ($data->work_type == 0 ? 'selected="selected"' : '') : '' }}>
                                                Modification
                                            </option>
                                            <option value="1"
                                                {{ isset($data->work_type) ? ($data->work_type == 1 ? 'selected="selected"' : '') : '' }}>
                                                Unscheduled Maintenance Check (UMC)
                                            </option>
                                            <option value="2"
                                                {{ isset($data->work_type) ? ($data->work_type == 2 ? 'selected="selected"' : '') : '' }}>
                                                Scheduled Maintenance Inspection (SMI)
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="status" class="title">Status</label>
                                        <select id="status" name="status" class="form-control serialize-input" disabled>
                                            <option value="0"
                                                {{ isset($data->status) ? ($data->status == 0 ? 'selected="selected"' : '') : '' }}>
                                                Completed
                                            </option>
                                            <option value="1"
                                                {{ isset($data->status) ? ($data->status == 1 ? 'selected="selected"' : '') : 'selected="selected' }}>
                                                In-Progress
                                            </option>
                                            <option value="2"
                                                {{ isset($data->status) ? ($data->status == 2 ? 'selected="selected"' : '') : '' }}>
                                                Pending
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row smi_type mt-5">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="smi_type" class="title">SMI Type</label>
                                        <select id="smi_type" name="smi_type" class="form-control serialize-input" disabled>
                                            <option value="0"
                                                {{ isset($data->smi_type) ? ($data->smi_type == 0 ? 'selected="selected"' : '') : 'selected="selected' }}>
                                                Hours
                                            </option>
                                            <option value="1"
                                                {{ isset($data->smi_type) ? ($data->smi_type == 1 ? 'selected="selected"' : '') : '' }}>
                                                Calendar
                                            </option>
                                            <option value="2"
                                                {{ isset($data->smi_type) ? ($data->smi_type == 2 ? 'selected="selected"' : '') : '' }}>
                                                Others
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <label for="scheduler_container" class="title schedule mt-5">Scheduled Maintenance Inspection (SMI)</label>
                            <div class="row pr-5 set-relative schedule" id="scheduler_container">
                            </div>
                            <label for="calendar_container" class="title schedule_calendar mt-5">Scheduled Maintenance Inspection (SMI)</label>
                            <div class="row pr-5 set-relative schedule_calendar" id="calendar_container">
                            </div>
                            <div class="row set-relative schedule_other mt-5">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="title" for="others">Scheduled Maintenance Inspection (SMI)</label>
                                        {!! Form::textarea('others', null, [
                                            'class' => 'form-control serialize-input',
                                            'rows' => 3,
                                            'id' => 'others',
                                            'disabled'
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="row pr-5 mt-5 set-relative">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="title" for="description">Description</label>
                                        {!! Form::textarea('description', null, [
                                            'class' => 'form-control serialize-input',
                                            'rows' => 3,
                                            'id' => 'description',
                                            'disabled'
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="row pr-5 mt-5 set-relative">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="title" for="date_in">Date In</label>
                                        <input type="text" name="date_in" class="form-control serialize-input"
                                            id="date_in" required="required"
                                            value="{{ isset($data->date_in) ? \Carbon\Carbon::parse($data->date_in)->format('d-m-Y H:m') : '' }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="title" for="date_estimate">Date Estimated</label>
                                        <input type="text" name="date_estimate" class="form-control serialize-input"
                                            id="date_estimate"
                                            {{ isset($data->date_estimate[0]) ? 'disabled' : 'required="required"' }}
                                            value="{{ isset($data->date_estimate[0]) ? \Carbon\Carbon::parse($data->date_estimate[0]->date_estimated)->format('d-m-Y H:m') : '' }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="title" for="date_out">Date Out</label>
                                        <input type="text" name="date_out" class="form-control serialize-input"
                                            id="date_out" disabled
                                            value="{{ isset($data->date_out) ? \Carbon\Carbon::parse($data->date_out)->format('d-m-Y H:m') : '' }}">
                                    </div>
                                </div>
                            </div>
                            <div id="date_section">
                            </div>
                            @if(isset($data->status) && $data->status == 2)
                            <div class="row pr-5 mt-5 set-relative">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="title" for="remarks">remarks</label>
                                        {!! Form::textarea('remarks', null, [
                                            'class' => 'form-control serialize-input',
                                            'rows' => 3,
                                            'id' => 'remarks',
                                            'required' => $data->status == 2 ? 'required' : ''
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            @endif
                            <div id="part_section" class="row set-relative mt-5">
                            </div>
                            <div>
                                <button type="button" class="btn btn-primary btn-sm" id="add_part"><i
                                        class="material-icons">add</i> Tambah</button>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="row">
                                <div class="col">
                                    <button type="submit"
                                        class="btn btn-success">{{ isset($data) ? 'Kemaskini' : 'Hantar' }}</button>
                                </div>
                            </div>
                        </div>
                        {{ Form::close() }}
                </div>
            </div>
            <div class="col-md-3">
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/moment/moment.js') }}
    {{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
    {{ Html::script('js/tinymce/js/tinymce/tinymce.min.js') }}
    {{ Html::script('scripts/tinymce.js') }}
    <script>
        let route = {
            addPart: "{{ route('ajax.app.part_add') }}",
            addDate: "{{ route('ajax.app.date_add') }}",
            scheduler: "{{ route('ajax.app.scheduler') }}",
            calendar: "{{ route('ajax.app.calendar') }}",
            partIn: "{{ route('ajax.app.part_in') }}",
            partOut: "{{ route('ajax.app.part_out') }}"
        };
        let ignore_id = [3,6,7];
        let id = {{ $data->id ?? 0 }};
        $(document).ready(function() {

            changeDOM()

            if($('#work_type').val() != 2){
                $('.schedule').hide()
            }

            if (id != 0) {
                addPart(id);
                addDate(id, true)
                scheduler($('#pesawat_id').val());
                calendar($('#pesawat_id').val());
            } else {
                addPart(0);
                scheduler(0);
            }

            $('#date_in').bootstrapMaterialDatePicker({
                format: 'DD-MM-YYYY HH:mm',
            });

            $('#date_out').bootstrapMaterialDatePicker({
                format: 'DD-MM-YYYY HH:mm',
            });

            $('#date_estimate').bootstrapMaterialDatePicker({
                format: 'DD-MM-YYYY HH:mm',
            });


        });

        $('.container-fluid').on('click', '.delete-icon', function() {
            $(this).closest('.set-relative').remove();
        });

        $('#part_section').on('focusout', '.part-in-input', function() {
            let that = $(this).closest('.parent-in');
            let part_in = $(this).closest('.part-in-input').val();

            axios.get(route.partIn + '?part_in=' + part_in)
                .then(function(response) {
                    if(response.data != '') {
                        $(that).find('.part-in-desc').val(response.data.description_in);
                        $(that).find('.part-in-number').val(response.data.part_number_in);
                        $(that).find('.part-in-serial').val(response.data.serial_in);
                        $(that).find('.part-in-quantity').val(response.data.quantity_in);
                    }
                });
        });

        $('#part_section').on('focusout', '.part-out-input', function() {
            let that = $(this).closest('.parent-out');
            let part_out = $(this).closest('.part-out-input').val();

            axios.get(route.partOut + '?part_out=' + part_out)
                .then(function(response) {
                    if(response.data != '') {
                        $(that).find('.part-out-desc').val(response.data.description_out);
                        $(that).find('.part-out-number').val(response.data.part_number_out);
                        $(that).find('.part-out-serial').val(response.data.serial_out);
                        $(that).find('.part-out-quantity').val(response.data.quantity_out);
                    }
                });
        });

        $("#add_part").click(function() {
            addPart(0);
        });

        $('#work_type').on('change', function() {
            changeDOM()
        });

        $('#smi_type').on('change', function() {
            changeDOM()
        });

        //make a generic function
        function changeDOM() {
            if($('#work_type').val() != 2){
                $('.smi_type').hide()
                $('.schedule').hide()
                $('.schedule_calendar').hide()
                $('.schedule_other').hide()
            } else {
                $('.smi_type').show()
                if($('#smi_type').val() == 0){
                    scheduler($('#pesawat_id').val());
                    $('.schedule').show()
                    $('.schedule_calendar').hide()
                    $('.schedule_other').hide()
                }

                if($('#smi_type').val() == 1){
                    calendar($('#pesawat_id').val());
                    $('.schedule').hide()
                    $('.schedule_calendar').show()
                    $('.schedule_other').hide()
                }

                if($('#smi_type').val() == 2){
                    $('.schedule').hide()
                    $('.schedule_calendar').hide()
                    $('.schedule_other').show()
                }
            }
        }

        if(id != 0 && !ignore_id.includes(parseInt(id))){
            $('#extra').removeClass("hidden")
        }

        $("#add_date").click(function() {
            addDate(0);
        });



        $('#pesawat_id').on('change', function() {
            if(this.value == ''){
                scheduler(0)
                calendar(0)
                $('#extra').addClass("hidden")
            } else {
                scheduler(this.value)
                calendar(this.value)
                if(!ignore_id.includes(parseInt(this.value))){
                    $('#extra').removeClass("hidden")
                } else {
                    $('#extra').addClass("hidden")
                }
            }
        });

        function validate(file) {
            var ext = file.split(".");
            ext = ext[ext.length - 1].toLowerCase();
            var arrayExtensions = ["pdf"];

            if (arrayExtensions.lastIndexOf(ext) == -1) {
                alert("Wrong file type.");
                $("#file_rujukan").val("");
            }
        }

        $('#file_rujukan').bind('change', function() {
            if(this.files[0].size > 150000000)
            {
                notifyError('Filesize cannot exceed 150MB');
            }
        });

        function addDate(id, first_load = false) {
            axios.get(route.addDate + '?id=' + id)
                .then(function(response) {
                    $('#date_section').append(response.data);
                    $('#date_estimated').bootstrapMaterialDatePicker({
                        format: 'DD-MM-YYYY HH:mm',
                    });
                    if(!first_load) {
                        $('.add-date').addClass('hidden');
                    }
                });
        }

        function addPart(id) {
            axios.get(route.addPart + '?id=' + id)
                .then(function(response) {
                    $('#part_section').append(response.data);
                });
        }

        function scheduler(pesawat_id) {
            $('#scheduler_container').html('')
            let hmtl = ''
            axios.get(route.scheduler + '?id=' + id + '&pesawat_id=' + pesawat_id)
                .then(function(response) {
                    $('#scheduler_container').append(response.data);
                });
        }

        function calendar(pesawat_id) {
            let hmtl = ''
            axios.get(route.calendar + '?id=' + id + '&pesawat_id=' + pesawat_id)
                .then(function(response) {
                    $('#calendar_container').html('')
                    $('#calendar_container').append(response.data);
                });
        }
    </script>
@endsection

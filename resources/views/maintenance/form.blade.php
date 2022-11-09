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
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    @if (isset($data))
                        {!! Form::model($data, [
                            'url' => route('aircraft_maintenance.update', $data->id),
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
                        <h4 class="card-title">AIRCRAFT MAINTENANCE</h4>
                        <p class="card-category">Sila Penuhkan Ruangan Dibawah</p>
                    </div>
                    <form>
                        <div class="card-body">
                            <div class="row pr-5 mt-5 set-relative">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="pesawat_id" class="title">Aircraft<span class="red">*</span></label>
                                        <select id="pesawat_id" name="pesawat_id" class="form-control serialize-input">
                                            @foreach ($pesawats as $pesawat)
                                                <option value="{{ $pesawat['Id'] }}"
                                                    {{ isset($data->pesawat_id) ? ($data->pesawat_id == $pesawat['Id'] ? 'selected="selected"' : '') : '' }}>
                                                    {{ $pesawat['Name'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="current_hour" class="title">Current Hours</label>
                                        <input type="text" id="s" class="form-control" name="current_hours"
                                            value="{{ $data->current_hours ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="work_order" class="title">Work Order No.</label>
                                        <input type="text" id="work_order" class="form-control" name="work_order"
                                            value="{{ $data->work_order ?? '' }}">
                                    </div>
                                </div>
                            </div>
                            <div class="row pr-5 mt-5 set-relative">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="work_type" class="title">Work Type</label>
                                        <input type="text" id="work_type" class="form-control" name="work_type"
                                            value="{{ $data->work_type ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="schedule_maintenance" class="title">Schedule Maintenance</label>
                                        <input type="text" id="schedule_maintenance" class="form-control"
                                            name="schedule_maintenance" value="{{ $data->schedule_maintenance ?? '' }}">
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
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="row pr-5 mt-5 set-relative">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="title" for="date_in">Date In</label>
                                        <input type="text" name="date_in" class="form-control serialize-input"
                                            id="date_in" required="required"
                                            value="{{ isset($data) ? \Carbon\Carbon::parse($data->date_in)->format('d-m-Y HH:mm') : '' }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="title" for="date_out">Date Out</label>
                                        <input type="text" name="date_out" class="form-control serialize-input"
                                            id="date_out" required="required"
                                            value="{{ isset($data) ? \Carbon\Carbon::parse($data->date_out)->format('d-m-Y HH:mm') : '' }}">
                                    </div>
                                </div>
                            </div>
                            <div id="part_section" class="row set-relative mt-5">
                            </div>
                            <div>
                                <button type="button" class="btn btn-primary btn-sm" id="add_part"><i
                                        class="material-icons">add</i> Tambah</button>
                            </div>
                            <div class="row pr-5 mt-4 set-relative">
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <label>Upload Document (PDF - Maksimun saiz 2MB);</label>
                                        <input name="file_rujukan" id="file_rujukan" type="file" accept="application/pdf"
                                            onChange="validate(this.value)">
                                    </div>
                                    @if (isset($data->doc_path))
                                        <a href="{{ $data->file_path }}" target="_blank">{{ $data->doc_path }}</a>
                                    @endif

                                </div>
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
        };

        let id = {{ $data->id ?? 0 }};
        $(document).ready(function() {

            if (id != 0) {
                addPart(id);
            } else {
                addPart(0);
            }

            $('#date_in').bootstrapMaterialDatePicker({
                format: 'DD-MM-YYYY HH:mm',
            });

            $('#date_out').bootstrapMaterialDatePicker({
                format: 'DD-MM-YYYY HH:mm',
            });
        });

        $('.container-fluid').on('click', '.delete-icon', function() {
            $(this).closest('.set-relative').remove();
        });

        $("#add_part").click(function() {
            addPart(0);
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
            if(this.files[0].size > 2000000)
            {
                notifyError('Filesize cannot exceed 2MB');
            }
        });

        function addPart(id) {
            axios.get(route.addPart + '?id=' + id)
                .then(function(response) {
                    $('#part_section').append(response.data);
                });
        }
    </script>
@endsection

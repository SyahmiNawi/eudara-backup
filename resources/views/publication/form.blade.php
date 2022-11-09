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
                            'url' => route('technical_publication.update', $data->id),
                            'class' => 'form form-need-loading',
                            'enctype' => 'multipart/form-data',
                        ]) !!}
                        {{ method_field('PATCH') }}
                    @else
                        {!! Form::open([
                            'url' => route('technical_publication.store'),
                            'class' => 'form form-need-loading',
                            'enctype' => 'multipart/form-data',
                        ]) !!}
                    @endif
                    <div class="card-header card-header-primary">
                        <h4 class="card-title">TECHNICAL PUBLICATION</h4>
                        <p class="card-category">Sila Penuhkan Ruangan Dibawah</p>
                    </div>
                    <form>
                        <div class="card-body">
                            <div class="row pr-5 mt-5 set-relative">
                                <div class="col-md-6">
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
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name" class="title">Document Name</label>
                                        <input type="text" id="name" class="form-control" name="name"
                                            value="{{ $data->name ?? '' }}">
                                    </div>
                                </div>
                            </div>
                            <div class="row pr-5 mt-5 set-relative">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="description" class="title">Description</label>
                                        <input type="text" id="description" class="form-control" name="description"
                                            value="{{ $data->description ?? '' }}">
                                    </div>
                                </div>
                            </div>
                            <div class="row pr-5 mt-5 set-relative">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="date" class="title">Date Publication</label>
                                        <input type="text" id="date" class="form-control" name="date"
                                            value="{{ $data->date ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="type" class="title">Document Type</label>
                                        <select id="type" name="type" class="form-control serialize-input">
                                            <option value="0"
                                                {{ isset($data->type) ? ($data->type == 0 ? 'selected="selected"' : '') : '' }}>
                                                Maintenance Manual
                                            </option>
                                            <option value="1"
                                                {{ isset($data->type) ? ($data->type == 1 ? 'selected="selected"' : '') : '' }}>
                                                Flight Manual
                                            </option>
                                            <option value="2"
                                                {{ isset($data->type) ? ($data->type == 2 ? 'selected="selected"' : '') : '' }}>
                                                Service Bulletin
                                            </option>
                                            <option value="3"
                                                {{ isset($data->type) ? ($data->type == 3 ? 'selected="selected"' : '') : '' }}>
                                                Airworthiness Directive
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="status" class="title">Document Status</label>
                                        <select id="status" name="status" class="form-control serialize-input">
                                            <option value="0"
                                                {{ isset($data->status) ? ($data->status == 0 ? 'selected="selected"' : '') : '' }}>
                                                Mandatory
                                            </option>
                                            <option value="1"
                                                {{ isset($data->status) ? ($data->status == 1 ? 'selected="selected"' : '') : '' }}>
                                                Optional
                                            </option>
                                            <option value="2"
                                                {{ isset($data->status) ? ($data->status == 2 ? 'selected="selected"' : '') : '' }}>
                                                Not Applicable
                                            </option>
                                        </select>
                                    </div>
                                </div>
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
        $(document).ready(function() {
            $('#date').bootstrapMaterialDatePicker({
                format: 'DD-MM-YYYY',
                time: false
            });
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
                $("#file_rujukan").val("");
            }
        });
    </script>
@endsection

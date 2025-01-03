@extends('layouts.v2.content_maintenance')

@section('styles')
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <style type="text/css">
        .mt-0 {
            margin-top: 0px !important;
        }

        .red {
            color: red;
        }
    </style>
@endsection

@section('page')
    @php
        if (isset($data)) {
            $breadcrumbs = [
                [
                    'name' => 'List',
                    'url' => route('technical_publication.index'),
                    'active' => false,
                ],
                [
                    'name' => 'Detail',
                    'url' => route('technical_publication.show', $data->id),
                    'active' => false,
                ],
                [
                    'name' => 'Form',
                    'url' => '#',
                    'active' => true,
                ],
            ];
        } else {
            $breadcrumbs = [
                [
                    'name' => 'List',
                    'url' => route('technical_publication.index'),
                    'active' => false,
                ],
                [
                    'name' => 'Form',
                    'url' => '#',
                    'active' => true,
                ],
            ];
        }
    @endphp
    @include('layouts.v2.aircraft')
    @include('layouts.v2.page_header', [
        'title' => 'Aircraft Maintenance Activity Form',
        'description' => 'Aircraft Maintenance Activity Sistem',
        'breadcrumbs' => $breadcrumbs,
    ])
    <div class="row">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="card custom-card">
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
                <div class="card-header tw-w-full">
                    <div class="tw-flex tw-w-full tw-justify-between tw-items-center">
                        <div>Form</div>
                        <div>
                            <button type="submit"
                                class="btn btn-primary pull-right">{{ isset($data) ? 'Kemaskini' : 'Hantar' }}</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row pr-5 set-relative">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="pesawat_id" class="form-label">Aircraft<span class="red">*</span></label>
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
                                <label for="name" class="form-label">Document Name</label>
                                <input type="text" id="name" class="form-control" name="name"
                                    value="{{ $data->name ?? '' }}">
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-5 set-relative">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="description" class="form-label">Description</label>
                                <input type="text" id="description" class="form-control" name="description"
                                    value="{{ $data->description ?? '' }}">
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-5 set-relative">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="date" class="form-label">Date Publication</label>
                                <input type="text" id="date" class="form-control" name="date"
                                    value="{{ $data->date ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="type" class="form-label">Document Type</label>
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
                                <label for="status" class="form-label">Document Status</label>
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
                    <div class="pr-5 mt-4 set-relative">
                            <label class="form-label">Upload Document (PDF - Maksimun saiz 2MB);</label><br>
                            <input name="file_rujukan" id="file_rujukan" type="file" accept="application/pdf"
                                onChange="validate(this.value)">

                        @if (isset($data->doc_path))
                            <br>
                            <br>
                            <a href="{{ $data->file_path }}" target="_blank">{{ $data->doc_path }}</a>
                        @endif
                    </div>
            </div>
            {{ Form::close() }}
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

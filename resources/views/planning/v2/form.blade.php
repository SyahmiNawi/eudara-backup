@extends('layouts.v2.content_maintenance')

@section('styles')
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <style type="text/css">
        .mt-0 {
            margin-top: 0px !important;
        }

        .select-control {
            height: 36px !important;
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
                    'name' => 'Aircraft',
                    'url' => route('technical_record.index'),
                    'active' => false,
                ],
                [
                    'name' => 'List',
                    'url' => route('technical_record.pesawat', $data->pesawat_id),
                    'active' => false,
                ],
                [
                    'name' => 'Detail',
                    'url' => route('technical_record.show_record', $data->id),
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
                    'name' => 'Aircraft',
                    'url' => route('technical_record.index'),
                    'active' => false,
                ],
                [
                    'name' => 'List',
                    'url' => route('technical_record.show', $data->id),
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
                        'url' => route('technical_record.update', $data->id),
                        'class' => 'form form-need-loading',
                        'enctype' => 'multipart/form-data',
                    ]) !!}
                    {{ method_field('PATCH') }}
                @else
                    {!! Form::open([
                        'url' => route('technical_record.store'),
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
                        <input type="text" id="pesawat_id" class="form-control" hidden name="pesawat_id"
                                    value="{{ $pesawat_id }}">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="work_order" class="form-label">Work Order No<span class="red">*</span></label>
                                <select id="work_order" name="work_order" class="form-control serialize-input">
                                    @foreach ($work_orders as $work_order)
                                        <option value="{{ $work_order}}"
                                            {{ isset($data->work_order) ? ($data->work_order == $work_order? 'selected="selected"' : '') : '' }}>
                                            {{ $work_order }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name" class="form-label">Document Name</label>
                                <input type="text" id="name" class="form-control" name="name"
                                    value="{{ $data->name ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="work_package" class="form-label">Work Package No</label>
                                <input type="text" id="work_package" class="form-control" name="work_package"
                                    value="{{ $data->work_package ?? '' }}">
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-5 set-relative">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="work_sheet" class="form-label">Work Sheet No</label>
                                <input type="text" id="work_sheet" class="form-control" name="work_sheet"
                                    value="{{ $data->work_sheet ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="part_report" class="form-label">Part Report</label>
                                <input type="text" id="part_report" class="form-control" name="part_report"
                                    value="{{ $data->part_report ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="tools_report" class="form-label">Tool Report</label>
                                <input type="text" id="tools_report" class="form-control" name="tools_report"
                                    value="{{ $data->tools_report ?? '' }}">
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
                    <div class="row pr-5 mt-4 set-relative">
                        <div class="col-md-12">
                            <label>Upload Document (PDF - Maksimun saiz 2MB)</label><br>
                            <div class="input-group">
                                <input name="file_rujukan" id="file_rujukan" type="file" accept="application/pdf"
                                    onChange="validate(this.value)">
                            </div>
                            @if (isset($data->doc_path))
                            <br>
                                <a href="{{ $data->file_path }}" target="_blank">{{ $data->doc_path }}</a>
                            @endif
                        </div>
                    </div>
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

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
                    {!! Form::open([
                        'url' => route('landing.pdf.store'),
                        'class' => 'form form-need-loading',
                        'enctype' => 'multipart/form-data',
                    ]) !!}
                    <div class="card-header card-header-primary">
                        <h4 class="card-title">PDF SHEET</h4>
                        <p class="card-category">Sila Penuhkan Ruangan Dibawah</p>
                    </div>
                    <form>
                        <div class="card-body">
                            <div class="row pr-5 mt-5 set-relative">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="description" class="title">Description</label>
                                        <input type="text" id="description" class="form-control" name="description">
                                    </div>
                                </div>
                            </div>
                            <div class="pr-5 mt-4 set-relative">
                                <label class="title">Upload Document (PDF - Maksimun saiz 2MB);</label><br>
                                <input name="file_rujukan" id="file_rujukan" type="file" accept="application/pdf"
                                    onChange="validate(this.value)">
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="row">
                                <div class="col">
                                    <button type="submit"
                                        class="btn btn-success">Hantar</button>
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

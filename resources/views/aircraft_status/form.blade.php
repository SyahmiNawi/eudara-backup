@extends('layouts.app_aircraft_status')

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
                            'url' => route('aircraft_status.update', $data->id),
                            'class' => 'form form-need-loading',
                            'enctype' => 'multipart/form-data',
                        ]) !!}
                        {{ method_field('PATCH') }}
                    @else
                        {!! Form::open([
                            'url' => route('aircraft_status.store'),
                            'class' => 'form form-need-loading',
                            'enctype' => 'multipart/form-data',
                        ]) !!}
                    @endif
                    <div class="card-header card-header-primary">
                        <h4 class="card-title">AIRCRAFT STATUS</h4>
                        <p class="card-category">Sila Penuhkan Ruangan Dibawah</p>
                    </div>
                    <form>
                        <div class="card-body">
                            <div class="row pr-5 mt-5 set-relative">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="pesawat_id" class="title">Pesawat</label>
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
                                        <label for="status" class="title">Status</label>
                                        <select id="status" name="status" class="form-control serialize-input">
                                            <option value="0"
                                                {{ isset($data->status) ? ($data->status == 0 ? 'selected="selected"' : '') : '' }}>
                                                Serviceable
                                            </option>
                                            <option value="1"
                                                {{ isset($data->status) ? ($data->status == 1 ? 'selected="selected"' : '') : '' }}>
                                                Plan For Maintenance
                                            </option>
                                            <option value="2"
                                                {{ isset($data->status) ? ($data->status == 2 ? 'selected="selected"' : '') : '' }}>
                                                Unserviceable
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row pr-5 mt-4 set-relative">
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
                            <div class="row pr-5 mt-4 set-relative">
                                <div class="col-sm-12 col-md-6">
                                    <div class="form-group label-floating">
                                        <input type="file" name="status_image" id="fileUpload" class="hide">
                                        <label class="control-label">Gambar Kerosakan</label>
                                        <label for="fileUpload">
                                            <img class="image-placeholder"
                                                src="{{ isset($data) ? ($data->url_path != '' && $data->url_path != null ? $data->url_path : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                                width="100%" />
                                        </label>
                                        <span class="material-input"></span>
                                    </div>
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
        function updatePlacholder(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    $('.image-placeholder').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        $("#fileUpload").change(function() {
            updatePlacholder(this);
        });
    </script>
@endsection

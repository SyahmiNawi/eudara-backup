@extends('layouts.app_landing')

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
                            'url' => route('landing.update', $data->id),
                            'class' => 'form form-need-loading',
                            'enctype' => 'multipart/form-data',
                        ]) !!}
                        {{ method_field('PATCH') }}
                    @else
                        {!! Form::open([
                            'url' => route('landing.store'),
                            'class' => 'form form-need-loading',
                            'enctype' => 'multipart/form-data',
                        ]) !!}
                    @endif
                    <div class="card-header card-header-primary">
                        <h4 class="card-title">LANDING POINT</h4>
                        <p class="card-category">Sila Penuhkan Ruangan Dibawah</p>
                    </div>
                    <form>
                        <div class="card-body">
                            <div class="row pr-5 mt-5 set-relative">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="title">Nama Landing Point</label>
                                        <input type="text" class="form-control" placeholder="" name="nama_lp"
                                            value="{{ $data->nama_lp ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="title">Daerah</label>
                                        <input class="form-control" placeholder="" name="daerah"
                                            value="{{ $data->daerah ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="negeri_id" class="title">Negeri</label>
                                        <select id="negeri_id" name="negeri_id" class="form-control serialize-input">
                                            @foreach ($negeris as $negeri)
                                                <option value="{{ $negeri['Id'] }}"
                                                    {{ isset($data->negeri_id) ? ($data->negeri_id == $negeri['Id'] ? 'selected="selected"' : '') : '' }}>
                                                    {{ $negeri['Name'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row pr-5 mt-4 set-relative">

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="title">Latitud</label>
                                        <input type="number" class="form-control" placeholder="" step=".000001" name="latitud"
                                            value="{{ $data->latitud ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="title">Longitud</label>
                                        <input type="number" class="form-control" placeholder="" step=".000001" name="longitud"
                                            value="{{ $data->longitud ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="title">Ketinggian</label>
                                        <input class="form-control" placeholder="" name="ketinggian"
                                            value="{{ $data->ketinggian ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="title">Saiz</label>
                                        <input class="form-control" placeholder="" name="saiz"
                                            value="{{ $data->saiz ?? '' }}">
                                    </div>
                                </div>
                            </div>
                            <div class="row pr-5 mt-4 set-relative">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="condition" class="title">Condition</label>
                                        <select id="condition" name="condition" class="form-control serialize-input">
                                            <option value="0"
                                                {{ isset($data->condition) ? ($data->condition == 0 ? 'selected="selected"' : '') : '' }}>
                                                Good Condition
                                            </option>
                                            <option value="1"
                                                {{ isset($data->condition) ? ($data->condition == 1 ? 'selected="selected"' : '') : '' }}>
                                                Under Maintenance
                                            </option>
                                            <option value="2"
                                                {{ isset($data->condition) ? ($data->condition == 2 ? 'selected="selected"' : '') : '' }}>
                                                Bad Condition
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="category" class="title">Category</label>
                                        <select id="category" name="category" class="form-control serialize-input">
                                            <option value="0"
                                                {{ isset($data->category) ? ($data->category == 0 ? 'selected="selected"' : '') : '' }}>
                                                Extric
                                            </option>
                                            <option value="1"
                                                {{ isset($data->category) ? ($data->category == 1 ? 'selected="selected"' : '') : '' }}>
                                                Open Field
                                            </option>
                                            <option value="2"
                                                {{ isset($data->category) ? ($data->category == 2 ? 'selected="selected"' : '') : '' }}>
                                                Confine Area
                                            </option>
                                            <option value="3"
                                                {{ isset($data->category) ? ($data->category == 2 ? 'selected="selected"' : '') : '' }}>
                                                Hill Top
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="surface" class="title">Surface Type</label>
                                        <select id="surface" name="surface" class="form-control serialize-input">
                                            <option value="0"
                                                {{ isset($data->surface) ? ($data->surface == 0 ? 'selected="selected"' : '') : '' }}>
                                                Tanah keras
                                            </option>
                                            <option value="1"
                                                {{ isset($data->surface) ? ($data->surface == 1 ? 'selected="selected"' : '') : '' }}>
                                                Tanah merah
                                            </option>
                                            <option value="2"
                                                {{ isset($data->surface) ? ($data->surface == 2 ? 'selected="selected"' : '') : '' }}>
                                                Berbatu
                                            </option>
                                            <option value="3"
                                                {{ isset($data->surface) ? ($data->surface == 2 ? 'selected="selected"' : '') : '' }}>
                                                Rumput
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row pr-5 mt-4 set-relative">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="title">Catatan</label>
                                        {!! Form::textarea('catatan', null, [
                                            'class' => 'form-control serialize-input',
                                            'rows' => 3,
                                            'id' => 'catatan',
                                        ]) !!}
                                    </div>
                                </div>
                                <br>
                            </div>
                            <div class="row pr-5 mt-4 set-relative">
                                <div class="col-sm-12 col-md-6">
                                    <div class="form-group label-floating">
                                        <input type="file" name="landing_image" id="fileUpload" class="hide">
                                        <label class="control-label">Gambar</label>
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

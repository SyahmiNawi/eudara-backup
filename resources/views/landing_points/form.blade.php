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
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="title">Daerah</label>
                                        <select id="daerah_id" name="daerah_id" class="form-control serialize-input">

                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row pr-5 mt-4 set-relative">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="title">Ketinggian</label>
                                        <input class="form-control" placeholder="" type="number" name="ketinggian"
                                            value="{{ $data->ketinggian ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="ketinggian_type" class="title">Jenis Ketinggian</label>
                                        <select id="ketinggian_type" name="ketinggian_type" class="form-control serialize-input">
                                            <option value="0"
                                                {{ isset($data->ketinggian_type) ? ($data->ketinggian_type == 0 ? 'selected="selected"' : '') : '' }}>
                                                Feet
                                            </option>
                                            <option value="1"
                                                {{ isset($data->ketinggian_type) ? ($data->ketinggian_type == 1 ? 'selected="selected"' : '') : '' }}>
                                                Meter
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="title">Saiz</label>
                                        <input class="form-control" type="number" placeholder="" name="saiz"
                                            value="{{ $data->saiz ?? '' }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="saiz_type" class="title">Jenis Saiz</label>
                                        <select id="saiz_type" name="saiz_type" class="form-control serialize-input">
                                            <option value="0"
                                                {{ isset($data->ketinggian_type) ? ($data->ketinggian_type == 0 ? 'selected="selected"' : '') : '' }}>
                                                Square Feet
                                            </option>
                                            <option value="1"
                                                {{ isset($data->ketinggian_type) ? ($data->ketinggian_type == 1 ? 'selected="selected"' : '') : '' }}>
                                                Square Meter
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row pr-5 mt-4 set-relative">
                                <div class="col-md-6">
                                    <label style="margin-top : 8px" class="title">Latitude</label>
                                    <div class="input-group" style="margin-top: 0px">
                                        <select class="form-control select-control" name="cardinal_lat" required="required">
                                            <option value="">- Sila Pilih -</option>
                                            <option value="N" {{ isset($data->cardinal_lat) ? $data->cardinal_lat == 'N' ? 'selected="selected"' : '' : '' }}>N</option>
                                            <option value="S" {{ isset($data->cardinal_lat) ? $data->cardinal_lat == 'S' ? 'selected="selected"' : '' : '' }}>S</option>
                                         </select>&nbsp;&nbsp;
                                        <input type="text" name="degree_lat" class="form-control latitude-input" placeholder="degrees" value="{{ $data->degree_lat ?? '' }}" required="required">&deg;&nbsp;&nbsp;
                                        <input type="text" name="minute_lat" class="form-control latitude-input" placeholder="minutes" value="{{ $data->minute_lat ?? '' }}" required="required">'&nbsp;&nbsp;
                                        <input type="text" name="second_lat" class="form-control latitude-input" placeholder="seconds" value="{{ $data->second_lat ?? '' }}" required="required">"&nbsp;&nbsp;
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="margin-top : 8px" class="title">Longitude</label>
                                    <div class="input-group" style="margin-top: 0px">
                                        <select class="form-control select-control" name="cardinal_long" required="required">
                                            <option value="">- Sila Pilih -</option>
                                            <option value="E" {{ isset($data->cardinal_long) ? $data->cardinal_long == 'E' ? 'selected="selected"' : '' : '' }}>E</option>
                                            <option value="W" {{ isset($data->cardinal_long) ? $data->cardinal_long == 'W' ? 'selected="selected"' : '' : '' }}>W</option>
                                         </select>&nbsp;&nbsp;
                                        <input type="text" class="form-control" name="degree_long" placeholder="degrees"  value="{{ $data->degree_long ?? '' }}" required="required">&deg;&nbsp;&nbsp;
                                        <input type="text" name="minute_long" class="form-control" placeholder="minutes" value="{{ $data->minute_long ?? '' }}" required="required">'&nbsp;&nbsp;
                                        <input type="text" name="second_long" class="form-control" placeholder="seconds" value="{{ $data->second_long ?? '' }}" required="required">"&nbsp;&nbsp;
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
        let route = {
                daerah: "{{ route('ajax.app.daerah', ':id') }}",
            };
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

        $("#negeri_id").change(function () {
            $('#daerah_id').html('');
            axios.get(route.daerah.replace(':id', this.value)).then(function(response) {
                daerah_list = response.data;
                option = '';
                jQuery.each(daerah_list, function(index, item) {
				    option += '<option value="' + item.id + '">' + item.daerah + '</option>'
				});
				$('#daerah_id').append(option)
            });
        });

        $().ready(function() {
            let negeri_id = {{ $data->negeri_id ?? 0 }};
            let daerah_id = {{ $data->daerah_id ?? 0 }};
            if(negeri_id !== 0) {
                $('#daerah_id').html('');
                axios.get(route.daerah.replace(':id', negeri_id)).then(function(response) {
                    daerah_list = response.data;
                    option = '';
                    jQuery.each(daerah_list, function(index, item) {
                        let selected = '';
                        if(item.id === daerah_id) { selected = 'selected' }
                        option += '<option value="' + item.id + '"'+ selected +'>' + item.daerah + '</option>'
                    });
                    $('#daerah_id').append(option)
                });
            }

        });
    </script>
@endsection

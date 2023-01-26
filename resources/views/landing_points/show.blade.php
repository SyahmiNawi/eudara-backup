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
                    <div class="card-header card-header-primary">
                        <h4 class="card-title">LANDING POINT</h4>
                    </div>
                    <div class="card-body">
                        <div class="row pr-5 mt-2 set-relative">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="title">Nama Landing Point</label>
                                    <br>{{ $data->nama_lp ?? '' }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="negeri_id" class="title">Negeri</label>
                                    <br>{{ $data->negeri->negeri ?? '-' }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="title">Daerah</label>
                                    <br>{{ $data->daerahs->daerah ?? '' }}
                                </div>
                            </div>
                        </div>
                        <div class="row pr-5 mt-4 set-relative">

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="title">Latitud</label>
                                    <br>{{ $data->cardinal_lat }} {{ $data->degree_lat }}&deg; {{ $data->minute_lat }}' {{ $data->second_lat }}"
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="title">Longitud</label>
                                    <br>{{ $data->cardinal_long }} {{ $data->degree_long }}&deg; {{ $data->minute_long }}' {{ $data->second_long }}"
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="title">Ketinggian</label>
                                    <br>{{ $data->ketinggian ?? '' }} {{ isset($data->ketinggian_type) ? $data->ketinggian_type == 0 ? 'Feet' : 'Meter' : ''}}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="title">Saiz</label>
                                    <br>{{ $data->saiz ?? '' }} {{  isset($data->saiz_type) ? $data->saiz_type == 0 ? 'Square Feet' : 'Square Meter' : ''}}
                                </div>
                            </div>
                        </div>
                        <div class="row pr-5 mt-4 set-relative">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="condition" class="title">Condition</label><br>
                                    {{ isset($data->condition) ? ($data->condition == 0 ? 'Good Condition' : '') : '' }}
                                    {{ isset($data->condition) ? ($data->condition == 1 ? 'Under Maintenance' : '') : '' }}
                                    {{ isset($data->condition) ? ($data->condition == 2 ? 'Bad Condition' : '') : '' }}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="category" class="title">Category</label><br>
                                    {{ isset($data->category) ? ($data->category == 0 ? 'Extric' : '') : '' }}
                                    {{ isset($data->category) ? ($data->category == 1 ? 'Open Field' : '') : '' }}
                                    {{ isset($data->category) ? ($data->category == 2 ? 'Confine Area' : '') : '' }}
                                    {{ isset($data->category) ? ($data->category == 3 ? 'Hill Top' : '') : '' }}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="surface" class="title">Surface Type</label><br>
                                    {{ isset($data->surface) ? ($data->surface == 0 ? 'Tanah keras' : '') : '' }}
                                    {{ isset($data->surface) ? ($data->surface == 1 ? 'Tanah merah' : '') : '' }}
                                    {{ isset($data->surface) ? ($data->surface == 2 ? 'Berbatu' : '') : '' }}
                                    {{ isset($data->surface) ? ($data->surface == 3 ? 'Rumput' : '') : '' }}
                                </div>
                            </div>
                        </div>
                        <div class="row pr-5 mt-4 set-relative">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="title">Catatan</label>
                                    <br>{{ $data->catatan }}
                                </div>
                            </div>
                            <br>
                        </div>
                        <div class="row pr-5 mt-4 set-relative">
                            <div class="col-sm-12 col-md-6">
                                <div class="form-group label-floating">
                                    <input type="file" name="landing_image" id="fileUpload" class="hide">
                                    <label class="control-label">Gambar</label>
                                    <img class="image-placeholder"
                                        src="{{ isset($data) ? ($data->url_path != '' && $data->url_path != null ? $data->url_path : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                        width="100%" />
                                    <span class="material-input"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="row w-100">
                            <div class="col">
                                <a href="{{ route('landing.index') }}"
                                    class="btn btn-success">Kembali</a>
                                    <a href="{{ route('landing.print', $data->id) }}" class="btn waves-effect waves-light btn-info mr-2"><i class="fa fa-print"></i></button>
                            </div>
                            <div class="col">
                                <a href="{{ route('landing.edit', $data->id) }}"
                                    class="btn btn-primary pull-right">Kemaskini Landing Point</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>

    </script>
@endsection

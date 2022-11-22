@extends('layouts.app_readiness')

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
                        <div class="row pr-5 mt-5 set-relative">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="title">Nama Landing Point</label>
                                    "{{ $data->nama_lp ?? '' }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="title">Daerah</label>
                                    {{ $data->daerah ?? '' }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="negeri_id" class="title">Negeri</label>
                                    {{ $data->negeri->negeri ?? '-' }}
                                </div>
                            </div>
                        </div>
                        <div class="row pr-5 mt-4 set-relative">

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="title">Latitud</label>
                                    {{ $data->latitud ?? '' }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="title">Longitud</label>
                                    {{ $data->longitud ?? '' }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="title">Ketinggian</label>
                                    {{ $data->ketinggian ?? '' }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="title">Saiz</label>
                                    {{ $data->saiz ?? '' }}
                                </div>
                            </div>
                        </div>
                        <div class="row pr-5 mt-4 set-relative">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="condition" class="title">Condition</label>
                                    {{ isset($data->condition) ? ($data->condition == 0 ? 'Good Condition' : '') : '' }}
                                    {{ isset($data->condition) ? ($data->condition == 1 ? 'Under Maintenance' : '') : '' }}
                                    {{ isset($data->condition) ? ($data->condition == 2 ? 'Bad Condition' : '') : '' }}
                                </div>
                            </div>
                        </div>
                        <div class="row pr-5 mt-4 set-relative">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="title">Catatan</label>
                                    {{ $data->catatan }}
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

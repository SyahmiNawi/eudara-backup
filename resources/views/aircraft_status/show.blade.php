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
                    <div class="card-header card-header-primary">
                        <h4 class="card-title">AIRCRAFT STATUS</h4>
                    </div>
                    <div class="card-body">
                        <div class="row pr-5 mt-5 set-relative">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="pesawat_id" class="title">Pesawat</label>
                                    <br>{{ $data->pesawat->nama_pesawat ?? '-' }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status" class="title">Status</label><br>
                                    {{ isset($data->status) ? ($data->status == 0 ? 'Serviceable' : '') : '' }}
                                    {{ isset($data->status) ? ($data->status == 1 ? 'Plan For Maintenance' : '') : '' }}
                                    {{ isset($data->status) ? ($data->status == 2 ? 'sUnserviceable' : '') : '' }}
                                </div>
                            </div>
                        </div>
                        <div class="row pr-5 mt-4 set-relative">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="title" for="description">Description</label>
                                    <br>{{ $data->description ?? '-' }}
                                </div>
                            </div>
                        </div>
                        <div class="row pr-5 mt-4 set-relative">
                            <div class="col-sm-12 col-md-6">
                                <div class="form-group label-floating">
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
                                <a href="{{ route('aircraft_status.index') }}"
                                    class="btn btn-success">Kembali</a>
                            </div>
                            <div class="col">
                                <a href="{{ route('aircraft_status.edit', $data->id) }}"
                                    class="btn btn-primary pull-right">Kemaskini Aircraft Status</a>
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

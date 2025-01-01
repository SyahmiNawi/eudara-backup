@extends('layouts.v2.content_status')
@section('styles')
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme2.min.css') }}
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

@section('page')
    @include('layouts.v2.aircraft')
    @include('layouts.v2.page_header', ['title' => 'Aircraft Status History', 'description' => 'Aircraft Status History Sistem', 'breadcrumbs' => [
        [
            'name' => 'List',
            'url' => route('aircraft_status.index'),
            'active' => false,
        ],
        [
            'name' => 'Detail',
            'url' => route('aircraft_status.show', $data->id),
            'active' => false,
        ],
        [
            'name' => 'Detail',
            'url' => '#',
            'active' => true,
        ],
    ]])
    <div class="row">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="card custom-card">
                <div class="card-header tw-w-full">
                    <div class="tw-flex tw-w-full tw-justify-between tw-items-center">
                        <div>
                            Detail
                        </div>
                        <div>
                            <a href="{{ route('aircraft_status.edit', $data->id) }}" class="btn btn-primary pull-right" id="add-new-user">
                            Kemaskini
                            Aircraft Status</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row pr-5 set-relative">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="pesawat_id" class="form-label">Updated By</label>
                                <br>{{ $data->updatedBy->jawatans->kod ?? '' }} {{ $data->updatedBy->nama ?? '-' }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status" class="form-label">History Date Time</label><br>
                                {{ \Carbon\Carbon::parse($data->created_at)->format('d/m/Y H:m') }}
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-3 set-relative">

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="pesawat_id" class="form-label">Pesawat</label>
                                <br>{{ $data->pesawat->nama_pesawat ?? '-' }}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="status" class="form-label">Status</label><br>
                                {{ isset($data->status) ? ($data->status == 0 ? 'Serviceable' : '') : '' }}
                                {{ isset($data->status) ? ($data->status == 1 ? 'Plan For Maintenance' : '') : '' }}
                                {{ isset($data->status) ? ($data->status == 2 ? 'Unserviceable' : '') : '' }}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="status" class="form-label">Hours</label><br>
                                {{ isset($data->hour) ? $data->hour : '-' }}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="status" class="form-label">Minutes</label><br>
                                {{ isset($data->min) ? $data->min : '-' }}
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-4 set-relative">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label" for="description">Description</label>
                                <br>{{ $data->description ?? '-' }}
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-4 set-relative">
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating">
                                <label class="control-label">Gambar Pesawat</label>
                                <img class="image-placeholder"
                                    src="{{ isset($data) ? ($data->url_path != '' && $data->url_path != null ? $data->url_path : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                    width="100%" />
                                <span class="material-input"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-3 set-relative">
                        @if($data->url_path2 != '' && $data->url_path2 != null)
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating">
                                <label class="control-label">Gambar Kerosakan </label>
                                <img class="image-placeholder"
                                    src="{{ isset($data) ? ($data->url_path2 != '' && $data->url_path2 != null ? $data->url_path2 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                    width="100%" />
                                <span class="material-input"></span>
                            </div>
                        </div>
                        @endif
                        @if($data->url_path3 != '' && $data->url_path3 != null)
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating">
                                <label class="control-label">Gambar Kerosakan</label>
                                <img class="image-placeholder"
                                    src="{{ isset($data) ? ($data->url_path3 != '' && $data->url_path3 != null ? $data->url_path3 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                    width="100%" />
                                <span class="material-input"></span>
                            </div>
                        </div>
                        @endif
                        @if($data->url_path4 != '' && $data->url_path4 != null)
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating">
                                <label class="control-label">Gambar Kerosakan</label>
                                <img class="image-placeholder"
                                    src="{{ isset($data) ? ($data->url_path4 != '' && $data->url_path4 != null ? $data->url_path4 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                    width="100%" />
                                <span class="material-input"></span>
                            </div>
                        </div>
                        @endif
                        @if($data->url_path5 != '' && $data->url_path5 != null)
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating">
                                <label class="control-label">Gambar Kerosakan</label>
                                <img class="image-placeholder"
                                    src="{{ isset($data) ? ($data->url_path5 != '' && $data->url_path5 != null ? $data->url_path5 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                    width="100%" />
                                <span class="material-input"></span>
                            </div>
                        </div>
                        @endif
                        @if($data->url_path6 != '' && $data->url_path6 != null)
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating">
                                <label class="control-label">Gambar Kerosakan</label>
                                <img class="image-placeholder"
                                    src="{{ isset($data) ? ($data->url_path6 != '' && $data->url_path6 != null ? $data->url_path6 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                    width="100%" />
                                <span class="material-input"></span>
                            </div>
                        </div>
                        @endif
                        @if($data->url_path7 != '' && $data->url_path7 != null)
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating">
                                <label class="control-label">Gambar Kerosakan</label>
                                <img class="image-placeholder"
                                    src="{{ isset($data) ? ($data->url_path7 != '' && $data->url_path7 != null ? $data->url_path7 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                    width="100%" />
                                <span class="material-input"></span>
                            </div>
                        </div>
                        @endif
                        @if($data->url_path8 != '' && $data->url_path8 != null)
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating">
                                <label class="control-label">Gambar Kerosakan</label>
                                <img class="image-placeholder"
                                    src="{{ isset($data) ? ($data->url_path8 != '' && $data->url_path8 != null ? $data->url_path8 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                    width="100%" />
                                <span class="material-input"></span>
                            </div>
                        </div>
                        @endif
                        @if($data->url_path9 != '' && $data->url_path9 != null)
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating">
                                <label class="control-label">Gambar Kerosakan</label>
                                <img class="image-placeholder"
                                    src="{{ isset($data) ? ($data->url_path9 != '' && $data->url_path9 != null ? $data->url_path9 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                    width="100%" />
                                <span class="material-input"></span>
                            </div>
                        </div>
                        @endif
                        @if($data->url_path10 != '' && $data->url_path10 != null)
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating">
                                <label class="control-label">Gambar Kerosakan</label>
                                <img class="image-placeholder"
                                    src="{{ isset($data) ? ($data->url_path10 != '' && $data->url_path10 != null ? $data->url_path10 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                    width="100%" />
                                <span class="material-input"></span>
                            </div>
                        </div>
                        @endif
                        @if($data->url_path11 != '' && $data->url_path11 != null)
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating">
                                <label class="control-label">Gambar Kerosakan</label>
                                <img class="image-placeholder"
                                    src="{{ isset($data) ? ($data->url_path11 != '' && $data->url_path11 != null ? $data->url_path11 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                    width="100%" />
                                <span class="material-input"></span>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/moment/moment.js') }}
    {{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
{{ Html::script('material-pro/js/jsgrid-custom.js') }}
{{ Html::script('js/report.js') }}
{{ Html::script('material-pro/plugins/moment/moment.js') }}
{{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
    <script>
    </script>
@endsection

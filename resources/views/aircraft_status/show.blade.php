@extends('layouts.app_aircraft_status')

@section('styles')
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme.min.css') }}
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
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="pesawat_id" class="title">Pesawat</label>
                                    <br>{{ $data->pesawat->nama_pesawat ?? '-' }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="status" class="title">Status</label><br>
                                    {{ isset($data->status) ? ($data->status == 0 ? 'Serviceable' : '') : '' }}
                                    {{ isset($data->status) ? ($data->status == 1 ? 'Plan For Maintenance' : '') : '' }}
                                    {{ isset($data->status) ? ($data->status == 2 ? 'Unserviceable' : '') : '' }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="status" class="title">Hours</label><br>
                                    {{ isset($data->hour) ? $data->hour : '-' }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="status" class="title">Minutes</label><br>
                                    {{ isset($data->min) ? $data->min : '-' }}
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
                                    <label class="control-label">Gambar Pesawat</label>
                                    <img class="image-placeholder"
                                        src="{{ isset($data) ? ($data->url_path != '' && $data->url_path != null ? $data->url_path : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                        width="100%" />
                                    <span class="material-input"></span>
                                </div>
                            </div>
                        </div>
                        <h3>Gambar Kerosakan</h3>
                        <div class="row pr-5 mt-1 set-relative">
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
                <br>
                <div class="card">
                    <div class="card-header card-header-info">
                        <h4 class="card-title">Aircraft Status History</h4>
                        <p class="card-category">{{ $data->pesawat->nama_pesawat ?? '-' }}</p>
                    </div>
                    <div class="card-body">
                        <div id="pesawatTable"></div>
                    </div>
                    <div class="pesawat-data" data-pesawat="{{ json_encode($pesawats) }}"></div>
                </div>
            </div>
            <div class="col-md-3">
            </div>
        </div>
    </div>
@endsection

@section('scripts')
{{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
{{ Html::script('material-pro/js/jsgrid-custom.js') }}
{{ Html::script('js/report.js') }}
{{ Html::script('material-pro/plugins/moment/moment.js') }}
{{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
    <script>
    $().ready(function() {
        let route = {
            get: "{{ route('aircraft_status.index_history', $data->id) }}",
            show: "{{ route('aircraft_status.show_history', ':id') }}",
        };

        let field = [{
            name: "indexing",
            title: 'No.',
            type: 'number',
            width: '5%',
            filtering: false,
        }, {
            name: "pesawat_id",
            title: 'Pesawat',
            type: "select",
            items: $('.pesawat-data').data('pesawat'),
            valueField: "Id",
            textField: "Name",
        }, {
            name: "url_path",
            title: 'Gambar Kerosakan',
            type: "text",
            filtering: false,
            itemTemplate: function(value, item) {
                if (value != null)
                    return `<a href="${value}" target="_blank"><img src="${value}" class="img img-responsive" style="width: 100px;"/></a>`;
                else
                    return `<a href="${item['default_img']}" target="_blank"><img src="${item['default_img']}" class="img img-responsive" style="width: 100px;"/></a>`;
            }
        }, {
            name: "status",
            type: "select",
            title: "Status",
            items: [
                {
                    Name: "",
                    Id: null
                },
                {
                    Name: "Serviceable",
                    Id: 0
                },
                {
                    Name: "Plan For Maintenance",
                    Id: 1
                },
                {
                    Name: "Unserviceable",
                    Id: 2
                },
            ],
            valueField: "Id",
            textField: "Name",
            itemTemplate: function(value, item) {
                if (value === 0) {
                    return '<label class="label label-table label-success">Serviceable</label>'
                } else if (value === 1) {
                    return '<label class="label label-table label-warning">Plan For Maintenance</label>'
                } else if (value === 2) {
                    return '<label class="label label-table label-danger">Unserviceable</label>'
                }
            }
        }, {
            name: "description",
            title: 'Description',
            type: "text",
        },{
            name: "updated_by",
            title: 'Updated By',
            filtering:false,
            sorting: false,
            type: "text",
            itemTemplate: function(value, item) {
                let pangkat = item?.updated_by?.jawatans?.kod ?? ''
                let name = item?.updated_by?.nama ?? '-'

                return pangkat + ' ' + name
            }
        }, {
            name: "created_at",
            title: 'Updated At',
            type: "date",
        }
    ];

        new CGrid()
            .setRoute(route)
            .setField(field)
            .canInsert(false)
            .canEdit(false)
            .customEditRow(function(args) {
                window.location = route.show.replace(':id', args.id);
            })
            .init("#pesawatTable");
        });
    </script>
@endsection

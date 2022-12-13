@extends('layouts.app')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme.min.css') }}
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <style type="text/css">
        select.form-control:not([size]):not([multiple]) {
            height: 36px !important;
        }

        .menu-icon {
            font-size: 3rem;
        }

        .icon-wrapper {
            padding-left: 50px;
            padding-right: 50px;
            text-align: center
        }

        .item-icon {
            min-width: 150px;
        }

        .icon-circle {
            background-color: grey;
            border-radius: 50%;
            height: 80px;
            width: 80px;
        }

        .icon-circle-trans {
            border-radius: 50%;
            height: 80px;
            width: 80px;
        }

        .icon-circle:hover {
            background-color: rgb(110, 109, 109);
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-content-center w-100 pt-5 icon-wrapper">
            @permission('papar_permohonan')
            <a href="{{ route('dashboard.index') }}" class="item-icon text-center">
                <img src="{{ asset('img/permohonan.png') }}" alt="" width="80px">
                <p class="mt-2">Permohonan Pesawat</p>
            </a>
            @endpermission
            @permission('display_landing')
            <a href="{{ route('landing.index') }}" class="item-icon text-center">
                <div class="icon-circle d-flex justify-content-center m-auto">
                    <img src="{{ asset('img/landing.png') }}" alt="" width="80px">
                </div>
                <p class="mt-2">Landing Point</p>
            </a>
            @endpermission
            @permission('display_aircraft_status')
            <a href="{{ route('aircraft_status.index') }}" class="item-icon text-center">
                <div class="icon-circle d-flex justify-content-center m-auto">
                    <img src="{{ asset('img/status.png') }}" alt="" width="80px">
                </div>
                <p class="mt-2">Aircraft Status</p>
            </a>
            @endpermission
            @permission('display_maintenance')
            <a href="{{ route('aircraft_maintenance.index') }}" class=" text-center">
                <div class="icon-circle-trans d-flex justify-content-center m-auto">
                    <img src="{{ asset('img/maintenance.png') }}" alt="" width="80px">
                </div>
                <p class="mt-2">Aircraft Maintenance Planning</p>
            </a>
            @endpermission
            @permission('display_readiness')
            <a href="{{ route('aircrew_readiness.index') }}" class="item-icon text-center">
                <div class="icon-circle d-flex justify-content-center m-auto">
                    <img src="{{ asset('img/readiness.png') }}" alt="" width="80px">
                </div>
                <p class="mt-2">Aircrew Readiness</p>
            </a>
            @endpermission
            @permission('administrator')
            <a href="{{ route('users.index') }}" class="item-icon text-center">
                <div class="icon-circle d-flex justify-content-center m-auto">
                    <i class="material-icons menu-icon text-white mt-3">verified_user</i>
                </div>
                <p class="mt-2">Administration</p>
            </a>
            @endpermission
        </div>
        <div class="card mt-5">
            <div class="card-header card-header-info">
                <h4 class="card-title">Aircraft Status</h4>
                <p class="card-category">Aircraft Status Sistem</p>
            </div>
            <div class="card-body">
                <div id="pesawatTable"></div>
            </div>
            <div class="pesawat-data" data-pesawat="{{ json_encode($pesawats) }}"></div>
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
                get: "{{ route('aircraft_status.index') }}",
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
                width: '40%',
                textField: "Name",
            }, {
                name: "url_path",
                title: 'Thumbnail',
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
            }];

            new CGrid()
                .setRoute(route)
                .setField(field)
                .canInsert(false)
                .canEdit(false)
                .init("#pesawatTable");
        });
    </script>
@endsection

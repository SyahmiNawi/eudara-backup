@extends('layouts.app_aircraft_maintenance')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme.min.css') }}
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <style type="text/css">
        select.form-control:not([size]):not([multiple]) {
            height: 36px !important;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header card-header-info">
                        <h4 class="card-title">Aircraft Maintenance Planning</h4>
                        <p class="card-category">Aircraft Maintenance Planning Sistem</p>
                    </div>
                    <div class="card-body">
                        <div class="pull-right d-flex">
                            <button id="print_this" class="btn waves-effect waves-light btn-info mr-2"><i class="fa fa-print"></i></button>
                        <a href="{{ route('aircraft_maintenance.create') }}" class="btn btn-primary pull-right"
                            id="add-new-user">
                            Tambah
                            Aircraft Maintenance Planning</a>
                        </div>
                        <br>
                        <div class="w-100" style="overflow-x:auto">
                            <div style="width: 1500px">
                                <div id="maintenanceTable"></div>
                            </div>
                        </div>
                    </div>
                    <div class="pesawat-data" data-pesawat="{{ json_encode($pesawats) }}"></div>
                </div>
            </div>
            <div class="col-12">
                <div class="card">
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
        </div>
    </div>
    @include('report.report_modal')
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/moment/moment.js') }}
    {{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
    {{ Html::script('material-pro/js/jsgrid-custom.js') }}
    {{ Html::script('js/report.js') }}
    <script>
        $().ready(function() {
            let route = {
                get: "{{ route('aircraft_maintenance.index') }}",
                post: "{{ route('aircraft_maintenance.store') }}",
                edit: "{{ route('aircraft_maintenance.edit', ':id') }}",
                show: "{{ route('aircraft_maintenance.show', ':id') }}",
                delete: "{{ route('aircraft_maintenance.destroy', ':id') }}",
            };

            let field = [{
                name: "indexing",
                title: 'No.',
                type: 'number',
                width: '5%',
                filtering: false,
            }, {
                name: "pesawat_id",
                title: 'Aircraft',
                type: "select",
                items: $('.pesawat-data').data('pesawat'),
                valueField: "Id",
                textField: "Name",
            }, {
                name: "work_order",
                title: 'Work Order No',
                type: "text"
            }, {
                name: "work_type",
                title: 'Work Type',
                type: "select",
                items: [
                    {
                        Name: "",
                        Id: null
                    },
                    {
                        Name: "Scheduled Maintenance Inspection (SMI) ",
                        Id: 0
                    },
                    {
                        Name: "Unscheduled Maintenance Check (UMC)",
                        Id: 1
                    },
                    {
                        Name: "Modification ",
                        Id: 2
                    },
                ],
                valueField: "Id",
                textField: "Name",
            }, {
                name: "description",
                title: 'Description',
                type: "text"
            }, {
                name: "date_in",
                title: 'Date In',
                type: "date"
            },  {
                name: "date_estimated",
                title: 'Date Estimated',
                type: "date"
            }, {
                name: "date_out",
                title: 'Date Out',
                type: "date"
            }, {
                name: "created_by",
                title: 'Fill By',
                type: "text",
                filtering: false,
                sorting: false,
                itemTemplate: function(value, item) {
                    return item?.created_by?.nama ?? '-'
                }
            },  {
                name: "status",
                type: "select",
                title: "Status",
                items: [
                    {
                        Name: "",
                        Id: null
                    },
                    {
                        Name: "Completed",
                        Id: 0
                    },
                    {
                        Name: "In-Progress",
                        Id: 1
                    },
                    {
                        Name: "Pending ",
                        Id: 2
                    },
                ],
                valueField: "Id",
                textField: "Name",
                itemTemplate: function(value, item) {
                    if (value === 0) {
                        return '<label class="label label-table label-success">Completed</label>'
                    } else if (value === 1) {
                        return '<label class="label label-table label-warning">In-Progress</label>'
                    } else if (value === 2) {
                        return '<label class="label label-table label-danger">Pending </label>'
                    }
                }
            },{
                name: "doc_path",
                title: 'Document',
                type: "text",
                filtering: false,
                sorting: false,
                itemTemplate: function(value, item) {
                    if (value) {
                        return '<a href="' + item.file_path + '" target="_blank">' + value + '</a>'
                    }
                    return '-'
                },
            }, {
                editButton: false,
                type: "control",
            }];

            new CGrid()
                .setRoute(route)
                .setField(field)
                .canInsert(false)
                .canEdit(false)
                .customEditRow(function(args) {
                    window.location = route.show.replace(':id', args.id);
                })
                .init("#maintenanceTable");

            let route2 = {
                get: "{{ route('aircraft_status.index') }}",
                post: "{{ route('aircraft_status.store') }}",
                edit: "{{ route('aircraft_status.edit', ':id') }}",
                delete: "{{ route('aircraft_status.destroy', ':id') }}",
            };

            let field2 = [{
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
                .setRoute(route2)
                .setField(field2)
                .canInsert(false)
                .canEdit(false)
                .init("#pesawatTable");

            reportFormUrl('#report-modal',  'maintenance', 'report.report.report');
        });
    </script>
@endsection

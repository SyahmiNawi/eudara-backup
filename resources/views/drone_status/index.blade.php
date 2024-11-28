@extends('layouts.app_drone_status')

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
                        <h4 class="card-title">Drone Status</h4>
                        <p class="card-category">Drone Status Sistem</p>
                    </div>
                    <div class="card-body">
                        <div class="pull-right d-flex">
                            {{-- <button id="print_this" class="btn waves-effect waves-light btn-info mr-2"><i class="fa fa-print"></i></button> --}}
                        <a href="{{ route('drone_status.create') }}" class="btn btn-primary pull-right" id="add-new-user">
                            Tambah
                            Drone Status</a>
                        </div>
                        <br>
                        <div id="dronesTable"></div>
                    </div>
                    <div class="drone-data" data-drone="{{ json_encode($drones) }}"></div>
                </div>
            </div>
        </div>
    </div>
    @include('report.report_modal')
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
                get: "{{ route('drone_status.index') }}",
                post: "{{ route('drone_status.store') }}",
                edit: "{{ route('drone_status.edit', ':id') }}",
                show: "{{ route('drone_status.show', ':id') }}",
                delete: "{{ route('drone_status.destroy', ':id') }}",
            };

            let field = [{
                name: "indexing",
                title: 'No.',
                type: 'number',
                width: '5%',
                filtering: false,
            }, {
                name: "drone_id",
                title: 'Drone',
                type: "select",
                items: $('.drone-data').data('drone'),
                valueField: "Id",
                width: '40%',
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
                .init("#dronesTable");

                // reportFormUrl('#report-modal',  'status-drone', 'report.report.report');
        });
    </script>
@endsection

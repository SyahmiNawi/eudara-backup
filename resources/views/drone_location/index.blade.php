@extends('layouts.app_drone_status')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme.min.css') }}
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"
     integrity="sha256-kLaT2GOSpHechhsozzB+flnD+zUyjE2LlfWPgU04xyI="
     crossorigin=""/>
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
                        <h4 class="card-title">Drone Location</h4>
                        <p class="card-category">Drone Location Sistem</p>
                    </div>
                    <div class="card-body">
                        <div class="pull-right d-flex">
                            <button id="print_this" class="btn waves-effect waves-light btn-info mr-2"><i class="fa fa-print"></i></button>
                            <a href="{{ route('location.create') }}" class="btn btn-primary" id="add-new-user"> Tambah
                                Drone Location</a>
                        </div>
                        <br>
                        <div class="w-100" style="overflow-x:auto">
                            <div style="width: 1500px">
                                <div id="droneTable" class="trytest"></div>
                            </div>
                        </div>
                    </div>
                    <div class="negeri-data" data-negeri="{{ json_encode($negeris) }}"></div>
                    <div class="daerah-data" data-daerah="{{ json_encode($daerahs) }}"></div>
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
    <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"
     integrity="sha256-WBkoXOwTeyKclOHuWtc+i2uENFpDZ9YPdf5Hf+D7ewM="
     crossorigin=""></script>
    <script>
        $().ready(function() {
            let route = {
                get: "{{ route('location.index') }}",
                post: "{{ route('location.store') }}",
                edit: "{{ route('location.edit', ':id') }}",
                show: "{{ route('location.show', ':id') }}",
                delete: "{{ route('location.destroy', ':id') }}",
                gmap:  "{{ route('location.gmap') }}"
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
                textField: "Name",
            },  {
                name: "negeri_id",
                title: 'Negeri',
                type: "select",
                items: $('.negeri-data').data('negeri'),
                valueField: "Id",
                textField: "Name",
            }, {
                name: "daerah_id",
                title: 'Daerah',
                type: "select",
                items: $('.daerah-data').data('daerah'),
                valueField: "Id",
                textField: "Name",
                filtering: false,
            }, {
                name: "latlong",
                title: 'LatLong',
                type: "text",
                filtering: false,
                itemTemplate: function(value, item) {
                    var text = 'Lat: ' + item['latitud'] + '<br>Long: ' + item['longitud'];
                    return text;
                },
            }, {
                name: "catatan",
                title: 'Catatan',
                type: "text",
            }, {
                editButton: false,
                type: "control",
                width: '7%',
                itemTemplate: function(value, item) {
                    var $result = jsGrid.fields.control.prototype.itemTemplate.apply(this, arguments);
                    var $myButton = $('<a href="/drone_location/map?id=' + item['id'] + '" rel="tooltip" title="Papar Peta" class="btn btn-default btn-link btn-sm">\
                                <i class="material-icons">map</i>\
                            </a>');
                    return $result.add($myButton);
                }
            }];

            new CGrid()
                .setRoute(route)
                .setField(field)
                .canInsert(false)
                .canEdit(false)
                .customEditRow(function(args) {
                    window.location = route.show.replace(':id', args.id);
                })
                .init("#droneTable");

            reportFormUrl('#report-modal',  'drone-location', 'report.report.report');


        });


    </script>
@endsection

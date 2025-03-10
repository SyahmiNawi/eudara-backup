@extends('layouts.v2.content_drone')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme2.min.css') }}
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <style type="text/css">
        select.form-control:not([size]):not([multiple]) {
            height: 36px !important;
        }
    </style>
@endsection

@section('page')
    @include('layouts.v2.drone')
    @include('layouts.v2.page_header', ['title' => 'Drone Location', 'description' => 'Drone Location Sistem', 'breadcrumbs' => [
                [
                    'name' => 'List',
                    'url' => '#',
                    'active' => true,
                ],
            ]])
    <div class="row">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="card custom-card">
                <div class="card-header tw-w-full">
                    <div class="tw-flex tw-w-full tw-justify-between tw-items-center">
                        <div class="card-title">List</div>
                        <div>
                            <button data-bs-toggle="modal"
                            data-bs-target="#reportModal" class="btn waves-effect waves-light btn-secondary tw-mr-2"><i class="fa fa-print"></i></button>
                            <a href="{{ route('location.create') }}" class="btn btn-primary pull-right" id="add-new-user">
                            Tambah
                            Drone Location</a>
                        </div>
                    </div>
                </div>
                <div class="card-body table-wrapper">
                    <div style="min-width: 1000px !important" id="droneTable"></div>
                </div>
                <div class="negeri-data" data-negeri="{{ json_encode($negeris) }}"></div>
                    <div class="daerah-data" data-daerah="{{ json_encode($daerahs) }}"></div>
                    <div class="drone-data" data-drone="{{ json_encode($drones) }}"></div>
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
                                <svg xmlns="http://www.w3.org/2000/svg" class="!tw-w-5" viewBox="0 0 24 24"><title>map</title><path d="M15,19L9,16.89V5L15,7.11M20.5,3C20.44,3 20.39,3 20.34,3L15,5.1L9,3L3.36,4.9C3.15,4.97 3,5.15 3,5.38V20.5A0.5,0.5 0 0,0 3.5,21C3.55,21 3.61,21 3.66,20.97L9,18.9L15,21L20.64,19.1C20.85,19 21,18.85 21,18.62V3.5A0.5,0.5 0 0,0 20.5,3Z" /></svg>\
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

            reportFormUrl('#report-modal',  'drone_location', 'report.report.report');


        });


    </script>
@endsection

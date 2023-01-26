@extends('layouts.app_landing')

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
                        <h4 class="card-title">Landing Points</h4>
                        <p class="card-category">Landing Points Sistem</p>
                    </div>
                    <div class="card-body">
                        <div class="pull-right d-flex">
                            <button id="print_this" class="btn waves-effect waves-light btn-info mr-2"><i class="fa fa-print"></i></button>
                            <a href="{{ route('landing.create') }}" class="btn btn-primary" id="add-new-user"> Tambah
                                Landing Point</a>
                        </div>
                        <br>
                        <div class="w-100" style="overflow-x:auto">
                            <div style="width: 1500px">
                                <div id="landingTable" class="trytest"></div>
                            </div>
                        </div>
                    </div>
                    <div class="negeri-data" data-negeri="{{ json_encode($negeris) }}"></div>
                    <div class="daerah-data" data-daerah="{{ json_encode($daerahs) }}"></div>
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
                get: "{{ route('landing.index') }}",
                post: "{{ route('landing.store') }}",
                edit: "{{ route('landing.edit', ':id') }}",
                show: "{{ route('landing.show', ':id') }}",
                delete: "{{ route('landing.destroy', ':id') }}",
                gmap:  "{{ route('landing.gmap') }}"
            };

            let field = [{
                name: "indexing",
                title: 'No.',
                type: 'number',
                width: '5%',
                filtering: false,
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
                name: "nama_lp",
                title: 'Nama',
                type: "text",
            }, {
                name: "daerah_id",
                title: 'Daerah',
                type: "select",
                items: $('.daerah-data').data('daerah'),
                valueField: "Id",
                textField: "Name",
                filtering: false,
            }, {
                name: "negeri_id",
                title: 'Negeri',
                type: "select",
                items: $('.negeri-data').data('negeri'),
                valueField: "Id",
                textField: "Name",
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
                name: "ketinggian",
                title: 'Ketinggian',
                type: "text",
                itemTemplate: function(value, item) {
                    var type = item['ketinggian_type'] === 0 ? ' Feet' : ' Meter'
                    return value + type;
                },
            },
            {
                name: "saiz",
                title: 'Saiz',
                type: "text",
                itemTemplate: function(value, item) {
                    var type = item['saiz_type'] === 0 ? ' Square Feet' : ' Square Meter'
                    return value + type;
                },
            },
            {
                name: "category",
                title: 'Category',
                type: "select",
                items: [ {
                        Name: "",
                        Id: null
                    },{
                        Name: "Extric",
                        Id: 0
                    },
                    {
                        Name: "Open Field",
                        Id: 1
                    },
                    {
                        Name: "Confine Area",
                        Id: 2
                    },
                    {
                        Name: "Hill Top",
                        Id: 3
                    }
                ],
                valueField: "Id",
                textField: "Name"

            },
            {
                name: "condition",
                title: 'Condition',
                type: "select",
                items: [ {
                        Name: "",
                        Id: null
                    },{
                        Name: "Good Condition",
                        Id: 0
                    },
                    {
                        Name: "Under Maintenance",
                        Id: 1
                    },
                    {
                        Name: "Bad Condition",
                        Id: 2
                    }
                ],
                valueField: "Id",
                textField: "Name",
                width: '12%',
                itemTemplate: function(value, item) {
                    if (value === 0) {
                        return '<label class="label label-table label-success">Good Condition</label>'
                    } else if (value === 1) {
                        return '<label class="label label-table label-warning">Under Maintenance</label>'
                    } else if (value === 2) {
                        return '<label class="label label-table label-danger">Bad Condition </label>'
                    }
                }
            }, {
                name: "surface",
                title: 'Surface Type',
                type: "select",
                items: [ {
                        Name: "",
                        Id: null
                    },{
                        Name: "Tanah keras",
                        Id: 0
                    },
                    {
                        Name: "Tanah merah",
                        Id: 1
                    },
                    {
                        Name: "Berbatu",
                        Id: 2
                    },
                    {
                        Name: "Rumput",
                        Id: 3
                    }
                ],
                valueField: "Id",
                textField: "Name"

            },  {
                name: "catatan",
                title: 'Catatan',
                type: "text",
            }, {
                editButton: false,
                type: "control",
                width: '7%',
                itemTemplate: function(value, item) {
                    var $result = jsGrid.fields.control.prototype.itemTemplate.apply(this, arguments);
                    var $myButton = $('<a href="/landing_points/map?id=' + item['id'] + '" rel="tooltip" title="Papar Peta" class="btn btn-default btn-link btn-sm">\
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
                .init("#landingTable");

            reportFormUrl('#report-modal',  'landing', 'report.report.report');


        });


    </script>
@endsection

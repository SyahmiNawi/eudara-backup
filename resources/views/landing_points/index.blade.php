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
                </div>
            </div>
            <div class="col-12 mt-2 w-100" style="height: 600px;">
                <div id="map" class="w-100 h-100"></div>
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
                name: "daerah",
                title: 'Daerah',
                type: "text",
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
                itemTemplate: function(value, item) {
                    var text = 'Lat: ' + item['latitud'] + '<br>Long: ' + item['longitud'];
                    return text;
                },
            }, {
                name: "ketinggian",
                title: 'Ketinggian',
                type: "text",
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

            }, {
                name: "saiz",
                title: 'Saiz',
                type: "text",
            }, {
                name: "catatan",
                title: 'Catatan',
                type: "text",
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
                .init("#landingTable");

            reportFormUrl('#report-modal',  'landing', 'report.report.report');

            var map = L.map('map').setView([3.9457, 108.1429], 6);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(map);

            var greenIcon = new L.Icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            });

            var redIcon = new L.Icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            });

            var yellowIcon = new L.Icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-yellow.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            });
            axios.get(route.gmap)
                .then(function(response) {
                    for (i = 0; i < response.data.length; i++) {
                        let icon = greenIcon
                        if(response.data[i]['condition'] == 0) icon = greenIcon
                        if(response.data[i]['condition'] == 1) icon = yellowIcon
                        if(response.data[i]['condition'] == 2) icon = redIcon

                        let location = route.show.replace(':id', response.data[i]['id']);
                        let content = '<div class="text-center"><span class="font-weight-bold d-block mt-3" style="font-size: 18px;">' + response.data[i]['nama_lp'] + '</span> \
                                <a href="' + location + '" target="_blank" class="btn btn-primary">Show Landing Point</a></div>'
                        var marker = L.marker([response.data[i]['latitud'], response.data[i]['longitud']], {icon: icon}).addTo(map);
                        marker.bindPopup(content).openPopup();
                    }
                });
        });


    </script>
@endsection

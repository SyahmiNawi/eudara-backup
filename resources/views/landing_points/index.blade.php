@extends('layouts.app_landing')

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
                        <div id="landingTable"></div>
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
    <script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script>
    <script
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBkm-DlrCEe4DYZBvSHIPS1C_ExHVrJ9o4&callback=initMap&v=weekly"
    defer
  ></script>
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
                itemTemplate: function(value, item) {
                    if (value === 0) {
                        return '<label class="label label-table label-success">Good Conditio</label>'
                    } else if (value === 1) {
                        return '<label class="label label-table label-warning">Under Maintenance</label>'
                    } else if (value === 2) {
                        return '<label class="label label-table label-danger">Bad Condition </label>'
                    }
                }
            }, {
                name: "surface",
                title: 'Surface Tyoe',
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


            axios.get(route.gmap)
                .then(function(response) {

                    let map = new google.maps.Map(document.getElementById("map"), {
                        center: { lat: 3.9457, lng: 108.1429 },
                        zoom: 6,
                    });

                    let infowindow = new google.maps.InfoWindow();

                    let marker, i;

                    for (i = 0; i < response.data.length; i++) {
                        marker = new google.maps.Marker({
                            position: new google.maps.LatLng(response.data[i]['latitud'], response.data[i]['longitud']),
                            map: map
                        });

                        google.maps.event.addListener(marker, 'click', (function(marker, i) {
                            return function() {

                            let location = route.show.replace(':id', response.data[i]['id']);
                            let content = '<div class="text-center"><span class="font-weight-bold d-block mt-3" style="font-size: 18px;">' + response.data[i]['nama_lp'] + '</span> \
                                <a href="' + location + '" target="_blank" class="btn btn-primary">Show Landing Point</a></div>'
                            infowindow.setContent(content);

                            infowindow.open(map, marker);
                            }
                        })(marker, i));
                    }
                });

            map = new google.maps.Map(document.getElementById("map"), {
                center: { lat: 3.9457, lng: 108.1429 },
                zoom: 6,
            });
        });


    </script>
@endsection

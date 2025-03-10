@extends('layouts.v2.content_landing')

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
    @include('layouts.v2.aircraft')
    @include('layouts.v2.page_header', ['title' => 'Landing Point','breadcrumbs' => [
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
                            <a href="{{ route('landing.create') }}" class="btn btn-primary pull-right" id="add-new-user">
                            Tambah
                            Landing Point</a>
                        </div>
                    </div>
                </div>
                <div class="card-body table-wrapper">
                    <div style="min-width: 1000px !important" id="landingTable"></div>
                </div>
                <div class="negeri-data" data-negeri="{{ json_encode($negeris) }}"></div>
                <div class="daerah-data" data-daerah="{{ json_encode($daerahs) }}"></div>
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
            },
            // {
            //     name: "ketinggian",
            //     title: 'Ketinggian',
            //     type: "text",
            //     itemTemplate: function(value, item) {
            //         var type = item['ketinggian_type'] === 0 ? ' Feet' : ' Meter'
            //         return value + type;
            //     },
            // },
            // {
            //     name: "saiz",
            //     title: 'Saiz',
            //     type: "text",
            //     itemTemplate: function(value, item) {
            //         var type = item['saiz_type'] === 0 ? ' Square Feet' : ' Square Meter'
            //         return value + type;
            //     },
            // },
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
            },
            // {
            //     name: "surface",
            //     title: 'Surface Type',
            //     type: "select",
            //     items: [ {
            //             Name: "",
            //             Id: null
            //         },{
            //             Name: "Tanah keras",
            //             Id: 0
            //         },
            //         {
            //             Name: "Tanah merah",
            //             Id: 1
            //         },
            //         {
            //             Name: "Berbatu",
            //             Id: 2
            //         },
            //         {
            //             Name: "Rumput",
            //             Id: 3
            //         }
            //     ],
            //     valueField: "Id",
            //     textField: "Name"

            // },
            // {
            //     name: "catatan",
            //     title: 'Catatan',
            //     type: "text",
            // },
            {
                editButton: false,
                type: "control",
                width: '7%',
                itemTemplate: function(value, item) {
                    var $result = jsGrid.fields.control.prototype.itemTemplate.apply(this, arguments);
                    var $myButton = $('<a href="/landing_points/map?id=' + item['id'] + '" rel="tooltip" title="Papar Peta" class="btn btn-default btn-link btn-sm">\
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
                .init("#landingTable");

            reportFormUrl('#report-modal',  'landing', 'report.report.report');


        });


    </script>
@endsection

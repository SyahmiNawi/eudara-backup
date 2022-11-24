@extends('layouts.app_landing')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme.min.css') }}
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
                        <a href="{{ route('landing.create') }}" class="btn btn-primary pull-right" id="add-new-user"> Tambah
                            Landing Point</a>
                        <br>
                        <div class="overflow-auto" id="landingTable"></div>
                    </div>
                    <div class="negeri-data" data-negeri="{{ json_encode($negeris) }}"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
    {{ Html::script('material-pro/js/jsgrid-custom.js') }}
    <script>
        $().ready(function() {
            let route = {
                get: "{{ route('landing.index') }}",
                post: "{{ route('landing.store') }}",
                edit: "{{ route('landing.edit', ':id') }}",
                show: "{{ route('landing.show', ':id') }}",
                delete: "{{ route('landing.destroy', ':id') }}",
            };

            let field = [{
                name: "indexing",
                title: '#',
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
        });
    </script>
@endsection

@extends('layouts.app_new')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme.min.css') }}
    <style type="text/css">
        select.form-control:not([size]):not([multiple]) {
            height: 20px !important;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header card-header-primary">
                        <h4 class="card-title">Maklumbalas</h4>
                        <p class="card-category">-</p>
                    </div>
                    <div class="card-body">
                        <div id="penugasanTable"></div>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('maklumbalas.chartFull') }}"><button class="btn btn-primary">Ringkasan Keseluruhan
                                Maklumbalas</button></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
    {{ Html::script('material-pro/js/jsgrid-custom.js') }}
    {{ Html::script('material-pro/plugins/moment/moment.js') }}
    <script>
        $().ready(function() {
            let route = {
                get: "{{ route('maklumbalas.index') }}",
            };

            let field = [{
                    name: "indexing",
                    title: 'No.',
                    type: 'number',
                    width: '1%',
                    filtering: false,
                }, {
                    name: "no_permohonan",
                    title: 'No. Permohonan',
                    type: "text",
                    sorting: false
                },
                {
                    name: "penugasan",
                    title: 'Penugasan',
                    type: "text",
                    itemTemplate: function(value, item) {
                        var text = '';
                        item['penugasan'].forEach(function(entry) {
                            text = text + entry['nama_penugasan'] + '<br>';
                        });
                        return text;
                    },
                    filtering: false,
                    sorting: false
                },
                {
                    name: "tarikh_penugasan",
                    title: 'Tarikh / Masa',
                    type: "text",
                    sorting: false
                },
                {
                    name: "lokasi",
                    title: 'Lokasi',
                    type: "text",
                    itemTemplate: function(value, item) {
                        return item['lokasi'][0]['lokasi']
                    },
                    sorting: false
                },
                {
                    name: "maklumbalas",
                    title: 'Jumlah Maklumbalas',
                    type: "text",
                    itemTemplate: function(value, item) {
                        return Object.keys(item.maklumbalas).length
                    },
                    sorting: false
                }, {
                    name: "status",
                    type: "select",
                    title: "Status Permohonan",
                    items: [{
                            Name: "",
                            Id: null
                        },
                        {
                            Name: "Baru",
                            Id: 0
                        },
                        {
                            Name: "Dalam Semakan",
                            Id: 1
                        },
                        {
                            Name: "Diluluskan",
                            Id: 2
                        },
                        {
                            Name: "Selesai",
                            Id: 3
                        },
                    ],
                    valueField: "Id",
                    textField: "Name",
                    itemTemplate: function(value, item) {
                        if (value === 0) {
                            return '<button type="button" class="btn btn-danger btn-sm">Baru</button>'
                        } else if (value === 1) {
                            return '<button type="button" class="btn btn-warning btn-sm">Sokongan</button>'
                        } else if (value === 2) {
                            return '<button type="button" class="btn btn-warning btn-sm">Peraku</button>'
                        } else if (value === 3) {
                            return '<button type="button" class="btn btn-warning btn-sm">Lulus TKP(O)</button>'
                        } else if (value === 4) {
                            return '<button type="button" class="btn btn-success btn-sm">Lulus</button>'
                        } else if (value === 5) {
                            return '<button type="button" class="btn btn-danger btn-sm">Tidak Sokong</button>'
                        } else if (value === 6) {
                            return '<button type="button" class="btn btn-danger btn-sm">Tidak Peraku</button>'
                        } else if (value === 7) {
                            return '<button type="button" class="btn btn-danger btn-sm">Tidak Lulus</button>'
                        } else if (value === 8) {
                            return '<button type="button" class="btn btn-primary btn-sm">Selesai</button>'
                        } else if (value === 9) {
                            return '<button type="button" class="btn btn-danger btn-sm">Selesai</button>'
                        }
                    }
                },
                {
                    type: "control",
                    deleteButton: false,
                    editButton: false,
                    width: '5%',
                    itemTemplate: function(value, item) {
                        var $result = jsGrid.fields.control.prototype.itemTemplate.apply(this, arguments);
                        var $myButton = $('<br><div class="dropdown mt-1 mb-1">\
                                      <button class="btn btn-info btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">\
                                        Tindakan\
                                      </button>\
                                      <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">\
                                        <a class="dropdown-item" href="/permohonan_pesawat/permohonan/' + item['id'] + '">Lihat Permohonan</a>\
                                        <a class="dropdown-item" href="/permohonan_pesawat/permohonan/' + item['id'] + '/maklumbalas">Senarai Maklumbalas</a>\
                                        <a class="dropdown-item" href="/public/maklumbalas/' + item['id'] + '/create">Tambah Maklumbalas</a>\
                                      </div>\
                                    </div><br>');
                        return $result.add($myButton);
                    }
                }
            ];

            new CGrid()
                .setRoute(route)
                .canInsert(false)
                .canEdit(false)
                .canFilter(false)
                .setField(field)
                .init("#penugasanTable");
        });
    </script>
@endsection

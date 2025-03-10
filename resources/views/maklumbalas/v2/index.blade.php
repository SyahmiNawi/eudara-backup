@extends('layouts.v2.content_pesawat')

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
    @include('layouts.v2.page_header', ['title' => 'Maklumbalas', 'breadcrumbs' => [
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
                            {{-- <button data-bs-toggle="modal"
                            data-bs-target="#reportModal" class="btn waves-effect waves-light btn-secondary tw-mr-2"><i class="fa fa-print"></i></button>
                            <a href="{{ route('aircraft_status.create') }}" class="btn btn-primary pull-right" id="add-new-user">
                            Tambah
                            Maklumbalas</a> --}}
                        </div>
                    </div>
                </div>
                <div class="card-body table-wrapper">
                    <div style="min-width: 1000px !important" id="penugasanTable"></div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('maklumbalas.chartFull') }}"><button class="btn btn-primary">Ringkasan Keseluruhan
                            Maklumbalas</button></a>
                </div>
            </div>
        </div>
    </div>
    {{-- @include('report.report_modal') --}}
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
                    width: '5%',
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
                            return '<button type="button" class="btn btn-success btn-sm">Selesai</button>'
                        } else if (value === 9) {
                            return '<button type="button" class="btn btn-danger btn-sm">Batal</button>'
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
                                      <button class="btn btn-info btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">\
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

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
    @include('layouts.v2.page_header', ['title' => 'Penugasan Pesawat', 'breadcrumbs' => [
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
                            Penugasan Pesawat</a> --}}
                        </div>
                    </div>
                </div>
                <div class="card-body table-wrapper">
                    <div style="min-width: 1000px !important" id="penugasanTable"></div>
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
                get: "{{ route('penugasan_pesawat.index') }}",
            };

            let field = [{
                    name: "indexing",
                    title: 'No.',
                    type: 'number',
                    filtering: false,
                    width: '5%',
                    filtering: false,
                }, {
                    name: "rujukan",
                    title: 'No. Rujukan',
                    type: "text",
                    filtering: false,
                    itemTemplate: function(value, item) {
                        permohonan = item['permohonan'];
                        date = permohonan['no_permohonan'];
                        return date;
                    },
                    sorting: false
                },
                {
                    name: "permohonan.penugasan",
                    title: 'Penugasan',
                    type: "text",
                    filtering: false,
                    itemTemplate: function(value, item) {
                        var text = '';
                        item['permohonan']['penugasan'].forEach(function(entry) {
                            text = text + entry['nama_penugasan'] + '<br>';
                        });
                        return text;
                    },
                    filtering: false,
                    sorting: false
                },
                {
                    name: "tugas_pesawat.penugasan_pesawat.permohonan.tarikh_penugasan",
                    title: 'Tarikh / Masa',
                    type: "text",
                    filtering: false,
                    itemTemplate: function(value, item) {
                        permohonan = item['permohonan'];
                        return moment(permohonan['tarikh_penugasan'], "YYYY-MM-DD").format("DD-MM-YYYY") +
                            ' / ' + permohonan['masa_penugasan']
                    },
                    sorting: false
                },
                {
                    name: "permohonan.lokasi.lokasi",
                    title: 'Lokasi',
                    type: "text",
                    filtering: false,
                    itemTemplate: function(value, item) {
                        permohonan = item['permohonan'];
                        return permohonan['lokasi'][0]['lokasi']
                    },
                    sorting: false
                },
                {
                    name: "tugas_pesawat.penugasan_pesawat.permohonan.agensi.nama",
                    title: 'Pemohon',
                    type: "text",
                    filtering: false,
                    itemTemplate: function(value, item) {
                        permohonan = item['permohonan'];
                        return permohonan['agensi']['nama'] + ' ' + permohonan['negeri']['negeri']
                    },
                    sorting: false
                },
                {
                    name: "pilot",
                    title: 'PIC',
                    type: "text",
                    itemTemplate: function(value, item) {
                        let pic = ''
                        jQuery.each(item['pesawat'], function(i, val) {
                            if (item['pesawat'][i] != null) {
                                pic = pic + item['pesawat'][i]['pegawai']['nama'] + '<br>';
                            } else {
                                pic = '-';
                            }
                        });

                        return pic;
                    },
                    sorting: false
                },
                {
                    name: "permohonan.status",
                    type: "select",
                    title: "Status Permohonan",
                    filtering: false,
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
                            return '<label class="label label-table label-danger">Baru</label>'
                        } else if (value === 1) {
                            return '<label class="label label-table label-warning">Sokongan</label>'
                        } else if (value === 2) {
                            return '<label class="label label-table label-warning">Peraku</label>'
                        } else if (value === 3) {
                            return '<label class="label label-table label-warning">Lulus TKP(O)</label>'
                        } else if (value === 4) {
                            return '<label class="label label-table label-success">Lulus</label>'
                        } else if (value === 5) {
                            return '<label class="label label-table label-danger">Tidak Sokong</label>'
                        } else if (value === 6) {
                            return '<label class="label label-table label-danger">Tidak Peraku</label>'
                        } else if (value === 7) {
                            return '<label class="label label-table label-danger">Tidak Lulus</label>'
                        } else if (value === 8) {
                            return '<label class="label label-table label-primary">Selesai</label>'
                        } else if (value === 9) {
                            return '<label class="label label-table label-danger">Batal</button>'
                        }
                    }
                }, {
                    name: "status",
                    type: "select",
                    title: "Status Penugasan",
                    items: [{
                            Name: "",
                            Id: null
                        },
                        {
                            Name: "Baru",
                            Id: 0
                        },
                        {
                            Name: "Diluluskan",
                            Id: 1
                        },
                    ],
                    filtering: false,
                    valueField: "Id",
                    textField: "Name",
                    itemTemplate: function(value, item) {
                        if (value === 0) {
                            return '<label class="label label-table label-danger">Baru</label>'
                        } else if (value === 1) {
                            return '<label class="label label-table label-success">Lulus</label>'
                        }
                    }
                },
                {
                    type: "control",
                    deleteButton: false,
                    editButton: false,
                    width: '5%',
                    itemTemplate: function(value, item) {
                        permohonan = item['permohonan'];
                        pesawat = item['pesawat'];
                        var $result = jsGrid.fields.control.prototype.itemTemplate.apply(this, arguments);
                        var $myButton = $('<br><div class="dropdown mt-2 mb-2">\
                                  <button class="btn btn-info btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">\
                                    Tindakan\
                                  </button>\
                                  <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">\
                                    <a class="dropdown-item" href="/permohonan_pesawat/permohonan/' + permohonan['id'] + '">Lihat Permohonan</a>\
                                    <a class="dropdown-item" href="/permohonan_pesawat/permohonan/' + permohonan['id'] + '/penugasan_pesawat/show">Penugasan Pesawat</a>\
                                    <a class="dropdown-item" href="/permohonan_pesawat/penugasan_pesawat/' + item['id'] + '/mission_brief">Mission Brief</a>\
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
                .setField(field)
                .init("#penugasanTable");
        });
    </script>
@endsection

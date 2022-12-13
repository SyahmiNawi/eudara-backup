@extends('layouts.app_new')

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
                        <h4 class="card-title">Laporan Pasukan Khas Udara</h4>
                        <p class="card-category">-</p>
                    </div>
                    <div class="card-body">
                        <div id="daratTable"></div>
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
                get: "{{ route('laporan_darat.index') }}",
            };

            let field = [{
                    name: "indexing",
                    title: 'No.',
                    type: 'number',
                    width: '5%',
                    filtering: false,
                    sorting: false
                }, {
                    name: "rujukan",
                    title: 'No. Rujukan',
                    type: "text",
                    itemTemplate: function(value, item) {
                        permohonan = item['permohonan'];
                        date = permohonan['no_permohonan'];
                        return date;
                    },
                    sorting: false,
                    filtering: false
                },
                {
                    name: "penugasan",
                    title: 'Penugasan',
                    type: "text",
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
                    name: "tarikh_penugasan",
                    title: 'Tarikh',
                    type: "text",
                    itemTemplate: function(value, item) {
                        permohonan = item['permohonan'];
                        return permohonan['tarikh_penugasan']
                    },
                    sorting: false
                },
                {
                    name: "masa_penugasan",
                    title: 'Masa',
                    type: "text",
                    itemTemplate: function(value, item) {
                        permohonan = item['permohonan'];
                        return permohonan['masa_penugasan']
                    },
                    sorting: false
                },
                {
                    name: "permohonan.lokasi.lokasi",
                    title: 'Lokasi',
                    type: "text",
                    itemTemplate: function(value, item) {
                        permohonan = item['permohonan'];
                        return permohonan['lokasi'][0]['lokasi']
                    },
                    sorting: false,
                    filtering: false
                },
                {
                    name: "agensi",
                    title: 'Pemohon',
                    type: "text",
                    itemTemplate: function(value, item) {
                        permohonan = item['permohonan'];
                        return permohonan['agensi']['nama']
                    },
                    sorting: false
                },
                {
                    type: "control",
                    deleteButton: false,
                    editButton: false,
                    width: '5%',
                    itemTemplate: function(value, item) {
                        permohonan = item['permohonan'];
                        var $result = jsGrid.fields.control.prototype.itemTemplate.apply(this, arguments);
                        var $myButton = $('<br><div class="dropdown mt-2 mb-2">\
                                  <button class="btn btn-info btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">\
                                    Tindakan\
                                  </button>\
                                  <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">\
                                    <a class="dropdown-item" href="/permohonan_pesawat/permohonan/' + permohonan['id'] + '">Lihat Permohonan</a>\
                                    <a class="dropdown-item" href="/permohonan_pesawat/permohonan/' + permohonan['id'] + '/laporan_darat/show">Laporan Pasukan Khas Udara</a>\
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
                .init("#daratTable");
        });
    </script>
@endsection

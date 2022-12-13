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
                        <h4 class="card-title">Mission Brief</h4>
                        <p class="card-category">-</p>
                    </div>
                    <div class="card-body">
                        <div id="briefTable"></div>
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
                get: "{{ route('mission_brief.index') }}",
            };

            let field = [{
                    name: "indexing",
                    title: 'No.',
                    type: 'number',
                    width: '5%',
                    filtering: false,
                }, {
                    name: "aim",
                    title: 'No. Rujukan',
                    type: "text",
                    itemTemplate: function(value, item) {
                        permohonan = item['tugas_pesawat']['penugasan_pesawat']['permohonan'];
                        date = permohonan['no_permohonan'];
                        return date;
                    },
                    sorting: false
                },
                {
                    name: "tugas_pesawat.pesawat.isy_panggilan",
                    title: 'Isyarat Panggilan',
                    type: "text",
                    sorting: false
                },
                {
                    name: "tugas_pesawat.pesawat.nama_pesawat",
                    title: 'Pesawat',
                    type: "text",
                    sorting: false
                },
                {
                    name: "tugas_pesawat.penugasan_pesawat.permohonan.tarikh_penugasan",
                    title: 'Tarikh / Masa',
                    type: "text",
                    itemTemplate: function(value, item) {
                        permohonan = item['tugas_pesawat']['penugasan_pesawat']['permohonan'];
                        return moment(permohonan['tarikh_penugasan'], "YYYY-MM-DD").format("DD-MM-YYYY") +
                            ' / ' + permohonan['masa_penugasan']
                    },
                    sorting: false
                },
                {
                    name: "tugas_pesawat.penugasan_pesawat.permohonan.lokasi.lokasi",
                    title: 'Lokasi',
                    type: "text",
                    itemTemplate: function(value, item) {
                        permohonan = item['tugas_pesawat']['penugasan_pesawat']['permohonan'];
                        return permohonan['lokasi'][0]['lokasi']
                    },
                    sorting: false
                },
                {
                    name: "tugas_pesawat.penugasan_pesawat.permohonan.agensi.nama",
                    title: 'Pemohon',
                    type: "text",
                    itemTemplate: function(value, item) {
                        permohonan = item['tugas_pesawat']['penugasan_pesawat']['permohonan'];
                        return permohonan['agensi']['nama'] + ' ' + permohonan['negeri']['negeri']
                    },
                    sorting: false
                },
                {
                    type: "control",
                    deleteButton: false,
                    editButton: false,
                    width: '5%',
                    itemTemplate: function(value, item) {
                        permohonan = item['tugas_pesawat']['penugasan_pesawat']['permohonan'];
                        pernugasan = item['tugas_pesawat']['penugasan_pesawat'];
                        var $result = jsGrid.fields.control.prototype.itemTemplate.apply(this, arguments);
                        var $myButton = $('<br><div class="dropdown mt-2 mb-2">\
                                  <button class="btn btn-info btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">\
                                    Tindakan\
                                  </button>\
                                  <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">\
                                    <a class="dropdown-item" href="/permohonan_pesawat/permohonan/' + permohonan['id'] + '">Lihat Permohonan</a>\
                                    <a class="dropdown-item" href="/permohonan_pesawat/permohonan/' + permohonan['id'] + '/penugasan_pesawat/show">Penugasan Pesawat</a>\
                                    <a class="dropdown-item" href="/permohonan_pesawat/tugas_pesawat/' + item[
                            'tugas_pesawat']['id'] + '/mission_brief/show">Mission Brief</a>\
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
                .init("#briefTable");
        });
    </script>
@endsection

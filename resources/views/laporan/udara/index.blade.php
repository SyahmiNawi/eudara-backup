@extends('layouts.app_new')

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
                        <h4 class="card-title">Laporan Udara</h4>
                        <p class="card-category">-</p>
                    </div>
                    <div class="card-body">
                        <div id="udaraTable"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
    {{ Html::script('material-pro/js/jsgrid-custom.js') }}
    <script>

        
        $().ready(function () {
            let route = {
                get: "{{ route('laporan_udara.index') }}",
            };

            let field = [{
                name: "indexing",
                title: '#',
                type: 'number',
                width: '1%',
                filtering: false,
            },{
                name: "aim",
                title: 'No. Rujukan',
                type: "text",
                itemTemplate: function (value, item) {
                    permohonan = item['mission_brief']['tugas_pesawat']['penugasan_pesawat']['permohonan'];
                    date = permohonan['tarikh_penugasan'];
                    date = date.slice(0,7).replace('-','/') + '/' + permohonan['penugasan'][0]['kod_penugasan'] + '/' + (permohonan['id'] + 1000);
                    return date;
                },
                sorting: false
            },
            {
                name: "mission_brief.tugas_pesawat.pesawat.isy_panggilan",
                title: 'Isyarat Panggilan',
                type: "text",
                sorting: false
            },
            {
                name: "mission_brief.tugas_pesawat.pesawat.nama_pesawat",
                title: 'Pesawat',
                type: "text",
                sorting: false
            },
            {
                name: "tugas_pesawat.penugasan_pesawat.permohonan.tarikh_penugasan",
                title: 'Tarikh / Masa',
                type: "text",
                itemTemplate: function (value, item) {
                    permohonan = item['mission_brief']['tugas_pesawat']['penugasan_pesawat']['permohonan'];
                    return permohonan['tarikh_penugasan'] + ' / ' + permohonan['masa_penugasan']
                },
                sorting: false
            },
            {
                name: "tugas_pesawat.penugasan_pesawat.permohonan.lokasi.lokasi",
                title: 'Lokasi',
                type: "text",
                itemTemplate: function (value, item) {
                    permohonan = item['mission_brief']['tugas_pesawat']['penugasan_pesawat']['permohonan'];
                    return permohonan['lokasi'][0]['lokasi']
                },
                sorting: false
            },
            {
                name: "tugas_pesawat.penugasan_pesawat.permohonan.agensi.nama",
                title: 'Pemohon',
                type: "text",
                itemTemplate: function (value, item) {
                    permohonan = item['mission_brief']['tugas_pesawat']['penugasan_pesawat']['permohonan'];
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
                    permohonan = item['mission_brief']['tugas_pesawat']['penugasan_pesawat']['permohonan'];
                    pernugasan = item['mission_brief']['tugas_pesawat']['penugasan_pesawat'];
                    var $result = jsGrid.fields.control.prototype.itemTemplate.apply(this, arguments);
                    var $myButton = $('<br><br><div class="dropdown mt-2 mb-2">\
                              <button class="btn btn-info btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">\
                                Tindakan\
                              </button>\
                              <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">\
                                <a class="dropdown-item" href="permohonan/' + permohonan['id'] +'">Lihat Permohonan</a>\
                                <a class="dropdown-item" href="permohonan/' + permohonan['id'] +'/penugasan_pesawat/show">Penugasan Pesawat</a>\
                                <a class="dropdown-item" href="tugas_pesawat/' + item['mission_brief']['tugas_pesawat']['id'] +'/mission_brief/show">Mission Brief</a>\
                                <a class="dropdown-item" href="mission_brief/' + item['mission_brief']['id'] +'/laporan_udara/show">Laporan Udara</a>\
                              </div>\
                            </div><br><br>');
                    return $result.add($myButton);
                }
            }];

            new CGrid()
                .setRoute(route)
                .canInsert(false)
                .canEdit(false)
                .canFilter(false)
                .setField(field)
                .init("#udaraTable");
        });
</script>
@endsection
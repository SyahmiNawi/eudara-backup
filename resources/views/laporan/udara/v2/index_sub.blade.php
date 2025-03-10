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
    @include('layouts.v2.page_header', ['title' => 'Laporan Udara', 'breadcrumbs' => [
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
                        <div class="card-title">List ({{ $permohonan->no_permohonan }})</div>
                        <div>
                            {{-- <button data-bs-toggle="modal"
                            data-bs-target="#reportModal" class="btn waves-effect waves-light btn-secondary tw-mr-2"><i class="fa fa-print"></i></button>
                            <a href="{{ route('aircraft_status.create') }}" class="btn btn-primary pull-right" id="add-new-user">
                            Tambah
                            Laporan Udara</a> --}}
                        </div>
                    </div>
                </div>
                <div class="card-body table-wrapper">
                    <div style="min-width: 1000px !important" id="udaraTable"></div>
                </div>
            </div>
        </div>
    </div>
    {{-- @include('report.report_modal') --}}
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
{{ Html::script('material-pro/js/jsgrid-custom.js') }}
{{ Html::script('js/report.js') }}
{{ Html::script('material-pro/plugins/moment/moment.js') }}
{{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
    <script>


        $().ready(function () {
            let route = {
                get: "{{ route('laporan_udara.list', request()->route('id')) }}",
                permohonan: "{{ route('permohonan.show', ':id') }}",
                penugasan: "{{ route('penugasan_pesawat.show', ':id') }}",
                brief: "{{ route('mission_brief.show', ':id') }}",
                udara: "{{ route('laporan_udara.show', ':id') }}"
            };

            let field = [{
                name: "indexing",
                title: 'No.',
                type: 'number',
                width: '5%',
                filtering: false,
            },{
                name: "aim",
                title: 'No. Rujukan',
                type: "text",
                itemTemplate: function (value, item) {
                    permohonan = item['mission_brief']['tugas_pesawat']['penugasan_pesawat']['permohonan'];
                    date = permohonan['no_permohonan'];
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
                    penugasan = item['mission_brief']['tugas_pesawat']['penugasan_pesawat'];
                    route.permohonan = route.permohonan.replace(':id', permohonan['id']);
                    route.penugasan = route.penugasan.replace(':id', permohonan['id']);
                    route.brief = route.brief.replace(':id', item['mission_brief']['id']);
                    route.udara = route.brief.replace(':id', item['id']);
                    var $result = jsGrid.fields.control.prototype.itemTemplate.apply(this, arguments);
                    var $myButton = $('<br><br><div class="dropdown mt-2 mb-2">\
                              <button class="btn btn-info btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">\
                                Tindakan\
                              </button>\
                              <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">\
                                <a class="dropdown-item" href="' + route.permohonan +'">Lihat Permohonan</a>\
                                <a class="dropdown-item" href="' + route.penugasan +'">Penugasan Pesawat</a>\
                                <a class="dropdown-item" href="' + route.brief +'">Mission Brief</a>\
                                <a class="dropdown-item" href="' + route.udara +'">Laporan Udara</a>\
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

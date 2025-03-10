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
    @include('layouts.v2.page_header', ['title' => 'Permohonan Pesawat', 'breadcrumbs' => [
                [
                    'name' => 'List',
                    'url' => '#',
                    'active' => true,
                ],
            ]])
    <div class="row">
        @php
                $month = \Carbon\Carbon::now()->format('F');
    			$year = \Carbon\Carbon::now()->format('Y');
    		@endphp
        <div class="col-xl-3 col-xxl-3 col-sm-6 col-lg-3 col-md-3">
            <div class="card card-img-holder text-default bg-color">
                <div class="card-body">
                    <div class="d-flex mb-1">
                        <div>
                            <h6 class="mb-2">Permohonan Baru</h6>
                            <h2 class="mb-0 text-dark  fw-bold d-inline-flex">{{ $data['baru'] }}</h2>
                        </div>
                        <div class="avatar avatar-lg bg-warning-transparent mb-auto ms-auto br-4">
                            <i class='bx bx-bar-chart-square fs-23'></i>
                        </div>
                    </div>
                    <small class="mb-0 text-muted"> Bagi bulan {{ $month }} {{ $year }}</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-xxl-3 col-sm-6 col-lg-3 col-md-3">
            <div class="card card-img-holder text-default bg-color">
                <div class="card-body">
                    <div class="d-flex mb-1">
                        <div>
                            <h6 class="mb-2">Permohonan Dalam Proses</h6>
                            <h2 class="mb-0 text-dark  fw-bold d-inline-flex">{{ $data['proses'] }}</h2>
                        </div>
                        <div class="avatar avatar-lg bg-info-transparent mb-auto ms-auto br-4">
                            <i class='bx bx-file fs-23'></i>
                        </div>
                    </div>
                    <small class="mb-0 text-muted"> Bagi bulan {{ $month }} {{ $year }}</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-xxl-3 col-sm-6 col-lg-3 col-md-3">
            <div class="card card-img-holder text-default bg-color">
                <div class="card-body">
                    <div class="d-flex mb-1">
                        <div>
                            <h6 class="mb-2">Permohonan Diluluskan</h6>
                            <h2 class="mb-0 text-dark  fw-bold d-inline-flex">{{ $data['lulus'] }}</h2>
                        </div>
                        <div class="avatar avatar-lg bg-success-transparent mb-auto ms-auto br-4">
                            <i class='bx bx-check-circle fs-23'></i>
                        </div>
                    </div>
                    <small class="mb-0 text-muted"> Bagi bulan {{ $month }} {{ $year }}</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-xxl-3 col-sm-6 col-lg-3 col-md-3">
            <div class="card card-img-holder text-default bg-color">
                <div class="card-body">
                    <div class="d-flex mb-1">
                        <div>
                            <h6 class="mb-2">Permohonan Ditolak</h6>
                            <h2 class="mb-0 text-dark  fw-bold d-inline-flex">{{ $data['batal'] }}</h2>
                        </div>
                        <div class="avatar avatar-lg bg-danger-transparent mb-auto ms-auto br-4">
                            <i class='bx bx-x-circle fs-23'></i>
                        </div>
                    </div>
                    <small class="mb-0 text-muted"> Bagi bulan {{ $month }} {{ $year }}</small>
                </div>
            </div>
        </div>
    </div>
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
                            Permohonan Pesawat</a> --}}
                        </div>
                    </div>
                </div>
                <div class="card-body table-wrapper">
                    <div style="min-width: 1000px !important" id="permohonanTable"></div>
                </div>
                <div class="agensi-data" data-agensi="{{ json_encode($agensis) }}"></div>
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

        $().ready(function () {
            let route = {
                get: "{{ route('dashboard.index') }}",
            };

            let field = [{
                name: "indexing",
                title: 'No.',
                type: 'number',
                width: '5%',
                filtering: false,
            },
            {
                name: "tarikh_penugasan",
                title: 'Tarikh / Masa',
                type: "text",
                itemTemplate: function (value, item) {
                    return moment(item['tarikh_penugasan'],"YYYY-MM-DD").format("DD-MM-YYYY") + ' / ' + item['masa_penugasan']
                },
                sorting: false
            },
            {
                name: "penugasan",
                title: 'Penugasan',
                type: "text",
                itemTemplate: function (value, item) {
                    var text = '';
                    item['penugasan'].forEach(function(entry) {
                        text = text + entry['nama_penugasan'] + '<br>';
                    });
                    return text;
                },
                filtering: false,
                sorting: false
            },{
                name: "pemohon.nama",
                title: 'Pemohon',
                type: "text",
                filtering: false,
                sorting: false
            },
            {
                name: "agensi_id",
                title: 'Agensi',
                type: "select",
                items: $('.agensi-data').data('agensi'),
                valueField: "Id",
                textField: "Name",
            },
            {
                name: "negeri.negeri",
                title: 'Negeri',
                type: "text",
                filtering: false,
                sorting: false
            },{
                name: "status",
                type: "select",
                title: "Status Permohonan",
                items: [
                    {Name: "", Id: null},
                    {Name: "Baru", Id: 0},
                    {Name: "Sokongan", Id: 1},
                    {Name: "Peraku", Id: 2},
                    {Name: "Lulus TKP(O)", Id: 3},
                    {Name: "Lulus", Id: 4},
                    {Name: "Tidak Sokong", Id: 5},
                    {Name: "Tidak Peraku", Id: 6},
                    {Name: "Tidak Lulus", Id: 7},
                    {Name: "Selesai", Id: 8},
                    {Name: "Batal", Id: 9},
                ],
                valueField: "Id",
                textField: "Name",
                itemTemplate: function (value, item) {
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
                        return '<label class="label label-table label-success">Selesai</label>'
                    } else if (value === 9) {
                        return '<label class="label label-table label-danger">Batal</button>'
                    }
                }
            },{
                type: "control",
                deleteButton: false,
                editButton: false,
                itemTemplate: function(value, item) {
                    var $result = jsGrid.fields.control.prototype.itemTemplate.apply(this, arguments);
                    var $myButton = $('<a href="/permohonan_pesawat/permohonan/' + item['id'] + '" rel="tooltip" title="Lihat Permohonan" class="btn btn-default btn-link btn-sm">\
                                <svg xmlns="http://www.w3.org/2000/svg" class="!tw-w-8" viewBox="0 0 24 24"><title>eye-outline</title><path d="M12,9A3,3 0 0,1 15,12A3,3 0 0,1 12,15A3,3 0 0,1 9,12A3,3 0 0,1 12,9M12,4.5C17,4.5 21.27,7.61 23,12C21.27,16.39 17,19.5 12,19.5C7,19.5 2.73,16.39 1,12C2.73,7.61 7,4.5 12,4.5M3.18,12C4.83,15.36 8.24,17.5 12,17.5C15.76,17.5 19.17,15.36 20.82,12C19.17,8.64 15.76,6.5 12,6.5C8.24,6.5 4.83,8.64 3.18,12Z" /></svg>\
                            </a>');
                    return $result.add($myButton);
                }
            }];

            new CGrid()
                .setRoute(route)
                .canInsert(false)
                .canEdit(false)
                .setPageSize(5)
                .setField(field)
                .init("#permohonanTable");
        });
</script>
@endsection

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
                    <div class="tw-w-full">
                        <div class="card-title">
                            List
                            <br>
                            <p class="tw-mt-2">NO. RUJUKAN: {{ $permohonan->no_permohonan }}</p>
                            <div class="tw-mt-2 tw-flex tw-items-center tw-align-middle">
                                <span>Kongsi Maklumbalas : </span>
                                <input type="text" class="form-control serialize-input tw-max-w-[500px]" value="{{ route('maklumbalas.create', $permohonan->id)}}">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body table-wrapper">
                    <div style="min-width: 1000px !important" id="penugasanTable"></div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('maklumbalas.chart', $permohonan->id ) }}"><button class="btn btn-primary">Ringkasan Maklumbalas</button></a>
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
                get: "{{ route('maklumbalas.list', $permohonan->id) }}",
            };

            let field = [{
                name: "indexing",
                title: 'No.',
                type: 'number',
                width: '5%',
                filtering: false,
            },{
                name: "created_at",
                title: 'Waktu Maklumbalas',
                type: "text",
                sorting: false
            }
            ,{
                name: "pekerjaan",
                title: 'Pekerjaan',
                type: "text",
                sorting: false
            },
            {
                name: "tahap_pekerjaan",
                title: 'Tahap Pekerjaan',
                type: "text",
                sorting: false
            },
            {
                name: "responden",
                title: 'Responden',
                type: "text",
                sorting: false
            },
            {
                name: "jantina",
                title: 'Jantina',
                type: "text",
                sorting: false
            },
            {
                name: "umur",
                title: 'Umur',
                type: "text",
                sorting: false
            },
            {
                name: "bangsa",
                title: 'Bangsa',
                type: "text",
                sorting: false
            },
            {
                name: "tempat_tinggal",
                title: 'Tempat Tinggal',
                type: "text",
                sorting: false
            },
            {
                name: "jenis_tugasan",
                title: 'Jenis Tugasan',
                type: "text",
                sorting: false
            },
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

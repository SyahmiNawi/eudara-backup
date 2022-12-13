@extends('layouts.app_new')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme.min.css') }}
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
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
                        <p class="card-category">NO. RUJUKAN: {{ $permohonan->no_permohonan }}</p>
                        <div style="width: 100%;">
                            Kongsi Maklumbalas : <input type="text" style="width: 500px;border-radius: 5px; padding-left: 10px" value="{{ route('maklumbalas.create', $permohonan->id)}}">
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="penugasanTable"></div>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('maklumbalas.chart', $permohonan->id ) }}"><button class="btn btn-primary">Ringkasan Maklumbalas</button></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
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

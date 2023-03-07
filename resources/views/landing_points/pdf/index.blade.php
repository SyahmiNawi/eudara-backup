@extends('layouts.app_landing')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme.min.css') }}
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"
     integrity="sha256-kLaT2GOSpHechhsozzB+flnD+zUyjE2LlfWPgU04xyI="
     crossorigin=""/>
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
                        <h4 class="card-title">Document LP</h4>
                        <p class="card-category">Document LP Sistem</p>
                    </div>
                    <div class="card-body">
                        <div class="pull-right d-flex">
                            <a href="{{ route('landing.pdf.create') }}" class="btn btn-primary" id="add-new-user"> Tambah
                                Document LP</a>
                        </div>
                        <br>
                        <div class="w-100" style="overflow-x:auto">
                            <div style="width: 1500px">
                                <div id="pdfTable" class="trytest"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('report.report_modal')
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
    {{ Html::script('material-pro/js/jsgrid-custom.js') }}
    {{ Html::script('js/report.js') }}
    {{ Html::script('material-pro/plugins/moment/moment.js') }}
    {{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
    <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"
     integrity="sha256-WBkoXOwTeyKclOHuWtc+i2uENFpDZ9YPdf5Hf+D7ewM="
     crossorigin=""></script>
    <script>
        $().ready(function() {
            let route = {
                get: "{{ route('landing.pdf.index') }}",
                post: "{{ route('landing.pdf.store') }}",
                delete: "{{ route('landing.pdf.destroy', ':id') }}",
            };

            let field = [{
                name: "indexing",
                title: 'No.',
                type: 'number',
                width: '5%',
                filtering: false,
            },{
                name: "description",
                title: 'Description',
                type: "text",
            }, {
                name: "doc_path",
                title: 'Document',
                type: "text",
                filtering: false,
                sorting: false,
                itemTemplate: function(value, item) {
                    if (value) {

                        return '<a href="' + item.file_path + '" target="_blank">' + value + '</a>'
                    }
                    return '-'
                },
            }, {
                editButton: false,
                type: "control",

            }];

            new CGrid()
                .setRoute(route)
                .setField(field)
                .canInsert(false)
                .canEdit(false)
                .init("#pdfTable");

            reportFormUrl('#report-modal',  'landing', 'report.report.report');

        });

    </script>
@endsection

@extends('layouts.app_aircraft_maintenance')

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
                        <h4 class="card-title">Technical Record (Aircraft Maintenance)</h4>
                        <p class="card-category">{{ $pesawat->nama_pesawat }}</p>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('technical_record.index') }}" class="btn btn-success pull-left"
                            >
                            Kembali</a>

                        <div id="recordTable"></div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-header card-header-info">
                        <h4 class="card-title">Technical Record</h4>
                        <p class="card-category">{{ $pesawat->nama_pesawat }}</p>
                    </div>
                    <div class="card-body">
                        <div class="pull-right d-flex">
                            <button id="print_this" class="btn waves-effect waves-light btn-info mr-2"><i class="fa fa-print"></i></button>
                        <a href="{{ route('technical_record.create', $id) }}" class="btn btn-primary pull-right"
                            id="add-new-user">
                            Tambah
                            Technical Record</a>
                        </div>
                        <br>
                        <div id="record2Table"></div>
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
    <script>
        $().ready(function() {

            let route = {
                get: "{{ route('technical_record.pesawat', $id) }}",
                show: "{{ route('technical_record.show', ':id') }}",
                delete: "{{ route('technical_record.destroy', ':id') }}",
            };

            let field = [{
                name: "indexing",
                title: 'No.',
                type: 'number',
                width: '5%',
                filtering: false,
            }, {
                name: "work_order",
                title: 'Work Order No',
                type: "text"
            }, {
                name: "date_in",
                title: 'Date In',
                type: "date"
            },
            {
                name: "date_in",
                title: 'Date In',
                type: "date"
            }, {
                name: "date_estimated",
                title: 'Date Estimated',
                type: "date"
            }, {
                name: "date_out",
                title: 'Date Out',
                type: "date"
            },  {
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
            }];

            new CGrid()
                .setRoute(route)
                .setField(field)
                .canInsert(false)
                .canEdit(false)
                .customEditRow(function(args) {
                    window.location = route.show.replace(':id', args.id);
                })
                .init("#recordTable");

                let route2 = {
                get: "{{ route('technical_record.record', $id) }}",
                show: "{{ route('technical_record.show_record', ':id') }}",
                delete: "{{ route('technical_record.destroy', ':id') }}",
            };

            let field2 = [{
                name: "indexing",
                title: 'No.',
                type: 'number',
                width: '5%',
                filtering: false,
            }, {
                name: "work_order",
                title: 'Work Order No',
                type: "text"
            },{
                name: "name",
                title: 'Name',
                type: "text"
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
            },
            {
                editButton: false,
                type: "control"
            }];

            new CGrid()
                .setRoute(route2)
                .setField(field2)
                .canInsert(false)
                .canEdit(false)
                .customEditRow(function(args) {
                    window.location = route2.show.replace(':id', args.id);
                })
                .init("#record2Table");

            reportFormUrl('#report-modal',  'record', 'report.report.report');
        });
    </script>
@endsection

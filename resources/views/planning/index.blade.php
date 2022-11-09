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
                        <h4 class="card-title">Technical Planning</h4>
                        <p class="card-category">Technical Planning Sistem</p>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('technical_planning.create') }}" class="btn btn-primary pull-right"
                            id="add-new-user">
                            Tambah
                            Technical Planning</a>
                        <br>
                        <div id="publicationTable"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/moment/moment.js') }}
    {{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
    {{ Html::script('material-pro/js/jsgrid-custom.js') }}
    <script>
        $().ready(function() {
            let route = {
                get: "{{ route('technical_planning.index') }}",
                post: "{{ route('technical_planning.store') }}",
                edit: "{{ route('technical_planning.edit', ':id') }}",
                delete: "{{ route('technical_planning.destroy', ':id') }}",
            };

            let field = [{
                name: "indexing",
                title: '#',
                type: 'number',
                width: '5%',
                filtering: false,
            }, {
                name: "name",
                title: 'Document Name',
                type: "text",
            }, {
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
                type: "control",

            }];

            new CGrid()
                .setRoute(route)
                .setField(field)
                .canInsert(false)
                .canEdit(false)
                .customEditRow(function(args) {
                    window.location = route.edit.replace(':id', args.id);
                })
                .init("#publicationTable");
        });
    </script>
@endsection

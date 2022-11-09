@extends('layouts.app_readiness')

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
                        <h4 class="card-title">Aircrew Readiness</h4>
                        <p class="card-category">Aircrew Readiness Sistem</p>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('aircrew_readiness.create') }}" class="btn btn-primary pull-right"
                            id="add-new-user">
                            Tambah
                            Aircrew Readiness</a>
                        <br>
                        <div id="publicationTable"></div>
                    </div>
                    <div class="pengkalan-data" data-pengkalan="{{ json_encode($pengkalans) }}"></div>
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
                get: "{{ route('aircrew_readiness.index') }}",
                show: "{{ route('aircrew_readiness.show', ':id') }}",
                post: "{{ route('aircrew_readiness.store') }}",
                edit: "{{ route('aircrew_readiness.edit', ':id') }}",
                delete: "{{ route('aircrew_readiness.destroy', ':id') }}",
            };

            let field = [{
                name: "indexing",
                title: '#',
                type: 'number',
                width: '5%',
                filtering: false,
            }, {
                name: "date",
                title: 'Date',
                type: "date",
            },{
                name: "pengkalan_id",
                title: 'Pengkalan',
                type: "select",
                items: $('.pengkalan-data').data('pengkalan'),
                valueField: "Id",
                textField: "Name",
            }, {
                name: "kesiapsiagaan",
                title: 'Kesiapsiagaan',
                type: "text",
            }, {
                name: "catatan",
                title: 'Catatan / Informasi / Notam',
                type: "text",
            }, {
                type: "control",
                editButton: false
            }];

            new CGrid()
                .setRoute(route)
                .setField(field)
                .canInsert(false)
                .canEdit(false)
                .customEditRow(function(args) {
                    window.location = route.show.replace(':id', args.id);
                })
                .init("#publicationTable");
        });
    </script>
@endsection

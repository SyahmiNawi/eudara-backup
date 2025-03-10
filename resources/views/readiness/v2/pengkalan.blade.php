@extends('layouts.v2.content_readiness')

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
    @include('layouts.v2.page_header', ['title' => 'Aircrew Readiness','breadcrumbs' => [
                [
                    'name' => 'Pengkalan',
                    'url' => route('aircrew_readiness.index'),
                    'active' => false,
                ],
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
                        <div class="card-title">{{ $pengkalan->nama }}</div>
                        <div>
                            <a href="{{ route('aircrew_readiness.create') }}" class="btn btn-primary pull-right" id="add-new-user">
                            Tambah
                           Aircrew Readiness</a>
                        </div>
                    </div>
                </div>
                <div class="card-body table-wrapper">
                    <div style="min-width: 1000px !important" id="publicationTable"></div>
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
        $().ready(function() {
            let route = {
                get: "{{ route('aircrew_readiness.pengkalan', $id) }}",
                show: "{{ route('aircrew_readiness.show', ':id') }}",
                delete: "{{ route('aircrew_readiness.destroy', ':id') }}",
            };

            let field = [{
                name: "indexing",
                title: 'No.',
                type: 'number',
                width: '5%',
                filtering: false,
            }, {
                name: "date",
                title: 'Date',
                type: "date",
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

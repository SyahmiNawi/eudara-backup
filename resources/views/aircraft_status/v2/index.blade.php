@extends('layouts.v2.content_status')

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
    @include('layouts.v2.page_header', ['title' => 'Aircraft Status', 'description' => 'Aircraft Status Sistem', 'breadcrumbs' => [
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
                        <div class="card-title">List</div>
                        <div>
                            <button data-bs-toggle="modal"
                            data-bs-target="#reportModal" class="btn waves-effect waves-light btn-secondary tw-mr-2"><i class="fa fa-print"></i></button>
                            <a href="{{ route('aircraft_status.create') }}" class="btn btn-primary pull-right" id="add-new-user">
                            Tambah
                            Aircraft Status</a>
                        </div>
                    </div>
                </div>
                <div class="card-body table-wrapper">
                    <div style="min-width: 1000px !important" id="pesawatTable"></div>
                </div>
                <div class="pesawat-data" data-pesawat="{{ json_encode($pesawats) }}"></div>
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
                get: "{{ route('aircraft_status.index') }}",
                post: "{{ route('aircraft_status.store') }}",
                edit: "{{ route('aircraft_status.edit', ':id') }}",
                show: "{{ route('aircraft_status.show', ':id') }}",
                delete: "{{ route('aircraft_status.destroy', ':id') }}",
            };

            let field = [{
                name: "indexing",
                title: 'No.',
                type: 'number',
                width: '5%',
                filtering: false,
            }, {
                name: "pesawat_id",
                title: 'Pesawat',
                type: "select",
                items: $('.pesawat-data').data('pesawat'),
                valueField: "Id",
                width: '40%',
                textField: "Name",
            }, {
                name: "url_path",
                title: 'Gambar Kerosakan',
                type: "text",
                filtering: false,
                itemTemplate: function(value, item) {
                    if (value != null)
                        return `<a href="${value}" target="_blank"><img src="${value}" class="img img-responsive" style="width: 100px;"/></a>`;
                    else
                        return `<a href="${item['default_img']}" target="_blank"><img src="${item['default_img']}" class="img img-responsive" style="width: 100px;"/></a>`;
                }
            }, {
                name: "status",
                type: "select",
                title: "Status",
                items: [
                    {
                        Name: "",
                        Id: null
                    },
                    {
                        Name: "Serviceable",
                        Id: 0
                    },
                    {
                        Name: "Plan For Maintenance",
                        Id: 1
                    },
                    {
                        Name: "Unserviceable",
                        Id: 2
                    },
                ],
                valueField: "Id",
                textField: "Name",
                itemTemplate: function(value, item) {
                    if (value === 0) {
                        return '<label class="label label-table label-success">Serviceable</label>'
                    } else if (value === 1) {
                        return '<label class="label label-table label-warning">Plan For Maintenance</label>'
                    } else if (value === 2) {
                        return '<label class="label label-table label-danger">Unserviceable</label>'
                    }
                }
            }, {
                name: "description",
                title: 'Description',
                type: "text",
            },{
                editButton: false,
                type: "control",

            }];

            new CGrid()
                .setRoute(route)
                .setField(field)
                .canInsert(false)
                .canEdit(false)
                .customEditRow(function(args) {
                    window.location = route.show.replace(':id', args.id);
                })
                .init("#pesawatTable");

                reportFormUrl('#report-modal',  'status', 'report.report.report');
        });
    </script>
@endsection

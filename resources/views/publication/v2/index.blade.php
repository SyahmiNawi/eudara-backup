@extends('layouts.v2.content_maintenance')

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
    @include('layouts.v2.page_header', ['title' => 'Technical Publication','breadcrumbs' => [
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
                            <a href="{{ route('technical_publication.create') }}" class="btn btn-primary pull-right" id="add-new-user">
                            Tambah
                            Technical Publication</a>
                        </div>
                    </div>
                </div>
                <div class="card-body table-wrapper">
                    <div style="min-width: 1000px !important" id="publicationTable"></div>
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
                get: "{{ route('technical_publication.index') }}",
                post: "{{ route('technical_publication.store') }}",
                show: "{{ route('technical_publication.show', ':id') }}",
                edit: "{{ route('technical_publication.edit', ':id') }}",
                delete: "{{ route('technical_publication.destroy', ':id') }}",
            };

            let field = [{
                name: "indexing",
                title: 'No.',
                type: 'number',
                width: '5%',
                filtering: false,
            }, {
                name: "pesawat_id",
                title: 'Aircraft',
                type: "select",
                items: $('.pesawat-data').data('pesawat'),
                valueField: "Id",
                textField: "Name",
            }, {
                name: "name",
                title: 'Document Name',
                type: "text",
            }, {
                name: "description",
                title: 'Description',
                type: "text",
            }, {
                name: "date",
                title: 'Publication Date',
                type: "date"
            }, {
                name: "type",
                type: "select",
                title: "Document Type",
                items: [ {
                        Name: "",
                        Id: null
                    },{
                        Name: "Maintenance Manual",
                        Id: 0
                    },
                    {
                        Name: "Flight Manual",
                        Id: 1
                    },
                    {
                        Name: "Service Bulletin",
                        Id: 2
                    },
                    {
                        Name: "Airworthiness Directive",
                        Id: 3
                    },
                ],
                valueField: "Id",
                textField: "Name"
            }, {
                name: "status",
                type: "select",
                title: "Document Status",
                items: [ {
                        Name: "",
                        Id: null
                    },{
                        Name: "Mandatory",
                        Id: 0
                    },
                    {
                        Name: "Optional",
                        Id: 1
                    },
                    {
                        Name: "Not Applicable",
                        Id: 2
                    },
                ],
                valueField: "Id",
                textField: "Name"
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
                .customEditRow(function(args) {
                    window.location = route.show.replace(':id', args.id);
                })
                .init("#publicationTable");
        });

        reportFormUrl('#report-modal',  'publication', 'report.report.report');
    </script>
@endsection

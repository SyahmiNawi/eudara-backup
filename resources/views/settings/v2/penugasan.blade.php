@extends('layouts.v2.content_admin')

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
    @include('layouts.v2.page_header', ['title' => 'Tetapan Penugasan', 'breadcrumbs' => [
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
                        </div>
                    </div>
                </div>
                <div class="card-body table-wrapper">
                    <div style="min-width: 1000px !important" id="penugasanTable"></div>
                </div>
                <div class="kategori-data" data-kategori="{{ json_encode($kategori) }}"></div>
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
                get: "{{ route('penugasan.index') }}",
                post: "{{ route('penugasan.store') }}",
                update: "{{ route('penugasan.update', ':id') }}",
                delete: "{{ route('penugasan.destroy', ':id') }}",
            };

            let field = [{
                name: "kategori_id",
                title: 'Kategori',
                type: "select",
                items: $('.kategori-data').data('kategori'),
                valueField: "Id",
                textField: "Name",
            }, {
                name: "nama_penugasan",
                title: 'Nama',
                type: "text",
            }, {
                name: "kod_penugasan",
                title: 'Kod',
                type: "text",
            }, {
                name: "active",
                title: 'Aktif',
                type: "select",
                items: [{
                        Name: "",
                        Id: null
                    },
                    {
                        Name: "Tidak",
                        Id: 0
                    },
                    {
                        Name: "Ya",
                        Id: 1
                    },
                ],
                valueField: "Id",
                textField: "Name",
                itemTemplate: function(value, item) {
                    if (value === 0) {
                        return '<label class="label label-table label-danger">Tidak</label>'
                    } else if (value === 1) {
                        return '<label class="label label-table label-success">Ya</label>'
                    }
                }
            }, {
                type: "control",
            }];

            new CGrid()
                .setRoute(route)
                .setField(field)
                .customInsertData(
                    function(insertingClient) {
                        if (insertingClient.kategori_id != '' && insertingClient.nama_penugasan != '' &&
                            insertingClient.kod_penugasan != '') {
                            return axios.post(route.post, insertingClient)
                                .then(function(response) {
                                    notifySuccess(response.data.message);
                                    return response.data.data;
                                }).catch(function(reason) {
                                    $(jsName).jsGrid('onError', reason);
                                    notifyError(reason.response.data);
                                })
                        } else {
                            notifyError('Field cannot be empty');
                        }
                    })
                .init("#penugasanTable");

            reportFormUrl('#report-modal',  'penugasan', 'report.report.report')
        });
    </script>
@endsection


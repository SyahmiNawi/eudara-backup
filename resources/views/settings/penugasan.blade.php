@extends('layouts.app_admin')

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
                        <h4 class="card-title">Tetapan Penugasan</h4>
                        <p class="card-category">Tetapan Penugasan Pengguna Sistem</p>
                    </div>
                    <div class="card-body">
                        <div class="pull-right d-flex">
                            <button id="print_this" class="btn waves-effect waves-light btn-info mr-2"><i class="fa fa-print"></i></button>
                        </div>
                        <br>
                        <div id="penugasanTable"></div>
                    </div>
                    <div class="kategori-data" data-kategori="{{ json_encode($kategori) }}"></div>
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
                        console.log(insertingClient);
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

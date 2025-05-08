@extends('layouts.v2.content_pesawat')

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
    @include('layouts.v2.page_header', [
        'title' => 'Passenger Manifes',
        'breadcrumbs' => [
            [
                'name' => 'List',
                'url' => '#',
                'active' => true,
            ],
        ],
    ])
    <div class="row">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="card custom-card">
                <div class="card-header tw-w-full">
                    <div class="tw-flex tw-w-full tw-justify-between tw-items-center">
                        <div class="card-title">List</div>
                        <div>
                            {{-- <button data-bs-toggle="modal"
                            data-bs-target="#reportModal" class="btn waves-effect waves-light btn-secondary tw-mr-2"><i class="fa fa-print"></i></button>
                            <a href="{{ route('aircraft_status.create') }}" class="btn btn-primary pull-right" id="add-new-user">
                            Tambah
                            Penugasan Pesawat</a> --}}
                        </div>
                    </div>
                </div>
                <div class="card-body table-wrapper">
                    <div style="min-width: 1000px !important" id="passengerTable"></div>
                </div>
                <div class="card-footer">
                    <div>
                        <button class="btn btn-info" id="pengisytiharan">Borang Pengisytiharan</button>
                        <button class="btn btn-info" id="pelepasan">Borang Pelepasan</button>
                        <button class="btn btn-info" id="pengisytiharan_en">Borang Pengisytiharan (ENG)</button>
                        <button class="btn btn-info" id="pelepasan_en">Borang Pelepasan (ENG)</button>
                    </div>
                </div>
            </div>
        </div>
        @php
            $id = request()->route('id');
        @endphp
    </div>
    {{-- @include('report.report_modal') --}}
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
    {{ Html::script('material-pro/js/jsgrid-custom.js') }}
    {{ Html::script('material-pro/plugins/moment/moment.js') }}
    <script>
        $().ready(function() {
            let route = {
                get: "{{ route('passenger_manifest.index', request()->route('id')) }}",
                post: "{{ route('passenger_manifest.store', request()->route('id')) }}",
                update: "{{ route('passenger_manifest.update', ':id') }}",
                delete: "{{ route('passenger_manifest.destroy', ':id') }}",
            };

            let field = [{
                name: "nama",
                title: 'Nama',
                type: "text",
            }, {
                name: "no_kp",
                title: 'No. KP',
                type: "text",
            }, {
                name: "bangsa",
                title: 'Bangsa',
                type: "select",
                items: [{
                        Name: "",
                        Id: null
                    },
                    {
                        Name: "Melayu",
                        Id: 'Melayu'
                    },
                    {
                        Name: "Cina",
                        Id: 'Cina'
                    },
                    {
                        Name: "India",
                        Id: 'India'
                    },
                    {
                        Name: "Orang Asli",
                        Id: 'Orang Asli'
                    }
                ],
                valueField: "Id",
                textField: "Name",
            }, {
                name: "jantina",
                title: 'Jantina',
                type: "select",
                items: [{
                        Name: "",
                        Id: null
                    },
                    {
                        Name: "Lelaki Dewasa",
                        Id: 'Lelaki Dewasa'
                    },
                    {
                        Name: "Perempuan Dewasa",
                        Id: 'Perempuan Dewasa'
                    },
                    {
                        Name: "Kanak-kanak Lelaki",
                        Id: 'Kanak-kanak Lelaki'
                    },
                    {
                        Name: "Kanak-kanak Perempuan",
                        Id: 'Kanak-kanak Perempuan'
                    },
                    {
                        Name: "Bayi",
                        Id: 'Bayi'
                    }
                ],
                valueField: "Id",
                textField: "Name",
            }, {
                name: "type",
                title: 'Jenis',
                type: "text",
            }, {
                name: "berat",
                title: 'Berat',
                type: "text",
            }];

            new CGrid()
                .setRoute(route)
                .setField(field)
                .canInsert(false)
                .canFilter(false)
                .customInsertData(
                    function(insertingClient) {
                        if (insertingClient.nama != '') {
                            return axios.post(route.post, insertingClient)
                                .then(function(response) {
                                    notifySuccess(response.data.message);
                                    return response.data.data;
                                }).catch(function(reason) {
                                    $(jsName).jsGrid('onError', reason);
                                    notifyError(reason.response.data);
                                })
                        } else {
                            notifyError('Nama cannot be empty');
                        }
                    })
                .init("#passengerTable");
        });

        $('#pengisytiharan').click(function() {
            var win = window.open("{{ route('passenger_manifest.pengisytiharan', $id) }}");
            if (win) {
                //Browser has allowed it to be opened
                win.focus();
            } else {
                //Browser has blocked it
                alert('Please allow popups for this website');
            }
        });

        $('#pelepasan').click(function() {

            var win2 = window.open("{{ route('passenger_manifest.pelepasan', $id) }}");
            if (win2) {
                //Browser has allowed it to be opened
                win2.focus();
            } else {
                //Browser has blocked it
                alert('Please allow popups for this website');
            }
        });

        $('#pengisytiharan_en').click(function() {
            var win = window.open("{{ route('passenger_manifest.pengisytiharan_en', $id) }}");
            if (win) {
                //Browser has allowed it to be opened
                win.focus();
            } else {
                //Browser has blocked it
                alert('Please allow popups for this website');
            }
        });

        $('#pelepasan_en').click(function() {

            var win2 = window.open("{{ route('passenger_manifest.pelepasan_en', $id) }}");
            if (win2) {
                //Browser has allowed it to be opened
                win2.focus();
            } else {
                //Browser has blocked it
                alert('Please allow popups for this website');
            }
        });
    </script>
@endsection

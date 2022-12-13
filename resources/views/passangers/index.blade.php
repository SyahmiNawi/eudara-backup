@extends('layouts.app_new')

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
                        <h4 class="card-title">Passenger Manifest</h4>
                        <p class="card-category">{{ $permohonan->no_permohonan }}</p>
                    </div>
                    <div class="card-body">
                        <div id="passengerTable"></div>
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
        </div>
    </div>
    @php
        $id = request()->route('id');
    @endphp
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
{{ Html::script('material-pro/js/jsgrid-custom.js') }}
{{ Html::script('js/report.js') }}
{{ Html::script('material-pro/plugins/moment/moment.js') }}
{{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
    <script>

        $().ready(function () {
            let route = {
                get: "{{ route('passenger_manifest.index', request()->route('id')) }}",
                post: "{{ route('passenger_manifest.store', request()->route('id')) }}",
                update: "{{ route('passenger_manifest.update', ':id') }}",
                delete: "{{ route('passenger_manifest.destroy', ':id') }}",
            };

            let field = [
            {
                name: "nama",
                title: 'Nama',
                type: "text",
            },{
                name: "no_kp",
                title: 'No. KP',
                type: "text",
            },{
                name: "bangsa",
                title: 'Bangsa',
                type: "select",
                items: [
                    { Name: "", Id: null },
                    { Name: "Melayu", Id: 'Melayu' },
                    { Name: "Cina", Id: 'Cina' },
                    { Name: "India", Id: 'India' },
                    { Name: "Orang Asli", Id: 'Orang Asli' }
                ],
                valueField: "Id",
                textField: "Name",
            },{
                name: "jantina",
                title: 'Jantina',
                type: "select",
                items: [
                    { Name: "", Id: null },
                    { Name: "Lelaki Dewasa", Id: 'Lelaki Dewasa' },
                    { Name: "Perempuan Dewasa", Id: 'Perempuan Dewasa' },
                    { Name: "Kanak-kanak Lelaki", Id: 'Kanak-kanak Lelaki' },
                    { Name: "Kanak-kanak Perempuan", Id: 'Kanak-kanak Perempuan' },
                    { Name: "Bayi", Id: 'Bayi' }
                ],
                valueField: "Id",
                textField: "Name",
            },{
                name: "type",
                title: 'Jenis',
                type: "text",
            },{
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
                        if(insertingClient.nama != '')
                        {
                            return axios.post(route.post, insertingClient)
                                .then(function (response) {
                                    notifySuccess(response.data.message);
                                    return response.data.data;
                                }).catch(function (reason) {
                                    $(jsName).jsGrid('onError', reason);
                                    notifyError(reason.response.data);
                                })
                        } else
                        {
                            notifyError('Nama cannot be empty');
                        }
                    })
                .init("#passengerTable");
        });

        $('#pengisytiharan').click(function(){
            var win = window.open("{{ route('passenger_manifest.pengisytiharan', $id)}}");
            if (win) {
                //Browser has allowed it to be opened
                win.focus();
            } else {
                //Browser has blocked it
                alert('Please allow popups for this website');
            }
        });

        $('#pelepasan').click(function(){

            var win2 = window.open("{{ route('passenger_manifest.pelepasan', $id)}}");
            if (win2) {
                //Browser has allowed it to be opened
                win2.focus();
            } else {
                //Browser has blocked it
                alert('Please allow popups for this website');
            }
        });

        $('#pengisytiharan_en').click(function(){
            var win = window.open("{{ route('passenger_manifest.pengisytiharan_en', $id)}}");
            if (win) {
                //Browser has allowed it to be opened
                win.focus();
            } else {
                //Browser has blocked it
                alert('Please allow popups for this website');
            }
        });

        $('#pelepasan_en').click(function(){

            var win2 = window.open("{{ route('passenger_manifest.pelepasan_en', $id)}}");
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

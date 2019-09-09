@extends('layouts.app_new')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme.min.css') }}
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
                        <h4 class="card-title">Casualty Manifest</h4>
                        <p class="card-category">{{ \Carbon\Carbon::parse($permohonan->tarikh_penugasan)->format('Y/m')}}/{{$permohonan->penugasan[0]->kod_penugasan}}/{{ $permohonan->id + 1000 }}</p>
                    </div>
                    <div class="card-body">
                        <div id="casualtyTable"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
    {{ Html::script('material-pro/js/jsgrid-custom.js') }}
    <script>

        $().ready(function () {
            let route = {
                get: "{{ route('casualty_manifest.index', request()->route('id')) }}",
                post: "{{ route('casualty_manifest.store', request()->route('id')) }}",
                update: "{{ route('casualty_manifest.update', ':id') }}",
                delete: "{{ route('casualty_manifest.destroy', ':id') }}"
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
                name: "keadaan",
                title: 'Keadaan',
                type: "select",
                items: [
                    { Name: "", Id: null },
                    { Name: "Cedera", Id: 'Cedera' },
                    { Name: "Parah", Id: 'Parah' },
                    { Name: "Mati", Id: 'Mati' },
                ],
                valueField: "Id",
                textField: "Name",
            },{
                name: "berat",
                title: 'Berat',
                type: "text",
            },{
                type: "control",
            }];

            jsgridTable
                .setRoute(route)
                .setField(field)
                .customInsertData(
                    function(insertingClient) {
                        if(insertingClient.nama != '')
                        {
                            return axios.post(routes.post, insertingClient)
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
                .init("#casualtyTable");
        });
</script>
@endsection
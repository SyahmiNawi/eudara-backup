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
                        <h4 class="card-title">Tetapan Jawatan</h4>
                        <p class="card-category">Tetapan Jawatan Pengguna Sistem</p>
                    </div>
                    <div class="card-body">
                        <div id="jawatanTable"></div>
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
                get: "{{ route('jawatan.index') }}",
                post: "{{ route('jawatan.store') }}",
                update: "{{ route('jawatan.update', ':id') }}",
                delete: "{{ route('jawatan.destroy', ':id') }}",
            };

            let field = [
            {
                name: "kod",
                title: 'Kod',
                type: "text",
            },{
                name: "nama",
                title: 'Nama',
                type: "text",
            }, {
                type: "control",
            }];

            jsgridTable
                .setRoute(route)
                .setField(field)
                .customInsertData(
                    function(insertingClient) {
                        if(insertingClient.nama != '' && insertingClient.kod != '')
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
                            notifyError('Field cannot be empty');
                        }
                    })
                .init("#jawatanTable");
        });
</script>
@endsection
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
                        <h4 class="card-title">Pesawat</h4>
                        <p class="card-category">Tetapan Pesawat</p>
                    </div>
                    <div class="card-body">
                        <div id="pesawatTable"></div>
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
                get: "{{ route('pesawat.index') }}",
                post: "{{ route('pesawat.store') }}",
                update: "{{ route('pesawat.update', ':id') }}",
                delete: "{{ route('pesawat.destroy', ':id') }}",
            };

            let field = [
            {
                name: "nama_pesawat",
                title: 'Nama Pesawat',
                type: "text",
            },{
                name: "isy_panggilan",
                title: 'Isyarat Panggilan',
                type: "text",
            },{
                type: "control",
            }];

            new CGrid()
                .setRoute(route)
                .setField(field)
                .customInsertData(
                    function(insertingClient) {
                        if(insertingClient.nama_pesawat != '' && insertingClient.isy_panggilan != '')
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
                            notifyError('Field cannot be empty');
                        }
                    })
                .init("#pesawatTable");
        });
</script>
@endsection
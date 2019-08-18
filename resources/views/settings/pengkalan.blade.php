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
                    <div class="card-body">
                        <h4 class="card-title">GRED</h4>
                        <div id="pengkalanTable"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('users.create_modal')
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
    {{ Html::script('material-pro/js/jsgrid-custom.js') }}
    <script>

        $().ready(function () {
            let route = {
                get: "{{ route('pengkalan.index') }}",
                post: "{{ route('pengkalan.store') }}",
                update: "{{ route('pengkalan.update', ':id') }}",
                delete: "{{ route('pengkalan.destroy', ':id') }}",
            };

            let field = [
            {
                name: "nama",
                title: 'Nama',
                type: "text",
                width: '30%'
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
                            notifyError('Field cannot be empty');
                        }
                    })
                .init("#pengkalanTable");
        });
</script>
@endsection
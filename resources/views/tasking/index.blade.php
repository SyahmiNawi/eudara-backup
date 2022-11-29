@extends('layouts.app_readiness')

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
                        <h4 class="card-title">Tasking Scheduler</h4>
                        <p class="card-category">Tasking Scheduler Sistem</p>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('tasking.create') }}" class="btn btn-primary pull-right"
                            id="add-new-user">
                            Tambah
                            Tasking Scheduler</a>
                        <br>
                        <div id="taskingTable"></div>
                    </div>
                    <div class="pesawat-data" data-pesawat="{{ json_encode($pesawats) }}"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/moment/moment.js') }}
    {{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
    {{ Html::script('material-pro/js/jsgrid-custom.js') }}
    <script>
        $().ready(function() {
            let route = {
                get: "{{ route('tasking.index') }}",
                post: "{{ route('tasking.store') }}",
                edit: "{{ route('tasking.edit', ':id') }}",
                show: "{{ route('tasking.show', ':id') }}",
                delete: "{{ route('tasking.destroy', ':id') }}",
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
                title: 'Call Sign',
                type: "text",
                itemTemplate: function(value, item) {
                    return item['pesawat']['isy_panggilan']
                },
                filtering: false,
            }, {
                name: "etd",
                title: 'ETD',
                type: "date"
            },
            {
                name: "crew",
                title: 'Crew',
                type: "text",
                itemTemplate: function(value, item) {
                    let data = ''
                    item.crews.forEach(element => {
                        console.log(element);
                        data = data + element.user.jawatans.kod + ' ' + element.user.nama + '<br>'
                    });

                    return data
                }

            }, {
                name: "route",
                title: 'Route',
                type: "text",
            },  {
                name: "remarks",
                title: 'Remarks',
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
                .init("#taskingTable");
        });
    </script>
@endsection

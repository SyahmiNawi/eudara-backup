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
                        <h4 class="card-title">Mission Brief</h4>
                        <p class="card-category">-</p>
                    </div>
                    <div class="card-body">
                        <div id="briefTable"></div>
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
                get: "{{ route('mission_brief.index') }}",
            };

            let field = [{
                name: "indexing",
                title: '#',
                type: 'number',
                width: '1%',
                filtering: false,
            },
            {
                type: "control",
                deleteButton: false,
                editButton: false,
                itemTemplate: function(value, item) {
                    var $result = jsGrid.fields.control.prototype.itemTemplate.apply(this, arguments);
                    var $myButton = $('<a href="permohonan/' + item['id'] + '" rel="tooltip" title="Lihat Permohonan" class="btn btn-default btn-link btn-sm">\
                                <i class="material-icons">visibility</i>\
                            </a>');
                    return $result.add($myButton);
                }
            }];

            jsgridTable
                .setRoute(route)
                .canInsert(false)
                .canEdit(false)
                .setField(field)
                .init("#briefTable");
        });
</script>
@endsection
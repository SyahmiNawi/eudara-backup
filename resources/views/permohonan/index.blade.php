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
                    <h4 class="card-title">Permohonan Pesawat</h4>
                    <p class="card-category">Senarai Permohonan Bantuan Udara</p>
                </div>
                    <div class="card-body">
                        <div class="agensi-data" data-agensi="{{ json_encode($agensis) }}"></div>
                        <div id="permohonanTable"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
    {{ Html::script('material-pro/js/jsgrid-custom.js') }}
    {{ Html::script('material-pro/plugins/moment/moment.js') }}
    <script>

        $().ready(function () {
            let route = {
                get: "{{ route('permohonan.index') }}",
                post: "{{ route('permohonan.store') }}",
                update: "{{ route('permohonan.update', ':id') }}",
                delete: "{{ route('permohonan.destroy', ':id') }}",
            };

            let field = [{
                name: "indexing",
                title: 'No.',
                type: 'number',
                width: '5%',
                filtering: false,
            },
            {
                name: "tarikh_penugasan",
                title: 'Tarikh / Masa',
                type: "text",
                itemTemplate: function (value, item) {
                    return moment(item['tarikh_penugasan'],"YYYY-MM-DD").format("DD-MM-YYYY") + ' / ' + item['masa_penugasan']
                },
                sorting: false
            },
            {
                name: "penugasan",
                title: 'Penugasan',
                type: "text",
                itemTemplate: function (value, item) {
                    var text = '';
                    item['penugasan'].forEach(function(entry) {
                        text = text + entry['nama_penugasan'] + '<br>';
                    });
                    return text;
                },
                filtering: false,
                sorting: false
            },{
                name: "pemohon.nama",
                title: 'Pemohon',
                type: "text",
                filtering: false,
                sorting: false
            },
            {
                name: "agensi_id",
                title: 'Agensi',
                type: "select",
                items: $('.agensi-data').data('agensi'),
                valueField: "Id",
                textField: "Name",
            },
            {
                name: "negeri.negeri",
                title: 'Negeri',
                type: "text",
                filtering: false,
                sorting: false
            },{
                name: "status",
                type: "select",
                title: "Status Permohonan",
                items: [
                    {Name: "", Id: null},
                    {Name: "Baru", Id: 0},
                    {Name: "Sokongan", Id: 1},
                    {Name: "Peraku", Id: 2},
                    {Name: "Lulus TKP(O)", Id: 3},
                    {Name: "Lulus", Id: 4},
                    {Name: "Tidak Sokong", Id: 5},
                    {Name: "Tidak Peraku", Id: 6},
                    {Name: "Tidak Lulus", Id: 7},
                    {Name: "Selesai", Id: 8},
                    {Name: "Batal", Id: 9},
                ],
                valueField: "Id",
                textField: "Name",
                itemTemplate: function (value, item) {
                    if (value === 0) {
                        return '<label class="label label-table label-danger">Baru</label>'
                    } else if (value === 1) {
                        return '<label class="label label-table label-warning">Sokongan</label>'
                    } else if (value === 2) {
                        return '<label class="label label-table label-warning">Peraku</label>'
                    } else if (value === 3) {
                        return '<label class="label label-table label-warning">Lulus TKP(O)</label>'
                    } else if (value === 4) {
                        return '<label class="label label-table label-success">Lulus</label>'
                    } else if (value === 5) {
                        return '<label class="label label-table label-danger">Tidak Sokong</label>'
                    } else if (value === 6) {
                        return '<label class="label label-table label-danger">Tidak Peraku</label>'
                    } else if (value === 7) {
                        return '<label class="label label-table label-danger">Tidak Lulus</label>'
                    } else if (value === 8) {
                        return '<label class="label label-table label-primary">Selesai</label>'
                    } else if (value === 9) {
                        return '<label class="label label-table label-danger">Batal</button>'
                    }
                }
            },{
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

            new CGrid()
                .setRoute(route)
                .canInsert(false)
                .canEdit(false)
                .setField(field)
                .init("#permohonanTable");
        });
</script>
@endsection

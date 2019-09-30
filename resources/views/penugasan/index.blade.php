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
                        <h4 class="card-title">Penugasan Pesawat</h4>
                        <p class="card-category">-</p>
                    </div>
                    <div class="card-body">
                        <div id="penugasanTable"></div>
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
                get: "{{ route('penugasan_pesawat.index') }}",
            };

            let field = [{
                name: "indexing",
                title: '#',
                type: 'number',
                width: '1%',
                filtering: false,
            },{
                name: "rujukan",
                title: 'No. Rujukan',
                type: "text",
                itemTemplate: function (value, item) {
                    permohonan = item['permohonan'];
                    date = permohonan['tarikh_penugasan'];
                    date = date.slice(0,7).replace('-','/') + '/' + permohonan['penugasan'][0]['kod_penugasan'] + '/' + (permohonan['id'] + 1000);
                    return date;
                },
                sorting: false
            },
            {
                name: "permohonan.penugasan",
                title: 'Penugasan',
                type: "text",
                itemTemplate: function (value, item) {
                    var text = '';
                    item['permohonan']['penugasan'].forEach(function(entry) {
                        text = text + entry['nama_penugasan'] + '<br>';
                    });
                    return text;
                },
                filtering: false,
                sorting: false
            },
            {
                name: "tugas_pesawat.penugasan_pesawat.permohonan.tarikh_penugasan",
                title: 'Tarikh / Masa',
                type: "text",
                itemTemplate: function (value, item) {
                    permohonan = item['permohonan'];
                    return permohonan['tarikh_penugasan'] + ' / ' + permohonan['masa_penugasan']
                },
                sorting: false
            },
            {
                name: "permohonan.lokasi.lokasi",
                title: 'Lokasi',
                type: "text",
                itemTemplate: function (value, item) {
                    console.log(item);
                    permohonan = item['permohonan'];
                    return permohonan['lokasi'][0]['lokasi']
                },
                sorting: false
            },
            {
                name: "tugas_pesawat.penugasan_pesawat.permohonan.agensi.nama",
                title: 'Pemohon',
                type: "text",
                itemTemplate: function (value, item) {
                    permohonan = item['permohonan'];
                    return permohonan['agensi']['nama'] + ' ' + permohonan['negeri']['negeri']
                },
                sorting: false
            },{
                name: "permohonan.status",
                type: "select",
                title: "Status Permohonan",
                items: [
                    {Name: "", Id: null},
                    {Name: "Baru", Id: 0},
                    {Name: "Dalam Semakan", Id: 1},
                    {Name: "Diluluskan", Id: 2},
                    {Name: "Selesai", Id: 3},
                ],
                valueField: "Id",
                textField: "Name",
                itemTemplate: function (value, item) {
                    if (value === 0) {
                        return '<button type="button" class="btn btn-danger btn-sm">Baru</button>'
                    } else if (value === 1) {
                        return '<button type="button" class="btn btn-warning btn-sm">Sokongan</button>'
                    } else if (value === 2) {
                        return '<button type="button" class="btn btn-warning btn-sm">Peraku</button>'
                    } else if (value === 3) {
                        return '<button type="button" class="btn btn-warning btn-sm">Lulus TKP(O)</button>'
                    } else if (value === 4) {
                        return '<button type="button" class="btn btn-success btn-sm">Lulus</button>'
                    } else if (value === 5) {
                        return '<button type="button" class="btn btn-danger btn-sm">Tidak Sokong</button>'
                    } else if (value === 6) {
                        return '<button type="button" class="btn btn-danger btn-sm">Tidak Peraku</button>'
                    } else if (value === 7) {
                        return '<button type="button" class="btn btn-danger btn-sm">Tidak Lulus</button>'
                    } else if (value === 8) {
                        return '<button type="button" class="btn btn-primary btn-sm">Selesai</button>'
                    } else if (value === 9) {
                        return '<button type="button" class="btn btn-danger btn-sm">Selesai</button>'
                    }
                }
            },{
                name: "status",
                type: "select",
                title: "Status Penugasan",
                items: [
                    {Name: "", Id: null},
                    {Name: "Baru", Id: 0},
                    {Name: "Diluluskan", Id: 1},
                ],
                valueField: "Id",
                textField: "Name",
                itemTemplate: function (value, item) {
                    if (value === 0) {
                        return '<button type="button" class="btn btn-danger btn-sm">Baru</button>'
                    } else if (value === 1) {
                        return '<button type="button" class="btn btn-danger btn-sm">Tidak Lulus</button>'
                    }
                }
            },
            {
                type: "control",
                deleteButton: false,
                editButton: false,
                width: '5%',
                itemTemplate: function(value, item) {
                    permohonan = item['permohonan'];
                    pesawat = item['pesawat'];
                    var $result = jsGrid.fields.control.prototype.itemTemplate.apply(this, arguments);
                    var $myButton = $('<br><div class="dropdown mt-2 mb-2">\
                              <button class="btn btn-info btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">\
                                Tindakan\
                              </button>\
                              <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">\
                                <a class="dropdown-item" href="permohonan/' + permohonan['id'] +'">Lihat Permohonan</a>\
                                <a class="dropdown-item" href="permohonan/' + permohonan['id'] +'/penugasan_pesawat/show">Penugasan Pesawat</a>\
                                <a class="dropdown-item" href="tugas_pesawat/' + pesawat['id'] +'/mission_brief/show">Mission Brief</a>\
                              </div>\
                            </div><br>');
                    return $result.add($myButton);
                }
            }];

            new CGrid()
                .setRoute(route)
                .canInsert(false)
                .canEdit(false)
                .canFilter(false)
                .setField(field)
                .init("#penugasanTable");
        });
</script>
@endsection
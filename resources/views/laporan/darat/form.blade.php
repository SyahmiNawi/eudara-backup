@extends('layouts.app_new')

@section('styles')
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <style type="text/css">
        .select-control {
            height: 36px !important;
        }

        .mt-0 {
            margin-top: 0px !important;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-9">
                <div class="card">
                    @if(isset($permohonan->laporan_darat))
                        {!! Form::model($permohonan->laporan_darat, ['url' => route('laporan_darat.update', $permohonan->laporan_darat->id), 'class' => 'form form-need-loading', 'id' => 'form-laporan_darat']) !!}
                        {{ method_field('PATCH') }}
                    @else
                        {!!  Form::open(['url' => route('laporan_darat.store', $id), 'class' => 'form form-need-loading', 'id' => 'form-laporan_darat']) !!}
                    @endif
                    <div class="card-header card-header-primary">
                        <h4 class="card-title">LAPORAN PASKUB</h4>
                        <p class="card-category">Sila Penuhkan Ruangan Dibawah</p>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label class="title h5">A. PERIHAL TUGAS</label>
                                </div>
                                <div class="form-group">
                                    <h6>1. Jenis Tugasan :</h6>
                                    <h4>{{ $permohonan->penugasan[0]->kategori }} - {{ $permohonan->penugasan[0]->nama_penugasan }}</h4>
                                </div>
                                <div class="form-group">
                                    <h6>2. Tarikh dan Masa Diterima :</h6>
                                    <h4>{{ \Carbon\Carbon::parse($permohonan->tarikh_penugasan)->format('d F Y') }} / {{ $permohonan->masa_penugasan }}</h4>
                                </div>
                                <div class="form-group">
                                    <h6>3. Nama Pemohon / Balai / Negeri :</h6>
                                    <h4>
                                        @foreach ($permohonan->pemohon->roles as $index => $role)
                                            {{ ($index > 0? ', ' : '') . $role->display_name }}
                                        @endforeach
                                        {{ $permohonan->pemohon->nama }} / {{ $permohonan->pemohon->negeris->negeri ?? '-' }}</h4>
                                </div>
                                <div class="form-group">
                                    <h6>4. Lokasi Kejadian :</h6>
                                    <h4>{{ $permohonan->lokasi[0]->lokasi }}</h4>
                                </div>
                                <div class="form-group"> <!-- 5. Keterangan Operasi -->
                                    <h6>5. Keterangan Operasi :</h6>
                                    <textarea class="form-control" rows="3" name="keterangan" id="keterangan">{{ $permohonan->laporan_darat->keterangan ?? '' }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label class="title h5">B. REPORT DETAILS :</label>
                                </div>
                                <div class="row pb-3">
                                    <div class="col-md-12">
                                        <div class="form-group"><!-- 7. Kenderaan Jentera Yang Digunakan : -->
                                            <h6>1. Kenderaan Jentera Yang Digunakan :</h6>
                                        </div>
                                        <div class="col-md-12 pl-0 pr-0" id="jentera_section">

                                        </div>
                                        <div class="col-md-12 pl-0">
                                            <br>
                                            <button type="button" class="btn btn-primary btn-sm" id="add_jentera"><i class="material-icons">add</i> Tambah</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row pb-3">
                                    <div class="col-md-12">
                                        <div class="form-group"><!-- 8. Penglibatan Pegawai : -->
                                            <h6>2. Penglibatan Pegawai :</h6>
                                        </div>
                                        <div class="col-md-12 pl-0 pr-0" id="pegawai_section">

                                        </div>
                                        <div class="col-md-12 pl-0">
                                            <br>
                                            <button type="button" class="btn btn-primary btn-sm" id="add_pegawai"><i class="material-icons">add</i> Tambah</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="title h5">C. BUTIRAN MANGSA (Jika Ada)</label>
                                </div>
                                <div class="row pb-3">
                                    <div class="col-md-12">
                                        <div class="col-md-12 pl-0 pr-0" id="mangsa_section">

                                        </div>
                                        <div class="col-md-12 pl-0">
                                            <br>
                                            <button type="button" class="btn btn-primary btn-sm" id="add_mangsa"><i class="material-icons">add</i> Tambah</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="title h5">D. PERALATAN YANG DIGUNAKAN :</label>
                                </div>
                                <div class="row pb-3">
                                    <div class="col-md-12">
                                        <div class="col-md-12 pl-0 pr-0" id="peralatan_section">

                                        </div>
                                        <div class="col-md-12 pl-0">
                                            <br>
                                            <button type="button" class="btn btn-primary btn-sm" id="add_peralatan"><i class="material-icons">add</i> Tambah</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="row">
                            <div class="col">
                            <button type="submit" class="btn btn-success">{{ isset($permohonan->laporan_darat) ? 'Kemaskini' : 'Hantar'}}</button>
                            </div>
                        </div>
                    </div>
                    {{ Form::close() }}
                </div>
                </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Pangkalan</h6>
                        <h4 class="card-subtitle mb-2 text-muted text-success">{{$permohonan->pengkalan->nama ?? '-' }}</h4>
                        <h6 class="card-title">No. Rujukan</h6>
                        <h4 class="card-subtitle mb-2 text-muted text-success">{{$permohonan->no_permohonan }}</h4>
                        <h6 class="card-title">Tarikh</h6>
                        <h4 class="card-subtitle mb-2 text-muted text-success">{{ \Carbon\Carbon::parse($permohonan->tarikh_penugasan)->format('d F Y') }}</h4>
                        <hr>
                        @permission('papar_permohonan')
                        <a href="{{ route('permohonan.show', $permohonan->id)}}"><button type="button" class="btn btn-default btn-block btn-sm">Maklumat Permohonan</button></a>
                        @endpermission
                        @permission('papar_penugasan')
                        <a href="{{ route('penugasan_pesawat.show', $permohonan->id)}}"><button type="button" class="btn btn-default btn-block btn-sm">Penugasan Pesawat</button></a>
                        @endpermission
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('scripts')
{{ Html::script('material-pro/plugins/moment/moment.js') }}
{{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
{{ Html::script('js/tinymce/js/tinymce/tinymce.min.js') }}
{{ Html::script('scripts/tinymce.js') }}
<script>
    let route = {
                addMangsa: "{{ route('ajax.app.mangsa_add') }}",
                addPegawai: "{{ route('ajax.app.darat_add') }}",
                addPeralatan: "{{ route('ajax.app.peralatan_add') }}",
                addJentera: "{{ route('ajax.app.jentera_add') }}",
            };

    let id = {{ $permohonan->laporan_darat->id ?? 0 }};
    $( document ).ready(function() {
        editor_config.selector = '#keterangan';
        tinymce.init(editor_config);
        if(id != 0)
        {
            addMangsa(id);
            addPegawai(id);
            addPeralatan(id);
            addJentera(id);
        }
    });

    $('.container-fluid').on('click', '.delete-icon', function () {
        $(this).closest('.set-relative').remove();
    });

    $( "#add_peralatan" ).click(function() {
        addPeralatan(0);
    });

    $( "#add_mangsa" ).click(function() {
        addMangsa(0);
    });

    $( "#add_jentera" ).click(function() {
        addJentera(0);
    });

    $( "#add_pegawai" ).click(function() {
        addPegawai(0);
    });

    function addPeralatan(permohonan){
        axios.get(route.addPeralatan + '?id=' + permohonan)
            .then(function(response) {
                $('#peralatan_section').append(response.data);
            });
    }

    function addMangsa(permohonan){
        axios.get(route.addMangsa + '?id=' + permohonan)
            .then(function(response) {
                $('#mangsa_section').append(response.data);
            });
    }

    function addPegawai(permohonan){
        axios.get(route.addPegawai + '?id=' + permohonan)
            .then(function(response) {
                $('#pegawai_section').append(response.data);
            });
    }

    function addJentera(permohonan){
        axios.get(route.addJentera + '?id=' + permohonan)
            .then(function(response) {
                $('#jentera_section').append(response.data);
            });
    }

</script>
@endsection

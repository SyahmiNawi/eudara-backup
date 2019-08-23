@extends('layouts.app_new')

@section('styles')
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <style type="text/css">
        .select-control {
            height: 36px !important;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    @if(isset($permohonan))
                        {!! Form::model($permohonan, ['url' => route('permohonan.update', $permohonan->id), 'class' => 'form form-need-loading', 'id' => 'form-permohonan', 'enctype' => 'multipart/form-data' ]) !!}
                    @else
                        {!!  Form::open(['url' => route('permohonan.store'), 'class' => 'form form-need-loading', 'id' => 'form-permohonan', 'enctype' => 'multipart/form-data']) !!}
                    @endif
                    <div class="card-header card-header-primary">
                        <h4 class="card-title">PERMOHONAN BANTUAN UDARA</h4>
                        <p class="card-category">Sila Penuhkan Ruangan Dibawah</p>
                    </div>
                    <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <h4 class="title">1. Permohonan Dari Agensi/Bahagian/Negeri</h4>
                                    <div class="clearfix">&nbsp;</div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label for="agensi_id" class="title">Agensi/Bahagian</label>
                                        {!! Form::select('agensi_id', isset($agensis) ? $agensis : [], isset($permohonan->agensi_id) ? $permohonan->agensi_id : null, ['class' => 'form-control serialize-input', 'id' => 'agensi_id', 'title' => 'Please Select Agensi', 'required' => 'required']) !!}
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label>Negeri</label>
                                        {!! Form::select('agensi_id', isset($negeris) ? $negeris : [], isset($permohonan->negeri_id) ? $permohonan->negeri_id : null, ['class' => 'form-control serialize-input', 'id' => 'negeri_id', 'title' => 'Please Select Negeri', 'required' => 'required']) !!}
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row"> <!-- Jenis Penugasan -->
                                <div class="col-md-12">
                                     <div class="form-group">
                                      <h4 class="title">2. Jenis Penugasan</h4>
                                    </div>
                                </div>
                                <div class="col-md-12" id="penugasan_section">
                                    
                                </div>
 
                            </div>
                            <br>
                            <div class="row"> <!-- Bilangan Penumpang/Pengiring -->
                                <div class="col-md-12">
                                    <h4 class="title">3. Bilangan Penumpang/Pengiring</h4>
                                </div>
                                <div class="col-md-12"  id="penumpang_section">
                                    
                                </div>
                                
                                <div class="col">
                                    <button type="button" class="btn btn-primary btn-sm" id="add_penumpang"><i class="material-icons">add</i> Tambah</button>
                                </div>
                            </div>
                            <br>
                            <div class="row"> <!-- Bilangan Kasualti -->
                                <div class="col-md-12">
                                    <h4 class="title">4. Bilangan Kasualti</h4>
                                </div>
                                <div class="col-md-12"  id="kasualti_section">
                                    
                                </div>
                                <div class="col">
                                    <button type="button" class="btn btn-primary btn-sm" id="add_kasualti"><i class="material-icons">add</i> Tambah</button>
                                </div>
                            </div>
                            <br>
                            <div class="row"> <!-- Maklumat Barang -->
                                <div class="col-md-12">
                                    <h4 class="title">5. Maklumat Barang</h4>
                                </div>
                                <div class="col-md-12"  id="barang_section">
                                    
                                </div>
                                <div class="col">
                                    <button type="button" class="btn btn-primary btn-sm" id="add_barang"><i class="material-icons">add</i> Tambah</button>
                                </div>
                            </div>
                            <br>
                            <div class="row"> <!-- Keterangan Penugasan -->
                                <div class="col-md-12">
                                    <h4 class="title" for="keterangan_penugasan">6. Keterangan Penugasan</h4>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        {!! Form::textarea('keterangan_penugasan', null, ['class' => 'form-control serialize-input','rows' => 3, 'id' => 'keterangan_penugasan', 'required' => 'required']) !!}
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row"><!-- Lokasi / Destinasi Penugasan -->
                                <div class="col-md-12">
                                    <h4 class="title">7. Lokasi / Destinasi Penugasan:</h4>
                                </div>
                                <div class="col-md-12"  id="lokasi_section">
                                    
                                </div>
                                <div class="col">
                                    <button type="button" class="btn btn-primary btn-sm" id="add_lokasi"><i class="material-icons">add</i> Tambah</button>
                                </div>
                            </div>
                            <br>
                            <div class="row"> <!-- Tarikh / Masa Penugasan -->
                                <div class="col-md-12">
                                    <h4 class="title">8. Tarikh &amp; Masa Penugasan</h4>
                                </div>
                                <br><br>
                                <div class="col-md-12"  id="lokasi_section">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="title">Tarikh Penugasan</label>
                                                {!! Form::text('tarikh_penugasan', null, ['class' => 'form-control serialize-input', 'id' => 'tarikh_penugasan', 'required' => 'required']) !!}
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="title">Masa Penugasan</label>
                                                {!! Form::text('masa_penugasan', null, ['class' => 'form-control serialize-input', 'id' => 'masa_penugasan', 'required' => 'required']) !!}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row"> <!-- Maklumat Tambahan -->
                                <div class="col-md-12">
                                    <h4>9. Maklumat Tambahan (Jika ada) :</h4>
                                </div>
                                <br><br>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>No. Rujukan Surat</label>
                                        {!! Form::text('rujukan_surat', null, ['class' => 'form-control serialize-input', 'id' => 'rujukan_surat']) !!}
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="title">Tarikh Surat</label>
                                        {!! Form::text('tarikh_rujukan', null, ['class' => 'form-control serialize-input', 'id' => 'tarikh_rujukan']) !!}
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Penglibatan Agensi Lain</label>
                                        {!! Form::select('penglibatan_agensi', isset($agensis) ? $agensis : [], isset($permohonan->penglibatan_agensi) ? $permohonan->penglibatan_agensi : null, ['class' => 'form-control serialize-input select-control', 'id' => 'penglibatan_agensi', 'title' => 'Please Select Agensi']) !!}
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <label>Muat naik surat rujukan</label>
                                        {!! Form::file('file_rujukan') !!}
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row"> <!-- Lain-lain Maklumat -->
                                <div class="col-md-12">
                                    <h4>10. Lain-lain Maklumat</h4>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        {!! Form::textarea('matlumat_lain', null, ['class' => 'form-control serialize-input','rows' => 3, 'id' => 'matlumat_lain']) !!}
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row"> <!-- Pegawai Di Lokasi / Operasi Untuk Dihubungi -->
                                <div class="col-md-12">
                                    <h4 class="title">11. Pegawai Di Lokasi / Operasi Untuk Dihubungi :</h4>
                                </div>
                                <div class="col-md-12"  id="pegawai_section">
                                    
                                </div>
                                <div class="col">
                                    <button type="button" class="btn btn-primary btn-sm" id="add_pegawai"><i class="material-icons">add</i> Tambah</button>
                                </div>
                            </div>
                    </div>
                    <br>
                    <div class="card-footer">
                        <div class="row">
                            <div class="col">
                                <button type="submit" class="btn btn-success">Hantar</button>
                            </div>
                        </div>
                    </div>
                    {{ Form::close() }}
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
{{ Html::script('material-pro/plugins/moment/moment.js') }}
{{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
<script>
    let route = {
                addPenumpang: "{{ route('ajax.app.penumpang_add') }}",
                addKasualti: "{{ route('ajax.app.kasualti_add') }}",
                addBarang: "{{ route('ajax.app.barang_add') }}",
                addLokasi: "{{ route('ajax.app.lokasi_add') }}",
                addPegawai: "{{ route('ajax.app.pegawai_add') }}",
                addPenugasan: "{{ route('ajax.app.penugasan_add') }}"
            };

    $( document ).ready(function() {
        addPenugasan();
        addLokasi();

        $('#tarikh_penugasan').bootstrapMaterialDatePicker({
                format: 'YYYY-MM-DD',
                time: false
            });

        $('#tarikh_rujukan').bootstrapMaterialDatePicker({
                format: 'YYYY-MM-DD',
                time: false
            });

        $('#masa_penugasan').bootstrapMaterialDatePicker({
                format: 'HH:mm',
                date: false,
                time: true
            });
    });

    $( "#add_penumpang" ).click(function() {
        addPenumpang();
    });

    $( "#add_kasualti" ).click(function() {
        addKasualti();
    });

    $( "#add_barang" ).click(function() {
        addBarang();
    });

    $( "#add_lokasi" ).click(function() {
        addLokasi();
    });

    $( "#add_pegawai" ).click(function() {
        addPegawai();
    });

    function addPenumpang(){
        axios.get(route.addPenumpang)
            .then(function(response) {
                $('#penumpang_section').append(response.data);
            });
    }

    function addKasualti(){
        axios.get(route.addKasualti)
            .then(function(response) {
                $('#kasualti_section').append(response.data);
            });
    }

    function addBarang(){
        axios.get(route.addBarang)
            .then(function(response) {
                $('#barang_section').append(response.data);
            });
    }

    function addLokasi(){
        axios.get(route.addLokasi)
            .then(function(response) {
                $('#lokasi_section').append(response.data);
            });
    }

    function addPegawai(){
        axios.get(route.addPegawai)
            .then(function(response) {
                $('#pegawai_section').append(response.data);
            });
    }

    function addPenugasan(){
        axios.get(route.addPenugasan)
            .then(function(response) {
                $('#penugasan_section').append(response.data);
            });
    }
</script>
@endsection
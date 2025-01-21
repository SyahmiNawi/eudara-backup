@extends('layouts.v2.content_pesawat')

@section('styles')
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <style type="text/css">
        .mt-0 {
            margin-top: 0px !important;
        }

        .red {
            color: red;
        }
    </style>
@endsection

@section('page')
    @php
        if (isset($permohonan)) {
            $breadcrumbs = [
                [
                    'name' => 'List',
                    'url' => route('permohonan.index'),
                    'active' => false,
                ],
                [
                    'name' => 'Detail',
                    'url' => route('permohonan.show', $permohonan->id),
                    'active' => false,
                ],
                [
                    'name' => 'Form',
                    'url' => '#',
                    'active' => true,
                ],
            ];
        } else {
            $breadcrumbs = [
                [
                    'name' => 'List',
                    'url' => route('permohonan.index'),
                    'active' => false,
                ],
                [
                    'name' => 'Form',
                    'url' => '#',
                    'active' => true,
                ],
            ];
        }
    @endphp
    @include('layouts.v2.aircraft')
    @include('layouts.v2.page_header', [
        'title' => 'Permohonan Bantuan Udara Form',
        'description' => 'Permohonan Bantuan Udara Sistem',
        'breadcrumbs' => $breadcrumbs,
    ])
    <div class="row">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="card custom-card">
                @if (isset($permohonan))
                {!! Form::model($permohonan, [
                    'url' => route('permohonan.update', $permohonan->id),
                    'class' => 'form form-need-loading',
                    'enctype' => 'multipart/form-permohonan',
                ]) !!}
                {{ method_field('PATCH') }}
            @else
                {!! Form::open([
                    'url' => route('permohonan.store'),
                    'class' => 'form form-need-loading',
                    'enctype' => 'multipart/form-permohonan',
                ]) !!}
            @endif
                <div class="card-header tw-w-full">
                    <div class="tw-flex tw-w-full tw-justify-between tw-items-center">
                        <div>Form</div>
                        <div>
                            <button type="submit"
                                class="btn btn-primary pull-right">{{ isset($permohonan) ? 'Kemaskini' : 'Hantar' }}</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h4 class="form-label">1. Permohonan Dari Agensi/Bahagian/Negeri</h4>
                            <div class="clearfix">&nbsp;</div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label for="agensi_id" class="form-label">Agensi/Bahagian<span class="red">*</span></label>
                                {!! Form::select('agensi_id', isset($agensis) ? $agensis : [], isset($permohonan->agensi_id) ? $permohonan->agensi_id : null, ['class' => 'form-control serialize-input', 'id' => 'agensi_id', 'title' => 'Please Select Agensi', 'required' => 'required']) !!}
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label class="form-label">Negeri<span class="red">*</span></label>
                                {!! Form::select('negeri_id', isset($negeris) ? $negeris : [], isset($permohonan->negeri_id) ? $permohonan->negeri_id : null, ['class' => 'form-control serialize-input', 'id' => 'negeri_id', 'title' => 'Please Select Negeri', 'required' => 'required']) !!}
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row"> <!-- Jenis Penugasan -->
                        <div class="col-md-12 tw-mb-2">
                             <div class="form-group">
                              <h4 class="form-label">2. Jenis Penugasan<span class="red">*</span></h4>
                              <p class="red" style="font-size: 12px">Penugasan C atau D hanya boleh dilakukan 3 hari sebelum tarikh penerbangan</p>
                            </div>
                        </div>
                        <div class="col-md-12" id="penugasan_section">

                        </div>

                    </div>
                    <br>
                    <div class="row"> <!-- Bilangan Kasualti -->
                        <div class="col-md-12">
                            <h4 class="form-label">3. Bilangan Kasualti (Mangsa / Pesakit)</h4>
                        </div>
                        <div class="col-md-12"  id="kasualti_section">

                        </div>
                        <div class="tw-mt-3">
                            <button type="button" class="btn btn-primary btn-sm tw-flex tw-items-center" id="add_kasualti">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="white" class="!tw-w-6" viewBox="0 0 24 24"><title>plus</title><path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z" />

                                </svg>
                                Tambah
                        </div>
                    </div>
                    <br>
                    <div class="row"> <!-- Bilangan Penumpang/Pengiring -->
                        <div class="col-md-12">
                            <h4 class="form-label">4. Bilangan Penumpang/Pengiring</h4>
                        </div>
                        <div class="col-md-12"  id="penumpang_section">

                        </div>
                        <div class="tw-mt-3">
                            <button type="button" class="btn btn-primary btn-sm tw-flex tw-items-center" id="add_penumpang">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="white" class="!tw-w-6" viewBox="0 0 24 24"><title>plus</title><path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z" />

                                </svg>
                                Tambah
                        </div>
                    </div>
                    <br>
                    <div class="row"> <!-- Maklumat Barang -->
                        <div class="col-md-12">
                            <h4 class="form-label">5. Maklumat Barang</h4>
                        </div>
                        <div class="col-md-12"  id="barang_section">

                        </div>
                        <div class="tw-mt-3">
                            <button type="button" class="btn btn-primary btn-sm tw-flex tw-items-center" id="add_barang">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="white" class="!tw-w-6" viewBox="0 0 24 24"><title>plus</title><path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z" />

                                </svg>
                                Tambah
                        </div>
                    </div>
                    <br>
                    <div class="row"> <!-- Keterangan Penugasan -->
                        <div class="col-md-12">
                            <h4 class="form-label" for="keterangan_penugasan">6. Keterangan Penugasan<span class="red">*</span></h4>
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
                            <h4 class="form-label">7. Lokasi / Destinasi Penugasan<span class="red">*</span></h4>
                        </div>
                        <div class="col-md-12"  id="lokasi_section">

                        </div>
                        <div class="tw-mt-3">
                            <button type="button" class="btn btn-primary btn-sm tw-flex tw-items-center" id="add_lokasi">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="white" class="!tw-w-6" viewBox="0 0 24 24"><title>plus</title><path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z" />

                                </svg>
                                Tambah
                        </div>
                    </div>
                    <br>
                    <div class="row"> <!-- Tarikh / Masa Penugasan -->
                        <div class="col-md-12">
                            <h4 class="form-label">8. Tarikh &amp; Masa Penugasan</h4>
                        </div>
                        <br><br>
                        <div class="col-md-12"  id="lokasi_section">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Tarikh Penugasan<span class="red">*</span></label>
                                        <input type="text" name="tarikh_penugasan" class="form-control serialize-input" id="tarikh_penugasan" required="required" value="{{ isset($permohonan) ? \Carbon\Carbon::parse($permohonan->tarikh_penugasan)->format('d-m-Y') : ''}}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Masa Penugasan<span class="red">*</span></label>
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
                                <label class="form-label">No. Rujukan Surat</label>
                                {!! Form::text('rujukan_surat', null, ['class' => 'form-control serialize-input', 'id' => 'rujukan_surat']) !!}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Tarikh Surat</label>
                                {!! Form::text('tarikh_rujukan', null, ['class' => 'form-control serialize-input', 'id' => 'tarikh_rujukan']) !!}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Penglibatan Agensi Lain</label>
                                <select class="form-control select-control" name="penglibatan_agensi" required="required">
                                    <option value="0">Tiada</option>
                                    @foreach ( $agensis as $index => $agensi)
                                        <option value="{{ $index }}" {{ isset($permohonan->penglibatan_agensi) ? $permohonan->penglibatan_agensi == $index ? 'selected="selected"' : '' : '' }}>{{ $agensi }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="input-group">
                                <label class="form-label">Surat rujukan (PDF - Maksimun saiz 2MB) &nbsp; &nbsp;</label>
                                <input name="file_rujukan" id="file_rujukan" type="file" accept="application/pdf" onChange="validate(this.value)">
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
                                {!! Form::textarea('maklumat_lain', null, ['class' => 'form-control serialize-input','rows' => 3, 'id' => 'maklumat_lain']) !!}
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row"> <!-- Pegawai Di Lokasi / Operasi Untuk Dihubungi -->
                        <div class="col-md-12">
                            <h4 class="form-label">11. Pegawai Di Lokasi / Operasi Untuk Dihubungi :</h4>
                        </div>
                        <div class="col-md-12"  id="pegawai_section">

                        </div>
                        <div class="tw-mt-3">
                            <button type="button" class="btn btn-primary btn-sm tw-flex tw-items-center" id="add_pegawai">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="white" class="!tw-w-6" viewBox="0 0 24 24"><title>plus</title><path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z" />

                                </svg>
                                Tambah
                        </div>
                    </div>
            </div>
            </div>
            {{ Form::close() }}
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
                addPenumpang: "{{ route('ajax.app.penumpang_add') }}",
                addKasualti: "{{ route('ajax.app.kasualti_add') }}",
                addBarang: "{{ route('ajax.app.barang_add') }}",
                addLokasi: "{{ route('ajax.app.lokasi_add') }}",
                addPegawai: "{{ route('ajax.app.pegawai_add') }}",
                addPenugasan: "{{ route('ajax.app.penugasan_add') }}"
            };

    let id = {{ $permohonan->id ?? 0 }};
    $( document ).ready(function() {
        editor_config.selector = '#maklumat_lain, #keterangan_penugasan';
        tinymce.init(editor_config);
        if(id != 0)
        {
            addPenugasan(id);
            addPenumpang(id);
            addKasualti(id);
            addBarang(id);
            addLokasi(id);
            addPegawai(id);
        } else
        {
            addPenugasan(0);
            addLokasi(0);
        }

        $('#agensi_id').change(function () {
            if($(this).val() == 3)
            {
                $('#negeri_id').val(15)
            }
        });

        $('#tarikh_penugasan').bootstrapMaterialDatePicker({
                format: 'DD-MM-YYYY',
                time: false
            });

        $('#tarikh_rujukan').bootstrapMaterialDatePicker({
                format: 'DD-MM-YYYY',
                time: false
            });

        $('#masa_penugasan').bootstrapMaterialDatePicker({
                format: 'HH:mm',
                date: false,
                time: true
            });
    });

    $('.container-fluid').on('click', '.delete-icon', function () {
        $(this).closest('.set-relative').remove();
    });

    function validate(file) {
        var ext = file.split(".");
        ext = ext[ext.length-1].toLowerCase();
        var arrayExtensions = ["pdf"];

        if (arrayExtensions.lastIndexOf(ext) == -1) {
            alert("Wrong file type.");
            $("#file_rujukan").val("");
        }
    }

    $('#file_rujukan').bind('change', function() {
        if(this.files[0].size > 2000000)
        {
            notifyError('Filesize cannot exceed 2MB');
            $("#file_rujukan").val("");
        }
    });



    $( "#add_penumpang" ).click(function() {
        addPenumpang(0);
    });

    $( "#add_kasualti" ).click(function() {
        addKasualti(0);
    });

    $( "#add_barang" ).click(function() {
        addBarang(0);
    });

    $( "#add_lokasi" ).click(function() {
        addLokasi(0);
    });

    $( "#add_pegawai" ).click(function() {
        addPegawai(0);
    });

    function setDegree(element, string) {
        element.val(string);
    }

    function addPenumpang(permohonan){
        axios.get(route.addPenumpang + '?id=' + permohonan)
            .then(function(response) {
                $('#penumpang_section').append(response.data);
            });
    }

    function addKasualti(permohonan){
        axios.get(route.addKasualti + '?id=' + permohonan)
            .then(function(response) {
                $('#kasualti_section').append(response.data);
            });
    }

    function addBarang(permohonan){
        axios.get(route.addBarang + '?id=' + permohonan)
            .then(function(response) {
                $('#barang_section').append(response.data);
            });
    }

    function addLokasi(permohonan){
        axios.get(route.addLokasi + '?id=' + permohonan)
            .then(function(response) {
                $('#lokasi_section').append(response.data);
            });
    }

    function addPegawai(permohonan){
        axios.get(route.addPegawai + '?id=' + permohonan)
            .then(function(response) {
                $('#pegawai_section').append(response.data);
            });
    }

    function addPenugasan(permohonan){
        axios.get(route.addPenugasan + '?id=' + permohonan)
            .then(function(response) {
                $('#penugasan_section').append(response.data);
            });
    }
</script>
@endsection

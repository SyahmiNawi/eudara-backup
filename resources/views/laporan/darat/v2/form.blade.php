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
                    'url' => route('laporan_darat.index'),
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
                    'url' => route('laporan_darat.index'),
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
        'title' => 'Laporan Paskub Form',
        'description' => 'Laporan Paskub Sistem',
        'breadcrumbs' => $breadcrumbs,
    ])
    <div class="row">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="card custom-card">
                @if(isset($permohonan->laporan_darat))
                        {!! Form::model($permohonan->laporan_darat, ['url' => route('laporan_darat.update', $permohonan->laporan_darat->id), 'class' => 'form form-need-loading', 'id' => 'form-laporan_darat']) !!}
                        {{ method_field('PATCH') }}
                    @else
                        {!!  Form::open(['url' => route('laporan_darat.store', $id), 'class' => 'form form-need-loading', 'id' => 'form-laporan_darat']) !!}
                    @endif
                <div class="card-header tw-w-full">
                    <div class="tw-flex tw-w-full tw-justify-between tw-items-center">
                        <div>Form</div>
                        <div>
                            <button type="submit"
                                class="btn btn-primary pull-right">{{ isset($permohonan->laporan_darat) ? 'Kemaskini' : 'Hantar' }}</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <div class="form-group tw-mt-5">
                                <label class="title h5">A. PERIHAL TUGAS</label>
                            </div>
                            <div class="form-group tw-mt-5">
                                <h6 class="form-label">1. Jenis Tugasan :</h6>
                                <h4>{{ $permohonan->penugasan[0]->kategori }} - {{ $permohonan->penugasan[0]->nama_penugasan }}</h4>
                            </div>
                            <div class="form-group tw-mt-5">
                                <h6 class="form-label">2. Tarikh dan Masa Diterima :</h6>
                                <h4>{{ \Carbon\Carbon::parse($permohonan->tarikh_penugasan)->format('d F Y') }} / {{ $permohonan->masa_penugasan }}</h4>
                            </div>
                            <div class="form-group tw-mt-5">
                                <h6 class="form-label">3. Nama Pemohon / Balai / Negeri :</h6>
                                <h4>
                                    @foreach ($permohonan->pemohon->roles as $index => $role)
                                        {{ ($index > 0? ', ' : '') . $role->display_name }}
                                    @endforeach
                                    {{ $permohonan->pemohon->nama }} / {{ $permohonan->pemohon->negeris->negeri ?? '-' }}</h4>
                            </div>
                            <div class="form-group tw-mt-5">
                                <h6 class="form-label">4. Lokasi Kejadian :</h6>
                                <h4>{{ $permohonan->lokasi[0]->lokasi }}</h4>
                            </div>
                            <div class="form-group tw-mt-5"> <!-- 5. Keterangan Operasi -->
                                <h6 class="form-label">5. Keterangan Operasi :</h6>
                                <textarea class="form-control" rows="3" name="keterangan" id="keterangan">{{ $permohonan->laporan_darat->keterangan ?? '' }}</textarea>
                            </div>
                            <div class="form-group tw-mt-5">
                                <label class="title h5">B. REPORT DETAILS :</label>
                            </div>
                            <div class="row pb-3">
                                <div class="col-md-12">
                                    <div class="form-group tw-mt-5"><!-- 7. Kenderaan Jentera Yang Digunakan : -->
                                        <h6 class="form-label">1. Kenderaan Jentera Yang Digunakan :</h6>
                                    </div>
                                    <div class="col-md-12 pl-0 pr-0" id="jentera_section">

                                    </div>
                                    <div class="tw-mt-3">
                                        <button type="button" class="btn btn-primary btn-sm tw-flex tw-items-center" id="add_jentera">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="white" class="!tw-w-6" viewBox="0 0 24 24"><title>plus</title><path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z" />

                                            </svg>
                                            Tambah
                                    </div>
                                </div>
                            </div>
                            <div class="row pb-3">
                                <div class="col-md-12">
                                    <div class="form-group tw-mt-5"><!-- 8. Penglibatan Pegawai : -->
                                        <h6 class="form-label">2. Penglibatan Pegawai :</h6>
                                    </div>
                                    <div class="col-md-12 pl-0 pr-0" id="pegawai_section">

                                    </div>
                                    <div class="tw-mt-3">
                                        <button type="button" class="btn btn-primary btn-sm tw-flex tw-items-center" id="add_pegawai">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="white" class="!tw-w-6" viewBox="0 0 24 24"><title>plus</title><path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z" />

                                            </svg>
                                            Tambah
                                    </div>
                                </div>
                            </div>
                            <div class="form-group tw-mt-5">
                                <label class="title h5">C. BUTIRAN MANGSA (Jika Ada)</label>
                            </div>
                            <div class="row pb-3">
                                <div class="col-md-12">
                                    <div class="col-md-12 pl-0 pr-0" id="mangsa_section">

                                    </div>
                                    <div class="tw-mt-3">
                                        <button type="button" class="btn btn-primary btn-sm tw-flex tw-items-center" id="add_mangsa">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="white" class="!tw-w-6" viewBox="0 0 24 24"><title>plus</title><path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z" />

                                            </svg>
                                            Tambah
                                    </div>
                                </div>
                            </div>
                            <div class="form-group tw-mt-5">
                                <label class="title h5">D. PERALATAN YANG DIGUNAKAN :</label>
                            </div>
                            <div class="row pb-3">
                                <div class="col-md-12">
                                    <div class="col-md-12 pl-0 pr-0" id="peralatan_section">

                                    </div>
                                    <div class="tw-mt-3">
                                        <button type="button" class="btn btn-primary btn-sm tw-flex tw-items-center" id="add_peralatan">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="white" class="!tw-w-6" viewBox="0 0 24 24"><title>plus</title><path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z" />

                                            </svg>
                                            Tambah
                                    </div>
                                </div>
                            </div>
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

@extends('layouts.v2.content_readiness')

@section('styles')
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <style type="text/css">
        .mt-0 {
            margin-top: 0px !important;
        }

        .select-control {
            height: 36px !important;
        }

        .red {
            color: red;
        }
    </style>
@endsection

@section('page')
    @php
        if (isset($data)) {
            $breadcrumbs = [
                [
                    'name' => 'Pengkalan',
                    'url' => route('aircrew_readiness.index'),
                    'active' => false,
                ],
                [
                    'name' => 'List',
                    'url' => route('aircrew_readiness.pengkalan', $data->pengkalan_id),
                    'active' => false,
                ],
                [
                    'name' => 'Detail',
                    'url' => route('aircrew_readiness.show', $data->id),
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
                    'name' => 'Pengkalan',
                    'url' => route('aircrew_readiness.index'),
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
        'title' => 'Aircrew Readiness Form',
        'description' => 'Aircrew Readiness Sistem',
        'breadcrumbs' => $breadcrumbs,
    ])
    <div class="row">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="card custom-card">
                @if (isset($data))
                    {!! Form::model($data, [
                        'url' => route('aircrew_readiness.update', $data->id),
                        'class' => 'form form-need-loading',
                        'enctype' => 'multipart/form-data',
                    ]) !!}
                    {{ method_field('PATCH') }}
                @else
                    {!! Form::open([
                        'url' => route('aircrew_readiness.store'),
                        'class' => 'form form-need-loading',
                        'enctype' => 'multipart/form-data',
                    ]) !!}
                @endif
                <div class="card-header tw-w-full">
                    <div class="tw-flex tw-w-full tw-justify-between tw-items-center">
                        <div>Form</div>
                        <div>
                            <button type="submit"
                                class="btn btn-primary pull-right">{{ isset($data) ? 'Kemaskini' : 'Hantar' }}</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row pr-5 mt-4 set-relative">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="date" class="form-label">TARIKH<span class="red">*</span></label>
                                <input type="text" id="date" class="form-control" name="date"
                                    value="{{ $data->date ?? '' }}" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="pengkalan_id" class="form-label">PENGKALAN<span class="red">*</span></label>
                                <select id="pengkalan_id" name="pengkalan_id" class="form-control serialize-input select-control" required>
                                    @foreach ($pengkalans as $pengkalan)
                                        <option value="{{ $pengkalan['Id'] }}"
                                            {{ isset($data->pengkalan_id) ? ($data->pengkalan_id == $pengkalan['Id'] ? 'selected="selected"' : '') : '' }}>
                                            {{ $pengkalan['Name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="kesiapsiagaan" class="form-label">KESIAPSIAGAAN</label>
                                <input type="text" id="kesiapsiagaan" class="form-control" name="kesiapsiagaan"
                                    value="{{ $data->kesiapsiagaan ?? '' }}">
                            </div>
                        </div>
                    </div>
                    <div id="crew_section" class="row set-relative">

                    </div>
                    <div class="mt-2">
                        <div>
                            <button type="button" class="btn btn-primary btn-sm tw-flex tw-items-center" id="add_part">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="white" class="!tw-w-6" viewBox="0 0 24 24"><title>plus</title><path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z" />

                                </svg>
                                Tambah
                        </div>
                    </div>
                    <div class="row pr-5 mt-4 set-relative">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="pegawai_operasi_id" class="form-label">PEGAWAI OPERASI</label>
                                <select id="pegawai_operasi_id" name="pegawai_operasi_id" class="form-control serialize-input select-control">
                                    <option value="" D></option>
                                    @foreach ($pegawais as $pegawai)
                                        <option value="{{ $pegawai->id }}"
                                            {{ isset($data->pegawai_operasi_id) ? ($data->pegawai_operasi_id == $pegawai->id ? 'selected="selected"' : '') : '' }}>
                                            {{ $pegawai->nama . ' (' . (isset($pegawai->jawatans) ? $pegawai->jawatans->kod : '-') . ')' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="pegawai_bertugas_id" class="form-label">PEGAWAI BERTUGAS / DO</label>
                                <select id="pegawai_bertugas_id" name="pegawai_bertugas_id" class="form-control serialize-input  select-control">
                                    <option value="" D></option>
                                    @foreach ($pegawais as $pegawai)
                                        <option value="{{ $pegawai->id }}"
                                            {{ isset($data->pegawai_bertugas_id) ? ($data->pegawai_bertugas_id == $pegawai->id ? 'selected="selected"' : '') : '' }}>
                                            {{ $pegawai->nama . ' (' . (isset($pegawai->jawatans) ? $pegawai->jawatans->kod : '-') . ')' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="bowser_id" class="form-label">BOWSER (Aircraft Refueller) </label>
                                <select id="bowser_id" name="bowser_id" class="form-control serialize-input  select-control">
                                    <option value="" D></option>
                                    @foreach ($pegawais as $pegawai)
                                        <option value="{{ $pegawai->id }}"
                                            {{ isset($data->bowser_id) ? ($data->bowser_id == $pegawai->id ? 'selected="selected"' : '') : '' }}>
                                            {{ $pegawai->nama . ' (' . (isset($pegawai->jawatans) ? $pegawai->jawatans->kod : '-') . ')' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-4 set-relative">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="opsroom_id" class="form-label">PGOU / OPSROOM</label>
                                <select id="opsroom_id" name="opsroom_id" class="form-control serialize-input  select-control">
                                    <option value="" D></option>
                                    @foreach ($pegawais as $pegawai)
                                        <option value="{{ $pegawai->id }}"
                                            {{ isset($data->opsroom_id) ? ($data->opsroom_id == $pegawai->id ? 'selected="selected"' : '') : '' }}>
                                            {{ $pegawai->nama . ' (' . (isset($pegawai->jawatans) ? $pegawai->jawatans->kod : '-') . ')' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="pemandu_id" class="form-label">PEMANDU CO</label>
                                <select id="pemandu_id" name="pemandu_id" class="form-control serialize-input  select-control">
                                    <option value="" D></option>
                                    @foreach ($pegawais as $pegawai)
                                        <option value="{{ $pegawai->id }}"
                                            {{ isset($data->pemandu_id) ? ($data->pemandu_id == $pegawai->id ? 'selected="selected"' : '') : '' }}>
                                            {{ $pegawai->nama . ' (' . (isset($pegawai->jawatans) ? $pegawai->jawatans->kod : '-') . ')' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="pemandu_oc_id" class="form-label">PEMANDU ON-CALL</label>
                                <select id="pemandu_oc_id" name="pemandu_oc_id" class="form-control serialize-input  select-control">
                                    <option value="" D></option>
                                    @foreach ($pegawais as $pegawai)
                                        <option value="{{ $pegawai->id }}"
                                            {{ isset($data->pemandu_oc_id) ? ($data->pemandu_oc_id == $pegawai->id ? 'selected="selected"' : '') : '' }}>
                                            {{ $pegawai->nama . ' (' . (isset($pegawai->jawatans) ? $pegawai->jawatans->kod : '-') . ')' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-4 set-relative">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="pengelia_id" class="form-label">PENYELIA BERTUGAS</label>
                                <select id="pengelia_id" name="pengelia_id" class="form-control serialize-input  select-control">
                                    <option value="" D></option>
                                    @foreach ($pegawais as $pegawai)
                                        <option value="{{ $pegawai->id }}"
                                            {{ isset($data->pengelia_id) ? ($data->pengelia_id == $pegawai->id ? 'selected="selected"' : '') : '' }}>
                                            {{ $pegawai->nama . ' (' . (isset($pegawai->jawatans) ? $pegawai->jawatans->kod : '-') . ')' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-4 set-relative">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label" for="catatan">CATATAN / INFORMASI / NOTAM</label>
                                {!! Form::textarea('catatan', null, [
                                    'class' => 'form-control serialize-input',
                                    'rows' => 3,
                                    'id' => 'catatan',
                                ]) !!}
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
            addReadiness: "{{ route('ajax.app.readiness_add') }}",
        };

        let id = {{ $data->id ?? 0 }};
        $(document).ready(function() {

            if (id != 0) {
                addReadiness(id);
            } else {
                addReadiness(0);
            }

            $('#date_in').bootstrapMaterialDatePicker({
                format: 'DD-MM-YYYY HH:mm',
            });

            $('#date_out').bootstrapMaterialDatePicker({
                format: 'DD-MM-YYYY HH:mm',
            });
        });

        $('.container-fluid').on('click', '.delete-icon', function() {
            $(this).closest('.set-relative').remove();
        });

        $("#add_part").click(function() {
            addReadiness(0);
        });

        function addReadiness(id) {
            axios.get(route.addReadiness + '?id=' + id)
                .then(function(response) {
                    $('#crew_section').append(response.data);
                });
        }


        $(document).ready(function() {
            $('#date').bootstrapMaterialDatePicker({
                format: 'DD-MM-YYYY',
                time: false
            });
        });
    </script>
@endsection

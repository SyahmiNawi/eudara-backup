@extends('layouts.app_readiness')

@section('styles')
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <style type="text/css">
        .select-control {
            height: 36px !important;
        }

        .mt-0 {
            margin-top: 0px !important;
        }

        .red {
            color: red;
        }


    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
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
                    <div class="card-header card-header-primary">
                        <h4 class="card-title">AIRCREW REDINESS</h4>
                        <p class="card-category">Sila Penuhkan Ruangan Dibawah</p>
                    </div>
                    <form>
                        <div class="card-body">
                            <div class="row pr-5 mt-5 set-relative">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="date" class="title">TARIKH<span class="red">*</span></label>
                                        <input type="text" id="date" class="form-control" name="date"
                                            value="{{ $data->date ?? '' }}" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="pengkalan_id" class="title">PENGKALAN<span class="red">*</span></label>
                                        <select id="pengkalan_id" name="pengkalan_id" class="form-control serialize-input" required>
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
                                        <label for="kesiapsiagaan" class="title">KESIAPSIAGAAN</label>
                                        <input type="text" id="kesiapsiagaan" class="form-control" name="kesiapsiagaan"
                                            value="{{ $data->kesiapsiagaan ?? '' }}">
                                    </div>
                                </div>
                            </div>
                            <div id="crew_section" class="row set-relative">

                            </div>
                            <div class="mt-2">
                                <button type="button" class="btn btn-primary btn-sm" id="add_part"><i
                                        class="material-icons">add</i> Tambah Aircraft & Crews</button>
                            </div>
                            <div class="row pr-5 mt-5 set-relative">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="pegawai_operasi_id" class="title">PEGAWAI OPERASI</label>
                                        <select id="pegawai_operasi_id" name="pegawai_operasi_id" class="form-control serialize-input">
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
                                        <label for="pegawai_bertugas_id" class="title">PEGAWAI BERTUGAS / DO</label>
                                        <select id="pegawai_bertugas_id" name="pegawai_bertugas_id" class="form-control serialize-input">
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
                                        <label for="bowser_id" class="title">BOWSER (Aircraft Refueller) </label>
                                        <select id="bowser_id" name="bowser_id" class="form-control serialize-input">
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
                            <div class="row pr-5 mt-5 set-relative">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="opsroom_id" class="title">PGOU / OPSROOM</label>
                                        <select id="opsroom_id" name="opsroom_id" class="form-control serialize-input">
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
                                        <label for="pemandu_id" class="title">PEMANDU CO</label>
                                        <select id="pemandu_id" name="pemandu_id" class="form-control serialize-input">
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
                                        <label for="pemandu_oc_id" class="title">PEMANDU ON-CALL</label>
                                        <select id="pemandu_oc_id" name="pemandu_oc_id" class="form-control serialize-input">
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
                            <div class="row pr-5 mt-5 set-relative">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="pengelia_id" class="title">PENYELIA BERTUGAS</label>
                                        <select id="pengelia_id" name="pengelia_id" class="form-control serialize-input">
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
                            <div class="row pr-5 mt-5 set-relative">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="title" for="catatan">CATATAN / INFORMASI / NOTAM</label>
                                        {!! Form::textarea('catatan', null, [
                                            'class' => 'form-control serialize-input',
                                            'rows' => 3,
                                            'id' => 'catatan',
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="row">
                                <div class="col">
                                    <button type="submit"
                                        class="btn btn-success">{{ isset($data) ? 'Kemaskini' : 'Hantar' }}</button>
                                </div>
                            </div>
                        </div>
                        {{ Form::close() }}
                </div>
            </div>
            <div class="col-md-3">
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

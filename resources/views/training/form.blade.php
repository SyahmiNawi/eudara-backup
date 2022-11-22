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
                            'url' => route('training.update', $data->id),
                            'class' => 'form form-need-loading',
                            'enctype' => 'multipart/form-data',
                        ]) !!}
                        {{ method_field('PATCH') }}
                    @else
                        {!! Form::open([
                            'url' => route('training.store'),
                            'class' => 'form form-need-loading',
                            'enctype' => 'multipart/form-data',
                        ]) !!}
                    @endif
                    <div class="card-header card-header-primary">
                        <h4 class="card-title">TRAINING SCHEDULE</h4>
                        <p class="card-category">Sila Penuhkan Ruangan Dibawah</p>
                    </div>
                    <form>
                        <div class="card-body">
                            <div class="row pr-5 mt-5 set-relative">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="pesawat_id" class="title">Aircraft<span class="red">*</span></label>
                                        <select id="pesawat_id" name="pesawat_id" class="form-control serialize-input">
                                            @foreach ($pesawats as $pesawat)
                                                <option value="{{ $pesawat['Id'] }}"
                                                    {{ isset($data->pesawat_id) ? ($data->pesawat_id == $pesawat['Id'] ? 'selected="selected"' : '') : '' }}>
                                                    {{ $pesawat['Name'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="title" for="etd">ETD</label>
                                        <input type="text" name="etd" class="form-control serialize-input"
                                            id="etd" required="required"
                                            value="{{ isset($data) ? \Carbon\Carbon::parse($data->etd)->format('d-m-Y H:m') : '' }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="current_hour" class="title">Duration</label>
                                        <input type="text" id="s" class="form-control" name="duration"
                                            value="{{ $data->duration ?? '' }}">
                                    </div>
                                </div>
                            </div>
                            <div class="row pr-5 mt-5 set-relative">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="route" class="title">Route</label>
                                        <input type="text" id="route" class="form-control" name="route"
                                            value="{{ $data->route ?? '' }}">
                                    </div>
                                </div>
                            </div>
                            <div class="row pr-5 mt-5 set-relative">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="title" for="description">Remarks</label>
                                        {!! Form::textarea('remarks', null, [
                                            'class' => 'form-control serialize-input',
                                            'rows' => 3,
                                            'id' => 'remarks',
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            <div id="crew_section" class="row set-relative mt-5">
                            </div>
                            <div>
                                <button type="button" class="btn btn-primary btn-sm" id="add_crew"><i
                                        class="material-icons">add</i> Tambah</button>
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
            addCrews: "{{ route('ajax.app.crews_add') }}",
        };

        let id = {{ $data->id ?? 0 }};
        $(document).ready(function() {

            if (id != 0) {
                addCrews(id);
            } else {
                addCrews(0);
            }

            $('#etd').bootstrapMaterialDatePicker({
                format: 'DD-MM-YYYY HH:mm',
            });
        });

        $('.container-fluid').on('click', '.delete-icon', function() {
            $(this).closest('.set-relative').remove();
        });

        $("#add_crew").click(function() {
            addCrews(0);
        });

        function addCrews(id) {
            axios.get(route.addCrews + '?id=' + id)
                .then(function(response) {
                    $('#crew_section').append(response.data);
                });
        }
    </script>
@endsection

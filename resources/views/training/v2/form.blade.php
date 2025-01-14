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
                    'name' => 'List',
                    'url' => route('training.index'),
                    'active' => false,
                ],
                [
                    'name' => 'Detail',
                    'url' => route('training.show', $data->id),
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
                    'url' => route('training.index'),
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
        'title' => 'Training Scheduler Form',
        'description' => 'Training Scheduler Sistem',
        'breadcrumbs' => $breadcrumbs,
    ])
    <div class="row">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="card custom-card">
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
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="pesawat_id" class="form-title">Aircraft<span class="red">*</span></label>
                                <select id="pesawat_id" name="pesawat_id" class="form-control serialize-input select-control">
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
                                <label class="form-title" for="etd">ETD</label>
                                <input type="text" name="etd" class="form-control serialize-input"
                                    id="etd" required="required"
                                    value="{{ isset($data) ? \Carbon\Carbon::parse($data->etd)->format('d-m-Y H:m') : '' }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="current_hour" class="form-title">Duration</label>
                                <input type="text" id="s" class="form-control" name="duration"
                                    value="{{ $data->duration ?? '' }}">
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-4 set-relative">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="route" class="form-title">Route</label>
                                <input type="text" id="route" class="form-control" name="route"
                                    value="{{ $data->route ?? '' }}">
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-4 set-relative">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-title" for="description">Remarks</label>
                                {!! Form::textarea('remarks', null, [
                                    'class' => 'form-control serialize-input',
                                    'rows' => 3,
                                    'id' => 'remarks',
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    <div id="crew_section" class="row set-relative">
                    </div>
                    <div class="tw-mt-3">
                        <button type="button" class="btn btn-primary btn-sm tw-flex tw-items-center" id="add_crew">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="white" class="!tw-w-6" viewBox="0 0 24 24"><title>plus</title><path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z" />

                            </svg>
                            Tambah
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


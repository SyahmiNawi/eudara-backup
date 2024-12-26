@extends('layouts.v2.content_drone')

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

@section('page')
    @php
        if (isset($data)) {
            $breadcrumbs = [
                [
                    'name' => 'List',
                    'url' => route('location.index'),
                    'active' => false,
                ],
                [
                    'name' => 'Detail',
                    'url' => route('location.show', $data->id),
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
                    'url' => route('location.index'),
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
    @include('layouts.v2.drone')
    @include('layouts.v2.page_header', [
        'title' => 'Drone Location Form',
        'description' => 'Drone Location Sistem',
        'breadcrumbs' => $breadcrumbs,
    ])
    <div class="row">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="card custom-card">
                @if (isset($data))
                    {!! Form::model($data, [
                        'url' => route('location.update', $data->id),
                        'class' => 'form form-need-loading',
                        'enctype' => 'multipart/form-data',
                    ]) !!}
                    {{ method_field('PATCH') }}
                @else
                    {!! Form::open([
                        'url' => route('location.store'),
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
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="drone_id" class="form-label">Drone</label>
                                <select id="drone_id" name="drone_id" class="form-control serialize-input">
                                    @foreach ($drones as $drone)
                                        <option value="{{ $drone['Id'] }}"
                                            {{ isset($data->drone_id) ? ($data->drone_id == $drone['Id'] ? 'selected="selected"' : '') : '' }}>
                                            {{ $drone['Name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="negeri_id" class="form-label">Negeri</label>
                                <select id="negeri_id" name="negeri_id" class="form-control serialize-input">
                                    @foreach ($negeris as $negeri)
                                        <option value="{{ $negeri['Id'] }}"
                                            {{ isset($data->negeri_id) ? ($data->negeri_id == $negeri['Id'] ? 'selected="selected"' : '') : '' }}>
                                            {{ $negeri['Name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Daerah</label>
                                <select id="daerah_id" name="daerah_id" class="form-control serialize-input">

                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label style="margin-top : 8px" class="form-label">Latitude</label>
                            <div class="input-group" style="margin-top: 0px">
                                <input type="text" name="latitud" class="form-control" placeholder=""
                                    value="{{ $data->latitud ?? '' }}" required="required">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label style="margin-top : 8px" class="form-label">Longitude</label>
                            <div class="input-group" style="margin-top: 0px">
                                <input type="text" name="longitud" class="form-control" placeholder=""
                                    value="{{ $data->longitud ?? '' }}" required="required">
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-4 set-relative">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Catatan</label>
                                {!! Form::textarea('catatan', null, [
                                    'class' => 'form-control serialize-input',
                                    'rows' => 3,
                                    'id' => 'catatan',
                                ]) !!}
                            </div>
                        </div>
                        <br>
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
            daerah: "{{ route('ajax.app.daerah', ':id') }}",
        };

        $("#negeri_id").change(function() {
            $('#daerah_id').html('');
            axios.get(route.daerah.replace(':id', this.value)).then(function(response) {
                daerah_list = response.data;
                option = '';
                jQuery.each(daerah_list, function(index, item) {
                    option += '<option value="' + item.id + '">' + item.daerah + '</option>'
                });
                $('#daerah_id').append(option)
            });
        });

        $().ready(function() {
            let negeri_id = {{ $data->negeri_id ?? 0 }};
            let daerah_id = {{ $data->daerah_id ?? 0 }};
            if (negeri_id !== 0) {
                $('#daerah_id').html('');
                axios.get(route.daerah.replace(':id', negeri_id)).then(function(response) {
                    daerah_list = response.data;
                    option = '';
                    jQuery.each(daerah_list, function(index, item) {
                        let selected = '';
                        if (item.id === daerah_id) {
                            selected = 'selected'
                        }
                        option += '<option value="' + item.id + '"' + selected + '>' + item.daerah +
                            '</option>'
                    });
                    $('#daerah_id').append(option)
                });
            }

        });
    </script>
@endsection

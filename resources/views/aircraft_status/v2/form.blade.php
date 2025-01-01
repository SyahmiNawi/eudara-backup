@extends('layouts.v2.content_status')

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

        .delete-icon2 {
            position: absolute;
            right: 5px;
            top: 0;
            cursor: pointer;
        }

        .hide {
            display: none;
        }
    </style>
@endsection

@section('page')
    @php
        if (isset($data)) {
            $breadcrumbs = [
                [
                    'name' => 'List',
                    'url' => route('aircraft_status.index'),
                    'active' => false,
                ],
                [
                    'name' => 'Detail',
                    'url' => route('aircraft_status.show', $data->id),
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
                    'url' => route('aircraft_status.index'),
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
        'title' => 'Aircraft Status Form',
        'description' => 'Aircraft Status Sistem',
        'breadcrumbs' => $breadcrumbs,
    ])
    <div class="row">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="card custom-card">
                @if (isset($data))
                    {!! Form::model($data, [
                        'url' => route('aircraft_status.update', $data->id),
                        'class' => 'form form-need-loading',
                        'enctype' => 'multipart/form-data',
                    ]) !!}
                    {{ method_field('PATCH') }}
                @else
                    {!! Form::open([
                        'url' => route('aircraft_status.store'),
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
                    <div class="row pr-5 mt-5 set-relative">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="pesawat_id" class="form-label">Pesawat</label>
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
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="status" class="form-label">Status</label>
                                <select id="status" name="status" class="form-control serialize-input">
                                    <option value="0"
                                        {{ isset($data->status) ? ($data->status == 0 ? 'selected="selected"' : '') : '' }}>
                                        Serviceable
                                    </option>
                                    <option value="1"
                                        {{ isset($data->status) ? ($data->status == 1 ? 'selected="selected"' : '') : '' }}>
                                        Plan For Maintenance
                                    </option>
                                    <option value="2"
                                        {{ isset($data->status) ? ($data->status == 2 ? 'selected="selected"' : '') : '' }}>
                                        Unserviceable
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label" for="date_estimated">Hours</label>
                                <input type="number" name="hour" class="form-control serialize-input" id="hour"
                                    min="0" max="12" maxlength="2"
                                    oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                                    value="{{ isset($data->hour) ? $data->hour : '' }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label" for="date_estimated">Minutes</label>
                                <input type="number" name="min" class="form-control serialize-input" id="min"
                                    min="0" max="59" maxlength="2"
                                    oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                                    value="{{ isset($data->min) ? $data->min : '' }}">
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-4 set-relative">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label" for="description">Description</label>
                                {!! Form::textarea('description', null, [
                                    'class' => 'form-control serialize-input',
                                    'rows' => 3,
                                    'id' => 'description',
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-4 set-relative">
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating">
                                <input type="file" name="status_image" id="fileUpload" class="hide">
                                <label class="control-label">Gambar Pesawat</label>
                                <label for="fileUpload">
                                    <img class="image-placeholder"
                                        src="{{ isset($data) ? ($data->url_path != '' && $data->url_path != null ? $data->url_path : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                        width="100%" />
                                </label>
                                <span class="material-input"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-3 set-relative">
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating set-relative">
                                @if (isset($data))
                                    @if ($data->url_path2 != '' && $data->url_path2 != null)
                                        <a class="delete-icon2" data-id="2" rel="tooltip" title="Padam">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="#f0300b" class="!tw-w-8"
                                                viewBox="0 0 24 24">
                                                <title>delete</title>
                                                <path
                                                    d="M19,4H15.5L14.5,3H9.5L8.5,4H5V6H19M6,19A2,2 0 0,0 8,21H16A2,2 0 0,0 18,19V7H6V19Z" />
                                            </svg>
                                        </a>
                                    @endif
                                @endif
                                <input type="file" name="status_image2" id="fileUpload2" class="hide">
                                <label class="control-label">Gambar Kerosakan</label>
                                <label for="fileUpload2">
                                    <img class="image-placeholder2"
                                        src="{{ isset($data) ? ($data->url_path2 != '' && $data->url_path2 != null ? $data->url_path2 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                        width="100%" />
                                </label>
                                <span class="material-input"></span>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating set-relative">
                                @if (isset($data))
                                    @if ($data->url_path3 != '' && $data->url_path3 != null)
                                        <a class="delete-icon2" data-id="3" rel="tooltip" title="Padam">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="#f0300b" class="!tw-w-8"
                                                viewBox="0 0 24 24">
                                                <title>delete</title>
                                                <path
                                                    d="M19,4H15.5L14.5,3H9.5L8.5,4H5V6H19M6,19A2,2 0 0,0 8,21H16A2,2 0 0,0 18,19V7H6V19Z" />
                                            </svg>
                                        </a>
                                    @endif
                                @endif
                                <input type="file" name="status_image3" id="fileUpload3" class="hide">
                                <label class="control-label">Gambar Kerosakan</label>
                                <label for="fileUpload3">
                                    <img class="image-placeholder3"
                                        src="{{ isset($data) ? ($data->url_path3 != '' && $data->url_path3 != null ? $data->url_path3 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                        width="100%" />
                                </label>
                                <span class="material-input"></span>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating set-relative">
                                @if (isset($data))
                                    @if ($data->url_path4 != '' && $data->url_path4 != null)
                                        <a class="delete-icon2" data-id="4" rel="tooltip" title="Padam">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="#f0300b" class="!tw-w-8"
                                                viewBox="0 0 24 24">
                                                <title>delete</title>
                                                <path
                                                    d="M19,4H15.5L14.5,3H9.5L8.5,4H5V6H19M6,19A2,2 0 0,0 8,21H16A2,2 0 0,0 18,19V7H6V19Z" />
                                            </svg>
                                        </a>
                                    @endif
                                @endif
                                <input type="file" name="status_image4" id="fileUpload4" class="hide">
                                <label class="control-label">Gambar Kerosakan</label>
                                <label for="fileUpload4">
                                    <img class="image-placeholder4"
                                        src="{{ isset($data) ? ($data->url_path4 != '' && $data->url_path4 != null ? $data->url_path4 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                        width="100%" />
                                </label>
                                <span class="material-input"></span>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating set-relative">
                                @if (isset($data))
                                    @if ($data->url_path5 != '' && $data->url_path5 != null)
                                        <a class="delete-icon2" data-id="5" rel="tooltip" title="Padam">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="#f0300b" class="!tw-w-8"
                                                viewBox="0 0 24 24">
                                                <title>delete</title>
                                                <path
                                                    d="M19,4H15.5L14.5,3H9.5L8.5,4H5V6H19M6,19A2,2 0 0,0 8,21H16A2,2 0 0,0 18,19V7H6V19Z" />
                                            </svg>
                                        </a>
                                    @endif
                                @endif
                                <input type="file" name="status_image5" id="fileUpload5" class="hide">
                                <label class="control-label">Gambar Kerosakan</label>
                                <label for="fileUpload5">
                                    <img class="image-placeholder5"
                                        src="{{ isset($data) ? ($data->url_path5 != '' && $data->url_path5 != null ? $data->url_path5 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                        width="100%" />
                                </label>
                                <span class="material-input"></span>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating set-relative">
                                @if (isset($data))
                                    @if ($data->url_path6 != '' && $data->url_path6 != null)
                                        <a class="delete-icon2" data-id="6" rel="tooltip" title="Padam">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="#f0300b" class="!tw-w-8"
                                                viewBox="0 0 24 24">
                                                <title>delete</title>
                                                <path
                                                    d="M19,4H15.5L14.5,3H9.5L8.5,4H5V6H19M6,19A2,2 0 0,0 8,21H16A2,2 0 0,0 18,19V7H6V19Z" />
                                            </svg>
                                        </a>
                                    @endif
                                @endif
                                <input type="file" name="status_image6" id="fileUpload6" class="hide">
                                <label class="control-label">Gambar Kerosakan</label>
                                <label for="fileUpload6">
                                    <img class="image-placeholder6"
                                        src="{{ isset($data) ? ($data->url_path6 != '' && $data->url_path6 != null ? $data->url_path6 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                        width="100%" />
                                </label>
                                <span class="material-input"></span>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating set-relative">
                                @if (isset($data))
                                    @if ($data->url_path7 != '' && $data->url_path7 != null)
                                        <a class="delete-icon2" data-id="7" rel="tooltip" title="Padam">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="#f0300b" class="!tw-w-8"
                                                viewBox="0 0 24 24">
                                                <title>delete</title>
                                                <path
                                                    d="M19,4H15.5L14.5,3H9.5L8.5,4H5V6H19M6,19A2,2 0 0,0 8,21H16A2,2 0 0,0 18,19V7H6V19Z" />
                                            </svg>
                                        </a>
                                    @endif
                                @endif
                                <input type="file" name="status_image7" id="fileUpload7" class="hide">
                                <label class="control-label">Gambar Kerosakan</label>
                                <label for="fileUpload7">
                                    <img class="image-placeholder7"
                                        src="{{ isset($data) ? ($data->url_path7 != '' && $data->url_path7 != null ? $data->url_path7 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                        width="100%" />
                                </label>
                                <span class="material-input"></span>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating set-relative">
                                @if (isset($data))
                                    @if ($data->url_path8 != '' && $data->url_path8 != null)
                                        <a class="delete-icon2" data-id="8" rel="tooltip" title="Padam">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="#f0300b" class="!tw-w-8"
                                                viewBox="0 0 24 24">
                                                <title>delete</title>
                                                <path
                                                    d="M19,4H15.5L14.5,3H9.5L8.5,4H5V6H19M6,19A2,2 0 0,0 8,21H16A2,2 0 0,0 18,19V7H6V19Z" />
                                            </svg>
                                        </a>
                                    @endif
                                @endif
                                <input type="file" name="status_image8" id="fileUpload8" class="hide">
                                <label class="control-label">Gambar Kerosakan</label>
                                <label for="fileUpload8">
                                    <img class="image-placeholder8"
                                        src="{{ isset($data) ? ($data->url_path8 != '' && $data->url_path8 != null ? $data->url_path8 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                        width="100%" />
                                </label>
                                <span class="material-input"></span>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating set-relative">
                                @if (isset($data))
                                    @if ($data->url_path9 != '' && $data->url_path9 != null)
                                        <a class="delete-icon2" data-id="9" rel="tooltip" title="Padam">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="#f0300b" class="!tw-w-8"
                                                viewBox="0 0 24 24">
                                                <title>delete</title>
                                                <path
                                                    d="M19,4H15.5L14.5,3H9.5L8.5,4H5V6H19M6,19A2,2 0 0,0 8,21H16A2,2 0 0,0 18,19V7H6V19Z" />
                                            </svg>
                                        </a>
                                    @endif
                                @endif
                                <input type="file" name="status_image9" id="fileUpload9" class="hide">
                                <label class="control-label">Gambar Kerosakan</label>
                                <label for="fileUpload9">
                                    <img class="image-placeholder9"
                                        src="{{ isset($data) ? ($data->url_path9 != '' && $data->url_path9 != null ? $data->url_path9 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                        width="100%" />
                                </label>
                                <span class="material-input"></span>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating set-relative">
                                @if (isset($data))
                                    @if ($data->url_path10 != '' && $data->url_path10 != null)
                                        <a class="delete-icon2" data-id="10" rel="tooltip" title="Padam">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="#f0300b" class="!tw-w-8"
                                                viewBox="0 0 24 24">
                                                <title>delete</title>
                                                <path
                                                    d="M19,4H15.5L14.5,3H9.5L8.5,4H5V6H19M6,19A2,2 0 0,0 8,21H16A2,2 0 0,0 18,19V7H6V19Z" />
                                            </svg>
                                        </a>
                                    @endif
                                @endif
                                <input type="file" name="status_image10" id="fileUpload10" class="hide">
                                <label class="control-label">Gambar Kerosakan</label>
                                <label for="fileUpload10">
                                    <img class="image-placeholder10"
                                        src="{{ isset($data) ? ($data->url_path10 != '' && $data->url_path10 != null ? $data->url_path10 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                        width="100%" />
                                </label>
                                <span class="material-input"></span>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating set-relative">
                                @if (isset($data))
                                    @if ($data->url_path11 != '' && $data->url_path11 != null)
                                        <a class="delete-icon2" data-id="11" rel="tooltip" title="Padam">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="#f0300b" class="!tw-w-8"
                                                viewBox="0 0 24 24">
                                                <title>delete</title>
                                                <path
                                                    d="M19,4H15.5L14.5,3H9.5L8.5,4H5V6H19M6,19A2,2 0 0,0 8,21H16A2,2 0 0,0 18,19V7H6V19Z" />
                                            </svg>
                                        </a>
                                    @endif
                                @endif
                                <input type="file" name="status_image11" id="fileUpload11" class="hide">
                                <label class="control-label">Gambar Kerosakan</label>
                                <label for="fileUpload11">
                                    <img class="image-placeholder11"
                                        src="{{ isset($data) ? ($data->url_path11 != '' && $data->url_path11 != null ? $data->url_path11 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                        width="100%" />
                                </label>
                                <span class="material-input"></span>
                            </div>
                        </div>
                    </div>
                </div>
                {{ Form::close() }}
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
            delete: "{{ route('aircraft_status.image') }}",
        };

        let id = {{ $data->id ?? 0 }};
        $(".delete-icon2").click(function() {
            axios.get(route.delete + '?id=' + id + '&image=' + $(this).attr("data-id"))
                .then(function(response) {
                    location.reload();
                });
        });



        function updatePlacholder(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    $('.image-placeholder').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        function updatePlacholder2(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    $('.image-placeholder2').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        function updatePlacholder3(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    $('.image-placeholder3').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        function updatePlacholder4(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    $('.image-placeholder4').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        function updatePlacholder5(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    $('.image-placeholder5').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        function updatePlacholder6(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    $('.image-placeholder6').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        function updatePlacholder7(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    $('.image-placeholder7').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        function updatePlacholder8(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    $('.image-placeholder8').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        function updatePlacholder9(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    $('.image-placeholder9').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        function updatePlacholder10(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    $('.image-placeholder10').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        function updatePlacholder11(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    $('.image-placeholder11').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }


        $("#fileUpload").change(function() {
            updatePlacholder(this);
        });

        $("#fileUpload2").change(function() {
            updatePlacholder2(this);
        });

        $("#fileUpload3").change(function() {
            updatePlacholder3(this);
        });

        $("#fileUpload4").change(function() {
            updatePlacholder4(this);
        });

        $("#fileUpload5").change(function() {
            updatePlacholder5(this);
        });

        $("#fileUpload6").change(function() {
            updatePlacholder6(this);
        });

        $("#fileUpload7").change(function() {
            updatePlacholder7(this);
        });

        $("#fileUpload8").change(function() {
            updatePlacholder8(this);
        });

        $("#fileUpload9").change(function() {
            updatePlacholder9(this);
        });

        $("#fileUpload10").change(function() {
            updatePlacholder10(this);
        });

        $("#fileUpload11").change(function() {
            updatePlacholder11(this);
        });
    </script>
@endsection

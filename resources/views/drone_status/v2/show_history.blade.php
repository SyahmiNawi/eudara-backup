@extends('layouts.v2.content_drone')

@section('styles')
@endsection

@section('page')
    @include('layouts.v2.drone')
    @include('layouts.v2.page_header', ['title' => 'Drone Status History', 'description' => 'Drone Status Sistem', 'breadcrumbs' => [
            [
                'name' => 'List',
                'url' => route('drone_status.index'),
                'active' => false,
            ],
            [
                'name' => 'Detail',
                'url' => route('drone_status.show', $data->drone_status_id),
                'active' => false,
            ],
            [
                'name' => 'Form',
                'url' => '#',
                'active' => true,
            ],
        ],])
    <div class="row">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="card custom-card">
                <div class="card-header tw-w-full">
                    <div class="tw-flex tw-w-full tw-justify-between tw-items-center">
                        <div>
                            History
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row pr-5 set-relative">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="pesawat_id" class="form-label">Updated By</label>
                                <br>{{ $data->updatedBy->jawatans->kod ?? '' }} {{ $data->updatedBy->nama ?? '-' }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status" class="form-label">History Date Time</label><br>
                                {{ \Carbon\Carbon::parse($data->created_at)->format('d/m/Y H:m') }}
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-3 set-relative">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="drone_id" class="form-label">Drone</label>
                                <br>{{ $data->drone->name ?? '-' }}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="status" class="form-label">Status</label><br>
                                {{ isset($data->status) ? ($data->status == 0 ? 'Serviceable' : '') : '' }}
                                {{ isset($data->status) ? ($data->status == 1 ? 'Plan For Maintenance' : '') : '' }}
                                {{ isset($data->status) ? ($data->status == 2 ? 'Unserviceable' : '') : '' }}
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-4 set-relative">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label" for="description">Description</label>
                                <br>{{ $data->description ?? '-' }}
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-4 set-relative">
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating">
                                <label class="control-label">Gambar Drone</label>
                                <img class="image-placeholder"
                                    src="{{ isset($data) ? ($data->url_path != '' && $data->url_path != null ? $data->url_path : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                    width="100%" />
                                <span class="material-input"></span>
                            </div>
                        </div>
                    </div>
                    <br/>
                    <div class="row pr-5 mt-3 set-relative">
                        @if($data->url_path2 != '' && $data->url_path2 != null)
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating">
                                <label class="control-label">Gambar Kerosakan </label>
                                <img class="image-placeholder"
                                    src="{{ isset($data) ? ($data->url_path2 != '' && $data->url_path2 != null ? $data->url_path2 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                    width="100%" />
                                <span class="material-input"></span>
                            </div>
                        </div>
                        @endif
                        @if($data->url_path3 != '' && $data->url_path3 != null)
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating">
                                <label class="control-label">Gambar Kerosakan</label>
                                <img class="image-placeholder"
                                    src="{{ isset($data) ? ($data->url_path3 != '' && $data->url_path3 != null ? $data->url_path3 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                    width="100%" />
                                <span class="material-input"></span>
                            </div>
                        </div>
                        @endif
                        @if($data->url_path4 != '' && $data->url_path4 != null)
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating">
                                <label class="control-label">Gambar Kerosakan</label>
                                <img class="image-placeholder"
                                    src="{{ isset($data) ? ($data->url_path4 != '' && $data->url_path4 != null ? $data->url_path4 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                    width="100%" />
                                <span class="material-input"></span>
                            </div>
                        </div>
                        @endif
                        @if($data->url_path5 != '' && $data->url_path5 != null)
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating">
                                <label class="control-label">Gambar Kerosakan</label>
                                <img class="image-placeholder"
                                    src="{{ isset($data) ? ($data->url_path5 != '' && $data->url_path5 != null ? $data->url_path5 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                    width="100%" />
                                <span class="material-input"></span>
                            </div>
                        </div>
                        @endif
                        @if($data->url_path6 != '' && $data->url_path6 != null)
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating">
                                <label class="control-label">Gambar Kerosakan</label>
                                <img class="image-placeholder"
                                    src="{{ isset($data) ? ($data->url_path6 != '' && $data->url_path6 != null ? $data->url_path6 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                    width="100%" />
                                <span class="material-input"></span>
                            </div>
                        </div>
                        @endif
                        @if($data->url_path7 != '' && $data->url_path7 != null)
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating">
                                <label class="control-label">Gambar Kerosakan</label>
                                <img class="image-placeholder"
                                    src="{{ isset($data) ? ($data->url_path7 != '' && $data->url_path7 != null ? $data->url_path7 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                    width="100%" />
                                <span class="material-input"></span>
                            </div>
                        </div>
                        @endif
                        @if($data->url_path8 != '' && $data->url_path8 != null)
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating">
                                <label class="control-label">Gambar Kerosakan</label>
                                <img class="image-placeholder"
                                    src="{{ isset($data) ? ($data->url_path8 != '' && $data->url_path8 != null ? $data->url_path8 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                    width="100%" />
                                <span class="material-input"></span>
                            </div>
                        </div>
                        @endif
                        @if($data->url_path9 != '' && $data->url_path9 != null)
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating">
                                <label class="control-label">Gambar Kerosakan</label>
                                <img class="image-placeholder"
                                    src="{{ isset($data) ? ($data->url_path9 != '' && $data->url_path9 != null ? $data->url_path9 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                    width="100%" />
                                <span class="material-input"></span>
                            </div>
                        </div>
                        @endif
                        @if($data->url_path10 != '' && $data->url_path10 != null)
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating">
                                <label class="control-label">Gambar Kerosakan</label>
                                <img class="image-placeholder"
                                    src="{{ isset($data) ? ($data->url_path10 != '' && $data->url_path10 != null ? $data->url_path10 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                    width="100%" />
                                <span class="material-input"></span>
                            </div>
                        </div>
                        @endif
                        @if($data->url_path11 != '' && $data->url_path11 != null)
                        <div class="col-sm-12 col-md-6">
                            <div class="form-group label-floating">
                                <label class="control-label">Gambar Kerosakan</label>
                                <img class="image-placeholder"
                                    src="{{ isset($data) ? ($data->url_path11 != '' && $data->url_path11 != null ? $data->url_path11 : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                    width="100%" />
                                <span class="material-input"></span>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')

@endsection

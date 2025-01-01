@extends('layouts.v2.content_landing')

@section('styles')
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
    table tr td {
        padding-left: 10px;
        padding-right: 10px;
        padding-top: 5px;
        padding-bottom: 5px;
        border: 1px gray solid
    }
</style>
@endsection

@section('page')
    @include('layouts.v2.aircraft')
    @include('layouts.v2.page_header', ['title' => 'Landing Point', 'description' => 'Landing Point Sistem', 'breadcrumbs' => [
        [
            'name' => 'List',
            'url' => route('landing.index'),
            'active' => false,
        ],
        [
            'name' => 'Detail',
            'url' => '#',
            'active' => true,
        ]
    ]])
    <div class="row">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="card custom-card">
                <div class="card-header tw-w-full">
                    <div class="tw-flex tw-w-full tw-justify-between tw-items-center">
                        <div>
                            Detail
                        </div>
                        <div>
                            <a href="{{ route('landing.edit', $data->id) }}" class="btn btn-primary pull-right" id="add-new-user">
                            Kemaskini
                            Landing Point</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="card-body">
                        <table class="w-100 border main-table">
                            <tr>
                                <td colspan="2">
                                    <label class="form-label">Nama Landing Point</label>
                                    <br>{{ $data->nama_lp ?? '' }}
                                </td>
                                <td>
                                    <label for="negeri_id" class="form-label">Negeri</label>
                                    <br>{{ $data->negeri->negeri ?? '-' }}
                                </td>
                                <td>
                                    <label class="form-label">Daerah</label>
                                    <br>{{ $data->daerahs->daerah ?? '' }}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <label class="form-label">Latitud</label>
                                    <br>{{ $data->cardinal_lat }} {{ $data->degree_lat }}&deg; {{ $data->minute_lat }}' {{ $data->second_lat }}"
                                </td>
                                <td>
                                    <label class="form-label">Longitud</label>
                                    <br>{{ $data->cardinal_long }} {{ $data->degree_long }}&deg; {{ $data->minute_long }}' {{ $data->second_long }}"
                                </td>
                                <td>
                                    <label class="form-label">Ketinggian</label>
                                    <br>{{ $data->ketinggian ?? '' }} {{ isset($data->ketinggian_type) ? $data->ketinggian_type == 0 ? 'Feet' : 'Meter' : ''}}
                                </td>
                                <td>
                                    <label class="form-label">Saiz</label>
                                    <br>{{ $data->saiz ?? '' }} {{  isset($data->saiz_type) ? $data->saiz_type == 0 ? 'Square Feet' : 'Square Meter' : ''}}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <label for="condition" class="form-label">Condition</label><br>
                                    {{ isset($data->condition) ? ($data->condition == 0 ? 'Good Condition' : '') : '' }}
                                    {{ isset($data->condition) ? ($data->condition == 1 ? 'Under Maintenance' : '') : '' }}
                                    {{ isset($data->condition) ? ($data->condition == 2 ? 'Bad Condition' : '') : '' }}
                                </td>
                                <td>
                                    <label for="category" class="form-label">Category</label><br>
                                    {{ isset($data->category) ? ($data->category == 0 ? 'Extric' : '') : '' }}
                                    {{ isset($data->category) ? ($data->category == 1 ? 'Open Field' : '') : '' }}
                                    {{ isset($data->category) ? ($data->category == 2 ? 'Confine Area' : '') : '' }}
                                    {{ isset($data->category) ? ($data->category == 3 ? 'Hill Top' : '') : '' }}
                                </td>
                                <td>
                                    <label for="surface" class="form-label">Surface Type</label><br>
                                    {{ isset($data->surface) ? ($data->surface == 0 ? 'Tanah keras' : '') : '' }}
                                    {{ isset($data->surface) ? ($data->surface == 1 ? 'Tanah merah' : '') : '' }}
                                    {{ isset($data->surface) ? ($data->surface == 2 ? 'Berbatu' : '') : '' }}
                                    {{ isset($data->surface) ? ($data->surface == 3 ? 'Rumput' : '') : '' }}
                                </td>
                                <td>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="4">
                                    <label class="form-label">Catatan</label>
                                    <br>{{ $data->catatan }}
                                </td>
                            </tr>
                        </table>
                        <div class="row pr-5 mt-4 set-relative">
                            <div class="col-sm-12 col-md-6">
                                <div class="form-group label-floating">
                                    <label class="control-label">Gambar</label><br>
                                    <img class="image-placeholder"
                                        src="{{ isset($data) ? ($data->url_path != '' && $data->url_path != null ? $data->url_path : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                                        width="100%" />
                                    <span class="material-input"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')

@endsection

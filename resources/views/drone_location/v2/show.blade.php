@extends('layouts.v2.content_drone')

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
    @include('layouts.v2.drone')
    @include('layouts.v2.page_header', ['title' => 'Drone Location', 'description' => 'Drone Location Sistem', 'breadcrumbs' => [
        [
            'name' => 'List',
            'url' => route('location.index'),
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
                            <a href="{{ route('location.edit', $data->id) }}" class="btn btn-primary pull-right" id="add-new-user">
                            Kemaskini
                            Drone Location</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="w-100 border main-table">
                        <tr>
                            <td colspan="2">
                                <label class="form-label">Drone</label>
                                <br>{{ $data->drone->name ?? '-' }}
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
                            <td colspan="2">
                                <label class="form-label">Latitud</label>
                                <br>{{ $data->latitud }}"
                            </td>
                            <td colspan="2">
                                <label class="form-label">Longitud</label>
                                <br>{{ $data->longitud }}"
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4">
                                <label class="form-label">Catatan</label>
                                <br>{{ $data->catatan }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')

@endsection

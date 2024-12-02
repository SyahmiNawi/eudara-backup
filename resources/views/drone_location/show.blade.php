@extends('layouts.app_drone_status')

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
        table tr td {
            padding-left: 10px;
            padding-right: 10px;
            padding-top: 5px;
            padding-bottom: 5px;
            border: 1px gray solid
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header card-header-primary">
                        <h4 class="card-title">DRONE LOCATION</h4>
                    </div>
                    <div class="card-body">
                        <table class="w-100 border main-table">
                            <tr>
                                <td colspan="2">
                                    <label class="title">Drone</label>
                                    <br>{{ $data->drone->name ?? '-' }}
                                </td>
                                <td>
                                    <label for="negeri_id" class="title">Negeri</label>
                                    <br>{{ $data->negeri->negeri ?? '-' }}
                                </td>
                                <td>
                                    <label class="title">Daerah</label>
                                    <br>{{ $data->daerahs->daerah ?? '' }}
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <label class="title">Latitud</label>
                                    <br>{{ $data->latitud }}"
                                </td>
                                <td colspan="2">
                                    <label class="title">Longitud</label>
                                    <br>{{ $data->longitud }}"
                                </td>
                            </tr>
                            <tr>
                                <td colspan="4">
                                    <label class="title">Catatan</label>
                                    <br>{{ $data->catatan }}
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="card-footer">
                        <div class="row w-100">
                            <div class="col">
                                <a href="{{ route('location.index') }}"
                                    class="btn btn-success">Kembali</a>
                                    {{-- <a href="{{ route('landing.print', $data->id) }}" class="btn waves-effect waves-light btn-info mr-2"><i class="fa fa-print"></i></a> --}}
                            </div>
                            <div class="col">
                                <a href="{{ route('location.edit', $data->id) }}"
                                    class="btn btn-primary pull-right">Kemaskini Drone Location</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>

    </script>
@endsection

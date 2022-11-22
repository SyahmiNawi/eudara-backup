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
                    <div class="card-header card-header-primary">
                        <h4 class="card-title">TRAINING SCHEDULE</h4>
                    </div>
                    <form>
                        <div class="card-body">
                            <div class="row pr-5 mt-2 set-relative">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="pesawat_id" class="title">Aircraft<span class="red">*</span></label>
                                        <br>{{ $data->pesawat->nama_pesawat ?? '-' }}
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="title" for="etd">ETD</label>
                                        <br>{{\Carbon\Carbon::parse($data->etd)->format('d-m-Y H:m')}}
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="current_hour" class="title">Duration</label>
                                        <br>{{ $data->duration ?? '-' }}
                                    </div>
                                </div>
                            </div>
                            <div class="row pr-5 mt-2 set-relative">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="route" class="title">Route</label>
                                        <br>{{ $data->route ?? '-' }}
                                    </div>
                                </div>
                            </div>
                            <div class="row pr-5 mt-2 set-relative">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="title" for="description">Remarks</label>
                                        <br>{{ $data->remarks ?? '-' }}
                                    </div>
                                </div>
                            </div>
                            <div class="row pr-5 mt-2 set-relative">
                                @foreach ($data->crews as $crew)
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="title" for="description">Crew</label>
                                            <br>{{ ($crew->user->jawatans->kod ?? '') . ' ' .  ($crew->user->nama ?? '-') }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="card-footer">
                                <div class="row w-100">
                                    <div class="col">
                                        <a href="{{ route('training.index') }}"
                                            class="btn btn-success">Kembali</a>
                                    </div>
                                    <div class="col">
                                        <a href="{{ route('training.edit', $data->id) }}"
                                            class="btn btn-primary pull-right">Kemaskini Training Schedule</a>
                                    </div>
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

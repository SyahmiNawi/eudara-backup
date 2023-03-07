@extends('layouts.app_aircraft_maintenance')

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

        td {
            border: 1px solid;
            padding-top: 5px;
            padding-bottom: 5px;
            padding-left: 15px;
            padding-right: 15px;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header card-header-primary">
                        <h4 class="card-title">AIRCRAFT MAINTENANCE PLANNING</h4>
                    </div>
                    <div class="card-body">
                        <div class="row pr-5 mt-2 set-relative">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="pesawat_id" class="title">Aircraft<span class="red">*</span></label>
                                    <br>{{ $data->pesawat->nama_pesawat }}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="work_order" class="title">Work Order No.</label>
                                    <br>{{ $data->work_order ?? '' }}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="current_hour" class="title">Current Hours</label>
                                    <br>{{ $data->current_hours ?? '' }}
                                </div>
                            </div>
                        </div>
                        @if(!in_array($data->pesawat_id, [3,6,7]))
                        <div id="extra" class="row pr-5 mt-2 set-relative hidden">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="work_order" class="title">Engine No.1 Hours</label>
                                    <br>{{ $data->engine1 ?? '' }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="engine2" class="title">Engine No.2 Hours</label>
                                    <br>{{ $data->engine2 ?? '' }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="landing_cycle" class="title">Landing Cycle</label>
                                    <br>{{ $data->landing_cycle ?? '' }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="apu_hours" class="title">APU Hours</label>
                                    <br>{{ $data->apu_hours ?? '' }}
                                </div>
                            </div>
                        </div>
                        @endif
                        <div class="row pr-5 mt-2 set-relative">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="work_type" class="title">Work Type</label><br>
                                    {{ isset($data->work_type) ? ($data->work_type == 0 ? 'Scheduled Maintenance Inspection (SMI)' : '') : '' }}
                                    {{ isset($data->work_type) ? ($data->work_type == 1 ? 'Unscheduled Maintenance Check (UMC)' : '') : '' }}
                                    {{ isset($data->work_type) ? ($data->work_type == 2 ? 'Modification' : '') : '' }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status" class="title">Status</label><br>
                                    {{ isset($data->status) ? ($data->status == 0 ? 'Completed' : '') : '' }}
                                    {{ isset($data->status) ? ($data->status == 1 ? 'In-Progress' : '') : '' }}
                                    {{ isset($data->status) ? ($data->status == 2 ? 'Pending' : '') : '' }}
                                </div>
                            </div>
                        </div>
                        @if ($data->work_type == 2)
                        <label for="status" class="title mt-2 schedule">Modification</label>
                        <div class="row pr-5 set-relative schedule">
                            @foreach ($data->schedule as $dt)
                            <div class="col-md-3">
                                {{ $dt->maintenance->name ?? '-' }}
                            </div>
                            @endforeach
                        </div>
                        @endif

                        <div class="row pr-5 mt-2 set-relative">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="title" for="description">Description</label><br>
                                    {{ $data->description ?? '' }}
                                </div>
                            </div>
                        </div>
                        <div class="row pr-5 mt-2 set-relative">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="title" for="date_in">Date In</label><br>
                                    {{ isset($data->date_in) ? \Carbon\Carbon::parse($data->date_in)->format('d-m-Y H:m') : '' }}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="title" for="date_out">Date Out</label><br>
                                    {{ isset($data->date_out) ? \Carbon\Carbon::parse($data->date_out)->format('d-m-Y H:m') : '' }}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="title" for="date_estimated">Date Estimated</label><br>
                                    {{ isset($data->date_estimated) ? \Carbon\Carbon::parse($data->date_estimated)->format('d-m-Y H:m') : '' }}
                                </div>
                            </div>
                        </div>
                        @if($data->remarks !== null)
                        <div class="row pr-5 mt-2 set-relative text-rose">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="title" for="description">Remarks</label><br>
                                    {{ $data->remarks ?? '' }}
                                </div>
                            </div>
                        </div>
                        @endif
                        <label class="title mt-2 schedule">Parts</label>
                        <div class="row pr-5 ml-1 set-relative schedule">
                            <table class="w-100 border">
                                <tr>
                                    <td class="font-weight-bold">Part In</td>
                                    <td class="font-weight-bold">Part Out</td>
                                    <td class="font-weight-bold">Serial Number</td>
                                    <td class="font-weight-bold">Quantity</td>
                                </tr>
                            @foreach ($data->part as $dt)
                                <tr>
                                    <td>{{ $dt->part_in ?? '-' }}</td>
                                    <td>{{ $dt->part_out ?? '-' }}</td>
                                    <td>{{ $dt->serial ?? '-' }}</td>
                                    <td> {{ $dt->quantity ?? '-' }}</td>
                                </tr>
                            @endforeach
                            </table>
                        </div>
                        <div class=" pr-5 mt-4 set-relative">
                                <label class="title">Document</label><br>
                                @if (isset($data->doc_path))
                                    <a href="{{ $data->file_path }}" target="_blank">{{ $data->doc_path }}</a>
                                @else
                                    No Document
                                @endif
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="row w-100">
                            <div class="col">
                                <a href="{{ route('aircraft_maintenance.index') }}"
                                    class="btn btn-success">Kembali</a>
                            </div>
                            <div class="col">
                                <a href="{{ route('aircraft_maintenance.edit', $data->id) }}"
                                    class="btn btn-primary pull-right">Kemaskini Aircraft Maintenance</a>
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

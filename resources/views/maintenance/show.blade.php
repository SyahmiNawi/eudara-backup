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
                        <h4 class="card-title">AIRCRAFT MAINTENANCE ACTIVITY</h4>
                    </div>
                    <div class="card-body">
                        <table class="w-100 border main-table">
                            <tr>
                                <td colspan="2">
                                    <label for="pesawat_id" class="title">Aircraft</label>
                                    <br>{{ $data->pesawat->nama_pesawat }}
                                </td>
                                <td>
                                    <label for="work_order" class="title">Work Order No.</label>
                                    <br>{{ $data->work_order ?? '' }}
                                </td>
                                <td>
                                    <label for="current_hour" class="title">Current Hours</label>
                                    <br>{{ $data->current_hours ?? '' }}
                                </td>
                            </tr>
                            @if(!in_array($data->pesawat_id, [3,6,7]))
                            <tr>
                                <td>
                                    <label for="work_order" class="title">Engine No.1 Hours</label>
                                    <br>{{ $data->engine1 ?? '' }}
                                </td>
                                <td>
                                    <label for="engine2" class="title">Engine No.2 Hours</label>
                                    <br>{{ $data->engine2 ?? '' }}
                                </td>
                                <td>
                                    <label for="landing_cycle" class="title">Landing Cycle</label>
                                    <br>{{ $data->landing_cycle ?? '' }}
                                </td>
                                <td>
                                    <label for="apu_hours" class="title">APU Hours</label>
                                    <br>{{ $data->apu_hours ?? '' }}
                                </td>
                            </tr>
                            @endif
                            <tr>
                                @php
                                if($data->work_type == 2) {
                                        $smi_type = '';
                                        if($data->smi_type === 0) { $smi_type = ' (Hours)'; }
                                        if($data->smi_type === 1) { $smi_type = ' (Calendar)'; }
                                        if($data->smi_type === 2) { $smi_type = ' (Others)'; }
                                }
                                @endphp

                                <td colspan="2">
                                    <label for="work_type" class="title">Work Type</label><br>
                                    {{ isset($data->work_type) ? ($data->work_type == 0 ? 'Modification' : '') : '' }}
                                    {{ isset($data->work_type) ? ($data->work_type == 1 ? 'Unscheduled Maintenance Check (UMC)' : '') : '' }}
                                    {{ isset($data->work_type) ? ($data->work_type == 2 ? 'Scheduled Maintenance Inspection (SMI)' . $smi_type : '') : '' }}

                                </td>
                                <td colspan="2">
                                    <label for="status" class="title">Status</label><br>
                                    {{ isset($data->status) ? ($data->status == 0 ? 'Completed' : '') : '' }}
                                    {{ isset($data->status) ? ($data->status == 1 ? 'In-Progress' : '') : '' }}
                                    {{ isset($data->status) ? ($data->status == 2 ? 'Pending' : '') : '' }}
                                </td>
                            </tr>
                            @if ($data->work_type == 2 && $data->smi_type === 0)
                            <tr>
                                <td colspan="4">
                                    <label for="status" class="title mt-2 schedule">Scheduled Maintenance Inspection (SMI)</label>
                                    <div class="row pr-5 set-relative schedule">
                                        @foreach ($data->schedule as $dt)
                                        <div class="col-md-2">
                                            {{ $dt->maintenance->name ?? '-' }}
                                        </div>
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                            @endif
                            @if ($data->work_type == 2 && $data->smi_type === 1)
                            <tr>
                                <td colspan="4">
                                    <label for="status" class="title mt-2 schedule">Scheduled Maintenance Inspection (SMI)</label>
                                    <div class="row pr-5 set-relative schedule">
                                        @foreach ($data->calendar as $dt)
                                        <div class="col-md-2">
                                            {{ $dt->maintenance->name ?? '-' }}
                                        </div>
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                            @endif
                            @if ($data->work_type == 2 && $data->smi_type === 2)
                            <tr>
                                <td colspan="4">
                                    <label for="status" class="title mt-2 schedule">Scheduled Maintenance Inspection (SMI)</label>
                                    {{ $data->others ?? '' }}
                                </td>
                            <tr>
                                <td colspan="4">
                                    <label class="title" for="description">Description</label><br>
                                    {{ $data->description ?? '' }}
                                </td>
                            </tr>
                            @endif
                            <tr>
                                <td>
                                    <label class="title" for="date_in">Date In</label><br>
                                    {{ isset($data->date_in) ? \Carbon\Carbon::parse($data->date_in)->format('d-m-Y H:m') : '' }}
                                </td>
                                <td>
                                    <label class="title" for="date_out">Date Out</label><br>
                                    {{ isset($data->date_out) ? \Carbon\Carbon::parse($data->date_out)->format('d-m-Y H:m') : '' }}
                                </td>
                                <td>
                                    <label class="title" for="date_estimated">Date Estimated</label><br>
                                    {{ isset($data->date_estimated) ? \Carbon\Carbon::parse($data->date_estimated)->format('d-m-Y H:m') : '' }}
                                </td>
                                <td></td>
                            </tr>
                            @if($data->remarks !== null)
                            <tr>
                                <td colspan="4">
                                    <label class="title" for="description">Remarks</label><br>
                                    {{ $data->remarks ?? '' }}
                                </td>
                            </tr>
                            @endif
                        <table/>

                        <label class="title mt-2 schedule">Parts</label>
                        <div class="row pr-5 ml-1 set-relative schedule">
                            <table class="w-100 border mb-2">
                                @foreach ($data->part as $dt)
                                <tr>
                                    <td class="text-bold" rowspan="2">Part : {{ $dt->part_in ?? '-' }}</td>
                                    <td class="text-bold" rowspan="2">Description : {{ $dt->description_in ?? '-' }}</td>
                                    <td class="text-bold" rowspan="2">Part Number : {{ $dt->part_number_in ?? '-' }}</td>
                                    <td class="text-bold">Serial Number In: {{ $dt->serial_in ?? '-' }}</td>
                                    <td class="text-bold" rowspan="2">Quantity : {{ $dt->quantity_in ?? '-' }}</td>
                                    <td class="text-bold" rowspan="2">Unit : {{ $dt->unit ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-bold">Serial Number Out : {{ $dt->serial_out ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </table>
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
                            <div class="flex">
                                @permission('update_maintenance_amo')
                                <a href="{{ route('aircraft_maintenance.edit_amo', $data->id) }}"
                                    class="btn btn-primary pull-right mr-2">Kemaskini Aircraft Maintenance (AMO)</a>
                                @endpermission
                                @permission('update_maintenance')
                                <a href="{{ route('aircraft_maintenance.edit', $data->id) }}"
                                    class="btn btn-primary pull-right">Kemaskini Aircraft Maintenance</a>
                                @endpermission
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

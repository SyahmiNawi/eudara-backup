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
                        <h4 class="card-title">TECHNICAL PUBLICATION</h4>
                    </div>
                    <div class="card-body">
                        <div class="row pr-5 mt-5 set-relative">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="pesawat_id" class="title">Aircraft</label><br>
                                    {{ $data->pesawat->nama_pesawat }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name" class="title">Document Name</label><br>
                                    {{ $data->name ?? '' }}

                                </div>
                            </div>
                        </div>
                        <div class="row pr-5 mt-5 set-relative">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description" class="title">Description</label><br>
                                    {{ $data->description ?? '' }}
                                </div>
                            </div>
                        </div>
                        <div class="row pr-5 mt-5 set-relative">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="date" class="title">Date Publication</label><br>
                                    {{ $data->date ?? '' }}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="type" class="title">Document Type</label><br>
                                    {{ isset($data->type) ? ($data->type == 0 ? ' Maintenance Manual' : '') : '' }}
                                    {{ isset($data->type) ? ($data->type == 1 ? 'Flight Manual' : '') : '' }}
                                    {{ isset($data->type) ? ($data->type == 2 ? 'Service Bulletin' : '') : '' }}
                                    {{ isset($data->type) ? ($data->type == 3 ? 'Airworthiness Directive' : '') : '' }}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="status" class="title">Document Status</label><br>
                                    {{ isset($data->status) ? ($data->status == 0 ? 'Mandatory' : '') : '' }}
                                    {{ isset($data->status) ? ($data->status == 0 ? 'Optional' : '') : '' }}
                                    {{ isset($data->status) ? ($data->status == 0 ? ' Not Applicable' : '') : '' }}
                                </div>
                            </div>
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
                                <a href="{{ route('technical_publication.index') }}"
                                    class="btn btn-success">Kembali</a>
                            </div>
                            <div class="col">
                                <a href="{{ route('technical_publication.edit', $data->id) }}"
                                    class="btn btn-primary pull-right">Kemaskini Teachnical Publication</a>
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

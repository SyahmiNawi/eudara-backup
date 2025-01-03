@extends('layouts.v2.content_maintenance')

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
    @include('layouts.v2.page_header', ['title' => 'Technical Record', 'description' => 'Technical Record Sistem', 'breadcrumbs' => [
        [
            'name' => 'Aircraft',
            'url' => route('technical_record.index'),
            'active' => false,
        ],
        [
            'name' => 'List',
            'url' => route('technical_record.pesawat', $data->pesawat_id),
            'active' => false,
        ],
        [
            'name' => 'Detail',
            'url' => "#",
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
                            <a href="{{ route('technical_record.edit', $data->id) }}" class="btn btn-primary pull-right" id="add-new-user">
                            Kemaskini
                            Technical Record</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row pr-5 mt-2 set-relative">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="pesawat_id" class="form-title">Aircraft</label><br>
                                {{ $data->pesawat->nama_pesawat ?? '-' }}
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-3 set-relative">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-title" for="work_order">Work Order No</label><br>
                                {{ $data->work_order ?? '-' }}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-title" for="name">Document Name</label><br>
                                {{ $data->name ?? '-' }}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-title" for="work_package">Work Package No</label><br>
                                {{ $data->work_package ?? '-' }}
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-3 set-relative">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-title" for="work_sheet">Work Sheet No</label><br>
                                {{ $data->work_sheet ?? '-' }}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-title" for="part_report">Part Report</label><br>
                                {{ $data->part_report ?? '-' }}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-title" for="tool_report">Tool Report</label><br>
                                {{ $data->tool_report ?? '-' }}
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-3 set-relative">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="description" class="form-title">Description</label><br>
                                {{ $data->description ?? '' }}
                            </div>
                        </div>
                    </div>
                    <div class=" pr-5 mt-4 set-relative">
                            <label class="form-title">Document</label><br>
                            @if (isset($data->doc_path))
                                <a href="{{ $data->file_path }}" target="_blank">{{ $data->doc_path }}</a>
                            @else
                                No Document
                            @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')

@endsection

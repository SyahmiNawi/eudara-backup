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
    @include('layouts.v2.page_header', ['title' => 'Technical Publication Activity', 'description' => 'Technical Publication Activity Sistem', 'breadcrumbs' => [
        [
            'name' => 'List',
            'url' => route('technical_publication.index'),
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
                            <a href="{{ route('technical_publication.edit', $data->id) }}" class="btn btn-primary pull-right" id="add-new-user">
                            Kemaskini
                            Technical Publication Activity</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row pr-5 set-relative">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="pesawat_id" class="form-label">Aircraft</label><br>
                                {{ $data->pesawat->nama_pesawat }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name" class="form-label">Document Name</label><br>
                                {{ $data->name ?? '' }}

                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-3 set-relative">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="description" class="form-label">Description</label><br>
                                {{ $data->description ?? '' }}
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-3 set-relative">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="date" class="form-label">Date Publication</label><br>
                                {{ $data->date ?? '' }}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="type" class="form-label">Document Type</label><br>
                                {{ isset($data->type) ? ($data->type == 0 ? ' Maintenance Manual' : '') : '' }}
                                {{ isset($data->type) ? ($data->type == 1 ? 'Flight Manual' : '') : '' }}
                                {{ isset($data->type) ? ($data->type == 2 ? 'Service Bulletin' : '') : '' }}
                                {{ isset($data->type) ? ($data->type == 3 ? 'Airworthiness Directive' : '') : '' }}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="status" class="form-label">Document Status</label><br>
                                {{ isset($data->status) ? ($data->status == 0 ? 'Mandatory' : '') : '' }}
                                {{ isset($data->status) ? ($data->status == 0 ? 'Optional' : '') : '' }}
                                {{ isset($data->status) ? ($data->status == 0 ? ' Not Applicable' : '') : '' }}
                            </div>
                        </div>
                    </div>
                    <div class=" pr-5 mt-4 set-relative">
                            <label class="form-label">Document</label><br>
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

@extends('layouts.v2.content_readiness')

@section('styles')
<style type="text/css">
    .main-table tr {
        }

    .main-table td {
        border: 1px solid;
        padding-top: 5px;
        padding-bottom: 5px;
        padding-left: 15px;
        padding-right: 15px;
    }
</style>
@endsection

@section('page')
    @include('layouts.v2.aircraft')
    @include('layouts.v2.page_header', ['title' => 'Training Scheduler', 'breadcrumbs' => [
        [
            'name' => 'List',
            'url' => route('training.index'),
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
                            <a href="{{ route('training.edit', $data->id) }}" class="btn btn-primary pull-right" id="add-new-user">
                            Kemaskini
                            Training Scheduler</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row pr-5 mt-2 set-relative">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="pesawat_id" class="form-title">Aircraft<span class="red">*</span></label>
                                <br>{{ $data->pesawat->nama_pesawat ?? '-' }}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-title" for="etd">ETD</label>
                                <br>{{\Carbon\Carbon::parse($data->etd)->format('d-m-Y H:m')}}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="current_hour" class="form-title">Duration</label>
                                <br>{{ $data->duration ?? '-' }}
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-2 set-relative">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="route" class="form-title">Route</label>
                                <br>{{ $data->route ?? '-' }}
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-2 set-relative">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-title" for="description">Remarks</label>
                                <br>{{ $data->remarks ?? '-' }}
                            </div>
                        </div>
                    </div>
                    <div class="row pr-5 mt-2 set-relative">
                        @foreach ($data->crews as $crew)
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-title" for="description">Crew</label>
                                    <br>{{ ($crew->user->jawatans->kod ?? '') . ' ' .  ($crew->user->nama ?? '-') }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')

@endsection


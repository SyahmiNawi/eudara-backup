@extends('layouts.v2.content_main')

@section('styles')

@endsection

@section('page')
    @include('layouts.v2.aircraft')
    <div class="tw-w-full tw-overflow-x-auto">
        <div class="tw-grid tw-grid-cols-7 tw-gap-4 tw-sm:grid-cols-2 tw-mb-5 tw-min-w-[850px]">
            @permission('papar_permohonan')
            <a href="{{ route('dashboard.index') }}" class="item-icon text-center tw-flex tw-flex-col tw-items-center tw-mt-24 tw-min-w-40">
                <span class="tw-relative">Permohonan Pesawat
                    <div class="tw-flex tw-justify-center tw-m-auto tw-absolute tw--top-20 tw-right-[calc(50%-40px)]">
                        <img src="{{ asset('img/permohonan.png') }}" alt="" width="80px">
                    </div>
                </span>
            </a>
            @endpermission

            @permission('display_landing')
            <a href="{{ route('landing.index') }}" class="item-icon text-center tw-flex tw-flex-col tw-items-center tw-mt-24 tw-min-w-40">
                <span class="tw-relative">Landing Point
                    <div class="tw-flex tw-justify-center tw-m-auto tw-absolute tw--top-20 tw-right-[calc(50%-40px)]">
                        <img src="{{ asset('img/landing.png') }}" alt="" width="80px">
                    </div>
                </span>
            </a>
            @endpermission

            @permission('display_aircraft_status')
            <a href="{{ route('aircraft_status.index') }}" class="item-icon text-center tw-flex tw-flex-col tw-items-center tw-mt-24 tw-min-w-40">
                <span class="tw-relative">Aircraft Status
                    <div class="tw-flex tw-justify-center tw-m-auto tw-absolute tw--top-20 tw-right-[calc(50%-40px)]">
                        <img src="{{ asset('img/status.png') }}" alt="" width="80px">
                    </div>
                </span>
            </a>
            @endpermission

            @permission('display_drone_status')
            <a href="{{ route('dashboard.drone') }}"  class="item-icon text-center tw-flex tw-flex-col tw-items-center tw-mt-24 tw-min-w-40">
                <span class="tw-relative">Drone Status
                    <div class="tw-flex tw-justify-center tw-m-auto tw-absolute tw--top-20 tw-right-[calc(50%-40px)]">
                        <img src="{{ asset('img/drone.png') }}" alt="" width="80px">
                    </div>
                </span>
            </a>
            @endpermission

            @permission('display_maintenance')
            <a href="{{ route('aircraft_maintenance.index') }}" class="item-icon text-center tw-flex tw-flex-col tw-items-center tw-mt-24 tw-min-w-40">
                <span class="tw-relative">Aircraft Maintenance Activity
                    <div class="tw-flex tw-justify-center tw-m-auto tw-absolute tw--top-20 tw-right-[calc(50%-40px)]">
                        <img src="{{ asset('img/maintenance.png') }}" alt="" width="80px">
                    </div>
                </span>
            </a>
            @endpermission

            @permission('display_readiness')
            <a href="{{ route('aircrew_readiness.index') }}" class="item-icon text-center tw-flex tw-flex-col tw-items-center tw-mt-24 tw-min-w-40">
                <span class="tw-relative">Aircrew Readiness
                    <div class="tw-flex tw-justify-center tw-m-auto tw-absolute tw--top-20 tw-right-[calc(50%-40px)]">
                        <img src="{{ asset('img/readiness.png') }}" alt="" width="80px">
                    </div>
                </span>
            </a>
            @endpermission

            @permission('administrator')
            <a href="{{ route('users.index') }}" class="item-icon text-center tw-flex tw-flex-col tw-items-center tw-mt-24 tw-min-w-40">
                <span class="tw-relative">Administration
                    <div class="tw-flex tw-justify-center tw-m-auto tw-absolute tw--top-20 tw-right-[calc(50%-40px)]">
                        <img src="{{ asset('img/admin.png') }}" alt="" width="80px">
                    </div>
                </span>
            </a>
            @endpermission
        </div>
    </div>

    <div class="row">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="card custom-card">
                <div class="card-header tw-w-full">
                    <div class="tw-flex tw-w-full tw-justify-between tw-items-center">
                        <div class="card-title">Dashboard</div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach ($statuses as $status)
                            <div class="col-xl-4">
                                <a href="{{ route('aircraft_status.show', $status->id) }}">
                                    <div class="card text-center custom-card" style="background-color: #CBDCEB;">
                                        <div class="card-body">
                                            <div class="mb-2">
                                                <span class="avatar avatar-xl">
                                                    <img src="{{ $status->url_path ?? $status->default_img }}" alt="img">
                                                </span>
                                            </div>
                                            <h6 class="card-title fw-medium !tw-text-gray-800">{{ $status->pesawat->nama_pesawat ?? '-' }}</h6>
                                            @if($status->status == 0)
                                                <label class="label label-table label-success">Serviceable</label>
                                            @elseif($status->status == 1)
                                                <label class="label label-table label-warning">Plan For Maintenance</label>
                                            @elseif($status->status == 2)
                                                <label class="label label-table label-danger">Unserviceable</label>
                                            @endif
                                            <span class="d-block !tw-text-gray-800 tw-mt-2">Tarikh Kemaskini ( {{ \Carbon\Carbon::parse($status->updated_at)->format('d-m-Y H:m') ?? '' }} )</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>

    </script>
@endsection

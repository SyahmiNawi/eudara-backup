@extends('layouts.v2.content_drone')

@section('styles')

@endsection

@section('page')
    @include('layouts.v2.drone')
    @include('layouts.v2.page_header', ['title' => 'Drone Status', 'description' => 'Drone Status Sistem'])
    <div class="row">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 tw-mt-5">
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
                                <a href="{{ route('drone_status.show', $status->id) }}">
                                    <div class="card text-center custom-card" style="background-color: #CBDCEB;">
                                        <div class="card-body">
                                            <div class="mb-2">
                                                <span class="avatar avatar-xl">
                                                    <img src="{{ $status->url_path ?? $status->default_img }}" alt="img">
                                                </span>
                                            </div>
                                            <h6 class="card-title fw-medium !tw-text-gray-800">{{ $status->drone->name ?? '-' }}</h6>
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

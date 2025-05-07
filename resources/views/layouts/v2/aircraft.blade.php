<div class="tw-m-5 d-flex align-content-between justify-content-between tw-mb-5">

    @php
        $aircrafts = App\Models\AircraftStatus::with('pesawat')->get();
    @endphp
    <div class="tw-w-full tw-min-w-full tw-overflow-x-auto tw-whitespace-nowrap tw-mt-5">
        @foreach ($aircrafts as $aircraft)
            <div class="mx-3 tw-inline-block mt-3">
                <div class="tw-mb-5 d-flex align-content-between justify-content-between">
                    <a href="{{ route('aircraft_status.show', $aircraft->id) }}" class="tw-pl-10 text-white c-pointer set-relative {{ $aircraft->status == 0 ? ' label-success ' :  ($aircraft->status == 2  ? ' label-danger ' : ' label-warning ') }}" style="font-size: 12px">
                        {{ $aircraft->pesawat->nama_pesawat ?? '-' }}
                        <img class="tw-absolute tw--top-2 tw--left-2 tw-bg-white tw-rounded-full tw-h-10 tw-w-10"  src="{{ $aircraft->url_path ?? $aircraft->default_img }}" alt="img">
                    </a>
                </div>
            </div>
        @endforeach
    </div>

</div>

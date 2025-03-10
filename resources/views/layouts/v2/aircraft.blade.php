<div class="tw-mt-5 d-flex align-content-between justify-content-between">

    @php
        $aircrafts = App\Models\AircraftStatus::with('pesawat')->get();
    @endphp
     <div class="row">

    @foreach ($aircrafts as $aircraft)
        <div class="col-md-2 col-sm-4 col-4">
            <div class="tw-mb-5 d-flex align-content-between justify-content-between">
                <a href="{{ route('drone_status.show', $aircraft->id) }}" class="tw-pl-10 text-white c-pointer set-relative {{ $aircraft->status == 0 ? ' label-success ' :  ($aircraft->status == 2  ? ' label-danger ' : ' label-warning ') }}" style="font-size: 12px">
                    {{ $aircraft->pesawat->nama_pesawat ?? '-' }}
                    <img class="tw-absolute tw--top-2 tw--left-2 tw-bg-white tw-rounded-full tw-h-10 tw-w-10"  src="{{ $aircraft->url_path ?? $aircraft->default_img }}" alt="img">
                </a>
            </div>
        </div>

    @endforeach
</div>

</div>

<div class="aircraft-list d-flex align-content-between justify-content-between px-3">
    @php
        $aircrafts = App\Models\AircraftStatus::with('pesawat')->get();
    @endphp
    @foreach ($aircrafts as $aircraft)
        <a href="{{ route('aircraft_status.show', $aircraft->id) }}" class="mx-2 text-white c-pointer {{ $aircraft->status == 0 ? ' label-success ' :  ($aircraft->status == 2  ? ' label-danger ' : ' label-warning ') }}" style="font-size: 12px">
            {{ $aircraft->pesawat->nama_pesawat }}
        </a>
    @endforeach
</div>

<div class="aircraft-list d-flex align-content-between justify-content-between px-3">
    @php
        $drones = App\Models\DroneStatus::with('drone')->get();
    @endphp
    @foreach ($drones as $aircraft)
        <a href="{{ route('drone_status.show', $aircraft->id) }}" class="mx-2 text-white c-pointer {{ $aircraft->status == 0 ? ' label-success ' :  ($aircraft->status == 2  ? ' label-danger ' : ' label-warning ') }}" style="font-size: 12px">
            {{ $aircraft->drone->name }}
        </a>
    @endforeach
</div>

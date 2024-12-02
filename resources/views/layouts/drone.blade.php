<div class="aircraft-list d-flex align-content-between justify-content-between px-3">
    @php
        $drones = App\Models\DroneStatus::with('drone')->get();
    @endphp
    @foreach ($drones as $drone)
        <a href="{{ route('drone_status.show', $drone->id) }}" class="mx-2 text-white c-pointer {{ $drone->status == 0 ? ' label-success ' :  ($drone->status == 2  ? ' label-danger ' : ' label-warning ') }}" style="font-size: 12px">
            {{ $drone->drone->name ?? '-' }}
        </a>
    @endforeach
</div>

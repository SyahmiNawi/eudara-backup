<div class="tw-mt-5 d-flex align-content-between justify-content-between">
    @php
        $drones = App\Models\DroneStatus::with('drone')->get();
    @endphp
    <div class="tw-w-full tw-min-w-full tw-overflow-x-auto tw-whitespace-nowrap">
        @foreach ($drones as $drone)
            <div class="mx-3 tw-inline-block mt-3">
                <div class="tw-mb-5 d-flex align-content-between justify-content-between">
                    <a href="{{ route('drone_status.show', $drone->id) }}"
                        class="tw-pl-10 text-white c-pointer set-relative {{ $drone->status == 0 ? ' label-success ' : ($drone->status == 2 ? ' label-danger ' : ' label-warning ') }}"
                        style="font-size: 12px">
                        {{ $drone->drone->name ?? '-' }}
                        <img class="tw-absolute tw--top-2 tw--left-2 tw-bg-white tw-rounded-full tw-h-10 tw-w-10"
                            src="{{ $drone->url_path ?? $drone->default_img }}" alt="img">
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb text-fixed-white">
    {{-- <h1 class="page-title fw-medium fs-22 mb-0 text-fixed-white">{{ $title ?? 'Page'}}</h1> --}}
    {{-- <h1 class="page-title fw-medium fs-22 mb-0 text-fixed-white"></h1> --}}
    <div class="ms-md-1 ms-0">
        <nav>
            <ol class="breadcrumb mb-0">
                {{-- loop $breadcrumbs --}}
                @if(isset($breadcrumbs))
                    @foreach ($breadcrumbs as $breadcrumb)
                        @if(isset($breadcrumb['name']))
                            @if(!$breadcrumb['active'])
                            <li class="breadcrumb-item tw-text-gray-400">
                                <a href="{{ $breadcrumb['url'] }}" class="tw-text-gray-400">{{ $breadcrumb['name'] }}</a>
                            </li>
                            @else
                            <li class="breadcrumb-item active tw-text-gray-400" aria-current="page">{{ $breadcrumb['name'] }}</li>
                            @endif
                        @endif
                    @endforeach
                @endif
            </ol>
        </nav>
    </div>
</div>

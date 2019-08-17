<div class="row page-titles">
    <div class="col-md-12 col-12 align-self-center">
        <h3 class="text-themecolor m-b-0 m-t-0">{{ isset($title) ? $title : 'Title Here' }}</h3>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            @if(isset($breadcrumbs))
                @forelse($breadcrumbs as $breadcrumb)
                    <li class="breadcrumb-item {{ $breadcrumb['active'] ? 'active' : '' }}">{!! $breadcrumb["url"]? "<a href='{$breadcrumb["url"]}'>{$breadcrumb['page']}</a>" : $breadcrumb['page']  !!}</li>
                @empty

                @endforelse
            @else
                <li class="breadcrumb-item active">{{ isset($title) ? $title : 'Title Here' }}</li>
            @endif
        </ol>
    </div>
</div>
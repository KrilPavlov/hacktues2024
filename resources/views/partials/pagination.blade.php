@php
    $currUrl = url()->current();
@endphp
<div class="pagination">
    @if ($page > 1)
        @if ($page - 1 == 1)
            @php
                $newQuery = array_diff_key(request()->query(), ['page' => '']);
                $cleanUrl = url()->current() . '?' . http_build_query($newQuery);
            @endphp

            <a href="{{ $cleanUrl }}" class="prev">Предишна</a>
            @push('head_styles')
                <link rel="prev" href="{{ $cleanUrl }}" />
            @endpush
        @else
            @php
                $routeParams['page'] = $page - 1;
            @endphp
            <a href="{{ request()->fullUrlWithQuery(['page' => $page - 1]) }}" class="prev">Предишна</a>
            @push('head_styles')
                <link rel="prev" href="{{ request()->fullUrlWithQuery(['page' => $page - 1]) }}" />
            @endpush
        @endif
    @endif
    @for ($i = $pages[0]; $i <= $pages[1]; $i++)
        @if ($i == 1)
            @php
                $newQuery = array_diff_key(request()->query(), ['page' => '']);
                $cleanUrl = url()->current() . '?' . http_build_query($newQuery);
            @endphp
            <a href="{{ $cleanUrl }}" class="{{ $i == $page ? 'current' : 'page' }}">{{ $i }}</a>
        @else
            @php
                $routeParams['page'] = $i;
            @endphp
            <a href="{{ request()->fullUrlWithQuery(['page' => $i]) }}"
                class="{{ $i == $page ? 'current' : 'page' }}">{{ $i }}</a>
        @endif
    @endfor
    @if ($page < $allPages)
        @php
            $routeParams['page'] = $page + 1;
        @endphp
        <a href="{{ request()->fullUrlWithQuery(['page' => $page + 1]) }}" class="next">Следваща</a>
        @push('head_styles')
            <link rel="next" href="{{ request()->fullUrlWithQuery(['page' => $page + 1]) }}" />
        @endpush
    @endif
</div>

<div class="like_and_share">
    @if(isB2b())
        @if(Auth::check())
            @if(Auth::user()->favoriteItems->contains($item))
                <a rev="{{ $item->id }}" class="like-b2b yes">
                    <x-icons.heart-full />
                </a>
            @else
                <a rev="{{ $item->id }}" class="like-b2b no">
                    <x-icons.heart />
                </a>
            @endif
        @else
            @if(session()->has('likes') && array_key_exists($item->id, session('likes')))
                <a rev="{{ $item->id }}" class="like yes">
                    <x-icons.heart-full />
                </a>
            @else
                <a rev="{{ $item->id }}" class="like no">
                    <x-icons.heart />
                </a>
            @endif
        @endif
    @else
        @if (Auth::check())
            @if (Auth::user()->favoriteItems->contains($item))
                <a rev="{{ $item->id }}" class="like yes">
                    <x-icons.heart-full />
                </a>
            @else
                <a rev="{{ $item->id }}" class="like no">
                    <x-icons.heart />
                </a>
            @endif
        @else
            @if (session()->has('likes') && array_key_exists($item->id, session('likes')))
                <a rev="{{ $item->id }}" class="like yes">
                    <x-icons.heart-full />
                </a>
            @else
                <a rev="{{ $item->id }}" class="like no">
                    <x-icons.heart />
                </a>
            @endif
        @endif
    @endif
    <a href="javascript:;" class="share" data-fancybox="share" data-src="#share">
        <x-icons.share />
    </a>
    <div id="share" class="shere">
        <span
            data-link="https://www.facebook.com/sharer.php?u={{ rawurlencode(url()->current()) }}&t={{ rawurlencode($item->name) }}"
            target="_blank" class="social-link facebook">
            <p></p>Facebook
        </span>
        <span
            data-link="https://twitter.com/share?url={{ rawurlencode(url()->current()) }}&via={{ rawurlencode($item->name) }}"
            target="_blank" class="social-link twitter">
            <p></p>Twitter
        </span>
        <span
            data-link="https://pinterest.com/pin/create/button/?url={{ rawurlencode(url()->current()) }}&media={{ rawurlencode($item->getImagePath()) }}&description={{ rawurlencode($item->name) }}"
            target="_blank" class="social-link pinterest">
            <p></p>Pinterest
        </span>
        <span
            data-link="https://www.linkedin.com/shareArticle?mini=true&url={{ rawurlencode(url()->current()) }}&title={{ rawurlencode($item->name) }}"
            target="_blank" class="social-link linkedin">
            <p></p>LinkedIn
        </span>
    </div>
</div>
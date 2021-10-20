@if($message)
    @php
        $color = unserialize($message->color);
    @endphp
    <div id="cookieAlert" class="message cookies cookiealert show" style="color:{{ $color['color'] }}; background-color:{{ $color['background'] }};">
        @if(!empty($message->link))
            <a href="{{ $message->link }}" style="color:#ffffff;">
                @endif
                <p>{!! $message->text !!}</p>
                @if(!empty($message->link))
            </a>
        @endif
        <a class="close-btn acceptcookies" id="close-cookie" rel="{{ $message->id }}"></a>
    </div>
@endif


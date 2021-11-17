@if($message)
    @php
        $color = unserialize($message->color);
    @endphp
    <div id="cookieAlert" class="message cookies cookiealert show" style="color:{{ $color['color'] }}; background-color:{{ $color['background'] }};">
        @if(!empty($message->link))
            <a href="{{ $message->link }}" style="color:#ffffff;">
        @endif
            @if(!empty($message->text))
                    <p>{!! $message->text !!}</p>
            @else
                @if(!empty($message->image))
                    <img src="{{ asset('Images/Messages/'.$message->image) }}" alt="{{ $message->name }}" title="{{ $message->name }} - MaxAuto24">
                @else
                    {{ $message->name }}
                @endif
            @endif
        @if(!empty($message->link))
            </a>
        @endif
        <a class="close-btn acceptcookies" id="close-cookie" rel="{{ $message->id }}"></a>
    </div>
@endif


@if($message)
    @php
        $color = unserialize($message->color);
    @endphp
    <div id="cookieAlert" class="message cookies cookiealert scroll show" style="color:{{ $color['color'] }}; background-color:{{ $color['background'] }};">
        @if(!empty($message->link))
            <a href="{{ $message->link }}" style="color:#ffffff;">
        @endif
            @if(!empty($message->text))
            <div class="py-4 px-5">
                <p class="text-content">{!! $message->text !!} </p>
                @if($message->show_time)
                    <div id="count-down-timer" data-date="{{ $messageDate }}">
                        <p style="color: {{ $color['color'] }} !important;"><span id="countdown-days"></span> Дни</p>
                        <p style="color: {{ $color['color'] }} !important;"><span id="countdown-hours"></span> Часa</p>
                        <p style="color: {{ $color['color'] }} !important;"><span id="countdown-minutes"></span> Мин.</p>
                        <p style="color: {{ $color['color'] }} !important;"><span id="countdown-seconds"></span> Сек.</p>
                    </div>
                @endif
            </div>
            @else
                @if(!empty($message->image))
                <img src="{{ asset('Images/Messages/'.$message->image) }}" alt="{{ $message->name }}" title="{{ $message->name }} - MaxAuto24" style="display: inline-block;">
                @else
                <p class="p-3">
                    {{ $message->name }}
                </p>
                @endif
                @if($message->show_time)
                    <div id="count-down-timer" data-date="{{ $messageDate }}">
                        <p style="color: {{ $color['color'] }} !important;"><span id="countdown-days"></span> Дни</p>
                        <p style="color: {{ $color['color'] }} !important;"><span id="countdown-hours"></span> Часa</p>
                        <p style="color: {{ $color['color'] }} !important;"><span id="countdown-minutes"></span> Мин.</p>
                        <p style="color: {{ $color['color'] }} !important;"><span id="countdown-seconds"></span> Сек.</p>
                    </div>
                @endif
            @endif
        @if(!empty($message->link))
            </a>
        @endif
        <a class="close-btn acceptcookies" id="close-cookie" rel="{{ $message->id }}"></a>
    </div>
@endif

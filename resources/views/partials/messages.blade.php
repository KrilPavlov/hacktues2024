<div id="cookieAlert" class="message cookies cookiealert" style="color:#ffffff; background-color:#c20202;">
@if(!empty($message->link))
<a href="{{ $message->link }}" style="color:#ffffff;">
@endif
    <p>{!! $message->text !!}</p>
@if(!empty($message->link))
</a>
@endif
<a class="close-btn acceptcookies" id="close-cookie" rel="35"></a>
</div>

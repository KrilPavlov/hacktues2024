<h3 style="display:block; font-family:Arial, Helvetica, sans-serif; font-size:24px; color:#c30027; text-decoration:none; text-align:left; vertical-align:top; line-height:33px; padding:0px; margin:0px;">{{ $title }}</h3>
<br /><br />
<strong style="color:#000000; text-decoration:none;">Лице за връзка: </strong>{{ $name }}<br />

@if($request['company'])
    <strong style="color:#000000; text-decoration:none;">Фирма: </strong>{{ $request['company'] }}<br />
@endif
@if($request['phone'])
    <strong style="color:#000000; text-decoration:none;">Телефон за връзка: </strong>{{ $request['phone'] }}<br />
@endif

<strong style="color:#000000; text-decoration:none;">E-mail адрес: </strong><a href="mailto:{{ $request['email'] }}" style="color:#c30027; text-decoration:underline;">{{ $request['email'] }}</a><br /><br />

@if($state)
    <strong style="color:#000000; text-decoration:none;">Област: </strong>{{ $state->name }}<br />
@endif

@if($request['city'])
    <strong style="color:#000000; text-decoration:none;">Населено място: </strong>{{ $request['city'] }}<br />
@endif
@if($request['zip'])
    <strong style="color:#000000; text-decoration:none;">Пощенски код: </strong>{{ $request['zip'] }}<br />
@endif
@if($request['address'])
    <strong style="color:#000000; text-decoration:none;">Адрес: </strong>{{ $request['address'] }}<br /><br />
@endif

<strong style="color:#000000; text-decoration:none;">Съобщение: </strong><br /> {{ $request['text'] }}

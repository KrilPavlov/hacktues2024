<h3 style="display:block; font-family:Arial, Helvetica, sans-serif; font-size:24px; color:#c30027; text-decoration:none; text-align:left; vertical-align:top; line-height:33px; padding:0px; margin:0px;">Запитване за продукт</h3><br /><br />
<strong style="color:#000000; text-decoration:none;">Продукт: </strong><a href="{{ route('items.show', $data['item']->url) }}" style="color:#c30027; text-decoration:underline;">{{$data['item']->name}} @if(!empty($data['item']->code)) [{{$data['item']->code}}]@endif</a><br />
<strong style="color:#000000; text-decoration:none;">Лице за връзка: </strong>{{ $data['name'] }}<br />
<strong style="color:#000000; text-decoration:none;">E-mail адрес: </strong><a href="mailto:{{ $data['emailFrom'] }}" style="color:#c30027; text-decoration:underline;">{{ $data['emailFrom'] }}</a><br />
<strong style="color:#000000; text-decoration:none;">Телефон за връзка: </strong>{{ $data['phone'] }}<br /><br />
<strong style="color:#000000; text-decoration:none;">Запитване: </strong><br />{{ $data['text'] }}

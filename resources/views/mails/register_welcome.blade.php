<h3 style="display:block; font-family:Arial, Helvetica, sans-serif; font-size:24px; color:#c30027; text-decoration:none; text-align:left; vertical-align:top; line-height:33px; padding:0px; margin:0px;">
    Добре дошъл в {{ config('app.name') }}
</h3>
<br />
<br />
Изпращаме Ви данните за достъп до потребителския Ви акаунт.<br /><br />
<strong style="color:#000000; text-decoration:none;">Вашият e-mail: </strong>{{ $user->email }}<br />
<strong style="color:#000000; text-decoration:none;">Парола за достъп: </strong>{{ $password }}
<br /><br />
Благодарим Ви, че избрахте {{ config('app.name') }}

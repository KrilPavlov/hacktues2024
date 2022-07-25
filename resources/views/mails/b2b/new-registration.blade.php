<div align="center" style="width:100%; background-color:#FFFFFF; padding:30px 0px; margin:0px;">
    <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#FFFFFF" style="background-color:#FFFFFF;">
        <tr>
            <td align="center" valign="top" bgcolor="#FFFFFF" style="background-color:#FFFFFF;">
                <table width="600px" border="0" cellspacing="0" cellpadding="0" bgcolor="#FFFFFF" style="background-color:#FFFFFF; margin:0px auto;">
                    <tr>
                        <td align="center" valign="top" bgcolor="#FFFFFF" style="background-color:#FFFFFF; padding:10px 0px 30px 0px; margin:0px;">
                            <h1 align="center" style="width:250px; height:50px; display:block; text-align:center; padding:0px; margin:0px;"><a href="{{ route('home') }}" target="_blank" title="{{ $name }}"><img src="{{ asset('Images/logo.png')  }}" width="250px" height="50px" border="0" alt="{{ $name }}-{{ $slogan }}" style="border:0px;" /></a></h1>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" valign="top" bgcolor="#FFFFFF" style="background-color:#FFFFFF; font-family:Arial, Helvetica, sans-serif; font-size:14px; color:#666666; text-decoration:none; text-align:left; vertical-align:top; line-height:20px; padding:40px 0px; margin:0px;">
                            <h3 style="display:block; font-family:Arial, Helvetica, sans-serif; font-size:24px; color:#fe7804; text-decoration:none; text-align:left; vertical-align:top; line-height:33px; padding:0px; margin:0px;">Заявка за регистрация</h3><br /><br />
                            Получена е нова зявка за регистрация в B2b ситемата от <strong style="color:#000000; text-decoration:none; font-weight:normal;">{{ "{$regRequest->name} {$regRequest->surname}" }}</strong> в <strong style="color:#000000; text-decoration:none; font-weight:normal;">{{ strftime("%d.%m.%Y", $regRequest->date) }}</strong> ч.
                        </td>
                    </tr>
                    <tr>
                        <td align="center" valign="top" bgcolor="#fe7804" style="background-color:#fe7804; font-family:Arial, Helvetica, sans-serif; font-size:11px; color:#FFFFFF; text-decoration:none; text-align:center; vertical-align:top; line-height:16px; text-align:center; padding:20px 0px; margin:0px;">{{ $name }} - {{ $slogan }} | {{ $email }} | {{ $phone }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</div>

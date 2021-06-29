@extends('layouts.master')
@section('content')

<!-- Custom CSS  -->
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">

<main>
<section class="headline"> 
		<div class="breadcrumbs">
			<span class="count"> 
				<ul>
					<li><a href="https://maxauto24.com/">Начало</a><p></p></li>
					<li><a href="https://maxauto24.com/profil/">Профил</a><p></p></li>
					<li>Поръчки и връщания</li>
				</ul>
			</span>
		</div>
        <span class="count"><h1><strong>Вашите  </strong>поръчки</h1></span>
    </section>
	<section class="page">
        <span class="count"><div align="center"><strong>Нямате извършени поръчки!</strong><br>Може, да направите първата си покупка във всеки един момент.</div><div class="clear"></div>
        </span>
    </section>
</main>
@endsection
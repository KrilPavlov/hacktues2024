@extends('layouts.master')
@section('content')

<!-- Custom CSS  -->
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">

<main class="cookie">
    <section class="headline">
        <div class="breadcrumbs">
            <span class="count">
                <ul>
                    <li><a href="https://maxauto24.com/">Начало</a>
                        <p></p>
                    </li>
                    <li>Гараж</li>
                </ul>
            </span>
        </div>
        <span class="count">
            <h1><strong>Превозни </strong>средства</h1>
        </span>
    </section>
    <section class="page">
		<span class="count"><div align="center"><strong>Нямате добавени превозни средства!</strong><br>Може да добавите превозните Ви средства по всяко едно време, чрез филтриране в раздел "Съвместимост".</div><div class="clear"></div>
		</span>
	</section>
</main>
@endsection
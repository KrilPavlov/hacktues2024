@extends('layouts.master')
@section('content')

    <!-- Custom css  -->
    <link rel="stylesheet" href="{{ asset('css/page404.css') }}">

    <main class="cookie">
        <section class="page e404">
    <span class="count">
        <div class="error">
			<img width="580px" height="268px" alt="404" title="404 - MaxAuto24.com" class="lazy" src="{{ asset('Images/Others/404.jpg') }}" style=""><br><br><br>
			<strong>Сайтът е временно спрян за превалутиране в евро.</strong> <br>
		</div>
        <div class="cleall"></div>
    </span>
        </section>
    </main>
@endsection

@extends('layouts.admin')

@section('title', 'Сортиране на категории')
@section('header_title', 'Сортиране на категории')

@section('content')
<div id="categories_sorting">
	@foreach (App\Models\CategoryType::all() as $type)
	<h1>{{$type->name}}</h1>
    <categories-list :type="{{ $type->id }}"></categories-list>
	@endforeach
</div>
@endsection

@push('scripts')
<script src="{{ mix('js/app.js') }}"></script> <!-- Уверете се, че зареждате правилния JS файл -->
@endpush

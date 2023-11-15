@extends('layouts.master')

@if($seo['title'])
    @section('title', $seo['title'])
@endif

@if($seo['description'])
    @section('description', $seo['description'])
@endif

@section('content')

@endsection

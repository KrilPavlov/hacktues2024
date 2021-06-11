@extends('layouts.master')
@section('content')
    @foreach($items as $item)
        <p>{!! $item->name !!}</p>
    @endforeach

    {{ $items->links() }}
@endsection

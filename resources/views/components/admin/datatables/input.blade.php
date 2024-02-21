<div class="mb-2">
    <input type="number" value="{{ $value }}" class="form-control {{ $class }}" data-route="{{ $route }}">
</div>
<div>
    @if(isset($warehouse))
    <div class="text-dark">{{$warehouse[0]}}: {{$warehouse[1]}}</div>
    @endif
</div>
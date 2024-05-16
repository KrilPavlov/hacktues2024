<div class="h3">Година</div>
<ul class="height">
    @foreach($years as $year)
        <li class="d-flex">
            <div class="checkbox">
                <input type="checkbox" {{ in_array($year->id, $filterYears) ? 'checked' : '' }} id="y{{ $year->id }}" name="years" value="{{ $year->id }}">
                <label id="checkbox" for="y{{ $year->id }}"></label>
            </div>
            <label class="txt" for="y{{ $year->id }}">{{ $year->year }}</label>
        </li>
    @endforeach
</ul>

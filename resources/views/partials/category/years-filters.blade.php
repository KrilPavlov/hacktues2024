<div class="h3">Година</div>
<ul class="height">
    @foreach($years as $year)
        <li class="d-flex">
            <div class="checkbox">
{{--                <input type="checkbox" {{ in_array($model->id, $filterModels) ? 'checked' : '' }} id="m{{ $model->id }}" name="model" value="{{ $model->id }}">--}}
                <input type="checkbox" {{ in_array($year->id, $filterYears) ? 'checked' : '' }} id="{{ $year->id }}" name="years" value="{{ $year->id }}">
                <label id="checkbox" for="{{ $year->id }}"></label>
            </div>
            <label class="txt" for="{{ $year->id }}">{{ $year->year }}</label>
        </li>
    @endforeach
</ul>

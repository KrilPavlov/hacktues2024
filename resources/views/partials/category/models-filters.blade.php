<div class="h3">Модел</div>
<ul class="height cut models" data-button="moremodels">
    @foreach($models as $model)
        <li>
            <div class="checkbox">
                <input type="checkbox" {{ in_array($model->id, $filterModels) ? 'checked' : '' }} id="m{{ $model->id }}" name="model" value="{{ $model->id }}">
                <label id="checkbox" for="m{{ $model->id }}"></label>
            </div>
            <label class="txt" for="m{{ $model->id }}">{{ $model->name }}</label>
        </li>
    @endforeach
</ul>
<a id="moremodels" class="more" style="display: block;">
    <p>+</p><span class="show-m-m show">покажи всички</span><span class="hide-m-m">покажи по-малко</span>
</a>

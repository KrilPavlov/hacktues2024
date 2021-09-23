<div class="checkbox">
    <input type="checkbox" {{ in_array($additionalFilterValue->id, $filterAdditional) ? 'checked' : '' }} id="f{{ $additionalFilterValue->id }}" name="f{{ $additionalFilterValue->id }}" value="{{ $additionalFilterValue->name }}">
    <label id="checkbox" for="f{{ $additionalFilterValue->id }}"></label>
</div>
<label class="txt" for="f{{ $additionalFilterValue->id }}">{{ $additionalFilterValue->name }}</label>

<div class="checkbox">
    <input type="checkbox" {{ in_array($manufacturer->id, $filterManufacturers) ? 'checked' : '' }} id="m{{ $manufacturer->id }}" name="manufacturer" value="{{ $manufacturer->id }}">
    <label id="checkbox" for="m{{ $manufacturer->id }}"></label>
</div>
<label class="txt" for="m{{ $manufacturer->id }}">{{ $manufacturer->name }}</label>

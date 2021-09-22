<div class="checkbox">
    <input type="checkbox" {{ in_array($brand->id, $filterBrands) ? 'checked' : '' }} id="b{{ $brand->id }}" name="brand" value="{{ $brand->id }}">
    <label id="checkbox" for="b{{ $brand->id }}"></label>
</div>
<label class="txt" for="b{{ $brand->id }}">{{ $brand->name }}</label>

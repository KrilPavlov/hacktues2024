<div class="checkbox">
    @if(empty($filterBrands))
        <input type="checkbox" class="no-filter" id="b{{ $brand->id }}" name="brand" value="{{ $brand->id }}">
    @else
        <input type="checkbox" class="smart-filter {{ in_array($brand->id, $filterBrands) ? 'uncheck' : '' }}" data-root-url="{{ route('categories.show', [$category->url]) }}" data-brand="{{ route('categories.show.brand-filter', ['category' => $category->url, 'brand' => $brand->url]) }}" {{ in_array($brand->id, $filterBrands) ? 'checked' : '' }} id="b{{ $brand->id }}" name="brand" value="{{ $brand->id }}">
    @endif
    <label id="checkbox" for="b{{ $brand->id }}"></label>
</div>
<label class="txt" for="b{{ $brand->id }}">{{ $brand->name }}</label>

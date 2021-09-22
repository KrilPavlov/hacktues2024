<div class="checkbox">
    @php
        $brandParams = $routeParams;

        if (isset($viewManufacturer) && $viewManufacturer) {
            $brandParams['brand'] = $brand->url;
            $brandParams['manufacturer'] = $viewManufacturer->url;
            $rootUrl = route('categories.show.manufacturer-brand', ['category' => $category->url, 'manufacturer' => $viewManufacturer->url]);
        } else {
            $rootUrl = route('categories.show', [$category->url]);
            $brandParams['manufacturer'] = $brand->url;
        }
    @endphp
    <input type="checkbox" class="smart-filter {{ in_array($brand->id, $filterBrands) ? 'uncheck' : '' }}" data-root-url="{{ $rootUrl }}" data-brand="{{ route('categories.show.manufacturer-brand', $brandParams) }}" {{ in_array($brand->id, $filterBrands) ? 'checked' : '' }} id="b{{ $brand->id }}" name="brand" value="{{ $brand->id }}">
    <label id="checkbox" for="b{{ $brand->id }}"></label>
</div>
<label class="txt" for="b{{ $brand->id }}">{{ $brand->name }}</label>

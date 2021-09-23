<div class="checkbox">
    @php
        $manufacturerParams = $routeParams;
        $manufacturerParams['manufacturer'] = $manufacturer->url;

        if (isset($brand) && $brand) {
            $manufacturerParams['brand'] = $brand->url;
            $rootUrl = route('categories.show.manufacturer-brand', ['category' => $category->url, 'manufacturer' => $brand->url]);
        } else {
            $rootUrl = route('categories.show', [$category->url]);
        }
    @endphp
    <input type="checkbox" class="smart-filter {{ in_array($manufacturer->id, $filterManufacturers) ? 'uncheck' : '' }}" {{ in_array($manufacturer->id, $filterManufacturers) ? 'checked' : '' }} data-root-url="{{ $rootUrl }}" data-brand="{{ route('categories.show.manufacturer-brand', $manufacturerParams) }}" id="m{{ $manufacturer->id }}" name="manufacturer" value="{{ $manufacturer->id }}">
    <label id="checkbox" for="m{{ $manufacturer->id }}"></label>
</div>
<label class="txt" for="m{{ $manufacturer->id }}">{{ $manufacturer->name }}</label>

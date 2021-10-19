<div class="checkbox">
    @php
        $manufacturerParams = $routeParams;
        $manufacturerParams['brand_slug'] = $manufacturer->url;

        if (isset($viskozitet) && $viskozitet) {
            $manufacturerParams['viskozitet'] = $viskozitet;
            $rootUrl = route('categories.show.brand-visko', ['category' => $category->url, 'brand_slug' => $viskozitet]);
        } else {
            $rootUrl = route('categories.show', [$category->url]);
        }
    @endphp
    <input type="checkbox" class="smart-filter {{ in_array($manufacturer->id, $filterManufacturers) ? 'uncheck' : '' }}" {{ in_array($manufacturer->id, $filterManufacturers) ? 'checked' : '' }} data-root-url="{{ $rootUrl }}" data-brand="{{ route('categories.show.brand-visko', $manufacturerParams) }}" id="m{{ $manufacturer->id }}" name="manufacturer" value="{{ $manufacturer->id }}">
    <label id="checkbox" for="m{{ $manufacturer->id }}"></label>
</div>
<label class="txt" for="m{{ $manufacturer->id }}">{{ $manufacturer->name }}</label>

<div class="checkbox">
    @php
        $viskoParams = $routeParams;

        if (isset($viewBrand) && $viewBrand) {
            $viskoParams['viskozitet'] = $additionalFilterValue->name;
            $viskoParams['brand_slug'] = $viewBrand->url;
            $rootUrl = route('categories.show.brand-visko', ['category' => $category->url, 'brand_slug' => $viewBrand->url]);
        } else {
            $rootUrl = route('categories.show', [$category->url]);
            $viskoParams['brand_slug'] = $additionalFilterValue->name;
        }
    @endphp
    <input type="checkbox" class="smart-filter {{ in_array($additionalFilterValue->id, $filterAdditional) ? 'uncheck' : '' }}" data-root-url="{{ $rootUrl }}" data-brand="{{ route('categories.show.brand-visko', $viskoParams) }}" {{ in_array($additionalFilterValue->id, $filterAdditional) ? 'checked' : '' }} id="f{{ $additionalFilterValue->id }}" name="f{{ $additionalFilterValue->id }}" value="{{ $additionalFilterValue->name }}">
    <label id="checkbox" for="f{{ $additionalFilterValue->id }}"></label>
</div>
<label class="txt" for="f{{ $additionalFilterValue->id }}">{{ $additionalFilterValue->name }}</label>

<div class="checkbox">
    @if(empty($filterManufacturers))
        <input type="checkbox" class="no-filter" id="m{{ $manufacturer->id }}" name="manufacturer" value="{{ $manufacturer->id }}">
    @else
        <input type="checkbox" class="smart-filter {{ in_array($manufacturer->id, $filterManufacturers) ? 'uncheck' : '' }}" {{ in_array($manufacturer->id, $filterManufacturers) ? 'checked' : '' }} data-root-url="{{ route('categories.show', [$category->url]) }}" data-brand="{{ route('categories.show.manufacturer-filter', ['category' => $category->url, 'manufacturer' => $manufacturer->url]) }}" id="m{{ $manufacturer->id }}" name="manufacturer" value="{{ $manufacturer->id }}">
    @endif
    <label id="checkbox" for="m{{ $manufacturer->id }}"></label>
</div>
<label class="txt" for="m{{ $manufacturer->id }}">{{ $manufacturer->name }}</label>

<div class="checkbox">
    @if(empty($filterAdditional))
        <input type="checkbox" class="no-filter" id="f{{ $additionalFilterValue->id }}" name="f{{ $additionalFilterValue->id }}" value="{{ $additionalFilterValue->name }}">
    @else
        <input type="checkbox" class="smart-filter {{ in_array($additionalFilterValue->id, $filterAdditional) ? 'uncheck' : '' }}" data-root-url="{{ route('categories.show', [$category->url]) }}" data-brand="{{ route('categories.show.size-filter', ['category' => $category->url, 'size' => $additionalFilterValue->name]) }}" {{ in_array($additionalFilterValue->id, $filterAdditional) ? 'checked' : '' }} id="f{{ $additionalFilterValue->id }}" name="f{{ $additionalFilterValue->id }}" value="{{ $additionalFilterValue->name }}">
    @endif
    <label id="checkbox" for="f{{ $additionalFilterValue->id }}"></label>
</div>
<label class="txt" for="f{{ $additionalFilterValue->id }}">{{ $additionalFilterValue->name }}</label>

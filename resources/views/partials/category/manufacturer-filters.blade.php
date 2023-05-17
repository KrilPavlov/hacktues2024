<div class="h3">производители</div>
<ul id="manu-cat" class="height cut manu" data-button="moremanufacturer">
    @foreach($manufacturers as $manufacturer)
        <li>
            @if(isset($category) && in_array($category->url, config('smart-filters.manufacturer')))
                @if(empty($filterManufacturers))
                    <a href="{{ route('categories.show.manufacturer-filter', ['category' => $category->url, 'manufacturer' => $manufacturer->url]) }}">
                        @endif
                        @include('components.category.manufacturer-smart-filter')
                        @if(empty($filterManufacturers))
                    </a>
        @endif
        @elseif(isset($category) && in_array($category->url, config('smart-filters.manufacturer-brand')))
            @include('components.category.manufacturer-brand-smart-filter')
        @elseif(isset($category) && in_array($category->url, config('smart-filters.brand-visko')))
            @include('components.category.brand-viskozitet-smart-filter')
        @else
            @include('components.category.manufacturer-filter')
        @endif
    @endforeach
</ul>
<a id="moremanufacturer" class="more cat" style="display: block;">
    <p>+</p><span class="show-ma-b show">покажи всички</span><span class="hide-ma-b">покажи по-малко</span>
</a>

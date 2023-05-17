<div class="h3">Марка</div>
<ul id="brand-cat" class="height cut brands" data-button="morebrands">
    @foreach($brands as $brand)
        <li>
            @if(isset($category) && in_array($category->url, config('smart-filters.brand')))
                @if(empty($filterBrands))
                    <a href="{{ route('categories.show.brand-filter', ['category' => $category->url, 'brand' => $brand->url]) }}">
                        @endif
                        @include('components.category.brand-smart-filter')
                        @if(empty($filterBrands))
                    </a>
                @endif
            @elseif(isset($category) && in_array($category->url, config('smart-filters.manufacturer-brand')))
                @include('components.category.brand-manufacturer-smart-filter')
            @else
                @include('components.category.brand-filter')
            @endif
        </li>
    @endforeach
</ul>
<a id="morebrands" class="more cat" style="display: block;">
    <p>+</p><span class="show-m-b show">покажи всички</span><span class="hide-m-b">покажи по-малко</span>
</a>

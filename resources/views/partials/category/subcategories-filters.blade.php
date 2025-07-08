<!-- main category filter -->
<div class="h3">Категория</div>
<ul id="cat-h" class="height cut category" data-button="morecategories">
    @foreach($category->children->sortBy(function ($category) {
        return mb_strtolower($category->name);}) as $child)
        <li><a href="{{ route('categories.show', $child->url) }}">{{ $child->name }}</a></li>
    @endforeach
</ul>
<a id="morecategories" class="more cat" style="display: block;">
    <p>+</p><span class="show-m-c show">покажи всички</span><span class="hide-m-c">покажи по-малко</span>
</a>

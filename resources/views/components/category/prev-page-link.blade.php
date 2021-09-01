@if($page - 1 == 1)
    <a href="{{ route('categories.show', ['category' => $category->url]) }}" class="prev">Предишна</a>
@else
    <a href="{{ route('categories.show.page', ['category' => $category->url, 'page' => $page-1]) }}" class="prev">Предишна</a>
@endif

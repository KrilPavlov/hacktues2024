<?=
/* Using an echo tag here so the `<? ... ?>` won't get parsed as short tags */
'<?xml version="1.0" encoding="UTF-8"?>'.PHP_EOL
?>
<rss xmlns:g="http://base.google.com/ns/1.0" version="2.0">
<channel>
    <title>MaxAuto24 - Магазин за Автоаксесоари и Консумативи</title>
    <link>{{ route('home') }}</link>
    <description>Голям избор на автоаксесоари и консумативи за интериора и екстериора на много добри цени и за различни марки автомобили: БМВ, Мерцедес, Опел, Пежо, Рено и др.</description>
@php $labelCount = 0; @endphp
@foreach($items as $item)
    <item>
        <g:id>{{ $item->id }}</g:id>
        <g:title>{{ decode_string($item->name) }}</g:title>
        @if($item->text)
            <g:description>{{ decode_string($item->text) }}</g:description>
        @else
            <g:description>{{ decode_string($item->description) }}</g:description>
        @endif
        <g:link>{{ route('items.show', $item->url) }}</g:link>
        <g:image_link>{{ $item->getImagePath('Big') }}</g:image_link>
        @if($item->brand)
            <g:brand>{{ decode_string($item->brand->name) }}</g:brand>
        @else
            <g:brand>{{ 'MaxAuto24' }}</g:brand>
        @endif
        <g:condition>new</g:condition>
        <g:availability>{{ $item->getAvailabilityForFacebookExport() }}</g:availability>
        <g:price>{{ number_format($item->price, 2) }} EUR</g:price>
        @if($item->hasProductPromo())
            <g:sale_price>{{ number_format($item->promo, 2) }} EUR</g:sale_price>
            <g:custom_label_{{ $labelCount }}>Намален</g:custom_label_{{ $labelCount }}>
            @php $labelCount++; @endphp
        @endif
        @if($item->isNew())
            <g:custom_label_{{ $labelCount }}>Ново</g:custom_label_{{ $labelCount }}>
            @php $labelCount++; @endphp
        @endif
        @if($item->getLabel())
            <g:custom_label_{{ $labelCount }}>{{ $item->getLabel() }}</g:custom_label_{{ $labelCount }}>
            @php $labelCount++; @endphp
        @endif
        <g:product_type>{{ $item->getCategoryForExport() }}</g:product_type>
    </item>
@endforeach
</channel>
</rss>

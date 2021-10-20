@php echo '<?xml version="1.0" encoding="UTF-8"?>' @endphp
<Products>
    @foreach($items as $item)
        <Product>
            <Identifier>{{ $item->id }}</Identifier>
            @if($item->brand)
                <Manufacturer>{{ decode_string($item->brand->name) }}</Manufacturer>
            @else
                <Manufacturer></Manufacturer>
            @endif
            <Name>{{ decode_string($item->name) }}</Name>
            <Product_url>{{ route('items.show', $item->url) }}</Product_url>
            <Price>{{ $item->getFinalPrice() }}</Price>
            <Category>{{ $item->getCategoryForExport() }}</Category>
            <Description>{{ $item->getDescriptionForExport() }}</Description>
            <Delivery_Time>{{ $item->id }}</Delivery_Time>
            <Delivery_Cost>3.95</Delivery_Cost>
            @if($item->ean)
                <EAN_code>{{ $item->ean }}</EAN_code>
            @endif
            @foreach($item->getMedia(3) as $media)
                @if($loop->first)
                    <image_url>{{ $media->getBig() }}</image_url>
                @else
                    <image_url_{{ $loop->iteration }}>{{ $media->getBig() }}</image_url_{{ $loop->iteration }}>
                @endif
            @endforeach
        </Product>
    @endforeach
</Products>

{{ '<?xml version="1.0" encoding="UTF-8"?>' }}
<Products>
    @foreach($items as $item)
        <Product>
            <Identifier>{{ $item->id }}</Identifier>
            <Manufacturer>{{ $item->id }}</Manufacturer>
            <Name>{{ $item->name }}</Name>
            <Product_url>{{ route('items.show', $item->url) }}</Product_url>
            <Price>{{ $item->getFinalPrice() }}</Price>
            <Category>{{ $item->id }}</Category>
            <Description>{{ $item->id }}</Description>
            <Delivery_Time>{{ $item->id }}</Delivery_Time>
            <Delivery_Cost>{{ $item->id }}</Delivery_Cost>
        </Product>
    @endforeach
</Products>

<Products>
    @foreach($items as $item)
        <Product>
            <Name>{{ $item->name }}</Name>
            <Description>{{ $item->getDescriptionForExport() }}</Description>
            @foreach($item->media->limit(5) as $media)
                @if($loop->first)
                    <Image_url>{{ $media->getBig() }}</Image_url>
                @else
                    <Image_url_{{ $loop->iteration }}>{{ $media->getBig() }}</Image_url_{{ $loop->iteration }}>
                @endif
            @endforeach
            <Code>{{ $item->code }}</Code>
        </Product>
    @endforeach
</Products>

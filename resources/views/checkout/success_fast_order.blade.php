@extends('layouts.master')

@push('head_scripts')
    <script>
        // fbq('track', 'Purchase', {
        //     content_ids: [{{ $item->id}}],
        //     content_type: 'product',
        //     value: {{ $price }},
        //     currency: 'EUR'
        // });

        // window.dataLayer = window.dataLayer || [];
        // dataLayer.push({
        //     event: 'purchase',
        //     ecommerce: {
        //         transaction_id: '{{ $order->id }}',
        //         currency: 'EUR',
        //         value: {{ $price }},
        //         items: [
        //                 {
        //                     item_id: "{{ $item->id }}",
        //                     item_name: "{{ $item->name }}",
        //                     index:  1 ,
        //                     price: {{ $item->getFinalPrice() }},
        //                     quantity: {{ $order->quantity }},
        //                     item_category: '{{ $item->getCategoryNames() }}',
        //                 },
        //         ]
        //     }
        // });

        // dataLayer.push({
        //     'ecommerce': {
        //         'currencyCode': 'EUR',
        //         'purchase': {
        //             'actionField': {
        //                 'id': '{{ $order->id }}',
        //                 'revenue': '{{ $price }}'
        //             },
        //             'products': [
        //                         {
        //                             'name': '{{ $item->name }}',
        //                             'id': '{{ $item->id }}',
        //                             'price': '{{ $price }}',
        //                             'category': '{{ $item->getCategoryNames() }}',
        //                             'quantity': {{ $order->quantity }}
        //                         }
        //             ]
        //         },
        //         'event': 'gtm-ee-event',
        //         'gtm-ee-event-category': 'Enhanced Ecommerce',
        //         'gtm-ee-event-action': 'Purchase_fast',
        //         'gtm-ee-event-non-interaction': 'False'
        //     }
        // })

        // gtag('event','purchase', {
        //     'value': {{ $price }},
        //     'items': [
        //                 {
        //                 'id': {{ $item->id }},
        //                 'google_business_vertical': 'custom'
        //                 }
        //     ]
        // });

        // gtag("event", "purchase", {
        //     transaction_id: "{{ $order->id }}",
        //     value: {{ $price }},
        //     currency: "EUR",
        //     items: [
        //         {
        //             item_id: "{{ $item->id }}",
        //             item_name: "{{ $item->name }}",
        //             index: 1,
        //             price: {{ $item->getFinalPrice() }},
        //             quantity: {{ $order->quantity }},
        //             item_category: '{{ $item->getCategoryNames() }}',
        //         }
        //     ]
        // });

    </script>
@endpush

@section('content')
<!-- Custom CSS  -->
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">
<link rel="stylesheet" href="{{ asset('css/success.css') }}">

<main class="cookie">
<section class="headline">
    <div class="breadcrumbs">
        <span class="count">
            <ul>
                <li>
                    <a href="{{ route('home') }}">Начало</a>
                    <p></p>
                </li>
                <li>
                    <a href="{{ route('checkout') }}">Поръчване</a>
                    <p></p>
                </li>
                <li>Изпратена поръчка</li>
            </ul>
        </span>
    </div>
    <span class="count">
        <h1><strong>Изпратена </strong>поръчка</h1>
    </span>
</section>
<section class="page">
    <span class="count">
        <div class="thanks">
                <span class="success"></span>
                <div class="h3">Поръчката е приета успешно!</div><br><br>
                
                    Скоро ще получите обаждане от наш служител<br>за потвърждение на Вашата поръчка.<br><br>
               
                <div class="orderinfo">
                    <img src="{{$item->getImagePath()}}" alt="Изпратена поръчка" title="Изпратена поръчкаMaxAuto24.com">
                    <span>Номер на бърза поръчка: <strong>{{ $order->id }}</strong><br>
                        Тотал: <strong>{{ $price }} лв. / {{convertInEur($price)}}</strong> (без доставка).<br>
                    <p class="clear"></p>
                </div>
                <div class="d-flex align-items-center justify-content-center">
                    <a href="{{ route('home') }}" class="btn">Начало</a>
                </div>
        </div>
        <div class="clear"></div>
    </span>
</section>
</main>

@endsection

@extends('layouts.master')

@push('head_scripts')
    <script>
        // fbq('track', 'Purchase', {
        //     content_ids: [{{ $order->itemsRelation->implode('item', ',') }}],
        //     content_type: 'product',
        //     value: {{ $order->amount }},
        //     currency: 'BGN'
        // });
       

        // @if(in_array($order->payment, array(1,2,3)))
        //     window.dataLayer = window.dataLayer || [];
        // dataLayer.push({
        //     'ecommerce': {
        //         'currencyCode': 'BGN',
        //         'purchase': {
        //             'actionField': {
        //                 'id': '{{ $order->id }}',
        //                 'revenue': '{{ number_format($order->amount, 2) }}'
        //             },
        //             'products': [
        //                     @foreach($order->itemsRelation as $orderItem)
        //                     @if($loop->last)
        //                 {
        //                     'name': '{{ $orderItem->getItemName() }}',
        //                     'id': '{{ $orderItem->itemRelation->code ?? $orderItem->item }}',
        //                     'price': '{{ number_format($orderItem->price, 2) }}',
        //                     'category': '{{ $orderItem->itemRelation->getCategoryNames() }}',
        //                     'quantity': {{ $orderItem->quantity }}
        //                 }
        //                     @else
        //                 {
        //                     'name': '{{ $orderItem->getItemName() }}',
        //                     'id': '{{ $orderItem->itemRelation->code ?? $orderItem->item }}',
        //                     'price': '{{ number_format($orderItem->price, 2) }}',
        //                     'category': '{{ $orderItem->itemRelation->getCategoryNames() }}',
        //                     'quantity': {{ $orderItem->quantity }}
        //                 },
        //                 @endif
        //                 @endforeach
        //             ]
        //         }
        //     },
        //     'event': 'gtm-ee-event',
        //     'gtm-ee-event-category': 'Enhanced Ecommerce',
        //     'gtm-ee-event-action': 'Purchase',
        //     'gtm-ee-event-non-interaction': 'False'
        // });
        // @endif

        // gtag('event','purchase', {
        //     'value': {{ $order->getProductsTotal() }},
        //     'items': [
        //             @foreach($order->itemsRelation as $orderItem)
        //             @if($loop->last)
        //         {
        //             'id': {{ $orderItem->item }},
        //             'google_business_vertical': 'custom'
        //         }
        //             @else
        //         {
        //             'id': {{ $orderItem->item }},
        //             'google_business_vertical': 'custom'
        //         },
        //         @endif
        //         @endforeach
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
            @if(in_array($order->payment, [1,2,5]))
                <span class="success"></span>
                <div class="h3">Благодарим Ви за извършената поръчка!</div><br><br>
                @if($order->confirm)
                    Скоро ще получите обаждане от наш служител<br>за потвърждение на Вашата поръчка.<br><br>
                @else
                    Вашата поръчка ще бъде изпратена.<br><br>
                @endif
                <div class="orderinfo">
                    <img src="https://chart.googleapis.com/chart?cht=qr&amp;chs=90x90&amp;chld=L|0&amp;chl={{ route('profile.orders.show', $order->number) }}&amp;choe=UTF-8" alt="Изпратена поръчка" title="Изпратена поръчкаMaxAuto24.com">
                    <span>Номер на поръчката: <strong>{{ $order->number }}</strong><br>
                        Тотал: <strong>{{ $order->amount }} лв.</strong><br>
                        Метод на плащане: <strong>{{ $order->getPaymentMethodName() }}</strong><br>
                        Стокова разписка ще бъде изпратена на e-mail: <a href="mailto:{{ $order->orderUser->email }}">{{ $order->orderUser->email }}</a></span>
                    <p class="clear"></p>
                </div>
                <div class="d-flex align-items-center justify-content-center">
                    <a href="{{ route('home') }}" class="btn">Начало</a>
                    <a href="{{ route('login') }}" class="button">Профил</a>
                </div>
            @endif
        </div>
        <div class="clear"></div>
    </span>
        </section>
    </main>

@endsection

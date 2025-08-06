@extends('layouts.master')

@push('head_scripts')
    <script>
        fbq('track', 'Purchase', {
            content_ids: [{{ $order->itemsRelation->implode('item', ',') }}],
            content_type: 'product',
            value: {{ $order->amount }},
            currency: 'BGN'
        });

        @if(in_array($order->payment, array(1,2,3)))
        window.dataLayer = window.dataLayer || [];
        dataLayer.push({
            event: 'purchase',
            ecommerce: {
                transaction_id: '{{ $order->number }}',
                currency: 'BGN',
                value: {{ $order->getProductsTotal() }},
                items: [
                    @foreach($order->itemsRelation as $orderItem)
                        {
                            item_id: "{{ $orderItem->itemRelation->code ?? $orderItem->item }}",
                            item_name: "{{ $orderItem->getItemName() }}",
                            index: {{ $loop->index }},
                            price: {{ number_format($orderItem->price, 2) }},
                            quantity: {{ $orderItem->quantity }},
                            item_category: '{{ $orderItem->itemRelation->getCategoryNames() }}',
                        },
                    @endforeach
                ]
            }
        });

        dataLayer.push({
            'ecommerce': {
                'currencyCode': 'BGN',
                'purchase': {
                    'actionField': {
                        'id': '{{ $order->id }}',
                        'revenue': '{{ number_format($order->amount, 2) }}'
                    },
                    'products': [
                        @foreach($order->itemsRelation as $orderItem)
                            @if($loop->last)
                                {
                                    'name': '{{ $orderItem->getItemName() }}',
                                    'id': '{{ $orderItem->itemRelation->code ?? $orderItem->item }}',
                                    'price': '{{ number_format($orderItem->price, 2) }}',
                                    'category': '{{ $orderItem->itemRelation->getCategoryNames() }}',
                                    'quantity': {{ $orderItem->quantity }}
                                }
                            @else
                                {
                                    'name': '{{ $orderItem->getItemName() }}',
                                    'id': '{{ $orderItem->itemRelation->code ?? $orderItem->item }}',
                                    'price': '{{ number_format($orderItem->price, 2) }}',
                                    'category': '{{ $orderItem->itemRelation->getCategoryNames() }}',
                                    'quantity': {{ $orderItem->quantity }}
                                },
                            @endif
                        @endforeach
                    ]
                },
                'event': 'gtm-ee-event',
                'gtm-ee-event-category': 'Enhanced Ecommerce',
                'gtm-ee-event-action': 'Purchase',
                'gtm-ee-event-non-interaction': 'False'
            }
        })
        @endif

        gtag('event','purchase', {
            'value': {{ $order->getProductsTotal() }},
            'items': [
                @foreach($order->itemsRelation as $orderItem)
                    @if($loop->last)
                        {
                        'id': {{ $orderItem->item }},
                        'google_business_vertical': 'custom'
                    }
                    @else
                    {
                        'id': {{ $orderItem->item }},
                        'google_business_vertical': 'custom'
                    },
                    @endif
                @endforeach
            ]
        });

        gtag("event", "purchase", {
            transaction_id: "{{ $order->number }}",
            value: {{ $order->getProductsTotal() }},
            currency: "BGN",
            items: [
            @foreach($order->itemsRelation as $orderItem)
                {
                    item_id: "{{ $orderItem->itemRelation->code ?? $orderItem->item }}",
                    item_name: "{{ $orderItem->getItemName() }}",
                    index: {{ $loop->index }},
                    price: {{ number_format($orderItem->price, 2) }},
                    quantity: {{ $orderItem->quantity }},
                    item_category: '{{ $orderItem->itemRelation->getCategoryNames() }}',
                },
            @endforeach
            ]
        });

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
                <div class="h3">Поръчката е приета успешно!</div><br><br>
                @if($order->confirm)
                    Скоро ще получите обаждане от наш служител<br>за потвърждение на Вашата поръчка.<br><br>
                @else
                    Вие сте потвърдили поръчката си, в рамките на три работни дни пратката ще бъде доставена до <strong>{{ $order->getAddress() }}. Ще получите SMS, когато пратката е в офиса на куриера.</strong><br><br>
                    <strong>В случай, че не може да доставим продуктите в посочения срок, ще се свържем с Вас.</strong><br />
                @endif
                @if($order->payment == 2)
                    <strong>Банка: </strong>{{ config('website.bank') }}<br />
                    <strong>IBAN: </strong>{{ config('website.iban') }}<br />
                    <strong>BIC код: </strong>{{ config('website.bic') }}<br />
                    <strong>Титуляр: </strong>{{ config('website.company') }}<br />
                    <br />Необходимо е да посочите номера на поръчката като основание на плащането.<br />След като извършите плащането, моля изпратете e-mail на адрес <a href="mailto:{{ $email }}">{{ $email }}</a> с информации за <strong>Вашите имена / Банка / Стойност / Номер на поръчката</strong>
                @endif
                <div class="orderinfo">
                    <img src="https://qrcode.tec-it.com/API/QRCode?size=small&data={{ route('profile.orders.show', $order->number) }}&amp;choe=UTF-8"
                         alt="Изпратена поръчка"
                         title="Изпратена поръчка MaxAuto24.com"
                         style="width: 150px;"
                    >
                    <span>Номер на поръчката: <strong>{{ $order->number }}</strong><br>
                        Тотал: <strong>{{ $order->amount }} лв. / {{convertInEur($order->amount)}}</strong><br>
                        Метод на плащане: <strong>{{ $order->getPaymentMethodName() }}</strong><br>
                        Стокова разписка ще бъде изпратена на e-mail: <a href="mailto:{{ $order->orderUser->email }}">{{ $order->orderUser->email }}</a></span>
                    <p class="clear"></p>
                </div>
                <div class="d-flex align-items-center justify-content-center">
                    <a href="{{ route('home') }}" class="btn">Начало</a>
                    <a href="{{ route('login') }}" class="button">Профил</a>
                </div>
            @elseif($order->payment == 4)
                <form action="{{ config('borica.url') }}" id="borica-form" method="POST">
                    @foreach($data as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                </form>

                <div class="h2">Прехвърляне на страницата на Борика</div>Молим да изчакате пълното приключване на процеса ...
            @endif
        </div>
        <div class="clear"></div>
    </span>
</section>
</main>

@endsection

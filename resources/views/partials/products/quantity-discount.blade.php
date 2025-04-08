@push('head_styles')
    <link rel="stylesheet" href="{{ asset('css/quantity-discount.css') }}">
@endpush
@foreach ($item->quantityDiscount as $index => $quantityDiscount)
    @php
        $finalPrice = $item->getFinalPrice();
        if ($quantityDiscount->is_percent) {
            $finalPrice = number_format($finalPrice - ($finalPrice * $quantityDiscount->value) / 100, 2);
        } else {
            $finalPrice = number_format($finalPrice - $quantityDiscount->value, 2);
        }
    @endphp
    <div class="quantity-discount__container">
        <input id="quantity-discount-{{ $quantityDiscount->from }}" type="radio" name="quantity-discount"
            :checked="quantity >= {{ $quantityDiscount->from }} && quantity <= {{ $quantityDiscount->to }}"
            @change="quantity = {{ $quantityDiscount->from }}" />
        <label for="quantity-discount-{{ $quantityDiscount->from }}">
            <i class="custom-checkbox"></i>
            <div class="info-text">
                <strong>
                    от {{ $quantityDiscount->from }}
                    @if ($quantityDiscount->to)
                        - {{ $quantityDiscount->to }} броя
                    @endif
                </strong>
                <p><span>Цена за брой: </span>{{ $finalPrice }} лв.</p>
            </div>
            <span class="quantity-discount__value">
                Спестявате: -{{ $quantityDiscount->value }} {{ $quantityDiscount->is_percent ? '%' : 'лв.' }}
            </span>
        </label>
    </div>
@endforeach

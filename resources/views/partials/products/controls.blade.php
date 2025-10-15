<!-- Normal customers -->
<div class="rside">
    <span class="sku" itemprop="sku">{{ $item->code }}</span>
    <div class="fb-like" data-href="{{ url()->current() }}" data-layout="button" data-action="like" data-size="small"
        data-show-faces="true"></div>
    <span class="status">
        {!! $item->getStatusBadgeHtml() !!}
    </span>
    <a class="reviews">
        {!! $item->getRatingHtml(false) !!}
        <br>
        <p>Оценка {{ $item->getAverageRating() }} от {{ $item->reviews()->count() }} гласа.</p>
    </a>
    <div class="cleall"></div>
    <div class="price">
        <input type="hidden" id="price" value="{{ $item->price }}">
        <input type="hidden" id="item_final_price" value="{{ priceFormat($item->getFinalPrice()) }}">
        @if ($item->quantity < 1) <span id="p1"
                class="actual">Изчерпан</span>
        @else
            @if ($item->hasPromo())
                @php $finalPrice = $item->getFinalPrice(); @endphp
                <input type="hidden" id="promo" value="{{ $finalPrice }}">
                <meta itemprop="price" content="{{ number_format($finalPrice, 2) }}">
                <div class="price-wrapper">
                    
                    <span id="p2" class="old ml-5">
                        {{ number_format($item->price, 2) }} лв. / {{convertInEur($item->price)}}
                    </span>
                    <span id="p1" class="actual">{{ number_format($finalPrice, 2) }} лв. / {{convertInEur($finalPrice)}}</span>
                </div>
                <span id="p3" class="discount">Отстъпка:
                    <strong>{{ $item->getPromoPercent() }}%</strong><br>Спестявате:
                    <strong>{{ $item->getPromoDifference() }} лв. / {{$item->getPromoDifference('EUR')}}</strong></span>
            @else
                <meta itemprop="price" content="{{ number_format($item->price, 2) }}" />
                <span id="p1" class="actual">{{ number_format($item->price, 2) }} лв. / {{convertInEur($item->price)}}</span>
            @endif
        @endif
        <div class="clear"></div>
    </div>
    @if ($item->brand)
        <div class="brand">
            <img width="170px" height="95px" alt="{{ $item->brand->image_alt ?? $item->brand->name }} - {{ $altCount }}"
                title="{{ $item->brand->image_alt ?? $item->brand->name }} - {{ $altCount }} - MaxAuto24.com" class="lazy"
                src="{{ asset('Images/Brands/' . $item->brand->image) }}" style="">
            @php $altCount++ @endphp
            <p><strong>{{ $item->brand->name }}</strong>{{ $item->brand->getTextCutted() }}<a
                    href="{{ route('manufacturers.show', $item->brand->url) }}">виж<em></em></a></p>
            <div class="clear"></div>
        </div>
    @endif
    @if ($item->text)
        <div class="description">{!! $item->text !!}</div>
    @endif
    @if ($itemColors->count())
        <div class="color">
            <input type="hidden" id="color" rel="0" v-model="color">
            <h4>Цвят:</h4>
            <ul class="color-options">
                @foreach ($itemColors as $color)
                    <li class="color-option" :class="{selected: {{$color->id}} == color }" @click="setColor({{ $color->id }}, {{ $color->price }})"
                        style="background-color:{{ $color->value }};">
                        <meta itemprop="color" content="{{ $color->name }}">
                    </li>
                @endforeach
            </ul>
            <div class="clear"></div>
        </div>
    @endif
    @if ($itemTypes->count())
        @foreach ($itemTypes as $itemType)
            @php
                $setid = substr(md5($itemType->value), 0, 5);
            @endphp
            <div class="type">
                <input type="hidden" data-id="#{{ $setid }}" data-name="{{ $itemType->value }}" class="types"
                    :value="types[{{ $loop->index }}]">
                <h4>{{ $itemType->value }}:</h4>
                <div class="slct">
                    <select id="{{ $setid }}" v-model="types[{{ $loop->index }}]"
                        @change="setType($event, {{ $loop->index }})">
                        @foreach ($itemType->getSubTypes($item->id, false) as $subType)
                            <option value="{{ json_encode(['id' => $subType->id, 'price' => $subType->price]) }}">
                                {{ $subType->name }}{{ $subType->price > 0 ? ' (+' . $subType->price . 'лв.' . ' / ' . convertInEur($subType->price) . ')': '' }}
                            </option>
                        @endforeach
                    </select>
                    <span class="label">Моля посочете вариация!</span>
                </div>
            </div>
        @endforeach
    @endif

    <span id="result" :class="{ error: errorTypes }">
        <template v-if="errorTypes">
            <img src="{{ asset('images/error.png') }}" width="18px" height="16px" alt="Грешка: ">
            Моля, отстранете възникналите грешки! Изберете разновидност.
        </template>
    </span>
    @if ($item->quantityDiscount()->count())
        @include('partials.products.quantity-discount')
    @endif
    <div class="action">
        @if ($item->quantity > 0)
            <a id="call" dir="{{ $item->id }}" data-route="{{ route('orders.fast_success', $item->id) }}"
                data-name="{{ $item->name }}" class="btn"
                @if ($itemTypes->count() > 0) :disabled="types.length === 0" title="Моля изберете вариация." @endif
                @if ($itemColors->count() > 0) :disabled="!color" title="Моля изберете цвят." @endif
                onclick="document.getElementById('fast-order__modal').showModal()">Бърза поръчка</a>
            <dialog id="fast-order__modal" class="modal" style='min-width: 300px'
                @if ($itemTypes->count() > 0) v-if="types.length !== 0" @endif
                @if ($itemColors->count() > 0) v-if="color" @endif>
                <div class="modal__content fancybox-content sms">
                    <div class='d-flex align-items-center justify-content-between mb-4'>
                        <span class="title" style="margin-bottom: 0px;">Бърза поръчка</span>
                        <button class="close-btn"
                            style="background: none; appereance: none; border: 0; margin-left: auto;"
                            onclick="document.getElementById('fast-order__modal').close()">
                            <svg width="16px" height="16px" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M5.29289 5.29289C5.68342 4.90237 6.31658 4.90237 6.70711 5.29289L12 10.5858L17.2929 5.29289C17.6834 4.90237 18.3166 4.90237 18.7071 5.29289C19.0976 5.68342 19.0976 6.31658 18.7071 6.70711L13.4142 12L18.7071 17.2929C19.0976 17.6834 19.0976 18.3166 18.7071 18.7071C18.3166 19.0976 17.6834 19.0976 17.2929 18.7071L12 13.4142L6.70711 18.7071C6.31658 19.0976 5.68342 19.0976 5.29289 18.7071C4.90237 18.3166 4.90237 17.6834 5.29289 17.2929L10.5858 12L5.29289 6.70711C4.90237 6.31658 4.90237 5.68342 5.29289 5.29289Z"
                                    fill="#0F1729" />
                            </svg>
                        </button>
                    </div>
                    <span style="font-weight: normal">Въведете Вашите данни и финализирайте с бутона ПОРЪЧАЙ</span>
                    {{-- TODO: ADD ACTION AND SUBMIT FORM LOGIC --}}
                    {{-- IF NEEDED REMOVE: event.preventDefault() --}}
                    <form action="{{ route('orders.fast') }}" method="POST" id="fast_order_form"
                        onsubmit="return validateForm()">
                        @csrf
                        <input type="hidden" name="id" value="{{ $item->id }}">
                        <input type="hidden" name="colors" v-model="color">
                        <input type="hidden" name="options" v-model="types">
                        <input type="text" name="name" id="person" placeholder="Вашите имена" required>
                        <input type="text" name="phone" id="sms" placeholder="Телефон за връзка"
                            required>
                        <input type="email" name="email" id="fast_email" placeholder="Имейл"
                            pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$" required>
                        <input type="text" name="address" id="fast_address" placeholder="Данни за доставка"
                            required>
                        <input type="number" name="quantity" id="fast_quantity" placeholder="Количество"
                            min="1" value="" required>

                        <input id="now" class="btn" style="background-color: #2e2e2e; color: white"
                            type="submit" value="Поръчай"></input>

                    </form>
                </div>
            </dialog>
            <div class="input-cont">
                <a class="btn btn-minus" @click="quantity > 0 ? quantity-- : null">
                    <span>&#8722;</span>
                </a>
                <input class="form-control quantity" id="product-qty" min="0" v-model="quantity"
                    name="quantity" type="text">
                <a class="btn btn-plus" @click="quantity++">
                    <span>&#43;</span>
                </a>
            </div>
            <a id="buy" dir="{{ $item->id }}" data-name="{{ $item->name }}" class="button"
                @click="addToCart('{{ route('cart.add', $item->url) }}')">Добави в количката</a>
        @else
            <a dir="{{ $item->id }}" data-name="{{ $item->name }}" class="btn" disabled>Бърза поръчка</a>
            <div class="input-cont">
                <a class="btn btn-minus" @click="quantity > 0 ? quantity-- : null">
                    <span>&#8722;</span>
                </a>
                <input class="form-control quantity" id="product-qty" min="0" v-model="quantity"
                    name="quantity" type="text">
                <a class="btn btn-plus" @click="quantity++">
                    <span>&#43;</span>
                </a>
            </div>
            <a dir="{{ $item->id }}" data-name="{{ $item->name }}" class="button" disabled>Добави в
                количката</a>
        @endif
        <div class="like_and_share">
            @if (Auth::check())
                @if (Auth::user()->favoriteItems->contains($item))
                    <a rev="{{ $item->id }}" class="like yes"><em></em>Продуктът е харесан</a>
                @else
                    <a rev="{{ $item->id }}" class="like no"><em></em>Харесай продукта</a>
                @endif
            @else
                @if (session()->has('likes') && array_key_exists($item->id, session('likes')))
                    <a rev="{{ $item->id }}" class="like yes"><em></em>Продуктът е харесан</a>
                @else
                    <a rev="{{ $item->id }}" class="like no"><em></em>Харесай продукта</a>
                @endif
            @endif
            <a href="javascript:;" class="share" data-fancybox="share" data-src="#share">
                <em></em>Сподели продукта
            </a>
            <div id="share" class="shere">
                <span
                    data-link="https://www.facebook.com/sharer.php?u={{ rawurlencode(url()->current()) }}&t={{ rawurlencode($item->name) }}"
                    target="_blank" class="social-link facebook">
                    <p></p>Facebook
                </span>
                <span
                    data-link="https://twitter.com/share?url={{ rawurlencode(url()->current()) }}&via={{ rawurlencode($item->name) }}"
                    target="_blank" class="social-link twitter">
                    <p></p>Twitter
                </span>
                <span
                    data-link="https://pinterest.com/pin/create/button/?url={{ rawurlencode(url()->current()) }}&media={{ rawurlencode($item->getImagePath()) }}&description={{ rawurlencode($item->name) }}"
                    target="_blank" class="social-link pinterest">
                    <p></p>Pinterest
                </span>
                <span
                    data-link="https://www.linkedin.com/shareArticle?mini=true&url={{ rawurlencode(url()->current()) }}&title={{ rawurlencode($item->name) }}"
                    target="_blank" class="social-link linkedin">
                    <p></p>LinkedIn
                </span>
            </div>
        </div>
        {{-- <div class="clear"></div> --}}
    </div>
    <div id="tellform" class="tellpopup">
        <div>
            <div class="title">Осведоми ме</div>
            <input type="text" id="tellname" placeholder="Вашето име">
            <input type="text" id="tellmail" placeholder="E-mail">
            <hr>
            <strong>Общи условия: </strong><br>
            <div class="checkbox">
                <input type="checkbox" id="tellaccept" name="check">
                <label id="checkbox" for="tellaccept"></label>
            </div>
            <label for="tellaccept" class="txt">Приемам общите условия и разрешавам обработката на личните ми
                данни, съдържащи се в тази форма само за вътрешно ползване.<br>Съгласявам се със законовите норми
                съгласно ЗЗП и GDPR.</label>
            <div class="clear"></div>
            <small id="tellresult"></small>
            <a id="tellsend" rel="{{ $item->id }}" class="btn">Изпрати</a>
        </div>
    </div>

    <div class="clear"></div>
    @if ($tbi)
        @include('partials.tbi')
    @endif
    <div class="support">
        <img width="65px" height="65px" alt="{{ $item->name }} - {{ $altCount }}"
            title="{{ $item->name }} - {{ $altCount }} - MaxAuto24.com" class="lazy"
            src="{{ asset('Images/Support/' . mt_rand(1, 5) . '.jpg') }}" style="">
        @php $altCount++ @endphp
        <strong>Имате въпроси?</strong>Попитайте специалистите ни:<br>
        <br><br><br>
        <a href="tel:0895536988" class="telephone">0895 536 988</a>
        <br>
        <a href="tel:0887092850" class="telephone">0887 092 850</a>
        <p></p>или<p></p>
        <a href="//www.facebook.com/MaxAuto24/" target="_blank" class="facebook">Facebook</a>
        <a href="https://m.me/1079397702104446?text={{ urlencode('Здравейте, имам въпрос за продукт, ' . $item->name) }}"
            target="_blank" class="massenger">Massenger</a>
    </div>
</div>


@push('scripts')
{{-- Включи reCAPTCHA JS --}}
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('recaptcha.site_key') }}"></script>
    <script>
        document.getElementById('now').addEventListener('click', (e) => {
          e.preventDefault(); // This should prevent the submit
            console.log('recaptcha')
          // Adds the captcha response to the form
          if (typeof grecaptcha !== 'undefined' && grecaptcha) {
              grecaptcha.ready(function() {
                  grecaptcha.execute('{{ config('recaptcha.site_key') }}', {action: 'submit'}).then(function(token) {
                      document.getElementById('fast_order_form').insertAdjacentHTML('beforeend', '<input type="hidden" name="recaptcha" value="' + token + '">');
                      console.log(token);
                    //   document.getElementById('fast_order_form').submit()
                  });
              });
          } else {
            //   document.getElementById('fast_order_form').submit()
          }
        })
</script>
    <script>
        function validateForm() {
            var personValue = document.getElementById("person").value;
            var smsValue = document.getElementById("sms").value;

            var nameParts = personValue.trim().split(' ');
            if (nameParts.length < 2) {
                alert('Моля, въведете поне две имена.');
                return false;
            }

            if (personValue.trim() === '' || smsValue.trim() === '') {
                alert('Моля, попълнете задължителните полета за име и телефон.');
                return false;
            }

            if (typeof grecaptcha !== 'undefined' && grecaptcha) {
              grecaptcha.ready(function() {
                  grecaptcha.execute('{{ config('recaptcha.site_key') }}', {action: 'submit'}).then(function(token) {
                      document.getElementById('fast_order_form').insertAdjacentHTML('beforeend', '<input type="hidden" name="recaptcha" value="' + token + '">');
                  });
              });
            }

            return true;
        }
    </script>
@endpush

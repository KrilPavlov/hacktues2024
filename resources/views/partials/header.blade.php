<header id="header">
    @if(!isB2b())
        @include('partials.messages')
    @endif
    <div class="top-line d-none d-lg-flex">
        <div class="container">
            <div class="social-m">
                @if(isB2b())
                    <a href="javascript:;" onclick="event.preventDefault(); document.getElementById('currency-form').submit();" style="color:#fff!important;">EUR/BGN</a>
                    <form action="{{ route('change-currency') }}" method="POST" id="currency-form" style="display: none;">
                        @csrf
                        <input type="hidden" name="currency" value="{{ Cookie::get('currency') }}">
                    </form>
                @else
                <a href="{{ $social['facebook'] }}" rel="nofollow noreferrer noopener" target="_blank">
                    <svg id="facebook-logo" xmlns="http://www.w3.org/2000/svg" width="10.327" height="19.101" viewBox="0 0 10.327 19.101">
                        <path id="Path_120" data-name="Path 120" d="M32.015,0,29.538,0a4.35,4.35,0,0,0-4.581,4.7V6.868h-2.49a.39.39,0,0,0-.389.39V10.4a.389.389,0,0,0,.389.389h2.49v7.924a.389.389,0,0,0,.389.389H28.6a.389.389,0,0,0,.389-.389V10.787H31.9a.389.389,0,0,0,.389-.389V7.258a.39.39,0,0,0-.39-.39H28.985V5.031c0-.883.21-1.331,1.361-1.331h1.669a.389.389,0,0,0,.389-.389V.393A.39.39,0,0,0,32.015,0Z" transform="translate(-22.077)" fill="#fff" />
                    </svg>
                </a>
                <a href="{{ $social['instagram'] }}" rel="nofollow noreferrer noopener" target="_blank"><svg id="instagram" xmlns="http://www.w3.org/2000/svg" width="19.101" height="19.101" viewBox="0 0 19.101 19.101">
                        <g id="Group_167" data-name="Group 167" transform="translate(0)">
                            <g id="Group_166" data-name="Group 166">
                                <path id="Path_122" data-name="Path 122" d="M13.132,0H5.969A5.97,5.97,0,0,0,0,5.969v7.163A5.97,5.97,0,0,0,5.969,19.1h7.163A5.97,5.97,0,0,0,19.1,13.132V5.969A5.97,5.97,0,0,0,13.132,0ZM17.31,13.132a4.183,4.183,0,0,1-4.178,4.178H5.969a4.183,4.183,0,0,1-4.178-4.178V5.969A4.183,4.183,0,0,1,5.969,1.791h7.163A4.183,4.183,0,0,1,17.31,5.969Z" fill="#fff" />
                            </g>
                        </g>
                        <g id="Group_169" data-name="Group 169" transform="translate(4.775 4.775)">
                            <g id="Group_168" data-name="Group 168">
                                <path id="Path_123" data-name="Path 123" d="M132.775,128a4.775,4.775,0,1,0,4.775,4.775A4.775,4.775,0,0,0,132.775,128Zm0,7.76a2.984,2.984,0,1,1,2.984-2.984A2.989,2.989,0,0,1,132.775,135.76Z" transform="translate(-128 -128)" fill="#fff" />
                            </g>
                        </g>
                        <g id="Group_171" data-name="Group 171" transform="translate(14.047 3.781)">
                            <g id="Group_170" data-name="Group 170">
                                <ellipse id="Ellipse_2" data-name="Ellipse 2" cx="0.636" cy="0.636" rx="0.636" ry="0.636" fill="#fff" />
                            </g>
                        </g>
                    </svg>
                </a>
                <a href="{{ $social['twitter'] }}" rel="nofollow noreferrer noopener" target="_blank">
                    <svg id="twitter" xmlns="http://www.w3.org/2000/svg" width="20.814" height="16.911" viewBox="0 0 20.814 16.911">
                        <g id="Group_165" data-name="Group 165" transform="translate(0)">
                            <path id="Path_121" data-name="Path 121" d="M20.814,50a8.9,8.9,0,0,1-2.459.674,4.243,4.243,0,0,0,1.877-2.358,8.528,8.528,0,0,1-2.706,1.033,4.267,4.267,0,0,0-7.381,2.918,4.394,4.394,0,0,0,.1.973,12.078,12.078,0,0,1-8.8-4.463,4.268,4.268,0,0,0,1.311,5.7,4.214,4.214,0,0,1-1.928-.526V54a4.287,4.287,0,0,0,3.419,4.193,4.259,4.259,0,0,1-1.119.14,3.773,3.773,0,0,1-.808-.073,4.308,4.308,0,0,0,3.987,2.972,8.574,8.574,0,0,1-5.291,1.82A7.99,7.99,0,0,1,0,63a12.013,12.013,0,0,0,6.546,1.915A12.061,12.061,0,0,0,18.691,52.769c0-.189-.007-.371-.016-.552A8.513,8.513,0,0,0,20.814,50Z" transform="translate(0 -48)" fill="#fff" />
                        </g>
                    </svg>
                </a>
                @endif
            </div>
            <div class="contacts">
                <p>Свържете се с нас:</p>
            @if(!isB2b())
                @if(array_key_exists('call', $phones) && $phones['call'])
                <a class="mr" href="tel:{{ $phones['call'] }}"><svg xmlns="http://www.w3.org/2000/svg" width="15.116" height="15.088" viewBox="0 0 15.116 15.088">
                        <path id="Path_119" data-name="Path 119" d="M11.725,14.589a6.266,6.266,0,0,1-2.146-.456,16.1,16.1,0,0,1-5.415-3.708A16.114,16.114,0,0,1,.455,5.009c-.606-1.607-.607-2.926,0-3.53C.539,1.393.627,1.3.718,1.2a2.858,2.858,0,0,1,2-1.2A2.392,2.392,0,0,1,4.4,1.08c1.667,2.074.916,2.813.046,3.669L4.293,4.9c-.121.121-.335.619,1.368,2.55.046.057.354.385.722.753A13.871,13.871,0,0,0,8.453,9.98c.35.228.977.572,1.234.315l.155-.156c.856-.868,1.595-1.617,3.667.049a2.391,2.391,0,0,1,1.079,1.685,2.843,2.843,0,0,1-1.2,2c-.1.091-.189.18-.276.266A1.911,1.911,0,0,1,11.725,14.589ZM2.658.491c-.586,0-1.116.557-1.584,1.051-.094.1-.185.2-.275.285-.45.449-.4,1.631.116,3.01a15.62,15.62,0,0,0,3.6,5.242,15.609,15.609,0,0,0,5.241,3.6c1.379.521,2.56.565,3.009.116.09-.09.186-.181.285-.275.5-.479,1.076-1.022,1.051-1.624a1.984,1.984,0,0,0-.9-1.322c-1.727-1.389-2.21-.9-3.01-.086l-.157.158c-.383.383-1,.3-1.848-.25A14.328,14.328,0,0,1,6.037,8.55c-2.076-2.076-2.74-3.346-2.09-4L4.1,4.4c.814-.8,1.305-1.284-.084-3.012A1.99,1.99,0,0,0,2.7.491Z" transform="translate(0.278 0.25)" fill="#fff" stroke="#fff" stroke-width="0.5" />
                    </svg>

                    {{ $phones['call'] }}</a>
                @endif
                <a href="tel:{{ $phones['gsm'] }}"> <svg xmlns="http://www.w3.org/2000/svg" width="15.116" height="15.088" viewBox="0 0 15.116 15.088">
                        <path id="Path_119" data-name="Path 119" d="M11.725,14.589a6.266,6.266,0,0,1-2.146-.456,16.1,16.1,0,0,1-5.415-3.708A16.114,16.114,0,0,1,.455,5.009c-.606-1.607-.607-2.926,0-3.53C.539,1.393.627,1.3.718,1.2a2.858,2.858,0,0,1,2-1.2A2.392,2.392,0,0,1,4.4,1.08c1.667,2.074.916,2.813.046,3.669L4.293,4.9c-.121.121-.335.619,1.368,2.55.046.057.354.385.722.753A13.871,13.871,0,0,0,8.453,9.98c.35.228.977.572,1.234.315l.155-.156c.856-.868,1.595-1.617,3.667.049a2.391,2.391,0,0,1,1.079,1.685,2.843,2.843,0,0,1-1.2,2c-.1.091-.189.18-.276.266A1.911,1.911,0,0,1,11.725,14.589ZM2.658.491c-.586,0-1.116.557-1.584,1.051-.094.1-.185.2-.275.285-.45.449-.4,1.631.116,3.01a15.62,15.62,0,0,0,3.6,5.242,15.609,15.609,0,0,0,5.241,3.6c1.379.521,2.56.565,3.009.116.09-.09.186-.181.285-.275.5-.479,1.076-1.022,1.051-1.624a1.984,1.984,0,0,0-.9-1.322c-1.727-1.389-2.21-.9-3.01-.086l-.157.158c-.383.383-1,.3-1.848-.25A14.328,14.328,0,0,1,6.037,8.55c-2.076-2.076-2.74-3.346-2.09-4L4.1,4.4c.814-.8,1.305-1.284-.084-3.012A1.99,1.99,0,0,0,2.7.491Z" transform="translate(0.278 0.25)" fill="#fff" stroke="#fff" stroke-width="0.5" />
                    </svg>

                    {{ $phones['gsm'] }} </a>
            @else
                    @if(array_key_exists('call', $phones) && $phones['call'])
                        <span>Склад София</span>
                        <a class="mr" href="tel:0882026683">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15.116" height="15.088" viewBox="0 0 15.116 15.088">
                                <path id="Path_119" data-name="Path 119" d="M11.725,14.589a6.266,6.266,0,0,1-2.146-.456,16.1,16.1,0,0,1-5.415-3.708A16.114,16.114,0,0,1,.455,5.009c-.606-1.607-.607-2.926,0-3.53C.539,1.393.627,1.3.718,1.2a2.858,2.858,0,0,1,2-1.2A2.392,2.392,0,0,1,4.4,1.08c1.667,2.074.916,2.813.046,3.669L4.293,4.9c-.121.121-.335.619,1.368,2.55.046.057.354.385.722.753A13.871,13.871,0,0,0,8.453,9.98c.35.228.977.572,1.234.315l.155-.156c.856-.868,1.595-1.617,3.667.049a2.391,2.391,0,0,1,1.079,1.685,2.843,2.843,0,0,1-1.2,2c-.1.091-.189.18-.276.266A1.911,1.911,0,0,1,11.725,14.589ZM2.658.491c-.586,0-1.116.557-1.584,1.051-.094.1-.185.2-.275.285-.45.449-.4,1.631.116,3.01a15.62,15.62,0,0,0,3.6,5.242,15.609,15.609,0,0,0,5.241,3.6c1.379.521,2.56.565,3.009.116.09-.09.186-.181.285-.275.5-.479,1.076-1.022,1.051-1.624a1.984,1.984,0,0,0-.9-1.322c-1.727-1.389-2.21-.9-3.01-.086l-.157.158c-.383.383-1,.3-1.848-.25A14.328,14.328,0,0,1,6.037,8.55c-2.076-2.076-2.74-3.346-2.09-4L4.1,4.4c.814-.8,1.305-1.284-.084-3.012A1.99,1.99,0,0,0,2.7.491Z" transform="translate(0.278 0.25)" fill="#fff" stroke="#fff" stroke-width="0.5" />
                            </svg>
                            0882026683
                        </a>
                    @endif
                    <span>Склад Димитровград</span>
                    <a href="tel:0886105090">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15.116" height="15.088" viewBox="0 0 15.116 15.088">
                            <path id="Path_119" data-name="Path 119" d="M11.725,14.589a6.266,6.266,0,0,1-2.146-.456,16.1,16.1,0,0,1-5.415-3.708A16.114,16.114,0,0,1,.455,5.009c-.606-1.607-.607-2.926,0-3.53C.539,1.393.627,1.3.718,1.2a2.858,2.858,0,0,1,2-1.2A2.392,2.392,0,0,1,4.4,1.08c1.667,2.074.916,2.813.046,3.669L4.293,4.9c-.121.121-.335.619,1.368,2.55.046.057.354.385.722.753A13.871,13.871,0,0,0,8.453,9.98c.35.228.977.572,1.234.315l.155-.156c.856-.868,1.595-1.617,3.667.049a2.391,2.391,0,0,1,1.079,1.685,2.843,2.843,0,0,1-1.2,2c-.1.091-.189.18-.276.266A1.911,1.911,0,0,1,11.725,14.589ZM2.658.491c-.586,0-1.116.557-1.584,1.051-.094.1-.185.2-.275.285-.45.449-.4,1.631.116,3.01a15.62,15.62,0,0,0,3.6,5.242,15.609,15.609,0,0,0,5.241,3.6c1.379.521,2.56.565,3.009.116.09-.09.186-.181.285-.275.5-.479,1.076-1.022,1.051-1.624a1.984,1.984,0,0,0-.9-1.322c-1.727-1.389-2.21-.9-3.01-.086l-.157.158c-.383.383-1,.3-1.848-.25A14.328,14.328,0,0,1,6.037,8.55c-2.076-2.076-2.74-3.346-2.09-4L4.1,4.4c.814-.8,1.305-1.284-.084-3.012A1.99,1.99,0,0,0,2.7.491Z" transform="translate(0.278 0.25)" fill="#fff" stroke="#fff" stroke-width="0.5" />
                        </svg>
                        0886105090
                    </a>
            @endif

            </div>
        </div>
    </div>
    <div class="main-line">
        <div class="container-fluid wrapper">
            <div class="image-container">
                <a href="{{ route('home') }}">
                @if(isB2b())
                <img  class="d-none d-lg-flex" style="height: 4rem" src="{{ asset('images/paolo.png') }}" alt="Logo">
                <img class="d-block d-lg-none" style="height: 3rem" src="{{ asset('images/paolo.png') }}" alt="Logo">
                @else
                <img class="d-none d-lg-flex" src="{{ asset('images/maxauto.png') }}" alt="Logo">
                <img class="d-block d-lg-none" style="height: 3rem" src="{{ asset('images/logo-mobile.png') }}" alt="Logo">
                @endif
            </a>
            </div>
            <search class="d-none d-lg-block disabled" search="{{ $search }}" currency="{{ Cookie::get('currency', 'BGN') }}" currency_symbol="{!! getCurrencySymbol(Cookie::get('currency', 'BGN')) !!}"></search>
            <div class="basket-login">
                <div class="login-con d-none d-lg-flex">
                    <!-- guest -->
                    @guest
                    <a href="{{ route('login') }}" class="login">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16.813" height="16.813" viewBox="0 0 16.813 16.813">
                            <path id="Path_33" data-name="Path 33" d="M14.351,10.869a8.374,8.374,0,0,0-3.194-2,4.86,4.86,0,1,0-5.5,0A8.42,8.42,0,0,0,0,16.813H1.313a7.093,7.093,0,0,1,14.186,0h1.314A8.352,8.352,0,0,0,14.351,10.869ZM8.406,8.406A3.546,3.546,0,1,1,11.953,4.86,3.55,3.55,0,0,1,8.406,8.406Z" fill="var(--primary)"/>
                        </svg>
                        <p> Профил <br>
                            <span>
                                Вход или създай
                            </span>
                        </p>
                    </a>
                    @endguest

                    <!-- loggedin -->
                    @auth
                    <a href="javascript:;" class="loggedin">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16.813" height="16.813" viewBox="0 0 16.813 16.813">
                            <path id="Path_33" data-name="Path 33" d="M14.351,10.869a8.374,8.374,0,0,0-3.194-2,4.86,4.86,0,1,0-5.5,0A8.42,8.42,0,0,0,0,16.813H1.313a7.093,7.093,0,0,1,14.186,0h1.314A8.352,8.352,0,0,0,14.351,10.869ZM8.406,8.406A3.546,3.546,0,1,1,11.953,4.86,3.55,3.55,0,0,1,8.406,8.406Z" fill="var(--primary)" />
                        </svg>
                        <div class="name">
                            <p>{{ Auth::user()->getFullName() }}</p>
                            <i class="arrow down"></i>
                        </div>
                    </a>

                    <div class="account-dropdown">
                        @if(isB2b())
                            <a href="{{ route('b2b.profile') }}"> <i> <svg xmlns="http://www.w3.org/2000/svg" width="16.813" height="16.813" viewBox="0 0 16.813 16.813">
                                        <path id="Path_33" data-name="Path 33" d="M14.351,10.869a8.374,8.374,0,0,0-3.194-2,4.86,4.86,0,1,0-5.5,0A8.42,8.42,0,0,0,0,16.813H1.313a7.093,7.093,0,0,1,14.186,0h1.314A8.352,8.352,0,0,0,14.351,10.869ZM8.406,8.406A3.546,3.546,0,1,1,11.953,4.86,3.55,3.55,0,0,1,8.406,8.406Z" fill="var(--primary)" />
                                    </svg> </i>
                                Профил</a>
                            <a href="{{ route('favorite') }}"><i>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20.593" height="18.332" viewBox="0 0 20.593 18.332">
                                        <g id="like_4_" data-name="like (4)" transform="translate(0.65 -29.35)">
                                            <g id="Group_240" data-name="Group 240" transform="translate(0 30)">
                                                <path id="Path_166" data-name="Path 166" d="M14.168,30a4.568,4.568,0,0,0-2.853.986,6.5,6.5,0,0,0-1.669,2.007,6.5,6.5,0,0,0-1.669-2.007A4.568,4.568,0,0,0,5.125,30,5.237,5.237,0,0,0,0,35.558c0,3.423,2.749,5.766,6.909,9.312.707.6,1.507,1.285,2.34,2.013a.6.6,0,0,0,.794,0c.833-.728,1.633-1.411,2.34-2.013,4.16-3.545,6.909-5.888,6.909-9.311A5.237,5.237,0,0,0,14.168,30Z" transform="translate(0 -30)" fill="none" stroke="var(--primary)" stroke-width="1.3" />
                                            </g>
                                        </g>
                                    </svg>
                                </i>Избрани продукти
                            </a>
                        @else
                        <a href="{{ route('login') }}"> <i> <svg xmlns="http://www.w3.org/2000/svg" width="16.813" height="16.813" viewBox="0 0 16.813 16.813">
                                    <path id="Path_33" data-name="Path 33" d="M14.351,10.869a8.374,8.374,0,0,0-3.194-2,4.86,4.86,0,1,0-5.5,0A8.42,8.42,0,0,0,0,16.813H1.313a7.093,7.093,0,0,1,14.186,0h1.314A8.352,8.352,0,0,0,14.351,10.869ZM8.406,8.406A3.546,3.546,0,1,1,11.953,4.86,3.55,3.55,0,0,1,8.406,8.406Z" fill="var(--primary)" />
                                </svg> </i>
                            Профил</a>
                            <a href="{{ route('favorite') }}"><i>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20.593" height="18.332" viewBox="0 0 20.593 18.332">
                                        <g id="like_4_" data-name="like (4)" transform="translate(0.65 -29.35)">
                                            <g id="Group_240" data-name="Group 240" transform="translate(0 30)">
                                                <path id="Path_166" data-name="Path 166" d="M14.168,30a4.568,4.568,0,0,0-2.853.986,6.5,6.5,0,0,0-1.669,2.007,6.5,6.5,0,0,0-1.669-2.007A4.568,4.568,0,0,0,5.125,30,5.237,5.237,0,0,0,0,35.558c0,3.423,2.749,5.766,6.909,9.312.707.6,1.507,1.285,2.34,2.013a.6.6,0,0,0,.794,0c.833-.728,1.633-1.411,2.34-2.013,4.16-3.545,6.909-5.888,6.909-9.311A5.237,5.237,0,0,0,14.168,30Z" transform="translate(0 -30)" fill="none" stroke="var(--primary)" stroke-width="1.3" />
                                            </g>
                                        </g>
                                    </svg>
                                </i>Любими продукти
                            </a>
                        @endif
                        <a href="javascript:;" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i><svg xmlns="http://www.w3.org/2000/svg" width="19.325" height="19.325" viewBox="0 0 19.325 19.325">
                                    <g id="Group_244" data-name="Group 244" transform="translate(0.15 0.15)">
                                        <g id="Group_243" data-name="Group 243">
                                            <path id="Path_167" data-name="Path 167" d="M12.287,14.269h-.793a.4.4,0,0,0-.4.4V17.44H1.585V1.585H11.1V4.36a.4.4,0,0,0,.4.4h.793a.4.4,0,0,0,.4-.4V1.585A1.586,1.586,0,0,0,11.1,0H1.585A1.585,1.585,0,0,0,0,1.585V17.44a1.585,1.585,0,0,0,1.585,1.585H11.1a1.585,1.585,0,0,0,1.585-1.585V14.665A.4.4,0,0,0,12.287,14.269Z" fill="var(--primary)" stroke="#fff" stroke-width="0.3" />
                                            <path id="Path_168" data-name="Path 168" d="M142.141,132.458l-4.756-4.36a.4.4,0,0,0-.664.292v.793a.4.4,0,0,0,.131.295l2.755,2.48H128.4a.4.4,0,0,0-.4.4v.793a.4.4,0,0,0,.4.4h11.21l-2.755,2.48a.4.4,0,0,0-.131.295v.793a.4.4,0,0,0,.237.363.391.391,0,0,0,.159.034.4.4,0,0,0,.268-.1l4.756-4.36a.4.4,0,0,0,0-.585Z" transform="translate(-123.244 -123.237)" fill="var(--primary)" stroke="#fff" stroke-width="0.3" />
                                        </g>
                                    </g>
                                </svg>
                            </i>Изход
                        </a>
                        <form action="{{ route('logout') }}" method="POST" id="logout-form" style="display: none;">
                            @csrf
                        </form>
                    </div>
                    @endauth
                </div>



                <!-- guest -->
                @guest
                <div class="login-mb d-block d-lg-none">
                    <a href="{{ route('login') }}" class="login">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24.813" height="24.813" viewBox="0 0 20.813 20.813">
                            <path width="20.813" height="20.813" id="Path_33" data-name="Path 33" d="M14.351,10.869a8.374,8.374,0,0,0-3.194-2,4.86,4.86,0,1,0-5.5,0A8.42,8.42,0,0,0,0,16.813H1.313a7.093,7.093,0,0,1,14.186,0h1.314A8.352,8.352,0,0,0,14.351,10.869ZM8.406,8.406A3.546,3.546,0,1,1,11.953,4.86,3.55,3.55,0,0,1,8.406,8.406Z" fill="#ffffff"/>
                        </svg>
                    </a>
                </div>
                @endguest
                <!-- loggedin -->
                @auth
                <div class="login-mb d-block d-lg-none">
                <a href="{{ route('login') }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="24.813" height="24.813" viewBox="0 0 24.813 24.813">
                            <path style="transform: scale(1.4);" id="Path_33" data-name="Path 33" d="M14.351,10.869a8.374,8.374,0,0,0-3.194-2,4.86,4.86,0,1,0-5.5,0A8.42,8.42,0,0,0,0,16.813H1.313a7.093,7.093,0,0,1,14.186,0h1.314A8.352,8.352,0,0,0,14.351,10.869ZM8.406,8.406A3.546,3.546,0,1,1,11.953,4.86,3.55,3.55,0,0,1,8.406,8.406Z" fill="#ffffff" />
                        </svg>
                    </a>
                </div>
                @endauth

                <cart currency="{{ Cookie::get('currency', 'BGN') }}" currency_symbol="{!! getCurrencySymbol(Cookie::get('currency', 'BGN')) !!}" rate="{{ config('website.eur_bgn_rate') }}"></cart>
                <div class="burgur-menu d-flex d-lg-none">
                    <div class="menu-btn">
                        <div class="menu-btn__burger"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <nav>
        <div class="container">
            @foreach($types as $type)
            <div id="{{ $type->icon_class }}" class="cat-cont">
                <i class="{{ $type->icon_class }}"></i>
                @if($type->url)
                    <a href="{{ route('types.show', ['type' => $type->url]) }}">{{ $type->name }}</a>
                @else
                    <a href="javascript:;">{{ $type->name }}</a>
                @endif
                <i class="arrow down"></i>
            <div class="hover-con-cat">
                <div class="close-category d-flex d-lg-none">
                    <i class="arrow left"></i> <a href="javascript:;">{{ $type->name }}</a>
                </div>
                <div class="cat-scroll">
                    @foreach($type->parentCategories as $category)
                        @if($category->id == 293) <!-- remove black friday -->
                            @continue
                        @endif
                    <div class="category">
                        <div class="cat-btn">
                            @if($category->url == 'tubi' && $type->name == 'Камиони')
                                <a href="{{ TypesHelper::getTypeUrl(null, 'tubi-za-gorivo-183') }}">{{ $category->name }}</a>
                            @else
                                <a href="{{ TypesHelper::getTypeUrl($type->url, $category->url) }}">{{ $category->name }}


                            @if($category->header_icon)
                                <div class="icon-cont">
                                    <img src="{{ asset('Images/Categories/Icons/Small/'.$category->header_icon) }}" alt="{{ $category->name }} image">
                                </div>
                            @endif

                            {{--<div class="icon-cont">
                            <svg xmlns="http://www.w3.org/2000/svg" width="39.001" height="25.118" viewBox="0 0 39.001 25.118">
                                <g id="Group_254" data-name="Group 254" transform="translate(-6.5 -3.5)">
                                    <path id="Path_113" data-name="Path 113" d="M6.5,14.905c.165-.249,11.57-7.434,11.57-7.434a3.483,3.483,0,0,1,3.224-.084l.864.483A2.832,2.832,0,0,0,25.2,7.539l.473-.42a3.513,3.513,0,0,1,3.172-.62L32.37,7.746a1.3,1.3,0,0,1,.639,2.122L20.957,25.811a1.842,1.842,0,0,1-2.608.341l-4.33-3.393c-.812-.637-1.364-1.474-1.227-1.859s-.408-1.233-1.21-1.883Z" transform="translate(0 -0.967)" fill="#ff8ea4"/>
                                    <path id="Path_114" data-name="Path 114" d="M22.163,18.948a1.285,1.285,0,0,1-.091-2.2L34.688,6.752a3.752,3.752,0,0,1,3.236-.527l.36.129a2.333,2.333,0,0,0,2.7-.985l.274-.473a3.042,3.042,0,0,1,2.8-1.377l3.148.416a1.185,1.185,0,0,1,.943,1.882l-.814,1.444a1.876,1.876,0,0,0,.721,2.549l1.606.9a1.765,1.765,0,0,1,.64,2.5L41.213,27.65a2.157,2.157,0,0,1-2.689.773l-3.654-1.761a3.408,3.408,0,0,1-1.855-1.972,2.937,2.937,0,0,0-1.738-1.819,6.076,6.076,0,0,0-2.647-.5,4.766,4.766,0,0,1-2.637-.875l-3.827-2.552Z" transform="translate(-5.082)" fill="#c30228"/>
                                    <path id="Path_115" data-name="Path 115" d="M36.33,17.137s.155-.169.436-.454.683-.7,1.18-1.168,1.083-1.02,1.721-1.593l.26-.229.262-.2a3.251,3.251,0,0,1,.666-.341,4.164,4.164,0,0,1,1.438-.288,3.355,3.355,0,0,1,.751.066l.37.1.319.112c.426.143.839.3,1.24.449.8.3,1.551.588,2.186.847s1.158.5,1.529.65.575.262.575.262-.228-.044-.618-.141-.947-.228-1.608-.412q-1.13-.307-2.249-.656c-.408-.128-.834-.253-1.26-.4l-.321-.106-.291-.069a2.826,2.826,0,0,0-.611-.042,3.461,3.461,0,0,0-1.224.223,3.641,3.641,0,0,0-.532.243l-.271.184-.235.186c-.668.537-1.3,1.027-1.849,1.438s-1.019.739-1.342.977-.522.362-.522.362Z" transform="translate(-10.112 -3.173)" fill="#fff"/>
                                </g>
                            </svg>
                            </div>--}}

                        <!-- Icon   --></a>

                            @endif

                            @if($category->children->count())
                            <i class="arrow right"></i>
                            @endif
                        </div>
                        @if($category->children->count())
                        <div class="category-listing">
                            <ul>
                                @foreach($category->children as $child)
                                    @if(($child->url == 'tubi' || $child->url == 'tubi-za-gorivo-183') && $type->name == 'Камиони')
                                        <li><a href="{{ TypesHelper::getTypeUrl(null, 'tubi-za-gorivo-183') }}">{{ $child->name }}</a> </li>
                                    @else
                                        <li><a href="{{ TypesHelper::getTypeUrl($type->url, $child->url) }}">{{ $child->name }}</a> </li>
                                    @endif

                                @endforeach
                            </ul>
                        </div>
                        @else
                        <div class="category-listing hide">
                            <ul>
                                @foreach($category->children as $child)
                                <li><a href="{{ TypesHelper::getTypeUrl($type->url, $child->url) }}">{{ $child->name }}</a> </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                <!-- <div class="images">
                    <div class="image-container">
                        <a href="javasript:;">
                            <img src="{{ asset('Images/add.jpg') }}" alt="Add">
                        </a>
                    </div>
                    <div class="image-container">
                        <a href="javasript:;">
                            <img src="{{ asset('Images/add2.jpg') }}" alt="Add">
                        </a>
                    </div>
                </div> -->
            </div>
        </div>

        @endforeach
            <div class="discounts @if($blackFridayBtn) black @endif">
                @if(isB2b())
                    <a class="primary-btn" href="{{ route('products.new-b2b') }}">Ново</a>
                @else
                    <a class="primary-btn" href="{{ route('categories.show', 'sezonni-predlojeniq') }}">Сезонни предложения</a>
                @endif
            </div>
            @if($blackFridayBtn)
                <div class="black-friday">
                    <a class="primary-btn" href="{{ url('/', $blackFridayBtn->url) }}"><span>Black </span> <span class="black">FRIDAY</span></a>
                </div>
            @endif
            <div class="contacts-mobile d-flex d-lg-none">
                <div class="contacts">
                    <p>Свържете се с нас:</p>
                    @if(!isB2b())
                    <div>
                        @if(array_key_exists('call', $phones) && $phones['call'])
                        <a class="mr" href="tel:{{ $phones['call'] }}"> <svg xmlns="http://www.w3.org/2000/svg" width="15.116" height="15.088" viewBox="0 0 15.116 15.088">
                                <path id="Path_119" data-name="Path 119" d="M11.725,14.589a6.266,6.266,0,0,1-2.146-.456,16.1,16.1,0,0,1-5.415-3.708A16.114,16.114,0,0,1,.455,5.009c-.606-1.607-.607-2.926,0-3.53C.539,1.393.627,1.3.718,1.2a2.858,2.858,0,0,1,2-1.2A2.392,2.392,0,0,1,4.4,1.08c1.667,2.074.916,2.813.046,3.669L4.293,4.9c-.142.142-.411.8,2.09,3.3A13.871,13.871,0,0,0,8.453,9.98c.35.228.977.572,1.234.315l.155-.156c.856-.868,1.595-1.617,3.667.049a2.391,2.391,0,0,1,1.079,1.685,2.843,2.843,0,0,1-1.2,2c-.1.091-.189.18-.276.266A1.911,1.911,0,0,1,11.725,14.589ZM2.658.491c-.586,0-1.116.557-1.584,1.051-.094.1-.185.2-.275.285-.45.449-.4,1.631.116,3.01a15.62,15.62,0,0,0,3.6,5.242,15.609,15.609,0,0,0,5.241,3.6c1.379.521,2.56.565,3.009.116.09-.09.186-.181.285-.275.5-.479,1.076-1.022,1.051-1.624a1.984,1.984,0,0,0-.9-1.322c-1.727-1.389-2.21-.9-3.01-.086l-.157.158c-.383.383-1,.3-1.848-.25A14.328,14.328,0,0,1,6.037,8.55c-2.076-2.076-2.74-3.346-2.09-4L4.1,4.4c.814-.8,1.305-1.284-.084-3.012A1.99,1.99,0,0,0,2.7.491Z" transform="translate(0.278 0.25)" fill="#fff" stroke="var(--primary)" stroke-width="0.5" />
                            </svg>
                            {{ $phones['call'] }}</a>
                        @endif
                        <a href="tel:{{ $phones['gsm'] }}"> <svg xmlns="http://www.w3.org/2000/svg" width="15.116" height="15.088" viewBox="0 0 15.116 15.088">
                                <path id="Path_119" data-name="Path 119" d="M11.725,14.589a6.266,6.266,0,0,1-2.146-.456,16.1,16.1,0,0,1-5.415-3.708A16.114,16.114,0,0,1,.455,5.009c-.606-1.607-.607-2.926,0-3.53C.539,1.393.627,1.3.718,1.2a2.858,2.858,0,0,1,2-1.2A2.392,2.392,0,0,1,4.4,1.08c1.667,2.074.916,2.813.046,3.669L4.293,4.9c-.142.142-.411.8,2.09,3.3A13.871,13.871,0,0,0,8.453,9.98c.35.228.977.572,1.234.315l.155-.156c.856-.868,1.595-1.617,3.667.049a2.391,2.391,0,0,1,1.079,1.685,2.843,2.843,0,0,1-1.2,2c-.1.091-.189.18-.276.266A1.911,1.911,0,0,1,11.725,14.589ZM2.658.491c-.586,0-1.116.557-1.584,1.051-.094.1-.185.2-.275.285-.45.449-.4,1.631.116,3.01a15.62,15.62,0,0,0,3.6,5.242,15.609,15.609,0,0,0,5.241,3.6c1.379.521,2.56.565,3.009.116.09-.09.186-.181.285-.275.5-.479,1.076-1.022,1.051-1.624a1.984,1.984,0,0,0-.9-1.322c-1.727-1.389-2.21-.9-3.01-.086l-.157.158c-.383.383-1,.3-1.848-.25A14.328,14.328,0,0,1,6.037,8.55c-2.076-2.076-2.74-3.346-2.09-4L4.1,4.4c.814-.8,1.305-1.284-.084-3.012A1.99,1.99,0,0,0,2.7.491Z" transform="translate(0.278 0.25)" fill="#fff" stroke="var(--primary)" stroke-width="0.5" />
                            </svg>
                            {{ $phones['gsm'] }} </a>
                    </div>
                    @else
                        @if(array_key_exists('call', $phones) && $phones['call'])
                            <div class="d-flex align-items-center justify-content-center mb-3">
                                <a class="mr d-flex align-items-center" href="tel:0882026683">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12.116" height="12.088" viewBox="0 0 15.116 15.088">
                                        <path id="Path_119" data-name="Path 119" d="M11.725,14.589a6.266,6.266,0,0,1-2.146-.456,16.1,16.1,0,0,1-5.415-3.708A16.114,16.114,0,0,1,.455,5.009c-.606-1.607-.607-2.926,0-3.53C.539,1.393.627,1.3.718,1.2a2.858,2.858,0,0,1,2-1.2A2.392,2.392,0,0,1,4.4,1.08c1.667,2.074.916,2.813.046,3.669L4.293,4.9c-.121.121-.335.619,1.368,2.55.046.057.354.385.722.753A13.871,13.871,0,0,0,8.453,9.98c.35.228.977.572,1.234.315l.155-.156c.856-.868,1.595-1.617,3.667.049a2.391,2.391,0,0,1,1.079,1.685,2.843,2.843,0,0,1-1.2,2c-.1.091-.189.18-.276.266A1.911,1.911,0,0,1,11.725,14.589ZM2.658.491c-.586,0-1.116.557-1.584,1.051-.094.1-.185.2-.275.285-.45.449-.4,1.631.116,3.01a15.62,15.62,0,0,0,3.6,5.242,15.609,15.609,0,0,0,5.241,3.6c1.379.521,2.56.565,3.009.116.09-.09.186-.181.285-.275.5-.479,1.076-1.022,1.051-1.624a1.984,1.984,0,0,0-.9-1.322c-1.727-1.389-2.21-.9-3.01-.086l-.157.158c-.383.383-1,.3-1.848-.25A14.328,14.328,0,0,1,6.037,8.55c-2.076-2.076-2.74-3.346-2.09-4L4.1,4.4c.814-.8,1.305-1.284-.084-3.012A1.99,1.99,0,0,0,2.7.491Z" transform="translate(0.278 0.25)" fill="#fff" stroke="#fff" stroke-width="0.5" />
                                    </svg>
                                    0882026683 - <span class="ml-2 d-inline-block"> Склад София</span>
                                </a>
                            </div>
                        @endif
                        <div class="d-flex align-items-center justify-content-center">
                            <a class="d-flex align-items-center" href="tel:0886105090">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12.116" height="12.088" viewBox="0 0 15.116 15.088">
                                    <path id="Path_119" data-name="Path 119" d="M11.725,14.589a6.266,6.266,0,0,1-2.146-.456,16.1,16.1,0,0,1-5.415-3.708A16.114,16.114,0,0,1,.455,5.009c-.606-1.607-.607-2.926,0-3.53C.539,1.393.627,1.3.718,1.2a2.858,2.858,0,0,1,2-1.2A2.392,2.392,0,0,1,4.4,1.08c1.667,2.074.916,2.813.046,3.669L4.293,4.9c-.121.121-.335.619,1.368,2.55.046.057.354.385.722.753A13.871,13.871,0,0,0,8.453,9.98c.35.228.977.572,1.234.315l.155-.156c.856-.868,1.595-1.617,3.667.049a2.391,2.391,0,0,1,1.079,1.685,2.843,2.843,0,0,1-1.2,2c-.1.091-.189.18-.276.266A1.911,1.911,0,0,1,11.725,14.589ZM2.658.491c-.586,0-1.116.557-1.584,1.051-.094.1-.185.2-.275.285-.45.449-.4,1.631.116,3.01a15.62,15.62,0,0,0,3.6,5.242,15.609,15.609,0,0,0,5.241,3.6c1.379.521,2.56.565,3.009.116.09-.09.186-.181.285-.275.5-.479,1.076-1.022,1.051-1.624a1.984,1.984,0,0,0-.9-1.322c-1.727-1.389-2.21-.9-3.01-.086l-.157.158c-.383.383-1,.3-1.848-.25A14.328,14.328,0,0,1,6.037,8.55c-2.076-2.076-2.74-3.346-2.09-4L4.1,4.4c.814-.8,1.305-1.284-.084-3.012A1.99,1.99,0,0,0,2.7.491Z" transform="translate(0.278 0.25)" fill="#fff" stroke="#fff" stroke-width="0.5" />
                                </svg>
                                0886105090 - <span class="ml-2 d-inline-block">Склад Димитровград</span>
                            </a>
                        </div>
                    @endif

                </div>
                <div class="social-m">
                    <a href="{{ $social['facebook'] }}" rel="noreferrer" target="_blank"><svg xmlns="http://www.w3.org/2000/svg" width="14.768" height="27.314" viewBox="0 0 14.768 27.314">
                            <path id="Path_120" data-name="Path 120" d="M36.288.006,32.746,0C28.767,0,26.2,2.638,26.2,6.722v3.1H22.634a.557.557,0,0,0-.557.557v4.491a.557.557,0,0,0,.557.557H26.2V26.757a.557.557,0,0,0,.557.557H31.4a.557.557,0,0,0,.557-.557V15.426H36.12a.557.557,0,0,0,.557-.557l0-4.491a.557.557,0,0,0-.557-.557H31.956V7.194c0-1.263.3-1.9,1.946-1.9h2.386a.557.557,0,0,0,.557-.557V.563A.557.557,0,0,0,36.288.006Z" transform="translate(-22.077)" fill="#fff" />
                        </svg>
                    </a>
                    <a href="{{ $social['facebook'] }}" rel="noreferrer" target="_blank"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="27.314" height="27.314" viewBox="0 0 27.314 27.314">
                            <defs>
                                <clipPath id="clip-path">
                                    <rect width="27.314" height="27.314" fill="none" />
                                </clipPath>
                            </defs>
                            <g id="instagram" clip-path="url(#clip-path)">
                                <g id="instagram-2" data-name="instagram" transform="translate(0)">
                                    <g id="Group_167" data-name="Group 167" transform="translate(0)">
                                        <g id="Group_166" data-name="Group 166">
                                            <path id="Path_122" data-name="Path 122" d="M18.779,0H8.536A8.537,8.537,0,0,0,0,8.536V18.779a8.537,8.537,0,0,0,8.536,8.536H18.779a8.537,8.537,0,0,0,8.536-8.536V8.536A8.537,8.537,0,0,0,18.779,0Zm5.975,18.779a5.982,5.982,0,0,1-5.975,5.975H8.536a5.982,5.982,0,0,1-5.975-5.975V8.536A5.982,5.982,0,0,1,8.536,2.561H18.779a5.982,5.982,0,0,1,5.975,5.975Z" fill="#fff" />
                                        </g>
                                    </g>
                                    <g id="Group_169" data-name="Group 169" transform="translate(6.829 6.829)">
                                        <g id="Group_168" data-name="Group 168">
                                            <path id="Path_123" data-name="Path 123" d="M134.829,128a6.829,6.829,0,1,0,6.829,6.829A6.829,6.829,0,0,0,134.829,128Zm0,11.1a4.268,4.268,0,1,1,4.268-4.268A4.274,4.274,0,0,1,134.829,139.1Z" transform="translate(-128 -128)" fill="#fff" />
                                        </g>
                                    </g>
                                    <g id="Group_171" data-name="Group 171" transform="translate(20.088 5.407)">
                                        <g id="Group_170" data-name="Group 170">
                                            <ellipse id="Ellipse_2" data-name="Ellipse 2" cx="0.91" cy="0.91" rx="0.91" ry="0.91" fill="#fff" />
                                        </g>
                                    </g>
                                </g>
                            </g>
                        </svg></a>
                    <a href="{{ $social['twitter'] }}" rel="noreferrer target="_blank"><svg id="twitter" xmlns="http://www.w3.org/2000/svg" width="29.764" height="24.183" viewBox="0 0 29.764 24.183">
                            <g id="Group_165" data-name="Group 165" transform="translate(0)">
                                <path id="Path_121" data-name="Path 121" d="M29.764,50.863a12.722,12.722,0,0,1-3.516.964,6.068,6.068,0,0,0,2.684-3.373,12.2,12.2,0,0,1-3.869,1.477A6.1,6.1,0,0,0,14.508,54.1,6.283,6.283,0,0,0,14.65,55.5,17.272,17.272,0,0,1,2.072,49.112a6.1,6.1,0,0,0,1.875,8.155,6.026,6.026,0,0,1-2.757-.752v.067a6.13,6.13,0,0,0,4.889,6,6.09,6.09,0,0,1-1.6.2,5.4,5.4,0,0,1-1.155-.1,6.16,6.16,0,0,0,5.7,4.251,12.261,12.261,0,0,1-7.566,2.6A11.427,11.427,0,0,1,0,69.445a17.178,17.178,0,0,0,9.361,2.738c11.229,0,17.367-9.3,17.367-17.364,0-.27-.009-.53-.022-.789A12.173,12.173,0,0,0,29.764,50.863Z" transform="translate(0 -48)" fill="#fff" />
                            </g>
                        </svg></a>
                </div>

                <!-- guest -->
                @guest
                <div class="login-con">
                    <a href="{{ route('login') }}" class="login">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16.813" height="16.813" viewBox="0 0 16.813 16.813">
                            <path id="Path_33" data-name="Path 33" d="M14.351,10.869a8.374,8.374,0,0,0-3.194-2,4.86,4.86,0,1,0-5.5,0A8.42,8.42,0,0,0,0,16.813H1.313a7.093,7.093,0,0,1,14.186,0h1.314A8.352,8.352,0,0,0,14.351,10.869ZM8.406,8.406A3.546,3.546,0,1,1,11.953,4.86,3.55,3.55,0,0,1,8.406,8.406Z" fill="var(--primary)"/>
                        </svg>
                        <p> Профил <br>
                            <span>
                                Вход или създай
                            </span>
                        </p>
                    </a>
                </div>
                @endguest

                <!-- loggedin -->
                @auth
                <div class="loggedin-con">
                    <a href="javascript:;" class="loggedin">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16.813" height="16.813" viewBox="0 0 16.813 16.813">
                            <path id="Path_33" data-name="Path 33" d="M14.351,10.869a8.374,8.374,0,0,0-3.194-2,4.86,4.86,0,1,0-5.5,0A8.42,8.42,0,0,0,0,16.813H1.313a7.093,7.093,0,0,1,14.186,0h1.314A8.352,8.352,0,0,0,14.351,10.869ZM8.406,8.406A3.546,3.546,0,1,1,11.953,4.86,3.55,3.55,0,0,1,8.406,8.406Z" fill="var(--primary)" />
                        </svg>
                        <div class="name">
                            <p>{{ Auth::user()->getFullName() }}</p>
                            <i class="arrow down"></i>
                        </div>
                    </a>
                    <div class="account-dropdown">
                        <a href="{{ route('login') }}"> <i> <svg xmlns="http://www.w3.org/2000/svg" width="16.813" height="16.813" viewBox="0 0 16.813 16.813">
                                    <path id="Path_33" data-name="Path 33" d="M14.351,10.869a8.374,8.374,0,0,0-3.194-2,4.86,4.86,0,1,0-5.5,0A8.42,8.42,0,0,0,0,16.813H1.313a7.093,7.093,0,0,1,14.186,0h1.314A8.352,8.352,0,0,0,14.351,10.869ZM8.406,8.406A3.546,3.546,0,1,1,11.953,4.86,3.55,3.55,0,0,1,8.406,8.406Z" fill="var(--primary)" />
                                </svg> </i>
                            Профил</a>
                        <a href="{{ route('favorite') }}"><i>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20.593" height="18.332" viewBox="0 0 20.593 18.332">
                                    <g id="like_4_" data-name="like (4)" transform="translate(0.65 -29.35)">
                                        <g id="Group_240" data-name="Group 240" transform="translate(0 30)">
                                            <path id="Path_166" data-name="Path 166" d="M14.168,30a4.568,4.568,0,0,0-2.853.986,6.5,6.5,0,0,0-1.669,2.007,6.5,6.5,0,0,0-1.669-2.007A4.568,4.568,0,0,0,5.125,30,5.237,5.237,0,0,0,0,35.558c0,3.423,2.749,5.766,6.909,9.312.707.6,1.507,1.285,2.34,2.013a.6.6,0,0,0,.794,0c.833-.728,1.633-1.411,2.34-2.013,4.16-3.545,6.909-5.888,6.909-9.311A5.237,5.237,0,0,0,14.168,30Z" transform="translate(0 -30)" fill="none" stroke="var(--primary)" stroke-width="1.3" />
                                        </g>
                                    </g>
                                </svg>
                            </i>Любими продукти</a>
                        <a href="" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i><svg xmlns="http://www.w3.org/2000/svg" width="19.325" height="19.325" viewBox="0 0 19.325 19.325">
                                    <g id="Group_244" data-name="Group 244" transform="translate(0.15 0.15)">
                                        <g id="Group_243" data-name="Group 243">
                                            <path id="Path_167" data-name="Path 167" d="M12.287,14.269h-.793a.4.4,0,0,0-.4.4V17.44H1.585V1.585H11.1V4.36a.4.4,0,0,0,.4.4h.793a.4.4,0,0,0,.4-.4V1.585A1.586,1.586,0,0,0,11.1,0H1.585A1.585,1.585,0,0,0,0,1.585V17.44a1.585,1.585,0,0,0,1.585,1.585H11.1a1.585,1.585,0,0,0,1.585-1.585V14.665A.4.4,0,0,0,12.287,14.269Z" fill="var(--primary)" stroke="#fff" stroke-width="0.3" />
                                            <path id="Path_168" data-name="Path 168" d="M142.141,132.458l-4.756-4.36a.4.4,0,0,0-.664.292v.793a.4.4,0,0,0,.131.295l2.755,2.48H128.4a.4.4,0,0,0-.4.4v.793a.4.4,0,0,0,.4.4h11.21l-2.755,2.48a.4.4,0,0,0-.131.295v.793a.4.4,0,0,0,.237.363.391.391,0,0,0,.159.034.4.4,0,0,0,.268-.1l4.756-4.36a.4.4,0,0,0,0-.585Z" transform="translate(-123.244 -123.237)" fill="var(--primary)" stroke="#fff" stroke-width="0.3" />
                                        </g>
                                    </g>
                                </svg>
                            </i>Изход</a>
                    </div>
                </div>
                @endauth

            </div>
        </div>
    </nav>
    <div class="search-mobile">
        <search class="d-flex d-lg-none" search="{{ $search }}" currency="{{ Cookie::get('currency', 'BGN') }}" currency_symbol="{!! getCurrencySymbol(Cookie::get('currency', 'BGN')) !!}"></search>
    </div>
</header>

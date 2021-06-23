<!-- Header css -->
<link rel="stylesheet" href="{{ asset('css/header.css') }}">

<header id="header">
    <div class="top-line d-none d-lg-flex">
        <div class="container">
            <div class="social-m">
                <a href="{{ $social['facebook'] }}" target="_blank">
                    <svg id="facebook-logo" xmlns="http://www.w3.org/2000/svg" width="10.327" height="19.101" viewBox="0 0 10.327 19.101">
                        <path id="Path_120" data-name="Path 120" d="M32.015,0,29.538,0a4.35,4.35,0,0,0-4.581,4.7V6.868h-2.49a.39.39,0,0,0-.389.39V10.4a.389.389,0,0,0,.389.389h2.49v7.924a.389.389,0,0,0,.389.389H28.6a.389.389,0,0,0,.389-.389V10.787H31.9a.389.389,0,0,0,.389-.389V7.258a.39.39,0,0,0-.39-.39H28.985V5.031c0-.883.21-1.331,1.361-1.331h1.669a.389.389,0,0,0,.389-.389V.393A.39.39,0,0,0,32.015,0Z" transform="translate(-22.077)" fill="#fff" />
                    </svg>
                    </i></a>
                <a href="{{ $social['facebook'] }}" target="_blank"><svg id="instagram" xmlns="http://www.w3.org/2000/svg" width="19.101" height="19.101" viewBox="0 0 19.101 19.101">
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
                <a href="{{ $social['twitter'] }}" target="_blank"><svg id="twitter" xmlns="http://www.w3.org/2000/svg" width="20.814" height="16.911" viewBox="0 0 20.814 16.911">
                        <g id="Group_165" data-name="Group 165" transform="translate(0)">
                            <path id="Path_121" data-name="Path 121" d="M20.814,50a8.9,8.9,0,0,1-2.459.674,4.243,4.243,0,0,0,1.877-2.358,8.528,8.528,0,0,1-2.706,1.033,4.267,4.267,0,0,0-7.381,2.918,4.394,4.394,0,0,0,.1.973,12.078,12.078,0,0,1-8.8-4.463,4.268,4.268,0,0,0,1.311,5.7,4.214,4.214,0,0,1-1.928-.526V54a4.287,4.287,0,0,0,3.419,4.193,4.259,4.259,0,0,1-1.119.14,3.773,3.773,0,0,1-.808-.073,4.308,4.308,0,0,0,3.987,2.972,8.574,8.574,0,0,1-5.291,1.82A7.99,7.99,0,0,1,0,63a12.013,12.013,0,0,0,6.546,1.915A12.061,12.061,0,0,0,18.691,52.769c0-.189-.007-.371-.016-.552A8.513,8.513,0,0,0,20.814,50Z" transform="translate(0 -48)" fill="#fff" />
                        </g>
                    </svg></a>
            </div>
            <div class="contacts">
                <p>Свържете се с нас:</p>
                <a class="mr" href="tel:{{ $phones['call'] }}"><svg xmlns="http://www.w3.org/2000/svg" width="15.116" height="15.088" viewBox="0 0 15.116 15.088">
                        <path id="Path_119" data-name="Path 119" d="M11.725,14.589a6.266,6.266,0,0,1-2.146-.456,16.1,16.1,0,0,1-5.415-3.708A16.114,16.114,0,0,1,.455,5.009c-.606-1.607-.607-2.926,0-3.53C.539,1.393.627,1.3.718,1.2a2.858,2.858,0,0,1,2-1.2A2.392,2.392,0,0,1,4.4,1.08c1.667,2.074.916,2.813.046,3.669L4.293,4.9c-.121.121-.335.619,1.368,2.55.046.057.354.385.722.753A13.871,13.871,0,0,0,8.453,9.98c.35.228.977.572,1.234.315l.155-.156c.856-.868,1.595-1.617,3.667.049a2.391,2.391,0,0,1,1.079,1.685,2.843,2.843,0,0,1-1.2,2c-.1.091-.189.18-.276.266A1.911,1.911,0,0,1,11.725,14.589ZM2.658.491c-.586,0-1.116.557-1.584,1.051-.094.1-.185.2-.275.285-.45.449-.4,1.631.116,3.01a15.62,15.62,0,0,0,3.6,5.242,15.609,15.609,0,0,0,5.241,3.6c1.379.521,2.56.565,3.009.116.09-.09.186-.181.285-.275.5-.479,1.076-1.022,1.051-1.624a1.984,1.984,0,0,0-.9-1.322c-1.727-1.389-2.21-.9-3.01-.086l-.157.158c-.383.383-1,.3-1.848-.25A14.328,14.328,0,0,1,6.037,8.55c-2.076-2.076-2.74-3.346-2.09-4L4.1,4.4c.814-.8,1.305-1.284-.084-3.012A1.99,1.99,0,0,0,2.7.491Z" transform="translate(0.278 0.25)" fill="#fff" stroke="#fff" stroke-width="0.5" />
                    </svg>

                    {{ $phones['call'] }}</a>
                <a href="tel:{{ $phones['gsm'] }}"> <svg xmlns="http://www.w3.org/2000/svg" width="15.116" height="15.088" viewBox="0 0 15.116 15.088">
                        <path id="Path_119" data-name="Path 119" d="M11.725,14.589a6.266,6.266,0,0,1-2.146-.456,16.1,16.1,0,0,1-5.415-3.708A16.114,16.114,0,0,1,.455,5.009c-.606-1.607-.607-2.926,0-3.53C.539,1.393.627,1.3.718,1.2a2.858,2.858,0,0,1,2-1.2A2.392,2.392,0,0,1,4.4,1.08c1.667,2.074.916,2.813.046,3.669L4.293,4.9c-.121.121-.335.619,1.368,2.55.046.057.354.385.722.753A13.871,13.871,0,0,0,8.453,9.98c.35.228.977.572,1.234.315l.155-.156c.856-.868,1.595-1.617,3.667.049a2.391,2.391,0,0,1,1.079,1.685,2.843,2.843,0,0,1-1.2,2c-.1.091-.189.18-.276.266A1.911,1.911,0,0,1,11.725,14.589ZM2.658.491c-.586,0-1.116.557-1.584,1.051-.094.1-.185.2-.275.285-.45.449-.4,1.631.116,3.01a15.62,15.62,0,0,0,3.6,5.242,15.609,15.609,0,0,0,5.241,3.6c1.379.521,2.56.565,3.009.116.09-.09.186-.181.285-.275.5-.479,1.076-1.022,1.051-1.624a1.984,1.984,0,0,0-.9-1.322c-1.727-1.389-2.21-.9-3.01-.086l-.157.158c-.383.383-1,.3-1.848-.25A14.328,14.328,0,0,1,6.037,8.55c-2.076-2.076-2.74-3.346-2.09-4L4.1,4.4c.814-.8,1.305-1.284-.084-3.012A1.99,1.99,0,0,0,2.7.491Z" transform="translate(0.278 0.25)" fill="#fff" stroke="#fff" stroke-width="0.5" />
                    </svg>

                    {{ $phones['gsm'] }} </a>
            </div>
        </div>
    </div>
    <div class="main-line">
        <div class="container-fluid wrapper">
            <div class="image-container">
                <a href="/">
                    <img class="d-none d-lg-flex" src="{{ asset('images/maxauto.png') }}" alt="">
                    <img class="d-block d-lg-none" style="height: 2.5rem" src="{{ asset('images/logo-mobile.png') }}" alt="">
                </a>
            </div>
            <search class="d-none d-lg-block"></search>
            <div class="basket-login">
                <div class="login-con d-none d-lg-flex">

                    <!-- guest -->
                    <!-- <a href="javascript:;" class="login">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16.813" height="16.813" viewBox="0 0 16.813 16.813">
                            <path id="Path_33" data-name="Path 33" d="M14.351,10.869a8.374,8.374,0,0,0-3.194-2,4.86,4.86,0,1,0-5.5,0A8.42,8.42,0,0,0,0,16.813H1.313a7.093,7.093,0,0,1,14.186,0h1.314A8.352,8.352,0,0,0,14.351,10.869ZM8.406,8.406A3.546,3.546,0,1,1,11.953,4.86,3.55,3.55,0,0,1,8.406,8.406Z" fill="#c50026"/>
                        </svg>
                        <p> Профил <br>
                            <span>
                                Вход или създай
                            </span>
                        </p>
                    </a> -->

                    <!-- loggedin -->
                    <a href="javascript:;" class="loggedin">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16.813" height="16.813" viewBox="0 0 16.813 16.813">
                            <path id="Path_33" data-name="Path 33" d="M14.351,10.869a8.374,8.374,0,0,0-3.194-2,4.86,4.86,0,1,0-5.5,0A8.42,8.42,0,0,0,0,16.813H1.313a7.093,7.093,0,0,1,14.186,0h1.314A8.352,8.352,0,0,0,14.351,10.869ZM8.406,8.406A3.546,3.546,0,1,1,11.953,4.86,3.55,3.55,0,0,1,8.406,8.406Z" fill="#c50026" />
                        </svg>
                        <div class="name">
                            <p>Светлозар Манолов</p>
                            <i class="arrow down"></i>
                        </div>
                    </a>

                    <div class="account-dropdown">
                        <a href=""> <i> <svg xmlns="http://www.w3.org/2000/svg" width="16.813" height="16.813" viewBox="0 0 16.813 16.813">
                                    <path id="Path_33" data-name="Path 33" d="M14.351,10.869a8.374,8.374,0,0,0-3.194-2,4.86,4.86,0,1,0-5.5,0A8.42,8.42,0,0,0,0,16.813H1.313a7.093,7.093,0,0,1,14.186,0h1.314A8.352,8.352,0,0,0,14.351,10.869ZM8.406,8.406A3.546,3.546,0,1,1,11.953,4.86,3.55,3.55,0,0,1,8.406,8.406Z" fill="#c50026" />
                                </svg> </i>
                            Профил</a>
                        <a href=""><i>
                                <svg id="sedan" xmlns="http://www.w3.org/2000/svg" width="29.933" height="14.966" viewBox="0 0 29.933 14.966">
                                    <g id="Group_15" data-name="Group 15" transform="translate(2.494 8.73)">
                                        <g id="Group_14" data-name="Group 14">
                                            <path id="Path_2" data-name="Path 2" d="M45.785,277.333a3.118,3.118,0,1,0,3.118,3.118A3.122,3.122,0,0,0,45.785,277.333Zm0,4.989a1.871,1.871,0,1,1,1.871-1.871A1.873,1.873,0,0,1,45.785,282.322Z" transform="translate(-42.667 -277.333)" fill="#c50026" />
                                        </g>
                                    </g>
                                    <g id="Group_17" data-name="Group 17" transform="translate(21.202 8.73)">
                                        <g id="Group_16" data-name="Group 16">
                                            <path id="Path_3" data-name="Path 3" d="M365.785,277.333a3.118,3.118,0,1,0,3.118,3.118A3.122,3.122,0,0,0,365.785,277.333Zm0,4.989a1.871,1.871,0,1,1,1.871-1.871A1.873,1.873,0,0,1,365.785,282.322Z" transform="translate(-362.667 -277.333)" fill="#c50026" />
                                        </g>
                                    </g>
                                    <g id="Group_19" data-name="Group 19" transform="translate(0 0)">
                                        <g id="Group_18" data-name="Group 18">
                                            <path id="Path_4" data-name="Path 4" d="M26.191,132.989H25.136a1.708,1.708,0,0,1-1.065-.374l-4.914-3.931A3.135,3.135,0,0,0,17.209,128H8.194A3.112,3.112,0,0,0,5.6,129.388l-1.061,1.594a1.707,1.707,0,0,1-1.421.76A3.122,3.122,0,0,0,0,134.86v2.494a3.122,3.122,0,0,0,3.118,3.118.624.624,0,1,0,0-1.247,1.873,1.873,0,0,1-1.871-1.871V134.86a1.873,1.873,0,0,1,1.871-1.871,2.948,2.948,0,0,0,2.458-1.316l1.061-1.593a1.869,1.869,0,0,1,1.556-.833h9.015a1.882,1.882,0,0,1,1.17.41l4.914,3.93a2.957,2.957,0,0,0,1.845.649h1.054c1.83,0,2.494,1.865,2.494,3.118a1.811,1.811,0,0,1-1.871,1.871.624.624,0,1,0,0,1.247,3.05,3.05,0,0,0,3.118-3.118C29.933,135.237,28.622,132.989,26.191,132.989Z" transform="translate(0 -128)" fill="#c50026" />
                                        </g>
                                    </g>
                                    <g id="Group_21" data-name="Group 21" transform="translate(7.483 11.225)">
                                        <g id="Group_20" data-name="Group 20">
                                            <path id="Path_5" data-name="Path 5" d="M142.343,320H128.624a.624.624,0,1,0,0,1.247h13.719a.624.624,0,1,0,0-1.247Z" transform="translate(-128 -320)" fill="#c50026" />
                                        </g>
                                    </g>
                                    <g id="Group_23" data-name="Group 23" transform="translate(13.719 2.494)">
                                        <g id="Group_22" data-name="Group 22">
                                            <path id="Path_6" data-name="Path 6" d="M241.526,173.16h-5.612V171.29a.624.624,0,1,0-1.247,0v2.494a.624.624,0,0,0,.624.624h6.236a.624.624,0,1,0,0-1.247Z" transform="translate(-234.666 -170.666)" fill="#c50026" />
                                        </g>
                                    </g>
                                    <g id="Group_25" data-name="Group 25" transform="translate(6.236 2.495)">
                                        <g id="Group_24" data-name="Group 24">
                                            <path id="Path_7" data-name="Path 7" d="M112.281,173.165H108.3l.8-1.591a.624.624,0,1,0-1.116-.557l-1.247,2.494a.623.623,0,0,0,.558.9h4.989a.624.624,0,0,0,0-1.247Z" transform="translate(-106.668 -170.671)" fill="#c50026" />
                                        </g>
                                    </g>
                                    <g id="Group_27" data-name="Group 27" transform="translate(14.966 7.483)">
                                        <g id="Group_26" data-name="Group 26">
                                            <path id="Path_8" data-name="Path 8" d="M257.871,256h-1.247a.624.624,0,1,0,0,1.247h1.247a.624.624,0,0,0,0-1.247Z" transform="translate(-256 -256)" fill="#c50026" />
                                        </g>
                                    </g>
                                </svg></i> Превозни средства</a>
                        <a href=""><i>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20.593" height="18.332" viewBox="0 0 20.593 18.332">
                                    <g id="like_4_" data-name="like (4)" transform="translate(0.65 -29.35)">
                                        <g id="Group_240" data-name="Group 240" transform="translate(0 30)">
                                            <path id="Path_166" data-name="Path 166" d="M14.168,30a4.568,4.568,0,0,0-2.853.986,6.5,6.5,0,0,0-1.669,2.007,6.5,6.5,0,0,0-1.669-2.007A4.568,4.568,0,0,0,5.125,30,5.237,5.237,0,0,0,0,35.558c0,3.423,2.749,5.766,6.909,9.312.707.6,1.507,1.285,2.34,2.013a.6.6,0,0,0,.794,0c.833-.728,1.633-1.411,2.34-2.013,4.16-3.545,6.909-5.888,6.909-9.311A5.237,5.237,0,0,0,14.168,30Z" transform="translate(0 -30)" fill="none" stroke="#c50026" stroke-width="1.3" />
                                        </g>
                                    </g>
                                </svg>
                            </i>Любими продукти</a>
                        <a href=""><i><svg xmlns="http://www.w3.org/2000/svg" width="19.325" height="19.325" viewBox="0 0 19.325 19.325">
                                    <g id="Group_244" data-name="Group 244" transform="translate(0.15 0.15)">
                                        <g id="Group_243" data-name="Group 243">
                                            <path id="Path_167" data-name="Path 167" d="M12.287,14.269h-.793a.4.4,0,0,0-.4.4V17.44H1.585V1.585H11.1V4.36a.4.4,0,0,0,.4.4h.793a.4.4,0,0,0,.4-.4V1.585A1.586,1.586,0,0,0,11.1,0H1.585A1.585,1.585,0,0,0,0,1.585V17.44a1.585,1.585,0,0,0,1.585,1.585H11.1a1.585,1.585,0,0,0,1.585-1.585V14.665A.4.4,0,0,0,12.287,14.269Z" fill="#c50026" stroke="#fff" stroke-width="0.3" />
                                            <path id="Path_168" data-name="Path 168" d="M142.141,132.458l-4.756-4.36a.4.4,0,0,0-.664.292v.793a.4.4,0,0,0,.131.295l2.755,2.48H128.4a.4.4,0,0,0-.4.4v.793a.4.4,0,0,0,.4.4h11.21l-2.755,2.48a.4.4,0,0,0-.131.295v.793a.4.4,0,0,0,.237.363.391.391,0,0,0,.159.034.4.4,0,0,0,.268-.1l4.756-4.36a.4.4,0,0,0,0-.585Z" transform="translate(-123.244 -123.237)" fill="#c50026" stroke="#fff" stroke-width="0.3" />
                                        </g>
                                    </g>
                                </svg>
                            </i>Изход</a>
                    </div>
                </div>
                <div class="basket-button-con">
                    <a href="javascript:;">
                        <span class="cart-label">3</span>
                        <i class="basket-btn d-none d-lg-flex"><svg id="cart" xmlns="http://www.w3.org/2000/svg" width="29.654" height="28.513" viewBox="0 0 29.654 28.513">
                                <g id="Group_80" data-name="Group 80" transform="translate(0 0)">
                                    <g id="Group_79" data-name="Group 79" transform="translate(0 0)">
                                        <path id="Path_34" data-name="Path 34" d="M29.466,13.589a.855.855,0,0,0-.668-.321H6.032L5.4,10.509a.855.855,0,0,0-.833-.663H.855a.855.855,0,0,0,0,1.711H3.882L8.2,30.283a.855.855,0,0,0,.833.663H26.175a.855.855,0,1,0,0-1.711H9.717l-.658-2.851H26.232a.855.855,0,0,0,.835-.668l2.566-11.405A.855.855,0,0,0,29.466,13.589ZM25.548,24.673H8.664L6.427,14.978h21.3Z" transform="translate(0 -9.846)" fill="#c50026" />
                                    </g>
                                </g>
                                <g id="Group_82" data-name="Group 82" transform="translate(9.409 22.24)">
                                    <g id="Group_81" data-name="Group 81">
                                        <path id="Path_35" data-name="Path 35" d="M165.6,393.846a3.136,3.136,0,1,0,3.136,3.136A3.14,3.14,0,0,0,165.6,393.846Zm0,4.562a1.426,1.426,0,1,1,1.426-1.426A1.427,1.427,0,0,1,165.6,398.408Z" transform="translate(-162.461 -393.846)" fill="#c50026" />
                                    </g>
                                </g>
                                <g id="Group_84" data-name="Group 84" transform="translate(19.674 22.24)">
                                    <g id="Group_83" data-name="Group 83">
                                        <path id="Path_36" data-name="Path 36" d="M342.828,393.846a3.136,3.136,0,1,0,3.136,3.136A3.14,3.14,0,0,0,342.828,393.846Zm0,4.562a1.426,1.426,0,1,1,1.426-1.426A1.427,1.427,0,0,1,342.828,398.408Z" transform="translate(-339.692 -393.846)" fill="#c50026" />
                                    </g>
                                </g>
                            </svg></i>

                        <i class="basket-btn-m d-block d-lg-none"><svg id="cart" xmlns="http://www.w3.org/2000/svg" width="23.451" height="22.549" viewBox="0 0 23.451 22.549">
                                <g id="Group_80" data-name="Group 80" transform="translate(0 0)">
                                    <g id="Group_79" data-name="Group 79" transform="translate(0 0)">
                                        <path id="Path_34" data-name="Path 34" d="M23.3,12.806a.677.677,0,0,0-.528-.254h-18l-.5-2.182a.677.677,0,0,0-.659-.524H.676a.676.676,0,0,0,0,1.353H3.07L6.487,26.008a.676.676,0,0,0,.659.524H20.7a.676.676,0,1,0,0-1.353H7.685l-.52-2.255H20.746a.676.676,0,0,0,.66-.528l2.029-9.02A.676.676,0,0,0,23.3,12.806Zm-3.1,8.766H6.852L5.083,13.9H21.929Z" transform="translate(0 -9.846)" fill="#fff" />
                                    </g>
                                </g>
                                <g id="Group_82" data-name="Group 82" transform="translate(7.441 17.589)">
                                    <g id="Group_81" data-name="Group 81">
                                        <path id="Path_35" data-name="Path 35" d="M164.941,393.846a2.48,2.48,0,1,0,2.48,2.48A2.483,2.483,0,0,0,164.941,393.846Zm0,3.608a1.128,1.128,0,1,1,1.127-1.128A1.129,1.129,0,0,1,164.941,397.454Z" transform="translate(-162.461 -393.846)" fill="#fff" />
                                    </g>
                                </g>
                                <g id="Group_84" data-name="Group 84" transform="translate(15.559 17.589)">
                                    <g id="Group_83" data-name="Group 83">
                                        <path id="Path_36" data-name="Path 36" d="M342.172,393.846a2.48,2.48,0,1,0,2.48,2.48A2.483,2.483,0,0,0,342.172,393.846Zm0,3.608a1.127,1.127,0,1,1,1.128-1.128A1.129,1.129,0,0,1,342.172,397.454Z" transform="translate(-339.692 -393.846)" fill="#fff" />
                                    </g>
                                </g>
                            </svg>
                        </i>
                    </a>
                    <span class="label"></span>
                </div>
                <div class="basket">
                    <div class="header-basket">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12.199" height="12.199" viewBox="0 0 12.199 12.199">
                            <g id="shopping-cart_2_" data-name="shopping-cart (2)" transform="translate(0 12)">
                                <g id="shopping-cart">
                                    <path id="Path_38" data-name="Path 38" d="M3.66,9.76a1.22,1.22,0,1,0,1.22,1.22A1.224,1.224,0,0,0,3.66,9.76ZM0,0V1.22H1.22l2.2,4.636L2.562,7.32a2.167,2.167,0,0,0-.122.61A1.224,1.224,0,0,0,3.66,9.15h7.32V7.93H3.9a.131.131,0,0,1-.122-.122V7.747L4.331,6.71H8.845A1.112,1.112,0,0,0,9.882,6.1l2.2-3.965a.336.336,0,0,0,.122-.3.576.576,0,0,0-.61-.61H2.562L2.013,0ZM9.76,9.76a1.22,1.22,0,1,0,1.22,1.22A1.224,1.224,0,0,0,9.76,9.76Z" transform="translate(0 -12)" fill="#c50026" />
                                </g>
                            </g>
                        </svg>
                        <h3>Моята количка</h3>(<p><span>2 </span> Продукта)</p>
                        <i class="close d-block d-lg-none"></i>
                    </div>
                    <div class="items-container">
                        <div class="single-item">
                            <div class="image-container">
                                <img src="{{ asset('images/cart-image.png') }}" alt="">
                            </div>
                            <div class="details">
                                <p>Комплект Ветробрани за BMW x3 e83 5 врати (2003-2010) - 4 броя в комплект</p>
                                <div class="buttons">
                                    <div class="quantity">
                                        <a href=""><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                                                <g id="Group_252" data-name="Group 252" transform="translate(0 0.081)">
                                                    <g id="Group_251" data-name="Group 251">
                                                        <g id="Group_250" data-name="Group 250">
                                                            <g id="Ellipse_4" data-name="Ellipse 4" transform="translate(0 -0.081)" fill="none" stroke="#c30026" stroke-width="1">
                                                                <circle cx="10" cy="10" r="10" stroke="none" />
                                                                <circle cx="10" cy="10" r="9.5" fill="none" />
                                                            </g>
                                                            <rect id="Rectangle_11" data-name="Rectangle 11" width="1.306" height="8.708" transform="translate(5.646 10.653) rotate(-90)" fill="#c30026" />
                                                        </g>
                                                    </g>
                                                </g>
                                            </svg></a> <span>2</span> <a href=""><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                                                <g id="Group_253" data-name="Group 253" transform="translate(-164 -77.919)">
                                                    <g id="Ellipse_5" data-name="Ellipse 5" transform="translate(164 77.919)" fill="#fff" stroke="#c30026" stroke-width="1">
                                                        <circle cx="10" cy="10" r="10" stroke="none" />
                                                        <circle cx="10" cy="10" r="9.5" fill="none" />
                                                    </g>
                                                    <g id="Union_4" data-name="Union 4" transform="translate(5746.646 920)" fill="#fff">
                                                        <path d="M -5568.79150390625 -831.9282836914062 L -5572.146484375 -831.9282836914062 L -5572.6455078125 -831.9282836914062 L -5573.1455078125 -831.9282836914062 L -5576.50048828125 -831.9282836914062 L -5576.50048828125 -832.234130859375 L -5573.1455078125 -832.234130859375 L -5572.646484375 -832.234130859375 L -5572.146484375 -832.234130859375 L -5568.79150390625 -832.234130859375 L -5568.79150390625 -831.9282836914062 Z" stroke="none" />
                                                        <path d="M -5572.146484375 -828.080322265625 L -5573.1455078125 -828.080322265625 L -5573.1455078125 -831.4282836914062 L -5577.00048828125 -831.4282836914062 L -5577.00048828125 -832.734130859375 L -5573.1455078125 -832.734130859375 L -5573.1455078125 -836.0806884765625 L -5572.146484375 -836.0806884765625 L -5572.146484375 -832.734130859375 L -5568.29150390625 -832.734130859375 L -5568.29150390625 -831.4282836914062 L -5572.146484375 -831.4282836914062 L -5572.146484375 -828.080322265625 Z" stroke="none" fill="#c30026" />
                                                    </g>
                                                </g>
                                            </svg>

                                        </a>
                                    </div>
                                    <div class="delete-btn">
                                        <a href="javascript:;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15.19" height="22.484" viewBox="0 0 15.19 22.484">
                                                <g id="trash-can" transform="translate(-83.057)">
                                                    <path id="XMLID_1089_" d="M98.22,92.5l-.49-1.47a.725.725,0,0,0-.687-.5H84.262a.725.725,0,0,0-.687.5l-.49,1.47a.514.514,0,0,0,.488.677h14.16a.514.514,0,0,0,.488-.677Z" transform="translate(0 -86.555)" fill="#c50026" />
                                                    <path id="XMLID_835_" d="M102.568,194.351a1,1,0,0,0,.993.889h8.507a1,1,0,0,0,.993-.889l1.518-13.661H101.05Z" transform="translate(-17.203 -172.755)" fill="#c50026" />
                                                    <path id="XMLID_831_" d="M197.207,1.888a.571.571,0,0,1,.571-.571h1.941a.571.571,0,0,1,.571.571v.77h1.317v-.77A1.89,1.89,0,0,0,199.719,0h-1.941a1.89,1.89,0,0,0-1.888,1.888v.77h1.317Z" transform="translate(-107.878)" fill="#c50026" />
                                                </g>
                                            </svg>

                                        </a>
                                    </div>
                                </div>
                                <div class="price">
                                    <p>Цена: </p><span> 9.99</span>
                                </div>
                            </div>
                        </div>
                        <div class="single-item">
                            <div class="image-container">
                                <img src="{{ asset('images/cart-image.png') }}" alt="">
                            </div>
                            <div class="details">
                                <p>Комплект Ветробрани за BMW</p>
                                <div class="buttons">
                                    <div class="quantity">
                                        <a href=""><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                                                <g id="Group_252" data-name="Group 252" transform="translate(0 0.081)">
                                                    <g id="Group_251" data-name="Group 251">
                                                        <g id="Group_250" data-name="Group 250">
                                                            <g id="Ellipse_4" data-name="Ellipse 4" transform="translate(0 -0.081)" fill="none" stroke="#c30026" stroke-width="1">
                                                                <circle cx="10" cy="10" r="10" stroke="none" />
                                                                <circle cx="10" cy="10" r="9.5" fill="none" />
                                                            </g>
                                                            <rect id="Rectangle_11" data-name="Rectangle 11" width="1.306" height="8.708" transform="translate(5.646 10.653) rotate(-90)" fill="#c30026" />
                                                        </g>
                                                    </g>
                                                </g>
                                            </svg></a> <span>3</span> <a href=""><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                                                <g id="Group_253" data-name="Group 253" transform="translate(-164 -77.919)">
                                                    <g id="Ellipse_5" data-name="Ellipse 5" transform="translate(164 77.919)" fill="#fff" stroke="#c30026" stroke-width="1">
                                                        <circle cx="10" cy="10" r="10" stroke="none" />
                                                        <circle cx="10" cy="10" r="9.5" fill="none" />
                                                    </g>
                                                    <g id="Union_4" data-name="Union 4" transform="translate(5746.646 920)" fill="#fff">
                                                        <path d="M -5568.79150390625 -831.9282836914062 L -5572.146484375 -831.9282836914062 L -5572.6455078125 -831.9282836914062 L -5573.1455078125 -831.9282836914062 L -5576.50048828125 -831.9282836914062 L -5576.50048828125 -832.234130859375 L -5573.1455078125 -832.234130859375 L -5572.646484375 -832.234130859375 L -5572.146484375 -832.234130859375 L -5568.79150390625 -832.234130859375 L -5568.79150390625 -831.9282836914062 Z" stroke="none" />
                                                        <path d="M -5572.146484375 -828.080322265625 L -5573.1455078125 -828.080322265625 L -5573.1455078125 -831.4282836914062 L -5577.00048828125 -831.4282836914062 L -5577.00048828125 -832.734130859375 L -5573.1455078125 -832.734130859375 L -5573.1455078125 -836.0806884765625 L -5572.146484375 -836.0806884765625 L -5572.146484375 -832.734130859375 L -5568.29150390625 -832.734130859375 L -5568.29150390625 -831.4282836914062 L -5572.146484375 -831.4282836914062 L -5572.146484375 -828.080322265625 Z" stroke="none" fill="#c30026" />
                                                    </g>
                                                </g>
                                            </svg>
                                        </a>
                                    </div>
                                    <div class="delete-btn">
                                        <a href="javascript:;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15.19" height="22.484" viewBox="0 0 15.19 22.484">
                                                <g id="trash-can" transform="translate(-83.057)">
                                                    <path id="XMLID_1089_" d="M98.22,92.5l-.49-1.47a.725.725,0,0,0-.687-.5H84.262a.725.725,0,0,0-.687.5l-.49,1.47a.514.514,0,0,0,.488.677h14.16a.514.514,0,0,0,.488-.677Z" transform="translate(0 -86.555)" fill="#c50026" />
                                                    <path id="XMLID_835_" d="M102.568,194.351a1,1,0,0,0,.993.889h8.507a1,1,0,0,0,.993-.889l1.518-13.661H101.05Z" transform="translate(-17.203 -172.755)" fill="#c50026" />
                                                    <path id="XMLID_831_" d="M197.207,1.888a.571.571,0,0,1,.571-.571h1.941a.571.571,0,0,1,.571.571v.77h1.317v-.77A1.89,1.89,0,0,0,199.719,0h-1.941a1.89,1.89,0,0,0-1.888,1.888v.77h1.317Z" transform="translate(-107.878)" fill="#c50026" />
                                                </g>
                                            </svg>

                                        </a>
                                    </div>
                                </div>
                                <div class="price">
                                    <p>Цена: </p><span> 9.99</span>
                                </div>
                            </div>
                        </div>
                        <div class="single-item">
                            <div class="image-container">
                                <img src="{{ asset('images/cart-image.png') }}" alt="">
                            </div>
                            <div class="details">
                                <p>4 броя в комплект</p>
                                <div class="buttons">
                                    <div class="quantity">
                                        <a href=""><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                                                <g id="Group_252" data-name="Group 252" transform="translate(0 0.081)">
                                                    <g id="Group_251" data-name="Group 251">
                                                        <g id="Group_250" data-name="Group 250">
                                                            <g id="Ellipse_4" data-name="Ellipse 4" transform="translate(0 -0.081)" fill="none" stroke="#c30026" stroke-width="1">
                                                                <circle cx="10" cy="10" r="10" stroke="none" />
                                                                <circle cx="10" cy="10" r="9.5" fill="none" />
                                                            </g>
                                                            <rect id="Rectangle_11" data-name="Rectangle 11" width="1.306" height="8.708" transform="translate(5.646 10.653) rotate(-90)" fill="#c30026" />
                                                        </g>
                                                    </g>
                                                </g>
                                            </svg></a> <span>1</span> <a href="">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                                                <g id="Group_253" data-name="Group 253" transform="translate(-164 -77.919)">
                                                    <g id="Ellipse_5" data-name="Ellipse 5" transform="translate(164 77.919)" fill="#fff" stroke="#c30026" stroke-width="1">
                                                        <circle cx="10" cy="10" r="10" stroke="none" />
                                                        <circle cx="10" cy="10" r="9.5" fill="none" />
                                                    </g>
                                                    <g id="Union_4" data-name="Union 4" transform="translate(5746.646 920)" fill="#fff">
                                                        <path d="M -5568.79150390625 -831.9282836914062 L -5572.146484375 -831.9282836914062 L -5572.6455078125 -831.9282836914062 L -5573.1455078125 -831.9282836914062 L -5576.50048828125 -831.9282836914062 L -5576.50048828125 -832.234130859375 L -5573.1455078125 -832.234130859375 L -5572.646484375 -832.234130859375 L -5572.146484375 -832.234130859375 L -5568.79150390625 -832.234130859375 L -5568.79150390625 -831.9282836914062 Z" stroke="none" />
                                                        <path d="M -5572.146484375 -828.080322265625 L -5573.1455078125 -828.080322265625 L -5573.1455078125 -831.4282836914062 L -5577.00048828125 -831.4282836914062 L -5577.00048828125 -832.734130859375 L -5573.1455078125 -832.734130859375 L -5573.1455078125 -836.0806884765625 L -5572.146484375 -836.0806884765625 L -5572.146484375 -832.734130859375 L -5568.29150390625 -832.734130859375 L -5568.29150390625 -831.4282836914062 L -5572.146484375 -831.4282836914062 L -5572.146484375 -828.080322265625 Z" stroke="none" fill="#c30026" />
                                                    </g>
                                                </g>
                                            </svg>

                                        </a>
                                    </div>
                                    <div class="delete-btn">
                                        <a href="javascript:;"><svg xmlns="http://www.w3.org/2000/svg" width="15.19" height="22.484" viewBox="0 0 15.19 22.484">
                                                <g id="trash-can" transform="translate(-83.057)">
                                                    <path id="XMLID_1089_" d="M98.22,92.5l-.49-1.47a.725.725,0,0,0-.687-.5H84.262a.725.725,0,0,0-.687.5l-.49,1.47a.514.514,0,0,0,.488.677h14.16a.514.514,0,0,0,.488-.677Z" transform="translate(0 -86.555)" fill="#c50026" />
                                                    <path id="XMLID_835_" d="M102.568,194.351a1,1,0,0,0,.993.889h8.507a1,1,0,0,0,.993-.889l1.518-13.661H101.05Z" transform="translate(-17.203 -172.755)" fill="#c50026" />
                                                    <path id="XMLID_831_" d="M197.207,1.888a.571.571,0,0,1,.571-.571h1.941a.571.571,0,0,1,.571.571v.77h1.317v-.77A1.89,1.89,0,0,0,199.719,0h-1.941a1.89,1.89,0,0,0-1.888,1.888v.77h1.317Z" transform="translate(-107.878)" fill="#c50026" />
                                                </g>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                                <div class="price">
                                    <p>Цена: </p><span> 9.99</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="price-details">
                        <div class="sum">
                            <p>Обща сума:</p>
                            <span>9.99 лв.</span>
                        </div>
                        <div class="dds">
                            <p>Обща сума:</p>
                            <span>4.49 лв.</span>
                        </div>
                        <div class="total">
                            <p>Крайно салдо:</p>
                            <span class="total-sum">132.50 лв.</span>
                        </div>
                    </div>
                    <a class="primary-btn" href="javascript:;">Преглед на количката</a>
                </div>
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
            <div class="cat-cont">
                <i class="{{ $type->icon_class }}"></i>
                <a href="{{ $type->url }}">{{ $type->name }}</a>
                <i class="arrow down"></i>
            </div>
            <div class="hover-con-cat">
                <div class="close-category d-flex d-lg-none">
                    <i class="arrow left"></i> <a href="javascript:;">{{ $type->name }}</a>
                </div>
                <div class="cat-scroll">
                    @foreach($type->parentCategories as $category)
                    <div class="category">
                        <div class="cat-btn">
                            <a>{{ $category->name }}</a>
                            <!-- <img src="{{ asset('images/insoles.svg') }}" alt=""> -->
                            <i class="arrow right"></i>
                        </div>
                        <div class="category-listing">
                            <ul>
                                @foreach($category->children as $child)
                                <li><a href="{{ route('categories.show', $category->url) }}">{{ $child->name }}</a> </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="images">
                    <div class="image-container">
                        <img src="{{ asset('images/add.jpg') }}" alt="">
                    </div>
                    <div class="image-container">
                        <img src="{{ asset('images/add2.jpg') }}" alt="">
                    </div>
                </div>
            </div>

            @endforeach
            <div class="discounts">
                <a class="primary-btn" href="javascript:;">Промоции <i class="arrow right d-block d-lg-none"></i> </a>
            </div>
            <div class="contacts-mobile d-flex d-lg-none">
                <div class="contacts">
                    <p>Свържете се с нас:</p>
                    <div>
                        <a class="mr" href="tel:{{ $phones['call'] }}"> <svg xmlns="http://www.w3.org/2000/svg" width="15.116" height="15.088" viewBox="0 0 15.116 15.088">
                                <path id="Path_119" data-name="Path 119" d="M11.725,14.589a6.266,6.266,0,0,1-2.146-.456,16.1,16.1,0,0,1-5.415-3.708A16.114,16.114,0,0,1,.455,5.009c-.606-1.607-.607-2.926,0-3.53C.539,1.393.627,1.3.718,1.2a2.858,2.858,0,0,1,2-1.2A2.392,2.392,0,0,1,4.4,1.08c1.667,2.074.916,2.813.046,3.669L4.293,4.9c-.142.142-.411.8,2.09,3.3A13.871,13.871,0,0,0,8.453,9.98c.35.228.977.572,1.234.315l.155-.156c.856-.868,1.595-1.617,3.667.049a2.391,2.391,0,0,1,1.079,1.685,2.843,2.843,0,0,1-1.2,2c-.1.091-.189.18-.276.266A1.911,1.911,0,0,1,11.725,14.589ZM2.658.491c-.586,0-1.116.557-1.584,1.051-.094.1-.185.2-.275.285-.45.449-.4,1.631.116,3.01a15.62,15.62,0,0,0,3.6,5.242,15.609,15.609,0,0,0,5.241,3.6c1.379.521,2.56.565,3.009.116.09-.09.186-.181.285-.275.5-.479,1.076-1.022,1.051-1.624a1.984,1.984,0,0,0-.9-1.322c-1.727-1.389-2.21-.9-3.01-.086l-.157.158c-.383.383-1,.3-1.848-.25A14.328,14.328,0,0,1,6.037,8.55c-2.076-2.076-2.74-3.346-2.09-4L4.1,4.4c.814-.8,1.305-1.284-.084-3.012A1.99,1.99,0,0,0,2.7.491Z" transform="translate(0.278 0.25)" fill="#fff" stroke="#c50026" stroke-width="0.5" />
                            </svg>
                            {{ $phones['call'] }}</a>
                        <a href="tel:{{ $phones['gsm'] }}"> <svg xmlns="http://www.w3.org/2000/svg" width="15.116" height="15.088" viewBox="0 0 15.116 15.088">
                                <path id="Path_119" data-name="Path 119" d="M11.725,14.589a6.266,6.266,0,0,1-2.146-.456,16.1,16.1,0,0,1-5.415-3.708A16.114,16.114,0,0,1,.455,5.009c-.606-1.607-.607-2.926,0-3.53C.539,1.393.627,1.3.718,1.2a2.858,2.858,0,0,1,2-1.2A2.392,2.392,0,0,1,4.4,1.08c1.667,2.074.916,2.813.046,3.669L4.293,4.9c-.142.142-.411.8,2.09,3.3A13.871,13.871,0,0,0,8.453,9.98c.35.228.977.572,1.234.315l.155-.156c.856-.868,1.595-1.617,3.667.049a2.391,2.391,0,0,1,1.079,1.685,2.843,2.843,0,0,1-1.2,2c-.1.091-.189.18-.276.266A1.911,1.911,0,0,1,11.725,14.589ZM2.658.491c-.586,0-1.116.557-1.584,1.051-.094.1-.185.2-.275.285-.45.449-.4,1.631.116,3.01a15.62,15.62,0,0,0,3.6,5.242,15.609,15.609,0,0,0,5.241,3.6c1.379.521,2.56.565,3.009.116.09-.09.186-.181.285-.275.5-.479,1.076-1.022,1.051-1.624a1.984,1.984,0,0,0-.9-1.322c-1.727-1.389-2.21-.9-3.01-.086l-.157.158c-.383.383-1,.3-1.848-.25A14.328,14.328,0,0,1,6.037,8.55c-2.076-2.076-2.74-3.346-2.09-4L4.1,4.4c.814-.8,1.305-1.284-.084-3.012A1.99,1.99,0,0,0,2.7.491Z" transform="translate(0.278 0.25)" fill="#fff" stroke="#c50026" stroke-width="0.5" />
                            </svg>
                            {{ $phones['gsm'] }} </a>
                    </div>
                </div>
                <div class="social-m">
                    <a href="{{ $social['facebook'] }}" target="_blank"><svg xmlns="http://www.w3.org/2000/svg" width="14.768" height="27.314" viewBox="0 0 14.768 27.314">
                            <path id="Path_120" data-name="Path 120" d="M36.288.006,32.746,0C28.767,0,26.2,2.638,26.2,6.722v3.1H22.634a.557.557,0,0,0-.557.557v4.491a.557.557,0,0,0,.557.557H26.2V26.757a.557.557,0,0,0,.557.557H31.4a.557.557,0,0,0,.557-.557V15.426H36.12a.557.557,0,0,0,.557-.557l0-4.491a.557.557,0,0,0-.557-.557H31.956V7.194c0-1.263.3-1.9,1.946-1.9h2.386a.557.557,0,0,0,.557-.557V.563A.557.557,0,0,0,36.288.006Z" transform="translate(-22.077)" fill="#fff" />
                        </svg>
                    </a>
                    <a href="{{ $social['facebook'] }}" target="_blank"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="27.314" height="27.314" viewBox="0 0 27.314 27.314">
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
                    <a href="{{ $social['twitter'] }}" target="_blank"><svg id="twitter" xmlns="http://www.w3.org/2000/svg" width="29.764" height="24.183" viewBox="0 0 29.764 24.183">
                            <g id="Group_165" data-name="Group 165" transform="translate(0)">
                                <path id="Path_121" data-name="Path 121" d="M29.764,50.863a12.722,12.722,0,0,1-3.516.964,6.068,6.068,0,0,0,2.684-3.373,12.2,12.2,0,0,1-3.869,1.477A6.1,6.1,0,0,0,14.508,54.1,6.283,6.283,0,0,0,14.65,55.5,17.272,17.272,0,0,1,2.072,49.112a6.1,6.1,0,0,0,1.875,8.155,6.026,6.026,0,0,1-2.757-.752v.067a6.13,6.13,0,0,0,4.889,6,6.09,6.09,0,0,1-1.6.2,5.4,5.4,0,0,1-1.155-.1,6.16,6.16,0,0,0,5.7,4.251,12.261,12.261,0,0,1-7.566,2.6A11.427,11.427,0,0,1,0,69.445a17.178,17.178,0,0,0,9.361,2.738c11.229,0,17.367-9.3,17.367-17.364,0-.27-.009-.53-.022-.789A12.173,12.173,0,0,0,29.764,50.863Z" transform="translate(0 -48)" fill="#fff" />
                            </g>
                        </svg></a>
                </div>

                <!-- guest -->
                <!-- <div class="login-con">
                    <a href="javascript:;" class="login">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16.813" height="16.813" viewBox="0 0 16.813 16.813">
                            <path id="Path_33" data-name="Path 33" d="M14.351,10.869a8.374,8.374,0,0,0-3.194-2,4.86,4.86,0,1,0-5.5,0A8.42,8.42,0,0,0,0,16.813H1.313a7.093,7.093,0,0,1,14.186,0h1.314A8.352,8.352,0,0,0,14.351,10.869ZM8.406,8.406A3.546,3.546,0,1,1,11.953,4.86,3.55,3.55,0,0,1,8.406,8.406Z" fill="#c50026"/>
                        </svg>
                        <p> Профил <br>
                            <span>
                                Вход или създай
                            </span>
                        </p>
                    </a>
                </div> -->

                <!-- loggedin -->
                <div class="loggedin-con">
                    <a href="javascript:;" class="loggedin">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16.813" height="16.813" viewBox="0 0 16.813 16.813">
                            <path id="Path_33" data-name="Path 33" d="M14.351,10.869a8.374,8.374,0,0,0-3.194-2,4.86,4.86,0,1,0-5.5,0A8.42,8.42,0,0,0,0,16.813H1.313a7.093,7.093,0,0,1,14.186,0h1.314A8.352,8.352,0,0,0,14.351,10.869ZM8.406,8.406A3.546,3.546,0,1,1,11.953,4.86,3.55,3.55,0,0,1,8.406,8.406Z" fill="#c50026" />
                        </svg>
                        <div class="name">
                            <p>Светлозар Манолов</p>
                            <i class="arrow down"></i>
                        </div>
                    </a>
                    <div class="account-dropdown">
                        <a href=""> <i> <svg xmlns="http://www.w3.org/2000/svg" width="16.813" height="16.813" viewBox="0 0 16.813 16.813">
                                    <path id="Path_33" data-name="Path 33" d="M14.351,10.869a8.374,8.374,0,0,0-3.194-2,4.86,4.86,0,1,0-5.5,0A8.42,8.42,0,0,0,0,16.813H1.313a7.093,7.093,0,0,1,14.186,0h1.314A8.352,8.352,0,0,0,14.351,10.869ZM8.406,8.406A3.546,3.546,0,1,1,11.953,4.86,3.55,3.55,0,0,1,8.406,8.406Z" fill="#c50026" />
                                </svg> </i>
                            Профил</a>
                        <a href=""><i>
                                <svg id="sedan" xmlns="http://www.w3.org/2000/svg" width="29.933" height="14.966" viewBox="0 0 29.933 14.966">
                                    <g id="Group_15" data-name="Group 15" transform="translate(2.494 8.73)">
                                        <g id="Group_14" data-name="Group 14">
                                            <path id="Path_2" data-name="Path 2" d="M45.785,277.333a3.118,3.118,0,1,0,3.118,3.118A3.122,3.122,0,0,0,45.785,277.333Zm0,4.989a1.871,1.871,0,1,1,1.871-1.871A1.873,1.873,0,0,1,45.785,282.322Z" transform="translate(-42.667 -277.333)" fill="#c50026" />
                                        </g>
                                    </g>
                                    <g id="Group_17" data-name="Group 17" transform="translate(21.202 8.73)">
                                        <g id="Group_16" data-name="Group 16">
                                            <path id="Path_3" data-name="Path 3" d="M365.785,277.333a3.118,3.118,0,1,0,3.118,3.118A3.122,3.122,0,0,0,365.785,277.333Zm0,4.989a1.871,1.871,0,1,1,1.871-1.871A1.873,1.873,0,0,1,365.785,282.322Z" transform="translate(-362.667 -277.333)" fill="#c50026" />
                                        </g>
                                    </g>
                                    <g id="Group_19" data-name="Group 19" transform="translate(0 0)">
                                        <g id="Group_18" data-name="Group 18">
                                            <path id="Path_4" data-name="Path 4" d="M26.191,132.989H25.136a1.708,1.708,0,0,1-1.065-.374l-4.914-3.931A3.135,3.135,0,0,0,17.209,128H8.194A3.112,3.112,0,0,0,5.6,129.388l-1.061,1.594a1.707,1.707,0,0,1-1.421.76A3.122,3.122,0,0,0,0,134.86v2.494a3.122,3.122,0,0,0,3.118,3.118.624.624,0,1,0,0-1.247,1.873,1.873,0,0,1-1.871-1.871V134.86a1.873,1.873,0,0,1,1.871-1.871,2.948,2.948,0,0,0,2.458-1.316l1.061-1.593a1.869,1.869,0,0,1,1.556-.833h9.015a1.882,1.882,0,0,1,1.17.41l4.914,3.93a2.957,2.957,0,0,0,1.845.649h1.054c1.83,0,2.494,1.865,2.494,3.118a1.811,1.811,0,0,1-1.871,1.871.624.624,0,1,0,0,1.247,3.05,3.05,0,0,0,3.118-3.118C29.933,135.237,28.622,132.989,26.191,132.989Z" transform="translate(0 -128)" fill="#c50026" />
                                        </g>
                                    </g>
                                    <g id="Group_21" data-name="Group 21" transform="translate(7.483 11.225)">
                                        <g id="Group_20" data-name="Group 20">
                                            <path id="Path_5" data-name="Path 5" d="M142.343,320H128.624a.624.624,0,1,0,0,1.247h13.719a.624.624,0,1,0,0-1.247Z" transform="translate(-128 -320)" fill="#c50026" />
                                        </g>
                                    </g>
                                    <g id="Group_23" data-name="Group 23" transform="translate(13.719 2.494)">
                                        <g id="Group_22" data-name="Group 22">
                                            <path id="Path_6" data-name="Path 6" d="M241.526,173.16h-5.612V171.29a.624.624,0,1,0-1.247,0v2.494a.624.624,0,0,0,.624.624h6.236a.624.624,0,1,0,0-1.247Z" transform="translate(-234.666 -170.666)" fill="#c50026" />
                                        </g>
                                    </g>
                                    <g id="Group_25" data-name="Group 25" transform="translate(6.236 2.495)">
                                        <g id="Group_24" data-name="Group 24">
                                            <path id="Path_7" data-name="Path 7" d="M112.281,173.165H108.3l.8-1.591a.624.624,0,1,0-1.116-.557l-1.247,2.494a.623.623,0,0,0,.558.9h4.989a.624.624,0,0,0,0-1.247Z" transform="translate(-106.668 -170.671)" fill="#c50026" />
                                        </g>
                                    </g>
                                    <g id="Group_27" data-name="Group 27" transform="translate(14.966 7.483)">
                                        <g id="Group_26" data-name="Group 26">
                                            <path id="Path_8" data-name="Path 8" d="M257.871,256h-1.247a.624.624,0,1,0,0,1.247h1.247a.624.624,0,0,0,0-1.247Z" transform="translate(-256 -256)" fill="#c50026" />
                                        </g>
                                    </g>
                                </svg></i> Превозни средства</a>
                        <a href=""><i>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20.593" height="18.332" viewBox="0 0 20.593 18.332">
                                    <g id="like_4_" data-name="like (4)" transform="translate(0.65 -29.35)">
                                        <g id="Group_240" data-name="Group 240" transform="translate(0 30)">
                                            <path id="Path_166" data-name="Path 166" d="M14.168,30a4.568,4.568,0,0,0-2.853.986,6.5,6.5,0,0,0-1.669,2.007,6.5,6.5,0,0,0-1.669-2.007A4.568,4.568,0,0,0,5.125,30,5.237,5.237,0,0,0,0,35.558c0,3.423,2.749,5.766,6.909,9.312.707.6,1.507,1.285,2.34,2.013a.6.6,0,0,0,.794,0c.833-.728,1.633-1.411,2.34-2.013,4.16-3.545,6.909-5.888,6.909-9.311A5.237,5.237,0,0,0,14.168,30Z" transform="translate(0 -30)" fill="none" stroke="#c50026" stroke-width="1.3" />
                                        </g>
                                    </g>
                                </svg>
                            </i>Любими продукти</a>
                        <a href=""><i><svg xmlns="http://www.w3.org/2000/svg" width="19.325" height="19.325" viewBox="0 0 19.325 19.325">
                                    <g id="Group_244" data-name="Group 244" transform="translate(0.15 0.15)">
                                        <g id="Group_243" data-name="Group 243">
                                            <path id="Path_167" data-name="Path 167" d="M12.287,14.269h-.793a.4.4,0,0,0-.4.4V17.44H1.585V1.585H11.1V4.36a.4.4,0,0,0,.4.4h.793a.4.4,0,0,0,.4-.4V1.585A1.586,1.586,0,0,0,11.1,0H1.585A1.585,1.585,0,0,0,0,1.585V17.44a1.585,1.585,0,0,0,1.585,1.585H11.1a1.585,1.585,0,0,0,1.585-1.585V14.665A.4.4,0,0,0,12.287,14.269Z" fill="#c50026" stroke="#fff" stroke-width="0.3" />
                                            <path id="Path_168" data-name="Path 168" d="M142.141,132.458l-4.756-4.36a.4.4,0,0,0-.664.292v.793a.4.4,0,0,0,.131.295l2.755,2.48H128.4a.4.4,0,0,0-.4.4v.793a.4.4,0,0,0,.4.4h11.21l-2.755,2.48a.4.4,0,0,0-.131.295v.793a.4.4,0,0,0,.237.363.391.391,0,0,0,.159.034.4.4,0,0,0,.268-.1l4.756-4.36a.4.4,0,0,0,0-.585Z" transform="translate(-123.244 -123.237)" fill="#c50026" stroke="#fff" stroke-width="0.3" />
                                        </g>
                                    </g>
                                </svg>
                            </i>Изход</a>
                    </div>
                </div>

            </div>
        </div>
    </nav>
    <div class="search-mobile">
        <search class="d-flex d-lg-none"></search>
    </div>
</header>
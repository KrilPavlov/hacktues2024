<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" prefix="og: http://ogp.me/ns#">

<head>
    @php
        $title = config('app.name') . ' :: ' . config('website.slogan');
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!--Consent Preferences -->
    <script>
        // Define dataLayer and the gtag function.
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }

        // Default ad_storage to 'denied' as a placeholder
        // Determine actual values based on your own requirements
        gtag('consent', 'default', {
            'analytics_storage': 'granted',
            'ad_storage': 'denied'
        });
    </script>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-803551334"></script>
    <script>
            (function(w, d, s, l, i) {

            w[l] = w[l] || [];

            w[l].push({

                'gtm.start': new Date().getTime(),

                event: 'gtm.js'

            });

            var f = d.getElementsByTagName(s)[0],

                j = d.createElement(s),

                dl = l != 'dataLayer' ? '&l=' + l : '';

            j.async = true;

            j.src =

                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;

            f.parentNode.insertBefore(j, f);

        })(window, document, 'script', 'dataLayer', 'GTM-NVZLHD4');





        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'AW-803551334');
    </script>



    <!-- Lead Submit Event -->
    {{-- <script>
        window.dataLayer.push({
            'event': 'lead_submit',
            'lead': {
                'id': 'XYZ',
                'type': 'contact',
                'value': 100
            },
            _clear: true
        });
    </script> --}}


    <!-- Meta Pixel Code -->
    <script>
        ! function(f, b, e, v, n, t, s) {
            if (f.fbq) return;
            n = f.fbq = function() {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n;
            n.push = n;
            n.loaded = !0;
            n.version = '2.0';
            n.queue = [];
            t = b.createElement(e);
            t.async = !0;
            t.src = v;
            s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '872783643158228');
        fbq('track', 'PageView');
    </script>

<noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=872783643158228&ev=PageView&noscript=1" /></noscript>
    <!-- End Meta Pixel Code -->



    <!-- Yandex.Metrika counter -->
    {{-- <script type="text/javascript">
        (function(m, e, t, r, i, k, a) {
            m[i] = m[i] || function() {
                (m[i].a = m[i].a || []).push(arguments)
            };
            m[i].l = 1 * new Date();
            for (var j = 0; j < document.scripts.length; j++) {
                if (document.scripts[j].src === r) {
                    return;
                }
            }
            k = e.createElement(t), a = e.getElementsByTagName(t)[0], k.async = 1, k.src = r, a.parentNode.insertBefore(
                k, a)
        })
        (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

        ym(85139683, "init", {
            clickmap: true,
            trackLinks: true,
            accurateTrackBounce: true,
            webvisor: true,
            ecommerce: "dataLayer"
        });
    </script>
    <noscript>
        <div><img src="https://mc.yandex.ru/watch/85139683" style="position:absolute; left:-9999px;" alt="" />
        </div>
    </noscript> --}}
    <!-- /Yandex.Metrika counter -->

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', $title)</title>
    <meta name="description" content="@yield('description', config('website.description'))">
    <meta name="keywords" content="@yield('keywords', config('website.keywords'))">
    <meta name="classification" content="{{ config('website.classification') }}">
    <meta name="allow-search" content="YES" />
    <meta name="page-type" Content="{{ config('website.type') }}" />
    <meta name="language" content="{{ str_replace('_', '-', app()->getLocale()) }}" />
    <meta name="author" content="{{ config('website.author') }}" />
    <meta name="reply-to" content="info@weband.bg" />
    <meta name="copyright"
        content="Copyright &copy; {{ date('Y') }} {{ config('app.name') }}, All rights reserved." />
    <meta name="owner" content="{{ config('app.name') }}" />
    <meta name="rating" content="general" />
    <meta name="audience" Content="all" />
    @section('meta_robots')
        <meta name="robots" content="{{ app()->environment() == 'production' ? 'index' : 'noindex' }}, follow" />
    @show
    <meta name="revisit-after" content="7 days" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="{{ '@' . config('app.name') }}" />
    <meta name="twitter:creator" content="{{ '@' . config('app.name') }}" />
    <meta name="twitter:title" content="@yield('title', $title)" />
    <meta name="twitter:description" content="@yield('description', config('website.description'))" />
    <meta name="twitter:image:alt" content="@yield('title', $title)" />
    <meta name="twitter:image" content="@yield('og_image', asset('Images/Others/social.jpg'))" />
    <meta property="fb:app_id" content="{{ config('website.fb_app_id') }}" />
	<meta property="og:type" content="website" />
    <meta property="og:locale" content="bg_BG" />
    <meta property="og:title" content="@yield('title', $title)" />
    <meta property="og:description" content="@yield('description', config('website.description'))" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:image" content="@yield('og_image', asset('Images/Others/social.jpg'))" />

    <meta name="msvalidate.01" content="B835F4CF3DC94C611B35ABB08F442039" />
    <meta name="yandex-verification" content="29ac7ca53623f91b" />
    <meta name="google-site-verification" content="mDCWCYkEY4Zw_sU0A4x4_zRH4gguEzkHiwSHn7tPjzM" />

    @section('canonical')
        <link rel="canonical" href="{{ url()->current() }}" />
    @show
    <link rel="alternate" href="{{ url()->current() }}" hreflang="bg-bg" />
    <link rel="alternate" href="{{ url()->current() }}" hreflang="x-default" />
    <link rel="SHORTCUT ICON" href="{{ asset('Images/Icons/favicon.ico') }}" />

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css"
        integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <!-- Slick -->
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/gh/kenwheeler/slick@1.8.1/slick/slick.css" />
    <!-- FancyBox -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.css"
        integrity="sha512-nNlU0WK2QfKsuEmdcTwkeh+lhGs6uyOxuUs+n+0oXSYDok5qy0EI0lt01ZynHq6+p/tbgpZ7P+yUb+r71wqdXg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="preload" as="style" onload="this.rel='stylesheet'"  href="{{ asset('css/sweetalert.css') }}">
    <!-- Header css -->
    <link rel="preload" as="style" onload="this.rel='stylesheet'" href="{{ asset('css/header.css?v=4.6') }}">
    <!-- Footer css -->
    <link rel="preload" as="style" onload="this.rel='stylesheet'" href="{{ asset('css/footer.css?v=4.6') }}">
    <!-- Custom css  -->
    <link rel="preload" as="style" onload="this.rel='stylesheet'" href="{{ asset('css/maxauto.css?v=4.6') }}">

    @stack('head_styles')

    @stack('head_scripts')
</head>

<body>

    @if (session()->has('success'))
        <div class="alert-message">
            <p>{{ session()->get('success') }}</p>
        </div>
    @endif
    <style>
        .alert-message {
            position: fixed;
            z-index: 9999;
            padding: 1rem 2rem 1rem 2rem;
            right: 2rem;
            bottom: 2rem;
            border-radius: 0;
            background-color: #f3f3f3;
            border: none;
            border-left: 1rem solid #048645;
            max-width: 32rem;
        }

        .alert-message p {
            color: #048645;
        }
    </style>
    <style>
        a.item div.status {
            width: 60%;
            height: fit-content;
            display: contents;
        }

        a.item div.info div.name {
            height: 5.5rem;
            overflow: hidden;
        }

        a.item div.price {
            height: 7rem;
            overflow: visible;
            display: grid;
            grid-template-columns: auto auto;
            row-gap: 10px
        }

        @media screen and (max-width: 567px) {
            a.item div.price .old-price {
                font-size: 1.1rem !important;
            }

            a.item div.price .new-price {
                font-size: 1.6rem !important;
            }
        }

        a.item div.price .saving-m {
            grid-column-start: span 2;
        }

        .btn-cont-item {
            display: flex;
            justify-content: space-between;
            width: 100%;
            margin-top: 1.5rem;
        }

        .btn-cont-item button {
            padding: 1.2rem 1.2rem;
            border: none;
            width: 100%;
            display: flex;
            align-items: center;
            pointer-events: auto;
        }

        @media (max-width: 576px) {
            .btn-cont-item button {
                font-size: 1.2rem;
                padding: 0.8rem 1.2rem;
            }

            a.item.list {
                margin-bottom: 2rem !important;
            }
        }

        .btn-cont-item .outline {
            padding: 1.2rem 1.2rem;
            margin-left: 0.5rem;
            width: 30%;
            pointer-events: auto;

        }

        .btn-cont-item .primary-btn.outline:hover svg path {
            fill: #ffffff !important;
        }

        a.item div.label {
            top: 8px !important;
        }

        a.item div.promotion {
            width: 40px !important;
            height: 26px !important;
            border-radius: 0 !important;
        }
    </style>

    @if (isB2b())
        <script>
            document.documentElement.style.setProperty('--primary', '#fe7804')
            document.documentElement.style.setProperty('--hovercolor', '#999')
        </script>
    @endif

    <style>
        /* important fixer */
        .swal2-popup {
            font-size: 16px;
        }
    </style>
    <script type="application/ld+json">
  {
    "@context": "http://schema.org",
    "@type": "Organization",
    "url": "https://maxauto24.com/",
    "logo": "{{ asset('Images/Buttons/logo.png') }}"
  }
</script>
    <script type="application/ld+json">
{
 "@context" : "http://schema.org",
 "@type" : "Organization",
 "name" : "{{ config('app.company') }}",
 "url" : "https://maxauto24.com/",
 "sameAs" : [
   "https://facebook.com/MaxAuto24/",
   "https://twitter.com/MaxAuto24",
   "https://instagram.com/maxauto24com/"
 ]
}
</script>

    @include('partials.header')

    @yield('content')

    <div class="lang-popup">
        <div class="d-flex align-items-center">
            <svg height="32" id="svg4063" version="1.1" viewBox="0 0 32 32.000001" width="32"
                xmlns="http://www.w3.org/2000/svg" xmlns:cc="http://creativecommons.org/ns#"
                xmlns:dc="http://purl.org/dc/elements/1.1/"
                xmlns:inkscape="http://www.inkscape.org/namespaces/inkscape"
                xmlns:rdf="http://www.w3.org/1999/02/22-rdf-syntax-ns#"
                xmlns:sodipodi="http://sodipodi.sourceforge.net/DTD/sodipodi-0.dtd"
                xmlns:svg="http://www.w3.org/2000/svg">
                <defs id="defs4065" />
                <g id="layer1" transform="translate(0,-1020.3621)">
                    <g id="g7966" transform="translate(-766.49658,-562.0323)">
                        <g id="g8027">
                            <path
                                d="m 778.49659,1591.3944 13.5,0 c 0.83101,0 1.50001,0.669 1.50001,1.5 l 0,14 c 0,0.831 -0.669,1.5 -1.50001,1.5 l -9.5,0 z"
                                id="path5424"
                                style="opacity:1;fill:#e6e7e8;fill-opacity:1;stroke:none;stroke-width:1;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:4.0999999;stroke-dasharray:none" />
                            <path d="m 785.5033,1605.4022 -3.00671,2.9922 -0.70558,-2.9987 z" id="path5426"
                                style="opacity:1;fill:#376ad7;fill-opacity:1;stroke:none;stroke-width:1;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:4.0999999;stroke-dasharray:none" />
                            <path
                                d="m 783.49023,1594.8945 a 0.50005,0.50005 0 1 0 0,1 l 7,0 a 0.50005,0.50005 0 1 0 0,-1 l -7,0 z"
                                id="path5432"
                                style="color:#000000;font-style:normal;font-variant:normal;font-weight:normal;font-stretch:normal;font-size:medium;line-height:normal;font-family:sans-serif;text-indent:0;text-align:start;text-decoration:none;text-decoration-line:none;text-decoration-style:solid;text-decoration-color:#000000;letter-spacing:normal;word-spacing:normal;text-transform:none;direction:ltr;block-progression:tb;writing-mode:lr-tb;baseline-shift:baseline;text-anchor:start;white-space:normal;clip-rule:nonzero;display:inline;overflow:visible;visibility:visible;opacity:1;isolation:auto;mix-blend-mode:normal;color-interpolation:sRGB;color-interpolation-filters:linearRGB;solid-color:#000000;solid-opacity:1;fill:#5f7987;fill-opacity:1;fill-rule:evenodd;stroke:none;stroke-width:1px;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:4;stroke-dasharray:none;stroke-dashoffset:0;stroke-opacity:1;color-rendering:auto;image-rendering:auto;shape-rendering:auto;text-rendering:auto;enable-background:accumulate" />
                            <path
                                d="m 785.47461,1594.9258 a 0.50005,0.50005 0 0 0 -0.46094,0.5371 c 0.19708,3.1079 1.98898,5.8952 4.73438,7.3652 a 0.50005,0.50005 0 1 0 0.47265,-0.8808 c -2.4415,-1.3073 -4.03371,-3.783 -4.20898,-6.5469 a 0.50005,0.50005 0 0 0 -0.53711,-0.4746 z"
                                id="path5434"
                                style="color:#000000;font-style:normal;font-variant:normal;font-weight:normal;font-stretch:normal;font-size:medium;line-height:normal;font-family:sans-serif;text-indent:0;text-align:start;text-decoration:none;text-decoration-line:none;text-decoration-style:solid;text-decoration-color:#000000;letter-spacing:normal;word-spacing:normal;text-transform:none;direction:ltr;block-progression:tb;writing-mode:lr-tb;baseline-shift:baseline;text-anchor:start;white-space:normal;clip-rule:nonzero;display:inline;overflow:visible;visibility:visible;opacity:1;isolation:auto;mix-blend-mode:normal;color-interpolation:sRGB;color-interpolation-filters:linearRGB;solid-color:#000000;solid-opacity:1;fill:#5f7987;fill-opacity:1;fill-rule:nonzero;stroke:none;stroke-width:1;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:4;stroke-dasharray:none;stroke-dashoffset:0;stroke-opacity:1;color-rendering:auto;image-rendering:auto;shape-rendering:auto;text-rendering:auto;enable-background:accumulate" />
                            <path
                                d="m 788.50391,1594.9199 a 0.50005,0.50005 0 0 0 -0.52344,0.4766 c -0.15598,2.4818 -1.45607,4.749 -3.51953,6.1367 a 0.50027213,0.50027213 0 0 0 0.55859,0.8301 c 2.32067,-1.5607 3.78357,-4.1132 3.95899,-6.9043 a 0.50005,0.50005 0 0 0 -0.47461,-0.5391 z"
                                id="path5436"
                                style="color:#000000;font-style:normal;font-variant:normal;font-weight:normal;font-stretch:normal;font-size:medium;line-height:normal;font-family:sans-serif;text-indent:0;text-align:start;text-decoration:none;text-decoration-line:none;text-decoration-style:solid;text-decoration-color:#000000;letter-spacing:normal;word-spacing:normal;text-transform:none;direction:ltr;block-progression:tb;writing-mode:lr-tb;baseline-shift:baseline;text-anchor:start;white-space:normal;clip-rule:nonzero;display:inline;overflow:visible;visibility:visible;opacity:1;isolation:auto;mix-blend-mode:normal;color-interpolation:sRGB;color-interpolation-filters:linearRGB;solid-color:#000000;solid-opacity:1;fill:#5f7987;fill-opacity:1;fill-rule:nonzero;stroke:none;stroke-width:1;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:4;stroke-dasharray:none;stroke-dashoffset:0;stroke-opacity:1;color-rendering:auto;image-rendering:auto;shape-rendering:auto;text-rendering:auto;enable-background:accumulate" />
                            <path
                                d="m 786.98828,1592.8945 a 0.50005,0.50005 0 0 0 -0.49219,0.5078 l 0,2 a 0.50005,0.50005 0 1 0 1,0 l 0,-2 a 0.50005,0.50005 0 0 0 -0.50781,-0.5078 z"
                                id="path5438"
                                style="color:#000000;font-style:normal;font-variant:normal;font-weight:normal;font-stretch:normal;font-size:medium;line-height:normal;font-family:sans-serif;text-indent:0;text-align:start;text-decoration:none;text-decoration-line:none;text-decoration-style:solid;text-decoration-color:#000000;letter-spacing:normal;word-spacing:normal;text-transform:none;direction:ltr;block-progression:tb;writing-mode:lr-tb;baseline-shift:baseline;text-anchor:start;white-space:normal;clip-rule:nonzero;display:inline;overflow:visible;visibility:visible;opacity:1;isolation:auto;mix-blend-mode:normal;color-interpolation:sRGB;color-interpolation-filters:linearRGB;solid-color:#000000;solid-opacity:1;fill:#5f7987;fill-opacity:1;fill-rule:evenodd;stroke:none;stroke-width:1px;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:4;stroke-dasharray:none;stroke-dashoffset:0;stroke-opacity:1;color-rendering:auto;image-rendering:auto;shape-rendering:auto;text-rendering:auto;enable-background:accumulate" />
                            <path
                                d="m 785.49659,1605.3944 -13.5,0 c -0.83101,0 -1.50001,-0.669 -1.50001,-1.5 l 0,-14 c 0,-0.831 0.669,-1.5 1.50001,-1.5 l 9.5,0 z"
                                id="path5440"
                                style="opacity:1;fill:#518ff5;fill-opacity:1;stroke:none;stroke-width:1;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:4.0999999;stroke-dasharray:none" />
                            <path
                                d="m 775.60547,1590.9199 c -0.63892,0.084 -1.25118,0.3723 -1.73047,0.8516 -0.95862,0.9585 -1.15441,2.449 -0.47656,3.623 0.67783,1.174 2.06558,1.7493 3.375,1.3985 1.30943,-0.3509 2.22264,-1.5428 2.22265,-2.8985 l 0,-0.5 -3,0 0,1 1.83008,0 c -0.18643,0.6684 -0.61555,1.2449 -1.3125,1.4317 -0.87694,0.2349 -1.79607,-0.1455 -2.25,-0.9317 -0.45393,-0.7862 -0.32356,-1.7741 0.31836,-2.416 0.64198,-0.642 1.62784,-0.7703 2.41406,-0.3164 l 0.5,-0.8672 c -0.587,-0.3389 -1.2517,-0.4591 -1.89062,-0.375 z"
                                id="path5444"
                                style="color:#000000;font-style:normal;font-variant:normal;font-weight:normal;font-stretch:normal;font-size:medium;line-height:normal;font-family:sans-serif;text-indent:0;text-align:start;text-decoration:none;text-decoration-line:none;text-decoration-style:solid;text-decoration-color:#000000;letter-spacing:normal;word-spacing:normal;text-transform:none;direction:ltr;block-progression:tb;writing-mode:lr-tb;baseline-shift:baseline;text-anchor:start;white-space:normal;clip-rule:nonzero;display:inline;overflow:visible;visibility:visible;opacity:1;isolation:auto;mix-blend-mode:normal;color-interpolation:sRGB;color-interpolation-filters:linearRGB;solid-color:#000000;solid-opacity:1;fill:#f9f9f9;fill-opacity:1;fill-rule:nonzero;stroke:none;stroke-width:1;stroke-linecap:butt;stroke-linejoin:miter;stroke-miterlimit:4.0999999;stroke-dasharray:none;stroke-dashoffset:0;stroke-opacity:1;color-rendering:auto;image-rendering:auto;shape-rendering:auto;text-rendering:auto;enable-background:accumulate" />
                        </g>
                    </g>
                </g>
            </svg>
            <h3>Преведете страницата</h3>
        </div>
        <div id="google_translate_element"></div>
    </div>

    @include('partials.footer')

    <!-- jQuery and bootstrap -->
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
        integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous">
    </script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2.1/js/bootstrap.min.js"
        integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous">
    </script>
    <!-- FancyBox -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"
        integrity="sha512-uURl+ZXMBrF4AwGaWmEetzrd+J5/8NRkWAvJx5sbPSSuOb0bZLqf+tOzniObO00BjHa/dD7gub9oCGMLPQHtQA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- Slick slider -->
    <script type="text/javascript" src="//cdn.jsdelivr.net/gh/kenwheeler/slick@1.8.1/slick/slick.min.js"></script>
    <!-- Alerts -->
    <script src="{{ asset('js/others.js') }}"></script>
    {{-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> --}}
    <!-- Lazy loading  -->
    <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery.lazy/1.7.9/jquery.lazy.min.js"></script>
    <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery.lazy/1.7.9/jquery.lazy.plugins.min.js">
    </script>

    <!-- Custom JS -->
    <script src="{{ asset('js/globals.js?v=4.5.8') }}"></script>

    @stack('scripts')

    <!-- Main vue -->
    <script src="{{ asset('js/app.js?v=4.5.5') }}"></script>
    @stack('vue-scripts')

    <script>
        var loadDeferredStyles = function() {
            var addStylesNode = document.getElementById("deferred-styles");

            if (addStylesNode) {
                var replacement = document.createElement("div");
                replacement.innerHTML = addStylesNode.textContent;
                document.body.appendChild(replacement)
                addStylesNode.parentElement.removeChild(addStylesNode);
            }
        };

        var raf = window.requestAnimationFrame || window.mozRequestAnimationFrame || window.webkitRequestAnimationFrame ||
            window.msRequestAnimationFrame;
        if (raf) raf(function() {
            window.setTimeout(loadDeferredStyles, 0);
        });
        else window.addEventListener("load", loadDeferredStyles);
    </script>

    @if (!isB2b())
        <!-- Messenger Chat Plugin Code -->
        <div id="fb-root"></div>

        <!-- Your Chat Plugin code -->
        <div id="fb-customer-chat" class="fb-customerchat">
        </div>

        <script>
            var chatbox = document.getElementById('fb-customer-chat');
            chatbox.setAttribute("page_id", "1079397702104446");
            chatbox.setAttribute("attribution", "biz_inbox");
        </script>

        <!-- Your SDK code -->
        <script>
            $(document).ready(function() {
                setTimeout(loadFb, 5000)

                function loadFb() {
                    window.fbAsyncInit = function() {
                        FB.init({
                            xfbml: true,
                            version: 'v16.0'
                        });
                    };

                    (function(d, s, id) {
                        var js, fjs = d.getElementsByTagName(s)[0];
                        if (d.getElementById(id)) return;
                        js = d.createElement(s);
                        js.id = id;
                        js.src = 'https://connect.facebook.net/en_US/sdk/xfbml.customerchat.js';
                        fjs.parentNode.insertBefore(js, fjs);
                    }(document, 'script', 'facebook-jssdk'));
                }
            })
        </script>
    @endif

    @if (isB2b())
        <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">
        </script>

        <script type="text/javascript">
            function googleTranslateElementInit() {
                new google.translate.TranslateElement({
                        pageLanguage: 'bg',
                        includedLanguages: 'en,el,ro,sr,mk,bg',
                        autoDisplay: false,
                        gaTrack: true,
                        gaId: 'UA-23386526-23'
                    },
                    'google_translate_element')
            }
        </script>
    @endif
        {{-- Google Tag Manager (noscript) --}}
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NVZLHD4" height="0" width="0" style="display:none; :hidden"></iframe></noscript>
    {{-- End of google tag manager (noscript) --}}

</body>

</html>



<div id="transition-banner">
    <div class="banner-wrapper">
        <div class="close-btn" data-track="https://gdebg.hit.gemius.pl/_[TIMESTAMP]/redot.gif?id=zZowOysgU3M.QakMDlEj0eVy3w5p1u845PFq1PviYOL.j7/stparam=splhgjhqeq/nc=0/gdpr=0/gdpr_consent=">
            <span></span>
            <span></span>
        </div>
        <div class="banner" data-url="https://gdebg.hit.gemius.pl/lshitredir/id=zZowOysgU3M.QakMDlEj0eVy3w5p1u845PFq1PviYOL.j7/fastid=dzcjxzcmfgrvnkbfyablcrhhzyll/stparam=mbkentkjtk/nc=0/gdpr=0/gdpr_consent=/url=https://sweetmoments.drinklink.bg/">
            <img src="https://www.viewsofia.com/images/ads/Baileys_Xmas_DM_Banner_1280x620.jpg">
        </div>
    </div>
</div><!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" prefix="og: http://ogp.me/ns#">

<head>
    @php
        $title = config('app.name') . ' :: ' . config('website.slogan');
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!--Consent Preferences -->
    <script>
        // Define dataLayer and the gtag function.
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }

        // Default ad_storage to 'denied' as a placeholder
        // Determine actual values based on your own requirements
        gtag('consent', 'default', {
            'analytics_storage': 'granted',
            'ad_storage': 'denied'
        });
    </script>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-803551334"></script>
    <script>
        (function(w, d, s, l, i) {

            w[l] = w[l] || [];

            w[l].push({

                'gtm.start': new Date().getTime(),

                event: 'gtm.js'

            });

            var f = d.getElementsByTagName(s)[0],

                j = d.createElement(s),

                dl = l != 'dataLayer' ? '&l=' + l : '';

            j.async = true;

            j.src =

                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;

            f.parentNode.insertBefore(j, f);

        })(window, document, 'script', 'dataLayer', 'GTM-NVZLHD4');





        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'AW-803551334');
    </script>



    <!-- Lead Submit Event -->
    {{-- <script>
        window.dataLayer.push({
            'event': 'lead_submit',
            'lead': {
                'id': 'XYZ',
                'type': 'contact',
                'value': 100
            },
            _clear: true
        });
    </script> --}}


    <!-- Meta Pixel Code -->
    <script>
        ! function(f, b, e, v, n, t, s) {
            if (f.fbq) return;
            n = f.fbq = function() {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n;
            n.push = n;
            n.loaded = !0;
            n.version = '2.0';
            n.queue = [];
            t = b.createElement(e);
            t.async = !0;
            t.src = v;
            s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '872783643158228');
        fbq('track', 'PageView');
    </script>

    <noscript><img height="1" width="1" style="display:none"
                   src="https://www.facebook.com/tr?id=872783643158228&ev=PageView&noscript=1" /></noscript>
    <!-- End Meta Pixel Code -->



    <!-- Yandex.Metrika counter -->
    {{-- <script type="text/javascript">
        (function(m, e, t, r, i, k, a) {
            m[i] = m[i] || function() {
                (m[i].a = m[i].a || []).push(arguments)
            };
            m[i].l = 1 * new Date();
            for (var j = 0; j < document.scripts.length; j++) {
                if (document.scripts[j].src === r) {
                    return;
                }
            }
            k = e.createElement(t), a = e.getElementsByTagName(t)[0], k.async = 1, k.src = r, a.parentNode.insertBefore(
                k, a)
        })
        (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

        ym(85139683, "init", {
            clickmap: true,
            trackLinks: true,
            accurateTrackBounce: true,
            webvisor: true,
            ecommerce: "dataLayer"
        });
    </script>
    <noscript>
        <div><img src="https://mc.yandex.ru/watch/85139683" style="position:absolute; left:-9999px;" alt="" />
        </div>
    </noscript> --}}
    <!-- /Yandex.Metrika counter -->

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', $title)</title>
    <meta name="description" content="@yield('description', config('website.description'))">
    <meta name="keywords" content="@yield('keywords', config('website.keywords'))">
    <meta name="classification" content="{{ config('website.classification') }}">
    <meta name="allow-search" content="YES" />
    <meta name="page-type" Content="{{ config('website.type') }}" />
    <meta name="language" content="{{ str_replace('_', '-', app()->getLocale()) }}" />
    <meta name="author" content="{{ config('website.author') }}" />
    <meta name="reply-to" content="info@weband.bg" />
    <meta name="copyright"
          content="Copyright &copy; {{ date('Y') }} {{ config('app.name') }}, All rights reserved." />
    <meta name="owner" content="{{ config('app.name') }}" />
    <meta name="rating" content="general" />
    <meta name="audience" Content="all" />
    @section('meta_robots')
        <meta name="robots" content="{{ app()->environment() == 'production' ? 'index' : 'noindex' }}, follow" />
    @show
    <meta name="revisit-after" content="7 days" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="{{ '@' . config('app.name') }}" />
    <meta name="twitter:creator" content="{{ '@' . config('app.name') }}" />
    <meta name="twitter:title" content="@yield('title', $title)" />
    <meta name="twitter:description" content="@yield('description', config('website.description'))" />
    <meta name="twitter:image:alt" content="@yield('title', $title)" />
    <meta name="twitter:image" content="@yield('og_image', asset('Images/Others/social.jpg'))" />
    <meta property="fb:app_id" content="{{ config('website.fb_app_id') }}" />
    <meta property="og:type" content="website" />
    <meta property="og:locale" content="bg_BG" />
    <meta property="og:title" content="@yield('title', $title)" />
    <meta property="og:description" content="@yield('description', config('website.description'))" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:image" content="@yield('og_image', asset('Images/Others/social.jpg'))" />

    <meta name="msvalidate.01" content="B835F4CF3DC94C611B35ABB08F442039" />
    <meta name="yandex-verification" content="29ac7ca53623f91b" />
    <meta name="google-site-verification" content="mDCWCYkEY4Zw_sU0A4x4_zRH4gguEzkHiwSHn7tPjzM" />

    @section('canonical')
        <link rel="canonical" href="{{ url()->current() }}" />
    @show
    <link rel="alternate" href="{{ url()->current() }}" hreflang="bg-bg" />
    <link rel="alternate" href="{{ url()->current() }}" hreflang="x-default" />
    <link rel="SHORTCUT ICON" href="{{ asset('Images/Icons/favicon.ico') }}" />

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css"
          integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <!-- Slick -->
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/gh/kenwheeler/slick@1.8.1/slick/slick.css" />
    <!-- FancyBox -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.css"
          integrity="sha512-nNlU0WK2QfKsuEmdcTwkeh+lhGs6uyOxuUs+n+0oXSYDok5qy0EI0lt01ZynHq6+p/tbgpZ7P+yUb+r71wqdXg=="
          crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="preload" as="style" onload="this.rel='stylesheet'"  href="{{ asset('css/sweetalert.css') }}">
    <!-- Header css -->
    <link rel="preload" as="style" onload="this.rel='stylesheet'" href="{{ asset('css/header.css?v=4.6') }}">
    <!-- Footer css -->
    <link rel="preload" as="style" onload="this.rel='stylesheet'" href="{{ asset('css/footer.css?v=4.6') }}">
    <!-- Custom css  -->
    <link rel="preload" as="style" onload="this.rel='stylesheet'" href="{{ asset('css/maxauto.css?v=4.6') }}">

    @stack('head_styles')

    @stack('head_scripts')
</head>

<body>

@if (session()->has('success'))
    <div class="alert-message">
        <p>{{ session()->get('success') }}</p>
    </div>
@endif
<style>
    .alert-message {
        position: fixed;
        z-index: 9999;
        padding: 1rem 2rem 1rem 2rem;
        right: 2rem;
        bottom: 2rem;
        border-radius: 0;
        background-color: #f3f3f3;
        border: none;
        border-left: 1rem solid #048645;
        max-width: 32rem;
    }

    .alert-message p {
        color: #048645;
    }
</style>
<style>
    a.item div.status {
        width: 60%;
        height: fit-content;
        display: contents;
    }

    a.item div.info div.name {
        height: 5.5rem;
        overflow: hidden;
    }

    a.item div.price {
        height: 7rem;
        overflow: visible;
        display: grid;
        grid-template-columns: auto auto;
        row-gap: 10px
    }

    @media screen and (max-width: 567px) {
        a.item div.price .old-price {
            font-size: 1.1rem !important;
        }

        a.item div.price .new-price {
            font-size: 1.6rem !important;
        }
    }

    a.item div.price .saving-m {
        grid-column-start: span 2;
    }

    .btn-cont-item {
        display: flex;
        justify-content: space-between;
        width: 100%;
        margin-top: 1.5rem;
    }

    .btn-cont-item button {
        padding: 1.2rem 1.2rem;
        border: none;
        width: 100%;
        display: flex;
        align-items: center;
        pointer-events: auto;
    }

    @media (max-width: 576px) {
        .btn-cont-item button {
            font-size: 1.2rem;
            padding: 0.8rem 1.2rem;
        }

        a.item.list {
            margin-bottom: 2rem !important;
        }
    }

    .btn-cont-item .outline {
        padding: 1.2rem 1.2rem;
        margin-left: 0.5rem;
        width: 30%;
        pointer-events: auto;

    }

    .btn-cont-item .primary-btn.outline:hover svg path {
        fill: #ffffff !important;
    }

    a.item div.label {
        top: 8px !important;
    }

    a.item div.promotion {
        width: 40px !important;
        height: 26px !important;
        border-radius: 0 !important;
    }
</style>

@if (isB2b())
    <script>
        document.documentElement.style.setProperty('--primary', '#fe7804')
        document.documentElement.style.setProperty('--hovercolor', '#999')
    </script>
@endif

<style>
    /* important fixer */
    .swal2-popup {
        font-size: 16px;
    }
</style>
<script type="application/ld+json">
    {
      "@context": "http://schema.org",
      "@type": "Organization",
      "url": "https://maxauto24.com/",
      "logo": "{{ asset('Images/Buttons/logo.png') }}"
  }
</script>
<script type="application/ld+json">
    {
     "@context" : "http://schema.org",
     "@type" : "Organization",
     "name" : "{{ config('app.company') }}",
 "url" : "https://maxauto24.com/",
 "sameAs" : [
   "https://facebook.com/MaxAuto24/",
   "https://twitter.com/MaxAuto24",
   "https://instagram.com/maxauto24com/"
 ]
}
</script>

@include('partials.header')

@yield('content')

<div class="lang-popup">
    <div class="d-flex align-items-center">
        <svg height="32" id="svg4063" version="1.1" viewBox="0 0 32 32.000001" width="32"
             xmlns="http://www.w3.org/2000/svg" xmlns:cc="http://creativecommons.org/ns#"
             xmlns:dc="http://purl.org/dc/elements/1.1/"
             xmlns:inkscape="http://www.inkscape.org/namespaces/inkscape"
             xmlns:rdf="http://www.w3.org/1999/02/22-rdf-syntax-ns#"
             xmlns:sodipodi="http://sodipodi.sourceforge.net/DTD/sodipodi-0.dtd"
             xmlns:svg="http://www.w3.org/2000/svg">
            <defs id="defs4065" />
            <g id="layer1" transform="translate(0,-1020.3621)">
                <g id="g7966" transform="translate(-766.49658,-562.0323)">
                    <g id="g8027">
                        <path
                            d="m 778.49659,1591.3944 13.5,0 c 0.83101,0 1.50001,0.669 1.50001,1.5 l 0,14 c 0,0.831 -0.669,1.5 -1.50001,1.5 l -9.5,0 z"
                            id="path5424"
                            style="opacity:1;fill:#e6e7e8;fill-opacity:1;stroke:none;stroke-width:1;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:4.0999999;stroke-dasharray:none" />
                        <path d="m 785.5033,1605.4022 -3.00671,2.9922 -0.70558,-2.9987 z" id="path5426"
                              style="opacity:1;fill:#376ad7;fill-opacity:1;stroke:none;stroke-width:1;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:4.0999999;stroke-dasharray:none" />
                        <path
                            d="m 783.49023,1594.8945 a 0.50005,0.50005 0 1 0 0,1 l 7,0 a 0.50005,0.50005 0 1 0 0,-1 l -7,0 z"
                            id="path5432"
                            style="color:#000000;font-style:normal;font-variant:normal;font-weight:normal;font-stretch:normal;font-size:medium;line-height:normal;font-family:sans-serif;text-indent:0;text-align:start;text-decoration:none;text-decoration-line:none;text-decoration-style:solid;text-decoration-color:#000000;letter-spacing:normal;word-spacing:normal;text-transform:none;direction:ltr;block-progression:tb;writing-mode:lr-tb;baseline-shift:baseline;text-anchor:start;white-space:normal;clip-rule:nonzero;display:inline;overflow:visible;visibility:visible;opacity:1;isolation:auto;mix-blend-mode:normal;color-interpolation:sRGB;color-interpolation-filters:linearRGB;solid-color:#000000;solid-opacity:1;fill:#5f7987;fill-opacity:1;fill-rule:evenodd;stroke:none;stroke-width:1px;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:4;stroke-dasharray:none;stroke-dashoffset:0;stroke-opacity:1;color-rendering:auto;image-rendering:auto;shape-rendering:auto;text-rendering:auto;enable-background:accumulate" />
                        <path
                            d="m 785.47461,1594.9258 a 0.50005,0.50005 0 0 0 -0.46094,0.5371 c 0.19708,3.1079 1.98898,5.8952 4.73438,7.3652 a 0.50005,0.50005 0 1 0 0.47265,-0.8808 c -2.4415,-1.3073 -4.03371,-3.783 -4.20898,-6.5469 a 0.50005,0.50005 0 0 0 -0.53711,-0.4746 z"
                            id="path5434"
                            style="color:#000000;font-style:normal;font-variant:normal;font-weight:normal;font-stretch:normal;font-size:medium;line-height:normal;font-family:sans-serif;text-indent:0;text-align:start;text-decoration:none;text-decoration-line:none;text-decoration-style:solid;text-decoration-color:#000000;letter-spacing:normal;word-spacing:normal;text-transform:none;direction:ltr;block-progression:tb;writing-mode:lr-tb;baseline-shift:baseline;text-anchor:start;white-space:normal;clip-rule:nonzero;display:inline;overflow:visible;visibility:visible;opacity:1;isolation:auto;mix-blend-mode:normal;color-interpolation:sRGB;color-interpolation-filters:linearRGB;solid-color:#000000;solid-opacity:1;fill:#5f7987;fill-opacity:1;fill-rule:nonzero;stroke:none;stroke-width:1;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:4;stroke-dasharray:none;stroke-dashoffset:0;stroke-opacity:1;color-rendering:auto;image-rendering:auto;shape-rendering:auto;text-rendering:auto;enable-background:accumulate" />
                        <path
                            d="m 788.50391,1594.9199 a 0.50005,0.50005 0 0 0 -0.52344,0.4766 c -0.15598,2.4818 -1.45607,4.749 -3.51953,6.1367 a 0.50027213,0.50027213 0 0 0 0.55859,0.8301 c 2.32067,-1.5607 3.78357,-4.1132 3.95899,-6.9043 a 0.50005,0.50005 0 0 0 -0.47461,-0.5391 z"
                            id="path5436"
                            style="color:#000000;font-style:normal;font-variant:normal;font-weight:normal;font-stretch:normal;font-size:medium;line-height:normal;font-family:sans-serif;text-indent:0;text-align:start;text-decoration:none;text-decoration-line:none;text-decoration-style:solid;text-decoration-color:#000000;letter-spacing:normal;word-spacing:normal;text-transform:none;direction:ltr;block-progression:tb;writing-mode:lr-tb;baseline-shift:baseline;text-anchor:start;white-space:normal;clip-rule:nonzero;display:inline;overflow:visible;visibility:visible;opacity:1;isolation:auto;mix-blend-mode:normal;color-interpolation:sRGB;color-interpolation-filters:linearRGB;solid-color:#000000;solid-opacity:1;fill:#5f7987;fill-opacity:1;fill-rule:nonzero;stroke:none;stroke-width:1;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:4;stroke-dasharray:none;stroke-dashoffset:0;stroke-opacity:1;color-rendering:auto;image-rendering:auto;shape-rendering:auto;text-rendering:auto;enable-background:accumulate" />
                        <path
                            d="m 786.98828,1592.8945 a 0.50005,0.50005 0 0 0 -0.49219,0.5078 l 0,2 a 0.50005,0.50005 0 1 0 1,0 l 0,-2 a 0.50005,0.50005 0 0 0 -0.50781,-0.5078 z"
                            id="path5438"
                            style="color:#000000;font-style:normal;font-variant:normal;font-weight:normal;font-stretch:normal;font-size:medium;line-height:normal;font-family:sans-serif;text-indent:0;text-align:start;text-decoration:none;text-decoration-line:none;text-decoration-style:solid;text-decoration-color:#000000;letter-spacing:normal;word-spacing:normal;text-transform:none;direction:ltr;block-progression:tb;writing-mode:lr-tb;baseline-shift:baseline;text-anchor:start;white-space:normal;clip-rule:nonzero;display:inline;overflow:visible;visibility:visible;opacity:1;isolation:auto;mix-blend-mode:normal;color-interpolation:sRGB;color-interpolation-filters:linearRGB;solid-color:#000000;solid-opacity:1;fill:#5f7987;fill-opacity:1;fill-rule:evenodd;stroke:none;stroke-width:1px;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:4;stroke-dasharray:none;stroke-dashoffset:0;stroke-opacity:1;color-rendering:auto;image-rendering:auto;shape-rendering:auto;text-rendering:auto;enable-background:accumulate" />
                        <path
                            d="m 785.49659,1605.3944 -13.5,0 c -0.83101,0 -1.50001,-0.669 -1.50001,-1.5 l 0,-14 c 0,-0.831 0.669,-1.5 1.50001,-1.5 l 9.5,0 z"
                            id="path5440"
                            style="opacity:1;fill:#518ff5;fill-opacity:1;stroke:none;stroke-width:1;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:4.0999999;stroke-dasharray:none" />
                        <path
                            d="m 775.60547,1590.9199 c -0.63892,0.084 -1.25118,0.3723 -1.73047,0.8516 -0.95862,0.9585 -1.15441,2.449 -0.47656,3.623 0.67783,1.174 2.06558,1.7493 3.375,1.3985 1.30943,-0.3509 2.22264,-1.5428 2.22265,-2.8985 l 0,-0.5 -3,0 0,1 1.83008,0 c -0.18643,0.6684 -0.61555,1.2449 -1.3125,1.4317 -0.87694,0.2349 -1.79607,-0.1455 -2.25,-0.9317 -0.45393,-0.7862 -0.32356,-1.7741 0.31836,-2.416 0.64198,-0.642 1.62784,-0.7703 2.41406,-0.3164 l 0.5,-0.8672 c -0.587,-0.3389 -1.2517,-0.4591 -1.89062,-0.375 z"
                            id="path5444"
                            style="color:#000000;font-style:normal;font-variant:normal;font-weight:normal;font-stretch:normal;font-size:medium;line-height:normal;font-family:sans-serif;text-indent:0;text-align:start;text-decoration:none;text-decoration-line:none;text-decoration-style:solid;text-decoration-color:#000000;letter-spacing:normal;word-spacing:normal;text-transform:none;direction:ltr;block-progression:tb;writing-mode:lr-tb;baseline-shift:baseline;text-anchor:start;white-space:normal;clip-rule:nonzero;display:inline;overflow:visible;visibility:visible;opacity:1;isolation:auto;mix-blend-mode:normal;color-interpolation:sRGB;color-interpolation-filters:linearRGB;solid-color:#000000;solid-opacity:1;fill:#f9f9f9;fill-opacity:1;fill-rule:nonzero;stroke:none;stroke-width:1;stroke-linecap:butt;stroke-linejoin:miter;stroke-miterlimit:4.0999999;stroke-dasharray:none;stroke-dashoffset:0;stroke-opacity:1;color-rendering:auto;image-rendering:auto;shape-rendering:auto;text-rendering:auto;enable-background:accumulate" />
                    </g>
                </g>
            </g>
        </svg>
        <h3>Преведете страницата</h3>
    </div>
    <div id="google_translate_element"></div>
</div>

@include('partials.footer')

<!-- jQuery and bootstrap -->
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
        integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous">
</script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2.1/js/bootstrap.min.js"
        integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous">
</script>
<!-- FancyBox -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"
        integrity="sha512-uURl+ZXMBrF4AwGaWmEetzrd+J5/8NRkWAvJx5sbPSSuOb0bZLqf+tOzniObO00BjHa/dD7gub9oCGMLPQHtQA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<!-- Slick slider -->
<script type="text/javascript" src="//cdn.jsdelivr.net/gh/kenwheeler/slick@1.8.1/slick/slick.min.js"></script>
<!-- Alerts -->
<script src="{{ asset('js/others.js') }}"></script>
{{-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> --}}
<!-- Lazy loading  -->
<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery.lazy/1.7.9/jquery.lazy.min.js"></script>
<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery.lazy/1.7.9/jquery.lazy.plugins.min.js">
</script>

<!-- Custom JS -->
<script src="{{ asset('js/globals.js?v=4.5.8') }}"></script>

@stack('scripts')

<!-- Main vue -->
<script src="{{ asset('js/app.js?v=4.5.5') }}"></script>
@stack('vue-scripts')

<script>
    var loadDeferredStyles = function() {
        var addStylesNode = document.getElementById("deferred-styles");

        if (addStylesNode) {
            var replacement = document.createElement("div");
            replacement.innerHTML = addStylesNode.textContent;
            document.body.appendChild(replacement)
            addStylesNode.parentElement.removeChild(addStylesNode);
        }
    };

    var raf = window.requestAnimationFrame || window.mozRequestAnimationFrame || window.webkitRequestAnimationFrame ||
        window.msRequestAnimationFrame;
    if (raf) raf(function() {
        window.setTimeout(loadDeferredStyles, 0);
    });
    else window.addEventListener("load", loadDeferredStyles);
</script>

@if (!isB2b())
    <!-- Messenger Chat Plugin Code -->
    <div id="fb-root"></div>

    <!-- Your Chat Plugin code -->
    <div id="fb-customer-chat" class="fb-customerchat">
    </div>

    <script>
        var chatbox = document.getElementById('fb-customer-chat');
        chatbox.setAttribute("page_id", "1079397702104446");
        chatbox.setAttribute("attribution", "biz_inbox");
    </script>

    <!-- Your SDK code -->
    <script>
        $(document).ready(function() {
            setTimeout(loadFb, 5000)

            function loadFb() {
                window.fbAsyncInit = function() {
                    FB.init({
                        xfbml: true,
                        version: 'v16.0'
                    });
                };

                (function(d, s, id) {
                    var js, fjs = d.getElementsByTagName(s)[0];
                    if (d.getElementById(id)) return;
                    js = d.createElement(s);
                    js.id = id;
                    js.src = 'https://connect.facebook.net/en_US/sdk/xfbml.customerchat.js';
                    fjs.parentNode.insertBefore(js, fjs);
                }(document, 'script', 'facebook-jssdk'));
            }
        })
    </script>
@endif

@if (isB2b())
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">
    </script>

    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                    pageLanguage: 'bg',
                    includedLanguages: 'en,el,ro,sr,mk,bg',
                    autoDisplay: false,
                    gaTrack: true,
                    gaId: 'UA-23386526-23'
                },
                'google_translate_element')
        }
    </script>
@endif
{{-- Google Tag Manager (noscript) --}}
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NVZLHD4" height="0" width="0" style="display:none; :hidden"></iframe></noscript>
{{-- End of google tag manager (noscript) --}}

</body>

</html>

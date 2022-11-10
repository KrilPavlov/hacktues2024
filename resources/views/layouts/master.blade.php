<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" prefix="og: http://ogp.me/ns#">
<head>
    @php
        $title = config('app.name') . ' :: ' . config('website.slogan');
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, maximum-scale=10.0, user-scalable=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
                new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
            j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
            'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-NVZLHD4');</script>
    <!-- End Google Tag Manager -->

    <!-- Meta Pixel Code -->
    <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
            n.callMethod.apply(n,arguments):n.queue.push(arguments)};
            if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
            n.queue=[];t=b.createElement(e);t.async=!0;
            t.src=v;s=b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t,s)}(window, document,'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '872783643158228');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
                   src="https://www.facebook.com/tr?id=872783643158228&ev=PageView&noscript=1"
        /></noscript>
    <!-- End Meta Pixel Code -->

    <!-- Yandex.Metrika counter -->
    <script type="text/javascript" >
        (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
            m[i].l=1*new Date();
            for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
            k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
        (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

        ym(85139683, "init", {
            clickmap:true,
            trackLinks:true,
            accurateTrackBounce:true,
            webvisor:true,
            ecommerce:"dataLayer"
        });
    </script>
    <noscript><div><img src="https://mc.yandex.ru/watch/85139683" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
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
    <meta name="copyright" content="Copyright &copy; {{ date('Y')  }} {{ config('app.name') }}, All rights reserved." />
    <meta name="owner" content="{{ config('app.name') }}" />
    <meta name="rating" content="general" />
    <meta name="audience" Content="all" />
    @section('meta_robots')
        <meta name="robots" content="{{ app()->environment() == 'production' ? 'index' : 'noindex' }}, follow" />
    @show
    <meta name="revisit-after" content="7 days" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="{{ '@'.config('app.name') }}" />
    <meta name="twitter:creator" content="{{ '@'.config('app.name') }}" />
    <meta name="twitter:title" content="@yield('title', $title)" />
    <meta name="twitter:description" content="@yield('description', config('website.description'))" />
    <meta name="twitter:image:alt" content="@yield('title', $title)" />
    <meta name="twitter:image" content="@yield('og_image', asset('Images/Others/social.jpg'))" />
    <meta property="fb:app_id" content="{{ config('website.fb_app_id') }}" />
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
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <!-- Slick -->
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/gh/kenwheeler/slick@1.8.1/slick/slick.css"/>
    <!-- FancyBox -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.css" integrity="sha512-nNlU0WK2QfKsuEmdcTwkeh+lhGs6uyOxuUs+n+0oXSYDok5qy0EI0lt01ZynHq6+p/tbgpZ7P+yUb+r71wqdXg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css/sweetalert.css') }}">
    <!-- Header css -->
    <link rel="stylesheet" href="{{ asset('css/header.css?v=3') }}">
    <!-- Footer css -->
    <link rel="stylesheet" href="{{ asset('css/footer.css?v=3') }}">
    <!-- Custom css  -->
    <link rel="stylesheet" href="{{ asset('css/maxauto.css?v=2') }}">

    @stack('head_styles')

    @stack('head_scripts')
</head>
<body>

@if(session()->has('success'))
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
    .alert-message  p {
        color: #048645;
    }
</style>
<style>
    a.item div.status {
    width: 60%;
    height: 3rem;
    }
    a.item div.info div.name {
        height: 5.5rem;
        overflow: hidden;
    }
    a.item div.price {
        height: 7rem;
        overflow: hidden;
    }
    .btn-cont-item  {
        display: flex;
        justify-content: space-between;
        width: 100%;
        margin-top: 1rem;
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
    }
    .btn-cont-item .outline  {
        padding: 1.2rem 1.2rem;
        margin-left: 0.5rem;
        width: 30%;
        pointer-events: auto;

    }
    .btn-cont-item .primary-btn.outline:hover svg path {
        fill: #ffffff !important;
    }
</style>

@if(isB2b())
<script>
    document.documentElement.style.setProperty('--primary', '#fe7804')
    document.documentElement.style.setProperty('--hovercolor', '#999')
</script>
@endif

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NVZLHD4" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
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
<div id="fb-root"></div>
    @include('partials.header')

    @yield('content')

<div id="google_translate_element"></div>

    @include('partials.footer')

    <!-- jQuery and bootstrap -->
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <!-- FancyBox -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js" integrity="sha512-uURl+ZXMBrF4AwGaWmEetzrd+J5/8NRkWAvJx5sbPSSuOb0bZLqf+tOzniObO00BjHa/dD7gub9oCGMLPQHtQA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- Slick slider -->
    <script type="text/javascript" src="//cdn.jsdelivr.net/gh/kenwheeler/slick@1.8.1/slick/slick.min.js"></script>
    <!-- Alerts -->
    <script src="{{ asset('js/others.js') }}"></script>
    {{-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>--}}
    <!-- Lazy loading  -->
    <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery.lazy/1.7.9/jquery.lazy.min.js"></script>
    <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery.lazy/1.7.9/jquery.lazy.plugins.min.js"></script>

    <!-- Custom JS -->
    <script src="{{ asset('js/globals.js?v=5.5') }}"></script>
    {{-- <script src="{{ asset('js/jquery.flurry.js') }}"></script> --}}


    @stack('scripts')

    <!-- Main vue -->
    <script src="{{ asset('js/app.js?v=4.2') }}"></script>
    @stack('vue-scripts')

    <script>
        @if(true)
            document.oncontextmenu = new Function("return false;");
        @endif
        var loadDeferredStyles = function(){
            var addStylesNode = document.getElementById("deferred-styles");

            if (addStylesNode) {
                var replacement = document.createElement("div");
                replacement.innerHTML = addStylesNode.textContent;
                document.body.appendChild(replacement)
                addStylesNode.parentElement.removeChild(addStylesNode);
            }
        };

        var raf = window.requestAnimationFrame || window.mozRequestAnimationFrame || window.webkitRequestAnimationFrame || window.msRequestAnimationFrame;
        if(raf) raf(function(){ window.setTimeout(loadDeferredStyles, 0); });
        else window.addEventListener("load", loadDeferredStyles);
    </script>

    @if(isOpen() && !isB2b())
        <div class="fb-customerchat" attribution="setup_tool" page_id="1079397702104446" theme_color="#c30027" logged_in_greeting="Здравей, можем ли да ти помогнем?" logged_out_greeting="Здравей, ще отговорим на всичките ти въпроси, задай ги сега?" greeting_dialog_display="hide"></div>
    @endif
    @if(!isB2b())
    <script>
        $(document).ready(function() {
            setTimeout(loadFb, 5000)

            function loadFb() {
                window.fbAsyncInit = function(){
                    FB.init({ appId : "570833946803966", cookie : true, xfbml : true, version : "v5.0" });
                    FB.AppEvents.logPageView();
                };

                (function(d, s, id){
                    var js, fjs = d.getElementsByTagName(s)[0];
                    if (d.getElementById(id)) {return;}
                    js = d.createElement(s); js.id = id;
                    js.src = "https://connect.facebook.net/en_US/sdk/xfbml.customerchat.js";
                    js.async = true;
                    fjs.parentNode.insertBefore(js, fjs);
                }(document, "script", "facebook-jssdk"));

                // console.log('load fb')
            }
        })

    </script>
    @endif
    @if(isB2b())
        <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

        <script type="text/javascript">
            function googleTranslateElementInit() {
                new google.translate.TranslateElement({
                    pageLanguage: 'bg',
                    includedLanguages: 'en,el,ro,sr,mk',
                    autoDisplay: false,
                    gaTrack: true,
                    gaId: 'UA-23386526-25'
                },
                'google_translate_element')
            }
        </script>
    @endif
</body>

</html>

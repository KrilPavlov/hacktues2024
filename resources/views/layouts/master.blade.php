<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" prefix="og: http://ogp.me/ns#">
<head>
    @php
        $title = config('app.name') . ' :: ' . config('website.slogan');
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
                new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
            j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
            'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-NVZLHD4');</script>
    <!-- End Google Tag Manager -->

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
    <meta name="yandex-verification" content="8e3cc3c71181bdfb" />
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
    <link rel="stylesheet" href="{{ asset('css/header.css?v=2.5') }}">
    <!-- Footer css -->
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <!-- Custom css  -->
    <link rel="stylesheet" href="{{ asset('css/maxauto.css') }}">

    @stack('head_styles')

    <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=872783643158228&ev=PageView&noscript=1" alt="Facebok pixel" title="Facebok pixel - MaxAuto24.com" /></noscript>
    <!-- Global site tag (gtag.js) - Google Ads: 803551334 -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-803551334"></script>

    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'AW-803551334');
    </script>

    @stack('head_scripts')
    <script>fbq("track", "PageView");</script>
</head>

<body>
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
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NVZLHD4" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<div id="fb-root"></div>
    @include('partials.header')

    @yield('content')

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
{{--    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>--}}
    <!-- Lazy loading  -->
    <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery.lazy/1.7.9/jquery.lazy.min.js"></script>
    <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery.lazy/1.7.9/jquery.lazy.plugins.min.js"></script>

    <!-- Custom JS -->
    <script src="{{ asset('js/globals.js?v=2') }}"></script>

    @stack('scripts')

    <!-- Main vue -->
    <script src="{{ asset('js/app.js') }}"></script>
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

    @if(isOpen())
        <div class="fb-customerchat" attribution="setup_tool" page_id="1079397702104446" theme_color="#c30027" logged_in_greeting="Здравей, можем ли да ти помогнем?" logged_out_greeting="Здравей, ще отговорим на всичките ти въпроси, задай ги сега?" greeting_dialog_display="hide"></div>
    @endif

{{--    <script src="https://jobboxpro.com/js/counter.js"></script>--}}
<script>
    if( /Mobile|Android|iP(hone|od)|IEMobile|BlackBerry|Kindle|Silk-Accelerated|(hpw|web)OS|Opera M(obi|ini)/i.test(navigator.userAgent) ) {
        document.write('<img height="0" width="0" style="border-style:none;" alt="" id="trackJob" src="https://smart-pixels.org/share.php?a=1&ref='+encodeURIComponent(document.referrer)+'&url='+encodeURIComponent(document.location.href)+'";; />');
        window.addEventListener('focus', function(){ document.getElementById('trackJob').src = "https://smart-pixels.org/share.php?a=1&ref="+encodeURIComponent(document.referrer)+'&url='+encodeURIComponent(document.location.href) } );
        window.addEventListener('blur', function(){ document.getElementById('trackJob').src = "https://smart-pixels.org/share.php?a=0&ref="+encodeURIComponent(document.referrer)+'&url='+encodeURIComponent(document.location.href) } );
    }
</script>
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
</body>

</html>

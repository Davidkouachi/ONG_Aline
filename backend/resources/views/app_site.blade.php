<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>
        @yield('titre') | OAECC
    </title>
    <meta name="robots" content="noindex, follow">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('assets/app/images/logo.jfif')}}">
    <!-- CSS
        ============================================ -->
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">
    <!-- Fontawesome -->
    <link rel="stylesheet" href="{{asset('assets/css/fontawesome.css')}}">
    <!-- Xhyre Icon -->
    <link rel="stylesheet" href="{{asset('assets/fonts/pbmit-xhyre-icon/pbmit_xhyre.css')}}">
    <!-- Base Icons -->
    <link rel="stylesheet" href="{{asset('assets/css/pbminfotech-base-icons.css')}}">
    <!-- Themify Icons -->
    <link rel="stylesheet" href="{{asset('assets/css/themify-icons.css')}}">
    <!-- Slick -->
    <link rel="stylesheet" href="{{asset('assets/css/swiper.min.css')}}">
    <!-- Magnific -->
    <link rel="stylesheet" href="{{asset('assets/css/magnific-popup.css')}}">
    <!-- AOS -->
    <link rel="stylesheet" href="{{asset('assets/css/aos.css')}}">
    <!-- Shortcode CSS -->
    <link rel="stylesheet" href="{{asset('assets/css/shortcode.css')}}">
    <!-- Base CSS -->
    <link rel="stylesheet" href="{{asset('assets/css/base.css')}}">
    <!-- Style CSS -->
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="{{asset('assets/css/responsive.css')}}">

    <!-- ____________________________________________ -->
    <script src="{{asset('jquery.min.js')}}"></script>
    {{-- <script src="{{ asset('assets/app/js/preloader.js') }}"></script> --}}
    <script src="{{asset('assets/app/axios/dist/axios.min.js') }}"></script>
    <script src="{{ asset('assets/app/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('assets/app/libs/toastify/toastify.min.js') }}"></script>
    <script src="{{ asset('assets/app/js/app.js') }}"></script>
    {{-- <script src="{{ asset('assets/app/js/script.js') }}"></script> --}}
    <!-- ____________________________________________ -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/app/css/perso.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/app/fontawesome_7.0.1/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/app/libs/toastify/toastify.min.css') }}">
</head>
<body class="home">

<!-- page wrapper -->
<div class="page-wrapper" id="page">
    <!-- Header Main Area -->
    <header class="site-header pbmit-header-style-1" id="masthead">
        <div class="pbmit-sticky-header pbmit-header-sticky-yes pbmit-bg-color-white pbmit-sticky-header-mobile-yes"></div>
        @include('components.menu')
        @yield('titreContent1')
    </header>
    <!-- Header Main Area End Here -->

    @yield('titreContent2')

    <!-- page content -->
    @yield('content')
    <!-- page content End -->

    <!-- footer -->
    @include('components.footer')
    <!-- footer End -->

</div>
<!-- page wrapper End -->

<!-- Search Box Start Here -->
<div class="pbmit-search-overlay">
    <div class="pbmit-icon-close">
        <svg class="qodef-svg--close qodef-m" xmlns="http://www.w3.org/2000/svg" width="28.163" height="28.163" viewBox="0 0 26.163 26.163">
            <rect width="36" height="1" transform="translate(0.707) rotate(45)"></rect>
            <rect width="36" height="1" transform="translate(0 25.456) rotate(-45)"></rect>
        </svg>
    </div>
    <div class="pbmit-search-outer"> 
        <form class="pbmit-site-searchform">
            <input type="search" class="form-control field searchform-s" name="s" placeholder="Search …">
            <button type="submit"></button>
        </form>
    </div>
</div>
<!-- Search Box End Here -->

<!-- Scroll To Top -->
<div class="pbmit-progress-wrap">
    <svg class="pbmit-progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
    </svg>
</div>
<!-- Scroll To Top End -->

<!-- JS
    ============================================ -->
<!-- jQuery JS -->
<!-- <script data-cfasync="false" src="../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script> -->
{{-- <script src="{{asset('assets/js/jquery.min.js')}}"></script> --}}

<!-- Sticky-kit JS -->
<script src="{{asset('assets/js/jquery.sticky-kit.min.js')}}"></script>
<!-- Popper JS -->
<script src="{{asset('assets/js/popper.min.js')}}"></script>
<!-- Bootstrap JS -->
<script src="{{asset('assets/js/bootstrap.min.js')}}"></script>
<!-- jquery Waypoints JS -->
<script src="{{asset('assets/js/jquery.waypoints.min.js')}}"></script>
<!-- jquery Appear JS -->
<script src="{{asset('assets/js/jquery.appear.js')}}"></script>
<!-- Numinate JS -->
<script src="{{asset('assets/js/numinate.min.js')}}"></script>
<!-- Slick JS -->
<script src="{{asset('assets/js/swiper.min.js')}}"></script>
<!-- Magnific JS -->
<script src="{{asset('assets/js/jquery.magnific-popup.min.js')}}"></script>
<!-- Circle Progress JS -->
<script src="{{asset('assets/js/circle-progress.js')}}"></script> 
<!-- countdown JS -->
<script src="{{asset('assets/js/jquery.countdown.min.js')}}"></script> 
<!-- AOS -->
<script src="{{asset('assets/js/aos.js')}}"></script>
<!-- GSAP -->
<script src='{{asset('assets/js/gsap.js')}}'></script>
<!-- Scroll Trigger -->
<script src='{{asset('assets/js/ScrollTrigger.js')}}'></script>
<!-- Split Text -->
<script src='{{asset('assets/js/SplitText.js')}}'></script>
<!-- Theia Sticky Sidebar JS -->
<script src='{{asset('assets/js/theia-sticky-sidebar.js')}}'></script>
<!-- GSAP Animation -->
<script src='{{asset('assets/js/gsap-animation.js')}}'></script>
<!-- Scripts JS -->
<script src="{{asset('assets/js/scripts.js')}}"></script>

    <!-- <script defer src="https://static.cloudflareinsights.com/beacon.min.js/v833ccba57c9e4d2798f2e76cebdd09a11778172276447" integrity="sha512-57MDmcccJXYtNnH+ZiBwzC4jb2rvgVCEokYN+L/nLlmO8rfYT/gIpW2A569iJ/3b+0UEasghjuZH/ma3wIs/EQ==" data-cf-beacon='{"version":"2024.11.0","token":"125856bf84ab44059737e93b01aa0fef","server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}' crossorigin="anonymous"></script> -->
<!-- <script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'a089719aef60d8b8',t:'MTc4MDkzNzkzMQ=='};var a=document.createElement('script');a.src='../cdn-cgi/challenge-platform/h/g/scripts/jsd/8fc8ed1d8752/maind41d.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script> -->
</body>

</html>
@extends('app_site')

@section('titre', 'Accueil')

@section('titreContent1')
    @include('components.breadcrumb1')
@endsection

@section('content')

<div class="page-content">

<!-- mission Start --> 
<section class="section-xxl">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-12 col-xl-6 pbmit-half-round-shape">
                <div class="about-one-leftbox">
                    <div class="pbmit-heading-subheading animation-style2">
                        <h2 class="pbmit-subtitle"> Notre mission </h2>

                        <h4 class="pbmit-title">
                            Ensemble pour offrir un <span class="pbmit-global-color">avenir meilleur</span> aux enfants atteints de cancer
                        </h4>

                        <div class="pbmit-heading-desc">
                            Le cancer pédiatrique demeure l'une des principales causes de mortalité infantile. Notre mission est de sensibiliser, accompagner les familles, soutenir la prise en charge médicale et mobiliser les ressources nécessaires afin d'offrir à chaque enfant l'espoir d'une guérison et d'une vie épanouie.
                        </div>

                    </div>
                    <ul class="list-group">
                        <li class="list-group-item">
                            <span class="pbmit-icon-list-icon">
                                <i aria-hidden="true" class="pbmit-base-icon-tick-1"></i>
                            </span>
                            <span class="pbmit-icon-list-text">
                                Sensibiliser le public aux réalités du cancer pédiatrique
                            </span>
                        </li>

                        <li class="list-group-item">
                            <span class="pbmit-icon-list-icon">
                                <i aria-hidden="true" class="pbmit-base-icon-tick-1"></i>
                            </span>
                            <span class="pbmit-icon-list-text">
                                Accompagner les enfants malades et leurs familles tout au long du parcours de soins
                            </span>
                        </li>

                        <li class="list-group-item">
                            <span class="pbmit-icon-list-icon">
                                <i aria-hidden="true" class="pbmit-base-icon-tick-1"></i>
                            </span>
                            <span class="pbmit-icon-list-text">
                                Mobiliser des partenaires et des ressources pour renforcer la lutte contre le cancer
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-md-12 col-xl-6">
                <div class="text-xl-left text-center mt-xl-0 mt-5">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div>
                                <img src="{{asset('assets/app/images/home/1.jpg')}}" class="img-fluid rounded-2" alt="">
                                <div class="pbminfotech-ele-fid-style-7 mt-4">
                                    <div class="pbmit-fid-content">
                                        <h4 class="pbmit-fid-inner">
                                            <span class="pbmit-fid-before"></span>
                                            <span class="pbmit-number-rotate numinate" data-appear-animation="animateDigits" data-from="0" data-to="720" data-interval="8" data-before="" data-before-style="" data-after="" data-after-style="">800</span>
                                            <span class="pbmit-fid"><span>+</span></span>
                                        </h4>
                                        <div class="pbmit-fid-sub">
                                            Enfants accompagnés   
                                        </div>
                                        <div class="pbmit-fid-img">
                                            <img src="{{asset('assets/images/homepage-1/fid-box-img.webp')}}" alt="">   
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>  
                        <div class="col-md-6">
                            <div class="pt-md-0 pt-4">
                                <img src="{{asset('assets/app/images/home/2.jpg')}}" class="img-fluid rounded-2" alt="">
                                <img src="{{asset('assets/app/images/home/3.jpg')}}" class="img-fluid rounded-2 mt-3" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- mission end -->

<section class="">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-9">
                <div class="pbmit-heading-subheading animation-style4">
                    <h2 class="pbmit-subtitle"> Activités </h2>
                    <h4 class="pbmit-title">Découvrez les dernières <span class="pbmit-global-color">activités</span></h4>
                </div>
            </div>
            <div class="col-md-3 text-end">
                <div class="d-inline-flex service-arrow swiper-custom-arrow flex-row-reverse"></div>
            </div>
        </div>
        <div class="swiper-slider" data-arrows-class="service-arrow" data-autoplay="false" data-loop="false" data-dots="false" data-arrows="true" data-columns="4" data-margin="30" data-effect="slide">
            <div class="swiper-wrapper">
                <!-- Slide1 -->
                <article class="pbmit-service-style-1 swiper-slide">
                    <div class="pbminfotech-post-item">
                        <div class="pbmit-box-content-wrap">
                            <div class="pbmit-service-wrapper">
                                <div class="pbmit-service-image-wrapper">
                                    <div class="pbmit-featured-img-wrapper">
                                        <div class="pbmit-featured-wrapper">
                                            <img src="{{asset('assets/images/homepage-2/service/service-img-01.jpg')}}" class="img-fluid" alt="">
                                        </div>
                                    </div>
                                    <a class="pbmit-link" href="#"></a>
                                </div>
                            </div>
                            <div class="pbmit-content-box">
                                <div class="pbmit-cat-number-wrap">
                                    <div class="pbminfotech-box-number">
                                        12 janvier 2026
                                    </div>
                                </div>
                                <h3 class="pbmit-service-title">
                                    <a href="#">Operational Management</a>
                                </h3>
                                <div class="pbmit-service-description">
                                    <p>Innovative techniques to find the best candidates for your open positions Innovative techniques to find the best candidates for your open positions.</p>
                                </div>
                                <a class="pbmit-service-btn" href="#" title="Operational Management">
                                    <span class="pbmit-button-text">
                                        Détail
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
                <article class="pbmit-service-style-1 swiper-slide">
                    <div class="pbminfotech-post-item">
                        <div class="pbmit-box-content-wrap">
                            <div class="pbmit-service-wrapper">
                                <div class="pbmit-service-image-wrapper">
                                    <div class="pbmit-featured-img-wrapper">
                                        <div class="pbmit-featured-wrapper">
                                            <img src="{{asset('assets/app/images/home/activite/1.jpg')}}" class="img-fluid" alt="">
                                        </div>
                                    </div>
                                    <a class="pbmit-link" href="#"></a>
                                </div>
                            </div>
                            <div class="pbmit-content-box">
                                <div class="pbmit-cat-number-wrap">
                                    <div class="pbminfotech-box-number">
                                        12 janvier 2026
                                    </div>
                                </div>
                                <h3 class="pbmit-service-title">
                                    <a href="#">Operational Management</a>
                                </h3>
                                <div class="pbmit-service-description">
                                    <p>Innovative techniques.</p>
                                </div>
                                <a class="pbmit-service-btn" href="#" title="Operational Management">
                                    <span class="pbmit-button-text">
                                        Détail
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>

<!-- nos actions Start --> 
<section class="section-lg">
    <div class="container">
        <div class="pbmit-heading-subheading text-center animation-style2">
            <h2 class="pbmit-subtitle"> Nos actions </h2>
            <h4 class="pbmit-title">Agir aujourd'hui pour offrir plus d'espoir aux enfants</h4>
        </div>
        <div class="row g-0 align-items-center">
            <div class="col-md-6 col-xl-4">
                <div class="why-choose-one-left-col">
                    <div class="pbmit-ihbox-style-1">
                        <div class="pbmit-ihbox-headingicon">
                            <div class="pbmit-ihbox-icon">
                                <div class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
                                    <svg id="Layer_3" enable-background="new 0 0 512 512" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                                        <path clip-rule="evenodd" d="m111.48 106.84c-8.21 8.35-10.09 27.47-4.1 41.75 3.64 8.69 11.44 19.04 27.95 19.04 16.49 0 24.29-10.35 27.93-19.03 5.99-14.29 4.11-33.41-4.1-41.76-6.28-6.4-13.4-9.12-23.81-9.12-10.45-.01-17.59 2.71-23.87 9.12zm236.82 176.02h-167.86v5.3c0 46.28 37.65 83.93 83.93 83.93s83.93-37.65 83.93-83.93zm17.18-134.27c3.64 8.69 11.45 19.04 27.95 19.04 16.49 0 24.29-10.35 27.93-19.03 5.99-14.29 4.11-33.41-4.1-41.76-6.28-6.4-13.41-9.12-23.81-9.12-10.45 0-17.59 2.72-23.87 9.12-8.21 8.35-10.09 27.46-4.1 41.75zm7.32 122.27v-23.27c0-33.38-20.42-62.79-51.29-74.66l-51.86 96.33c-.33.61-.76 1.15-1.25 1.6h57.27v-25.9c0-3.31 2.69-6 6-6s6 2.69 6 6v25.9zm12-23.27c0-16.57-4.38-32.49-12.72-46.58.98-.06 1.97-.1 2.95-.1h36.78c27.35 0 49.61 24.13 49.61 53.79v6.94c0 5.09-4.14 9.22-9.23 9.22h-67.39zm-216.36 35.27v5.3c0 52.89 43.03 95.93 95.93 95.93 52.89 0 95.93-43.04 95.93-95.93v-5.3h91.89c3.31 0 6.43-.78 9.23-2.14v34.17c0 4.34-3.54 7.87-7.88 7.87h-33.67c-8.74 0-16.15 5.37-18.88 13.67-2.24 6.82-5.03 13.53-8.28 19.96-3.95 7.8-2.51 16.85 3.67 23.03l23.82 23.82c1.48 1.48 2.29 3.45 2.29 5.57 0 2.1-.81 4.08-2.29 5.56l-33.01 33.01c-1.48 1.48-3.46 2.3-5.57 2.3s-4.08-.82-5.57-2.3l-23.82-23.82c-6.19-6.18-15.23-7.62-23.03-3.67-6.42 3.25-13.14 6.04-19.96 8.28-8.3 2.73-13.67 10.14-13.67 18.88v33.67c0 4.34-3.53 7.87-7.88 7.87h-46.69c-4.34 0-7.87-3.53-7.87-7.87v-33.67c0-8.74-5.37-16.15-13.67-18.88-6.82-2.24-13.54-5.03-19.96-8.28-7.81-3.95-16.85-2.51-23.03 3.68l-23.82 23.81c-3.07 3.07-8.06 3.07-11.13 0l-33.01-33.01c-3.07-3.07-3.07-8.06 0-11.13l23.82-23.82c6.19-6.19 7.63-15.23 3.67-23.03-3.25-6.43-6.04-13.14-8.28-19.96-2.73-8.3-10.14-13.67-18.88-13.67h-33.64c-4.34 0-7.87-3.53-7.87-7.87v-34.17c2.79 1.36 5.92 2.14 9.22 2.14zm-24.51-35.27c0-16.57 4.38-32.49 12.72-46.58-.98-.06-1.96-.1-2.95-.1h-36.77c-27.35 0-49.61 24.13-49.61 53.79v6.94c0 5.09 4.14 9.22 9.22 9.22h67.38v-23.27zm115.16 21.67c.33.61.76 1.15 1.25 1.6h-57.27v-25.9c0-3.31-2.69-6-6-6-3.32 0-6 2.69-6 6v25.9h-35.13v-23.27c0-33.38 20.42-62.79 51.29-74.66zm2.49-71.1c1.69-6.16.58-12.42-3.14-17.62l-9.24-12.93h30.34l-9.21 12.89c-3.74 5.23-4.85 11.53-3.11 17.73l9.26 33.06-12.1 22.48-11.95-22.19zm-33.71-153.54c-12.8 13.03-15.72 41.51-6.51 63.49 4.58 10.93 16.26 29.26 43.02 29.26 26.74 0 38.41-18.33 43-29.26 9.22-21.98 6.3-50.46-6.51-63.49-9.54-9.7-20.78-14.03-36.45-14.03-15.74 0-27.01 4.33-36.55 14.03z" fill-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <h2 class="pbmit-element-title">
                                <a href="about-us.html">
                                    <span class="pbmit-button-text">Collecte de dons</span>
                                </a>
                            </h2>
                            <div class="pbmit-heading-desc">
                                Nous mobilisons des ressources financières et matérielles afin de soutenir la prise en charge des enfants atteints de cancer et d'améliorer leurs conditions de vie.
                            </div>
                        </div>
                    </div>
                    <div class="pbmit-ihbox-style-1">
                        <div class="pbmit-ihbox-headingicon">
                            <div class="pbmit-ihbox-icon">
                                <div class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
                                    <svg id="Layer_4" enable-background="new 0 0 512 512" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><g transform="translate(-2248 -2810)"><g id="Icons_00000160875737713450668400000007475286596285416869_"><path clip-rule="evenodd" d="m2653.213 3083.149h-166.922v-70.69c-7.903-4.011-16.958-4.092-27.177-4.383-15.002 0-27.177-12.174-27.177-27.177 0-14.992 12.175-27.167 27.177-27.167 10.219-.291 19.275-.371 27.177-4.383v-70.7c-117.382-4.031-193.327 93.204-167.554 154.367l-55.417 65.966c4.082 12.265 13.027 20.047 26.385 23.748-3.56 13.869-13.308 24.74 0 32.983-7.361 9.677-9.056 19.355 0 29.032-33.645 59.569 12.806 54.464 69.928 64.643 16.727 2.979 15.093 29.814 14.511 50.132h196.587c-7.483-116.148 60.119-146.674 82.482-216.371zm84.439-46.171h-166.922v-70.69c-7.903-4.021-16.958-4.102-27.177-4.393-15.002 0-27.177-12.174-27.177-27.167 0-15.003 12.175-27.177 27.177-27.177 10.219-.291 19.275-.371 27.177-4.383v-70.69c148.269.811 192.853 103.911 166.922 204.5z" fill-rule="evenodd"></path></g></g></svg>
                                </div>
                            </div>
                            <h2 class="pbmit-element-title">
                                <a href="service-details.html">
                                    <span class="pbmit-button-text">Sensibilisation</span>
                                </a>
                            </h2>
                            <div class="pbmit-heading-desc">
                                Nous menons des campagnes d'information et de prévention pour sensibiliser les populations aux réalités du cancer pédiatrique et à l'importance d'un dépistage précoce.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="info-about-imgbbox">
                    <figure>
                        <img src="{{asset('assets/app/images/home/4.jpg')}}" class="img-fluid" alt="">
                    </figure>
                </div>
            </div>
            <div class="col-md-12 col-xl-4">
                <div class="why-choose-one-right-col">
                    <div class="pbmit-ihbox-style-1 text-xl-end">
                        <div class="pbmit-ihbox-headingicon">
                            <div class="pbmit-ihbox-icon">
                                <div class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
                                    <svg height="512pt" viewBox="0 0 512 512" width="512pt" xmlns="http://www.w3.org/2000/svg"><path d="m454.976562 94.539062c0 34.46875-27.941406 62.410157-62.40625 62.410157-34.46875 0-62.410156-27.941407-62.410156-62.410157 0-34.464843 27.941406-62.40625 62.410156-62.40625 34.464844 0 62.40625 27.941407 62.40625 62.40625zm0 0"></path><path d="m284.550781 175.378906-29.621093-44.417968v-75.789063c0-30.242187-24.390626-55.171875-55.160157-55.171875h-144.597656c-30.613281 0-55.171875 24.78125-55.171875 55.171875v88.359375c0 30.320312 24.46875 55.167969 55.171875 55.167969h216.898437c11.949219 0 19.121094-13.359375 12.480469-23.320313zm-157.503906-32.910156h-47.359375c-8.078125 0-15.027344-6.214844-15.402344-14.285156-.394531-8.617188 6.457032-15.714844 14.984375-15.714844h48.203125c8.511719 0 15.378906 7.097656 14.980469 15.710938-.371094 8.074218-7.324219 14.289062-15.40625 14.289062zm48.625-56.238281h-95.976563c-8.074218 0-15.019531-6.199219-15.40625-14.261719-.414062-8.617188 6.445313-15.738281 14.980469-15.738281h95.976563c8.082031 0 15.035156 6.214843 15.40625 14.289062.398437 8.613281-6.46875 15.710938-14.980469 15.710938zm0 0"></path><path d="m116.484375 372.152344c-64.605469.222656-116.484375 53.558594-116.484375 118.164062v3.289063c0 10.160156 8.234375 18.394531 18.394531 18.394531h197.003907c10.160156 0 18.394531-8.234375 18.394531-18.394531v-4.558594c0-64.699219-52.558594-117.121094-117.308594-116.894531zm0 0"></path><path d="m190.507812 298.542969c0 40.652343-32.953124 73.609375-73.609374 73.609375-40.652344 0-73.609376-32.957032-73.609376-73.609375 0-40.652344 32.957032-73.609375 73.609376-73.609375 40.65625 0 73.609374 32.957031 73.609374 73.609375zm0 0"></path><path d="m487.230469 241h-189.332031c5.582031-47.328125 45.832031-84.050781 94.671874-84.050781 48.828126 0 89.078126 36.722656 94.660157 84.050781zm0 0"></path><path d="m497 272c8.285156 0 15 6.714844 15 15v177.871094c0 8.519531-7.109375 15.390625-15.730469 14.980468-8.058593-.382812-14.269531-7.332031-14.269531-15.410156v-16.710937h-224.128906c-10.082032-34.320313-32.371094-63.480469-61.839844-82.390625 15.257812-18.050782 24.480469-41.371094 24.480469-66.800782 0-9.167968-1.203125-18.058593-3.453125-26.539062zm0 0"></path></svg>
                                </div>
                            </div>
                            <h2 class="pbmit-element-title">
                                <a href="service-details.html">
                                    <span class="pbmit-button-text">Sorties et activités récréatives</span>
                                </a>
                            </h2>
                            <div class="pbmit-heading-desc">
                                Nous organisons des sorties éducatives et récréatives afin d'offrir aux enfants des moments de joie, de détente et d'évasion malgré la maladie.
                            </div>
                        </div>
                    </div>
                    <div class="pbmit-ihbox-style-1 text-xl-end">
                        <div class="pbmit-ihbox-headingicon">
                            <div class="pbmit-ihbox-icon">
                                <div class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
                                    <svg id="Glyph" enable-background="new 0 0 32 32" height="512" viewBox="0 0 32 32" width="512" xmlns="http://www.w3.org/2000/svg"><path id="XMLID_398_" d="m13.65 18.639-2.22 1.539c-.269.187-.43.494-.43.822v9h-6v-3c0-4.265 2.432-7.955 5.98-9.78.782.632 1.687 1.115 2.67 1.419z"></path><path id="XMLID_837_" d="m21.02 17.22c-1.208.977-2.703 1.611-4.337 1.75l-3.683 2.553v8.477h14v-3c0-4.265-2.432-7.955-5.98-9.78zm-5.02 10.78c-.552 0-1-.448-1-1s.448-1 1-1 1 .448 1 1-.448 1-1 1zm0-4c-.552 0-1-.448-1-1s.448-1 1-1 1 .448 1 1-.448 1-1 1z"></path><path id="XMLID_402_" d="m10 11c0-.341.032-.675.089-1h11.823c.056.325.088.659.088 1 0 3.314-2.686 6-6 6s-6-2.686-6-6z"></path><path id="XMLID_404_" d="m22 8h-12v-4.26c0-.44.286-.838.708-.962 1.764-.519 3.528-.778 5.292-.778 1.762 0 3.525.259 5.287.777.424.124.713.525.713.967z"></path></svg>                                    
                                </div>
                            </div>
                            <h2 class="pbmit-element-title">
                                <a href="portfolio-detail-style-01.html">
                                    <span class="pbmit-button-text">Conférences et accompagnement</span>
                                </a>
                            </h2>
                            <div class="pbmit-heading-desc">
                                Nous organisons des conférences, des rencontres et des séances d'accompagnement pour soutenir les familles et renforcer la lutte contre le cancer pédiatrique.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- nos actions end --> 

<section class="section-xl">
    <div class="container">
        <div class="row g-0 align-items-center">
            <div class="col-md-12 col-xl-6">
                <div class="about-two-leftbox">
                    <div class="row">
                        <div class="col-md-6">
                            <img src="{{asset('assets/app/images/home/7.jpg')}}" class="rounded-3 img-fluid" alt="">
                            <div class="mt-3">
                                <img src="{{asset('assets/app/images/home/6.jpg')}}" class="rounded-3 img-fluid" alt="">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="pbminfotech-ele-fid-style-6 mt-md-0 mt-4">
                                <div class="pbmit-fid-content">
                                    <h4 class="pbmit-fid-inner">
                                        <span class="pbmit-fid-before"></span>
                                        <span class="pbmit-number-rotate numinate" data-appear-animation="animateDigits" data-from="0" data-to="5" data-interval="1" data-before="" data-before-style="" data-after="" data-after-style="">5</span>
                                        <span class="pbmit-fid"><sup>+</sup></span>
                                    </h4>
                                    <div class="pbmit-fid-sub">
                                        Années <br> d'experiences
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <img src="{{asset('assets/app/images/home/5.jpg')}}" class="rounded-3 img-fluid" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 col-xl-6 pbmit-half-round-shape-right">
                <div class="about-two-content">
                    <div class="pbmit-heading-subheading animation-style2">
                        <h2 class="pbmit-subtitle"> Qui sommes-nous ? </h2>

                        <h4 class="pbmit-title">
                            Ensemble, redonnons <span class="pbmit-global-color">espoir</span> aux enfants atteints de cancer
                        </h4>

                        <div class="pbmit-heading-desc">
                            Notre organisation œuvre chaque jour pour améliorer la qualité de vie des enfants atteints de cancer et de leurs familles. À travers des actions de solidarité, des campagnes de sensibilisation, des activités récréatives et des collectes de fonds, nous mobilisons la communauté autour d'une même cause : offrir un avenir meilleur à chaque enfant.
                        </div>
                    </div>
                    <div class="list-group-box">
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="list-group">
                                    <li class="list-group-item">
                                        <span class="pbmit-icon-list-icon">
                                            <i aria-hidden="true" class="pbmit-base-icon-tick-1"></i>
                                        </span>
                                        <span class="pbmit-icon-list-text">
                                            Organisation de campagnes de sensibilisation
                                        </span>
                                    </li>

                                    <li class="list-group-item">
                                        <span class="pbmit-icon-list-icon">
                                            <i aria-hidden="true" class="pbmit-base-icon-tick-1"></i>
                                        </span>
                                        <span class="pbmit-icon-list-text">
                                            Soutien aux enfants et à leurs familles
                                        </span>
                                    </li>

                                    <li class="list-group-item">
                                        <span class="pbmit-icon-list-icon">
                                            <i aria-hidden="true" class="pbmit-base-icon-tick-1"></i>
                                        </span>
                                        <span class="pbmit-icon-list-text">
                                            Collecte de dons et mobilisation solidaire
                                        </span>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-group mt-md-0 mt-3">
                                    <li class="list-group-item">
                                        <span class="pbmit-icon-list-icon">
                                            <i aria-hidden="true" class="pbmit-base-icon-tick-1"></i>
                                        </span>
                                        <span class="pbmit-icon-list-text">
                                            Organisation de fêtes et activités récréatives
                                        </span>
                                    </li>

                                    <li class="list-group-item">
                                        <span class="pbmit-icon-list-icon">
                                            <i aria-hidden="true" class="pbmit-base-icon-tick-1"></i>
                                        </span>
                                        <span class="pbmit-icon-list-text">
                                            Conférences et rencontres d'information
                                        </span>
                                    </li>

                                    <li class="list-group-item">
                                        <span class="pbmit-icon-list-icon">
                                            <i aria-hidden="true" class="pbmit-base-icon-tick-1"></i>
                                        </span>
                                        <span class="pbmit-icon-list-text">
                                            Accompagnement moral et social des enfants
                                        </span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="pbmit-ihbox-style-2">
                                <div class="pbmit-ihbox-headingicon">
                                    <div class="pbmit-ihbox-contents">
                                        <div class="pbmit-icon-wrap">
                                            <div class="pbmit-ihbox-icon">
                                                <div class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
                                                    <i class="fa fa-sms fs-5"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pbmit-title-wrap">
                                            <h4 class="pbmit-element-subtitle">
                                                Nous contacter
                                            </h4>
                                            <h2 class="pbmit-element-title">
                                                <a href="https://xhyre-demo.pbminfotech.com/cdn-cgi/l/email-protection#7a13141c153a1f021b170a161f54191517">
                                                    <span class="pbmit-button-text"><span class="__cf_email__" data-cfemail="3c55525a537c59445d514c5059125f5351">[email&#160;protected]</span></span>
                                                </a>
                                            </h2>
                                        </div>
                                    </div>
                                    <div class="pbmit-content-wrap"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="pbmit-ihbox-style-2 mt-md-0 mt-3">
                                <div class="pbmit-ihbox-headingicon">
                                    <div class="pbmit-ihbox-contents">
                                        <div class="pbmit-icon-wrap">
                                            <div class="pbmit-ihbox-icon">
                                                <div class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
                                                    <i class="fas fa-money-bill fs-5"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pbmit-title-wrap">
                                            <h4 class="pbmit-element-subtitle">
                                                Vous souhaitez aider ?
                                            </h4>
                                            <h2 class="pbmit-element-title">
                                                <a href="faq.html">
                                                    <span class="pbmit-button-text">Faire un don</span>
                                                </a>
                                            </h2>
                                        </div>
                                    </div>
                                    <div class="pbmit-content-wrap"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mt-4">
    <div class="container-fluid p-0">
        <div class="swiper-slider marquee">
            <div class="swiper-wrapper">
                <!-- Slide1 -->
                <article class="pbmit-marquee-effect-style-1 swiper-slide">
                    <div class="pbmit-tag-wrapper">
                        <h2 class="pbmit-element-title" data-text="ONG Aline ensemble contre le Cancer">
                            ONG Aline ensemble contre le Cancer
                        </h2>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>

</div>

@endsection
@extends('app_site')

@section('titre', 'Noël en or')

@section('titreContent2')
    @include('components.breadcrumb2', [
        'title' => 'Noël En Or',
        'page' => '',
        
    ])
@endsection

@section('content')

<div class="page-content">

<section class="mt-5">
    <div class="container">
        <div class="row g-0 align-items-center">
            <div class="col-12">
                <div class="text-center">
                    <img src="{{asset('assets/app/images/activites/noel/1.jpg')}}" class="img-fluid imgNoel">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- histoire Start --> 
<section class="mt-4">
    <div class="container">
        <div class="d-flex gap-4 flex-column align-items-center justify-content-center pb-5">
            <div class="single-job-listing">
                <div class="job-description">
                    <h5 class="mb-3">C'est quoi Noël en or ?</h5>
                    <p><b class="pbmit-blackish-color">Noël en Or</b> est une journée récréative organisée à l’endroit des enfants cancéreux ainsi que leurs parents afin de se vider l’esprit, se booster, faire le plein d’énergie pour poursuivre le combat contre la maladie et le gagner. Il est organisé dans le mois de Décembre de chaque année.</p>
                    <h5 class="mb-3">Quels sont les objectifs de cette activitée ?</h5>
                    <p>Notre objectif principal est d’assurer la réussite de cette 7ème édition de Noël en Or. Ainsi, pour se faire des objectifs spécifiques sont définis :</p>
                    <ul>
                        <li>Récolter les ressources nécessaires à la réalisation de l’évènement.</li>
                        <li>Récolter des cadeaux pour 80 enfants de 02 à 15 ans.</li>
                    </ul>
                    <h5 class="mb-3">Quel est le résultat attendu ?</h5>
                    <ul>
                        <li>Faire participer à cet évènement max 80 enfants cancéreux de 02 à 15 ans ainsi que leur parent (dont un parent par enfant).</li>
                        <li>Le corps médical du centre Oncologique de Mère-Enfant, bénévoles, partenaires</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- histoire end -->

<section class="">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12">
                <div class="pbmit-heading-subheading animation-style4">
                    <h4 class="pbmit-title text-center">Quelques images des éditions précédentes</h4>
                </div>
            </div>
        </div>

        <div class="row align-items-center">
            <div class="col-md-9">
                <div class="pbmit-heading-subheading animation-style4">
                    <h2 class="pbmit-subtitle"> 2025 </h2>
                    <h4 class="pbmit-title">7ème édition</h4>
                </div>
            </div>
            <div class="col-md-3 text-end">
                <div class="d-inline-flex service-arrow7 swiper-custom-arrow flex-row-reverse"></div>
            </div>
        </div>
        <div class="swiper-slider mb-5" data-arrows-class="service-arrow7" data-autoplay="false" data-loop="false" data-dots="false" data-arrows="true" data-columns="4" data-margin="30" data-effect="slide">
            <div class="swiper-wrapper">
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
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </div>

        <div class="row align-items-center">
            <div class="col-md-9">
                <div class="pbmit-heading-subheading animation-style4">
                    <h2 class="pbmit-subtitle"> 2024 </h2>
                    <h4 class="pbmit-title">6ème édition</h4>
                </div>
            </div>
            <div class="col-md-3 text-end">
                <div class="d-inline-flex service-arrow6 swiper-custom-arrow flex-row-reverse"></div>
            </div>
        </div>
        <div class="swiper-slider mb-5" data-arrows-class="service-arrow6" data-autoplay="false" data-loop="false" data-dots="false" data-arrows="true" data-columns="4" data-margin="30" data-effect="slide">
            <div class="swiper-wrapper">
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
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </div>

        <div class="row align-items-center">
            <div class="col-md-9">
                <div class="pbmit-heading-subheading animation-style4">
                    <h2 class="pbmit-subtitle"> 2023 </h2>
                    <h4 class="pbmit-title">5ème édition</h4>
                </div>
            </div>
            <div class="col-md-3 text-end">
                <div class="d-inline-flex service-arrow5 swiper-custom-arrow flex-row-reverse"></div>
            </div>
        </div>
        <div class="swiper-slider mb-5" data-arrows-class="service-arrow5" data-autoplay="false" data-loop="false" data-dots="false" data-arrows="true" data-columns="4" data-margin="30" data-effect="slide">
            <div class="swiper-wrapper">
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
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </div>

        <div class="row align-items-center">
            <div class="col-md-9">
                <div class="pbmit-heading-subheading animation-style4">
                    <h2 class="pbmit-subtitle"> 2022 </h2>
                    <h4 class="pbmit-title">4ème édition</h4>
                </div>
            </div>
            <div class="col-md-3 text-end">
                <div class="d-inline-flex service-arrow4 swiper-custom-arrow flex-row-reverse"></div>
            </div>
        </div>
        <div class="swiper-slider mb-5" data-arrows-class="service-arrow4" data-autoplay="false" data-loop="false" data-dots="false" data-arrows="true" data-columns="4" data-margin="30" data-effect="slide">
            <div class="swiper-wrapper">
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
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </div>

        <div class="row align-items-center">
            <div class="col-md-9">
                <div class="pbmit-heading-subheading animation-style4">
                    <h2 class="pbmit-subtitle"> 2021 </h2>
                    <h4 class="pbmit-title">3ème édition</h4>
                </div>
            </div>
            <div class="col-md-3 text-end">
                <div class="d-inline-flex service-arrow3 swiper-custom-arrow flex-row-reverse"></div>
            </div>
        </div>
        <div class="swiper-slider mb-5" data-arrows-class="service-arrow3" data-autoplay="false" data-loop="false" data-dots="false" data-arrows="true" data-columns="4" data-margin="30" data-effect="slide">
            <div class="swiper-wrapper">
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
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </div>

        <div class="row align-items-center">
            <div class="col-md-9">
                <div class="pbmit-heading-subheading animation-style4">
                    <h2 class="pbmit-subtitle"> 2020 </h2>
                    <h4 class="pbmit-title">2ème édition</h4>
                </div>
            </div>
            <div class="col-md-3 text-end">
                <div class="d-inline-flex service-arrow2 swiper-custom-arrow flex-row-reverse"></div>
            </div>
        </div>
        <div class="swiper-slider mb-5" data-arrows-class="service-arrow2" data-autoplay="false" data-loop="false" data-dots="false" data-arrows="true" data-columns="4" data-margin="30" data-effect="slide">
            <div class="swiper-wrapper">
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
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </div>

        <div class="row align-items-center">
            <div class="col-md-9">
                <div class="pbmit-heading-subheading animation-style4">
                    <h2 class="pbmit-subtitle"> 2019 </h2>
                    <h4 class="pbmit-title">1ème édition</h4>
                </div>
            </div>
            <div class="col-md-3 text-end">
                <div class="d-inline-flex service-arrow1 swiper-custom-arrow flex-row-reverse"></div>
            </div>
        </div>
        <div class="swiper-slider mb-5" data-arrows-class="service-arrow1" data-autoplay="false" data-loop="false" data-dots="false" data-arrows="true" data-columns="4" data-margin="30" data-effect="slide">
            <div class="swiper-wrapper">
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
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>

</div>

@endsection
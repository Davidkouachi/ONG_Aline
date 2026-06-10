@extends('app_site')

@section('titre', 'Notre Equipe')

@section('content')

@include('components.breadcrumb', [
    'page' => 'Agence',
    'title' => 'Notre équipe',
])

<section class="team-three-section section-bg py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="section-header-three text-center">
                    <h6 class="top-reveal"></h6>
                    <h2>Rencontrez nos talents créatifs</h2>
                    <p class="title-animation">
                        Découvrez une équipe d’experts en économie sportive sur laquelle vous pouvez vous appuyer. Nous bâtissons la confiance grâce à une communication claire, une transparence totale et des résultats concrets.
                    </p>
                </div>
            </div>
        </div>
        {{-- <div class="row row-gap-4 justify-content-center">
            <div class="col-xl-3 col-lg-4 col-md-6 top-reveal ">
                <div class="team-two-slide__item">
                    <div class="team-img">
                        <img src="{{ asset('assets/app/images/notreEquipe/Christian-Cedric-Yao-.jpg') }}" alt="image">
                        <ul class="social-list">
                            <li>
                                <a href="https://www.facebook.com/" target="_blank">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.x.com/?lang=en" target="_blank">
                                    <i class="fa-brands fa-x-twitter"></i>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.instagram.com/" target="_blank">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="team-text">
                        <h5>
                            <a href="#">Christian Cédric Yao</a>
                        </h5>
                        <span>Associé Gérant, Directeur financier Responsable pôle management et carrières</span>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="row row-gap-4 justify-content-center mt-5" id="teamContainer"></div>
    </div>
</section>

<script src="{{ asset('assets/app/js/equipe.js') }}"></script>

@endsection
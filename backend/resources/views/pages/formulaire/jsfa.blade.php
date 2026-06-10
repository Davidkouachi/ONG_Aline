@extends('app_site')

@section('titre', 'Formulaire')

@section('content')

<div class="about-compnay section-spacing mt-0">
    <div class="container">
        <div class="row">
            <div class="col-12 d-flex flex-column gap-2 align-items-center justify-content-center mb-4" style="border-bottom: 1px solid #beafb0;padding: 1rem 1rem;">
                <img 
                    class="preview-img img-fluid mb-2 rounded"
                    style="max-height: 25rem; object-fit: cover;"
                    src="{{asset('storage/images/publication/1779077939_adda3462681aea92c61f12294f192c4b.jpg')}}"
                    data-src="{{asset('storage/images/publication/1779077939_adda3462681aea92c61f12294f192c4b.jpg')}}"
                    data-group="galerie-single"
                >
                <p class="title gras-600 text-black text-center fs-3 mt-2" >
                    - JSFA (Juventus Stage Football Abidjan) -
                </p>
            </div>
            <div class="col-lg-8 col-12 mb-5">
                <p class="title gras-600 text-black fs-3 mt-2" >
                    Formulaire d'inscription
                </p>
                <p class="title text-black fs-6 mb-5" style="margin-top:-1rem">
                    Inscrivez vous maintenant est soyez parmi les talents de demain !
                </p>
                <form method="POST" action="{{ route('contactNous') }}" class="p-0 bg-transparent text-dark contact-form">
                    @csrf

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label gras-600">Nom *</label>
                            <input type="text" name="name" class="form-control" placeholder="Votre nom" value="david">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label gras-600">Contact *</label>
                            <input type="text" name="phone" class="form-control phone-input" placeholder="Téléphone" value="+2145215151535">
                        </div>

                        <div class="col-12">
                            <label class="form-label gras-600">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="email@example.com" value="email@example.com">
                        </div>

                        <div class="col-12">
                            <label class="form-label gras-600">Message *</label>
                            <textarea name="message" class="form-control" rows="4" placeholder="Votre message...">hcg chgcsd csdiucg csguicgs csqyiu</textarea>
                        </div>

                        <div class="col-12 text-center mt-4">
                            <button type="submit" class="theme-button-one">
                                <span>Envoyer</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-lg-4 col-12">
                <div class="contact-box">

                    <div class="contact-header">
                        <h5>📍 Nous rendre visite</h5>
                        <p>
                            Pour toutes informations, veuillez vous rendre à notre point de représentation physique :
                        </p>
                        <ul class="contact-list">

                            <li>
                                <i class="fa-solid fa-location-dot"></i>
                                <a href="#">ABIDJAN - Cocody Val Doyen, Rue Booker Washington</a>
                            </li>

                            <li>
                                <i class="fa-solid fa-envelope"></i>
                                <a href="mailto:NSM@gmail.com">NSM@gmail.com</a>
                            </li>

                            <li>
                                <i class="fa-solid fa-phone"></i>
                                <a href="tel:+2250700120011">(+225) 07 00 120 011</a>
                            </li>

                            <li>
                                <i class="fa-solid fa-phone"></i>
                                <a href="tel:+2250100113131">(+225) 01 00 113 131</a>
                            </li>

                            <li>
                                <i class="fa-solid fa-clock"></i>
                                <a href="#">Lundi – Vendredi : 08h – 18h</a>
                            </li>

                        </ul>
                    </div>

                    <div class="map-container">
                        <iframe 
                            src="https://www.google.com/maps?q=5.333370,-4.000335&z=18&output=embed"
                            loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
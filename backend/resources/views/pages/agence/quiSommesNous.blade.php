@extends('app_site')

@section('titre', 'Qui Sommes-nous')

@section('content')

@include('components.breadcrumb', [
    'page' => 'Agence',
    'title' => 'Qui Sommes-nous ?',
])

<section class="services-details-section py-5">
    <div class="container">
        <div class="row row-gap-4">
            <div class="col-12">
                <div class="services-details-section__content">
                    <h2>Nero Sport Management — Révéler le potentiel, construire le succès</h2>
                    <p>Chez Nero Sport Management, nous croyons que chaque athlète possède un potentiel unique capable de dépasser les limites du terrain. Notre mission est d’accompagner les talents sportifs avec passion, professionnalisme et vision stratégique afin de transformer leurs ambitions en réussites durables.</p>
                    <p>Grâce à un accompagnement personnalisé, un réseau international solide et une expertise complète du management sportif, nous aidons les athlètes à franchir chaque étape importante de leur carrière. De la détection des opportunités à la négociation de contrats, en passant par le développement de l’image et la recherche de partenariats, nous mettons tout en œuvre pour créer un environnement propice à la performance et à l’épanouissement.</p>
                    <div class="sd-img">
                        <img src="{{ asset('assets/app/images/quisommesnous.png') }}" class="img-fluid preview-img"
                            data-src="{{ asset('assets/app/images/quisommesnous.png') }}"
                            data-group="galerie-1">
                    </div>
                    <h2>Une relation basée sur la confiance et l’excellence</h2>
                    <p>Notre force réside dans notre approche humaine et notre engagement à long terme auprès de chaque sportif. Plus qu’une agence, nous sommes un partenaire de confiance qui place les intérêts, les objectifs et le bien-être des athlètes au cœur de chaque décision.</p>
                    <p>Avec un réseau mondial d’agents, de clubs et de partenaires stratégiques, nous ouvrons les portes d’opportunités nationales et internationales afin de permettre à nos clients d’évoluer au plus haut niveau.</p>
                    <ul>
                        <li>Accompagner chaque athlète avec une stratégie sur mesure</li>
                        <li>Construire des carrières solides et durables</li>
                        <li>Valoriser l’image et le potentiel des sportifs</li>
                        <li>Développer des opportunités professionnelles à l’international</li>
                        <li>Garantir un suivi professionnel, humain et transparent</li>
                        <li>Favoriser l’excellence sur et en dehors du terrain</li>
                    </ul>
                    <h2>Notre vision</h2>
                    <p>Devenir une référence incontournable du management sportif en Afrique et à l’international, en créant un écosystème où les athlètes peuvent évoluer, performer et bâtir un avenir ambitieux et durable.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
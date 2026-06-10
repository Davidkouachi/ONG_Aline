@extends('app_site')

@section('titre', 'Détail')

@section('content')

@include('components.breadcrumb', [
    'page' => 'Publications',
    'title' => 'Détails',
])

<section class="blog-section py-5">
    <div class="container">
        <div class="row row-gap-4 event-detail">
            <div class="col-12">
                <div class="blog-area__details">
                    <div class="row row-gap-4">
                        <div class="col-lg-12 d-flex flex-column gap-2 align-items-center justify-content-center">
                            <img src="{{ $publication->image }}"
                                class="preview-img img-fluid mb-2 rounded"
                                data-src="{{ $publication->image }}"
                                data-group="galerie-1"
                                style="max-height: 20rem; object-fit: cover;">
                        </div>
                        <div class="col-lg-12 text-center">
                            <h4>{{ $publication->titre }}</h4>
                        </div>
<div class="col-lg-8 col-12 mt-5 detail">
    @if($publication->type_id === 1)
        @php
            $status = getEventStatus($publication->date_debut, $publication->date_fin);
        @endphp

        <p class="event-status {{ $status['status'] }}">
            {{ $status['label'] }}
        </p>
        <p class="mt-4">
            <strong>
                📅 Date : {{ formatEventDate($publication->date_debut, $publication->date_fin) }}
            </strong>
        </p>
        <p>
            <strong>
                🗺️ Lieu : {{ $publication->lieu}}
            </strong>
        </p>
        @if($publication->gratuit === 1)
            <div class="price gratuit" style="margin-top:20px;">
                <strong>Gratuit</strong>
            </div>
        @else
            <div class="price payant d-flex flex-column mb-2">
                <span class="mb-1" style="font-size: 1rem;">
                    Participation :
                    {{ formatPriceFcfa($publication->prix) }} Fcfa
                </span>
            </div>
            @if($paiements->count())

                <strong class="fs-6">
                    ( Paiement via
                    @foreach($paiements as $key => $p)
                        <span class="mt-1 paiement" >
                            {{ $p->libelle }}
                        </span>{{ !$loop->last ? ' • ' : '' }}
                    @endforeach
                    )
                </strong>

            @endif
        @endif
    @endif

    @foreach($blocks as $block)

        @if($block->type === 'title')

            <h4 style="line-height:1.2; color:#000; font-weight:700; margin-top:30px;">
                {{ $block->contenu }}
            </h4>

        @elseif($block->type === 'text')

            <p style="line-height:1.7; margin-top:15px;">
                {{ $block->contenu }}
            </p>

        @elseif($block->type === 'list')

            <ul class="listdetail" style="line-height:1.2; padding-left:18px;">

                @foreach($block->items as $index => $item)
                    <li class="gras-600 d-flex" >
                        {{ $index + 1 }}. {{ $item->contenu }}
                    </li>
                @endforeach

            </ul>

        @endif

    @endforeach

    @php
        $eventDate = $publication->date_fin ?? $publication->date_debut;
    @endphp

    @if(
        isEventAvailable($eventDate) &&
        $publication->formulaire === 1
    )
        <a href="{{ $publication->url_inscription }}" class="btn-round-two mt-4" target="_blank">
            Formulaire d'inscription
        </a>
    @endif

    @if($publication->type_id === 1)
        <div style="margin-top:25px; text-align:center;">
            <p style="font-weight:600;">
                🚀 Restez connectés pour nos prochains événements !
            </p>

            <a href="{{ route('activites') }}" class="btn-round-two mt-4">
                Voir plus d’activités
                <i class="fa fa-arrow-right ms-2"></i>
            </a>
        </div>
    @else
        <div style="margin-top:25px; text-align:center;">
            <p style="font-weight:600;">
                🚀 Restez connectés pour nos prochains conseils !
            </p>

            <a href="{{ route('conseils') }}" class="btn-round-two mt-4">
                Voir plus de conseils
                <i class="fa fa-arrow-right ms-2"></i>
            </a>
        </div>
    @endif

    @if(!empty($galleries) && count($galleries))
        <div style="margin-top:25px;">

            <h4 style="color:#000; font-weight:700;">
                Images
            </h4>

            <div class="our-blog">
                <div class="post-wrapper row g-4 mt-1">
                    @php
                        $limit = 10;
                        $total = count($galleries);
                        $allImages = collect($galleries)->pluck('image')->values();
                    @endphp

                    @foreach($galleries->take($limit) as $index => $img)

                    <div class="col-lg-3 col-md-3 col-sm-4 col-6 mb-3">
                        <div class="single-blog" style="margin-bottom:-20px;">
                            <div class="image-box position-relative">

                                <img
                                    class="img-fluid custom-imgGalerie preview-img"
                                    data-src="{{ $img['image'] }}"
                                    data-gallery='@json($allImages)'
                                    src="{{ $img['image'] }}"
                                >

                                @if($index === $limit - 1 && $total > $limit)
                                    <div
                                        class="gallery-overlay preview-img"
                                        data-src="{{ $img['image'] }}"
                                        data-group="galerie"
                                        data-gallery='@json($allImages)'
                                    >
                                        +{{ $total - $limit }}
                                    </div>
                                @endif

                            </div>
                        </div>
                    </div>

                    @endforeach

                </div>
            </div>

        </div>
    @endif

    @if($publication->type_id === 1)
        {{-- <div class="thank-box">
            <p>
                Nous adressons nos sincères remerciements à tous les participants, aux parents, ainsi qu’à nos partenaires et encadreurs pour leur confiance et leur engagement. Ce succès renforce notre mission : <strong>accompagner les talents de demain</strong>
            </p>
        </div> --}}
    @endif
</div>
<div class="col-lg-4 col-12">
    <div class="share-box">
        <h5>Partager cette publication</h5>

        <div class="share-buttons">

            @php
                if($publication->type_id === 1) {
                    $msg ='Découvre cet événement 🔥';
                } else {
                    $msg ='Découvre cet événement 🔥';
                }
            @endphp

            <a href="https://www.facebook.com/sharer/sharer.php?u={{ route('detailActivite', $publication->uid) }}"
                class="share-btn facebook"
                target="_blank">
                <i class="fab fa-facebook"></i>
            </a>

            <a href="https://wa.me/?text={{$msg}}%20{{ route('detailActivite', $publication->uid) }}" 
                class="share-btn whatsapp" target="_blank">
                <i class="fab fa-whatsapp"></i>
            </a>

            <a href="sms:?body={{$msg}}%20{{ route('detailActivite', $publication->uid) }}" 
                class="share-btn sms">
                <i class="fa fa-comment"></i>
            </a>

            <a href="#" class="share-btn copy" data-url="{{ route('detailActivite', $publication->uid) }}">
                <i class="fa fa-link"></i>
            </a>

        </div>
    </div>
    <div class="contact-box">

        <div class="contact-header">
            <h5>📍 Nous rendre visite</h5>
            <p>
                Pour toutes informations, veuillez vous rendre à notre point de représentation physique :
            </p>
            <ul class="listdetail">

                <li>
                    <i class="fa-solid fa-location-dot"></i>
                    <a href="#">
                        {{ configSite('config')->adresse1 }}, {{ configSite('config')->adresse2 }}
                    </a>
                </li>

                <li>
                    <i class="fa-solid fa-envelope"></i>
                    <a href="mailto:{{ configSite('config')->email }}">{{ configSite('config')->email }}</a>
                </li>

                @foreach(configSite('tels') as $tel)
                <li>
                    <i class="fa-solid fa-phone"></i>
                    <a href="tel:{{ $tel->code }}{{ $tel->libelle }}">
                        ({{ $tel->code }}) {{ $tel->libelle }}
                    </a>
                </li>
                @endforeach

                <li>
                    <i class="fa-solid fa-clock"></i>
                    <a href="#">
                        {{ configSite('config')->jours_horaire }}
                    </a>
                </li>

            </ul>
        </div>

        <div class="map-container">
            <iframe 
                src="{{ configSite('config')->gps }}&output=embed"
                loading="lazy">
            </iframe>
        </div>
    </div>
</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
window.addEventListener('load', () => {

    $(document)
        .off("click", ".copy")
        .on("click", ".copy", function (e) {

        e.preventDefault();

        const url = $(this).data("url");

        // méthode moderne
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(url).then(() => {
                ToastifyAlert("info", "information", "Lien copié.");
            }).catch(() => {
                fallbackCopy(url);
            });
        } else {
            fallbackCopy(url);
        }
    });
});
</script>

@endsection
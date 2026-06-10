@extends('app_site')

@section('titre', 'Conseils')

@section('content')

@include('components.breadcrumb', [
    'page' => 'Publications',
    'title' => 'Conseils',
])

<section class="blog-three-section section-bg py-5">
    <div class="container" id="contenuPage"></div>
</section>

<script src="{{ asset('assets/app/js/conseil.js') }}"></script>

@endsection
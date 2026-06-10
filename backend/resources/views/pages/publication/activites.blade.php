@extends('app_site')

@section('titre', 'Activités')

@section('content')

@include('components.breadcrumb', [
    'page' => 'Publications',
    'title' => 'Activités',
])

<section class="blog-three-section section-bg py-5">
    <div class="container" id="contenuPage"></div>
</section>

<script src="{{ asset('assets/app/js/activite.js') }}"></script>

@endsection
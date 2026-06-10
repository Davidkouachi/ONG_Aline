@extends('app_site')

@section('titre', 'Page introuvable')

@section('content')

@include('components.breadcrumb', [
    'page' => '',
    'title' => 'Page introuvable',
])

<div class="py-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="error-content text-center">
                    <img src="{{asset('assets/images/others/404.png')}}" alt="404" class="img-fluid">

                    <h2 class="pt-60">Oops ! Page introuvable.</h2>

                    <p class="py-4">
                        La page que vous recherchez n’existe plus, a été déplacée
                        ou est temporairement indisponible.
                    </p>

                    <div class="d-flex justify-content-center">
                        <a href="{{ route('home') }}" class="btn-round-two">
                            <span>
                                Accueil
                                <i class="material-symbols-outlined">arrow_right_alt</i>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
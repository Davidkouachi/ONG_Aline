<div class="pbmit-header-overlay">
    <div class="pbmit-header-overlay-inner">
        <div class="pbmit-main-header-area">
            <div class="container-fluid">
                <div class="pbmit-header-content d-flex justify-content-between align-items-center">
                    <div class="pbmit-logo-menuarea d-flex justify-content-between align-items-center">
                        <div class="site-branding">
                            <h1 class="site-title">
                                <a href="index.html">
                                    <img class="logo-img" src="{{asset('assets/app/images/logo.jfif')}}" alt="Xhyre">
                                    <img class="pbmit-sticky-logo" src="{{asset('assets/app/images/logo.jfif')}}" alt="Xhyre">
                                </a>
                            </h1>
                        </div>
                        <div class="site-navigation">
                            <nav class="main-menu navbar-expand-xl navbar-light">
                                <div class="navbar-header">
                                    <!-- Toggle Button --> 
                                    <button class="navbar-toggler" type="button">
                                        <i class="pbmit-base-icon-menu-1"></i>
                                    </button>
                                </div>
                                <div class="pbmit-mobile-menu-bg"></div>
                                <div class="collapse navbar-collapse clearfix show" id="pbmit-menu">
                                    <div class="pbmit-menu-wrap">
                                        <span class="closepanel">
                                            <svg class="qodef-svg--close qodef-m" xmlns="http://www.w3.org/2000/svg" width="20.163" height="20.163" viewBox="0 0 26.163 26.163">
                                                <rect width="36" height="1" transform="translate(0.707) rotate(45)"></rect>
                                                <rect width="36" height="1" transform="translate(0 25.456) rotate(-45)"></rect>
                                            </svg>
                                        </span>
                                        <ul class="navigation clearfix">
                                            <li class="active">
                                                <a href="{{route('home')}}">
                                                    Accueil
                                                </a>
                                            </li>
                                            <li class="dropdown">
                                                <a href="#">Actualités</a>
                                                <ul>
                                                    <li><a href="#">Actions</a></li>
                                                    <li><a href="#">Evénements</a></li>
                                                </ul>
                                            </li>
                                            <li class="dropdown">
                                                <a href="#">Activitées</a>
                                                <ul>
                                                    <li><a href="#">Septembre en Or</a></li>
                                                    <li><a href="{{route('noel_or')}}">Noël en Or</a></li>
                                                </ul>
                                            </li>
                                            <li class="">
                                                <a href="{{route('fairedons')}}">
                                                    Faire un Don
                                                </a>
                                            </li>
                                            <li class="">
                                                <a href="{{route('presentation')}}">
                                                    Présentation de l'ONG
                                                </a>
                                            </li>
                                            <li class="">
                                                <a href="{{route('contact')}}">
                                                    Contact
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </nav>
                        </div>
                    </div>
                    <div class="pbmit-right-box d-flex align-items-center">
                        <div class="pbmit-button-box">
                            <div class="pbmit-header-button">
                                <a href="tel:+2250585782723">
                                    <span class="pbmit-header-button-text-1">0585782723</span>                  
                                </a>
                            </div>
                        </div>
                        <div class="pbmit-header-search-btn">
                            <a href="#" title="Search">
                                <i class="pbmit-base-icon-search-2"></i>
                                <span class="pbmit-header-search-text">Search</span>
                            </a>
                        </div>
                        @if(
                            !request()->routeIs('fairedons')
                        )
                        <div class="pbmit-button-box-second d-none d-xl-block">
                            @include('components.btn_don')
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
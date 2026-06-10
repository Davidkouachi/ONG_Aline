@extends('app_site')

@section('titre', 'Nos Services')

@section('content')

@include('components.breadcrumb', [
    'page' => 'Agence',
    'title' => 'Nos services',
])

<section class="services-one-section section-bg py-120">
    <div class="container">
        <div class="row row-gap-4">
            <div class="col-xl-5 align-self-center">
                <div class="section-header-one">
                    <h6 class="right-reveal">Services</h6>
                    <h2 class="title-animation">Transformation
                        <span>Consulting Service</span>
                    </h2>
                    <p class="right-reveal">Offers expert guidance and innovative solutions to help
                        businesses develop and implement
                        effective strategies growth and success.</p>
                </div>
                <div class="mt-5 right-reveal">
                    <a href="services.html" class="btn-round">
                        <span>
                            All Services
                        </span>
                    </a>
                </div>

            </div>
            <div class="col-xl-7 align-self-center">
                <div class="row row-gap-4 mt-4 mt-xl-0">
                    <div class="col-lg-6 col-md-6 right-reveal">
                        <div class="services-one-box active">
                            <div class="icon">
                                <i class="flaticon-financial-advisor"></i>
                                <h5><a href="services-details.html">Financial Consulting</a></h5>
                            </div>
                            <p>Our financial consulting services provide expert guidance to help
                                businesses optimize performance.</p>
                            <a href="services-details.html" class="read-more">Read More</a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 left-reveal">
                        <div class="services-one-box">
                            <div class="icon">
                                <i class="flaticon-consultancy"></i>
                                <h5><a href="services-details.html">Marketing Consulting</a></h5>
                            </div>
                            <p>Our financial consulting services provide expert guidance to help
                                businesses optimize performance.</p>
                            <a href="services-details.html" class="read-more">Read More</a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 right-reveal">
                        <div class="services-one-box">
                            <div class="icon">
                                <i class="flaticon-it-service"></i>
                                <h5><a href="services-details.html">IT Consulting</a></h5>
                            </div>
                            <p>Our financial consulting services provide expert guidance to help
                                businesses optimize performance.</p>
                            <a href="services-details.html" class="read-more">Read More</a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 left-reveal">
                        <div class="services-one-box">
                            <div class="icon">
                                <i class="flaticon-key-performance-indicator"></i>
                                <h5><a href="services-details.html">Tax Consulting</a></h5>
                            </div>
                            <p>Our financial consulting services provide expert guidance to help
                                businesses optimize performance.</p>
                            <a href="services-details.html" class="read-more">Read More</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection
@extends('app_site')

@section('titre', 'Contact')

@section('titreContent2')
    @include('components.breadcrumb2', [
        'title' => 'Nous Contacter',
        'page' => '',
        
    ])
@endsection

@section('content')

<div class="page-content contact-us">

<!-- Contact Form -->
<section>
    <div class="container">
        <div class="contact-form-box pbmit-bg-color-light">
            <div class="row align-items-center">
                <div class="col-md-12 col-xl-6">
                    <div class="contact-form-heading-area">
                        <div class="pbmit-heading-subheading animation-style2">
                            <h4 class="pbmit-title">Let’s <span class="pbmit-global-color">Collaborate</span> <br> with Us!</h4>
                            <div class="pbmit-heading-desc">Consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad</div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="pbmit-ihbox-style-2">
                                    <div class="pbmit-ihbox-headingicon">
                                        <div class="pbmit-ihbox-contents">
                                            <div class="pbmit-icon-wrap">
                                                <div class="pbmit-ihbox-icon">
                                                    <div class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
                                                        <i class="fas fa-envelope fs-5"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="pbmit-title-wrap">
                                                <h4 class="pbmit-element-subtitle">
                                                    Email
                                                </h4>
                                                <h2 class="pbmit-element-title">
                                                    <a href="#">
                                                        <span class="pbmit-button-text">
                                                            support@gmail.com
                                                        </span>
                                                    </a>
                                                </h2>
                                            </div>
                                        </div>
                                        <div class="pbmit-content-wrap"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="pbmit-ihbox-style-2 mt-md-0 mt-3">
                                    <div class="pbmit-ihbox-headingicon">
                                        <div class="pbmit-ihbox-contents">
                                            <div class="pbmit-icon-wrap">
                                                <div class="pbmit-ihbox-icon">
                                                    <div class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
                                                        <i class="fas fa-phone fs-5"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="pbmit-title-wrap">
                                                <h4 class="pbmit-element-subtitle">
                                                    Contact
                                                </h4>
                                                <h2 class="pbmit-element-title">
                                                    <a href="#">
                                                        <span class="pbmit-button-text">
                                                            0585782723
                                                        </span>
                                                    </a>
                                                </h2>
                                            </div>
                                        </div>
                                        <div class="pbmit-content-wrap"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 col-xl-6">
                    <form class="contact-form" method="post" id="contact-form" action="https://xhyre-demo.pbminfotech.com/html-demo/send-dummy.php">
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" class="form-control" placeholder="Your Name *" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <input type="email" class="form-control" placeholder="Your Email *" name="email" required>
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control" placeholder="Subject" name="subject" required>
                            </div>
                            <div class="col-md-6">
                                <input type="tel" class="form-control" placeholder="Your Phone *" name="phone" required>
                            </div>
                            <div class="col-md-12">
                                <textarea name="message" cols="40" rows="10" class="form-control" placeholder="Message" required></textarea>
                            </div>
                            <div class="col-md-12">
                                <div class="form-check">
                                    <label class="form-check-label">
                                        <input class="form-check-input" type="checkbox">
                                        Save my name, email, and website in this browser for the next time I comment.
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="pbmit-button-wrapper">
                            <button class="pbmit-btn">
                                <span class="pbmit-button-content-wrapper">
                                    <span class="pbmit-button-text">Submit Now</span>
                                </span>
                                <span class="form-btn-loader d-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 100"><circle fill="#fff" stroke="#fff" stroke-width="15" r="15" cx="40" cy="50"><animate attributeName="opacity" calcMode="spline" dur="2" values="1;0;1;" keySplines=".5 0 .5 1;.5 0 .5 1" repeatCount="indefinite" begin="-.4"></animate></circle><circle fill="#fff" stroke="#fff" stroke-width="15" r="15" cx="100" cy="50"><animate attributeName="opacity" calcMode="spline" dur="2" values="1;0;1;" keySplines=".5 0 .5 1;.5 0 .5 1" repeatCount="indefinite" begin="-.2"></animate></circle><circle fill="#fff" stroke="#fff" stroke-width="15" r="15" cx="160" cy="50"><animate attributeName="opacity" calcMode="spline" dur="2" values="1;0;1;" keySplines=".5 0 .5 1;.5 0 .5 1" repeatCount="indefinite" begin="0"></animate></circle></svg>
                                </span>
                            </button>
                        </div>
                        <div class="col-md-12 col-lg-12 message-status mt-3"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Contact Form End -->

<!-- Client Start -->
<section class="section-xxl">
    <div class="container">
        <div class="d-flex justify-content-center">
            <div class="pbminfotech-ele-fid-style-4">
                <div class="pbmit-fid-content">
                    <h4 class="pbmit-fid-inner">
                        <span class="pbmit-fid-before"></span>
                        <span class="pbmit-number-rotate numinate" data-appear-animation="animateDigits" data-from="0" data-to="250" data-interval="5" data-before="" data-before-style="" data-after="" data-after-style="">250</span>
                        <span class="pbmit-fid"><span>+</span></span>
                    </h4>
                    <div class="pbmit-fid-sub">
                        Join the companies that trust Create<br> to lead their AI transformation.   
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Client End -->

<!-- Client Start -->
<section class="section-lgb">
    <div class="container">
        <div class="iframe-area">
            <iframe src="https://maps.google.com/maps?q=London%20Eye%2C%20London%2C%20United%20Kingdom&amp;t=m&amp;z=10&amp;output=embed&amp;iwloc=near" title="London Eye, London, United Kingdom" aria-label="London Eye, London, United Kingdom"></iframe>
        </div>
    </div>
</section>
<!-- Client End -->

</div>

@endsection
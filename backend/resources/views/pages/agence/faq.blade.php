@extends('app_site')

@section('titre', 'FAQ')

@section('content')

@include('components.breadcrumb', [
    'page' => 'Agence',
    'title' => 'Foire Aux Questions',
])

<section class="faq-two-section py-5">
    <div class="container">
{{--         <div class="row row-gap-4 pb-120">
            <div class="col-lg-6 ">
                <div class="accordion" id="faq1">
                    <div class="accordion-item">
                        <div class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faqOne" aria-expanded="true" aria-controls="faqOne">
                                What Is Required Of A Consultant?
                            </button>
                        </div>
                        <div id="faqOne" class="accordion-collapse collapse show"
                            data-bs-parent="#faq1">
                            <div class="accordion-body">
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer sed
                                    efficitur quam congue ultrices.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <div class="accordion-header">
                            <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faqTwo" aria-expanded="false"
                                aria-controls="faqTwo">
                                Open A Business Bank Account?
                            </button>
                        </div>
                        <div id="faqTwo" class="accordion-collapse collapse" data-bs-parent="#faq1">
                            <div class="accordion-body">
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer sed
                                    efficitur quam congue ultrices.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <div class="accordion-header">
                            <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faqThree"
                                aria-expanded="false" aria-controls="faqThree">
                                Is A Consulting Business Profitable?
                            </button>
                        </div>
                        <div id="faqThree" class="accordion-collapse collapse" data-bs-parent="#faq1">
                            <div class="accordion-body">
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer sed
                                    efficitur quam congue ultrices.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <div class="accordion-header">
                            <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faqFore"
                                aria-expanded="false" aria-controls="faqFore">
                                Is A Consulting Business Profitable?
                            </button>
                        </div>
                        <div id="faqFore" class="accordion-collapse collapse" data-bs-parent="#faq1">
                            <div class="accordion-body">
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer sed
                                    efficitur quam congue ultrices.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 ">
                <div class="accordion" id="faq2">
                    <div class="accordion-item">
                        <div class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq2One" aria-expanded="true" aria-controls="faq2One">
                                What Is Required Of A Consultant?
                            </button>
                        </div>
                        <div id="faq2One" class="accordion-collapse collapse show"
                            data-bs-parent="#faq2">
                            <div class="accordion-body">
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer sed
                                    efficitur quam congue ultrices.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <div class="accordion-header">
                            <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faq2Two"
                                aria-expanded="false" aria-controls="faq2Two">
                                Open A Business Bank Account?
                            </button>
                        </div>
                        <div id="faq2Two" class="accordion-collapse collapse" data-bs-parent="#faq2">
                            <div class="accordion-body">
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer sed
                                    efficitur quam congue ultrices.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <div class="accordion-header">
                            <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faq2Three"
                                aria-expanded="false" aria-controls="faq2Three">
                                Is A Consulting Business Profitable?
                            </button>
                        </div>
                        <div id="faq2Three" class="accordion-collapse collapse" data-bs-parent="#faq2">
                            <div class="accordion-body">
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer sed
                                    efficitur quam congue ultrices.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <div class="accordion-header">
                            <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faq2Fore"
                                aria-expanded="false" aria-controls="faq2Fore">
                                Is A Consulting Business Profitable?
                            </button>
                        </div>
                        <div id="faq2Fore" class="accordion-collapse collapse" data-bs-parent="#faq2">
                            <div class="accordion-body">
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer sed
                                    efficitur quam congue ultrices.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}
        <div class="row">
            {{-- <div class="col-xl-6 align-self-center">
                <div class="faq-image me-xl-5">
                    <img src="assets/images/faq/2.jpg" alt="faq" class="img-fluid">
                </div>
            </div> --}}
            <div class="col-12 align-self-center">
                <div class="faq-content">
                    <div class="section-header-two">
                        <h6>Questions</h6>
                        <h2 class="title-animation">
                            Questions fréquentes
                            <br>
                            <span>Comment pouvons-nous vous aider dès maintenant ?</span>
                        </h2>
                    </div>
                    <div class="accordion mt-60 " id="greatSolutions">
                        <div class="accordion-item">
                            <div class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne" aria-expanded="true"
                                    aria-controls="collapseOne">
                                    C'est quoi le Management Sportif ?
                                </button>
                            </div>
                            <div id="collapseOne" class="accordion-collapse collapse show"
                                data-bs-parent="#greatSolutions">
                                <div class="accordion-body">
<p>Le management sportif est une discipline en constante évolution, centrée sur l’optimisation de la carrière et des affaires des athlètes professionnels. Il constitue un pilier essentiel du monde du sport professionnel, offrant un soutien crucial pour la réussite des sportifs.</p>


<p>Le rôle du manager sportif est multiple : il agit en tant que représentant de l’athlète, défendant ses intérêts tout en prenant des décisions dans une perspective à long terme favorable à ce dernier. Cette responsabilité englobe la gestion des contrats, la négociation des salaires, la gestion des relations avec les clubs et les sponsors, ainsi que l’accompagnement dans la gestion de la carrière et de la vie personnelle de l’athlète.</p>


<p>La gestion de l’image de l’athlète revêt également une importance capitale pour le manager sportif, qui veille à maintenir une image positive tout en garantissant le respect des règles et des valeurs éthiques propres au sport.</p>


<p>En somme, le management sportif représente une profession clé dans le paysage du sport professionnel, visant à optimiser la trajectoire et les intérêts des athlètes en les représentant et en veillant à leur bien-être global.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <div class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseTwo"
                                    aria-expanded="false" aria-controls="collapseTwo">
                                    Qu'attendez-vous de vos sportifs une fois qu'ils ont été acceptés dans l' agence ?
                                </button>
                            </div>
                            <div id="collapseTwo" class="accordion-collapse collapse"
                                data-bs-parent="#greatSolutions">
                                <div class="accordion-body">
                                    <p>En préservant leur liberté d’esprit, les joueurs doivent se concentrer pleinement sur leur carrière sportive, bénéficiant des conseils et de la planification de leurs agents afin d’atteindre les meilleurs résultats dans des conditions optimales.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <div class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                    aria-expanded="false" aria-controls="collapseThree">
                                    Qu'est-ce qu'un mandat dans le monde de la représentation des joueurs de football ?
                                </button>
                            </div>
                            <div id="collapseThree" class="accordion-collapse collapse"
                                data-bs-parent="#greatSolutions">
                                <div class="accordion-body">
<p>Dans le domaine de la représentation des joueurs de football, le mandat est un accord par lequel un joueur de football confie à un agent ou à un représentant le pouvoir d’agir en son nom dans le cadre de sa carrière sportive.</p>


<p>Ce contrat donne à l’agent ou au représentant l’autorité pour prendre des décisions et entreprendre des actions en représentation du joueur. Cela peut inclure la négociation de contrats, la recherche de nouveaux clubs, le conseil sur la carrière du joueur et la prise de décisions en son nom, toujours avec le consentement préalable du joueur.</p>


<p>Le mandat joue un rôle crucial dans le monde du football en permettant aux joueurs de déléguer la gestion de leur carrière à des professionnels expérimentés. Ces agents peuvent les aider à obtenir des contrats plus avantageux, à maximiser leurs revenus et à progresser dans leur carrière.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <div class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseFore"
                                    aria-expanded="false" aria-controls="collapseFore">
                                    Ce que l'agent d'un footballeur doit savoir ?
                                </button>
                            </div>
                            <div id="collapseFore" class="accordion-collapse collapse"
                                data-bs-parent="#greatSolutions">
                                <div class="accordion-body">
<p>Un agent de footballeur doit posséder une connaissance approfondie du monde du football et de ses règles pour conseiller efficacement son client et l’aider à prendre les meilleures décisions pour sa carrière. Cela inclut une compréhension pointue des contrats de joueurs de football et des compétences en négociation pour obtenir des termes favorables.</p>


<p>En outre, l’agent doit gérer les relations de son client avec les clubs, les médias et les sponsors, et veiller à ce que toutes les obligations contractuelles soient respectées. La gestion des finances du client est également un aspect crucial, nécessitant des conseils avisés sur la gestion de l’argent.</p>


<p>Enfin, l’agent doit cultiver des relations professionnelles solides avec les différentes parties prenantes du monde du football, y compris les clubs, les ligues, les fédérations et les autres agents, pour favoriser les opportunités et les transactions bénéfiques pour son client.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <div class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseFore"
                                    aria-expanded="false" aria-controls="collapseFore">
                                    Pourquoi un joueur de football doit signer un mandat ?
                                </button>
                            </div>
                            <div id="collapseFore" class="accordion-collapse collapse"
                                data-bs-parent="#greatSolutions">
                                <div class="accordion-body">
<p>Un joueur de football peut signer un mandat pour accepter d’être représenté par un agent ou un autre représentant. Ce document juridique confère à cette personne l’autorité d’agir au nom du joueur, notamment en ce qui concerne sa carrière professionnelle. Pour un joueur, cela englobe la négociation de contrats, de partenariats de sponsoring et d’autres opportunités liées à sa carrière d’athlète professionnel. La signature d’un mandat permet ainsi au joueur de bénéficier d’une représentation professionnelle pour traiter ces questions, ce qui peut être avantageux pour sa carrière et sa stabilité financière.</p>


<p>Il est courant pour les joueurs de football de signer un mandat pour un agent qui se chargera de tous les aspects contractuels, financiers et publicitaires de leur carrière.</p>


<p>Un joueur de football peut compter sur son agent pour l’aider à gérer les aspects juridiques et commerciaux de sa carrière. L’agent est un professionnel expérimenté dans la négociation de contrats, d’accords de sponsoring et d’autres opportunités liées au football. Il peut également aider les joueurs à planifier leur carrière à long terme et les conseiller sur toute question juridique ou financière. De plus, l’agent peut faciliter la recherche de nouvelles équipes et de nouvelles opportunités de jeu, ce qui est particulièrement précieux pour les joueurs souhaitant changer d’équipe. En résumé, l’agent apporte un soutien précieux dans les aspects juridiques et professionnels de la carrière d’un joueur de football.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <div class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseFore"
                                    aria-expanded="false" aria-controls="collapseFore">
                                    Pourquoi un joueur de foot a besoin d'un agent ?
                                </button>
                            </div>
                            <div id="collapseFore" class="accordion-collapse collapse"
                                data-bs-parent="#greatSolutions">
                                <div class="accordion-body">
<p>Un joueur de football professionnel peut avoir besoin d’un agent pour diverses raisons. Tout d’abord, un agent peut apporter une expertise précieuse lors de la négociation de contrats avec les clubs de football. Les contrats professionnels de football peuvent être complexes, et il est avantageux d’avoir quelqu’un qui comprend les subtilités du métier pour représenter au mieux les intérêts du joueur lors des discussions contractuelles.</p>


<p>En outre, un agent peut jouer un rôle crucial dans la gestion des finances et des investissements du joueur, ainsi que dans la recherche d’opportunités de sponsoring et de partenariat. De plus, il peut fournir des conseils avisés sur les décisions stratégiques liées à la carrière du joueur, telles que le choix d’un club ou la planification de la retraite sportive.</p>


<p>Enfin, avoir un agent permet au joueur de se concentrer pleinement sur son entraînement et sa performance sur le terrain, en déléguant les aspects administratifs et commerciaux de sa carrière à un professionnel qualifié. Ceci est particulièrement bénéfique pour les joueurs moins familiers avec les intrications du monde professionnel du football.</p>

<p>Il est donc fréquent que de nombreux joueurs de football professionnels choisissent de travailler avec des agents pour les représenter et les aider à gérer leur carrière de manière optimale.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


@endsection
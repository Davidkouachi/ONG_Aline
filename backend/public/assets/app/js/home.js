$(document).ready(function () {

	const services = [
	    {
	        title: "Organisation de tournoi",
	        detail: "Ouvert à tous les participants.",
	        icon: "fa fa-trophy"
	    },
	    {
	        title: "Team building Planning",
	        detail: "Planifiez vos activités en toute sérénité.",
	        icon: "fa fa-calendar"
	    },
	    {
	        title: "Détection de joueurs",
	        detail: "Repérer les meilleurs talents sur le terrain.",
	        icon: "fa fa-search"
	    },
	    {
	        title: "Gestion de carrière",
	        detail: "Accompagnement stratégique pour progresser.",
	        icon: "fa fa-line-chart"
	    },
	    {
	        title: "Négociations de contrat",
	        detail: "Défendre vos intérêts lors des accords.",
	        icon: "fa fa-handshake"
	    },
	    {
	        title: "Recherche de club",
	        detail: "Trouver l’équipe idéale pour votre profil.",
	        icon: "fa fa-futbol"
	    },
	    {
	        title: "Préparation de CV sportif",
	        detail: "Mettre en valeur vos performances et parcours.",
	        icon: "fa fa-file-text"
	    },
	    {
	        title: "Recherche de sponsor et partenariat",
	        detail: "Attirer des partenaires pour soutenir votre carrière.",
	        icon: "fa fa-users"
	    },
	    {
	        title: "Conseil et gestion du droit à l’image",
	        detail: "Protéger et valoriser votre image professionnelle.",
	        icon: "fa fa-shield"
	    }
	];

    let html = "";

    services.forEach(function (service) {
        html += `
            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 top-reveal">
                <div class="services-two-section__item">
                    <div class="services-box">
                        <div class="icon">
                            <i class="${service.icon}"></i>
                        </div>
                        <h5>
                            <a href="services-details.html">
                                ${service.title}
                            </a>
                        </h5>
                        <p>${service.detail}</p>
                    </div>
                </div>
            </div>
        `;
    });

    $("#services-container").html(html);

    // -----------------------------------------

    const partenaire = [
	    "assets/app/images/partenaire/1.png",
	    "assets/app/images/partenaire/2.png",
	    "assets/app/images/partenaire/3.png",
	    "assets/app/images/partenaire/4.png",
	    "assets/app/images/partenaire/5.jpg",
	    "assets/app/images/partenaire/6.jpg",
	    "assets/app/images/partenaire/7.png",
	    "assets/app/images/partenaire/8.png",
	    "assets/app/images/partenaire/9.png",
	    "assets/app/images/partenaire/10.jpg",
	];

	let html2 = "";

	// Génération des slides
	partenaire.forEach(function (data) {

	    html2 += `
	        <div class="swiper-slide text-center">
                <img 
                	src="${data}" 
                	class="imgPartenaire rounded preview-img"
                	data-src="${data}"
                    data-group="galerie-partenaire">
            </div>
	    `;
	});

	// Insertion HTML
	$("#imgPartenaire").html(html2);

	setTimeout(() => {
	    const feedbackOneSwiper = new Swiper('.feedback-slide', {
		    slidesPerView: 1,
		    loop: true,
		    pagination: false,
		    spaceBetween: 24,
		    pagination: {
		      el: ".swiper-pagination",
		      dynamicBullets: true,
		    },
		    breakpoints: {
		       // Mobile
		        0: {
		            slidesPerView: 2,
		        },

		        // Tablette
		        576: {
		            slidesPerView: 3,
		        },

		        // Petit laptop
		        768: {
		            slidesPerView: 4,
		        },

		        // Desktop
		        1200: {
		            slidesPerView: 5,
		        }
		    },

		  });
	}, 300);

});
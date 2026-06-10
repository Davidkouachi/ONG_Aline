$(document).ready(function () {

const equipe = [

    {
        image: "assets/app/images/notreEquipe/Christian-Cedric-Yao-.jpg",
        nom: "Christian Cédric Yao",
        poste: "Associé Gérant, Directeur financier Responsable pôle management et carrières"
    },
    {
        image: "assets/app/images/notreEquipe/Sam-Morel-Koffi.jpg",
        nom: "Sam Morel Koffi",
        poste: "Co-gérant, Directeur Administratif et Juridique, Responsable pôle Marketing et Événementiel"
    },
    {
        image: "assets/app/images/notreEquipe/bollou-stephane-.jpg",
        nom: "Stéphane Bollou",
        poste: "Chargé de communication"
    },
    {
        image: "assets/app/images/notreEquipe/Henri-Ghislain-Mede-.jpg",
        nom: "Henri Ghislain Médé",
        poste: "Consultant et Conseiller sportif chargé du recrutement et du placement des joueurs"
    },
    {
        image: "assets/app/images/notreEquipe/Owel-Adaye-.jpg",
        nom: "Owel Adaye",
        poste: "Consultant et conseiller sportif chargé de la gestion et coordination des évènements"
    },
    {
        image: "assets/app/images/notreEquipe/Samuel-Sigui-.jpg",
        nom: "Samuel Sigui",
        poste: "Chargé de Mission"
    },

];

let htmlEquipe = "";

equipe.forEach(function (membre) {

    htmlEquipe += `
    
        <div class="col-xl-4 col-lg-4 col-md-6 top-reveal">

            <div class="team-two-slide__item">

                <div class="team-img">

                    <img 
                        class="preview-img"
                        src="${membre.image}" 
                        alt="${membre.nom}"
                        data-src="${membre.image}"
                        data-group="galerie-team">

                </div>

                <div class="team-text">

                    <h5>
                        <a href="#">${membre.nom}</a>
                    </h5>

                    <span>${membre.poste}</span>

                </div>

            </div>

        </div>

    `;

});

$("#teamContainer").html(htmlEquipe);

});
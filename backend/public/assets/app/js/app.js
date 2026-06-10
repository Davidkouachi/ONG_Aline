$(document).ready(function () {

    const imagesFooter = [
        "/assets/app/images/activites/noel/1.jpg",
        "/assets/app/images/activites/noel/1.jpg",
        "/assets/app/images/activites/noel/1.jpg",
        "/assets/app/images/activites/noel/1.jpg",
        "/assets/app/images/activites/noel/1.jpg",
        "/assets/app/images/activites/noel/1.jpg",
        "/assets/app/images/activites/noel/1.jpg",
        "/assets/app/images/activites/noel/1.jpg",
    ];

    const containerFooter = $("#galleryFooter");

    imagesFooter.forEach(img => {
        containerFooter.append(`
            <div class="col-xl-3 col-md-4 col-sm-3 col-6 mb-3">
                <img class="img-fluid custom-imgFooter preview-img"
                    data-src="${img}"
                    data-group="galerie-footer"
                    src="${img}"
                    >
            </div>
        `);
    });

    // -----------------------------------------------

    const imagesPartenaire = [
        "/assets/app/images/partenaire/1.png",
        "/assets/app/images/partenaire/2.png",
        "/assets/app/images/partenaire/3.png",
    ];

    const containerPartenaire = $("#galleryPartenaire");

    imagesPartenaire.forEach(img => {
        containerPartenaire.append(`
            <div class="item ">
                <img class="img_part preview-img"
                    data-src="${img}"
                    data-group="galerie-partenaire"
                    src="${img}">
            </div>
        `);
    });

    // -----------------------------------------------

    let galleryImages = [];
    let currentIndex = 0;

    function initLightbox() {
        if ($("#lightbox").length === 0) {
            $("body").append(`
                <div id="lightbox">
                    <span class="close">&times;</span>

                    <span class="nav prev">&#10094;</span>
                    <span class="nav next">&#10095;</span>

                    <img id="lightbox-img" src="">
                </div>
            `);
        }
    }

    function openLightbox(index = 0) {

        currentIndex = index;

        $("#lightbox-img").attr("src", galleryImages[currentIndex]);

        $("#lightbox").css("display", "flex").hide().fadeIn();
    }

    $(document).on("click", ".preview-img", function () {

        let gallery = $(this).attr("data-gallery");

        if (gallery) {

            try {
                galleryImages = JSON.parse(gallery);
            } catch (e) {
                galleryImages = [];
            }

            let clickedSrc = $(this).data("src");

            currentIndex = galleryImages.indexOf(clickedSrc);

        } else {

            let group = $(this).data("group");

            let $groupImages = $(`.preview-img[data-group="${group}"]`);

            galleryImages = $groupImages.map(function () {
                return $(this).data("src");
            }).get();

            let clickedSrc = $(this).data("src");

            currentIndex = galleryImages.indexOf(clickedSrc);
        }

        initLightbox();

        if (galleryImages.length > 1) {
            $("#lightbox .nav").show();
        } else {
            $("#lightbox .nav").hide();
        }

        openLightbox(currentIndex);
    });

    // 👉 NAVIGATION
    $(document).on("click", "#lightbox .next", function (e) {
        e.stopPropagation();
        currentIndex = (currentIndex + 1) % galleryImages.length;
        $("#lightbox-img").attr("src", galleryImages[currentIndex]);
    });

    $(document).on("click", "#lightbox .prev", function (e) {
        e.stopPropagation();
        currentIndex = (currentIndex - 1 + galleryImages.length) % galleryImages.length;
        $("#lightbox-img").attr("src", galleryImages[currentIndex]);
    });

    $(document).off("click.lightbox")
    	.on("click.lightbox", "#lightbox .close, #lightbox", function (e) {
        if (e.target !== this) return;

        $("#lightbox").fadeOut();
        $("#lightbox-img").attr("src", "");
    });

    // 👉 BONUS CLAVIER
    $(document).on("keydown", function (e) {
        if (!$("#lightbox").is(":visible")) return;

        if (e.key === "ArrowRight") {
            $("#lightbox .next").click();
        }

        if (e.key === "ArrowLeft") {
            $("#lightbox .prev").click();
        }

        if (e.key === "Escape") {
            $("#lightbox").fadeOut();
        }
    });

});
$(document).ready(function () {

    const contenuPosts = `
        <div class="row row-gap-4 justify-content-start mb-4" id="post-container"></div>
    `;

    const contenuPagination = `
        <div class="row row-gap-4 ">
            <div class="col-12">
                <div class="blog-sidebar-box pt-5 d-flex justify-content-center">
                    <ul id="pagination" class="blog-tags"></ul>
                </div>
            </div>
            <div class="col-12">
                <div class="text-center">
                    <a href="#" class="btn-round-two retry-load">
                        Actualiser
                    </a>
                </div>
            </div>
        </div>
    `;

    const perPage = 8;
    let currentPage = 1;

    /**
     * Charger les publications
     */
    function loadPosts(page = 1) {

        loaderPage('#contenuPage', 'Chargement en cours');

        axios.get(`/api/v1/web/publications/activites?page=${page}&perPage=${perPage}`)
            .then(response => {

                renderPosts(response.data.data);

            })
            .catch(error => {

                console.error(error);

                $('#contenuPage').html(`
                    <div class="text-center">
                        <h4>Erreur de chargement ...</h4>

                        <a href="#" class="btn-round-two retry-load">
                            Réessayer
                        </a>
                    </div>
                `);

            });
    }

    /**
     * Affichage des publications
     */
    function renderPosts(data) {

        $('#contenuPage').empty();

        $('#contenuPage').append(contenuPosts);

        const posts = data.data;

        if (posts.length === 0) {

            $("#post-container").html(`
                <div class="col-12 text-center">
                    <h3 class="colorRed" >
                        Aucun Résultat
                    </h3>

                    <a href="#" class="btn-round-two retry-load mt-3">
                        Réessayer
                    </a>
                </div>
            `);

            return;

        } else {

            $('#contenuPage').append(contenuPagination);
        }

        posts.forEach(post => {

            const html = `
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 top-reveal">
                    <div class="blog-three__item">
                        <div class="imgPub" >
                            <img src="${post.image}" alt="blog" class="img-fluid">
                            <div class="blog-text">
                                <span
                                    style="
                                        background-color: ${parseInt(post.gratuit) === 0 ? '#f97316' : '#22c55e'};
                                    "
                                >
                                    ${parseInt(post.gratuit) === 0 ? 'Payant' : 'Gratuit'}
                                </span>
                                <ul>
                                    <li>
                                        <i class="material-symbols-outlined">alarm</i>
                                        ${formatEventDate(post.date_debut, post.date_fin)}
                                    </li>
                                </ul>
                                <div class="text imgPubText">
                                    <h6 class="titleClamp" >
                                        <a href="/details-activite/${post.uid}">
                                            ${post.titre}
                                        </a>
                                    </h6>
                                </div>
                                <a href="/details-activite/${post.uid}" class="read-more">
                                    Détails
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            $("#post-container").append(html);

        });

        renderPagination(data);
    }

    /**
     * Pagination
     */
    function renderPagination(data) {

        const currentPage = data.current_page;
        const totalPages = data.last_page;

        $("#pagination").empty();

        // ===== PREV =====
        $("#pagination").append(`
            <li class="${currentPage === 1 ? "disabled" : ""}" >
                <a href="#" class="prev" data-page="${currentPage - 1}">
                    <i class="fa fa-angle-left"></i>
                </a>
            </li>
        `);

        // ===== PAGE 1 =====
        $("#pagination").append(`
            <li class="${currentPage === 1 ? "active" : ""}">
                <a href="#" class="page-num" data-page="1">1</a>
            </li>
        `);

        // ===== ELLIPSIS AVANT =====
        if (currentPage > 3) {
            $("#pagination").append(`<li class=""><span>...</span></li>`);
        }

        // ===== PAGES AUTOUR =====
        for (let i = currentPage - 1; i <= currentPage + 1; i++) {

            if (i > 1 && i < totalPages) {
                $("#pagination").append(`
                    <li class="${i === currentPage ? "active" : ""}">
                        <a href="#" class="page-num" data-page="${i}">
                            ${i}
                        </a>
                    </li>
                `);
            }
        }

        // ===== ELLIPSIS APRÈS =====
        if (currentPage < totalPages - 2) {
            $("#pagination").append(`<li class=""><span>...</span></li>`);
        }

        // ===== DERNIÈRE PAGE =====
        if (totalPages > 1) {
            $("#pagination").append(`
                <li class="${currentPage === totalPages ? "active" : ""}">
                    <a href="#" class="page-num" data-page="${totalPages}">
                        ${totalPages}
                    </a>
                </li>
            `);
        }

        // ===== NEXT =====
        $("#pagination").append(`
            <li class="${currentPage === totalPages ? "disabled" : ""}">
                <a href="#" class="next" data-page="${currentPage + 1}">
                    <i class="fa fa-angle-right"></i>
                </a>
            </li>
        `);
    }

    $(document).on("click", ".retry-load", function (e) {
        e.preventDefault();

        loadPosts(currentPage || 1);
    });

    $(document).on("click", ".page-num", function (e) {
        e.preventDefault();

        const page = Number($(this).data("page"));

        if (page === currentPage) return;

        currentPage = page;
        loadPosts(currentPage);
    });

    /**
     * Bouton suivant
     */
    $(document).on("click", ".next", function (e) {
        e.preventDefault();

        if ($(this).parent().hasClass("disabled")) return;

        currentPage++;
        loadPosts(currentPage);
    });

    /**
     * Bouton précédent
     */
    $(document).on("click", ".prev", function (e) {
        e.preventDefault();

        if ($(this).parent().hasClass("disabled")) return;

        currentPage--;
        loadPosts(currentPage);
    });

    /**
     * Premier chargement
     */
    loadPosts();

});
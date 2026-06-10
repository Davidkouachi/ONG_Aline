$(document).ready(function () {

    $('body').prepend(`
        <div id="preloader">
            <div class="loader-content">
                <img src="assets/app/images/logo.jfif" alt="Chargement">
                <div class="spinner"></div>
            </div>
        </div>
    `);

    setTimeout(function () {
        $('#preloader').fadeOut(800, function () {
            $(this).remove();
        });
    }, 1000);

});
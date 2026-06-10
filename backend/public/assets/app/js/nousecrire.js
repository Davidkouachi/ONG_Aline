$(document).ready(function () {

    formatPhoneInput(".phone-input", {
        prefix: "+",
        onlyNumber: true
    });

    $(".contact-form").on("submit", function (e) {
        e.preventDefault();

        const $form = $(this);
        const $btn = $form.find("button[type=submit]");

        // ✔ validation AVANT loader
        const errors = validateContactForm($form);

        if (errors.length > 0) {

            ToastifyAlert(
                "warning", 
                "ATTENTION", 
                errors.join("<br>")
            );

            return;
        }

        buttonLoader($btn, "En cours ...");

        $.ajax({

            url: $form.attr("action"),
            method: $form.attr("method"),
            data: $form.serialize(),

            success: function (res) {

                buttonReset($btn);

                if (res.status === "success") resetForm();

                handleResponse(res);

            },
            error: function (xhr) {

                // DEBUG CONSOLE
                console.error("Erreur AJAX :", xhr);

                console.error("Status :", xhr.status);

                console.error("Response Text :", xhr.responseText);

                console.error("Response JSON :", xhr.responseJSON);

                if (xhr.status === 419) {
                    ToastifyAlert("error", "Session expirée", "Veuillez actualiser la page.");
                    return;
                }

                if (xhr.status === 422) {
                    ToastifyAlert("warning", "Attention", "Formulaire invalide");
                    return;
                }

                ToastifyAlert("error", "Erreur", "Une erreur est survenue");

                buttonReset($btn);
            }
        });

    });

    function validateContactForm($form) {

        let errors = [];

        const name = $form.find("[name=name]").val();
        const phone = $form.find("[name=phone]").val();
        const email = $form.find("[name=email]").val();
        const message = $form.find("[name=message]").val();

        // CHECKBOX
        const isChecked = $form.find("#inputCheck").is(":checked");

        if (!name || name.length < 3) {
            errors.push("- Le nom doit contenir au moins 3 caractères");
        }

        if (!phone || phone.length < 8) {
            errors.push("- Le numéro de téléphone est invalide");
        }

        if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            errors.push("- L'email est invalide");
        }

        if (!message || message.length < 5) {
            errors.push("- Le message est trop court");
        }

        // VALIDATION CHECKBOX
        if (!isChecked) {
            errors.push("- Veuillez confirmer l’exactitude des informations");
        }

        return errors;
    }

    function resetForm() {
        const $form = $(".contact-form");

        $form[0].reset(); // reset natif HTML

        $form.find(".is-invalid, .is-valid")
             .removeClass("is-invalid is-valid");
    }

});
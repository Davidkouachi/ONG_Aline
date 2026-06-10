$(document).ready(function () {

    formatPhoneInput(".phone-input", {
        prefix: "+",
        onlyNumber: true
    });

    $(".rdv-form").on("submit", function (e) {
        e.preventDefault();

        const $form = $(this);
        const $btn = $form.find("button[type=submit]");

        // ✔ validation AVANT loader
        const errors = validateRdvForm($form);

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

    function validateRdvForm($form) {

        let errors = [];

        const name = $form.find("[name=name]").val();
        const phone = $form.find("[name=phone]").val();
        const email = $form.find("[name=email]").val();
        const date = $form.find("[name=date_rdv]").val();
        const heure = $form.find("[name=heure_rdv]").val();
        const motif = $form.find("[name=motif]").val();

        // CHECKBOX
        const isChecked = $form.find("#inputCheck").is(":checked");

        // NOM
        if (!name || name.trim().length < 3) {
            errors.push("• Le nom doit contenir au moins 3 caractères");
        }

        // CONTACT
        if (!phone || phone.replace(/\D/g, '').length < 8) {
            errors.push("• Le numéro de téléphone est invalide");
        }

        // EMAIL
        if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            errors.push("• L'email est invalide");
        }

        // DATE
        if (!date) {
            errors.push("• La date du rendez-vous est requise");
        } else {
            const today = new Date().toISOString().split("T")[0];
            if (date < today) {
                errors.push("• La date ne peut pas être dans le passé");
            }
        }

        // HEURE
        if (!heure) {
            errors.push("• L'heure du rendez-vous est requise");
        }

        // MESSAGE (optionnel mais contrôlé)
        if (!motif || motif.trim().length < 5) {
            errors.push("• Le motif est trop court");
        }

        // VALIDATION CHECKBOX
        if (!isChecked) {
            errors.push("- Veuillez confirmer l’exactitude des informations");
        }

        return errors;
    }

    function resetForm() {
        const $form = $(".rdv-form");

        $form[0].reset(); // reset natif HTML

        $form.find(".is-invalid, .is-valid")
             .removeClass("is-invalid is-valid");
    }

});
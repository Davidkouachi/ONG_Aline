// $(document).ready(function () {

//     window.SweetAlert = function (icon, title, msg) {

//         Swal.fire({
//             icon: icon,
//             title: title,
//             text: msg,
//             confirmButtonColor: "#0d6efd",
//             didOpen: () => {
//                 document.documentElement.style.overflow = "hidden";
//                 document.body.style.overflow = "hidden";
//             },
//             willClose: () => {
//                 document.documentElement.style.overflow = "";
//                 document.body.style.overflow = "";
//             }
//         });
//     }

//     window.ToastifyAlert = function (type, title, msg) {

//         let background = "#0d6efd";

//         if (type === "success") background = "#16a34a"; // vert plus moderne
//         if (type === "error") background = "#dc2626";   // rouge plus profond
//         if (type === "warning") background = "#f59e0b"; // orange plus lisible
//         if (type === "info") background = "#2563eb";     // bleu moderne

//         Toastify({
//             duration: 5000,
//             gravity: "top",
//             position: "right",
//             close: false,
//             stopOnFocus: true,
//             escapeMarkup: false, // IMPORTANT pour HTML
//             style: {
//                 background: background,
//                 borderRadius: "10px",
//                 padding: "12px 14px",
//                 boxShadow: "0 10px 25px rgba(0,0,0,0.15)"
//             },
//             text: `
//                 <div style="display:flex; gap:10px; align-items:flex-start;">
                    
//                     <div style="font-size:18px; line-height:1;">
//                         <i class="fa fa-bell" ></i>
//                     </div>

//                     <div style="display:flex; flex-direction:column;">
                        
//                         <div style="font-weight:600; font-size:15px; line-height:1.2;">
//                             ${title}
//                         </div>

//                         <div style="
//                             font-size:13px;
//                             opacity:0.9;
//                             margin-top:3px;
//                             max-width:15rem;
//                             white-space: normal;
//                             word-wrap: break-word;
//                         ">
//                             ${msg}
//                         </div>

//                     </div>
//                 </div>
//             `
//         }).showToast();
//     };

//     window.handleResponse = function (res) {

//         let icon = "info";

//         if (res.status === "success") icon = "success";
//         if (res.status === "warning") icon = "warning";
//         if (res.status === "error") icon = "error";
//         if (res.status === "info") icon = "info";

//         ToastifyAlert(icon, res.title, res.msg);
//     }

//     window.loaderPage = function (buttonId, text = null) {
//         const $button = $(buttonId);

//         // Sécurisation du texte
//         const safeText = text ? $('<div>').text(text).html() : '';

//         $button.empty();

//         $button.append(`
//             <div class="d-flex flex-column align-items-center justify-content-center">
//                 <span class="spinner-border spinner-border-sm colorRed"></span>
//                 ${safeText ? `<b class="mt-1 colorRed">${safeText}</b>` : ``}
//             </div>
//         `);
//     }

//     window.buttonLoader = function (button, text = "En cours ...") {
//         const $btn = $(button);

//         if (!$btn.data("original")) {
//             $btn.data("original", $btn.html());
//         }

//         const safeText = $('<div>').text(text).html();

//         $btn.prop("disabled", true);

//         $btn.html(`
//             <span class="spinner-border spinner-border-sm me-1"></span>
//             <span>${safeText}</span>
//         `);
//     };

//     window.buttonReset = function (button) {
//         const $btn = $(button);

//         const original = $btn.data("original");

//         if (original) {
//             $btn.html(original);
//         }

//         $btn.prop("disabled", false);
//     };

//     window.formatPhoneInput = function (selector, options = {}) {

//         const config = {
//             prefix: options.prefix || '+',
//             onlyNumber: options.onlyNumber !== false
//         };

//         $(document).on("input", selector, function () {

//             let value = $(this).val();

//             if (!value) return;

//             // 1. supprimer tous les "+"
//             value = value.replace(/\+/g, '');

//             // 2. filtrer chiffres si activé
//             if (config.onlyNumber) {
//                 value = value.replace(/[^\d]/g, '');
//             }

//             // 3. ajouter prefix UNIQUEMENT au début
//             value = config.prefix + value;

//             // 4. éviter boucle infinie
//             if ($(this).val() !== value) {
//                 $(this).val(value);
//             }

//         });

//     };

//     window.formatEventDate = function (date1, date2) {

//         const d1 = new Date(date1);

//         const optionsFull = {
//             weekday: 'long',
//             day: 'numeric',
//             month: 'long',
//             year: 'numeric'
//         };

//         const optionsMonth = {
//             day: 'numeric',
//             month: 'long'
//         };

//         // Si date2 est null/undefined/vide
//         if (!date2) {
//             return d1.toLocaleDateString('fr-FR', optionsFull);
//         }

//         const d2 = new Date(date2);

//         const sameDay = d1.toDateString() === d2.toDateString();
//         const sameMonth =
//             d1.getMonth() === d2.getMonth() &&
//             d1.getFullYear() === d2.getFullYear();

//         const sameYear =
//             d1.getFullYear() === d2.getFullYear();

//         // CAS 1 : même jour
//         if (sameDay) {
//             return d1.toLocaleDateString('fr-FR', optionsFull);
//         }

//         // CAS 2 : même mois + année
//         if (sameMonth) {
//             return `Du ${d1.getDate()} au ${d2.toLocaleDateString('fr-FR', optionsMonth)} ${d1.getFullYear()}`;
//         }

//         // CAS 3 : même année
//         if (sameYear) {
//             return `Du ${d1.toLocaleDateString('fr-FR', optionsMonth)} au ${d2.toLocaleDateString('fr-FR', optionsMonth)} ${d1.getFullYear()}`;
//         }

//         // CAS 4 : années différentes
//         return `Du ${d1.toLocaleDateString('fr-FR', optionsFull)} au ${d2.toLocaleDateString('fr-FR', optionsFull)}`;
//     }

//     window.isEventAvailable = function (date2) {
//         const today = new Date();
//         const endDate = new Date(date2);

//         // remettre à 00:00 pour éviter bug d’heure
//         today.setHours(0,0,0,0);
//         endDate.setHours(0,0,0,0);

//         return endDate >= today;
//     }

//     window.getEventStatus = function (date1, date2) {
//         const today = new Date();
//         const start = new Date(date1);
//         const end = new Date(date2);

//         // normaliser les heures
//         today.setHours(0,0,0,0);
//         start.setHours(0,0,0,0);
//         end.setHours(0,0,0,0);

//         if (today < start) {
//             return {
//                 status: 'upcoming',
//                 label: 'Événement à venir'
//             };
//         }

//         if (today >= start && today <= end) {
//             return {
//                 status: 'ongoing',
//                 label: 'Événement en cours'
//             };
//         }

//         return {
//             status: 'done',
//             label: 'Événement terminé'
//         };
//     }

// });
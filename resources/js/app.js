/*
|--------------------------------------------------------------------------
| INDOCILE — APPLICATION JAVASCRIPT
|--------------------------------------------------------------------------
*/

// Configuration Laravel / Axios / CSRF
import "./bootstrap";

// Bootstrap 5.3
import * as bootstrap from "bootstrap";

// Exposition des composants Bootstrap pour les scripts personnalisés
window.bootstrap = bootstrap;

// Exposition d'Axios si disponible via bootstrap.js
// (Laravel configure normalement window.axios dans ce fichier.)

// Initialisation des tooltips Bootstrap
document.addEventListener("DOMContentLoaded", () => {
    document
        .querySelectorAll('[data-bs-toggle="tooltip"]')
        .forEach((element) => {
            bootstrap.Tooltip.getOrCreateInstance(element);
        });

    // Initialisation des popovers Bootstrap
    document
        .querySelectorAll('[data-bs-toggle="popover"]')
        .forEach((element) => {
            bootstrap.Popover.getOrCreateInstance(element);
        });

    // Fermeture automatique du menu mobile après navigation
    document
        .querySelectorAll(".ind-navigation .navbar-nav .nav-link")
        .forEach((link) => {
            link.addEventListener("click", () => {
                const menu = document.getElementById("indocileNavigation");

                if (menu && menu.classList.contains("show")) {
                    bootstrap.Collapse.getOrCreateInstance(menu).hide();
                }
            });
        });

    console.info("INDOCILE — Interface initialisée.");
});

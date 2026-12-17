/* =====================================================
   REVOGUE | GESTION DES COOKIES
===================================================== */

(function () {

  function initialiserCookies() {

      // Clé utilisée pour mémoriser les préférences.
      const CLE = "revogue_consent_v1";

      // Durée de conservation : 180 jours.
      const DUREE = 180 * 24 * 60 * 60 * 1000;

      // Récupération des éléments HTML.
      const bandeau = document.getElementById("rv-cookie-banner");
      const accepter = document.getElementById("rv-cookie-accept");
      const refuser = document.getElementById("rv-cookie-refuse");
      const personnaliser = document.getElementById("rv-cookie-customize");
      const preferences = document.getElementById("rv-cookie-preferences");
      const enregistrer = document.getElementById("rv-cookie-save");
      const gerer = document.getElementById("rv-cookie-settings");
      const statistiques = document.getElementById("rv-cookie-stats");
      const marketing = document.getElementById("rv-cookie-marketing");

      // Vérification des éléments nécessaires.
      if (!bandeau || !accepter || !refuser ||
          !personnaliser || !preferences || !enregistrer ||
          !gerer || !statistiques || !marketing) {

          console.error("Revogue : éléments du bandeau manquants.");
          return;
      }

      console.log("Revogue : JavaScript cookies chargé.");

      // Afficher le bandeau.
      function afficherBandeau() {

          bandeau.hidden = false;
          bandeau.style.removeProperty("display");

          gerer.hidden = true;
      }

      // Fermer le bandeau.
      function fermerBandeau() {

          bandeau.hidden = true;

          bandeau.style.setProperty(
              "display",
              "none",
              "important"
          );

          preferences.hidden = true;

          personnaliser.setAttribute(
              "aria-expanded",
              "false"
          );

          gerer.hidden = false;
      }

      // Enregistrer les préférences.
      function sauvegarder(stats, pubs) {

          const choix = {
              essentiels: true,
              statistiques: stats,
              marketing: pubs,
              date: new Date().toISOString(),
              expiration: Date.now() + DUREE
          };

          try {

              localStorage.setItem(
                  CLE,
                  JSON.stringify(choix)
              );

          } catch (erreur) {

              console.warn(
                  "Impossible de mémoriser les préférences.",
                  erreur
              );
          }

          statistiques.checked = stats;
          marketing.checked = pubs;

          fermerBandeau();

          document.dispatchEvent(
              new CustomEvent("revogue:consentement", {
                  detail: choix
              })
          );

          console.log("Préférences cookies :", choix);
      }

      // Bouton : Tout accepter.
      accepter.addEventListener("click", function (event) {

          event.preventDefault();

          sauvegarder(true, true);

      });

      // Bouton : Tout refuser.
      refuser.addEventListener("click", function (event) {

          event.preventDefault();

          sauvegarder(false, false);

      });

      // Bouton : Personnaliser mes choix.
      personnaliser.addEventListener("click", function (event) {

          event.preventDefault();

          preferences.hidden = !preferences.hidden;

          personnaliser.setAttribute(
              "aria-expanded",
              String(!preferences.hidden)
          );

      });

      // Bouton : Enregistrer mes préférences.
      enregistrer.addEventListener("click", function (event) {

          event.preventDefault();

          sauvegarder(
              statistiques.checked,
              marketing.checked
          );

      });

      // Bouton : Gérer mes cookies.
      gerer.addEventListener("click", function (event) {

          event.preventDefault();

          afficherBandeau();

          preferences.hidden = false;

          personnaliser.setAttribute(
              "aria-expanded",
              "true"
          );

      });

      // Vérification des préférences au chargement.
      try {

          const choix = JSON.parse(
              localStorage.getItem(CLE)
          );

          if (
              choix &&
              typeof choix.expiration === "number" &&
              choix.expiration > Date.now() &&
              typeof choix.statistiques === "boolean" &&
              typeof choix.marketing === "boolean"
          ) {

              statistiques.checked = choix.statistiques;
              marketing.checked = choix.marketing;

              fermerBandeau();

              document.dispatchEvent(
                  new CustomEvent("revogue:consentement", {
                      detail: choix
                  })
              );

          } else {

              localStorage.removeItem(CLE);

              afficherBandeau();

          }

      } catch (erreur) {

          afficherBandeau();

      }
  }

  // Initialisation, même si la page est déjà chargée.
  if (document.readyState === "loading") {

      document.addEventListener(
          "DOMContentLoaded",
          initialiserCookies
      );

  } else {

      initialiserCookies();

  }

})();
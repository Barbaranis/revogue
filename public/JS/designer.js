/* =========================================================
   REVOGUE - ESPACE DESIGNER
========================================================= */

document.addEventListener('DOMContentLoaded', function () {

    const studio = document.querySelector('.rv-designer');

    if (!studio) return;


    // =====================================================
    // 1. FILTRAGE DES LOTS
    // =====================================================

    const recherche = document.getElementById('ds-recherche');

    const matiere = document.getElementById('ds-matiere');

    const lots = studio.querySelectorAll('.ds-lot');

    const aucun = document.getElementById('ds-aucun');


    function normaliser(texte) {

        return String(texte || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .trim();

    }


    function filtrerLots() {

        const texte = normaliser(recherche?.value);

        const choix = normaliser(matiere?.value);

        let visibles = 0;


        lots.forEach(function (lot) {

            const contenu = normaliser(
                lot.dataset.recherche
            );

            const type = normaliser(
                lot.dataset.matiere
            );

            const rechercheOK = contenu.includes(texte);

            const matiereOK = !choix || type === choix;

            const afficher = rechercheOK && matiereOK;

            lot.hidden = !afficher;

            if (afficher) visibles++;

        });


        if (aucun) {

            aucun.hidden = visibles !== 0;

        }

    }


    recherche?.addEventListener('input', filtrerLots);

    matiere?.addEventListener('change', filtrerLots);

    filtrerLots();


    // =====================================================
    // 2. COPIER LA RÉFÉRENCE DE RETRAIT
    // =====================================================

    studio.addEventListener('click', async function (event) {

        const bouton = event.target.closest('.rd-copy');

        if (!bouton) return;

        const reference = bouton.dataset.reference;

        if (!reference) return;


        try {

            await navigator.clipboard.writeText(reference);

            bouton.textContent = 'Référence copiée ✓';

            bouton.classList.add('copie');


            setTimeout(function () {

                bouton.textContent = 'Copier ma référence';

                bouton.classList.remove('copie');

            }, 2500);


        } catch (erreur) {

            // Solution alternative si le navigateur
            // bloque l'accès au presse-papiers.

            window.prompt(
                'Copiez votre référence de retrait :',
                reference
            );

        }

    });


    // =====================================================
    // 3. CONFIRMATION AVANT ANNULATION
    // =====================================================

    studio.addEventListener('submit', function (event) {

        const formulaire = event.target;

        if (!formulaire.querySelector('.rd-annuler')) {

            return;

        }

        const confirmation = window.confirm(

            'Voulez-vous vraiment annuler cette réservation ?\n\n' +

            'Le lot redeviendra disponible pour les autres designers ' +

            'et votre référence de retrait sera invalidée.'

        );

        if (!confirmation) {

            event.preventDefault();

        }

    });

});
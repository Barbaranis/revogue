
// REVOGUE — Gestion du paiement et des promotions
// Le montant définitif reste vérifié par PHP.

(() => {
    'use strict';

    const root = document.querySelector('.rv-checkout');

    if (!root) return;

    const modes = [...root.querySelectorAll(
        'input[name="reception"]'
    )];

    const input = root.querySelector('#ck-code');
    const bouton = root.querySelector('#ck-appliquer');
    const message = root.querySelector('#ck-promo-message');

    if (!modes.length || !input || !bouton || !message) {
        return;
    }

    // ==========================================
    // 1. RÉCUPÉRATION DES DONNÉES
    // ==========================================

    const sousTotal = Number(root.dataset.total);

    let offres = [];

    let frais = {
        domicile: 599,
        relais: 399,
        magasin: 0
    };

    let apercuDisponible =
        root.dataset.promotionsReady === '1';

    try {

        const data = JSON.parse(
            root.dataset.promotions || '[]'
        );

        if (!Array.isArray(data)) {
            throw new Error('Données invalides');
        }

        offres = data;

        const tarifs = JSON.parse(
            root.dataset.frais || '{}'
        );

        for (const mode of Object.keys(frais)) {

            if (
                Number.isInteger(tarifs[mode])
                && tarifs[mode] >= 0
            ) {
                frais[mode] = tarifs[mode];
            }

        }

    } catch (erreur) {

        apercuDisponible = false;

    }

    // ==========================================
    // 2. PROMOTIONS ACTIVES
    // ==========================================

    const promotions = new Map(
        offres
            .filter(offre =>
                Number.isInteger(offre.pourcentage)
                && offre.pourcentage >= 1
                && offre.pourcentage <= 80
            )
            .map(offre => [
                offre.code,
                offre.pourcentage
            ])
    );

    const euros = montant =>
        new Intl.NumberFormat('fr-FR', {
            style: 'currency',
            currency: 'EUR'
        }).format(montant / 100);

    const code = () =>
        input.value.trim().toUpperCase();

    let pct = 0;

    // ==========================================
    // 3. MESSAGES DE CONFIRMATION ET D'ERREUR
    // ==========================================

    function informer(texte, etat = '') {

        message.textContent = texte;
        message.dataset.state = etat;

        input.setAttribute(
            'aria-invalid',
            etat === 'invalid' ? 'true' : 'false'
        );

    }

    // ==========================================
    // 4. ACTUALISATION DU RÉCAPITULATIF
    // ==========================================

    function actualiser() {

        const mode = modes.find(
            element => element.checked
        )?.value || 'domicile';

        // Affichage des champs de réception.

        root.querySelectorAll('[data-ck-mode]')
            .forEach(bloc => {

                const actif =
                    bloc.dataset.ckMode === mode;

                bloc.hidden = !actif;

                bloc.querySelectorAll(
                    'input, select, textarea'
                ).forEach(champ => {

                    champ.disabled = !actif;
                    champ.required = actif;

                });

            });

        // Calcul des frais de réception.

        const livraison = Number(frais[mode] || 0);

        // Calcul de la réduction en centimes.

        const remise = Math.floor(
            (sousTotal * pct + 50) / 100
        );

        // Calcul du montant total.

        const total = sousTotal - remise + livraison;

        // Affichage de la réduction.

        root.querySelector('#ck-remise-row')
            .hidden = pct === 0;

        root.querySelector('#ck-remise-label')
            .textContent = `Réduction (${pct} %)`;

        root.querySelector('#ck-remise')
            .textContent = '−' + euros(remise);

        // Affichage des frais.

        root.querySelector('#ck-frais')
            .textContent = livraison
                ? euros(livraison)
                : 'Gratuit';

        // Affichage du nouveau total.

        root.querySelector('#ck-total')
            .textContent = euros(total);

    }

    // ==========================================
    // 5. APPLICATION DU CODE PROMOTIONNEL
    // ==========================================

    function appliquer(normaliser = false) {

        const valeur = code();

        if (normaliser) {
            input.value = valeur;
        }

        pct = 0;

        if (!valeur) {

            informer('Aucun code promotionnel saisi.');

        } else if (!apercuDisponible) {

            informer(
                'Aperçu indisponible. Le serveur vérifiera votre code à la confirmation.',
                'pending'
            );

        } else if (promotions.has(valeur)) {

            pct = promotions.get(valeur);

            informer(
                `Code ${valeur} appliqué : ${pct} % de réduction.`,
                'valid'
            );

        } else {

            informer(
                'Code promotionnel invalide, inactif ou expiré.',
                'invalid'
            );

        }

        actualiser();

    }

    // ==========================================
    // 6. ÉVÉNEMENTS
    // ==========================================

    // Bouton Appliquer.

    bouton.addEventListener('click', () => {

        appliquer(true);

    });

    // Application avec la touche Entrée.

    input.addEventListener('keydown', event => {

        if (
            event.key === 'Enter'
            && !event.isComposing
        ) {

            event.preventDefault();

            appliquer(true);

        }

    });

    // Application automatique pendant la saisie.

    input.addEventListener('input', () => {

        appliquer();

    });

    // Changement du mode de réception.

    modes.forEach(mode => {

        mode.addEventListener('change', actualiser);

    });

    // Normalisation avant l'envoi du formulaire.

    input.form?.addEventListener('submit', () => {

        appliquer(true);

    });

    // ==========================================
    // 7. INITIALISATION
    // ==========================================

    if (code()) {

        appliquer();

    } else {

        actualiser();

    }

})();

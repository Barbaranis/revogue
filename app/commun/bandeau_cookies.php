<?php
// REVOGUE : Bandeau de consentement aux cookies.

// Protection contre les accès directs.
if (!defined('REVOGUE_ENTRY')) {
    http_response_code(403);
    exit;
}
?>

<link rel="stylesheet" href="/css/consentement.css?v=2">

<section
    id="rv-cookie-banner"
    class="rv-cookie-banner"
    aria-labelledby="rv-cookie-title"
>

    <!-- En-tête du bandeau -->
    <div class="rv-cookie-header">

        <div class="rv-cookie-icon">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.5">
                <path d="M12 2a10 10 0 1 0 10 10
                         5 5 0 0 1-5-5
                         5 5 0 0 1-5-5Z"/>
                <circle cx="8" cy="9" r="1"/>
                <circle cx="14" cy="15" r="1"/>
                <circle cx="7" cy="16" r="1"/>
            </svg>
        </div>

        <div>
            <span class="rv-cookie-eyebrow">
                REVOGUE · CONFIDENTIALITÉ
            </span>

            <h2 id="rv-cookie-title">
                Des cookies responsables.
            </h2>
        </div>

    </div>

    <!-- Présentation -->
    <p class="rv-cookie-description">
        Votre confidentialité compte pour nous.
        Nous utilisons des cookies nécessaires au
        fonctionnement de notre site. Vous pouvez choisir
        d'autoriser ou non les cookies facultatifs,
        si de tels outils sont utilisés.
    </p>

    <!-- Préférences personnalisées -->
    <div id="rv-cookie-preferences" hidden>

        <div class="rv-cookie-option">

            <div>
                <strong>Cookies essentiels</strong>
                <small>
                    Connexion, panier et sécurité.
                </small>
            </div>

            <input type="checkbox"
                   aria-label="Cookies essentiels"
                   checked disabled>

        </div>

        <div class="rv-cookie-option">

            <label for="rv-cookie-stats">
                <strong>Cookies statistiques</strong>
                <small>
                    Analyse de la fréquentation du site.
                </small>
            </label>

            <input type="checkbox" id="rv-cookie-stats">

        </div>

        <div class="rv-cookie-option">

            <label for="rv-cookie-marketing">
                <strong>Cookies marketing</strong>
                <small>
                    Personnalisation des publicités.
                </small>
            </label>

            <input type="checkbox" id="rv-cookie-marketing">

        </div>

        <button type="button"
                id="rv-cookie-save"
                class="rv-cookie-btn rv-cookie-primary">
            Enregistrer mes préférences
        </button>

    </div>

    <!-- Boutons de consentement -->
    <div class="rv-cookie-actions">

        <button type="button"
                id="rv-cookie-accept"
                class="rv-cookie-btn rv-cookie-primary">
            Tout accepter
        </button>

        <button type="button"
                id="rv-cookie-refuse"
                class="rv-cookie-btn rv-cookie-primary">
            Tout refuser
        </button>

    </div>

    <button type="button"
            id="rv-cookie-customize"
            class="rv-cookie-customize"
            aria-expanded="false"
            aria-controls="rv-cookie-preferences">
        Personnaliser mes choix
    </button>

    <!-- Liens juridiques -->
    <div class="rv-cookie-links">
        <a href="?p=cookies">Politique de cookies</a>
        <span>·</span>
        <a href="?p=confidentialite">Confidentialité</a>
    </div>

</section>

<!-- Bouton pour modifier ses préférences ultérieurement -->
<button type="button"
        id="rv-cookie-settings"
        class="rv-cookie-settings"
        hidden>
    Gérer mes cookies
</button>

<script src="/js/consentement.js?v=2" defer></script>
<?php

if (!defined('REVOGUE_ENTRY')) {
    http_response_code(403);
    exit;
}

// Rôle de l'utilisateur
$role = (int) ($u['role_id'] ?? 0);

// Navigation principale
$navigation = [
    'accueil'   => 'Accueil',
    'catalogue' => 'Boutique',
    'galerie'   => 'Créations',
    'magasins'  => 'Nos magasins',
    'histoire'  => 'Notre histoire',
    'dons'      => 'Faire un don'
];

if ($role === 2) {
    $navigation['designer'] = 'Atelier designer';
}

if (in_array($role, [3, 4], true)) {
    $navigation['admin'] = 'Administration';
}

// Logo
$logo = 'Images/logo/logo.png';

// Recherche
$recherche = is_string($_GET['recherche'] ?? null)
    ? trim($_GET['recherche'])
    : '';

// Titres des pages
$titres = [
    'accueil'         => 'Accueil',
    'galerie'         => 'Créations',
    'histoire'        => 'Notre histoire',
    'catalogue'       => 'Boutique',
    'produit'         => 'Détail du produit',
    'magasins'        => 'Nos magasins',
    'dons'            => 'Faire un don',
    'connexion'       => 'Connexion',
    'inscription'     => 'Créer un compte',
    'compte'          => 'Mon compte',
    'panier'          => 'Mon panier',
    'checkout'        => 'Finaliser ma commande',
    'commandes'       => 'Mes commandes',
    'designer'        => 'Atelier designer',
    'admin'           => 'Administration',

    // Pages juridiques
    'cgu'             => 'Conditions générales d’utilisation',
    'cgv'             => 'Conditions générales de vente',
    'confidentialite' => 'Politique de confidentialité',
    'mentions-legales'=> 'Mentions légales',
    'cookies'         => 'Politique de cookies',
    'retractation'    => 'Retours et rétractation',

    '404'             => 'Page introuvable'
];

// Feuilles de style
$styles = [
    'style',
    'footer',
    'accueil',
    'catalogue',
    'produit',
    'auth',
    'panier',
    'commande',
    'magasins',
    'dons',
    'designer',
    'admin',
    'responsive',
    'compte',
    'legal',
    'entete'
];

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="ReVogue, la mode responsable et la seconde main.">

    <meta name="theme-color" content="#24382e">

    <title><?= e($titres[$p] ?? 'Accueil') ?> | ReVogue</title>

    <!-- Favicon -->
    <link rel="icon"
          href="Images/favicon.svg"
          type="image/svg+xml">

    <!-- Polices -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- Icônes -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Chargement des CSS -->
    <?php foreach ($styles as $style): ?>

        <?php

        $chemin = 'CSS/' . $style . '.css';

        $fichier = rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/\\') . '/' . $chemin;

        $version = is_file($fichier)
            ? filemtime($fichier)
            : 1;

        ?>

        <link rel="stylesheet"
              href="<?= e($chemin) ?>?v=<?= $version ?>">

    <?php endforeach; ?>

    <!-- JavaScript -->
    <script defer src="JS/interface.js?v=foret3"></script>

</head>

<body data-revogue-interface="foret-v3">

    <!-- Accessibilité -->
    <a class="skip-link" href="#contenu-principal">
        Aller au contenu
    </a>

    <!-- Bandeau supérieur -->
    <div class="rv-announcement">
        Une seconde vie, un nouveau style.
    </div>

    <!-- En-tête -->
    <header class="rv-header">

        <div class="rv-header-inner">

            <!-- Menu mobile -->
            <button id="menu"
                    class="rv-menu"
                    type="button"
                    aria-label="Ouvrir le menu"
                    aria-controls="navigation"
                    aria-expanded="false">

                <svg class="rv-header-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>

            </button>

            <!-- Logo -->
            <a class="rv-logo"
               href="?p=accueil"
               aria-label="ReVogue - Accueil">

                <?php if (is_file(rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/\\') . '/' . $logo)): ?>
                    <img src="<?= e($logo) ?>" alt="Logo ReVogue" loading="eager">
                <?php else: ?>
                    <span class="rv-wordmark">revogue<b>.</b></span>
                <?php endif; ?>

            </a>

            <!-- Navigation -->
            <nav id="navigation"
                 class="rv-nav"
                 aria-label="Navigation principale">

                <?php foreach ($navigation as $route => $label): ?>

                    <a href="?p=<?= e($route) ?>"
                       class="<?= $p === $route ? 'active' : '' ?>
                              <?= $route === 'dons' ? 'rv-donation' : '' ?>"
                       <?= $p === $route ? 'aria-current="page"' : '' ?>>

                        <?= e($label) ?>

                    </a>

                <?php endforeach; ?>

            </nav>

            <!-- Actions utilisateur -->
            <div class="rv-actions">

                <!-- Recherche -->
                <button id="search-toggle"
                        type="button"
                        aria-label="Rechercher"
                        aria-controls="header-search"
                        aria-expanded="false">

                    <svg class="rv-header-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.4"/><path d="m16 16 4 4"/></svg>

                </button>

                <!-- Compte -->
                <a href="?p=<?= $u ? 'compte' : 'connexion' ?>"
                   aria-label="Mon compte">

                    <svg class="rv-header-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="7.5" r="3.5"/><path d="M5 21v-2a7 7 0 0 1 14 0v2Z"/></svg>

                </a>

                <!-- Panier -->
                <?php if (!$u || $role === 1): ?>

                    <a href="?p=panier"
                       aria-label="Mon panier">

                        <svg class="rv-header-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="8" width="14" height="13" rx="2"/><path d="M9 8V5a3 3 0 0 1 6 0v3"/></svg>

                    </a>

                <?php endif; ?>

            </div>

        </div>

        <!-- Formulaire de recherche -->
        <form id="header-search"
              class="rv-search"
              method="get"
              action="index.php"
              role="search"
              hidden>

            <input type="hidden"
                   name="p"
                   value="catalogue">

            <input type="search"
                   id="header-search-input"
                   name="recherche"
                   placeholder="Rechercher une pièce..."
                   aria-label="Rechercher un produit"
                   value="<?= e($recherche) ?>"
                   required>

            <button type="submit">
                Rechercher
            </button>

            <button type="button"
                    id="search-close"
                    aria-label="Fermer la recherche">

                <svg class="rv-header-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>

            </button>

        </form>

    </header>

    <main id="contenu-principal">
<?php

// ==========================================
// REVOGUE - EN-TETE ET NAVIGATION
// ==========================================

// 1. Récupération du rôle de l'utilisateur

$role = (int)($u['role_id'] ?? 0);

// 2. Navigation principale

$navigation = [
    'accueil'   => 'Accueil',
    'catalogue' => 'Boutique',
    'magasins'  => 'Nos magasins'
];

// Navigation du visiteur et du client

if (!$u || $role === 1) {
    $navigation['dons'] = 'Faire un don';
}

// Navigation du designer

if ($role === 2) {
    $navigation['designer'] = 'Atelier designer';
}

// Navigation de l'administrateur

if ($role === 3) {
    $navigation['admin'] = 'Administration';
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Revogue, une boutique de seconde main dédiée à la mode responsable et au recyclage.">

    <meta name="theme-color" content="#24382e">

    <title>Revogue | <?= e(ucfirst($p)) ?></title>

    <!-- Favicon -->

    <link rel="icon" type="image/svg+xml"
          href="Images/favicon.svg">

    <!-- Polices Google Fonts -->

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- Icônes Font Awesome -->

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Feuilles de style générales -->

    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/entete.css">
    <link rel="stylesheet" href="CSS/footer.css">

    <!-- Feuilles de style des pages -->

    <link rel="stylesheet" href="CSS/accueil.css">
    <link rel="stylesheet" href="CSS/catalogue.css">
    <link rel="stylesheet" href="CSS/produit.css">
    <link rel="stylesheet" href="CSS/auth.css">
    <link rel="stylesheet" href="CSS/panier.css">
    <link rel="stylesheet" href="CSS/commande.css">
    <link rel="stylesheet" href="CSS/magasins.css">
    <link rel="stylesheet" href="CSS/dons.css">
    <link rel="stylesheet" href="CSS/designer.css">
    <link rel="stylesheet" href="CSS/admin.css">

    <!-- Responsive : toujours en dernier -->

    <link rel="stylesheet" href="CSS/responsive.css">

    <!-- JavaScript -->

    <script defer src="JS/interface.js"></script>

</head>

<body>

    <!-- Accessibilité -->

    <a class="skip-link" href="#contenu-principal">
        Aller au contenu
    </a>

    <!-- Bandeau supérieur -->

    <div class="top">
        UNE SECONDE VIE, UN NOUVEAU STYLE.
    </div>

    <!-- En-tête principal -->

    <header class="revogue-header">

        <div class="header-container">

            <!-- Menu mobile -->

            <button id="menu"
                    type="button"
                    aria-controls="navigation"
                    aria-expanded="false"
                    aria-label="Ouvrir le menu">

                <i class="fa-solid fa-bars"></i>

            </button>

            <!-- Logo -->

            <a class="logo"
               href="?p=accueil"
               aria-label="Revogue - Accueil">

                revogue<span>.</span>

            </a>

            <!-- Actions utilisateur -->

            <div class="header-actions">

                <!-- Recherche -->

                <button type="button"
                        id="search-toggle"
                        aria-controls="header-search"
                        aria-expanded="false"
                        aria-label="Recherche">

                    <i class="fa-solid fa-magnifying-glass"></i>

                </button>

                <!-- Compte utilisateur -->

                <a href="?p=<?= $u ? 'compte' : 'connexion' ?>"
                   aria-label="Mon compte">

                    <i class="fa-regular fa-user"></i>

                </a>

                <!-- Panier -->

                <?php if (!$u || $role === 1): ?>

                    <a href="?p=panier"
                       aria-label="Mon panier">

                        <i class="fa-solid fa-bag-shopping"></i>

                    </a>

                <?php endif; ?>

            </div>

        </div>

        <!-- Navigation principale -->

        <nav id="navigation"
             aria-label="Navigation principale">

            <?php foreach ($navigation as $route => $label): ?>

                <a href="?p=<?= e($route) ?>"
                   <?= $p === $route ? 'aria-current="page"' : '' ?>>

                    <?= e($label) ?>

                </a>

            <?php endforeach; ?>

        </nav>

        <!-- Formulaire de recherche -->

        <form id="header-search"
              method="get"
              hidden>

            <input type="hidden"
                   name="p"
                   value="catalogue">

            <input type="search"
                   name="recherche"
                   aria-label="Rechercher un produit"
                   placeholder="Rechercher une pièce..."
                   required>

            <button type="submit">
                Rechercher
            </button>

        </form>

    </header>

    <!-- Début du contenu principal -->

    <main id="contenu-principal">
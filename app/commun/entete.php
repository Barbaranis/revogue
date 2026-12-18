<?php
/** REVOGUE — En-tête et bandeau des offres actives. */
if (!defined('REVOGUE_ENTRY')) {
    http_response_code(403);
    exit;
}

// Rôle et navigation principale.
$role = (int) ($u['role_id'] ?? 0);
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

// Promotions : mêmes conditions que lors de la validation de la commande.
// La lecture seule ne modifie aucune donnée dans MySQL.
$rvOffresEntete = [];
try {
    $rvOffresEntete = q(
        'SELECT code, pourcentage, debut, fin
         FROM promotions
         WHERE actif = 1
           AND CURRENT_DATE BETWEEN debut AND fin
           AND pourcentage BETWEEN 1 AND 80
         ORDER BY pourcentage DESC, code ASC'
    )->fetchAll();
} catch (Throwable $exception) {
    // Une erreur de lecture des promotions ne doit pas bloquer le site.
    error_log('[Revogue promotions entete] ' . $exception->getMessage());
}

$logo = 'Images/logo/logo.png';
$recherche = is_string($_GET['recherche'] ?? null)
    ? trim($_GET['recherche']) : '';

$titres = [
    'accueil' => 'Accueil',
    'galerie' => 'Créations',
    'histoire' => 'Notre histoire',
    'catalogue' => 'Boutique',
    'produit' => 'Détail du produit',
    'magasins' => 'Nos magasins',
    'dons' => 'Faire un don',
    'connexion' => 'Connexion',
    'inscription' => 'Créer un compte',
    'compte' => 'Mon compte',
    'panier' => 'Mon panier',
    'checkout' => 'Finaliser ma commande',
    'commandes' => 'Mes commandes',
    'designer' => 'Atelier designer',
    'admin' => 'Administration',
    'cgu' => 'Conditions générales d’utilisation',
    'cgv' => 'Conditions générales de vente',
    'confidentialite' => 'Politique de confidentialité',
    'mentions-legales' => 'Mentions légales',
    'cookies' => 'Politique de cookies',
    'retractation' => 'Retours et rétractation',
    '404' => 'Page introuvable',
    '403' => 'Accès interdit'
];

$styles = [
    'style', 'footer', 'accueil', 'catalogue', 'produit', 'auth',
    'panier', 'commande', 'magasins', 'dons', 'designer', 'admin',
    'responsive', 'compte', 'legal', 'entete'
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ReVogue, la mode responsable et la seconde main.">
    <meta name="theme-color" content="#24382e">
    <title><?= e($titres[$p] ?? 'Accueil') ?> | ReVogue</title>
    <link rel="icon" href="Images/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <?php foreach ($styles as $style): ?>
        <?php
        $chemin = 'CSS/' . $style . '.css';
        $fichier = rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/\\') . '/' . $chemin;
        $version = is_file($fichier) ? filemtime($fichier) : 1;
        ?>
        <link rel="stylesheet" href="<?= e($chemin) ?>?v=<?= (int) $version ?>">
    <?php endforeach; ?>
    <style>
        /* Bandeau isolé : aucune modification des styles du menu ou du footer. */
        .rv-announcement.rv-offres {
            box-sizing: border-box;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px 18px;
            width: 100%;
            height: auto;
            max-height: none;
            min-height: 44px;
            padding: 9px 16px;
            background: #24382e;
            color: #fffaf0;
            font: 500 13px/1.5 'DM Sans', Arial, sans-serif;
            letter-spacing: normal;
            text-transform: none;
            text-align: center;
            overflow: visible;
        }
        .rv-offres .rv-offres-label {
            color: #efc7a8;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .13em;
            text-transform: uppercase;
        }
        .rv-offres .rv-offres-list {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px 14px;
            min-width: 0;
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .rv-offres .rv-offre {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 5px 7px;
            min-width: 0;
            margin: 0;
            padding: 0;
            color: inherit;
        }
        .rv-offres .rv-offre strong { color: #fffaf0; font-weight: 700; }
        .rv-offres .rv-offre-code {
            display: inline-block;
            max-width: 100%;
            padding: 2px 8px;
            border: 1px dashed #dcc6ae;
            border-radius: 5px;
            background: #fffaf0;
            color: #24382e;
            font: 700 12px/1.5 'DM Sans', Arial, sans-serif;
            letter-spacing: .04em;
            overflow-wrap: anywhere;
            user-select: all;
        }
        .rv-offres .rv-offres-lien {
            color: #fffaf0;
            font-size: 12px;
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 3px;
        }
        .rv-offres .rv-offres-lien:hover { color: #efc7a8; }
        .rv-offres .rv-offres-lien:focus-visible { outline: 2px solid #efc7a8; outline-offset: 4px; }
        .rv-offres .rv-offres-note { font-size: 11px; color: #e0e9e2; }
        @media (max-width: 600px) {
            .rv-announcement.rv-offres { gap: 5px 10px; padding: 9px 12px; font-size: 12px; }
            .rv-offres .rv-offres-list { width: 100%; }
        }
    </style>
    <script defer src="JS/interface.js?v=foret3"></script>
</head>
<body data-revogue-interface="foret-v3">
    <a class="skip-link" href="#contenu-principal">Aller au contenu</a>

    <!-- Bandeau dynamique. Le slogan revient si aucune promotion n'est active. -->
    <?php if ($rvOffresEntete): ?>
        <div class="rv-announcement rv-offres" aria-label="Offres promotionnelles en cours">
            <span class="rv-offres-label">Les privilèges Revogue</span>
            <ul class="rv-offres-list">
                <?php foreach ($rvOffresEntete as $rvOffreEntete): ?>
                    <li class="rv-offre">
                        <strong>−<?= (int) $rvOffreEntete['pourcentage'] ?> % sur les articles</strong>
                        <span>avec le code</span>
                        <code class="rv-offre-code"><?= e((string) $rvOffreEntete['code']) ?></code>
                    </li>
                <?php endforeach; ?>
            </ul>
            <span class="rv-offres-note">Hors frais de livraison · Un code par commande</span>
            <a class="rv-offres-lien" href="?p=catalogue">Découvrir la collection <span aria-hidden="true">→</span></a>
        </div>
    <?php else: ?>
        <div class="rv-announcement">Une seconde vie, un nouveau style.</div>
    <?php endif; ?>

    <header class="rv-header">
        <div class="rv-header-inner">
            <!-- Menu mobile -->
            <button id="menu" class="rv-menu" type="button" aria-label="Ouvrir le menu" aria-controls="navigation" aria-expanded="false">
                <svg class="rv-header-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <!-- Logo -->
            <a class="rv-logo" href="?p=accueil" aria-label="ReVogue - Accueil">
                <?php if (is_file(rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/\\') . '/' . $logo)): ?>
                    <img src="<?= e($logo) ?>" alt="Logo ReVogue" loading="eager">
                <?php else: ?>
                    <span class="rv-wordmark">revogue<b>.</b></span>
                <?php endif; ?>
            </a>
            <!-- Navigation -->
            <nav id="navigation" class="rv-nav" aria-label="Navigation principale">
                <?php foreach ($navigation as $route => $label): ?>
                    <a href="?p=<?= e($route) ?>" class="<?= $p === $route ? 'active' : '' ?> <?= $route === 'dons' ? 'rv-donation' : '' ?>" <?= $p === $route ? 'aria-current="page"' : '' ?>>
                        <?= e($label) ?>
                    </a>
                <?php endforeach; ?>
            </nav>
            <!-- Actions utilisateur -->
            <div class="rv-actions">
                <button id="search-toggle" type="button" aria-label="Rechercher" aria-controls="header-search" aria-expanded="false">
                    <svg class="rv-header-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.4"/><path d="m16 16 4 4"/></svg>
                </button>
                <a href="?p=<?= $u ? 'compte' : 'connexion' ?>" aria-label="Mon compte">
                    <svg class="rv-header-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="7.5" r="3.5"/><path d="M5 21v-2a7 7 0 0 1 14 0v2Z"/></svg>
                </a>
                <?php if (!$u || $role === 1): ?>
                    <a href="?p=panier" aria-label="Mon panier">
                        <svg class="rv-header-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="8" width="14" height="13" rx="2"/><path d="M9 8V5a3 3 0 0 1 6 0v3"/></svg>
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <!-- Formulaire de recherche -->
        <form id="header-search" class="rv-search" method="get" action="index.php" role="search" hidden>
            <input type="hidden" name="p" value="catalogue">
            <input type="search" id="header-search-input" name="recherche" placeholder="Rechercher une pièce..." aria-label="Rechercher un produit" value="<?= e($recherche) ?>" required>
            <button type="submit">Rechercher</button>
            <button type="button" id="search-close" aria-label="Fermer la recherche">
                <svg class="rv-header-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </form>
    </header>
    <main id="contenu-principal">

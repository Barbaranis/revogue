
<?php

function e($valeur) {
    return htmlspecialchars(
        (string) $valeur,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Formater un prix en euros
if (!function_exists('money')) {
    function money($montant) {
        return number_format(
            (float) $montant,
            2,
            ',',
            ' '
        ) . ' €';
    }
}

if (!function_exists('montantPanier')) {
    function montantPanier($items) {
        $total = 0;

        foreach ($items as $item) {
            $prix = (float) ($item['prix'] ?? 0);
            $quantite = (int) ($item['quantite'] ?? 1);

            $reduction = function_exists('promo')
                ? (float) promo($item['id'])
                : 0;

            $total += $prix * (1 - $reduction / 100) * $quantite;
        }

        return $total;
    }
}

/* =========================================
   GESTION DES BOUTIQUES
========================================= */

// Connexion à la base de données
require_once __DIR__ . '/bdd/bdd.php';

// Initialisation des variables
$recherche = trim($_GET['recherche'] ?? '');
$ville = trim($_GET['ville'] ?? '');

$filtresActifs = ($recherche !== '' || $ville !== '');

$magasins = [];
$villes = [];


// Récupération des villes disponibles
$requeteVilles = $bdd->query("
    SELECT DISTINCT ville
    FROM magasin
    WHERE ville IS NOT NULL
    AND ville != ''
    ORDER BY ville ASC
");

$villes = $requeteVilles->fetchAll(PDO::FETCH_ASSOC);


// Recherche des boutiques
$sql = "SELECT * FROM magasin WHERE 1=1";

$parametres = [];


// Filtre par nom, ville ou code postal
if ($recherche !== '') {

    $sql .= " AND (
        nom LIKE ?
        OR ville LIKE ?
        OR code_postal LIKE ?
    )";

    $motRecherche = '%' . $recherche . '%';

    $parametres[] = $motRecherche;
    $parametres[] = $motRecherche;
    $parametres[] = $motRecherche;
}


// Filtre par ville
if ($ville !== '') {

    $sql .= " AND ville = ?";

    $parametres[] = $ville;
}


// Trier les boutiques
$sql .= " ORDER BY nom ASC";


// Exécuter la recherche SQL
$requete = $bdd->prepare($sql);
$requete->execute($parametres);

// Récupérer les magasins
$magasins = $requete->fetchAll(PDO::FETCH_ASSOC);

// Compter les magasins trouvés
$nombreMagasins = count($magasins);

// Initialisation de la variable utilisateur
$u = $u ?? false;



$navigation = [
    'accueil.php'   => 'Accueil',
    'boutique.php' => 'Boutique',
    'index.php'     => 'Nos magasins',
    'dons.php'      => 'Faire un don'
];

$logo = 'Image/logo.png';

$titres = [

    // Pages principales du site

    'accueil'         => 'Accueil',
    'catalogue'       => 'Boutique',
    'produit'         => 'Détail du produit',
    'magasins'        => 'Nos magasins',
    'dons'            => 'Faire un don',

    // Pages liées aux utilisateurs

    'connexion'       => 'Connexion',
    'inscription'     => 'Créer un compte',
    'compte'          => 'Mon compte',

    // Pages liées aux achats

    'panier'          => 'Mon panier',
    'checkout'        => 'Finaliser ma commande',
    'commandes'       => 'Mes commandes',

    // Espaces professionnels

    'designer'        => 'Atelier designer',
    'admin'           => 'Administration',

    // Pages juridiques du site

    'cgu'             => 'Conditions générales d’utilisation',
    'cgv'             => 'Conditions générales de vente',
    'confidentialite' => 'Politique de confidentialité',
    'mentions-legales'=> 'Mentions légales',
    'cookies'         => 'Politique de cookies',
    'retractation'    => 'Retours et rétractation',

    // Page affichée lorsqu'une adresse est introuvable

    '404'             => 'Page introuvable'
];

$styles = [

    'style',       // Style général du site
    'footer',      // Pied de page
    'accueil',     // Page d'accueil
    'catalogue',   // Catalogue des produits
    'produit',     // Fiche détaillée d'un produit
    'auth',        // Connexion et inscription
    'panier',      // Panier du client
    'commande',    // Gestion des commandes
    'magasins',    // Page des magasins
    'dons',        // Page des dons
    'designer',    // Espace designer
    'admin',       // Espace administrateur
    'responsive',  // Adaptation aux différents écrans
    'compte',      // Espace personnel
    'legal',       // Pages juridiques
    'entete'       // Barre de navigation et en-tête

];

// Fin de la partie PHP.
// Le navigateur va maintenant recevoir la structure HTML.

?>


<!-- ======================================
     1. BANNIÈRE PRINCIPALE
======================================= -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Découvrez les boutiques ReVogue et participez
                   à une mode responsable, accessible et circulaire.">

    <title>Panier | ReVogue</title>
    <link rel="stylesheet" href="css/panier.css">

    <link rel="icon"
          href="Image/favicon.svg"
          type="image/svg+xml">


    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">


    <script defer src="JS/interface.js"></script>

</head>
 
<body>
 
<header>
    <div class="rv-announcement">
        Une seconde vie, un nouveau style.
    </div>

    <header class="rv-header">
        <div class="rv-header-inner">

            <button id="menu"
                    class="rv-menu"
                    type="button"
                    aria-label="Ouvrir le menu"
                    aria-controls="navigation"
                    aria-expanded="false">
                <i class="fa-solid fa-bars" aria-hidden="true"></i>
            </button>

            <a class="rv-logo"
               href="?p=accueil"
               aria-label="ReVogue - Accueil">
                <img src="<?= e($logo) ?>"
                     alt="Logo ReVogue"
                     loading="eager">
            </a>

            <nav class="rv-nav" id="navigation">
                <?php foreach ($navigation as $route => $label): ?>
                    <a href="<?= e($route) ?>"
                       class="<?= $route === 'dons.php' ? 'rv-donation' : '' ?>">
                        <?= e($label) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <div class="rv-actions">
                <button id="search-toggle"
                        type="button"
                        aria-label="Rechercher"
                        aria-controls="header-search"
                        aria-expanded="false">
                    <i class="fa-solid fa-magnifying-glass"
                       aria-hidden="true"></i>
                </button>

                <a href="connexion.php" aria-label="Mon compte">
                    <i class="fa-regular fa-user" aria-hidden="true"></i>
                </a>

                <a href="panier.php" aria-label="Mon panier">
                    <i class="fa-solid fa-bag-shopping"
                       aria-hidden="true"></i>
                </a>
            </div>

        </div>

        <form id="header-search"
              class="rv-search"
              method="get"
              action="index.php"
              role="search"
              hidden>

            <input type="hidden" name="p" value="catalogue">

            <input type="search"
                   id="header-search-input"
                   name="recherche"
                   placeholder="Rechercher une pièce..."
                   aria-label="Rechercher un produit"
                   value="<?= e($recherche) ?>"
                   required>

            <button type="submit"><p>Rechercher</p></button>

            <button type="button"
                    id="search-close"
                    aria-label="Fermer la recherche">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </form>
    </header>
</header>

<?php


$items = [];

if (is_array($u) && isset($u['id'])) {
    $items = cart($u['id']);
}

?>

<h1>Votre panier.</h1>

<?php foreach ($items as $i): ?>

    <div class="panel line">

        <img src="Images/<?= e(imageProduit($i)) ?>"
             alt="<?= e($i['nom']) ?>">

        <div>

            <h3><?= e($i['nom']) ?></h3>

            <?= money(
                $i['prix'] * (1 - promo($i['id']) / 100)
            ) ?>

        </div>


        <form method="POST" action="panier.php">

    <input type="hidden" name="id"
           value="<?= (int) $i['id'] ?>">

    <input type="hidden" name="quantite" value="0">

    <button type="submit" class="secondary">
        Supprimer
    </button>

</form>

    </div>

<?php endforeach; ?>

<h2>Total : <?= money(montantPanier($items)) ?></h2>

<?php if ($items): ?>

    <a class="button" href="?p=checkout">
        Finaliser ma commande
    </a>

<?php else: ?>

    <p>Votre panier est vide.</p>

<?php endif; ?>


    </body>
    </html>
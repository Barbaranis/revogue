
<?php

// Fonction de sécurité
function e($valeur) {
    return htmlspecialchars(
        (string) $valeur,
        ENT_QUOTES,
        'UTF-8'
    );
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


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Découvrez les boutiques ReVogue et participez
                   à une mode responsable, accessible et circulaire.">

    <title>Nos magasins | ReVogue</title>
    <link rel="stylesheet" href="css/index.css">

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


                <i class="fa-solid fa-bars"
                   aria-hidden="true"></i>

            </button>


            <a class="rv-logo"
               href="?p=accueil"
               aria-label="ReVogue - Accueil">


               
                <img src="<?= e($logo) ?>"
                     alt="Logo ReVogue"
                     loading="eager">

            </a>


 <nav class="rv-nav">

            <?php foreach ($navigation as $route => $label): ?>

                <a href="<?= e($route) ?>"
                   class="<?= $route === 'dons.php'
                       ? 'rv-donation' : '' ?>">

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


                <a href="connexion.php"
                   aria-label="Mon compte">

                    <i class="fa-regular fa-user"
                       aria-hidden="true"></i>

                </a>

                    <a href="panier.php"
                       aria-label="Mon panier">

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

                <p>Rechercher</p>

            </button>


            <button type="button"
                    id="search-close"
                    aria-label="Fermer la recherche">

                <i class="fa-solid fa-xmark"
                   aria-hidden="true"></i>

            </button>

        </form>

    </header>

    <main id="contenu-principal">

        <section class="magasins-introduction">

            <span class="eyebrow">

                <p>LA MODE RESPONSABLE PRÈS DE CHEZ VOUS</p>

            </span>


            <h1>Découvrez nos magasins ReVogue.</h1>

            <p>Chez ReVogue, nous croyons que chaque vêtement,
                chaque accessoire et chaque objet mérite
                une seconde vie.

                Nos magasins sont des espaces dédiés à la mode
                responsable, à la créativité et à la solidarité.</p>

            <p>Retrouvez une sélection de vêtements,
                de chaussures et d'accessoires de seconde main,
                ainsi que des créations réalisées à partir
                de matières récupérées.</p>

            <a class="button" href="?p=catalogue">

                Découvrir notre collection

            </a>

        </section>

        <!-- =====================================================
     9. RECHERCHE DES BOUTIQUES
====================================================== -->


<section class="magasins-section"
         id="liste-boutiques">


    <div class="magasins-heading">


        <div>


            <span class="eyebrow">


                RETROUVEZ-NOUS


            </span>


            <h2>


                Trouvez votre boutique.


            </h2>


            <p>


                Recherchez une boutique ReVogue
                par son nom, sa ville ou son code postal.


            </p>


        </div>


    </div>




    <!-- Formulaire de recherche -->


    <form method="get"
          action="index.php#liste-boutiques"
          class="magasins-filters">


        <input type="hidden"
               name="p"
               value="magasins">




        <!-- Champ de recherche -->


        <div class="magasins-filter-group">


            <label for="recherche-magasin">


                Rechercher une boutique


            </label>


            <div class="magasins-search">


                <i class="fa-solid fa-magnifying-glass"
                   aria-hidden="true"></i>


                <input type="search"
                       id="recherche-magasin"
                       name="recherche"
                       placeholder="Nom, ville, code postal..."
                       value="<?= e($recherche) ?>">


            </div>


        </div>




        <!-- Sélection de la ville -->


        <div class="magasins-filter-group">


            <label for="ville">


                Sélectionner une ville


            </label>


            <select name="ville" id="ville" onchange="this.form.requestSubmit()">


                <option value="">


                    Toutes les villes


                </option>


                <?php foreach ($villes as $v): ?>


                    <option
                        value="<?= e($v['ville']) ?>"
                        <?= $ville === $v['ville']
                            ? 'selected'
                            : '' ?>>


                        <?= e($v['ville']) ?>


                    </option>


                <?php endforeach; ?>


            </select>


        </div>




        <!-- Bouton de recherche -->


        <button type="submit"
                class="button magasins-search-button">


            <i class="fa-solid fa-magnifying-glass"
               aria-hidden="true"></i>


            Rechercher


        </button>




        <?php if ($filtresActifs): ?>


            <a href="?p=magasins#liste-boutiques"
               class="magasins-reset">


                Réinitialiser


            </a>


        <?php endif; ?>


    </form>




    <!-- =================================================
         10. NOMBRE DE RÉSULTATS
    ================================================== -->


    <div class="magasins-results-heading">


        <div>


            <h3>


                <?= $ville !== ''
                    ? 'Boutiques à ' . e($ville)
                    : 'Toutes nos boutiques' ?>


            </h3>


            <p class="magasins-count">


                <?= $nombreMagasins
                 ?>


                <?= $nombreMagasins !== 1
                    ? 'boutiques trouvées'
                    : 'boutique trouvée' ?>


            </p>


        </div>


        <?php if ($filtresActifs): ?>


            <a href="?p=magasins#liste-boutiques"
               class="magasins-reset">


                Voir toutes les boutiques →


            </a>


        <?php endif; ?>


    </div>




    <!-- =================================================
         11. AFFICHAGE DES MAGASINS
    ================================================== -->


    <?php if (!empty($magasins)): ?>


        <div class="magasins-grid">


            <?php foreach ($magasins as $m): ?>


                <?php


                // Construction de l'adresse complète


                $adresseComplete = trim(
                    ($m['adresse'] ?? '') . ', ' .
                    ($m['code_postal'] ?? '') . ' ' .
                    ($m['ville'] ?? '') . ', France'
                );




                // Création du lien Google Maps


                $lienItineraire =
                    'https://www.google.com/maps/dir/?api=1'
                    . '&destination='
                    . rawurlencode($adresseComplete);




                // Nettoyage du numéro de téléphone


                $telephone = preg_replace(
                    '/[^0-9+]/',
                    '',
                    (string) ($m['telephone'] ?? '')
                );


                ?>




                <article class="magasin-card">




                    <!-- Illustration de la boutique -->


                    <div class="magasin-card-visual">


                        <div class="magasin-icon">


                            <i class="fa-solid fa-store"
                               aria-hidden="true"></i>


                        </div>


                        <span class="magasin-ville">


                            <i class="fa-solid fa-location-dot"
                               aria-hidden="true"></i>


                            <?= e($m['ville']) ?>


                        </span>


                        <span class="magasin-brand">


                            revogue.


                        </span>


                    </div>




                    <!-- Informations de la boutique -->


                    <div class="magasin-card-content">


                        <span class="eyebrow">


                            BOUTIQUE REVOGUE


                        </span>


                        <h2>


                            <?= e($m['nom']) ?>


                        </h2>




                        <!-- Adresse -->


                        <div class="magasin-info">


                            <div class="magasin-info-icon">


                                <i class="fa-solid fa-location-dot"
                                   aria-hidden="true"></i>


                            </div>


                            <div>


                                <h3>Adresse</h3>


                                <p>


                                    <?= e($m['adresse']) ?>


                                    <br>


                                    <?= e($m['code_postal']) ?>


                                    <?= e($m['ville']) ?>


                                </p>


                            </div>


                        </div>




                        <!-- Téléphone -->


                        <div class="magasin-info">


                            <div class="magasin-info-icon">


                                <i class="fa-solid fa-phone"
                                   aria-hidden="true"></i>


                            </div>


                            <div>


                                <h3>Téléphone</h3>


                                <?php if ($telephone !== ''): ?>


                                    <a href="tel:<?= e($telephone) ?>">


                                        <?= e($m['telephone']) ?>


                                    </a>


                                <?php else: ?>


                                    <p>Non renseigné</p>


                                <?php endif; ?>


                            </div>


                        </div>




                        <!-- Horaires -->


                        <div class="magasin-info">


                            <div class="magasin-info-icon">


                                <i class="fa-regular fa-clock"
                                   aria-hidden="true"></i>


                            </div>


                            <div>


                                <h3>Horaires</h3>


                                <p>


                                    <?= !empty($m['horaire'])
                                        ? nl2br(e($m['horaire']))
                                        : 'Horaires non renseignés' ?>


                                </p>


                            </div>


                        </div>




                        <!-- Actions -->


                        <div class="magasin-actions">


                            <a class="button"
                               href="<?= e($lienItineraire) ?>"
                               target="_blank"
                               rel="noopener noreferrer">


                                <i class="fa-solid fa-route"
                                   aria-hidden="true"></i>


                                Itinéraire


                            </a>


                            <?php if ($telephone !== ''): ?>


                                <a class="button secondary"
                                   href="tel:<?= e($telephone) ?>">


                                    <i class="fa-solid fa-phone"
                                       aria-hidden="true"></i>


                                    Appeler


                                </a>


                            <?php endif; ?>


                        </div>


                    </div>


                </article>


            <?php endforeach; ?>


        </div>




    <!-- =================================================
         12. AUCUNE BOUTIQUE TROUVÉE
    ================================================== -->


    <?php else: ?>


        <div class="magasins-empty">


            <div class="magasins-empty-icon">


                <i class="fa-solid fa-store-slash"
                   aria-hidden="true"></i>


            </div>


            <h3>


                <?= $filtresActifs
                    ? 'Aucune boutique trouvée.'
                    : 'Nos boutiques arrivent bientôt.' ?>


            </h3>


            <p>


                <?= $filtresActifs
                    ? 'Essayez une autre ville ou modifiez votre recherche.'
                    : 'Les informations de nos boutiques seront prochainement disponibles.' ?>


            </p>


            <?php if ($filtresActifs): ?>


                <a class="button" href="?p=magasins#liste-boutiques">


                    Voir toutes les boutiques


                </a>


            <?php else: ?>


              


            <?php endif; ?>


        </div>


    <?php endif; ?>


</section>

        <section class="magasins-services">

            <h2>Bien plus qu'une boutique.</h2>

            <p> Nos magasins vous permettent de participer
                concrètement à une consommation plus durable.</p>


            <article>

                <i class="fa-solid fa-bag-shopping"
                   aria-hidden="true"></i>

                <h3>Acheter autrement</h3>

                     <p>Découvrez des articles uniques,
                    sélectionnés pour leur qualité,
                    leur style et leur potentiel de réutilisation. </p>
               
            </article>

            <article>

                <i class="fa-solid fa-hand-holding-heart"
                   aria-hidden="true"></i>

                <h3>Donner une seconde vie</h3>

                   <p>Apportez les vêtements et accessoires
                    que vous n'utilisez plus afin de contribuer
                    à une économie plus circulaire.</p>

            </article>

            <article>

                <i class="fa-solid fa-recycle"
                   aria-hidden="true"></i>

                <h3>Découvrir des créations responsables</h3>             

                    <p>Retrouvez des pièces imaginées à partir
                    de matières récupérées et valorisées
                    par nos designers.</p>

            </article>

        </section>

        <section class="magasins-localisation">

            <h2>Un magasin ReVogue près de chez vous.</h2>

                <p>Découvrez notre réseau de boutiques
                et retrouvez les informations utiles
                pour préparer votre prochaine visite.</p>

        </section>

    </main>

</body>

</html>



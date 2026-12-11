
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


/* =========================================
   INITIALISATION DES CATÉGORIES
========================================= */

// Catégorie sélectionnée
$categorieId = isset($_GET['categorie'])
    ? (int) $_GET['categorie']
    : 0;

// Initialisation de la liste
$categories = [];

// Récupération des catégories
$requeteCategories = $bdd->query("
    SELECT *
    FROM categorie
    ORDER BY nom ASC
");

$categories = $requeteCategories->fetchAll(PDO::FETCH_ASSOC);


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

$prixMin = isset($_GET['prix_min']) && $_GET['prix_min'] !== ''
    ? (float) $_GET['prix_min']
    : null;

$prixMax = isset($_GET['prix_max']) && $_GET['prix_max'] !== ''
    ? (float) $_GET['prix_max']
    : null;

$erreurPrix = (
    $prixMin !== null &&
    $prixMax !== null &&
    $prixMin > $prixMax
);

$tri = $_GET['tri'] ?? 'nouveautes';

$nomCategorie = 'Toute la collection';
$nombreProduits = 0;

// Fin de la partie PHP.
// Le navigateur va maintenant recevoir la structure HTML.

?>


<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Découvrez les boutiques ReVogue et participez
                   à une mode responsable, accessible et circulaire.">

    <title>Notre catalogue | ReVogue</title>
    <link rel="stylesheet" href="css/boutique.css">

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

<!-- =====================================================
     9. BANNIÈRE DU CATALOGUE
====================================================== -->

<section class="catalogue-hero">

    <div class="catalogue-hero-content">

        <span class="eyebrow">

            DES PIÈCES QUI ONT UNE HISTOIRE

        </span>

        <h1>

            La collection<em>.</em>

        </h1>

        <p>

            Découvrez des vêtements, chaussures,
            accessoires et objets qui méritent
            une nouvelle vie.

        </p>

        <p class="catalogue-signature">

            Achetez autrement. Exprimez votre style.

        </p>

    </div>

    <div class="catalogue-hero-decoration"
         aria-hidden="true">

        <img src="image/collection.png" alt="">

        <i class="fa-solid fa-bag-shopping"></i>

    </div>

</section>


<!-- =====================================================
     10. NAVIGATION PAR CATÉGORIE
====================================================== -->

<section class="catalogue-univers">

    <span class="eyebrow">

        TROUVEZ VOTRE UNIVERS

    </span>

    <h2>Explorez la collection.</h2>

    <nav class="catalogue-categories"
         aria-label="Catégories de produits">

        <a href="?p=catalogue"
           class="catalogue-category <?= $categorieId === 0
               ? 'active'
               : '' ?>"
           <?= $categorieId === 0
               ? 'aria-current="page"'
               : '' ?>>

            <i class="fa-solid fa-border-all"
               aria-hidden="true"></i>

            Tout voir

        </a>

        <?php foreach ($categories as $categorie): ?>

            <?php

            $active = $categorieId === (int) $categorie['id'];

            ?>

            <a href="?p=catalogue&amp;categorie=<?= (int) $categorie['id'] ?>"
               class="catalogue-category <?= $active
                   ? 'active'
                   : '' ?>"
               <?= $active
                   ? 'aria-current="page"'
                   : '' ?>>

                <?= e($categorie['nom']) ?>

            </a>

        <?php endforeach; ?>

    </nav>

</section>


<!-- =====================================================
     11. CONTENU PRINCIPAL DU CATALOGUE
====================================================== -->

<div class="catalogue-layout">


    <!-- =================================================
         12. BARRE LATÉRALE DES FILTRES
    ================================================== -->

    <aside class="catalogue-sidebar">

        <form method="get"
              action="index.php"
              class="catalogue-filters">

            <input type="hidden"
                   name="p"
                   value="catalogue">


            <div class="filter-heading">

                <h2>

                    <i class="fa-solid fa-sliders"
                       aria-hidden="true"></i>

                    Filtres

                </h2>

                <?php if ($filtresActifs): ?>

                    <a href="?p=catalogue"
                       class="filter-reset">

                        Réinitialiser

                    </a>

                <?php endif; ?>

            </div>


            <!-- Recherche -->

            <div class="filter-group">

                <label for="recherche">

                    Rechercher un article

                </label>

                <div class="catalogue-search">

                    <i class="fa-solid fa-magnifying-glass"
                       aria-hidden="true"></i>

                    <input type="search"
                           id="recherche"
                           name="recherche"
                           placeholder="Sac, robe, veste..."
                           value="<?= e($recherche) ?>">

                </div>

            </div>


            <!-- Catégories -->

            <div class="filter-group">

                <label for="categorie">

                    Catégorie

                </label>

                <select id="categorie"
                        name="categorie">

                    <option value="0">

                        Toutes les catégories

                    </option>

                    <?php foreach ($categories as $categorie): ?>

                        <option
                            value="<?= (int) $categorie['id'] ?>"
                            <?= $categorieId === (int) $categorie['id']
                                ? 'selected'
                                : '' ?>>

                            <?= e($categorie['nom']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <!-- Prix -->

            <div class="filter-group">

                <h3>Budget</h3>

                <div class="price-range">

                    <div class="price-field">

                        <label for="prix_min">

                            Prix minimum (€)

                        </label>

                        <input type="number"
                               id="prix_min"
                               name="prix_min"
                               min="0"
                               step="0.01"
                               placeholder="0"
                               value="<?= e($prixMin ?? '') ?>">

                    </div>

                    <div class="price-field">

                        <label for="prix_max">

                            Prix maximum (€)

                        </label>

                        <input type="number"
                               id="prix_max"
                               name="prix_max"
                               min="0"
                               step="0.01"
                               placeholder="100"
                               value="<?= e($prixMax ?? '') ?>">

                    </div>

                </div>

                <?php if ($erreurPrix): ?>

                    <p class="filter-error" role="alert">

                        Le prix minimum ne peut pas être
                        supérieur au prix maximum.

                    </p>

                <?php endif; ?>

            </div>


            <!-- Tri -->

            <div class="filter-group">

                <label for="tri">

                    Trier par

                </label>

                <select name="tri" id="tri">

                    <option value="nouveautes"
                        <?= $tri === 'nouveautes'
                            ? 'selected'
                            : '' ?>>

                        Dernières nouveautés

                    </option>

                    <option value="prix_croissant"
                        <?= $tri === 'prix_croissant'
                            ? 'selected'
                            : '' ?>>

                        Prix croissant

                    </option>

                    <option value="prix_decroissant"
                        <?= $tri === 'prix_decroissant'
                            ? 'selected'
                            : '' ?>>

                        Prix décroissant

                    </option>

                    <option value="nom_az"
                        <?= $tri === 'nom_az'
                            ? 'selected'
                            : '' ?>>

                        Nom : A à Z

                    </option>

                    <option value="nom_za"
                        <?= $tri === 'nom_za'
                            ? 'selected'
                            : '' ?>>

                        Nom : Z à A

                    </option>

                </select>

            </div>


            <!-- Bouton de validation -->

            <button type="submit"
                    class="button filter-submit">

                Appliquer les filtres

                <i class="fa-solid fa-arrow-right"
                   aria-hidden="true"></i>

            </button>


            <?php if ($filtresActifs): ?>

                <a href="?p=catalogue"
                   class="filter-clear">

                    Effacer tous les filtres

                </a>

            <?php endif; ?>

        </form>


        <!-- Message écoresponsable -->

        <div class="catalogue-eco-note">

            <i class="fa-solid fa-leaf"
               aria-hidden="true"></i>

            <h3>Consommer autrement.</h3>

            <p>

                Choisir la seconde main, c'est prolonger
                la vie des articles existants.

            </p>

        </div>

    </aside>


    <!-- =================================================
         13. RÉSULTATS DU CATALOGUE
    ================================================== -->

    <section class="catalogue-results">

        <div class="catalogue-results-heading">

            <div>

                <span class="eyebrow">

                    LA SÉLECTION REVOGUE

                </span>

                <h2>

                    <?= e($nomCategorie) ?>

                </h2>

                <p class="results-count">

                    <?= $nombreProduits ?>

                    <?= $nombreProduits > 1
                        ? 'articles trouvés'
                        : 'article trouvé' ?>

                </p>

            </div>

            <div class="catalogue-view">

                <i class="fa-solid fa-border-all"
                   aria-hidden="true"></i>

                <span>Collection</span>

            </div>

        </div>


        <!-- =============================================
             14. FILTRES ACTIFS
        ============================================== -->

        <?php if ($filtresActifs): ?>

            <div class="active-filters">

                <?php if ($recherche !== ''): ?>

                    <span class="filter-tag">

                        Recherche : <?= e($recherche) ?>

                    </span>

                <?php endif; ?>


                <?php if ($categorieId > 0): ?>

                    <span class="filter-tag">

                        <?= e($nomCategorie) ?>

                    </span>

                <?php endif; ?>


                <?php if ($prixMin !== null): ?>

                    <span class="filter-tag">

                        Dès <?= money($prixMin) ?>

                    </span>

                <?php endif; ?>


                <?php if ($prixMax !== null): ?>

                    <span class="filter-tag">

                        Jusqu'à <?= money($prixMax) ?>

                    </span>

                <?php endif; ?>


                <a href="?p=catalogue"
                   class="clear-filters">

                    <i class="fa-solid fa-xmark"
                       aria-hidden="true"></i>

                    Tout effacer

                </a>

            </div>

        <?php endif; ?>


        <!-- =============================================
             15. AFFICHAGE DES PRODUITS
        ============================================== -->

        <?php if ($erreurPrix): ?>

            <div class="catalogue-empty">

                <i class="fa-solid fa-circle-exclamation"
                   aria-hidden="true"></i>

                <h3>Vérifiez votre budget.</h3>

                <p>

                    Le prix minimum doit être inférieur
                    ou égal au prix maximum.

                </p>

            </div>

        <?php elseif (!empty($produits)): ?>

            <div class="catalogue-products">

                <?php products($produits); ?>

            </div>

        <?php else: ?>

            <div class="catalogue-empty">

                <div class="empty-icon">

                <img src="image/collection.png" alt="">

                    <i class="fa-solid fa-box-open"
                       aria-hidden="true"></i>

                </div>

                <h3>

                    <?= $filtresActifs
                        ? 'Aucun article trouvé.'
                        : 'Notre collection arrive bientôt.' ?>

                </h3>

                <p>

                    <?= $filtresActifs
                        ? 'Essayez une autre recherche ou modifiez vos filtres.'
                        : 'De nouvelles pièces seront prochainement disponibles.' ?>

                </p>

                <?php if ($filtresActifs): ?>

                    <a class="button"
                       href="?p=catalogue">

                        Voir toute la collection

                    </a>

                <?php else: ?>

                    <a class="button"
                       href="?p=accueil">

                        Retour à l'accueil

                    </a>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </section>

</div>


<!-- =====================================================
     16. BANNIÈRE DE FIN DE CATALOGUE
====================================================== -->

<section class="catalogue-bottom">

    <div>

        <span class="eyebrow">

            DONNEZ UNE NOUVELLE VIE

        </span>

        <h2>

            Et si votre prochain geste
            faisait la différence ?

        </h2>

        <p>

            Vous avez des articles que vous n'utilisez plus ?
            Participez à notre démarche circulaire.

        </p>

    </div>

    <?php

    $lienDon = !$u
        ? 'connexion'
        : ((int) $u['role_id'] === 1
            ? 'dons'
            : 'magasins');

    ?>

    <a class="button"
       href="dons.php">

        <?= $u && (int) $u['role_id'] !== 1
            ? 'Découvrir nos boutiques'
            : 'Faire un don' ?>

        <i class="fa-solid fa-arrow-right"
           aria-hidden="true"></i>

    </a>

</section>
</body>
</html>


<?php





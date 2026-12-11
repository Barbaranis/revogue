
<?php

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

    <title>Accueil | ReVogue</title>
    <link rel="stylesheet" href="css/accueil.css">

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


<section class="hero home-hero">

    <div class="hero-content">

        <span class="eyebrow">
            MODE CIRCULAIRE · SECONDE MAIN
        </span>

        <h1>
            Le style a plus
            d’une <em>vie.</em>
        </h1>

        <p>
            Découvrez une nouvelle façon de consommer la mode.
            Des pièces uniques, des créations responsables
            et des histoires qui méritent de continuer.
        </p>

        <div class="hero-actions">

            <a class="button" href="?p=catalogue">
                Explorer la collection
                <i class="fa-solid fa-arrow-right"
                   aria-hidden="true"></i>
            </a>

            <a class="button secondary"
               href="?p=<?= e($lienDon) ?>">

                Faire un don

            </a>

        </div>

        <p class="hero-signature">
            Moins de gaspillage. Plus de style.
        </p>

    </div>

    <div class="hero-visual">

        <img src="Images/illustration.svg"
             alt="Collection de mode responsable ReVogue"
             fetchpriority="high">

    </div>

</section>


<!-- ======================================
     2. LES ENGAGEMENTS REVOGUE
======================================= -->

<section class="home-benefits"
         aria-label="Nos engagements">

    <article>

        <i class="fa-solid fa-leaf"
           aria-hidden="true"></i>

        <div>

            <h3>Une mode responsable</h3>

            <p>Encourager une consommation plus durable.</p>

        </div>

    </article>

    <article>

        <i class="fa-solid fa-recycle"
           aria-hidden="true"></i>

        <div>

            <h3>Une seconde vie</h3>

            <p>Réutiliser plutôt que jeter.</p>

        </div>

    </article>

    <article>

        <i class="fa-solid fa-heart"
           aria-hidden="true"></i>

        <div>

            <h3>Des pièces singulières</h3>

            <p>Un style qui vous ressemble.</p>

        </div>

    </article>

    <article>

        <i class="fa-solid fa-store"
           aria-hidden="true"></i>

        <div>

            <h3>En ligne et en boutique</h3>

            <p>Une expérience adaptée à vos envies.</p>

        </div>

    </article>

</section>


<!-- ======================================
     3. LES CATÉGORIES
======================================= -->

<section class="home-section home-univers">

    <div class="home-heading">

        <div>

            <span class="eyebrow">
                À CHACUN SON STYLE
            </span>

            <h2>Explorez nos univers.</h2>

            <p>
                Trouvez les pièces qui correspondent
                à votre personnalité et à vos envies.
            </p>

        </div>

        <a href="?p=catalogue" class="text-link">
            Tout découvrir →
        </a>

    </div>

    <?php if (empty($categories)): ?>

        <div class="empty-state">

            <i class="fa-solid fa-box-open"
               aria-hidden="true"></i>

            <p>
                Nos univers seront bientôt disponibles.
            </p>

        </div>

    <?php else: ?>

        <div class="home-categories">

            <?php foreach ($categories as $categorie): ?>

                <a class="category-card"
                   href="?p=catalogue&amp;categorie=<?= (int) $categorie['id'] ?>">

                    <span class="category-name">

                        <?= e($categorie['nom']) ?>

                    </span>

                    <span class="category-arrow"
                          aria-hidden="true">

                        →

                    </span>

                </a>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>


<!-- ======================================
     4. LES DERNIÈRES NOUVEAUTÉS
======================================= -->

<section class="home-section home-new-products">

    <div class="home-heading">

        <div>

            <span class="eyebrow">
                FRAÎCHEMENT ARRIVÉES
            </span>

            <h2>Les dernières trouvailles.</h2>

            <p>
                De nouvelles pièces, de nouvelles histoires.
                Découvrez les derniers articles de notre collection.
            </p>

        </div>

        <a href="?p=catalogue" class="text-link">

            Toute la collection →

        </a>

    </div>

    <?php if (empty($nouveautes)): ?>

        <div class="empty-state">

            <i class="fa-solid fa-bag-shopping"
               aria-hidden="true"></i>

            <h3>De belles choses arrivent...</h3>

            <p>
                Notre collection sera bientôt disponible.
            </p>

        </div>

    <?php else: ?>

        <?php products($nouveautes); ?>

    <?php endif; ?>

    <div class="section-action">

        <a class="button" href="?p=catalogue">

            Voir tous les articles

            <i class="fa-solid fa-arrow-right"
               aria-hidden="true"></i>

        </a>

    </div>

</section>


<!-- ======================================
     5. NOTRE ENGAGEMENT ÉCORESPONSABLE
======================================= -->

<section class="home-impact">

    <div class="impact-content">

        <span class="eyebrow">
            UNE MODE QUI A DU SENS
        </span>

        <h2>
            Rien ne se perd.
            <br>
            Tout se réinvente.
        </h2>

        <p>
            Chez ReVogue, nous croyons que chaque article
            mérite une seconde chance.
        </p>

        <p>
            Grâce aux dons et au travail de nos designers,
            les matières peuvent être réutilisées et
            transformées en nouvelles créations.
        </p>

        <div class="impact-values">

            <span>
                <i class="fa-solid fa-check"
                   aria-hidden="true"></i>
                Réutiliser
            </span>

            <span>
                <i class="fa-solid fa-check"
                   aria-hidden="true"></i>
                Transformer
            </span>

            <span>
                <i class="fa-solid fa-check"
                   aria-hidden="true"></i>
                Valoriser
            </span>

        </div>

        <a class="button"
           href="?p=<?= e($lienDon) ?>">

            Participer à l'aventure

            <i class="fa-solid fa-arrow-right"
               aria-hidden="true"></i>

        </a>

    </div>

    <div class="impact-visual">

        <img src="Images/sac.svg"
             alt="Sac illustrant la démarche circulaire de ReVogue"
             loading="lazy">

    </div>

</section>


<!-- ======================================
     6. COMMENT ÇA FONCTIONNE ?
======================================= -->

<section class="home-section home-process">

    <div class="section-intro">

        <span class="eyebrow">
            LE CYCLE REVOGUE
        </span>

        <h2>Une nouvelle vie en trois étapes.</h2>

        <p>
            Ensemble, faisons évoluer notre manière
            de consommer et de valoriser les vêtements.
        </p>

    </div>

    <div class="process-grid">

        <!-- Étape 1 -->

        <article class="process-card">

            <span class="step-number">01</span>

            <i class="fa-solid fa-hand-holding-heart"
               aria-hidden="true"></i>

            <h3>Vous donnez</h3>

            <p>
                Déclarez les articles que vous souhaitez
                donner et choisissez une boutique ReVogue.
            </p>

            <a href="?p=<?= e($lienDon) ?>">

                Déclarer un don →

            </a>

        </article>


        <!-- Étape 2 -->

        <article class="process-card">

            <span class="step-number">02</span>

            <i class="fa-solid fa-scissors"
               aria-hidden="true"></i>

            <h3>Nous réinventons</h3>

            <p>
                Les dons sont examinés et peuvent être
                confiés à nos designers pour être transformés.
            </p>

        </article>


        <!-- Étape 3 -->

        <article class="process-card">

            <span class="step-number">03</span>

            <i class="fa-solid fa-shirt"
               aria-hidden="true"></i>

            <h3>Une nouvelle histoire</h3>

            <p>
                Découvrez des articles de seconde main
                et des créations qui donnent une nouvelle
                valeur aux matières existantes.
            </p>

            <a href="?p=catalogue">

                Découvrir la collection →

            </a>

        </article>

    </div>

</section>


<!-- ======================================
     7. LES SERVICES REVOGUE
======================================= -->

<section class="home-section">

    <div class="section-intro">

        <span class="eyebrow">
            L'EXPÉRIENCE REVOGUE
        </span>

        <h2>À votre façon.</h2>

        <p>
            Plusieurs façons de participer
            à une mode plus circulaire.
        </p>

    </div>

    <div class="home-services">

        <article>

            <i class="fa-solid fa-bag-shopping"
               aria-hidden="true"></i>

            <h3>Acheter en ligne</h3>

            <p>
                Explorez notre catalogue et trouvez
                votre prochaine pièce préférée.
            </p>

            <a href="?p=catalogue">

                Faire mon shopping →

            </a>

        </article>

        <article>

            <i class="fa-solid fa-recycle"
               aria-hidden="true"></i>

            <h3>Faire un don</h3>

            <p>
                Donnez une seconde vie aux articles
                que vous n'utilisez plus.
            </p>

            <a href="?p=<?= e($lienDon) ?>">

                Je souhaite donner →

            </a>

        </article>

        <article>

            <i class="fa-solid fa-store"
               aria-hidden="true"></i>

            <h3>Venir en boutique</h3>

            <p>
                Retrouvez les adresses et les horaires
                de nos boutiques ReVogue.
            </p>

            <a href="?p=magasins">

                Nos boutiques →

            </a>

        </article>

    </div>

</section>


<!-- ======================================
     8. REJOINDRE REVOGUE
======================================= -->

<section class="home-community">

    <span class="eyebrow">
        ENSEMBLE, CHANGEONS LA MODE
    </span>

    <h2>
        Votre prochaine histoire commence ici.
    </h2>

    <p>
        Acheter autrement, donner une seconde vie
        et faire de chaque pièce un nouveau départ.
    </p>

    <?php if (!$u): ?>

        <a class="button" href="?p=inscription">

            Rejoindre ReVogue →

        </a>

        <a class="community-link" href="?p=connexion">

            Déjà membre ? Connectez-vous.

        </a>

    <?php else: ?>

        <a class="button" href="?p=compte">

            Accéder à mon espace →

        </a>

    <?php endif; ?>

</section>


</body>
</html>
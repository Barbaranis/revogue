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

// Déterminer si la page affichée est celle de l'inscription
$inscription = $inscription ?? (
    ($_GET['p'] ?? '') === 'inscription'
);

// Définir les titres selon la page affichée
if ($inscription) {
    $titre = "Créer un compte";
    $sousTitre = "Rejoignez la communauté ReVogue.";
} else {
    $titre = "Bienvenue !";
    $sousTitre = "Connectez-vous à votre espace personnel.";
}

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

    <title>Connexion | ReVogue</title>
    <link rel="stylesheet" href="css/connexion.css">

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

            

        </aside>

        <!-- Formulaire -->
        <section class="auth-content">

            <div class="auth-tabs">

                <a href="?p=connexion"
                   class="<?= !$inscription ? 'active' : '' ?>">
                    Connexion
                </a>

                <a href="?p=inscription"
                   class="<?= $inscription ? 'active' : '' ?>">
                    Inscription
                </a>

            </div>

            <div class="auth-heading">

                <span class="auth-eyebrow">
                    MON ESPACE REVOGUE
                </span>

                <h1><?= e($titre) ?></h1>

                <p><?= e($sousTitre) ?></p>

            </div>

           <form method="POST" action="">

                <!-- Identité -->
                <?php if ($inscription): ?>

                    <div class="auth-name-grid">

                        <div class="auth-field">

                            <label for="prenom">Prénom</label>

                            <div class="auth-input">

                                <i class="fa-regular fa-user"
                                   aria-hidden="true"></i>

                                <input type="text"
                                       id="prenom"
                                       name="prenom"
                                       placeholder="Votre prénom"
                                       autocomplete="given-name"
                                       required>

                            </div>

                        </div>

                        <div class="auth-field">

                            <label for="nom">Nom</label>

                            <div class="auth-input">

                                <i class="fa-regular fa-user"
                                   aria-hidden="true"></i>

                                <input type="text"
                                       id="nom"
                                       name="nom"
                                       placeholder="Votre nom"
                                       autocomplete="family-name"
                                       required>

                            </div>

                        </div>

                    </div>

                <?php endif; ?>

                <!-- Adresse e-mail -->
                <div class="auth-field">

                    <label for="email">Adresse e-mail</label>

                    <div class="auth-input">

                        <i class="fa-regular fa-envelope"
                           aria-hidden="true"></i>

                        <input type="email"
                               id="email"
                               name="email"
                               placeholder="exemple@email.fr"
                               autocomplete="email"
                               required>

                    </div>

                </div>

                <!-- Mot de passe -->
                <div class="auth-field">

                    <label for="mdp">Mot de passe</label>

                    <div class="auth-input">

                        <i class="fa-solid fa-lock"
                           aria-hidden="true"></i>

                        <input type="password"
                               id="mdp"
                               name="mdp"
                               placeholder="Votre mot de passe"
                               autocomplete="<?= $inscription
                                   ? 'new-password'
                                   : 'current-password' ?>"
                               <?= $inscription
                                   ? 'minlength="12" aria-describedby="mdp-aide"'
                                   : '' ?>
                               required>

                    </div>

                    <?php if ($inscription): ?>

                        <small class="auth-help" id="mdp-aide">
                            12 caractères minimum.
                        </small>

                    <?php endif; ?>

                </div>

                <!-- Conditions juridiques -->
                <?php if ($inscription): ?>

                    <div class="auth-legal">

                        <h3>Conditions d'inscription</h3>

                        <div class="auth-checkbox">

                            <input type="checkbox"
                                   id="accept-cgu"
                                   name="accept_cgu"
                                   value="1"
                                   required>

                            <div>
                                <label for="accept-cgu">
                                    J'accepte les conditions générales
                                    d'utilisation.
                                </label>

                                <a href="?p=cgu"
                                   target="_blank"
                                   rel="noopener">
                                    Consulter les CGU
                                </a>
                            </div>

                        </div>

                        <div class="auth-checkbox">

                            <input type="checkbox"
                                   id="accept-confidentialite"
                                   name="accept_confidentialite"
                                   value="1"
                                   required>

                            <div>
                                <label for="accept-confidentialite">
                                    J'ai pris connaissance de la
                                    politique de confidentialité.
                                </label>

                                <a href="?p=confidentialite"
                                   target="_blank"
                                   rel="noopener">
                                    Consulter la politique
                                </a>
                            </div>

                        </div>

                        <small class="auth-help">
                            Ces deux confirmations sont nécessaires
                            pour créer votre compte.
                        </small>

                    </div>

                <?php endif; ?>

                <!-- Validation -->
                <button type="submit" class="auth-submit">

                    <?= $inscription
                        ? 'Créer mon compte'
                        : 'Se connecter' ?>

                    <i class="fa-solid fa-arrow-right"
                       aria-hidden="true"></i>

                </button>

            </form>

            <!-- Changer de formulaire -->
            <div class="auth-switch">

                <?php if ($inscription): ?>

                    <p>Vous avez déjà un compte ?</p>

                    <a href="?p=connexion">
                        Connectez-vous
                    </a>

                <?php else: ?>

                    <p>Vous n'avez pas encore de compte ?</p>

                    <a href="?p=inscription">
                        Créer mon compte
                    </a>

                <?php endif; ?>

            </div>

            <div class="auth-security">

                <i class="fa-solid fa-shield-halved"
                   aria-hidden="true"></i>

                <span>
                    Consultez notre politique de protection
                    des données personnelles.
                </span>

            </div>

            <a href="?p=catalogue" class="auth-back">

                <i class="fa-solid fa-arrow-left"
                   aria-hidden="true"></i>

                <a href="boutique.php">Continuer vers la boutique</a>

            </a>

        </section>

    </div>

</div>

</body>
</html>
<?php

// =========================================================
// REVOGUE | PAGE DES DONS
// =========================================================

$logo = $logo ?? 'Image/logo.png';

$navigation = $navigation ?? [
    'accueil.php' => 'Accueil',
    'boutique.php' => 'Boutique',
    'index.php' => 'Nos magasins',
    'dons.php' => 'Faire un don'
];

$recherche = $recherche ?? '';

// Vérifier si l'utilisateur est connecté en tant que client
$estClient = isset($u)
    && !empty($u)
    && isset($u['role'])
    && $u['role'] === 'client';

    // Récupération de l'utilisateur connecté
$u = $u ?? null;

// Vérification du statut client
$estClient = is_array($u)
    && ($u['role'] ?? '') === 'client';



// 3. Récupération des boutiques




// 4. Récupération des dons personnels

$mesDons = [];

if ($estClient) {

    $mesDons = q(
        'SELECT d.*, m.nom AS magasin_nom
         FROM don d
         LEFT JOIN magasin m ON m.id = d.magasin_id
         WHERE d.utilisateur_id = ?
         ORDER BY d.id DESC',
        [$u['id']]
    )->fetchAll();

}


// 5. Libellés des statuts

$statuts = [
    'declare' => 'En attente de validation',
    'accepte' => 'Accepté',
    'refuse' => 'Refusé'
];

?>

<!-- =====================================================
     6. FIL D'ARIANE
====================================================== -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dons | ReVogue</title>
    <link rel="stylesheet" href="css/accueil.css">
<link rel="stylesheet" href="css/dons.css">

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
        
      <a class="rv-logo" href="index.php" aria-label="ReVogue - Accueil">
            <img src="Image/logo.png" alt="Logo ReVogue">
        </a>

<nav class="rv-nav">
            <a href="index.php">Accueil</a>
            <a href="boutique.php">Boutique</a>
            <a href="index.php">Nos magasins</a>
            <a href="dons.php" class="rv-donation">Faire un don</a>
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

</header>  

            


<!-- =====================================================
     7. BANNIÈRE PRINCIPALE
====================================================== -->

<section class="dons-hero">

    <div class="dons-hero-content">

        <span class="eyebrow">
            CHAQUE GESTE COMPTE
        </span>

        <h1>
            Donner une <em>seconde vie.</em>
        </h1>

        <p>
            Les articles que vous n'utilisez plus
            peuvent devenir les prochaines belles
            trouvailles de quelqu'un d'autre.
        </p>

        <p>
            Ensemble, réduisons le gaspillage et
            participons à une mode plus responsable.
        </p>

        <a href="#choisir-don" class="button">

            Je souhaite faire un don

            <i class="fa-solid fa-arrow-down"
               aria-hidden="true"></i>

        </a>

    </div>

    <div class="dons-hero-visual" aria-hidden="true">

        <div class="dons-hero-icon">

            <i class="fa-solid fa-hand-holding-heart"></i>

        </div>

        <span>
            Chaque article mérite une nouvelle histoire.
        </span>

    </div>

</section>


<!-- =====================================================
     8. CHOISIR SON TYPE DE DON
====================================================== -->

<section class="dons-section" id="choisir-don">

    <div class="dons-section-intro">

        <span class="eyebrow">
            À VOUS DE CHOISIR
        </span>

        <h2>Comment souhaitez-vous donner ?</h2>

        <p>
            Deux possibilités pour offrir une seconde
            vie à vos articles, selon vos préférences.
        </p>

    </div>

    <div class="dons-choices">


        <!-- DON PHYSIQUE -->

        <article class="don-choice don-choice-physical">

            <div class="don-choice-icon">

                <i class="fa-solid fa-store"
                   aria-hidden="true"></i>

            </div>

            <span class="don-choice-tag">
                SANS INSCRIPTION
            </span>

            <h2>Donner en boutique.</h2>

            <p>
                Vous préférez déposer directement
                vos articles ? Retrouvez nos boutiques
                physiques et choisissez celle qui vous convient.
            </p>

            <ul class="don-choice-list">

                <li>
                    <i class="fa-solid fa-check"></i>
                    Aucun compte nécessaire
                </li>

                <li>
                    <i class="fa-solid fa-check"></i>
                    Dépôt directement en boutique
                </li>

                <li>
                    <i class="fa-solid fa-check"></i>
                    Libre choix du magasin
                </li>

                <li>
                    <i class="fa-solid fa-check"></i>
                    Participation à une mode responsable
                </li>

            </ul>

            <a href="#boutiques-dons" class="button">

                <i class="fa-solid fa-location-dot"></i>

                Trouver une boutique

            </a>

        </article>


        <!-- DON DÉCLARÉ EN LIGNE -->

        <article class="don-choice don-choice-online">

            <div class="don-choice-icon">

                <i class="fa-solid fa-laptop"
                   aria-hidden="true"></i>

            </div>

            <span class="don-choice-tag">
                ESPACE CLIENT
            </span>

            <h2>Déclarer un don en ligne.</h2>

            <p>
                Créez votre compte ReVogue pour
                déclarer vos dons, suivre leur évolution
                et profiter des avantages de notre site.
            </p>

            <ul class="don-choice-list">

                <li>
                    <i class="fa-solid fa-check"></i>
                    Déclaration de vos dons en ligne
                </li>

                <li>
                    <i class="fa-solid fa-check"></i>
                    Historique de vos dons
                </li>

                <li>
                    <i class="fa-solid fa-check"></i>
                    Suivi des validations
                </li>

                <li>
                    <i class="fa-solid fa-check"></i>
                    Accès aux promotions en ligne
                </li>

            </ul>


            <?php if ($estClient): ?>

                <a href="#formulaire-don" class="button">

                    Déclarer mon don

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

                <a href="#mes-dons" class="don-login">

                    Consulter mes dons

                </a>


            <?php elseif (!$u): ?>

                <a href="?p=inscription" class="button">

                    Créer mon compte

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

                <a href="?p=connexion" class="don-login">

                    Déjà membre ? Se connecter

                </a>


            <?php else: ?>

                <p class="don-access-message">

                    Cette fonctionnalité est réservée
                    aux comptes clients.

                </p>

            <?php endif; ?>

        </article>

    </div>

</section>


<!-- =====================================================
     9. LES ARTICLES ACCEPTÉS
====================================================== -->

<section class="dons-section dons-accepted">

    <div class="dons-section-intro">

        <span class="eyebrow">
            FAITES LE TRI
        </span>

        <h2>Que pouvez-vous donner ?</h2>

        <p>
            Donnez une nouvelle vie aux articles
            que vous n'utilisez plus.
        </p>

    </div>

    <div class="dons-items-grid">

        <article class="don-item">

            <i class="fa-solid fa-shirt"></i>

            <h3>Vêtements</h3>

            <p>
                Pulls, pantalons, robes, vestes,
                chemises et autres vêtements.
            </p>

        </article>

        <article class="don-item">

            <i class="fa-solid fa-shoe-prints"></i>

            <h3>Chaussures</h3>

            <p>
                Baskets, bottes, sandales
                et chaussures diverses.
            </p>

        </article>

        <article class="don-item">

            <i class="fa-solid fa-bag-shopping"></i>

            <h3>Accessoires</h3>

            <p>
                Sacs, bijoux, ceintures,
                foulards et accessoires.
            </p>

        </article>

        <article class="don-item">

            <i class="fa-solid fa-box-open"></i>

            <h3>Objets</h3>

            <p>
                Objets réutilisables et articles
                pouvant être valorisés.
            </p>

        </article>

    </div>

    <div class="dons-information">

        <i class="fa-solid fa-circle-info"></i>

        <p>
            Privilégiez les articles propres et
            susceptibles d'être réutilisés ou transformés.
            Leur acceptation dépendra de leur état.
        </p>

    </div>

</section>


<!-- =====================================================
     10. BOUTIQUES PHYSIQUES
====================================================== -->

<section class="dons-section" id="boutiques-dons">

    <div class="dons-section-intro">

        <span class="eyebrow">
            PRÈS DE CHEZ VOUS
        </span>

        <h2>Où déposer vos articles ?</h2>

        <p>
            Retrouvez les boutiques ReVogue
            enregistrées sur notre site.
        </p>

    </div>


    <?php if (empty($magasins)): ?>

        <div class="dons-empty">

            <i class="fa-solid fa-store-slash"></i>

            <h3>Aucune boutique disponible.</h3>

            <p>
                Nos informations seront prochainement
                mises à jour.
            </p>

        </div>

    <?php else: ?>

        <div class="dons-magasins-grid">

            <?php foreach ($magasins as $m): ?>

                <?php

                // Adresse complète du magasin

                $adresse = trim(
                    ($m['adresse'] ?? '') . ', ' .
                    ($m['code_postal'] ?? '') . ' ' .
                    ($m['ville'] ?? '') . ', France'
                );


                // Lien vers Google Maps

                $itineraire =
                    'https://www.google.com/maps/dir/?api=1'
                    . '&destination='
                    . rawurlencode($adresse);


                // Numéro de téléphone

                $telephone = preg_replace(
                    '/[^0-9+]/',
                    '',
                    (string) ($m['telephone'] ?? '')
                );

                ?>

                <article class="don-magasin">

                    <div class="don-magasin-visual">

                        <i class="fa-solid fa-store"></i>

                        <span class="don-magasin-ville">

                            <i class="fa-solid fa-location-dot"></i>

                            <?= e($m['ville']) ?>

                        </span>

                    </div>

                    <div class="don-magasin-content">

                        <h3><?= e($m['nom']) ?></h3>

                        <div class="don-magasin-info">

                            <i class="fa-solid fa-location-dot"></i>

                            <div>

                                <strong>Adresse</strong>

                                <p>

                                    <?= e($m['adresse']) ?>

                                    <br>

                                    <?= e($m['code_postal']) ?>
                                    <?= e($m['ville']) ?>

                                </p>

                            </div>

                        </div>

                        <div class="don-magasin-info">

                            <i class="fa-regular fa-clock"></i>

                            <div>

                                <strong>Horaires</strong>

                                <p>

                                    <?= !empty($m['horaire'])
                                        ? nl2br(e($m['horaire']))
                                        : 'Non renseignés' ?>

                                </p>

                            </div>

                        </div>

                        <div class="don-magasin-info">

                            <i class="fa-solid fa-phone"></i>

                            <div>

                                <strong>Téléphone</strong>

                                <p>

                                    <?php if ($telephone !== ''): ?>

                                        <a href="tel:<?= e($telephone) ?>">

                                            <?= e($m['telephone']) ?>

                                        </a>

                                    <?php else: ?>

                                        Non renseigné

                                    <?php endif; ?>

                                </p>

                            </div>

                        </div>

                        <div class="don-magasin-actions">

                            <a href="<?= e($itineraire) ?>"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="button">

                                <i class="fa-solid fa-route"></i>

                                Itinéraire

                            </a>

                            <?php if ($telephone !== ''): ?>

                                <a href="tel:<?= e($telephone) ?>"
                                   class="button secondary">

                                    Appeler

                                </a>

                            <?php endif; ?>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

        <div class="dons-section-action">

            <a href="?p=magasins" class="button secondary">

                Voir toutes nos boutiques

                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>

    <?php endif; ?>

</section>


<!-- =====================================================
     11. COMMENT FONCTIONNENT LES DONS ?
====================================================== -->

<section class="dons-section dons-process">

    <div class="dons-section-intro">

        <span class="eyebrow">
            LE CYCLE REVOGUE
        </span>

        <h2>Une nouvelle vie en quatre étapes.</h2>

    </div>

    <div class="dons-process-grid">

        <article class="dons-process-card">

            <span class="don-step-number">01</span>

            <i class="fa-solid fa-box-open"></i>

            <h3>Préparez vos articles</h3>

            <p>
                Sélectionnez les articles dont
                vous souhaitez vous séparer.
            </p>

        </article>

        <article class="dons-process-card">

            <span class="don-step-number">02</span>

            <i class="fa-solid fa-hand-holding-heart"></i>

            <h3>Effectuez votre don</h3>

            <p>
                Déposez vos articles directement
                ou déclarez votre don en ligne
                avant de les apporter en boutique.
            </p>

        </article>

        <article class="dons-process-card">

            <span class="don-step-number">03</span>

            <i class="fa-solid fa-clipboard-check"></i>

            <h3>Nous examinons vos articles</h3>

            <p>
                Les articles sont examinés afin
                de déterminer leur potentiel de réutilisation.
            </p>

        </article>

        <article class="dons-process-card">

            <span class="don-step-number">04</span>

            <i class="fa-solid fa-recycle"></i>

            <h3>Une seconde vie commence</h3>

            <p>
                Les articles acceptés peuvent être
                réutilisés ou transformés par nos designers.
            </p>

        </article>

    </div>

</section>


<!-- =====================================================
     12. FORMULAIRE RÉSERVÉ AUX CLIENTS
====================================================== -->

<?php if ($estClient): ?>

    <section class="dons-section" id="formulaire-don">

        <div class="dons-section-intro">

            <span class="eyebrow">
                MON ESPACE DONATEUR
            </span>

            <h2>Déclarer mon don.</h2>

            <p>

                Bonjour <?= e($u['prenom']) ?>,
                renseignez les informations concernant
                les articles que vous souhaitez donner.

            </p>

        </div>


        <?php if (empty($magasins)): ?>

            <div class="dons-empty">

                <p>
                    Aucun magasin de dépôt
                    n'est disponible actuellement.
                </p>

            </div>

        <?php else: ?>

            <div class="dons-form-layout">

                <div class="panel don-form">

                    <?php form('don'); ?>


                    <!-- Description -->

                    <div class="don-form-group">

                        <label for="description-don">

                            Description des articles *

                        </label>

                        <textarea
                            id="description-don"
                            name="description"
                            rows="6"
                            placeholder="Exemple : 3 pulls, 2 pantalons et un sac..."
                            required
                        ></textarea>

                        <small>
                            Précisez le type d'articles
                            et leur état général.
                        </small>

                    </div>


                    <!-- Quantité -->

                    <div class="don-form-group">

                        <label for="quantite-don">

                            Nombre d'articles *

                        </label>

                        <input
                            type="number"
                            id="quantite-don"
                            name="quantite"
                            min="1"
                            step="1"
                            placeholder="Exemple : 6"
                            required
                        >

                    </div>


                    <!-- Boutique -->

                    <div class="don-form-group">

                        <label for="magasin-don">

                            Boutique de dépôt *

                        </label>

                        <select
                            name="magasin"
                            id="magasin-don"
                            required
                        >

                            <option value="">

                                Sélectionner une boutique

                            </option>

                            <?php foreach ($magasins as $m): ?>

                                <option value="<?= (int) $m['id'] ?>">

                                    <?= e($m['nom']) ?>
                                    -
                                    <?= e($m['ville']) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <p class="don-required">

                        * Champs obligatoires

                    </p>

                    <button type="submit" class="button">

                        <i class="fa-solid fa-hand-holding-heart"></i>

                        Déclarer mon don

                    </button>

                    </form>

                </div>


                <!-- Informations complémentaires -->

                <aside class="don-form-aside">

                    <i class="fa-solid fa-heart"></i>

                    <h3>Merci pour votre engagement.</h3>

                    <p>
                        Votre don contribue à prolonger
                        la durée de vie des articles existants.
                    </p>

                    <h4>Après votre déclaration :</h4>

                    <ul>

                        <li>
                            Votre don apparaît dans votre historique.
                        </li>

                        <li>
                            Vous pouvez consulter son statut.
                        </li>

                        <li>
                            Vous devez déposer vos articles
                            dans la boutique sélectionnée.
                        </li>

                    </ul>

                    <p>
                        La déclaration en ligne ne remplace
                        pas le dépôt physique des articles.
                    </p>

                </aside>

            </div>

        <?php endif; ?>

    </section>


    <!-- =================================================
         13. HISTORIQUE DES DONS
    ================================================== -->

    <section class="dons-section" id="mes-dons">

        <div class="dons-section-intro">

            <span class="eyebrow">
                MON HISTORIQUE
            </span>

            <h2>Mes dons.</h2>

            <p>

                Vous avez déclaré

                <?= count($mesDons) ?>

                don(s) sur ReVogue.

            </p>

        </div>


        <?php if (empty($mesDons)): ?>

            <div class="dons-empty">

                <i class="fa-solid fa-box-open"></i>

                <h3>Aucun don déclaré pour le moment.</h3>

                <p>
                    Votre premier don apparaîtra ici.
                </p>

                <a href="#formulaire-don" class="button">

                    Faire mon premier don

                </a>

            </div>

        <?php else: ?>

            <div class="mes-dons-grid">

                <?php foreach ($mesDons as $d): ?>

                    <?php

                    $statut = $d['statut'];

                    $classeStatut = in_array(
                        $statut,
                        ['declare', 'accepte', 'refuse'],
                        true
                    ) ? $statut : 'inconnu';

                    ?>

                    <article class="don-history">

                        <div class="don-history-header">

                            <h3>

                                Don n°<?= (int) $d['id'] ?>

                            </h3>

                            <span class="don-status <?= e($classeStatut) ?>">

                                <?= e($statuts[$statut] ?? $statut) ?>

                            </span>

                        </div>

                        <div class="don-history-description">

                            <strong>Description</strong>

                            <p>

                                <?= nl2br(e($d['description'])) ?>

                            </p>

                        </div>

                        <div class="don-history-info">

                            <p>

                                <i class="fa-solid fa-box"></i>

                                Quantité :

                                <?= (int) $d['quantite'] ?>

                                article(s)

                            </p>

                            <p>

                                <i class="fa-solid fa-store"></i>

                                <?= e(
                                    $d['magasin_nom']
                                    ?? 'Boutique non renseignée'
                                ) ?>

                            </p>

                            <p>

                                <i class="fa-regular fa-calendar"></i>

                                <?= e($d['date_don']) ?>

                            </p>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>

<?php endif; ?>


<!-- =====================================================
     14. QUESTIONS FRÉQUENTES
====================================================== -->

<section class="dons-section dons-faq">

    <div class="dons-section-intro">

        <span class="eyebrow">
            BESOIN D'INFORMATIONS ?
        </span>

        <h2>Questions fréquentes.</h2>

    </div>

    <div class="dons-faq-list">

        <details>

            <summary>
                Dois-je créer un compte pour faire un don ?
            </summary>

            <p>
                Non. Vous pouvez déposer vos articles
                directement dans une boutique ReVogue
                sans créer de compte.
                Un compte est uniquement nécessaire
                pour déclarer et suivre vos dons en ligne.
            </p>

        </details>

        <details>

            <summary>
                Quels sont les avantages d'un compte client ?
            </summary>

            <p>
                Votre compte vous permet de déclarer
                vos dons, de consulter leur historique,
                de passer des commandes et de profiter
                des promotions disponibles sur notre site.
            </p>

        </details>

        <details>

            <summary>
                Dois-je déposer mes articles après une déclaration ?
            </summary>

            <p>
                Oui. Après votre déclaration en ligne,
                vous devez apporter vos articles dans
                la boutique que vous avez sélectionnée.
            </p>

        </details>

        <details>

            <summary>
                Que deviennent les articles donnés ?
            </summary>

            <p>
                Les articles sont examinés.
                Ceux qui sont acceptés peuvent être
                réutilisés ou proposés aux designers
                pour être transformés.
            </p>

        </details>

        <details>

            <summary>
                Comment suivre mon don ?
            </summary>

            <p>
                Connectez-vous à votre compte client
                et consultez la rubrique Mes dons
                pour retrouver le statut de votre déclaration.
            </p>

        </details>

        <details>

            <summary>
                Puis-je choisir ma boutique de dépôt ?
            </summary>

            <p>
                Oui. Vous pouvez sélectionner une boutique
                parmi celles enregistrées sur ReVogue.
            </p>

        </details>

    </div>

</section>


<!-- =====================================================
     15. BANNIÈRE DE FIN DE PAGE
====================================================== -->

<section class="dons-bottom">

    <span class="eyebrow">
        ENSEMBLE, CHANGEONS LA MODE
    </span>

    <h2>
        Votre geste peut écrire une nouvelle histoire.
    </h2>

    <p>
        Donner, réutiliser et transformer.
        Chaque article compte.
    </p>

    <?php if ($estClient): ?>

        <a href="#formulaire-don" class="button">

            Déclarer mon don

        </a>

    <?php elseif (!$u): ?>

        <a href="?p=inscription" class="button">

            Rejoindre ReVogue

        </a>

    <?php else: ?>

        <a href="?p=magasins" class="button">

            Découvrir nos boutiques

        </a>

    <?php endif; ?>

    <a href="?p=catalogue" class="don-bottom-link">

        Découvrir la collection →

    </a>

</section>
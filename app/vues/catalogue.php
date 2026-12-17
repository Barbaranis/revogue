<?php
/**
 * REVOGUE — Catalogue Forêt V2
 * Boutique de seconde main et créations.
 * Recherche, catégories, tri, tailles et disponibilités.
 */

// =========================================================
// 1. RÉCUPÉRATION DES FILTRES
// =========================================================

$rvRecherche = is_string($_GET['recherche'] ?? null)
    ? trim($_GET['recherche'])
    : '';

$rvRecherche = function_exists('mb_substr')
    ? mb_substr($rvRecherche, 0, 100, 'UTF-8')
    : (preg_match('/^.{0,100}/us', $rvRecherche, $rvMatch)
        ? $rvMatch[0]
        : '');

$rvCategorie = is_string($_GET['categorie'] ?? null)
    ? max(0, (int) $_GET['categorie'])
    : 0;

$rvTri = is_string($_GET['tri'] ?? null)
    ? $_GET['tri']
    : 'recent';


// =========================================================
// 2. TRIS AUTORISÉS
// =========================================================

$rvTris = [
    'recent' => 'id DESC',
    'az' => 'nom ASC, id DESC',
    'za' => 'nom DESC, id DESC',
    'prix_asc' => 'prix_centimes ASC, id DESC',
    'prix_desc' => 'prix_centimes DESC, id DESC'
];

if (!isset($rvTris[$rvTri])) {
    $rvTri = 'recent';
}

$rvLibellesTri = [
    'recent' => 'Derniers ajouts',
    'az' => 'Nom : A à Z',
    'za' => 'Nom : Z à A',
    'prix_asc' => 'Prix croissant',
    'prix_desc' => 'Prix décroissant'
];


// =========================================================
// 3. RÉCUPÉRATION DES DONNÉES
// =========================================================

$rvCategories = [];
$rvArticles = [];
$rvErreur = false;

try {

    $rvCategories = q(
        'SELECT * FROM categories ORDER BY nom'
    )->fetchAll();

    $rvArticles = q(
        'SELECT * FROM produits
         WHERE actif = 1
         AND nom LIKE ?
         AND (? = 0 OR categorie_id = ?)
         ORDER BY ' . $rvTris[$rvTri],
        [
            '%' . $rvRecherche . '%',
            $rvCategorie,
            $rvCategorie
        ]
    )->fetchAll();

} catch (Throwable $rvException) {

    error_log(
        '[Revogue catalogue] '
        . $rvException->getMessage()
    );

    $rvErreur = true;
}


// =========================================================
// 4. PRÉPARATION DES INFORMATIONS
// =========================================================

$rvNombre = count($rvArticles);

$rvNomCategorie = $rvCategorie === 0
    ? 'Toutes les catégories'
    : 'Catégorie sélectionnée';

foreach ($rvCategories as $rvCat) {

    if ((int) $rvCat['id'] === $rvCategorie) {

        $rvNomCategorie = (string) $rvCat['nom'];

        break;
    }
}

$rvFiltresActifs =
    $rvRecherche !== ''
    || $rvCategorie !== 0
    || $rvTri !== 'recent';

$rvLienCategorie = static function (int $id)
    use ($rvRecherche, $rvTri): string {

    return '?' . http_build_query([
        'p' => 'catalogue',
        'recherche' => $rvRecherche,
        'categorie' => $id,
        'tri' => $rvTri
    ]);
};

?>

<div class="rv-shop" data-version="catalogue-foret-v2">

    <!-- =================================================
         5. FIL D'ARIANE
         ================================================= -->

    <nav class="rvs-crumb" aria-label="Fil d’Ariane">

        <a href="?p=accueil">Accueil</a>

        <span aria-hidden="true">›</span>

        <span aria-current="page">La boutique</span>

    </nav>


    <!-- =================================================
         6. BANNIÈRE PRINCIPALE
         ================================================= -->

    <section class="rvs-hero" aria-labelledby="rvs-title">

        <div class="rvs-hero-copy">

            <span class="rvs-kicker">
                LA BOUTIQUE REVOGUE
            </span>

            <h1 id="rvs-title">
                La collection<span>.</span>
            </h1>

            <p>
                Des articles de seconde main à prix accessibles
                et des pièces uniques issues de nos ateliers.
                Trouvez votre prochaine belle histoire.
            </p>

            <a class="rvs-hero-link" href="#rvs-results">

                Explorer la collection

                <span aria-hidden="true">↓</span>

            </a>

        </div>

        <div class="rvs-hero-art">

            <span class="rvs-art-label">
                SECONDE MAIN · PREMIER CHOIX
            </span>

            <div class="rvs-art-images" aria-hidden="true">

                <img src="Images/manteau.svg" alt="">
                <img src="Images/sac.svg" alt="">
                <img src="Images/jean.svg" alt="">

            </div>

            <p>De nouvelles histoires, à porter.</p>

        </div>

    </section>


    <!-- =================================================
         7. CATÉGORIES
         ================================================= -->

    <section class="rvs-univers"
             aria-labelledby="rvs-univers-title">

        <div class="rvs-univers-head">

            <div>

                <span class="rvs-kicker">
                    À CHACUN SON STYLE
                </span>

                <h2 id="rvs-univers-title">
                    Trouvez votre univers.
                </h2>

            </div>

            <a href="?p=galerie" class="rvs-link">

                Découvrir les créations

                <span aria-hidden="true">↗</span>

            </a>

        </div>

        <nav class="rvs-chips"
             aria-label="Catégories de la boutique">

            <a
                href="<?= e($rvLienCategorie(0)) ?>"
                class="<?= $rvCategorie === 0
                    ? 'is-selected'
                    : '' ?>"
                <?= $rvCategorie === 0
                    ? 'aria-current="page"'
                    : '' ?>
            >
                Tout découvrir
            </a>

            <?php foreach ($rvCategories as $rvCat): ?>

                <a
                    href="<?= e(
                        $rvLienCategorie((int) $rvCat['id'])
                    ) ?>"
                    class="<?= $rvCategorie === (int) $rvCat['id']
                        ? 'is-selected'
                        : '' ?>"
                    <?= $rvCategorie === (int) $rvCat['id']
                        ? 'aria-current="page"'
                        : '' ?>
                >

                    <?= e($rvCat['nom']) ?>

                </a>

            <?php endforeach; ?>

        </nav>

    </section>


    <!-- =================================================
         8. FILTRES ET COLLECTION
         ================================================= -->

    <section class="rvs-catalogue"
             id="rvs-results"
             aria-labelledby="rvs-results-title">

        <!-- FILTRES -->

        <aside class="rvs-filter-panel">

            <div class="rvs-filter-heading">

                <h2>Affiner</h2>

                <span aria-hidden="true">☷</span>

            </div>

            <p>Une collection à votre image.</p>

            <form class="rvs-filtres filtres"
                  method="get"
                  action="index.php">

                <input type="hidden"
                       name="p"
                       value="catalogue">

                <!-- RECHERCHE -->

                <label for="rvs-search">
                    Rechercher un article
                </label>

                <input
                    id="rvs-search"
                    name="recherche"
                    type="search"
                    value="<?= e($rvRecherche) ?>"
                    placeholder="Ex. sac, jean…"
                    maxlength="100"
                >

                <!-- CATÉGORIE -->

                <label for="rvs-category">
                    Catégorie
                </label>

                <select id="rvs-category" name="categorie">

                    <option value="0">
                        Toutes les catégories
                    </option>

                    <?php foreach ($rvCategories as $rvCat): ?>

                        <option
                            value="<?= (int) $rvCat['id'] ?>"
                            <?= $rvCategorie === (int) $rvCat['id']
                                ? 'selected'
                                : '' ?>
                        >

                            <?= e($rvCat['nom']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <!-- TRI -->

                <label for="rvs-sort">
                    Trier par
                </label>

                <select id="rvs-sort" name="tri">

                    <?php foreach (
                        $rvLibellesTri as $rvCle => $rvLibelle
                    ): ?>

                        <option
                            value="<?= e($rvCle) ?>"
                            <?= $rvTri === $rvCle
                                ? 'selected'
                                : '' ?>
                        >

                            <?= e($rvLibelle) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <button class="rvs-btn" type="submit">

                    Appliquer les filtres

                    <span aria-hidden="true">→</span>

                </button>

                <a class="rvs-reset" href="?p=catalogue">
                    Réinitialiser les filtres
                </a>

            </form>

            <div class="rvs-filter-note">

                <span aria-hidden="true">✳</span>

                <div>

                    <strong>
                        Chaque pièce a une histoire.
                    </strong>

                    <p>
                        Choisissez autrement, à votre rythme.
                    </p>

                </div>

            </div>

        </aside>


        <!-- =================================================
             9. RÉSULTATS
             ================================================= -->

        <div class="rvs-results">

            <div class="rvs-result-head">

                <div>

                    <span class="rvs-kicker">
                        VOTRE SÉLECTION
                    </span>

                    <h2 id="rvs-results-title">

                        <?= e($rvNomCategorie) ?>.

                    </h2>

                </div>

                <?php if (!$rvErreur): ?>

                    <span class="rvs-count">

                        <?= $rvNombre ?>

                        article<?= $rvNombre === 1 ? '' : 's' ?>

                    </span>

                <?php endif; ?>

            </div>


            <!-- RECHERCHE ACTIVE -->

            <?php if ($rvRecherche !== ''): ?>

                <p class="rvs-query">

                    Résultats pour « <?= e($rvRecherche) ?> »

                </p>

            <?php endif; ?>


            <!-- ERREUR DE CHARGEMENT -->

            <?php if ($rvErreur): ?>

                <div class="rvs-empty" role="status">

                    <span aria-hidden="true">!</span>

                    <h3>
                        La collection est temporairement
                        indisponible.
                    </h3>

                    <p>Veuillez réessayer ultérieurement.</p>

                    <a class="rvs-btn" href="?p=catalogue">
                        Réessayer
                    </a>

                </div>


            <!-- AUCUN ARTICLE -->

            <?php elseif (!$rvArticles): ?>

                <div class="rvs-empty">

                    <span aria-hidden="true">⌕</span>

                    <h3>Aucun article trouvé.</h3>

                    <p>

                        <?= $rvFiltresActifs
                            ? 'Essayez un autre mot-clé ou élargissez votre recherche.'
                            : 'Notre collection sera bientôt disponible.' ?>

                    </p>

                    <a class="rvs-btn" href="?p=catalogue">
                        Voir toute la collection
                    </a>

                </div>


            <!-- =================================================
                 10. NOUVELLES CARTES PRODUITS
                 ================================================= -->

            <?php else: ?>

                <div class="rvs-grid">

                    <?php foreach ($rvArticles as $rvProduit): ?>

                        <?php

                        $rvId = (int) $rvProduit['id'];

                        $rvStock = (int) $rvProduit['stock'];

                        $rvDisponible = $rvStock > 0;

                        $rvCreation = !empty(
                            $rvProduit['creation_id']
                        );

                        $rvTaille = trim(
                            (string) ($rvProduit['taille'] ?? '')
                        );

                        if ($rvTaille === '') {
                            $rvTaille = 'Non renseignée';
                        }

                        $rvLienProduit = '?p=produit&id=' . $rvId;

                        ?>

                        <article class="rvs-product-card">

                            <!-- PHOTO -->

                            <a class="rvs-product-image"
                               href="<?= e($rvLienProduit) ?>">

                                <img
                                    src="<?= e(
                                        image_produit($rvProduit)
                                    ) ?>"
                                    alt="<?= e($rvProduit['nom']) ?>"
                                    loading="lazy"
                                >

                                <!-- ÉTAT -->

                                <span class="rvs-product-condition">

                                    <?= e($rvProduit['etat']) ?>

                                </span>

                            </a>


                            <!-- INFORMATIONS -->

                            <div class="rvs-product-content">

                                <!-- ORIGINE -->

                                <span class="rvs-product-kicker">

                                    <?= $rvCreation
                                        ? 'Création Revogue'
                                        : 'Seconde main' ?>

                                </span>


                                <!-- NOM -->

                                <h3 class="rvs-product-title">

                                    <a href="<?= e($rvLienProduit) ?>">

                                        <?= e($rvProduit['nom']) ?>

                                    </a>

                                </h3>


                                <!-- TAILLE -->

                                <div class="rvs-product-size">

                                    <span>Taille :</span>

                                    <strong>

                                        <?= e($rvTaille) ?>

                                    </strong>

                                </div>


                                <!-- PRIX ET DISPONIBILITÉ -->

                                <div class="rvs-product-meta">

                                    <strong class="rvs-product-price">

                                        <?= argent(
                                            (int) $rvProduit['prix_centimes']
                                        ) ?>

                                    </strong>

                                    <span class="rvs-product-stock <?= $rvDisponible
                                        ? 'available'
                                        : 'unavailable' ?>">

                                        <?= $rvDisponible
                                            ? 'En stock'
                                            : 'Épuisé' ?>

                                    </span>

                                </div>


                                <!-- BOUTON -->

                                <a class="rvs-product-button"
                                   href="<?= e($rvLienProduit) ?>">

                                    Découvrir l'article

                                    <span aria-hidden="true">↗</span>

                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </div>

    </section>


    <!-- =================================================
         11. NOS MAGASINS
         ================================================= -->

    <section class="rvs-community">

        <div>

            <span class="rvs-kicker">
                L’EXPÉRIENCE REVOGUE
            </span>

            <h2>
                De belles trouvailles,<br>
                près de chez vous.
            </h2>

            <p>
                Retrouvez notre univers de seconde main
                dans nos boutiques.
            </p>

        </div>

        <a class="rvs-btn rvs-btn-light"
           href="?p=magasins">

            Découvrir nos magasins

            <span aria-hidden="true">→</span>

        </a>

    </section>

</div>
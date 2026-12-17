<?php

// Protection contre les accès directs.
if (!defined('REVOGUE_ENTRY')) {
    exit;
}

// Récupération du panier du client connecté.
$items = panier((int) $u['id']);

// Calcul du montant total.
$total = total_panier($items);

// Calcul du nombre d'articles.
$nombreArticles = 0;

foreach ($items as $i) {
    $nombreArticles += (int) $i['quantite'];
}

?>

<link rel="stylesheet" href="css/panier.css?v=1">

<section class="rv-panier">

    <!-- Fil d'Ariane -->
    <nav class="rp-breadcrumb">
        <a href="<?= e(url('accueil')) ?>">Accueil</a>
        <span>›</span>
        <a href="<?= e(url('catalogue')) ?>">Boutique</a>
        <span>›</span>
        <span>Mon panier</span>
    </nav>

    <!-- Introduction -->
    <header class="rp-header">

        <span class="rp-eyebrow">
            VOTRE SÉLECTION RESPONSABLE
        </span>

        <h1>Mon panier.</h1>

        <p>
            Chaque article sélectionné contribue
            à une mode plus responsable.
        </p>

    </header>

    <?php if ($items): ?>

        <div class="rp-layout">

            <!-- Liste des articles -->
            <div class="rp-articles">

                <div class="rp-section-title">
                    <h2>Mes articles</h2>

                    <span>
                        <?= $nombreArticles ?> article(s)
                    </span>
                </div>

                <?php foreach ($items as $i): ?>

                    <article class="rp-produit">

                        <!-- Photo du produit -->
                        <a class="rp-image"
                           href="<?= e(url('produit', [
                               'id' => $i['id']
                           ])) ?>">

                            <img
                                src="<?= e(image_produit($i)) ?>"
                                alt="<?= e($i['nom']) ?>"
                                loading="lazy"
                            >

                        </a>

                        <!-- Informations du produit -->
                        <div class="rp-informations">

                            <span class="rp-etiquette">
                                SECONDE MAIN
                            </span>

                            <h3><?= e($i['nom']) ?></h3>

                            <p class="rp-prix">
                                <?= argent((int) $i['prix_centimes']) ?>
                                / pièce
                            </p>

                            <?php if (
                                !$i['actif']
                                || $i['quantite'] > $i['stock']
                            ): ?>

                                <p class="rp-alerte">
                                    Stock modifié.
                                    Veuillez ajuster la quantité.
                                </p>

                            <?php else: ?>

                                <p class="rp-stock">
                                    ● En stock
                                </p>

                            <?php endif; ?>

                            <!-- Modification de la quantité -->
                            <?php form('panier', [
                                'id' => $i['id']
                            ]); ?>

                                <div class="rp-quantite">

                                    <label>
                                        Quantité

                                        <input
                                            type="number"
                                            name="quantite"
                                            min="0"
                                            max="<?= min(100, (int) $i['stock']) ?>"
                                            value="<?= (int) $i['quantite'] ?>"
                                            required
                                        >
                                    </label>

                                    <button
                                        type="submit"
                                        class="rp-actualiser"
                                    >
                                        Actualiser
                                    </button>

                                </div>

                            </form>

                            <!-- Suppression de l'article -->
                            <?php form('panier', [
                                'id' => $i['id'],
                                'quantite' => 0
                            ]); ?>

                                <button
                                    type="submit"
                                    class="rp-supprimer"
                                >
                                    Retirer du panier
                                </button>

                            </form>

                        </div>

                        <!-- Sous-total du produit -->
                        <div class="rp-sous-total">

                            <small>Total</small>

                            <strong>
                                <?= argent(
                                    (int) $i['prix_centimes']
                                    * (int) $i['quantite']
                                ) ?>
                            </strong>

                        </div>

                    </article>

                <?php endforeach; ?>

                <a class="rp-continuer"
                   href="<?= e(url('catalogue')) ?>">

                    ← Continuer mes achats

                </a>

            </div>

            <!-- Récapitulatif de la commande -->
            <aside class="rp-resume">

                <span class="rp-eyebrow">
                    VOTRE COMMANDE
                </span>

                <h2>Récapitulatif.</h2>

                <div class="rp-ligne">
                    <span>Nombre d'articles</span>
                    <strong><?= $nombreArticles ?></strong>
                </div>

                <div class="rp-ligne">
                    <span>Sous-total</span>
                    <strong><?= argent($total) ?></strong>
                </div>

                <div class="rp-ligne">
                    <span>Livraison</span>
                    <small>Calculée à l'étape suivante</small>
                </div>

                <div class="rp-total">
                    <span>Total articles</span>
                    <strong><?= argent($total) ?></strong>
                </div>

                <a class="rp-commande"
                   href="<?= e(url('checkout')) ?>">

                    Finaliser ma commande
                    <span>→</span>

                </a>

                <div class="rp-securite">
                    🔒 Commande sécurisée
                </div>

                <div class="rp-engagement">

                    <span>♻</span>

                    <div>
                        <strong>Une seconde vie.</strong>

                        <p>
                            Merci de contribuer à une mode
                            plus circulaire avec Revogue.
                        </p>
                    </div>

                </div>

            </aside>

        </div>

    <?php else: ?>

        <!-- Panier vide -->
        <div class="rp-vide">

            <div class="rp-vide-icone">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.3">

                    <path d="M4 8h16l1 13H3L4 8Z"/>
                    <path d="M8 9V6a4 4 0 0 1 8 0v3"/>

                </svg>

            </div>

            <span class="rp-eyebrow">
                UNE NOUVELLE HISTOIRE COMMENCE
            </span>

            <h2>Votre panier est vide.</h2>

            <p>
                Découvrez nos pièces uniques et donnez
                une seconde vie à vos futurs coups de cœur.
            </p>

            <a class="rp-commande"
               href="<?= e(url('catalogue')) ?>">

                Explorer la boutique →

            </a>

        </div>

    <?php endif; ?>

</section>
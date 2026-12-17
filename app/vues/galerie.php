<?php
/**
 * REVOGUE — Galerie Forêt V1
 * Vue publique des créations validées par l'administration.
 * Ce fichier ne modifie aucune donnée : il lit et présente les créations.
 */

// 1. Récupération des créations et des produits éventuellement associés.
// LEFT JOIN conserve les créations qui ne sont pas proposées à la vente.
$rvCreations = [];
$rvErreurGalerie = false;
try {
    $rvCreations = q(
        "SELECT c.*, u.nom AS auteur, p.id AS produit_id, p.stock, p.actif
         FROM creations c
         JOIN utilisateurs u ON u.id = c.designer_id
         LEFT JOIN produits p ON p.creation_id = c.id
         WHERE c.statut = 'validee'
         ORDER BY c.modifie_le DESC"
    )->fetchAll();
} catch (Throwable $rvException) {
    // Le footer et la présentation restent affichés même si MySQL échoue.
    error_log('[Revogue galerie] ' . $rvException->getMessage());
    $rvErreurGalerie = true;
}

// 2. Déterminer si la création possède un produit actif avec du stock.
$rvAchetable = static function (array $creation): bool {
    return (int) ($creation['produit_id'] ?? 0) > 0
        && (int) ($creation['actif'] ?? 0) === 1
        && (int) ($creation['stock'] ?? 0) > 0;
};
$rvNombre = count($rvCreations);
$rvDisponibles = count(array_filter($rvCreations, $rvAchetable));

// 3. Charger uniquement le CSS de la galerie. Le chemin part du dossier public.
// filemtime permet au navigateur de récupérer le CSS après chaque modification.
$rvCss = __DIR__ . '/../../public/CSS/galerie.css';
$rvVersion = is_file($rvCss) ? filemtime($rvCss) : 1;
?>
<link rel="stylesheet" href="CSS/galerie.css?v=<?= (int) $rvVersion ?>">
<div class="rv-gallery" data-version="galerie-foret-v1">
    <nav class="rvg-crumb" aria-label="Fil d'Ariane">
        <a href="<?= e(url('accueil')) ?>">Accueil</a><span aria-hidden="true">›</span><span aria-current="page">Les créations</span>
    </nav>

    <!-- 4. Bannière de présentation : un côté forêt, un côté atelier. -->
    <section class="rvg-hero" aria-labelledby="rvg-title">
        <div class="rvg-hero-copy">
            <span class="rvg-kicker">LES MAINS QUI RÉINVENTENT</span>
            <h1 id="rvg-title">La galerie des<br> designers<span>.</span></h1>
            <p>Chaque transformation raconte l’histoire d’une matière récupérée. Découvrez le savoir-faire de nos designers et la beauté d’une seconde vie.</p>
            <a class="rvg-button rvg-light" href="#rvg-creations">Explorer les créations <span aria-hidden="true">↓</span></a>
        </div>
        <div class="rvg-hero-art">
            <span class="rvg-kicker">L’ART DE TRANSFORMER</span>
            <div class="rvg-art-pair" aria-hidden="true">
                <div><img src="Images/jean.svg" alt=""><span>01 · LA MATIÈRE</span></div>
                <span class="rvg-art-arrow">→</span>
                <div><img src="Images/sac.svg" alt=""><span>02 · L’INSPIRATION</span></div>
            </div>
            <p>Rien ne se perd. Tout se réinvente.</p>
            <small>Illustrations de la démarche créative</small>
        </div>
    </section>

    <!-- 5. Expliquer le parcours sans inventer de statistiques environnementales. -->
    <section class="rvg-values" aria-label="Notre démarche">
        <article><span aria-hidden="true">01</span><div><h2>Récupérer</h2><p>Donner une chance aux matières existantes.</p></div></article>
        <article><span aria-hidden="true">02</span><div><h2>Réinventer</h2><p>Imaginer une nouvelle forme, un nouveau style.</p></div></article>
        <article><span aria-hidden="true">03</span><div><h2>Valoriser</h2><p>Exposer les créations validées de nos ateliers.</p></div></article>
    </section>

    <!-- 6. La galerie est alimentée uniquement par les données de MySQL. -->
    <section class="rvg-exposition" id="rvg-creations" aria-labelledby="rvg-expo-title">
        <div class="rvg-heading">
            <div><span class="rvg-kicker">LES HISTOIRES DE L’ATELIER</span><h2 id="rvg-expo-title">Des matières, de nouvelles histoires.</h2><p>Seules les créations validées sont exposées ici.</p></div>
            <?php if (!$rvErreurGalerie): ?>
                <div class="rvg-counts"><span><?= $rvNombre ?> création<?= $rvNombre > 1 ? 's' : '' ?></span><span><?= $rvDisponibles ?> disponible<?= $rvDisponibles > 1 ? 's' : '' ?> en boutique</span></div>
            <?php endif; ?>
        </div>
        <?php if ($rvErreurGalerie): ?>
            <div class="rvg-empty" role="status"><h3>La galerie est momentanément indisponible.</h3><p>Veuillez réessayer ultérieurement.</p><a class="rvg-button" href="<?= e(url('catalogue')) ?>">Découvrir la boutique →</a></div>
        <?php elseif (!$rvCreations): ?>
            <div class="rvg-empty"><span class="rvg-empty-icon" aria-hidden="true">✳</span><h3>De belles histoires se préparent.</h3><p>Les premières créations seront exposées après validation.</p><a class="rvg-button" href="<?= e(url('catalogue')) ?>">Découvrir la collection →</a></div>
        <?php else: ?>
            <div class="rvg-grid">
                <?php foreach ($rvCreations as $rvCreation): ?>
                    <?php $rvEnVente = $rvAchetable($rvCreation); ?>
                    <article class="rvg-card">
                        <div class="rvg-photo-head"><span>LE REGARD DES DESIGNERS</span><span class="rvg-validated"><span aria-hidden="true">✓</span> Création validée</span></div>
                        <!-- La fonction existante génère les vraies photos avant/après.
                             On ne suppose pas de nouveaux noms de colonnes ou de fichiers. -->
                        <div class="rvg-photos">
                            <?php
                            // Capturer le HTML afin de gérer un éventuel échec local des photos.
                            $rvPhotoHtml = '';
                            $rvBufferLevel = ob_get_level();
                            ob_start();
                            try {
                                photos_creation($rvCreation);
                                $rvPhotoHtml = (string) ob_get_clean();
                            } catch (Throwable $rvPhotoException) {
                                while (ob_get_level() > $rvBufferLevel) { ob_end_clean(); }
                                error_log('[Revogue photos galerie] ' . $rvPhotoException->getMessage());
                            }
                            // HTML produit par la fonction interne de Revogue (elle doit échapper ses données).
                            if (trim($rvPhotoHtml) !== '') {
                                echo $rvPhotoHtml;
                            } else {
                                echo '<p class="rvg-no-photo">Visuels momentanément indisponibles.</p>';
                            }
                            ?>
                        </div>
                        <div class="rvg-card-body">
                            <div class="rvg-meta"><span>Par <?= e($rvCreation['auteur'] ?? '') ?></span><span><?= e($rvCreation['matiere'] ?? '') ?></span></div>
                            <h3><?= e($rvCreation['nom'] ?? '') ?></h3>
                            <p class="rvg-description"><?= nl2br(e($rvCreation['description'] ?? '')) ?></p>
                            <div class="rvg-card-bottom">
                                <?php if ($rvEnVente): ?>
                                    <span class="rvg-stock"><span aria-hidden="true"></span> Disponible en boutique</span>
                                    <a class="rvg-button" href="<?= e(url('produit', ['id' => (int) $rvCreation['produit_id']])) ?>">Voir en boutique <span aria-hidden="true">→</span></a>
                                <?php else: ?>
                                    <span class="rvg-exhibited">Exposée · non disponible à l’achat</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- 7. Invitation à découvrir la boutique ou à donner en magasin. -->
    <section class="rvg-community">
        <div><span class="rvg-kicker">CHAQUE GESTE COMPTE</span><h2>Et si la prochaine histoire commençait avec vous ?</h2><p>Offrez une seconde vie à vos articles ou découvrez les pièces qui attendent leur prochain chapitre.</p></div>
        <div class="rvg-community-actions"><a class="rvg-button rvg-light" href="<?= e(url('magasins')) ?>">Trouver une boutique →</a><a class="rvg-outline" href="<?= e(url('catalogue')) ?>">Explorer la collection →</a></div>
    </section>
</div>

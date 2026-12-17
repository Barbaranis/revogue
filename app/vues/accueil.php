<?php
/**
 * REVOGUE — Accueil | Collection & mode circulaire
 * Cette vue affiche les données ; elle ne traite aucun formulaire.
 */
if (!defined('REVOGUE_ENTRY')) {
    http_response_code(403);
    exit;
}

// Le contenu éditorial ne dépend pas du schéma MySQL.
// La version active du catalogue n'a pas encore été transmise :
// on ne suppose ni les noms de ses tables ni ses règles de publication.
// Les univers ci-dessous sont des illustrations, pas des produits en stock.
$universAccueil = [
    ['nom' => 'Vêtements', 'image' => 'manteau.svg'],
    ['nom' => 'Chaussures', 'image' => 'chaussures.svg'],
    ['nom' => 'Accessoires', 'image' => 'sac.svg'],
    ['nom' => 'Objets & trouvailles', 'image' => 'article.svg'],
];

// Le routeur réserve la déclaration de don aux clients.
// Les autres visiteurs peuvent consulter les boutiques.
$utilisateurAccueil = $u ?? null;
$lienDon = !$utilisateurAccueil ? 'connexion' : ((int) ($utilisateurAccueil['role_id'] ?? 0) === 1 ? 'dons' : 'magasins');

// Les SVG sont fournis dans le dossier public/Images.
// Les liens mènent au véritable catalogue, qui gère les données et les filtres.
// Le visuel principal utilise les illustrations déjà disponibles dans Images/.
// Le nom de version permet de vérifier que cette vue est réellement chargée.
?>
<div class="rv-home" data-version="accueil-foret-v4">
    <!-- 01. Accueil : deux panneaux, comme sur la maquette de connexion. -->
    <section class="rvh-hero" aria-labelledby="rvh-title">
        <aside class="rvh-brand">
            <!-- Le logo original reste prioritaire ; le mot-symbole sert de secours. -->
            <a class="rvh-brand-logo" href="?p=accueil" aria-label="ReVogue, accueil">
                <?php if (is_file(($_SERVER['DOCUMENT_ROOT'] ?? '') . '/Images/logo/logo.png')): ?>
                    <img src="Images/logo/logo.png" alt="ReVogue">
                <?php else: ?>
                    <span>revogue<b>.</b></span>
                <?php endif; ?>
            </a>
            <div class="rvh-brand-story">
                <span class="rvh-kicker">LA MODE AUTREMENT</span>
                <h2>Une seconde vie,<br>un nouveau style.</h2>
                <p>Rejoignez une communauté engagée pour une mode plus responsable.</p>
                <div class="rvh-brand-benefits">
                    <div><i class="rvh-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m8 3-5 3-2 5 5 2 1-3v11h10V10l1 3 5-2-2-5-5-3a4 4 0 0 1-8 0Z"/></svg></i><span><strong>Des pièces uniques</strong><small>Découvrez notre collection de seconde main.</small></span></div>
                    <div><i class="rvh-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 12 6 6a3 3 0 0 1 4-4l2 2 2-2a3 3 0 0 1 4 4Z M2 17l4-3h5l4 2h3l3-2 1 2-5 5H8l-6-4Z"/></svg></i><span><strong>Donnez une seconde vie</strong><small>Participez au recyclage de vos articles.</small></span></div>
                    <div><i class="rvh-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20 3C10 2 4 7 5 14c1 6 8 7 12 2 3-4 3-8 3-13ZM3 21 15 9"/></svg></i><span><strong>Consommez autrement</strong><small>Adoptez une mode plus responsable.</small></span></div>
                </div>
            </div>
            <div class="rvh-brand-foot"><i class="rvh-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m8 5 3-4 3 4m-3-4 4 7M20 10l3 5-5 1m5-1-8 1M9 21H3l2-5m-2 5 4-7"/></svg></i> Chaque geste compte.</div>
        </aside>
        <div class="rvh-hero-copy">
            <span class="rvh-kicker">BIENVENUE CHEZ REVOGUE</span>
            <h1 id="rvh-title">Le style a plus<br class="rvh-desktop-break"> d’une <em>vie.</em></h1>
            <p>Des pièces choisies, des matières sauvées et des créations qui racontent une nouvelle histoire.</p>
            <div class="rvh-actions">
                <a class="rvh-btn rvh-btn-green" href="?p=catalogue">Explorer la collection <span aria-hidden="true">→</span></a>
                <a class="rvh-btn rvh-btn-secondary" href="?p=galerie">Découvrir les créations <span aria-hidden="true">→</span></a>
            </div>
            <div class="rvh-hero-visual">
                <img src="Images/hero.svg" alt="Illustration de vêtements et accessoires de seconde main" fetchpriority="high">
            </div>
            <a class="rvh-discover" href="#rvh-univers">Découvrir nos univers <span aria-hidden="true">↓</span></a>
        </div>
    </section>

    <!-- 02. Les valeurs de la marque, sans chiffres environnementaux inventés. -->
    <section class="rvh-values" aria-label="Nos engagements">
        <div><i class="rvh-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20 3C10 2 4 7 5 14c1 6 8 7 12 2 3-4 3-8 3-13ZM3 21 15 9"/></svg></i><span><strong>Mode responsable</strong><small>Consommer autrement</small></span></div>
        <div><i class="rvh-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m8 5 3-4 3 4m-3-4 4 7M20 10l3 5-5 1m5-1-8 1M9 21H3l2-5m-2 5 4-7"/></svg></i><span><strong>Seconde vie</strong><small>Réutiliser plutôt que jeter</small></span></div>
        <div><i class="rvh-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21 3 12a5.5 5.5 0 0 1 8-7l1 1 1-1a5.5 5.5 0 0 1 8 7Z"/></svg></i><span><strong>Pièces singulières</strong><small>Exprimer votre personnalité</small></span></div>
        <div><i class="rvh-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9 5 3h14l2 6M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0M5 12v9h14v-9M9 21v-6h6v6"/></svg></i><span><strong>En ligne et en boutique</strong><small>À votre façon</small></span></div>
    </section>

    <!-- 03. Univers éditoriaux : cartes illustrées et accès au catalogue. -->
    <section class="rvh-section" id="rvh-univers" aria-labelledby="rvh-univers-title">
        <div class="rvh-heading"><div><span class="rvh-kicker">À CHACUN SON STYLE</span><h2 id="rvh-univers-title">Explorez nos univers.</h2><p>Des essentiels aux coups de cœur, trouvez les pièces qui vous ressemblent.</p></div><a class="rvh-text-link" href="?p=catalogue">Tout découvrir <span aria-hidden="true">↗</span></a></div>
        <div class="rvh-categories">
            <?php foreach ($universAccueil as $index => $univers): ?>
                <a class="rvh-category" href="?p=catalogue">
                    <div class="rvh-category-art"><span aria-hidden="true"><?= sprintf('%02d', $index + 1) ?></span><img src="Images/<?= htmlspecialchars($univers['image'], ENT_QUOTES, 'UTF-8') ?>" alt="" loading="lazy"></div>
                    <div class="rvh-category-name"><h3><?= htmlspecialchars($univers['nom'], ENT_QUOTES, 'UTF-8') ?></h3><span aria-hidden="true">↗</span></div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 04. Sélection éditoriale : aucune fausse disponibilité ni prix inventé. -->
    <section class="rvh-section rvh-products" aria-labelledby="rvh-products-title">
        <div class="rvh-heading"><div><span class="rvh-kicker">LA COLLECTION REVOGUE</span><h2 id="rvh-products-title">Votre prochaine trouvaille.</h2><p>Explorez les articles réellement proposés dans notre boutique.</p></div><a class="rvh-text-link" href="?p=catalogue">Toute la collection <span aria-hidden="true">↗</span></a></div>
        <div class="rvh-editorial-selection">
            <img src="Images/jean.svg" alt="Illustration de denim" loading="lazy">
            <div><span class="rvh-kicker">SECONDE MAIN · PREMIER CHOIX</span><h3>Le plaisir de chiner, autrement.</h3><p>Des matières, des styles et des histoires à redécouvrir. Consultez le catalogue pour les articles disponibles et leurs prix.</p><a class="rvh-btn rvh-btn-green" href="?p=catalogue">Découvrir la boutique <span aria-hidden="true">→</span></a></div>
        </div>
    </section>

    <!-- 05. Mise en avant des créations, distinctes des produits à vendre. -->
    <section class="rvh-impact" aria-labelledby="rvh-impact-title">
        <div class="rvh-impact-art"><span class="rvh-kicker">REVOGUE / L’ATELIER</span><img src="Images/jean.svg" alt="Illustration de denim à réinventer" loading="lazy"><span class="rvh-art-note">LA MATIÈRE SE RÉINVENTE.</span></div>
        <div class="rvh-impact-copy"><span class="rvh-kicker">UNE MODE QUI A DU SENS</span><h2 id="rvh-impact-title">Rien ne se perd.<br><em>Tout se réinvente.</em></h2><p>Grâce aux dons et au travail de nos designers, les matières existantes peuvent être transformées en créations uniques.</p><div class="rvh-pills"><span>Réutiliser</span><span>Transformer</span><span>Valoriser</span></div><a class="rvh-btn rvh-btn-light" href="?p=galerie">Entrer dans l’univers des créations <span aria-hidden="true">↗</span></a></div>
    </section>

    <!-- 06. Le cycle ReVogue : trois étapes et liens existants. -->
    <section class="rvh-section" aria-labelledby="rvh-cycle-title">
        <div class="rvh-heading"><div><span class="rvh-kicker">LE CYCLE REVOGUE</span><h2 id="rvh-cycle-title">Une nouvelle vie en trois étapes.</h2><p>Chaque geste compte, du premier don à la prochaine trouvaille.</p></div></div>
        <div class="rvh-steps">
            <article><span class="rvh-step-index">01.</span><i class="rvh-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 12 6 6a3 3 0 0 1 4-4l2 2 2-2a3 3 0 0 1 4 4Z M2 17l4-3h5l4 2h3l3-2 1 2-5 5H8l-6-4Z"/></svg></i><h3>Vous donnez.</h3><p>Déclarez un don ou déposez vos articles dans une boutique ReVogue.</p><a class="rvh-text-link" href="?p=<?= $lienDon ?>">Faire un don →</a></article>
            <article><span class="rvh-step-index">02.</span><i class="rvh-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="m8 8 13 13M8 16 21 3"/></svg></i><h3>Nous réinventons.</h3><p>Les dons sont examinés et peuvent être confiés à nos designers.</p><a class="rvh-text-link" href="?p=galerie">Voir les créations →</a></article>
            <article><span class="rvh-step-index">03.</span><i class="rvh-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m8 3-5 3-2 5 5 2 1-3v11h10V10l1 3 5-2-2-5-5-3a4 4 0 0 1-8 0Z"/></svg></i><h3>Une nouvelle histoire.</h3><p>Découvrez des pièces de seconde main et des matières transformées.</p><a class="rvh-text-link" href="?p=catalogue">Découvrir la collection →</a></article>
        </div>
    </section>

    <!-- 07. Services : acheter, donner, rencontrer la marque en boutique. -->
    <section class="rvh-section" aria-labelledby="rvh-services-title">
        <div class="rvh-heading"><div><span class="rvh-kicker">L’EXPÉRIENCE REVOGUE</span><h2 id="rvh-services-title">À votre façon.</h2></div></div>
        <div class="rvh-services">
            <a href="?p=catalogue"><i class="rvh-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="8" width="14" height="13" rx="2"/><path d="M9 8V5a3 3 0 0 1 6 0v3"/></svg></i><div><h3>Acheter en ligne</h3><p>Votre prochaine pièce préférée.</p></div><span aria-hidden="true">↗</span></a>
            <a href="?p=<?= $lienDon ?>"><i class="rvh-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m8 5 3-4 3 4m-3-4 4 7M20 10l3 5-5 1m5-1-8 1M9 21H3l2-5m-2 5 4-7"/></svg></i><div><h3>Faire un don</h3><p>Offrez une seconde chance.</p></div><span aria-hidden="true">↗</span></a>
            <a href="?p=magasins"><i class="rvh-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9 5 3h14l2 6M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0M5 12v9h14v-9M9 21v-6h6v6"/></svg></i><div><h3>Venir en boutique</h3><p>Retrouvez nos adresses.</p></div><span aria-hidden="true">↗</span></a>
        </div>
    </section>

    <!-- 08. Appel à l’action adapté à la session utilisateur. -->
    <section class="rvh-community" aria-labelledby="rvh-community-title">
        <i class="rvh-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20 3C10 2 4 7 5 14c1 6 8 7 12 2 3-4 3-8 3-13ZM3 21 15 9"/></svg></i><span class="rvh-kicker">ENSEMBLE, CHANGEONS LA MODE</span><h2 id="rvh-community-title">Votre prochaine histoire<br> commence ici.</h2><p>Acheter autrement, donner une seconde vie et faire de chaque pièce un nouveau départ.</p>
        <?php if (!$utilisateurAccueil): ?>
            <a class="rvh-btn rvh-btn-light" href="?p=inscription">Rejoindre ReVogue <span aria-hidden="true">↗</span></a><a class="rvh-community-link" href="?p=connexion">Déjà membre ? Connectez-vous.</a>
        <?php else: ?>
            <a class="rvh-btn rvh-btn-light" href="?p=compte">Accéder à mon espace <span aria-hidden="true">↗</span></a>
        <?php endif; ?>
    </section>
</div>
<?php
// Chargement du bandeau de consentement.
require_once __DIR__ . '/../commun/bandeau_cookies.php';
?>

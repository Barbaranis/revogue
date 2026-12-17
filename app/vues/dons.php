<?php
/** REVOGUE | Faire un don — Forêt V2
 * Vue publique ; seules les opérations personnelles sont réservées aux clients. Les actions restent dans app/actions/dons.php.
 * Les fonctions form(), input(), textarea(), selecteur(), bouton() et badge()
 * sont celles du projet actif : on conserve leur contrat et la protection CSRF.
 */

// 1. Un visiteur peut consulter cette page et déposer en boutique.
// Seul un client authentifié voit le formulaire et son historique.
$rvConnecte = !empty($u['id']);
$rvEstClient = $rvConnecte && (int) ($u['role_id'] ?? 0) === 1;

// 2. Charger séparément les magasins actifs et les dons du client connecté.
// Ne jamais utiliser un identifiant client reçu dans l'URL pour cette requête.
$rvMagasinsDon = [];
$rvDons = [];
$rvErreurMagasins = false;
$rvErreurDons = false;
// Ne consulter aucune donnée personnelle pour un visiteur ou un professionnel.
if ($rvEstClient) {
    try {
        $rvMagasinsDon = q('SELECT id,nom FROM magasins WHERE actif=1 ORDER BY nom')->fetchAll();
    } catch (Throwable $x) {
        error_log($x->getMessage());
        $rvErreurMagasins = true;
    }
    try {
        $rvDons = q('SELECT d.*,m.nom AS magasin,m.adresse,m.ville FROM dons d JOIN magasins m ON m.id=d.magasin_id WHERE client_id=? ORDER BY d.id DESC', [(int) $u['id']])->fetchAll();
    } catch (Throwable $x) {
        error_log($x->getMessage());
        $rvErreurDons = true;
    }
}

// 3. Les indicateurs utilisent seulement les statuts connus dans la vue d'origine.
$rvDeclares = 0;
$rvTransformes = 0;
foreach ($rvDons as $rvDon) {
    if ($rvDon['statut'] === 'declare') $rvDeclares++;
    if ($rvDon['statut'] === 'transforme') $rvTransformes++;
}

// 4. Le cache CSS est renouvelé lorsque le fichier est modifié.
$rvCssDons = __DIR__ . '/../../public/CSS/dons.css';
$rvVersionDons = is_file($rvCssDons) ? (int) filemtime($rvCssDons) : 1;
?>
<link rel="stylesheet" href="CSS/dons.css?v=<?= $rvVersionDons ?>">
<div class="rv-dons" data-version="dons-foret-v2">
    <nav class="rvd-crumb" aria-label="Fil d’Ariane"><a href="?p=accueil">Accueil</a><span aria-hidden="true">›</span><span aria-current="page">Faire un don</span></nav>

    <!-- 5. Bannière et illustration intégrée : aucun fichier image supplémentaire. -->
    <section class="rvd-hero" aria-labelledby="rvd-title">
        <div class="rvd-hero-copy">
            <span class="rvd-kicker">DONNER UNE SECONDE VIE</span>
            <h1 id="rvd-title">Donner, c’est offrir<br><em>une seconde vie.</em></h1>
            <p>Un vêtement oublié, une matière inutilisée, une pièce à réinventer. Déposez vos articles dans une boutique ReVogue, avec ou sans compte. Ensemble, donnons aux matières une nouvelle histoire.</p>
            <div class="rvd-actions"><a class="rvd-btn rvd-light" href="?p=magasins">Trouver une boutique <span aria-hidden="true">↗</span></a><a class="rvd-btn rvd-outline" href="#rvd-choix">Comment participer <span aria-hidden="true">↓</span></a></div>
            <span class="rvd-signature">Chaque matière mérite une nouvelle chance.</span>
        </div>
        <div class="rvd-art" aria-hidden="true">
            <div class="rvd-art-label"><span>LA MATIÈRE EN MOUVEMENT</span><span>REVOGUE / DONS</span></div>
            <svg viewBox="0 0 420 258" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                <circle cx="210" cy="127" r="113" fill="#dbe5d6"/><circle cx="210" cy="127" r="95" stroke="#9db4a0" stroke-dasharray="4 8"/>
                <path d="M94 111Q91 47 157 28M273 28Q335 48 330 111M302 197Q210 254 118 197" stroke="#34644d" stroke-width="2" stroke-linecap="round"/><path d="m142 22 17 6-10 13m173 53 8 19 10-13m-210 95-14 3 6 13" stroke="#34644d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <g transform="translate(147 40) rotate(-8 63 64)"><rect width="126" height="128" rx="8" fill="#f9f6ec" stroke="#b7c8b7"/><path d="M40 23 54 16 63 26 72 16 86 23 104 42 89 56 81 48V107H45V48L37 56 22 42Z" fill="#ad654b"/><path d="M54 16Q63 38 72 16" stroke="#f3d9bd" stroke-width="2"/></g>
                <path d="M115 140 210 113 305 140 210 170Z" fill="#d6af87" stroke="#8d6549" stroke-width="1.5"/><path d="m115 140 95 30v65l-95-30z" fill="#c79b70" stroke="#8d6549" stroke-width="1.5"/><path d="m210 170 95-30v65l-95 30z" fill="#b8845b" stroke="#8d6549" stroke-width="1.5"/><path d="m115 140-27 21 94 32 28-23-95-30zm190 0 27 21-94 32-28-23z" fill="#e2bd98" stroke="#8d6549" stroke-width="1.5" stroke-linejoin="round"/><path d="m157 192 14 5v15l-14-5z" fill="#f7ead9"/>
                <path d="M345 38v24m-12-12h24M64 184v22m-11-11h22" stroke="#ad654b" stroke-width="2" stroke-linecap="round"/>
            </svg>
            <div class="rvd-art-label"><span>COLLECTER</span><span>TRANSFORMER</span><span>TRANSMETTRE</span></div>
        </div>
    </section>

    <!-- 6. Deux parcours publics : le don physique ne nécessite aucun compte. -->
    <section class="rvd-choices" id="rvd-choix" aria-labelledby="rvd-choice-title">
        <div class="rvd-choice-heading"><span class="rvd-kicker">À CHACUN SA FAÇON DE DONNER</span><h2 id="rvd-choice-title">Deux façons de participer.</h2><p>Le même engagement, à votre rythme.</p></div>
        <div class="rvd-choice-grid">
            <article class="rvd-choice">
                <div class="rvd-choice-top"><span class="rvd-choice-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9 5 4h14l2 5v2a3 3 0 0 1-6 0 3 3 0 0 1-6 0 3 3 0 0 1-6 0V9Zm2 5v7h14v-7M10 21v-6h4v6"/></svg></span><span class="rvd-choice-tag">SANS COMPTE</span></div>
                <h3>Donner en boutique.</h3><p>Vous n’avez pas besoin de vous inscrire. Rendez-vous dans l’une de nos boutiques ReVogue et déposez directement vos articles propres et exploitables.</p>
                <ul><li>Aucune inscription nécessaire</li><li>Choisissez librement votre magasin</li><li>Déposez vos vêtements, chaussures, accessoires ou objets, selon les conditions de collecte</li></ul>
                <a class="rvd-btn" href="?p=magasins">Découvrir nos magasins <span aria-hidden="true">→</span></a>
            </article>
            <article class="rvd-choice rvd-choice-member">
                <div class="rvd-choice-top"><span class="rvd-choice-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M1 21h22M8 21l1-4m6 0 1 4M9 10l2 2 4-4"/></svg></span><span class="rvd-choice-tag">ESPACE CLIENT</span></div>
                <h3>Donner avec mon compte.</h3><p>Préparez votre dépôt depuis votre espace personnel et suivez l’évolution de vos dons. Retrouvez aussi vos commandes et les offres disponibles sur la boutique en ligne.</p>
                <ul><li>Déclarez votre lot avant de vous déplacer</li><li>Suivez vos dons et leurs statuts</li><li>Commandez en ligne et profitez des promotions applicables</li></ul>
                <?php if ($rvEstClient): ?>
                    <a class="rvd-btn" href="#rvd-declarer">Déclarer mon don <span aria-hidden="true">→</span></a><a class="rvd-textlink" href="#rvd-suivi">Suivre mes dons →</a>
                <?php elseif (!$rvConnecte): ?>
                    <a class="rvd-btn" href="?p=inscription">Créer mon compte client <span aria-hidden="true">→</span></a><a class="rvd-textlink" href="?p=connexion">Déjà membre ? Se connecter →</a>
                <?php else: ?>
                    <p class="rvd-role-note">La déclaration en ligne est réservée aux comptes clients. Vous pouvez toutefois déposer directement en boutique.</p><a class="rvd-textlink" href="?p=magasins">Voir les boutiques →</a>
                <?php endif; ?>
            </article>
        </div>
        <p class="rvd-public-note">Les boutiques et dépôts présentés relèvent du projet pédagogique. Les promotions dépendent des offres en vigueur ; un don ne déclenche pas automatiquement une réduction.</p>
    </section>

    <!-- 7. Le tableau de bord et les formulaires ne sont générés que pour le client. -->
    <?php if ($rvEstClient): ?>
    <!-- 6. Les compteurs reflètent exclusivement les dons du client. -->
    <?php if (!$rvErreurDons): ?>
    <section class="rvd-stats" aria-label="Mes statistiques de dons">
        <article><span class="rvd-stat-icon" aria-hidden="true">01</span><div><strong><?= count($rvDons) ?></strong><span>Mes dons enregistrés</span></div></article>
        <article><span class="rvd-stat-icon" aria-hidden="true">02</span><div><strong><?= $rvDeclares ?></strong><span>Au statut déclaré</span></div></article>
        <article><span class="rvd-stat-icon" aria-hidden="true">03</span><div><strong><?= $rvTransformes ?></strong><span>Dons transformés</span></div></article>
    </section>
    <?php endif; ?>

    <!-- 7. Le parcours du don, sans modifier les règles de traitement. -->
    <section class="rvd-process" aria-label="Comment donner">
        <article><span>01 / DÉCLARER</span><h3>Préparez votre lot.</h3><p>Renseignez son contenu, sa matière et son état.</p></article>
        <article><span>02 / DÉPOSER</span><h3>Rendez-vous en magasin.</h3><p>Présentez votre numéro de don au moment du dépôt.</p></article>
        <article><span>03 / SUIVRE</span><h3>Découvrez la suite.</h3><p>Consultez son statut et les créations de la galerie.</p></article>
    </section>

    <div class="rvd-layout">
        <!-- 8. Formulaire : mêmes noms de champs et même action que le code fourni.
             Les helpers du projet produisent les balises form et le jeton CSRF.
             bouton() est utilisé en fin de formulaire, comme dans la vue initiale. -->
        <section id="rvd-declarer" class="rvd-form-card" aria-labelledby="rvd-form-title">
            <span class="rvd-kicker">UN NOUVEAU DÉPART</span><h2 id="rvd-form-title">Déclarer un don.</h2><p class="rvd-muted">Décrivez les articles que vous souhaitez transmettre.</p>
            <aside class="rvd-note"><strong>Avant de donner</strong><p>Ne déposez que des articles propres et exploitables. Les boutiques et dépôts présentés relèvent du projet pédagogique.</p></aside>
            <?php if ($rvErreurMagasins): ?>
                <p class="rvd-error" role="alert">Les magasins sont momentanément indisponibles. Réessayez plus tard.</p>
            <?php elseif (!$rvMagasinsDon): ?>
                <p class="rvd-note">Aucun magasin actif ne permet actuellement de déclarer un don.</p>
            <?php else: ?>
                <div class="rvd-fields">
                    <?php
                    form('declarer');
                    input('titre', 'Titre du lot');
                    textarea('description', 'Description et état');
                    input('matiere', 'Matière principale');
                    input('quantite', 'Nombre d’articles (1 à 100)', 'number', 1);
                    selecteur('magasin', 'Magasin de dépôt', $rvMagasinsDon);
                    bouton('Déclarer mon don');
                    ?>
                </div>
            <?php endif; ?>
            <a class="rvd-textlink" href="?p=magasins">Découvrir les magasins de dépôt <span aria-hidden="true">→</span></a>
        </section>

        <!-- 9. Suivi : le badge du back-end reste la source du statut affiché. -->
        <section id="rvd-suivi" class="rvd-history" aria-labelledby="rvd-history-title">
            <div class="rvd-heading"><div><span class="rvd-kicker">MON HISTORIQUE</span><h2 id="rvd-history-title">Suivi de mes dons.</h2></div><?php if (!$rvErreurDons): ?><span class="rvd-count"><?= count($rvDons) ?> don(s)</span><?php endif; ?></div>
            <?php if ($rvErreurDons): ?>
                <div class="rvd-error" role="alert">Votre historique est momentanément indisponible.</div>
            <?php elseif (!$rvDons): ?>
                <div class="rvd-empty"><span class="rvd-empty-icon" aria-hidden="true">♡</span><h3>Tout commence par un premier don.</h3><p>Vos dons et leur évolution apparaîtront ici après votre première déclaration.</p><a class="rvd-btn" href="#rvd-declarer">Déclarer un don</a></div>
            <?php else: ?>
                <div class="rvd-don-list">
                <?php foreach ($rvDons as $d): ?>
                    <article class="rvd-don-card">
                        <div class="rvd-don-top"><small>DON #<?= (int) $d['id'] ?></small><div class="rvd-status"><?php badge($d['statut']); ?></div></div>
                        <h3><?= e($d['titre']) ?></h3><p class="rvd-description"><?= nl2br(e($d['description'])) ?></p>
                        <div class="rvd-details"><span><?= (int) $d['quantite'] ?> article(s)</span><?php if (!empty($d['matiere'])): ?><span><?= e($d['matiere']) ?></span><?php endif; ?></div>
                        <div class="rvd-location"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><div><strong><?= e($d['magasin']) ?></strong><p><?= e($d['adresse'].' '.$d['ville']) ?></p></div></div>
                        <?php if (!empty($d['commentaire'])): ?><div class="rvd-note"><strong>Message concernant votre don</strong><p><?= nl2br(e($d['commentaire'])) ?></p></div><?php endif; ?>
                        <?php if ($d['statut'] === 'declare'): ?>
                            <div class="rvd-deposit"><span>Référence à présenter en boutique</span><strong>#<?= (int) $d['id'] ?></strong></div>
                            <div class="rvd-cancel"><?php form('annuler_don', ['id'=>$d['id']]); bouton('Annuler le don', 'secondaire'); ?></div>
                        <?php elseif ($d['statut'] === 'transforme'): ?>
                            <a class="rvd-textlink" href="<?= e(url('galerie')) ?>">Découvrir la galerie <span aria-hidden="true">→</span></a>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <?php endif; // Fin de l’espace réservé au client. ?>

    <!-- 8. Informations communes à tous les visiteurs. -->
    <section class="rvd-public-info" aria-labelledby="rvd-public-title">
        <span class="rvd-kicker">AVANT VOTRE VISITE</span><h2 id="rvd-public-title">Préparer votre don.</h2>
        <div class="rvd-process"><article><span>01 / TRIER</span><h3>Choisissez vos articles.</h3><p>Privilégiez les articles propres et exploitables.</p></article><article><span>02 / DÉPOSER</span><h3>Venez en boutique.</h3><p>Consultez les adresses et les horaires avant votre passage. Aucun compte n’est nécessaire pour le dépôt sur place.</p></article><article><span>03 / VALORISER</span><h3>Une nouvelle chance.</h3><p>Les matières sont examinées avant leur éventuelle transformation par nos designers.</p></article></div>
    </section>
    <!-- 10. Invitation à découvrir la galerie, sans promesse de transformation individuelle. -->
    <section class="rvd-community"><div><span class="rvd-kicker">LES MAINS QUI RÉINVENTENT</span><h2>De la matière à la création.</h2><p>Découvrez comment les designers donnent une nouvelle histoire aux matières récupérées.</p></div><a class="rvd-btn rvd-light" href="?p=galerie">Explorer la galerie <span aria-hidden="true">→</span></a></section>
</div>

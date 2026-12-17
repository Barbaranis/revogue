<?php
/** REVOGUE | Notre histoire – Forêt V1
 * Vue publique chargée par public/index.php.
 * Cette page présente le projet pédagogique et son fonctionnement.
 * Elle ne modifie aucune donnée et ne nécessite aucune requête SQL.
 */

// 1. Les étapes du circuit : le tableau permet de répéter la même carte HTML.
$rvEtapes = [
    ['numero' => '01', 'titre' => 'Collecter.', 'acteur' => 'LE CLIENT', 'texte' => 'Le client déclare les articles dont il ne se sert plus et les dépose dans un magasin. Les matières sont contrôlées avant d’être proposées aux designers.', 'icone' => 'collecte'],
    ['numero' => '02', 'titre' => 'Transformer.', 'acteur' => 'LE DESIGNER', 'texte' => 'Le designer réserve un lot contrôlé, le récupère et réalise une création. Les photographies permettent de raconter la transformation de la matière.', 'icone' => 'transformation'],
    ['numero' => '03', 'titre' => 'Transmettre.', 'acteur' => 'L’ADMINISTRATION', 'texte' => 'L’administration examine et valide la création. Elle peut ensuite être exposée dans la galerie et proposée à la vente.', 'icone' => 'transmission'],
];

// 2. Les engagements expriment les objectifs du projet, pas des résultats mesurés.
$rvValeurs = [
    ['titre' => 'Préserver les matières.', 'texte' => 'Privilégier la réutilisation plutôt que le gaspillage et redonner de la valeur aux articles existants.', 'numero' => '01'],
    ['titre' => 'Libérer la créativité.', 'texte' => 'Mettre en lumière le savoir-faire des designers et la singularité de chaque transformation.', 'numero' => '02'],
    ['titre' => 'Rendre la mode accessible.', 'texte' => 'Encourager une consommation plus réfléchie à travers des pièces de seconde main à prix accessibles.', 'numero' => '03'],
];

// 3. Le routeur protège la déclaration de dons : seuls les clients y accèdent.
// Le visiteur non connecté peut découvrir les magasins ou créer son compte.
$rvRoleHistoire = (int) ($u['role_id'] ?? 0);
$rvDonHistoire = $rvRoleHistoire === 1 ? 'dons' : 'magasins';

// 4. Version de la feuille CSS : le navigateur recharge le fichier après modification.
$rvCssHistoire = __DIR__ . '/../../public/CSS/histoire.css';
$rvVersionHistoire = is_file($rvCssHistoire) ? (int) filemtime($rvCssHistoire) : 1;
?>
<link rel="stylesheet" href="CSS/histoire.css?v=<?= $rvVersionHistoire ?>">
<div class="rv-story" data-version="histoire-foret-v1">
    <!-- 5. Fil d'Ariane : permet de revenir facilement à l'accueil. -->
    <nav class="rvh-crumb" aria-label="Fil d’Ariane"><a href="?p=accueil">Accueil</a><span aria-hidden="true">›</span><span aria-current="page">Notre histoire</span></nav>

    <!-- 6. Bannière éditoriale. Le SVG est décoratif et ne nécessite aucun fichier externe. -->
    <section class="rvh-hero" aria-labelledby="rvh-title">
        <div class="rvh-hero-copy">
            <span class="rvh-kicker">NOTRE HISTOIRE · LA MODE AUTREMENT</span>
            <h1 id="rvh-title">La mode<br>se <em>réinvente.</em></h1>
            <p>Et si la fin d’une histoire devenait le début d’une autre ? Revogue imagine une mode où les matières circulent, les idées prennent forme et chaque pièce mérite une seconde vie.</p>
            <a class="rvh-btn rvh-light" href="#rvh-mission">Découvrir notre démarche <span aria-hidden="true">↓</span></a>
            <div class="rvh-hero-note"><span></span> Seconde main. Créativité. Transmission.</div>
        </div>
        <div class="rvh-hero-art">
            <div class="rvh-art-top"><span>LE CYCLE DE LA MATIÈRE</span><span>REVOGUE / 01</span></div>
            <svg viewBox="0 0 480 380" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
                <rect x="12" y="12" width="456" height="356" rx="16" fill="#e5e9dd"/>
                <circle cx="240" cy="190" r="140" fill="#d5e0d1"/>
                <circle cx="240" cy="190" r="112" fill="none" stroke="#34644d" stroke-width="1.5" stroke-dasharray="5 8"/>
                <path d="M179 83Q240 45 301 83M349 158Q374 228 315 278M165 278Q105 228 131 158" stroke="#34644d" stroke-width="2" stroke-linecap="round" fill="none"/>
                <path d="M291 70L303 83L286 87M330 277L314 279L316 263M120 173L131 157L139 174" fill="none" stroke="#34644d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <g transform="translate(179 124)"><rect width="122" height="132" rx="10" fill="#f7f3e9" stroke="#b9cbb9"/><path d="M23 27L42 15L61 29L80 15L99 27L117 50L99 64L87 52V111H35V52L23 64L5 50Z" fill="#ad654b"/><path d="M42 15Q61 47 80 15" fill="none" stroke="#f3d9bd" stroke-width="3"/><path d="M45 87L78 62M45 96L78 71" stroke="#e9b698" stroke-width="2" stroke-linecap="round"/></g>
                <g transform="translate(63 67)"><rect width="90" height="76" rx="10" fill="#faf8f2" stroke="#c2cfc0"/><path d="M18 45L33 23H63L74 45L45 62Z" fill="#c68c68"/><path d="M18 45L45 32L74 45M45 32V62" fill="none" stroke="#94583e" stroke-width="1.5"/></g>
                <g transform="translate(327 67)"><rect width="90" height="76" rx="10" fill="#faf8f2" stroke="#c2cfc0"/><path d="M24 49L65 19M24 25L65 54" stroke="#34644d" stroke-width="4" stroke-linecap="round"/><circle cx="22" cy="50" r="9" fill="none" stroke="#34644d" stroke-width="3"/><circle cx="22" cy="24" r="9" fill="none" stroke="#34644d" stroke-width="3"/></g>
                <g transform="translate(195 283)"><rect width="90" height="68" rx="10" fill="#faf8f2" stroke="#c2cfc0"/><path d="M25 25H65L70 56H20Z" fill="#34644d"/><path d="M35 26V19Q45 7 55 19V26" stroke="#34644d" stroke-width="3" fill="none"/><path d="M45 36Q56 28 58 38Q55 47 45 49Q32 43 34 37Q37 30 45 36" fill="#dce5d6"/></g>
                <path d="M36 190H78M402 190H444" stroke="#a4b7a5" stroke-width="1.5"/>
            </svg>
            <div class="rvh-art-caption"><span>01 · COLLECTER</span><span>02 · TRANSFORMER</span><span>03 · TRANSMETTRE</span></div>
            <p>Une matière, plusieurs histoires.</p>
        </div>
    </section>

    <!-- 7. La mission : aucun chiffre ou résultat environnemental inventé. -->
    <section class="rvh-mission" id="rvh-mission" aria-labelledby="rvh-mission-title">
        <div><span class="rvh-kicker">01 / NOTRE RAISON D’ÊTRE</span><h2 id="rvh-mission-title">Moins de gaspillage.<br>Plus de possibilités.</h2></div>
        <div><p class="rvh-lead">Nous croyons que la valeur d’un article ne disparaît pas lorsque son premier propriétaire n’en a plus besoin.</p><p>Revogue est un projet pédagogique de seconde main et de valorisation des matières. Il associe les clients, les designers et l’administration autour d’une même démarche : collecter, transformer et transmettre.</p><p>Notre ambition est de réduire le gaspillage, d’encourager la créativité et de rendre la mode circulaire plus accessible.</p><a class="rvh-textlink" href="?p=galerie">Découvrir le travail des designers <span aria-hidden="true">→</span></a></div>
    </section>

    <!-- 8. Les trois engagements de Revogue. -->
    <section class="rvh-values" aria-labelledby="rvh-values-title">
        <div class="rvh-heading"><div><span class="rvh-kicker">02 / CE QUI NOUS ANIME</span><h2 id="rvh-values-title">Des valeurs qui nous rassemblent.</h2></div><p>Une autre façon de penser les vêtements, les objets et leur avenir.</p></div>
        <div class="rvh-grid">
            <?php foreach ($rvValeurs as $rvValeur): ?>
                <article class="rvh-value"><span class="rvh-index"><?= e($rvValeur['numero']) ?> / ENGAGEMENT</span><h3><?= e($rvValeur['titre']) ?></h3><p><?= e($rvValeur['texte']) ?></p></article>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 9. Les trois acteurs et leur rôle dans le parcours des matières. -->
    <section class="rvh-cycle" aria-labelledby="rvh-cycle-title">
        <div class="rvh-heading"><div><span class="rvh-kicker">03 / DE LA MATIÈRE À LA CRÉATION</span><h2 id="rvh-cycle-title">Une nouvelle vie en trois étapes.</h2></div><p>Chaque acteur a un rôle précis dans le cycle Revogue.</p></div>
        <ol class="rvh-grid rvh-steps">
            <?php foreach ($rvEtapes as $rvEtape): ?>
                <li class="rvh-step"><div class="rvh-step-top"><span class="rvh-step-number"><?= e($rvEtape['numero']) ?></span><span class="rvh-step-icon" aria-hidden="true">
                    <?php if ($rvEtape['icone'] === 'collecte'): ?><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 8l9-5 9 5v10l-9 4-9-4zM3 8l9 5 9-5M12 13v9"/></svg>
                    <?php elseif ($rvEtape['icone'] === 'transformation'): ?><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><circle cx="5" cy="5" r="3"/><circle cx="5" cy="19" r="3"/><path d="M7 7l14 14M7 17L21 3M12 12l2-2"/></svg>
                    <?php else: ?><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"><path d="M12 2l8 3v6c0 5-4 9-8 11-4-2-8-6-8-11V5zM8 12l3 3 5-6"/></svg><?php endif; ?>
                </span></div><span class="rvh-kicker"><?= e($rvEtape['acteur']) ?></span><h3><?= e($rvEtape['titre']) ?></h3><p><?= e($rvEtape['texte']) ?></p></li>
            <?php endforeach; ?>
        </ol>
    </section>

    <!-- 10. Présenter clairement le contexte de formation. -->
    <aside class="rvh-project"><span class="rvh-project-mark" aria-hidden="true">R<span>.</span></span><div><span class="rvh-kicker">UN PROJET PÉDAGOGIQUE</span><h2>Imaginer, apprendre, construire.</h2><p>Revogue est développé dans le cadre d’un projet CDA. Le site met en pratique la conception d’une application web, la gestion des rôles et le parcours de la seconde main. Les boutiques et paiements de démonstration illustrent ce fonctionnement.</p></div></aside>

    <!-- 11. Appels à l'action : liens vers les routes existantes, sans nouvelle action PHP. -->
    <section class="rvh-community" aria-labelledby="rvh-community-title"><span class="rvh-kicker">À VOUS D’ÉCRIRE LA SUITE</span><h2 id="rvh-community-title">Les belles histoires<br>ne s’arrêtent pas ici.</h2><p>Découvrez notre collection, explorez les créations ou participez au cycle en donnant une seconde vie à vos articles.</p><div class="rvh-actions"><a class="rvh-btn rvh-light" href="?p=catalogue">Explorer la collection <span aria-hidden="true">→</span></a><a class="rvh-btn rvh-outline" href="?p=<?= e($rvDonHistoire) ?>"><?= $rvRoleHistoire === 1 ? 'Déclarer un don' : 'Découvrir les points de dépôt' ?> <span aria-hidden="true">→</span></a></div></section>
</div>

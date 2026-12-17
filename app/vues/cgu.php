<?php
// REVOGUE — Vue juridique, accessible via le routeur uniquement.
if (!defined('REVOGUE_ENTRY')) { http_response_code(403); exit; }
$articles = [
 ['Objet du site', 'Revogue est un projet pédagogique CDA consacré à la mode circulaire, à la seconde main, aux dons et à la transformation de vêtements. Le catalogue et les parcours d’achat permettent de tester les fonctionnalités du site. Les opérations commerciales sont simulées.'],
 ['Accès et comptes', 'Le catalogue est accessible sans inscription. Certaines fonctionnalités nécessitent un compte client, designer ou administrateur. Les accès professionnels sont réservés aux personnes autorisées. Chaque membre doit protéger ses identifiants.'],
 ['Responsabilités des utilisateurs', 'Les utilisateurs doivent fournir des informations exactes ou des données fictives de test, respecter les autres membres et ne pas tenter de contourner les protections du site. Toute fraude ou perturbation du service est interdite.'],
 ['Dons et créations', 'Les visiteurs peuvent découvrir les modalités de don en magasin. Les clients connectés peuvent déclarer et suivre leurs dons. Les créations des designers sont soumises à validation avant publication. Aucun transfert physique ne doit être organisé sur la seule base de cette démonstration.'],
 ['Contenus et disponibilité', 'Le site peut évoluer pendant la formation et être temporairement indisponible. Les textes, images et créations doivent être utilisés dans le respect des droits de leurs auteurs.'],
 ['Données personnelles', 'Les modalités de traitement des informations sont détaillées dans la politique de confidentialité. Sa consultation ne constitue pas un consentement aux usages facultatifs.'],
 ['Questions et évolution', 'Pour toute question, contactez les responsables du projet ou l’équipe pédagogique. Ces conditions peuvent évoluer avec les fonctionnalités de la démonstration.']
];
$documents = ['cgu'=>'CGU','cgv'=>'CGV','confidentialite'=>'Confidentialité','cookies'=>'Cookies','mentions-legales'=>'Mentions légales','retractation'=>'Retours et rétractation'];
?>
<div class="legal-page">
    <nav class="legal-breadcrumb" aria-label="Fil d’Ariane"><a href="?p=accueil">Accueil</a><span aria-hidden="true">›</span><span aria-current="page">CGU</span></nav>
    <header class="legal-hero">
        <span class="legal-eyebrow">REVOGUE · INFORMATIONS JURIDIQUES</span>
        <svg class="legal-emblem" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M24 7v33M14 40h20M8 15h32M12 15 4 30h16L12 15Zm24 0-8 15h16L36 15Z"/><circle cx="24" cy="7" r="3"/></svg>
        <h1>Conditions générales<br>d’utilisation.</h1>
        <p>Une mode responsable commence par une relation transparente.</p>
        <span class="legal-date">Version pédagogique · 10 décembre 2026</span>
    </header>
    <div class="legal-layout">
        <aside class="legal-sidebar">
            <nav aria-label="Documents juridiques"><h2>Espace juridique</h2>
                <?php foreach ($documents as $route => $titre): ?>
                    <a href="?p=<?= e($route) ?>" <?= $route === 'cgu' ? 'aria-current="page"' : '' ?>><?= e($titre) ?></a>
                <?php endforeach; ?>
            </nav>
            <nav class="legal-toc" aria-label="Sommaire"><h2>Sur cette page</h2>
                <?php foreach ($articles as $i => $article): ?>
                    <a href="#article-<?= $i+1 ?>"><span><?= sprintf('%02d',$i+1) ?>.</span> <?= e($article[0]) ?></a>
                <?php endforeach; ?>
            </nav>
        </aside>
        <article class="legal-document">
            <div class="legal-notice"><strong>Projet pédagogique CDA</strong><p>Document de démonstration. Les informations relatives à l’éditeur et les modalités réelles doivent être validées avant toute publication commerciale.</p></div>
            <?php foreach ($articles as $i => $article): ?>
                <section class="legal-section" id="article-<?= $i+1 ?>">
                    <h2><span><?= sprintf('%02d',$i+1) ?></span><?= e($article[0]) ?></h2>
                    <p><?= e($article[1]) ?></p>
                    <?php if ($i === 5): ?><a href="?p=confidentialite">Consulter la politique de confidentialité →</a><?php endif; ?>
                    <?php if ($i === 6): ?><a href="?p=contact">Contacter l’équipe →</a><?php endif; ?>
                </section>
            <?php endforeach; ?>
        </article>
    </div>
    <div class="legal-end"><span class="legal-eyebrow">LA MODE SE RÉINVENTE</span><h2>Une seconde vie, un nouveau style.</h2><p>Ensemble, donnons du sens à notre façon de consommer.</p><a class="legal-button" href="?p=catalogue">Découvrir la collection →</a></div>
</div>

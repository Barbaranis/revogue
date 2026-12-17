<?php
// REVOGUE — Vue juridique, accessible via le routeur uniquement.
if (!defined('REVOGUE_ENTRY')) { http_response_code(403); exit; }
$articles = [
    ['Éditeur du site', 'Revogue est un projet pédagogique de formation CDA. Identité juridique, adresse, coordonnées, immatriculation et capital social le cas échéant : à compléter avant toute exploitation commerciale.'],
    ['Direction de publication', 'Le responsable de publication doit être identifié avant la mise en ligne publique.'],
    ['Hébergement', 'La démonstration est destinée à un environnement local. Le nom, l’adresse et les coordonnées de l’hébergeur réel devront être renseignés avant publication.'],
    ['Propriété intellectuelle', 'Les textes, visuels, logos et créations restent soumis aux droits de leurs auteurs. Leur réutilisation nécessite les autorisations applicables.'],
    ['Fonctionnement du site', 'Les commandes et paiements sont simulés. Aucun débit ni expédition réelle ne résulte de la démonstration.'],
    ['Données personnelles et cookies', 'Les modalités de traitement et les traceurs sont présentés dans les politiques dédiées. Les informations réelles devront être vérifiées avant publication.'],
    ['Contact', 'Pour toute question, utilisez la page de contact du projet. Les coordonnées professionnelles réelles restent à renseigner.']
];
$documents = ['cgu'=>'CGU','cgv'=>'CGV','confidentialite'=>'Confidentialité','cookies'=>'Cookies','mentions-legales'=>'Mentions légales','retractation'=>'Retours et rétractation'];
?>
<div class="legal-page">
    <nav class="legal-breadcrumb" aria-label="Fil d’Ariane"><a href="?p=accueil">Accueil</a><span aria-hidden="true">›</span><span aria-current="page">Mentions légales</span></nav>
    <header class="legal-hero">
        <span class="legal-eyebrow">REVOGUE · INFORMATIONS JURIDIQUES</span>
        <svg class="legal-emblem" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="11" y="6" width="26" height="36" rx="3"/><path d="M17 16h14M17 23h14M17 30h10"/></svg>
        <h1>Mentions<br>légales.</h1>
        <p>Une identité transparente, une démarche responsable.</p>
        <span class="legal-date">Version pédagogique · 10 décembre 2026</span>
    </header>
    <div class="legal-layout">
        <aside class="legal-sidebar">
            <nav aria-label="Documents juridiques"><h2>Espace juridique</h2>
                <?php foreach ($documents as $route => $titre): ?>
                    <a href="?p=<?= e($route) ?>" <?= $route === 'mentions-legales' ? 'aria-current="page"' : '' ?>><?= e($titre) ?></a>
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
                    <?php if ($i === 6): ?><a href="?p=confidentialite">Politique de confidentialité →</a> · <a href="?p=contact">Contacter Revogue →</a><?php endif; ?>
                </section>
            <?php endforeach; ?>
        </article>
    </div>
    <div class="legal-end"><span class="legal-eyebrow">LA MODE SE RÉINVENTE</span><h2>Une seconde vie, un nouveau style.</h2><p>Ensemble, donnons du sens à notre façon de consommer.</p><a class="legal-button" href="?p=catalogue">Découvrir la collection →</a></div>
</div>

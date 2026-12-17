<?php
// REVOGUE — Vue juridique, accessible via le routeur uniquement.
if (!defined('REVOGUE_ENTRY')) { http_response_code(403); exit; }
$articles = [
    ['Cadre pédagogique', 'Les commandes Revogue sont simulées : aucun paiement réel, retour physique ou remboursement monétaire ne doit être effectué.'],
    ['Droit de rétractation', 'Dans une véritable vente à distance à un consommateur, le délai légal est en principe de 14 jours à compter de la réception du bien, sous réserve des exceptions légales. La seconde main ne constitue pas en elle-même une exception.'],
    ['Exercer son droit', 'Dans une boutique réelle, le consommateur peut notifier sa décision par une déclaration dénuée d’ambiguïté ou utiliser le formulaire type. Les coordonnées du vendeur restent à compléter.'],
    ['Retour des articles', 'En cas de vente réelle, le bien doit en principe être renvoyé dans les 14 jours suivant la notification. Les frais directs de retour peuvent être à la charge du consommateur si celui-ci en a été informé au préalable.'],
    ['Remboursement', 'Le remboursement intervient en principe dans les 14 jours suivant la notification. Pour les biens, le vendeur peut le différer jusqu’à récupération du bien ou réception de la preuve de son expédition, selon le premier événement.'],
    ['Garanties légales', 'Les garanties légales applicables aux ventes réelles, notamment la garantie de conformité, sont distinctes du droit de rétractation et concernent également les biens de seconde main vendus par un professionnel.'],
    ['Contact et assistance', 'Pour une anomalie de la démonstration, contactez l’équipe du projet. Les modalités commerciales et le formulaire de rétractation devront être validés avant publication.']
];
$documents = ['cgu'=>'CGU','cgv'=>'CGV','confidentialite'=>'Confidentialité','cookies'=>'Cookies','mentions-legales'=>'Mentions légales','retractation'=>'Retours et rétractation'];
?>
<div class="legal-page">
    <nav class="legal-breadcrumb" aria-label="Fil d’Ariane"><a href="?p=accueil">Accueil</a><span aria-hidden="true">›</span><span aria-current="page">Retours et rétractation</span></nav>
    <header class="legal-hero">
        <span class="legal-eyebrow">REVOGUE · INFORMATIONS JURIDIQUES</span>
        <svg class="legal-emblem" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="11" y="6" width="26" height="36" rx="3"/><path d="M17 16h14M17 23h14M17 30h10"/></svg>
        <h1>Retours et<br>rétractation.</h1>
        <p>Des conditions claires pour une consommation responsable.</p>
        <span class="legal-date">Version pédagogique · 10 décembre 2026</span>
    </header>
    <div class="legal-layout">
        <aside class="legal-sidebar">
            <nav aria-label="Documents juridiques"><h2>Espace juridique</h2>
                <?php foreach ($documents as $route => $titre): ?>
                    <a href="?p=<?= e($route) ?>" <?= $route === 'retractation' ? 'aria-current="page"' : '' ?>><?= e($titre) ?></a>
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

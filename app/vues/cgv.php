<?php
// REVOGUE — Vue juridique, accessible via le routeur uniquement.
if (!defined('REVOGUE_ENTRY')) { http_response_code(403); exit; }
$articles = [
 ['Nature de la boutique', 'Revogue présente un parcours de vente de seconde main et de créations recyclées à des fins pédagogiques. Les commandes et paiements sont simulés : aucun débit, aucune expédition ni aucun remboursement réel ne sont déclenchés.'],
 ['Articles et disponibilité', 'Les fiches produits présentent les caractéristiques disponibles : prix, taille, couleur, état et lieu de disponibilité. Les articles de seconde main peuvent présenter des traces d’usage. Les données du catalogue et les stocks peuvent être fictifs.'],
 ['Prix et promotions', 'Les prix sont affichés en euros et servent au calcul du panier de démonstration. Les promotions et réductions éventuelles sont appliquées selon les conditions affichées dans le catalogue. Aucun montant ne constitue une demande de paiement réel.'],
 ['Commande et paiement', 'Le client sélectionne ses articles, vérifie son panier et choisit un résultat de paiement simulé. Un résultat accepté simule la confirmation de la commande. Ne saisissez jamais de coordonnées bancaires réelles.'],
 ['Livraison et retrait', 'Le parcours prévoit des scénarios de livraison à domicile, de retrait en magasin ou en point relais. Les délais, frais et disponibilités éventuellement affichés sont indicatifs et pédagogiques. Aucune remise physique ni expédition ne résulte d’une commande de test.'],
 ['Retours et garanties', 'Les retours et remboursements sont uniquement simulés. Avant toute exploitation commerciale, les modalités de rétractation, les garanties légales, les frais de retour et les informations du vendeur devront être précisés conformément aux règles applicables.'],
 ['Réclamations', 'Pour signaler une anomalie ou poser une question sur une commande de test, contactez l’équipe du projet. Avant toute exploitation commerciale, les coordonnées du vendeur et du médiateur compétent devront être renseignées.']
];
$documents = ['cgu'=>'CGU','cgv'=>'CGV','confidentialite'=>'Confidentialité','cookies'=>'Cookies','mentions-legales'=>'Mentions légales','retractation'=>'Retours et rétractation'];
?>
<div class="legal-page">
    <nav class="legal-breadcrumb" aria-label="Fil d’Ariane"><a href="?p=accueil">Accueil</a><span aria-hidden="true">›</span><span aria-current="page">CGV</span></nav>
    <header class="legal-hero">
        <span class="legal-eyebrow">REVOGUE · INFORMATIONS JURIDIQUES</span>
        <svg class="legal-emblem" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M24 7v33M14 40h20M8 15h32M12 15 4 30h16L12 15Zm24 0-8 15h16L36 15Z"/><circle cx="24" cy="7" r="3"/></svg>
        <h1>Conditions générales<br>de vente.</h1>
        <p>Des achats responsables, des conditions transparentes.</p>
        <span class="legal-date">Version pédagogique · 10 décembre 2026</span>
    </header>
    <div class="legal-layout">
        <aside class="legal-sidebar">
            <nav aria-label="Documents juridiques"><h2>Espace juridique</h2>
                <?php foreach ($documents as $route => $titre): ?>
                    <a href="?p=<?= e($route) ?>" <?= $route === 'cgv' ? 'aria-current="page"' : '' ?>><?= e($titre) ?></a>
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
                    <?php if ($i === 5): ?><a href="?p=retractation">Consulter les conditions de retour →</a><?php endif; ?>
                    <?php if ($i === 6): ?><a href="?p=contact">Contacter l’équipe Revogue →</a><?php endif; ?>
                </section>
            <?php endforeach; ?>
        </article>
    </div>
    <div class="legal-end"><span class="legal-eyebrow">LA MODE SE RÉINVENTE</span><h2>Une seconde vie, un nouveau style.</h2><p>Ensemble, donnons du sens à notre façon de consommer.</p><a class="legal-button" href="?p=catalogue">Découvrir la collection →</a></div>
</div>

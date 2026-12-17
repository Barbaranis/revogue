<?php
// REVOGUE — Vue juridique, accessible via le routeur uniquement.
if (!defined('REVOGUE_ENTRY')) { http_response_code(403); exit; }
$articles = [
 ['Responsable du traitement', 'Revogue est un projet pédagogique CDA. L’identité et les coordonnées du responsable du traitement doivent être précisées par l’équipe avant toute mise à disposition publique.'],
 ['Données personnelles collectées', 'Selon les fonctionnalités utilisées, le site peut traiter le nom, l’adresse e-mail, les identifiants de compte, les informations de commande, de livraison, de dons et de contact. Utilisez des données fictives pour les tests et ne communiquez aucune donnée bancaire réelle.'],
 ['Finalités et bases légales', 'Les données servent à gérer les comptes, les commandes simulées, les dons, les créations, les messages et la sécurité. Les bases légales de chaque traitement devront être documentées avant une utilisation réelle, notamment selon la nécessité contractuelle, les obligations légales, les intérêts légitimes ou le consentement lorsque requis.'],
 ['Accès et destinataires', 'Les accès doivent être limités aux personnes habilitées selon leur rôle et leurs missions. Les éventuels prestataires, hébergeurs et transferts hors de l’Espace économique européen devront être identifiés et encadrés avant publication.'],
 ['Conservation des données', 'Les données de test doivent être supprimées lorsqu’elles ne sont plus nécessaires. Les durées précises de conservation, y compris celles des journaux et sauvegardes, restent à définir selon les finalités et obligations applicables.'],
 ['Sécurité des informations', 'Les mots de passe doivent être conservés sous forme hachée et les accès protégés par des contrôles côté serveur. Les mesures effectivement déployées doivent être vérifiées avant la mise en ligne.'],
 ['Cookies et sessions', 'Les sessions peuvent permettre de maintenir la connexion et le panier. Les cookies effectivement utilisés doivent être recensés. Les traceurs non exemptés nécessitent un consentement préalable.'],
 ['Vos droits et réclamations', 'Selon les conditions prévues par le RGPD, vous disposez de droits d’accès, de rectification, d’effacement, de limitation, d’opposition et de portabilité, ainsi que du droit de retirer votre consentement lorsqu’il constitue la base du traitement. Vous pouvez adresser une réclamation à la CNIL. Les coordonnées permettant d’exercer ces droits doivent être renseignées avant publication.']
];
$documents = ['cgu'=>'CGU','cgv'=>'CGV','confidentialite'=>'Confidentialité','cookies'=>'Cookies','mentions-legales'=>'Mentions légales','retractation'=>'Retours et rétractation'];
?>
<div class="legal-page">
    <nav class="legal-breadcrumb" aria-label="Fil d’Ariane"><a href="?p=accueil">Accueil</a><span aria-hidden="true">›</span><span aria-current="page">Confidentialité</span></nav>
    <header class="legal-hero">
        <span class="legal-eyebrow">REVOGUE · INFORMATIONS JURIDIQUES</span>
        <svg class="legal-emblem" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M24 5 40 11v12c0 10-7 16-16 20C15 39 8 33 8 23V11L24 5ZM17 24l5 5 10-11"/></svg>
        <h1>Politique de<br>confidentialité.</h1>
        <p>Vos données méritent autant de soin que notre planète.</p>
        <span class="legal-date">Version pédagogique · 10 décembre 2026</span>
    </header>
    <div class="legal-layout">
        <aside class="legal-sidebar">
            <nav aria-label="Documents juridiques"><h2>Espace juridique</h2>
                <?php foreach ($documents as $route => $titre): ?>
                    <a href="?p=<?= e($route) ?>" <?= $route === 'confidentialite' ? 'aria-current="page"' : '' ?>><?= e($titre) ?></a>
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
                    <?php if ($i === 6): ?><a href="?p=cookies">Consulter la politique de cookies →</a><?php endif; ?>
                    <?php if ($i === 7): ?><a href="?p=contact">Contacter l’équipe Revogue →</a> · <a href="https://www.cnil.fr/" rel="noopener noreferrer">Site de la CNIL →</a><?php endif; ?>
                </section>
            <?php endforeach; ?>
        </article>
    </div>
    <div class="legal-end"><span class="legal-eyebrow">LA MODE SE RÉINVENTE</span><h2>Une seconde vie, un nouveau style.</h2><p>Ensemble, donnons du sens à notre façon de consommer.</p><a class="legal-button" href="?p=catalogue">Découvrir la collection →</a></div>
</div>

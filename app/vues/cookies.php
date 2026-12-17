<?php
// REVOGUE — Vue juridique, accessible via le routeur uniquement.
if (!defined('REVOGUE_ENTRY')) { http_response_code(403); exit; }
$articles = [
    ['Qu’est-ce qu’un cookie ?', 'Un cookie est un petit fichier enregistré par le navigateur. Il peut permettre de reconnaître une session ou de mémoriser des préférences.'],
    ['Cookies nécessaires', 'Revogue peut utiliser un cookie de session PHP pour maintenir la connexion, sécuriser les formulaires et associer les opérations au bon utilisateur. Les cookies strictement nécessaires au service demandé ne nécessitent pas de consentement préalable.'],
    ['Panier et préférences', 'Le panier et les préférences peuvent être associés à une session ou à un compte. Le stockage effectivement utilisé doit être vérifié avant publication.'],
    ['Cookies facultatifs', 'Les traceurs publicitaires et les outils de mesure d’audience non exemptés ne doivent pas être activés avant un consentement libre et éclairé. Le refus doit être aussi simple que l’acceptation.'],
    ['Durée de conservation', 'La durée dépend de chaque cookie. Les noms, finalités, fournisseurs et durées exactes devront être recensés avant la mise en ligne.'],
    ['Gérer vos choix', 'Vous pouvez supprimer ou bloquer les cookies dans les paramètres de votre navigateur. Le blocage des cookies nécessaires peut empêcher la connexion ou le fonctionnement du panier. Si des traceurs facultatifs sont ajoutés, un dispositif de gestion et de retrait du consentement devra être disponible.'],
    ['Contact et confidentialité', 'Pour toute question, contactez l’équipe du projet. Consultez également la politique de confidentialité pour connaître les modalités de traitement des données personnelles.']
];
$documents = ['cgu'=>'CGU','cgv'=>'CGV','confidentialite'=>'Confidentialité','cookies'=>'Cookies','mentions-legales'=>'Mentions légales','retractation'=>'Retours et rétractation'];
?>
<div class="legal-page">
    <nav class="legal-breadcrumb" aria-label="Fil d’Ariane"><a href="?p=accueil">Accueil</a><span aria-hidden="true">›</span><span aria-current="page">Cookies</span></nav>
    <header class="legal-hero">
        <span class="legal-eyebrow">REVOGUE · INFORMATIONS JURIDIQUES</span>
        <svg class="legal-emblem" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M39 23A17 17 0 1 1 24 6c-2 8 3 12 9 11-1 4 2 7 6 6ZM15 19h2m4 12h2m-10-4h2m14 7h2"/></svg>
        <h1>Politique de<br>cookies.</h1>
        <p>Une navigation transparente, des choix respectés.</p>
        <span class="legal-date">Version pédagogique · 10 décembre 2026</span>
    </header>
    <div class="legal-layout">
        <aside class="legal-sidebar">
            <nav aria-label="Documents juridiques"><h2>Espace juridique</h2>
                <?php foreach ($documents as $route => $titre): ?>
                    <a href="?p=<?= e($route) ?>" <?= $route === 'cookies' ? 'aria-current="page"' : '' ?>><?= e($titre) ?></a>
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

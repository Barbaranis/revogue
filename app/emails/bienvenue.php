<?php

declare(strict_types=1);

require_once __DIR__ . '/modele.php';
require_once __DIR__ . '/../services/mail.php';

/**
 * Prépare et envoie un email de bienvenue
 * selon le rôle du nouvel utilisateur.
 */
function email_bienvenue(
    string $nom,
    string $email,
    int $role
): bool {

    switch ($role) {

        // ==========================================
        // CLIENT
        // ==========================================

        case 1:

            $sujet = 'Bienvenue dans l’univers Revogue';

            $etiquette = 'BIENVENUE DANS NOTRE UNIVERS';

            $titre = 'Votre nouvelle histoire commence ici.';

            $corps = <<<'HTML'
<p>
    Bienvenue chez Revogue ! Nous sommes heureux
    de vous accueillir dans notre communauté.
</p>

<p>
    Ensemble, donnons une seconde vie aux vêtements,
    aux matières et aux objets qui nous entourent.
</p>

<div style="background:#f5f2eb;padding:20px;
            border-radius:10px;">

    <h3>Votre aventure commence maintenant</h3>

    <ul>
        <li>Découvrez notre boutique de seconde main.</li>
        <li>Retrouvez les créations de nos designers.</li>
        <li>Donnez une nouvelle vie à vos vêtements.</li>
        <li>Retrouvez vos commandes dans votre espace.</li>
    </ul>

</div>

<p>
    Merci de faire partie de cette nouvelle histoire.
</p>
HTML;

            $bouton = 'Accéder à mon espace';

            $destination = 'index.php?p=connexion';

            break;


        // ==========================================
        // DESIGNER
        // ==========================================

        case 2:

            $sujet = 'Bienvenue dans l’équipe créative Revogue';

            $etiquette = 'BIENVENUE DANS NOTRE EQUIPE CREATIVE';

            $titre = 'Bienvenue parmi nos talents.';

            $corps = <<<'HTML'
<p>
    Nous sommes heureux de vous accueillir
    dans notre équipe créative.
</p>

<p>
    Votre talent contribuera à transformer
    des matières oubliées en créations uniques.
</p>

<div style="background:#f5f2eb;padding:20px;
            border-radius:10px;">

    <h3>Votre mission chez Revogue</h3>

    <ul>
        <li>Consulter les matières disponibles.</li>
        <li>Réserver et récupérer vos lots.</li>
        <li>Créer des articles originaux.</li>
        <li>Documenter vos transformations.</li>
        <li>Soumettre vos créations à validation.</li>
    </ul>

</div>

<p>
    Nous avons hâte de découvrir votre créativité.
    Ensemble, réinventons la mode de demain.
</p>

<p>
    Votre compte professionnel est créé.
    Connectez-vous pour accéder à votre atelier.
</p>
HTML;

            $bouton = 'Accéder à mon atelier';

            $destination = 'index.php?p=designer';

            break;


        // ==========================================
        // ADMINISTRATEUR
        // ==========================================

        case 3:

            $sujet = 'Bienvenue dans l’équipe administrative Revogue';

            $etiquette = 'BIENVENUE DANS NOTRE EQUIPE';

            $titre = 'Ensemble, construisons demain.';

            $corps = <<<'HTML'
<p>
    Bienvenue dans l'équipe administrative Revogue.
</p>

<p>
    Votre rôle est essentiel au bon fonctionnement
    de notre plateforme et à la satisfaction
    de notre communauté.
</p>

<div style="background:#f5f2eb;padding:20px;
            border-radius:10px;">

    <h3>Vos principales responsabilités</h3>

    <ul>
        <li>Accompagner les clients et designers.</li>
        <li>Superviser les dons et les retraits.</li>
        <li>Examiner les créations proposées.</li>
        <li>Assurer le suivi des commandes.</li>
        <li>Respecter les règles de confidentialité.</li>
    </ul>

</div>

<p>
    Merci de contribuer à une organisation
    responsable, professionnelle et engagée.
</p>
HTML;

            $bouton = 'Accéder à mon administration';

            $destination = 'index.php?p=admin';

            break;


        // ==========================================
        // SUPER-ADMINISTRATEUR
        // ==========================================

        case 4:

            $sujet = 'Bienvenue dans la supervision Revogue';

            $etiquette = 'ESPACE DE SUPERVISION';

            $titre = 'Bienvenue au cœur de notre organisation.';

            $corps = <<<'HTML'
<p>
    Bienvenue dans l'espace de supervision Revogue.
</p>

<p>
    Vous disposez de responsabilités étendues
    pour accompagner nos équipes et garantir
    la sécurité de notre organisation.
</p>

<div style="background:#f5f2eb;padding:20px;
            border-radius:10px;">

    <h3>Vos responsabilités</h3>

    <ul>
        <li>Superviser les équipes administratives.</li>
        <li>Gérer les accès et les autorisations.</li>
        <li>Consulter les journaux d'activité.</li>
        <li>Veiller à la sécurité des utilisateurs.</li>
        <li>Garantir la cohérence de la plateforme.</li>
    </ul>

</div>

<p>
    Votre engagement contribue directement
    à la confiance accordée à Revogue.
</p>
HTML;

            $bouton = 'Accéder à la supervision';

            $destination = 'index.php?p=admin';

            break;


        default:

            error_log('[REVOGUE MAIL] Rôle inconnu.');

            return false;
    }


    // Construction de l'email avec le modèle commun.

    $contenu = modele_email(
        $etiquette,
        $titre,
        $nom,
        $corps,
        $bouton,
        $destination
    );


    // Envoi réel via Gmail SMTP.

    return envoyer_email(
        $email,
        $nom,
        $sujet,
        $contenu
    );
}
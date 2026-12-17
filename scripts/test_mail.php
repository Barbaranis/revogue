<?php

declare(strict_types=1);

/**
 * ==========================================================
 * REVOGUE - TEST DE LA MESSAGERIE
 * ==========================================================
 *
 * Aperçu sans envoi :
 * php scripts/test_mail.php --apercu
 *
 * Envoi réel :
 * php scripts/test_mail.php
 */

// Sécurité : exécution uniquement depuis le terminal.
if (PHP_SAPI !== 'cli') {
    exit('Accès interdit.');
}

// Racine du projet.
$racine = dirname(__DIR__);

// Chargement des services.
require_once $racine . '/app/services/mail.php';
require_once $racine . '/app/services/messages_du_jour.php';

// Informations de notre email.
$destinataire = 'revoguecda@gmail.com';

$sujet = 'Revogue - Notre nouvelle histoire commence ici';

// Détection du mode aperçu.
$apercu = in_array('--apercu', $argv, true);

// Recherche du véritable logo Revogue.
$logo = trouver_logo_revogue();

if ($logo === null) {
    exit("[ERREUR] Logo officiel Revogue introuvable.\n");
}

// ==========================================
// 1. PREPARATION DU LOGO
// ==========================================

// Dans Gmail, le logo est intégré directement.
// Dans le navigateur, le logo est encodé en Base64.

if ($apercu) {

    $donneesLogo = file_get_contents($logo);

    if ($donneesLogo === false) {
        exit("[ERREUR] Impossible de lire le logo.\n");
    }

    $sourceLogo = 'data:image/png;base64,'
        . base64_encode($donneesLogo);

} else {

    $sourceLogo = 'cid:logo_revogue';

}

// ==========================================
// 2. CONTENUS DYNAMIQUES
// ==========================================

$pensee = htmlspecialchars(
    pensee_du_jour(),
    ENT_QUOTES,
    'UTF-8'
);

$conseil = htmlspecialchars(
    conseil_ecologique(),
    ENT_QUOTES,
    'UTF-8'
);

// Configuration du site.
$config = require $racine . '/config/mail.php';

$site = htmlspecialchars(
    $config['site_url'] ?? 'http://localhost:8000',
    ENT_QUOTES,
    'UTF-8'
);

$annee = date('Y');

// ==========================================
// 3. MODELE HTML DE L'EMAIL
// ==========================================

$contenu = <<<'HTML'
<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Revogue - Bienvenue</title>

</head>

<body style="
    margin:0;
    padding:0;
    background:#f5f2eb;
    font-family:Arial,sans-serif;
">

<table role="presentation"
       width="100%"
       cellpadding="0"
       cellspacing="0"
       style="background:#f5f2eb;">

<tr>
<td align="center" style="padding:30px 12px;">

<table role="presentation"
       width="100%"
       cellpadding="0"
       cellspacing="0"
       style="
           max-width:600px;
           background:#ffffff;
           border-radius:16px;
           overflow:hidden;
       ">

<!-- ====================================== -->
<!-- EN-TETE AVEC LE VERITABLE LOGO REVOGUE -->
<!-- ====================================== -->

<tr>

<td align="center"
    style="
        background:#f5f2eb;
        padding:35px 20px;
        border-bottom:1px solid #deded2;
    ">

    <img
        src="{{LOGO}}"
        alt="Revogue"
        width="210"
        style="
            display:block;
            width:210px;
            max-width:100%;
            height:auto;
            margin:0 auto;
            border:0;
        "
    >

    <p style="
        color:#315e4d;
        letter-spacing:3px;
        font-size:11px;
        margin:20px 0 0;
    ">

        UNE SECONDE VIE, UN NOUVEAU STYLE

    </p>

</td>

</tr>

<!-- ====================================== -->
<!-- INTRODUCTION -->
<!-- ====================================== -->

<tr>

<td style="
    background:#23372d;
    padding:40px 30px;
    text-align:center;
    color:#ffffff;
">

    <p style="
        color:#d5bc8b;
        font-size:11px;
        letter-spacing:3px;
        margin:0 0 18px;
    ">

        UNE NOUVELLE HISTOIRE

    </p>

    <h1 style="
        font-family:Georgia,serif;
        font-size:36px;
        font-weight:normal;
        line-height:1.2;
        margin:0;
    ">

        Les belles histoires<br>
        commencent ici.

    </h1>

    <p style="
        color:#e7f0eb;
        font-size:15px;
        line-height:1.7;
        margin:20px 0 0;
    ">

        Réinventons ensemble notre façon de consommer.

    </p>

</td>

</tr>

<!-- ====================================== -->
<!-- CONTENU PRINCIPAL -->
<!-- ====================================== -->

<tr>

<td style="
    padding:35px 30px;
    color:#23372d;
    font-size:15px;
    line-height:1.8;
">

    <h2 style="
        font-family:Georgia,serif;
        font-size:27px;
        font-weight:normal;
        margin:0 0 20px;
    ">

        Bienvenue dans notre univers.

    </h2>

    <p>Bonjour,</p>

    <p>

        Chez Revogue, nous croyons que chaque matière,
        chaque vêtement et chaque objet mérite
        une nouvelle histoire.

    </p>

    <p>

        Découvrez une mode plus créative,
        plus responsable et pleine de possibilités.

        Ensemble, transformons les habitudes
        d'aujourd'hui en solutions pour demain.

    </p>

    <!-- BOUTON PRINCIPAL -->

    <table role="presentation"
           width="100%"
           cellpadding="0"
           cellspacing="0">

        <tr>

            <td align="center" style="padding:25px 0;">

                <a href="{{SITE}}"
                   style="
                       display:inline-block;
                       background:#315e4d;
                       color:#ffffff;
                       padding:16px 30px;
                       border-radius:8px;
                       text-decoration:none;
                       font-weight:bold;
                       font-size:14px;
                   ">

                    Découvrir Revogue

                </a>

            </td>

        </tr>

    </table>

    <!-- PENSEE DU JOUR -->

    <table role="presentation"
           width="100%"
           cellpadding="0"
           cellspacing="0"
           style="
               background:#e7f0eb;
               border-radius:12px;
           ">

        <tr>

            <td style="padding:25px;">

                <p style="
                    color:#315e4d;
                    font-size:11px;
                    letter-spacing:2px;
                    margin:0;
                ">

                    UN INSTANT D'INSPIRATION

                </p>

                <h3 style="
                    font-family:Georgia,serif;
                    font-size:24px;
                    font-weight:normal;
                    margin:12px 0;
                ">

                    La pensée du jour

                </h3>

                <p style="
                    font-family:Georgia,serif;
                    font-size:18px;
                    font-style:italic;
                    color:#315e4d;
                    margin:0;
                ">

                    « {{PENSEE}} »

                </p>

            </td>

        </tr>

    </table>

    <!-- CONSEIL ECOLOGIQUE -->

    <table role="presentation"
           width="100%"
           cellpadding="0"
           cellspacing="0"
           style="margin-top:25px;">

        <tr>

            <td style="
                border-left:3px solid #d5bc8b;
                padding:8px 0 8px 20px;
            ">

                <h3 style="
                    font-family:Georgia,serif;
                    font-size:22px;
                    font-weight:normal;
                    margin:0 0 10px;
                ">

                    Une minute pour demain

                </h3>

                <p style="margin:0;">

                    {{CONSEIL}}

                </p>

            </td>

        </tr>

    </table>

    <!-- SIGNATURE -->

    <p style="margin-top:35px;">

        Avec toute notre énergie créative,

    </p>

    <p style="font-weight:bold;color:#315e4d;">

        L'équipe Revogue.

    </p>

</td>

</tr>

<!-- ====================================== -->
<!-- PIED DE PAGE -->
<!-- ====================================== -->

<tr>

<td align="center"
    style="
        background:#23372d;
        color:#ffffff;
        padding:35px 20px;
    ">

    <p style="
        color:#d5bc8b;
        font-family:Georgia,serif;
        font-size:19px;
        line-height:1.6;
        margin:0 0 20px;
    ">

        Achetez moins.<br>
        Choisissez mieux.<br>
        Aimez plus longtemps.

    </p>

    <p style="
        font-size:12px;
        color:#e7f0eb;
    ">

        Une mode circulaire, un avenir à construire.

    </p>

    <p style="font-size:12px;">

        <a href="{{SITE}}"
           style="color:#d5bc8b;text-decoration:none;">

            Notre site

        </a>

        &nbsp; | &nbsp;

        <a href="mailto:revoguecda@gmail.com"
           style="color:#d5bc8b;text-decoration:none;">

            Nous contacter

        </a>

    </p>

    <p style="
        font-size:11px;
        color:#e7f0eb;
        margin-top:25px;
    ">

        © {{ANNEE}} Revogue - Projet CDA

    </p>

</td>

</tr>

</table>

</td>
</tr>

</table>

</body>
</html>
HTML;

// ==========================================
// 4. INSERTION DES CONTENUS DYNAMIQUES
// ==========================================

$contenu = strtr($contenu, [

    '{{LOGO}}' => $sourceLogo,

    '{{PENSEE}}' => $pensee,

    '{{CONSEIL}}' => $conseil,

    '{{SITE}}' => $site,

    '{{ANNEE}}' => $annee

]);

// ==========================================
// 5. MODE APERCU
// ==========================================

if ($apercu) {

    $chemin = $racine . '/public/apercu-mail.html';

    if (file_put_contents($chemin, $contenu) === false) {

        exit("[ERREUR] Impossible de générer l'aperçu.\n");

    }

    echo "[OK] Logo officiel Revogue trouvé.\n";

    echo "[OK] Pensée du jour intégrée.\n";

    echo "[OK] Conseil écologique intégré.\n";

    echo "[OK] Aperçu HTML généré.\n";

    echo "http://localhost:8000/apercu-mail.html\n";

    exit(0);

}

// ==========================================
// 6. ENVOI REEL
// ==========================================

echo "[OK] Logo officiel Revogue trouvé.\n";

echo "[INFO] Envoi de l'email en cours...\n";

$resultat = envoyer_email(

    $destinataire,

    'Équipe Revogue',

    $sujet,

    $contenu

);

// ==========================================
// 7. VERIFICATION DU RESULTAT
// ==========================================

if ($resultat) {

    echo "[OK] Email transmis au serveur SMTP.\n";

    echo "[OK] Vérifiez votre boîte Gmail.\n";

} else {

    echo "[ERREUR] Impossible d'envoyer l'email.\n";

    exit(1);

}
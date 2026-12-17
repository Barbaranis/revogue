<?php

declare(strict_types=1);

require_once __DIR__ . '/../services/messages_du_jour.php';

/**
 * Échappement des données dynamiques des emails.
 */
function mail_e(string $valeur): string
{
    return htmlspecialchars(
        $valeur,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

/**
 * Génère le modèle graphique commun Revogue.
 *
 * Le contenu HTML doit être construit côté serveur.
 */
function modele_email(
    string $etiquette,
    string $titre,
    string $nom,
    string $corps,
    string $bouton,
    string $destination
): string {

    $config = require dirname(__DIR__, 2)
        . '/config/mail.php';

    $site = rtrim(
        $config['site_url'] ?? 'http://localhost:8000',
        '/'
    );

    $lien = $site . '/' . ltrim($destination, '/');

    $html = <<<'HTML'
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <title>Revogue</title>
</head>

<body style="margin:0;padding:0;background:#f5f2eb;
             font-family:Arial,sans-serif;">

<table role="presentation" width="100%"
       cellpadding="0" cellspacing="0">

<tr>
<td align="center" style="padding:25px 12px;">

<table role="presentation" width="100%"
       cellpadding="0" cellspacing="0"
       style="max-width:600px;background:#ffffff;">

<!-- LOGO OFFICIEL -->

<tr>
<td align="center"
    style="background:#f5f2eb;padding:30px;">

    <img src="cid:logo_revogue"
         alt="Revogue"
         width="210"
         style="display:block;width:210px;
                max-width:100%;height:auto;margin:auto;">

    <p style="font-size:11px;letter-spacing:2px;
              color:#315e4d;">

        UNE SECONDE VIE, UN NOUVEAU STYLE

    </p>

</td>
</tr>

<!-- TITRE PRINCIPAL -->

<tr>
<td align="center"
    style="background:#23372d;color:#ffffff;
           padding:40px 25px;">

    <p style="color:#d5bc8b;font-size:11px;
              letter-spacing:2px;">

        {{ETIQUETTE}}

    </p>

    <h1 style="font-family:Georgia,serif;
               font-size:34px;font-weight:normal;
               line-height:1.3;margin:15px 0;">

        {{TITRE}}

    </h1>

</td>
</tr>

<!-- CONTENU PERSONNALISE -->

<tr>
<td style="padding:35px 28px;color:#23372d;
           font-size:15px;line-height:1.8;">

    <p><strong>Bonjour {{NOM}},</strong></p>

    {{CORPS}}

    <!-- BOUTON -->

    <table role="presentation" width="100%"
           cellpadding="0" cellspacing="0">

        <tr>
        <td align="center" style="padding:25px 0;">

            <a href="{{LIEN}}"
               style="display:inline-block;
                      background:#315e4d;color:#ffffff;
                      padding:16px 25px;border-radius:8px;
                      text-decoration:none;font-weight:bold;">

                {{BOUTON}}

            </a>

        </td>
        </tr>

    </table>

    <!-- PENSEE DU JOUR -->

    <table role="presentation" width="100%"
           cellpadding="0" cellspacing="0"
           style="background:#e7f0eb;border-radius:12px;">

        <tr>
        <td style="padding:24px;">

            <p style="font-size:11px;letter-spacing:2px;
                      color:#315e4d;">

                UN INSTANT D'INSPIRATION

            </p>

            <h2 style="font-family:Georgia,serif;
                       font-weight:normal;">

                La pensée du jour

            </h2>

            <p style="font-family:Georgia,serif;
                      font-style:italic;font-size:18px;
                      color:#315e4d;">

                « {{PENSEE}} »

            </p>

        </td>
        </tr>

    </table>

    <!-- CONSEIL ECOLOGIQUE -->

    <table role="presentation" width="100%"
           cellpadding="0" cellspacing="0"
           style="margin-top:25px;">

        <tr>
        <td style="border-left:3px solid #d5bc8b;
                   padding:10px 20px;">

            <h2 style="font-family:Georgia,serif;
                       font-size:22px;font-weight:normal;">

                Une minute pour demain

            </h2>

            <p>{{CONSEIL}}</p>

        </td>
        </tr>

    </table>

    <p style="margin-top:35px;">

        Avec toute notre énergie créative,

    </p>

    <p><strong>L'équipe Revogue.</strong></p>

</td>
</tr>

<!-- FOOTER -->

<tr>
<td align="center"
    style="background:#23372d;color:#ffffff;
           padding:30px 20px;">

    <p style="color:#d5bc8b;font-family:Georgia,serif;
              font-size:19px;line-height:1.6;">

        Achetez moins.<br>
        Choisissez mieux.<br>
        Aimez plus longtemps.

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

    <p style="font-size:11px;color:#e7f0eb;">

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

    return strtr($html, [

        '{{ETIQUETTE}}' => mail_e($etiquette),
        '{{TITRE}}'     => mail_e($titre),
        '{{NOM}}'       => mail_e($nom),
        '{{CORPS}}'     => $corps,
        '{{BOUTON}}'    => mail_e($bouton),
        '{{LIEN}}'      => mail_e($lien),
        '{{SITE}}'      => mail_e($site),
        '{{PENSEE}}'    => mail_e(pensee_du_jour()),
        '{{CONSEIL}}'   => mail_e(conseil_ecologique()),
        '{{ANNEE}}'     => date('Y')

    ]);
}
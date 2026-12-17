<?php

declare(strict_types=1);

require_once __DIR__ . '/modele.php';
require_once __DIR__ . '/../services/mail.php';

/**
 * REVOGUE - EMAIL DE CONFIRMATION DE COMMANDE
 *
 * Génère un email personnalisé avec :
 * - Les articles commandés
 * - Les photos disponibles
 * - Les quantités et les prix
 * - Les réductions
 * - Le mode de réception
 * - La référence de commande
 */


/**
 * Recherche la véritable photo d'un produit.
 */
function photo_email_commande(array $article): ?string
{
    // Une création utilise sa photo après transformation.
    $fichier = !empty($article['creation_id'])
        ? ($article['photo_apres'] ?? '')
        : ($article['image'] ?? '');

    // Vérification du nom du fichier.
    if (!preg_match(
        '/^[a-f0-9]{48}\.(jpg|png|webp)$/D',
        $fichier
    )) {
        return null;
    }

    $chemin = dossier_photos() . '/' . $fichier;

    if (!is_file($chemin) || !is_readable($chemin)) {
        return null;
    }

    if (filesize($chemin) > 5 * 1024 * 1024) {
        return null;
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($chemin);

    if (!in_array($mime, [
        'image/jpeg',
        'image/png',
        'image/webp'
    ], true)) {
        return null;
    }

    return $chemin;
}


/**
 * Envoie la confirmation d'une commande existante.
 */
function email_confirmation_commande(int $commandeId): bool
{
    // ==========================================
    // 1. RECUPERATION DE LA COMMANDE
    // ==========================================

    $commande = q(
        'SELECT c.*, u.nom AS client, u.email
         FROM commandes c
         JOIN utilisateurs u
             ON u.id = c.utilisateur_id
         WHERE c.id = ? AND u.actif = 1',
        [$commandeId]
    )->fetch();

    if (!$commande) {
        return false;
    }


    // ==========================================
    // 2. RECUPERATION DES ARTICLES
    // ==========================================

    $articles = q(
        'SELECT
            l.*,
            p.image,
            p.creation_id,
            cr.photo_apres
         FROM lignes_commande l
         LEFT JOIN produits p
             ON p.id = l.produit_id
         LEFT JOIN creations cr
             ON cr.id = p.creation_id
         WHERE l.commande_id = ?
         ORDER BY l.produit_id',
        [$commandeId]
    )->fetchAll();

    if (!$articles) {
        return false;
    }

    $images = [];
    $lignes = '';


    // ==========================================
    // 3. CONSTRUCTION DES ARTICLES
    // ==========================================

    foreach ($articles as $article) {

        $nom = mail_e($article['nom']);

        $quantite = (int) $article['quantite'];

        $prix = argent(
            (int) $article['prix_centimes']
        );

        $totalArticle = argent(
            (int) $article['prix_centimes'] * $quantite
        );

        $photo = photo_email_commande($article);

        // Limiter le poids total des images intégrées.
        $poidsImages = array_sum(array_map(
            static fn($img) => filesize($img['chemin']),
            $images
        ));

        if (
            $photo !== null
            && $poidsImages + filesize($photo)
                <= 10 * 1024 * 1024
        ) {

            $cid = 'produit_' . (int) $article['produit_id'];

            $images[] = [
                'chemin' => $photo,
                'cid'    => $cid,
                'nom'    => basename($photo)
            ];

            $visuel = '
                <img src="cid:' . $cid . '"
                     alt="' . $nom . '"
                     width="85"
                     style="display:block;width:85px;
                            max-width:100%;height:auto;
                            border-radius:8px;">
            ';

        } else {

            // Remplacement si aucune photo compatible
            // n'est disponible.

            $visuel = '
                <table role="presentation"
                       width="85"
                       cellpadding="0"
                       cellspacing="0">
                    <tr>
                        <td align="center"
                            style="background:#e7f0eb;
                                   height:85px;
                                   color:#315e4d;
                                   font-family:Georgia,serif;
                                   font-size:14px;">
                            revogue.
                        </td>
                    </tr>
                </table>
            ';
        }

        $lignes .= '
            <tr>
                <td width="95"
                    style="padding:15px 8px 15px 0;
                           border-bottom:1px solid #e4e4dc;">
                    ' . $visuel . '
                </td>

                <td style="padding:15px 5px;
                           border-bottom:1px solid #e4e4dc;">

                    <strong>' . $nom . '</strong>

                    <br>

                    <span style="font-size:12px;
                                 color:#68776e;">
                        Quantité : ' . $quantite . '
                    </span>

                    <br>

                    <span style="font-size:12px;">
                        Prix unitaire : ' . $prix . '
                    </span>

                </td>

                <td align="right"
                    style="padding:15px 0;
                           border-bottom:1px solid #e4e4dc;
                           font-weight:bold;
                           color:#315e4d;">
                    ' . $totalArticle . '
                </td>
            </tr>
        ';
    }


    // ==========================================
    // 4. INFORMATIONS DE LA COMMANDE
    // ==========================================

    $numero = (int) $commande['id'];

    $reference = mail_e(
        strtoupper($commande['reference'])
    );

    $date = date(
        'd/m/Y à H:i',
        strtotime($commande['cree_le'])
    );

    $reception = match ($commande['reception']) {

        'domicile' => 'Livraison à domicile',

        'relais' => 'Livraison en point relais',

        'magasin' => 'Retrait en magasin',

        default => 'Mode de réception'
    };

    $destination = nl2br(
        mail_e($commande['destination'])
    );

    $sousTotal = argent(
        (int) $commande['sous_total']
    );

    $reduction = argent(
        (int) $commande['reduction']
    );

    $frais = (int) $commande['frais'] === 0
        ? 'Gratuit'
        : argent((int) $commande['frais']);

    $total = argent(
        (int) $commande['total']
    );


    // ==========================================
    // 5. CONTENU GRAPHIQUE DE L'EMAIL
    // ==========================================

    $corps = <<<HTML

    <p>
        Merci d'avoir choisi Revogue et de participer
        à une mode plus responsable.
    </p>

    <p>
        Votre commande a bien été enregistrée.
        Vos articles entament une nouvelle histoire.
    </p>

    <table role="presentation" width="100%"
           cellpadding="0" cellspacing="0"
           style="background:#e7f0eb;
                  border-radius:10px;">

        <tr>
            <td style="padding:22px;">

                <p style="font-size:11px;
                          letter-spacing:2px;
                          color:#315e4d;">
                    COMMANDE CONFIRMÉE
                </p>

                <h2 style="font-family:Georgia,serif;
                           font-weight:normal;
                           margin:8px 0;">
                    Commande #{$numero}
                </h2>

                <p style="font-size:13px;">
                    Date : {$date}
                </p>

                <p style="font-size:11px;
                          word-break:break-all;">
                    Référence : {$reference}
                </p>

            </td>
        </tr>

    </table>

    <h2 style="font-family:Georgia,serif;
               font-weight:normal;
               margin-top:35px;">
        Votre sélection.
    </h2>

    <table role="presentation" width="100%"
           cellpadding="0" cellspacing="0">

        {$lignes}

    </table>

    <table role="presentation" width="100%"
           cellpadding="6" cellspacing="0"
           style="margin-top:20px;">

        <tr>
            <td>Sous-total</td>
            <td align="right">{$sousTotal}</td>
        </tr>

        <tr>
            <td>Réduction</td>
            <td align="right">- {$reduction}</td>
        </tr>

        <tr>
            <td>Frais de réception</td>
            <td align="right">{$frais}</td>
        </tr>

        <tr>
            <td style="border-top:1px solid #d5bc8b;
                       padding-top:15px;
                       font-weight:bold;">
                Total
            </td>

            <td align="right"
                style="border-top:1px solid #d5bc8b;
                       padding-top:15px;
                       font-size:24px;
                       font-weight:bold;
                       color:#315e4d;">
                {$total}
            </td>
        </tr>

    </table>

    <table role="presentation" width="100%"
           cellpadding="0" cellspacing="0"
           style="background:#f5f2eb;
                  margin-top:25px;">

        <tr>
            <td style="padding:22px;">

                <p style="font-size:11px;
                          letter-spacing:2px;
                          color:#315e4d;">
                    VOTRE MODE DE RÉCEPTION
                </p>

                <h3 style="font-family:Georgia,serif;
                           font-weight:normal;">
                    {$reception}
                </h3>

                <p>{$destination}</p>

                <p style="font-size:12px;
                          color:#68776e;">
                    Consultez votre espace client pour
                    connaître l'avancement de votre commande.
                </p>

            </td>
        </tr>

    </table>

    <p style="background:#e7eefb;
              padding:15px;
              font-size:12px;
              border-radius:8px;">

        <strong>Information importante :</strong>

        Revogue est un projet pédagogique.
        Votre paiement est simulé.
        Aucun montant ne sera débité de votre compte bancaire.

    </p>

    HTML;


    // ==========================================
    // 6. APPLICATION DU MODELE REVOGUE
    // ==========================================

    $html = modele_email(
        'VOTRE COMMANDE EST CONFIRMÉE',
        'Une nouvelle histoire commence.',
        $commande['client'],
        $corps,
        'Suivre ma commande',
        'index.php?p=commandes'
    );


    // ==========================================
    // 7. TRANSMISSION SMTP
    // ==========================================

    return envoyer_email(
        $commande['email'],
        $commande['client'],
        'Revogue - Confirmation de commande #' . $numero,
        $html,
        $images
    );
}

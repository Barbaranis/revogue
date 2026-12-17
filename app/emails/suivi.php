<?php

/**
 * REVOGUE - Emails de suivi des commandes.
 */

require_once __DIR__ . '/modele.php';
require_once __DIR__ . '/../services/mail.php';

/**
 * Informations correspondant à chaque statut.
 */
function informations_suivi(string $statut): array
{
    return match ($statut) {

        'preparation' => [
            'etiquette' => 'VOTRE COMMANDE EN PRÉPARATION',
            'titre' => 'Nous préparons vos articles.',
            'message' => 'Notre équipe prend soin de vos articles avant leur remise.',
            'libelle' => 'En préparation'
        ],

        'expedie' => [
            'etiquette' => 'VOTRE COMMANDE EST EXPÉDIÉE',
            'titre' => 'Votre commande est en route.',
            'message' => 'Votre commande a été expédiée vers la destination choisie.',
            'libelle' => 'Expédiée'
        ],

        'pret' => [
            'etiquette' => 'VOTRE COMMANDE VOUS ATTEND',
            'titre' => 'Vos articles sont prêts !',
            'message' => 'Vous pouvez récupérer votre commande dans le magasin sélectionné.',
            'libelle' => 'Prête au retrait'
        ],

        'livree' => [
            'etiquette' => 'MERCI POUR VOTRE CONFIANCE',
            'titre' => 'Une nouvelle vie commence.',
            'message' => 'Votre commande est terminée. Merci de participer à une mode plus responsable.',
            'libelle' => 'Terminée'
        ],

        default => throw new DomainException(
            'Statut de suivi invalide.'
        )
    };
}

/**
 * Envoi d'un email de suivi.
 */
function email_suivi_commande(
    int $commandeId,
    string $statut
): bool {

    $info = informations_suivi($statut);

    // Récupération de la commande et du client.
    $commande = q(
        'SELECT c.*, u.nom AS client, u.email
         FROM commandes c
         JOIN utilisateurs u
            ON u.id = c.utilisateur_id
         WHERE c.id = ?
         AND u.actif = 1',
        [$commandeId]
    )->fetch();

    if (!$commande) {
        return false;
    }

    // Récupération des articles commandés.
    $articles = q(
        'SELECT *
         FROM lignes_commande
         WHERE commande_id = ?',
        [$commandeId]
    )->fetchAll();

    $mode = match ($commande['reception']) {
        'magasin' => 'Retrait en magasin',
        'relais' => 'Point relais',
        'domicile' => 'Livraison à domicile',
        default => 'Réception'
    };

    $corps = '<p>'
        . mail_e($info['message'])
        . '</p>';

    $corps .= '
        <div style="
            background:#e7f0eb;
            padding:24px;
            border-radius:12px;
            margin:24px 0;
            color:#23372d;
        ">
            <p style="font-size:12px;letter-spacing:2px;">
                STATUT DE VOTRE COMMANDE
            </p>

            <h2 style="margin:10px 0;">'
                . mail_e($info['libelle']) .
            '</h2>

            <p>Commande n°' . $commandeId . '</p>

            <p>Référence : '
                . mail_e($commande['reference']) .
            '</p>
        </div>';

    $corps .= '<h3>Vos articles</h3>';

    foreach ($articles as $article) {

        $totalLigne =
            (int) $article['quantite']
            * (int) $article['prix_centimes'];

        $corps .= '
            <table width="100%" style="
                border-bottom:1px solid #deded2;
                margin-bottom:12px;
            ">
                <tr>
                    <td style="padding:12px 0;">
                        <strong>'
                            . mail_e($article['nom']) .
                        '</strong>
                        <br>
                        Quantité : '
                            . (int) $article['quantite'] .
                    '</td>

                    <td align="right">'
                        . mail_e(argent($totalLigne)) .
                    '</td>
                </tr>
            </table>';
    }

    $corps .= '
        <p style="font-size:20px;color:#23372d;">
            <strong>Total : '
                . mail_e(argent((int) $commande['total'])) .
            '</strong>
        </p>

        <div style="
            background:#f5f2eb;
            padding:20px;
            border-radius:12px;
        ">
            <h3>Votre mode de réception</h3>

            <p><strong>'
                . mail_e($mode) .
            '</strong></p>

            <p>'
                . mail_e($commande['destination']) .
            '</p>
        </div>

        <p style="font-size:12px;color:#777;">
            Projet pédagogique Revogue.
            Paiement simulé, aucun débit bancaire.
        </p>';

    // Utilisation du modèle graphique commun.
    $html = modele_email(
        $info['etiquette'],
        $info['titre'],
        $commande['client'],
        $corps,
        'Suivre ma commande',
        'index.php?p=commandes'
    );

    return envoyer_email(
        $commande['email'],
        $commande['client'],
        'Revogue - Commande #'
            . $commandeId
            . ' : '
            . $info['libelle'],
        $html
    );
}
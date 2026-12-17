<?php

/**
 * ==========================================================
 * REVOGUE - SERVICE DE GESTION DES EMAILS
 * ==========================================================
 *
 * Ce service permet de gérer :
 *
 * - Les confirmations de commande.
 * - Les emails de préparation.
 * - Les emails d'expédition.
 * - Les emails de disponibilité en magasin.
 * - Les emails de fin de commande.
 * - La relance des emails en échec.
 * - La protection contre les envois simultanés.
 * - La vérification du destinataire.
 *
 * Les résultats sont enregistrés dans la table notifications.
 */

require_once __DIR__ . '/../emails/commande.php';
require_once __DIR__ . '/../emails/suivi.php';


/**
 * Envoie une notification associée à une commande.
 *
 * @param int $id Identifiant de la notification.
 * @return bool Résultat de la transmission.
 */
function envoyer_notification_commande(int $id): bool
{
    // ======================================================
    // 1. VERIFICATION DE L'IDENTIFIANT
    // ======================================================

    if ($id < 1) {
        return false;
    }


    // ======================================================
    // 2. VERROUILLAGE DU SERVICE DE MESSAGERIE
    // ======================================================

    // Empêche plusieurs processus d'envoyer simultanément
    // les notifications de commande.

    $verrou = q(
        "SELECT GET_LOCK('revogue_final_mail', 0)"
    )->fetchColumn();

    if ((int) $verrou !== 1) {
        return false;
    }


    try {

        // ==================================================
        // 3. RECUPERATION DE LA NOTIFICATION
        // ==================================================

        $notification = q(
            "SELECT
                n.*,
                u.email AS email_actuel,
                u.actif,
                c.utilisateur_id AS proprietaire,
                c.statut AS statut_commande

             FROM notifications n

             INNER JOIN utilisateurs u
                ON u.id = n.utilisateur_id

             INNER JOIN commandes c
                ON c.id = n.commande_id

             WHERE n.id = ?",

            [$id]

        )->fetch();


        // Notification inexistante.

        if (!$notification) {
            return false;
        }


        // ==================================================
        // 4. PROTECTION CONTRE LES DOUBLONS
        // ==================================================

        // Si la notification est déjà enregistrée comme
        // envoyée, aucun nouvel envoi n'est effectué.

        if ($notification['statut'] === 'envoye') {
            return true;
        }


        // Seuls les emails en attente ou en échec
        // peuvent être transmis.

        if (!in_array(
            $notification['statut'],
            ['en_attente', 'echec'],
            true
        )) {
            return false;
        }


        // ==================================================
        // 5. IDENTIFICATION DE LA COMMANDE
        // ==================================================

        $commandeId = (int) $notification['commande_id'];

        $sujet = (string) $notification['sujet'];


        // ==================================================
        // 6. IDENTIFICATION DU TYPE D'EMAIL
        // ==================================================

        // Confirmation de commande.

        $confirmation = (
            $sujet ===
            'Revogue : confirmation commande #' . $commandeId
        );


        // Liste des statuts de suivi autorisés.

        $statutsAutorises = [
            'preparation',
            'expedie',
            'pret',
            'livree'
        ];

        $statutSuivi = null;


        // Recherche du statut correspondant au sujet
        // enregistré dans la base de données.

        foreach ($statutsAutorises as $statut) {

            $sujetAttendu =
                'Revogue : suivi commande #'
                . $commandeId
                . ' : '
                . $statut;

            if ($sujet === $sujetAttendu) {

                $statutSuivi = $statut;

                break;
            }
        }


        // Refus des notifications inconnues.

        if (!$confirmation && $statutSuivi === null) {

            error_log(
                '[REVOGUE MAIL] Type de notification inconnu #'
                . $id
            );

            return false;
        }


        // ==================================================
        // 7. SECURITE ET PROTECTION DU DESTINATAIRE
        // ==================================================

        $email = (string) $notification['email'];

        $emailActuel =
            (string) $notification['email_actuel'];


        // Vérification du compte utilisateur.

        $compteActif =
            (int) $notification['actif'] === 1;


        // Vérification du propriétaire de la commande.

        $proprietaireValide =
            (int) $notification['proprietaire']
            === (int) $notification['utilisateur_id'];


        // Vérification de l'adresse enregistrée.

        $adresseIdentique = $email === $emailActuel;


        // Vérification du format de l'adresse.

        $adresseValide = filter_var(
            $email,
            FILTER_VALIDATE_EMAIL
        ) !== false;


        // Exclusion des adresses de démonstration.

        $adresseDemonstration = preg_match(
            '/\.(test|example|invalid|localhost)$/i',
            $email
        ) === 1;


        // Aucun email ne doit être transmis si les
        // conditions de sécurité ne sont pas respectées.

        if (
            !$compteActif
            || !$proprietaireValide
            || !$adresseIdentique
            || !$adresseValide
            || $adresseDemonstration
        ) {

            q(
                "UPDATE notifications
                 SET statut = 'local'
                 WHERE id = ?",

                [$id]
            );

            return false;
        }


        // ==================================================
        // 8. VERIFICATION DE L'ACTUALITE DU SUIVI
        // ==================================================

        // Évite de renvoyer un ancien email de préparation
        // alors que la commande est déjà terminée.

        if (
            $statutSuivi !== null
            && $notification['statut_commande'] !== $statutSuivi
        ) {

            q(
                "UPDATE notifications
                 SET statut = 'local'
                 WHERE id = ?",

                [$id]
            );

            return false;
        }


        // ==================================================
        // 9. ENVOI DE L'EMAIL
        // ==================================================

        $emailEnvoye = false;

        try {

            // ----------------------------------------------
            // EMAIL DE CONFIRMATION
            // ----------------------------------------------

            if ($confirmation) {

                $emailEnvoye =
                    email_confirmation_commande(
                        $commandeId
                    );

            } else {

                // ------------------------------------------
                // EMAIL DE SUIVI
                // ------------------------------------------

                $emailEnvoye =
                    email_suivi_commande(
                        $commandeId,
                        $statutSuivi
                    );
            }

        } catch (Throwable $exception) {

            error_log(
                '[REVOGUE MAIL #' . $id . '] '
                . $exception->getMessage()
            );

            $emailEnvoye = false;
        }


        // ==================================================
        // 10. ENREGISTREMENT DU RESULTAT
        // ==================================================

        $nouveauStatut = $emailEnvoye
            ? 'envoye'
            : 'echec';


        q(
            "UPDATE notifications
             SET statut = ?
             WHERE id = ?",

            [
                $nouveauStatut,
                $id
            ]
        );


        // ==================================================
        // 11. RESULTAT DE LA TRANSMISSION
        // ==================================================

        return $emailEnvoye;


    } finally {

        // ==================================================
        // 12. LIBERATION DU VERROU
        // ==================================================

        // Le verrou est libéré même en cas d'erreur.

        q(
            "SELECT RELEASE_LOCK('revogue_final_mail')"
        );
    }
}
<?php

// ==========================================================
// REVOGUE - GESTION DES DONS, RÉSERVATIONS ET RETRAITS
// ==========================================================

function action_don(string $a): void
{
    // ------------------------------------------------------
    // 1. Vérification des autorisations
    // ------------------------------------------------------

    $v = garde(match ($a) {
        'declarer', 'annuler_don' => [1],
        'reserver', 'annuler_reservation' => [2],
        default => [3, 4]
    });

    $uid = (int) $v['id'];


    // ------------------------------------------------------
    // 2. Déclaration d'un don par un client
    // ------------------------------------------------------

    if ($a === 'declarer') {

        $m = entier('magasin');

        verifier(
            (bool) q(
                'SELECT id FROM magasins WHERE id=? AND actif=1',
                [$m]
            )->fetch(),
            'Magasin indisponible.'
        );

        q(
            'INSERT INTO dons
            (client_id, magasin_id, titre, description, quantite, matiere)
            VALUES (?, ?, ?, ?, ?, ?)',
            [
                $uid,
                $m,
                champ('titre'),
                champ('description', 2000),
                entier('quantite', 1, 100),
                champ('matiere', 100)
            ]
        );

        flash(
            'Votre don a été déclaré. Déposez votre lot dans le magasin sélectionné.'
        );

        go('dons');
    }


    // ------------------------------------------------------
    // 3. Récupération du don concerné
    // ------------------------------------------------------

    $id = entier('id');


    // Une transaction garantit la cohérence des opérations.

    transaction(function () use ($a, $id, $uid) {

        // Vérifier que le compte designer est toujours actif.

        if ($a === 'reserver') {

            verifier(
                (bool) q(
                    'SELECT id FROM utilisateurs
                     WHERE id=? AND actif=1 AND role_id=2
                     FOR UPDATE',
                    [$uid]
                )->fetch(),
                'Compte designer indisponible.'
            );
        }


        // Verrouiller le don pour éviter deux réservations
        // simultanées du même lot.

        $d = q(
            'SELECT * FROM dons WHERE id=? FOR UPDATE',
            [$id]
        )->fetch();

        verifier(
            (bool) $d,
            'Don introuvable.'
        );

        $s = $d['statut'];


        // --------------------------------------------------
        // 4. Traitement de l'action demandée
        // --------------------------------------------------

        switch ($a) {


            // ==============================================
            // ANNULATION D'UN DON PAR LE CLIENT
            // ==============================================

            case 'annuler_don':

                verifier(
                    $s === 'declare'
                    && (int) $d['client_id'] === $uid,
                    'Annulation impossible.'
                );

                q(
                    "UPDATE dons
                     SET statut='annule'
                     WHERE id=?",
                    [$id]
                );

                break;


            // ==============================================
            // RÉCEPTION DU DON PAR L'ADMINISTRATION
            // ==============================================

            case 'reception_don':

                verifier(
                    $s === 'declare',
                    'Ce don a déjà été traité.'
                );

                verifier(
                    in_array(
                        post('decision'),
                        ['accepter', 'refuser'],
                        true
                    ),
                    'Décision invalide.'
                );

                $ok = post('decision') === 'accepter';

                // Un motif est obligatoire en cas de refus.

                $note = $ok
                    ? null
                    : champ('commentaire', 500);

                q(
                    'UPDATE dons
                     SET statut=?,
                         reception_le=NOW(),
                         commentaire=?
                     WHERE id=?',
                    [
                        $ok ? 'disponible' : 'refuse',
                        $note,
                        $id
                    ]
                );

                // Informer le client.

                if ($d['client_id'] !== null) {
                    notification(
                        (int) $d['client_id'],
                        'Votre don #' . $id,
                        $ok
                            ? 'Merci ! Votre lot a été reçu et validé.'
                            : 'Don refusé : ' . $note
                    );
                }

                audit('Réception du don #' . $id);

                break;


            // ==============================================
            // RÉSERVATION D'UN LOT PAR LE DESIGNER
            // ==============================================

            case 'reserver':

                verifier(
                    $s === 'disponible',
                    'Ce lot n’est plus disponible.'
                );


                // Générer une référence aléatoire sécurisée
                // composée de 16 caractères hexadécimaux.

                $reference = strtoupper(
                    bin2hex(random_bytes(8))
                );


                // Enregistrer la réservation.

                q(
                    "UPDATE dons
                     SET statut='reserve',
                         designer_id=?,
                         reference_retrait=?,
                         reservation_le=NOW()
                     WHERE id=?",
                    [
                        $uid,
                        $reference,
                        $id
                    ]
                );


                // Récupérer les coordonnées du magasin.

                $magasin = q(
                    'SELECT nom,
                            adresse,
                            ville,
                            code_postal,
                            horaires,
                            telephone
                     FROM magasins
                     WHERE id=?',
                    [$d['magasin_id']]
                )->fetch();


                // Construire la confirmation de réservation.

                $message = "Bonjour,\n\n";

                $message .= "Votre réservation Revogue est confirmée.\n\n";

                $message .= "Numéro du don : #" . $id . "\n";

                $message .= "Lot : "
                    . $d['titre'] . "\n";

                $message .= "Matière : "
                    . $d['matiere'] . "\n";

                $message .= "Quantité : "
                    . $d['quantite'] . " article(s)\n\n";

                $message .= "RÉFÉRENCE DE RETRAIT\n";

                $message .= $reference . "\n\n";


                // Ajouter les informations du magasin.

                if ($magasin) {

                    $message .= "MAGASIN DE RETRAIT\n";

                    $message .= $magasin['nom'] . "\n";

                    $message .= $magasin['adresse'] . "\n";

                    $message .= $magasin['code_postal']
                        . " "
                        . $magasin['ville']
                        . "\n\n";

                    $message .= "Horaires : "
                        . $magasin['horaires']
                        . "\n";

                    $message .= "Téléphone : "
                        . $magasin['telephone']
                        . "\n\n";
                }


                $message .= "Présentez cette référence au personnel "
                    . "lors de votre passage en magasin.\n\n";

                $message .= "Vous pouvez également retrouver votre "
                    . "référence dans votre espace Designer, "
                    . "rubrique Mes retraits.\n\n";

                $message .= "À bientôt,\n";

                $message .= "L'équipe Revogue.";


                // Enregistrer la notification de confirmation.

                notification(
                    $uid,
                    'Réservation confirmée - Revogue',
                    $message
                );


                // Conserver une trace de la réservation.
                // La référence secrète n'est pas journalisée.

                audit(
                    'Réservation du don #' . $id
                );

                break;


            // ==============================================
            // ANNULATION PAR LE DESIGNER
            // ==============================================

            case 'annuler_reservation':

                verifier(
                    $s === 'reserve'
                    && (int) $d['designer_id'] === $uid,
                    'Réservation non annulable.'
                );


                // Le lot redevient disponible.
                // L'ancienne référence devient inutilisable.

                q(
                    "UPDATE dons
                     SET statut='disponible',
                         designer_id=NULL,
                         reference_retrait=NULL,
                         reservation_le=NULL
                     WHERE id=?",
                    [$id]
                );


                notification(
                    $uid,
                    'Réservation annulée - Revogue',
                    'Votre réservation du lot « '
                    . $d['titre']
                    . ' » a été annulée.'
                );

                audit(
                    'Annulation de la réservation du don #' . $id
                );

                break;


            // ==============================================
            // LIBÉRATION PAR L'ADMINISTRATION
            // ==============================================

            case 'liberer_reservation':

                verifier(
                    $s === 'reserve'
                    && !empty($d['designer_id']),
                    'Réservation non annulable.'
                );


                // Conserver l'identifiant avant modification.

                $designerId = (int) $d['designer_id'];


                q(
                    "UPDATE dons
                     SET statut='disponible',
                         designer_id=NULL,
                         reference_retrait=NULL,
                         reservation_le=NULL
                     WHERE id=?",
                    [$id]
                );


                notification(
                    $designerId,
                    'Réservation annulée - Revogue',
                    'Le magasin a libéré votre réservation du lot « '
                    . $d['titre']
                    . ' ».'
                );


                audit(
                    'Libération de la réservation #' . $id
                );

                break;


            // ==============================================
            // CONFIRMATION DU RETRAIT PHYSIQUE
            // ==============================================

            case 'retrait_don':


                // Récupérer la référence saisie par l'admin.

                $reference = strtoupper(
                    trim(post('reference'))
                );


                // Vérifier que la réservation est active.

                verifier(
                    $s === 'reserve'
                    && !empty($d['designer_id'])
                    && !empty($d['reference_retrait']),
                    'Aucune réservation active pour ce lot.'
                );


                // Vérifier le format de la référence.

                verifier(
                    preg_match(
                        '/^[A-F0-9]{16}$/D',
                        $reference
                    ) === 1,
                    'La référence doit contenir 16 caractères hexadécimaux.'
                );


                // Comparaison sécurisée avec la référence
                // enregistrée dans la base de données.

                verifier(
                    hash_equals(
                        (string) $d['reference_retrait'],
                        $reference
                    ),
                    'Référence incorrecte. Vérifiez le bon de retrait.'
                );


                // Confirmer la remise physique du lot.

                q(
                    "UPDATE dons
                     SET statut='recupere',
                         retrait_le=NOW()
                     WHERE id=?",
                    [$id]
                );


                // Informer le designer.

                notification(
                    (int) $d['designer_id'],
                    'Retrait confirmé - Revogue',
                    'Votre retrait du lot « '
                    . $d['titre']
                    . ' » a été confirmé. '
                    . 'Vous pouvez maintenant commencer votre création '
                    . 'depuis votre atelier.'
                );


                // Journaliser la remise physique.

                audit(
                    'Remise physique du don #' . $id
                );

                break;


            // ==============================================
            // ACTION NON RECONNUE
            // ==============================================

            default:

                erreur('Action inconnue.');
        }

    });


    // ------------------------------------------------------
    // 5. Messages de confirmation personnalisés
    // ------------------------------------------------------

    $message = match ($a) {

        'annuler_don' =>
            'Votre don a été annulé.',

        'reception_don' =>
            'Le traitement du don a été enregistré.',

        'reserver' =>
            'Réservation confirmée ! Retrouvez votre référence dans Mes retraits.',

        'annuler_reservation' =>
            'Votre réservation a été annulée.',

        'liberer_reservation' =>
            'La réservation a été libérée.',

        'retrait_don' =>
            'Retrait confirmé ! Le lot est maintenant dans l’atelier du designer.',

        default =>
            'Don mis à jour.'
    };

    flash($message);


    // ------------------------------------------------------
    // 6. Redirection selon l'action effectuée
    // ------------------------------------------------------

    $destination = match ($a) {

        'annuler_don' => 'dons',

        'reserver',
        'annuler_reservation' => 'designer',

        default => 'admin'
    };

    go($destination);
}
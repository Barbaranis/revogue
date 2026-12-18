<?php

/**
 * ==========================================================
 * REVOGUE - GESTION DE L'ADMINISTRATION
 * ==========================================================
 *
 * Gestion des produits, créations, commandes,
 * utilisateurs, catégories, magasins, points relais,
 * promotions et messages.
 *
 * Envoi automatique des emails de suivi des commandes.
 */

require_once __DIR__ . '/../services/file_emails.php';


function action_admin(string $a): void
{
    global $pdo;

    // Accès réservé aux administrateurs
    // et aux super-administrateurs.

    $v = garde([3, 4]);

    $nouvellePhoto = null;
    $anciennePhoto = null;
    $notificationId = null;


    try {

        transaction(function () use (
            $a,
            $v,
            $pdo,
            &$nouvellePhoto,
            &$anciennePhoto,
            &$notificationId
        ) {

            switch ($a) {


                case 'supprimer_creation':

                    $id = entier('id');

                    // Vérification de l'existence de la création.
                    $creation = q(
                        'SELECT * FROM creations
                         WHERE id = ? FOR UPDATE',
                        [$id]
                    )->fetch();

                    verifier(
                        (bool) $creation,
                        'Création introuvable.'
                    );

                    verifier(
                        $creation['statut'] !== 'brouillon',
                        'Ce brouillon est privé.'
                    );

                    // Recherche du produit associé.
                    $produit = q(
                        'SELECT * FROM produits
                         WHERE creation_id = ? FOR UPDATE',
                        [$id]
                    )->fetch();

                    if ($produit) {

                        $produitId = (int) $produit['id'];

                        // Retrait du produit des paniers.
                        q(
                            'DELETE FROM lignes_panier
                             WHERE produit_id = ?',
                            [$produitId]
                        );

                        // Vérification de l'historique des commandes.
                        $commande = q(
                            'SELECT 1 FROM lignes_commande
                             WHERE produit_id = ? LIMIT 1 FOR UPDATE',
                            [$produitId]
                        )->fetch();

                        if ($commande) {

                            // Conservation du produit pour les
                            // anciennes commandes, mais retrait de la vente.
                            q(
                                'UPDATE produits SET
                                    actif = 0,
                                    stock = 0,
                                    creation_id = NULL,
                                    image = COALESCE(NULLIF(image, \'\'), ?)
                                 WHERE id = ?',
                                [
                                    $creation['photo_apres'],
                                    $produitId
                                ]
                            );

                        } else {

                            // Suppression définitive du produit
                            // si aucune commande ne lui est associée.
                            q(
                                'DELETE FROM produits WHERE id = ?',
                                [$produitId]
                            );
                        }
                    }

                    // Suppression définitive de la création.
                    q(
                        'DELETE FROM creations WHERE id = ?',
                        [$id]
                    );

                    // Enregistrement dans le journal.
                    audit('Suppression création #' . $id);

                    break;
                // ==========================================
                // 1. PUBLICATION D'UNE CREATION
                // ==========================================

                case 'publier':

                    $id = entier('id');

                    $c = q(
                        'SELECT * FROM creations
                         WHERE id = ? FOR UPDATE',
                        [$id]
                    )->fetch();

                    verifier(
                        $c && $c['statut'] === 'validee',
                        'Création non validée.'
                    );

                    verifier(
                        !q(
                            'SELECT id FROM produits
                             WHERE creation_id = ?',
                            [$id]
                        )->fetch(),
                        'Création déjà commercialisée.'
                    );

                    q(
                        'INSERT INTO produits
                        (
                            categorie_id,
                            creation_id,
                            nom,
                            description,
                            prix_centimes,
                            stock,
                            etat
                        )
                        VALUES (?, ?, ?, ?, ?, 1, ?)',
                        [
                            entier('categorie'),
                            $id,
                            $c['nom'],
                            $c['description'],
                            prix(post('prix')),
                            'Création unique'
                        ]
                    );

                    audit('Publication création #' . $id);

                    break;


                // ==========================================
                // 2. GESTION DES PRODUITS
                // ==========================================

                case 'produit':

                    $id = entier('id', 0);
                    $p = $id
                        ? q('SELECT * FROM produits WHERE id = ? FOR UPDATE', [$id])->fetch()
                        : null;

                    verifier(!$id || (bool) $p, 'Produit introuvable.');

                    // Toutes les pièces peuvent être réapprovisionnées.
                    // La quantité doit correspondre au stock réel.
                    $stock = entier('stock', 0, 10000);
                    $actif = post('actif') === '1' ? 1 : 0;

                    $categorie = entier('categorie');
                    verifier(
                        (bool) q('SELECT id FROM categories WHERE id = ?', [$categorie])->fetch(),
                        'Catégorie introuvable.'
                    );
                    $nom = champ('nom');
                    $description = champ('description', 2000);
                    $prix = prix(post('prix'));
                    $etat = champ('etat', 60);

                    // En l'absence de nouvelle photo, conserver l'ancienne.
                    $nouvellePhoto = photo_upload('photo_produit');
                    $anciennePhoto = $nouvellePhoto ? ($p['image'] ?? null) : null;

                    $values = [
                        $categorie,
                        $nom,
                        $description,
                        $prix,
                        $stock,
                        $etat,
                        $actif,
                        $nouvellePhoto ?? ($p['image'] ?? null)
                    ];

                    if ($id) {
                        q(
                            'UPDATE produits SET
                                categorie_id = ?, nom = ?, description = ?,
                                prix_centimes = ?, stock = ?, etat = ?,
                                actif = ?, image = ?
                             WHERE id = ?',
                            [...$values, $id]
                        );
                        audit('Modification produit #' . $id);
                    } else {
                        q(
                            'INSERT INTO produits
                             (categorie_id, nom, description, prix_centimes,
                              stock, etat, actif, image)
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                            $values
                        );
                        audit('Ajout produit #' . $pdo->lastInsertId());
                    }

                    break;


                // Retrait réversible du catalogue.
                // Le produit reste référencé dans les anciennes commandes.
                case 'supprimer_produit':

                    $id = entier('id');
                    $p = q('SELECT id FROM produits WHERE id = ? FOR UPDATE', [$id])->fetch();
                    verifier((bool) $p, 'Produit introuvable.');

                    q('UPDATE produits SET actif = 0 WHERE id = ?', [$id]);
                    q('DELETE FROM lignes_panier WHERE produit_id = ?', [$id]);
                    audit('Retrait produit #' . $id);

                    break;


                // ==========================================
                // 3. SUIVI DES COMMANDES
                // ==========================================

                case 'commande_statut':

                    $id = entier('id');

                    // Verrouillage de la commande pendant
                    // sa modification.

                    $c = q(
                        'SELECT * FROM commandes
                         WHERE id = ? FOR UPDATE',
                        [$id]
                    )->fetch();

                    // Détermination du prochain statut.

                    $next = $c
                        ? suite_commande($c)
                        : null;

                    verifier(
                        $next !== null
                        && $next === post('statut'),
                        'Transition interdite.'
                    );


                    // Mise à jour du statut.

                    q(
                        'UPDATE commandes
                         SET statut = ?
                         WHERE id = ?',
                        [$next, $id]
                    );


                    // Enregistrement dans le journal.

                    audit(
                        'Commande #' . $id . ' : ' . $next
                    );


                    // ======================================
                    // CREATION DE LA NOTIFICATION EMAIL
                    // ======================================

                    // Les commandes des comptes supprimés
                    // restent modifiables, mais aucun email
                    // ne leur est envoyé.

                    if (!empty($c['utilisateur_id'])) {

                        $client = q(
                            'SELECT id, nom, email
                             FROM utilisateurs
                             WHERE id = ?
                             AND actif = 1',
                            [$c['utilisateur_id']]
                        )->fetch();


                        if ($client) {

                            // Informations personnalisées
                            // selon le nouveau statut.

                            $info = informations_suivi($next);

                            $sujet =
                                'Revogue : suivi commande #'
                                . $id
                                . ' : '
                                . $next;

                            $contenu =
                                'Commande #'
                                . $id
                                . ' : '
                                . $info['libelle']
                                . '. '
                                . $info['message'];


                            // Création de la notification
                            // dans la même transaction SQL.

                            q(
                                "INSERT INTO notifications
                                (
                                    utilisateur_id,
                                    commande_id,
                                    email,
                                    sujet,
                                    contenu,
                                    statut
                                )
                                VALUES
                                (?, ?, ?, ?, ?, 'en_attente')",
                                [
                                    $client['id'],
                                    $id,
                                    $client['email'],
                                    $sujet,
                                    $contenu
                                ]
                            );


                            // Récupération de l'identifiant
                            // pour l'envoi après validation.

                            $notificationId =
                                (int) $pdo->lastInsertId();
                        }
                    }

                    break;


                // ==========================================
                // 4. ACTIVATION DES UTILISATEURS
                // ==========================================

                case 'compte_etat':

                    $id = entier('id');

                    $c = q(
                        'SELECT * FROM utilisateurs
                         WHERE id = ? FOR UPDATE',
                        [$id]
                    )->fetch();


                    // Respect de la hiérarchie des rôles.

                    verifier(
                        $c
                        && (int) $c['role_id']
                            < (int) $v['role_id'],
                        'Compte non modifiable.'
                    );


                    // Protection des designers ayant
                    // des lots encore actifs.

                    if ($c['actif']) {

                        verifier(
                            !q(
                                "SELECT id FROM dons
                                 WHERE designer_id = ?
                                 AND statut IN
                                 ('reserve', 'recupere')",
                                [$id]
                            )->fetch(),
                            'Ce designer possède des lots actifs.'
                        );
                    }


                    q(
                        'UPDATE utilisateurs
                         SET actif = 1 - actif
                         WHERE id = ?',
                        [$id]
                    );

                    audit('Activation compte #' . $id);

                    break;


                // ==========================================
                // 5. CREATION DES CATEGORIES
                // ==========================================

                case 'categorie':

                    q(
                        'INSERT INTO categories (nom)
                         VALUES (?)',
                        [champ('nom', 100)]
                    );

                    audit('Ajout catégorie');

                    break;


                // ==========================================
                // 6. GESTION DES MAGASINS
                // ==========================================

                case 'magasin':

                    q(
                        'INSERT INTO magasins
                        (
                            nom,
                            adresse,
                            ville,
                            code_postal,
                            horaires,
                            telephone
                        )
                        VALUES (?, ?, ?, ?, ?, ?)',
                        [
                            champ('nom'),
                            champ('adresse', 255),
                            champ('ville', 100),
                            champ('code_postal', 10),
                            champ('horaires', 150),
                            champ('telephone', 30)
                        ]
                    );

                    audit('Ajout magasin');

                    break;


                // ==========================================
                // 7. GESTION DES POINTS RELAIS
                // ==========================================

                case 'relais':

                    q(
                        'INSERT INTO relais
                        (nom, adresse)
                        VALUES (?, ?)',
                        [
                            champ('nom'),
                            champ('adresse', 255)
                        ]
                    );

                    audit('Ajout relais');

                    break;


                // ==========================================
                // 8. GESTION DES PROMOTIONS
                // ==========================================

                case 'promotion':

                    $debut = champ('debut', 10);

                    $fin = champ('fin', 10);


                    // Vérification du format des dates.

                    foreach ([$debut, $fin] as $date) {

                        $d = DateTimeImmutable::createFromFormat(
                            '!Y-m-d',
                            $date
                        );

                        verifier(
                            $d
                            && $d->format('Y-m-d') === $date,
                            'Date invalide.'
                        );
                    }


                    // La date de fin ne doit pas être
                    // antérieure à la date de début.

                    verifier(
                        $debut <= $fin,
                        'Dates invalides.'
                    );


                    q(
                        'INSERT INTO promotions
                        (
                            code,
                            pourcentage,
                            debut,
                            fin
                        )
                        VALUES (?, ?, ?, ?)',
                        [
                            strtoupper(champ('code', 30)),
                            entier('pourcentage', 1, 80),
                            $debut,
                            $fin
                        ]
                    );

                    audit('Ajout promotion');

                    break;


                // ==========================================
                // 9. GESTION DES MESSAGES
                // ==========================================

                case 'message_traite':

                    q(
                        'UPDATE messages
                         SET traite = 1
                         WHERE id = ?',
                        [entier('id')]
                    );

                    audit('Message traité');

                    break;


                // ==========================================
                // 10. ACTION INCONNUE
                // ==========================================

                default:

                    erreur('Action inconnue.');
            }

        });


    } catch (Throwable $x) {

        // En cas d'échec de la transaction,
        // suppression de la nouvelle photo.

        if ($nouvellePhoto) {

            @unlink(
                dossier_photos()
                . '/'
                . $nouvellePhoto
            );
        }

        throw $x;
    }


    // ======================================================
    // 11. NETTOYAGE DES ANCIENNES PHOTOS
    // ======================================================

    if (
        $anciennePhoto
        && preg_match(
            '/^[a-f0-9]{48}\.(jpg|png|webp)$/D',
            $anciennePhoto
        )
    ) {

        // Ne pas effacer une photo encore utilisée ailleurs.
        try {
            $photoUtilisee = q(
                'SELECT id FROM produits WHERE image = ? LIMIT 1',
                [$anciennePhoto]
            )->fetch() || q(
                'SELECT id FROM creations WHERE photo_avant = ? OR photo_apres = ? LIMIT 1',
                [$anciennePhoto, $anciennePhoto]
            )->fetch();

            if (!$photoUtilisee) {
                @unlink(dossier_photos() . '/' . $anciennePhoto);
            }
        } catch (Throwable $x) {
            // La transaction est déjà validée : garder la photo en cas de doute.
            error_log('[REVOGUE PHOTO] ' . $x->getMessage());
        }
    }


    // ======================================================
    // 12. ENVOI AUTOMATIQUE DE L'EMAIL DE SUIVI
    // ======================================================

    // L'envoi intervient uniquement après la validation
    // définitive de la transaction SQL.
    //
    // Une panne SMTP ne doit pas annuler la modification
    // du statut de la commande.

    if ($notificationId !== null) {

        $emailEnvoye = false;

        try {

            $emailEnvoye =
                envoyer_notification_commande(
                    $notificationId
                );

        } catch (Throwable $x) {

            error_log(
                '[REVOGUE SUIVI] '
                . $x->getMessage()
            );
        }


        if ($emailEnvoye) {

            flash(
                'Statut modifié avec succès. '
                . 'Email de suivi transmis.'
            );

        } else {

            flash(
                'Statut modifié avec succès. '
                . 'Email de suivi non transmis.'
            );
        }

    } else {

        flash('Modification enregistrée.');
    }


    // ======================================================
    // 13. REDIRECTION
    // ======================================================

    go('admin');
}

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
                        ? q(
                            'SELECT * FROM produits
                             WHERE id = ? FOR UPDATE',
                            [$id]
                        )->fetch()
                        : null;

                    verifier(
                        !$id || (bool) $p,
                        'Produit introuvable.'
                    );

                    $n = entier('stock', 0, 10000);

                    $actif = post('actif') === '1'
                        ? 1
                        : 0;


                    // Une création unique ne peut pas
                    // être reproduite artificiellement.

                    if ($p && $p['creation_id']) {

                        verifier(
                            $n <= (int) $p['stock'],
                            'Impossible de recréer le stock
                             d’une pièce unique.'
                        );

                        q(
                            'UPDATE produits
                             SET prix_centimes = ?,
                                 stock = ?,
                                 actif = ?
                             WHERE id = ?',
                            [
                                prix(post('prix')),
                                $n,
                                $actif,
                                $id
                            ]
                        );

                    } else {

                        $nouvellePhoto =
                            photo_upload('photo_produit');

                        $anciennePhoto = $nouvellePhoto
                            ? ($p['image'] ?? null)
                            : null;

                        $values = [
                            entier('categorie'),
                            champ('nom'),
                            champ('description', 2000),
                            prix(post('prix')),
                            $n,
                            champ('etat', 60),
                            $actif,
                            $nouvellePhoto
                                ?? ($p['image'] ?? null)
                        ];


                        // Modification d'un produit.

                        if ($id) {

                            q(
                                'UPDATE produits SET
                                    categorie_id = ?,
                                    nom = ?,
                                    description = ?,
                                    prix_centimes = ?,
                                    stock = ?,
                                    etat = ?,
                                    actif = ?,
                                    image = ?
                                 WHERE id = ?',
                                [...$values, $id]
                            );

                        } else {

                            // Création d'un produit.

                            q(
                                'INSERT INTO produits
                                (
                                    categorie_id,
                                    nom,
                                    description,
                                    prix_centimes,
                                    stock,
                                    etat,
                                    actif,
                                    image
                                )
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                                $values
                            );
                        }
                    }

                    audit('Gestion produit #' . $id);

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

        @unlink(
            dossier_photos()
            . '/'
            . $anciennePhoto
        );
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
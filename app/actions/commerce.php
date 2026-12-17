<?php

/*
 * ============================================================
 * REVOGUE - GESTION DU PANIER ET DES COMMANDES
 * ============================================================
 *
 * Ce fichier permet de gérer :
 *
 * 01. Le contrôle des droits du client
 * 02. L'ajout et la modification du panier
 * 03. La vérification de la commande
 * 04. Le contrôle des produits et des stocks
 * 05. Le calcul du montant de la commande
 * 06. Le choix du mode de réception
 * 07. Les codes promotionnels
 * 08. La simulation du paiement
 * 09. L'enregistrement de la commande
 * 10. La mise à jour des stocks
 * 11. Les notifications et les emails
 * 12. La consultation du panier
 *
 * IMPORTANT :
 * Les prix et les stocks sont vérifiés côté serveur.
 * Les informations envoyées par le navigateur ne sont
 * jamais considérées comme fiables sans vérification.
 *
 */


// Importation du service chargé de l'envoi des emails.
require_once __DIR__ . '/../services/file_emails.php';


/**
 * Traite les actions liées au panier et aux commandes.
 *
 * $a représente l'action demandée par l'utilisateur.
 *
 * Actions possibles :
 * - panier : ajouter, modifier ou supprimer un produit ;
 * - checkout : valider une commande.
 */
function action_commerce(string $a): void
{
    // Récupération de la connexion à la base de données.
    global $pdo;


    /* ========================================================
       01. CONTRÔLE DES DROITS DU CLIENT
       ======================================================== */

    // SÉCURITÉ : seuls les utilisateurs ayant le rôle 1
    // peuvent effectuer ces actions.
    // Le rôle 1 correspond au client.
    $v = garde([1]);

    // Récupération de l'identifiant du client connecté.
    // L'identifiant provient de la session et de la base,
    // et non d'un champ envoyé par le navigateur.
    $uid = (int) $v['id'];


    /* ========================================================
       02. GESTION DU PANIER
       ======================================================== */

    // Vérification de l'action demandée.
    if ($a === 'panier') {

        // Récupération de l'identifiant du produit.
        $id = entier('id');

        // SÉCURITÉ : la quantité doit être un nombre entier
        // compris entre 0 et 100.
        //
        // Une quantité égale à 0 permet de retirer le produit.
        $n = entier('quantite', 0, 100);


        // Une transaction permet de regrouper les opérations.
        // Si une erreur survient, les modifications sont annulées.
        transaction(function () use ($uid, $id, $n) {

            // Vérification que le compte existe toujours,
            // qu'il est actif et qu'il possède le rôle client.
            //
            // FOR UPDATE verrouille la ligne du client
            // pendant la transaction.
            verifier(
                (bool) q(
                    'SELECT id FROM utilisateurs
                     WHERE id=? AND actif=1 AND role_id=1
                     FOR UPDATE',
                    [$uid]
                )->fetchColumn(),
                'Compte indisponible.'
            );


            // Recherche du produit dans la base de données.
            $p = q(
                'SELECT * FROM produits WHERE id=?',
                [$id]
            )->fetch();


            // SÉCURITÉ : vérification du stock.
            //
            // Le client peut retirer le produit du panier.
            // Sinon, le produit doit :
            // - exister ;
            // - être actif ;
            // - avoir suffisamment de stock.
            verifier(
                $n === 0 ||
                (
                    $p &&
                    $p['actif'] &&
                    $n <= $p['stock']
                ),
                'Quantité indisponible.'
            );


            // Création du panier si nécessaire.
            //
            // INSERT IGNORE permet notamment d'éviter une
            // erreur de doublon si le panier existe déjà.
            q(
                'INSERT IGNORE INTO paniers VALUES (?)',
                [$uid]
            );


            // Si la quantité est égale à zéro,
            // le produit est supprimé du panier.
            if (!$n) {

                q(
                    'DELETE FROM lignes_panier
                     WHERE utilisateur_id=? AND produit_id=?',
                    [$uid, $id]
                );

            } else {

                // Ajout du produit dans le panier.
                //
                // Si le produit est déjà présent,
                // sa quantité est mise à jour.
                q(
                    'INSERT INTO lignes_panier VALUES (?,?,?)
                     ON DUPLICATE KEY UPDATE
                     quantite=VALUES(quantite)',
                    [$uid, $id, $n]
                );
            }
        });


        // Affichage d'un message de confirmation.
        flash('Panier actualisé.');

        // Redirection vers la page du panier.
        go('panier');
    }


    /* ========================================================
       03. VÉRIFICATION DE LA COMMANDE
       ======================================================== */

    // Si l'action n'est pas "panier",
    // elle doit obligatoirement être "checkout".
    verifier(
        $a === 'checkout',
        'Action inconnue.'
    );


    // Récupération de la référence de la commande.
    $ref = post('reference');


    // SÉCURITÉ : vérification du format de la référence.
    //
    // La référence doit contenir exactement 32 caractères
    // hexadécimaux : chiffres de 0 à 9 et lettres de a à f.
    verifier(
        (bool) preg_match('/^[a-f0-9]{32}$/D', $ref),
        'Référence invalide.'
    );


    /*
     * DÉBUT DE LA TRANSACTION PRINCIPALE
     *
     * Toutes les opérations liées à la commande sont regroupées :
     *
     * - vérification du client ;
     * - vérification des stocks ;
     * - calcul du prix ;
     * - création de la commande ;
     * - diminution des stocks ;
     * - suppression du contenu du panier ;
     * - création de la notification.
     *
     * Si une erreur survient, les modifications de la
     * transaction sont annulées.
     *
     * La transaction retourne l'identifiant de la notification.
     */

    $nid = transaction(function () use ($uid, $ref, $pdo) {


        // Nouvelle vérification du compte client.
        //
        // FOR UPDATE verrouille la ligne du client
        // jusqu'à la fin de la transaction.
        $client = q(
            'SELECT id,email FROM utilisateurs
             WHERE id=? AND actif=1 AND role_id=1
             FOR UPDATE',
            [$uid]
        )->fetch();


        verifier(
            (bool) $client,
            'Votre compte client est indisponible.'
        );


        // SÉCURITÉ : protection contre les commandes répétées.
        //
        // Si une commande possède déjà cette référence
        // pour ce client, elle n'est pas créée une deuxième fois.
        //
        // Exemple : double clic sur le bouton de paiement.
        if (
            q(
                'SELECT id FROM commandes
                 WHERE reference=? AND utilisateur_id=?',
                [$ref, $uid]
            )->fetch()
        ) {
            return null;
        }


        /* ====================================================
           04. VÉRIFICATION DES PRODUITS ET DES STOCKS
           ==================================================== */

        // Récupération des produits présents dans le panier.
        //
        // JOIN permet de relier les lignes du panier
        // aux informations des produits.
        //
        // FOR UPDATE verrouille les lignes sélectionnées
        // pendant la transaction.
        //
        // Cela permet de limiter les problèmes lorsque
        // plusieurs clients commandent en même temps.
        $items = q(
            'SELECT p.*,l.quantite
             FROM lignes_panier l
             JOIN produits p ON p.id=l.produit_id
             WHERE l.utilisateur_id=?
             ORDER BY p.id
             FOR UPDATE',
            [$uid]
        )->fetchAll();


        // Interdiction de commander avec un panier vide.
        verifier(
            (bool) $items,
            'Panier vide.'
        );


        /* ====================================================
           05. CALCUL DU MONTANT DE LA COMMANDE
           ==================================================== */

        // Initialisation du montant total.
        $total = 0;


        // Parcours de tous les produits du panier.
        foreach ($items as $i) {

            // SÉCURITÉ : vérification du stock avant l'achat.
            //
            // Le produit doit être actif.
            // La quantité doit être supérieure à zéro.
            // La quantité ne doit pas dépasser le stock.
            verifier(
                $i['actif'] &&
                $i['quantite'] <= $i['stock'] &&
                $i['quantite'] > 0,
                'Stock indisponible : ' . $i['nom']
            );


            // SÉCURITÉ : le prix est récupéré depuis la base.
            //
            // Le client ne peut pas imposer son propre prix
            // en modifiant les informations du navigateur.
            //
            // Calcul : prix unitaire multiplié par la quantité.
            $total += (int) $i['prix_centimes']
                * (int) $i['quantite'];
        }


        // Vérification du montant maximal autorisé.
        // Les montants sont exprimés en centimes.
        verifier(
            $total <= 100000000,
            'Montant trop élevé.'
        );


        /* ====================================================
           06. CHOIX DU MODE DE RÉCEPTION
           ==================================================== */

        // Récupération du mode choisi par le client.
        $mode = post('reception');


        // Calcul des frais de réception côté serveur.
        //
        // La fonction frais() vérifie également que
        // le mode de réception est autorisé.
        $fee = frais($mode);


        // Détermination de la destination de la commande.
        $dest = match ($mode) {

            // Livraison à domicile :
            // vérification de la longueur de l'adresse.
            'domicile' => champ('adresse', 500, 10),


            // Livraison en point relais :
            // recherche d'un point relais actif dans la base.
            'relais' => q(
                "SELECT CONCAT(nom,' — ',adresse)
                 FROM relais
                 WHERE id=? AND actif=1",
                [entier('relais')]
            )->fetchColumn(),


            // Retrait en magasin :
            // recherche d'un magasin actif dans la base.
            'magasin' => q(
                "SELECT CONCAT(nom,' — ',adresse,' ',ville)
                 FROM magasins
                 WHERE id=? AND actif=1",
                [entier('magasin')]
            )->fetchColumn()
        };


        // SÉCURITÉ : la destination doit être disponible.
        //
        // Empêche notamment de sélectionner un magasin
        // ou un point relais inexistant ou désactivé.
        verifier(
            (bool) $dest,
            'Destination indisponible.'
        );


        /* ====================================================
           07. GESTION DES CODES PROMOTIONNELS
           ==================================================== */

        // Récupération du code promotionnel.
        // strtoupper transforme le texte en majuscules.
        $code = strtoupper(post('code'));


        // Recherche du pourcentage de réduction.
        //
        // Le code doit :
        // - exister ;
        // - être actif ;
        // - être utilisé pendant sa période de validité.
        //
        // Sans code promotionnel, la réduction est de 0 %.
        $pct = $code
            ? (int) q(
                'SELECT pourcentage FROM promotions
                 WHERE code=?
                 AND actif=1
                 AND CURRENT_DATE BETWEEN debut AND fin',
                [$code]
            )->fetchColumn()
            : 0;


        // Refus d'un code promotionnel invalide.
        verifier(
            !$code || $pct > 0,
            'Code promotionnel invalide.'
        );


        // Calcul du montant de la réduction.
        $remise = reduction($total, $pct);


        // Calcul du montant final de la commande.
        //
        // Total final = sous-total - réduction + frais.
        $sum = $total - $remise + $fee;


        /* ====================================================
           08. SIMULATION DU PAIEMENT
           ==================================================== */

        // REVOGUE utilise un paiement simulé.
        //
        // Aucun paiement bancaire réel n'est effectué.
        //
        // Si la simulation est refusée, une erreur est
        // déclenchée et la transaction est annulée.
        verifier(
            post('simulation') === 'accepte',
            'Paiement simulé refusé : aucun débit, panier conservé.'
        );


        /* ====================================================
           09. ENREGISTREMENT DE LA COMMANDE
           ==================================================== */

        // Création de la commande dans la base de données.
        //
        // SÉCURITÉ : utilisation d'une requête préparée
        // grâce à la fonction q().
        q(
            'INSERT INTO commandes
            (
                utilisateur_id,
                reference,
                reception,
                destination,
                sous_total,
                reduction,
                frais,
                total
            )
            VALUES (?,?,?,?,?,?,?,?)',
            [
                $uid,
                $ref,
                $mode,
                $dest,
                $total,
                $remise,
                $fee,
                $sum
            ]
        );


        // Récupération de l'identifiant de la commande créée.
        //
        // lastInsertId() retourne le dernier identifiant
        // généré automatiquement par la connexion PDO.
        $cid = (int) $pdo->lastInsertId();


        /* ====================================================
           10. ENREGISTREMENT DES ARTICLES ET DES STOCKS
           ==================================================== */

        // Parcours de tous les articles commandés.
        foreach ($items as $i) {

            // Enregistrement des articles de la commande.
            //
            // On conserve le nom et le prix au moment de l'achat.
            // Cela permet de garder un historique même si
            // le produit est modifié plus tard.
            q(
                'INSERT INTO lignes_commande
                 VALUES (?,?,?,?,?)',
                [
                    $cid,
                    $i['id'],
                    $i['nom'],
                    $i['quantite'],
                    $i['prix_centimes']
                ]
            );


            // Mise à jour du stock du produit.
            //
            // Exemple :
            // Stock initial : 10
            // Quantité achetée : 2
            // Nouveau stock : 8
            q(
                'UPDATE produits
                 SET stock=stock-?
                 WHERE id=?',
                [
                    $i['quantite'],
                    $i['id']
                ]
            );
        }


        // La commande est enregistrée.
        // Le contenu du panier peut maintenant être supprimé.
        q(
            'DELETE FROM lignes_panier
             WHERE utilisateur_id=?',
            [$uid]
        );


        /* ====================================================
           11. CRÉATION DE LA NOTIFICATION
           ==================================================== */

        // Enregistrement de la confirmation de commande
        // dans la table notifications.
        //
        // Le statut "en_attente" signifie que la notification
        // est enregistrée mais pas encore transmise par email.
        //
        // La notification fait partie de la transaction.
        // Si la commande échoue, elle est également annulée.
        q(
            'INSERT INTO notifications
            (
                utilisateur_id,
                commande_id,
                email,
                sujet,
                contenu,
                statut
            )
            VALUES (?,?,?,?,?,?)',
            [
                $uid,
                $cid,
                $client['email'],

                'Revogue : confirmation commande #' . $cid,

                "Commande #$cid confirmée. Total : "
                . argent($sum)
                . ". Réception : $dest. "
                . "Paiement simulé, aucun débit.",

                'en_attente'
            ]
        );


        // Retourne l'identifiant de la notification créée.
        return (int) $pdo->lastInsertId();

    });


    /*
     * FIN DE LA TRANSACTION
     *
     * À ce stade, si aucune erreur n'est survenue,
     * la fonction transaction() a effectué le COMMIT.
     *
     * Les modifications sont enregistrées dans la base.
     */


    /* ========================================================
       ENVOI DE L'EMAIL AVEC SMTP
       ======================================================== */

    // Par défaut, l'email n'est pas considéré comme envoyé.
    $ok = false;


    // Vérification de l'existence d'une nouvelle notification.
    if ($nid !== null) {

        try {

            // Appel du service chargé de transmettre
            // la confirmation de commande par email.
            $ok = envoyer_notification_commande($nid);

        } catch (Throwable $x) {

            // Si l'envoi échoue, l'erreur est enregistrée
            // dans les journaux du serveur PHP.
            error_log(
                'Revogue : ' . $x->getMessage()
            );
        }
    }


    /*
     * IMPORTANT :
     *
     * L'email est envoyé après la validation de la transaction.
     *
     * Une panne du serveur SMTP ne doit pas annuler
     * une commande déjà enregistrée.
     */


    // Affichage du message adapté au résultat de l'envoi.
    flash(
        $ok
            ? 'Commande confirmée. Email transmis au serveur de messagerie.'
            : 'Commande confirmée. Retrouvez votre confirmation dans votre compte.'
    );


    // Redirection vers l'historique des commandes.
    go('commandes');
}


/* ============================================================
   12. CONSULTATION DU PANIER
   ============================================================ */


/**
 * Récupère les produits présents dans le panier d'un client.
 *
 * $uid : identifiant de l'utilisateur.
 *
 * Retourne un tableau contenant les produits et les quantités.
 *
 * Le contrôle des droits doit être effectué par le code
 * qui appelle cette fonction.
 */
function panier(int $uid): array
{
    return q(
        'SELECT p.*,l.quantite
         FROM lignes_panier l
         JOIN produits p ON p.id=l.produit_id
         WHERE l.utilisateur_id=?
         ORDER BY p.id',
        [$uid]
    )->fetchAll();
}


/**
 * Calcule le montant total du panier.
 *
 * Le calcul est effectué en centimes.
 *
 * array_map() calcule le prix de chaque ligne.
 * array_sum() additionne tous les montants.
 */
function total_panier(array $items): int
{
    return array_sum(
        array_map(
            fn($i) =>
                (int) $i['prix_centimes']
                * (int) $i['quantite'],
            $items
        )
    );
}
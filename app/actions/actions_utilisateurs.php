<?php

declare(strict_types=1);

// =====================================================
// REVOGUE - GESTION DES UTILISATEURS
// Modification et suppression sécurisées des comptes
// =====================================================

function revogue_action_utilisateur(
    PDO $pdo,
    int $acteurId,
    string $action,
    array $post
): void {

    // Vérification de l'action demandée.
    if (!in_array($action, [
        'modifier_utilisateur',
        'supprimer_utilisateur'
    ], true)) {
        throw new DomainException('Action inconnue.');
    }

    // Récupération de l'identifiant du compte.
    $id = filter_var(
        $post['id'] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$id || $id < 1) {
        throw new DomainException('Utilisateur invalide.');
    }

    if ($id === $acteurId) {
        throw new DomainException(
            'Vous ne pouvez pas gérer votre propre compte ici.'
        );
    }

    // Début de la transaction.
    $pdo->beginTransaction();

    try {

        // =============================================
        // 1. VÉRIFICATION DES AUTORISATIONS
        // =============================================

        $st = $pdo->prepare(
            'SELECT id, role_id, actif
             FROM utilisateurs
             WHERE id IN (?, ?)
             ORDER BY id
             FOR UPDATE'
        );

        $st->execute([$acteurId, $id]);

        $comptes = [];

        foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
            $comptes[(int) $ligne['id']] = $ligne;
        }

        $acteur = $comptes[$acteurId] ?? null;
        $cible = $comptes[$id] ?? null;

        if (!$acteur || !$cible) {
            throw new DomainException(
                'Utilisateur introuvable.'
            );
        }

        if (
            !(int) $acteur['actif']
            || !in_array((int) $acteur['role_id'], [3, 4], true)
            || (int) $cible['role_id'] >= (int) $acteur['role_id']
        ) {
            throw new DomainException(
                'Vous ne disposez pas des autorisations nécessaires.'
            );
        }

        // =============================================
        // 2. MODIFICATION DU COMPTE
        // =============================================

        if ($action === 'modifier_utilisateur') {

            $nom = is_string($post['nom'] ?? null)
                ? trim($post['nom'])
                : '';

            $email = is_string($post['email'] ?? null)
                ? strtolower(trim($post['email']))
                : '';

            if (
                $nom === ''
                || mb_strlen($nom) > 100
                || strlen($email) > 190
                || !filter_var($email, FILTER_VALIDATE_EMAIL)
            ) {
                throw new DomainException(
                    'Nom ou adresse email invalide.'
                );
            }

            // Vérification de l'unicité de l'email.
            $st = $pdo->prepare(
                'SELECT id FROM utilisateurs
                 WHERE email = ? AND id <> ?'
            );

            $st->execute([$email, $id]);

            if ($st->fetchColumn()) {
                throw new DomainException(
                    'Cette adresse email est déjà utilisée.'
                );
            }

            // Modification facultative du mot de passe.
            $mdp = $post['nouveau_mdp'] ?? '';
            $confirmation = $post['confirmation_mdp'] ?? '';

            if (!is_string($mdp) || !is_string($confirmation)) {
                throw new DomainException(
                    'Mot de passe invalide.'
                );
            }

            if ($mdp !== '' || $confirmation !== '') {

                if (
                    strlen($mdp) < 12
                    || strlen($mdp) > 72
                    || str_contains($mdp, "\0")
                ) {
                    throw new DomainException(
                        'Mot de passe de 12 à 72 octets requis.'
                    );
                }

                if ($mdp !== $confirmation) {
                    throw new DomainException(
                        'Les mots de passe ne correspondent pas.'
                    );
                }

                $st = $pdo->prepare(
                    'UPDATE utilisateurs
                     SET nom = ?, email = ?, mot_de_passe = ?
                     WHERE id = ?'
                );

                $st->execute([
                    $nom,
                    $email,
                    password_hash($mdp, PASSWORD_DEFAULT),
                    $id
                ]);

            } else {

                $st = $pdo->prepare(
                    'UPDATE utilisateurs
                     SET nom = ?, email = ?
                     WHERE id = ?'
                );

                $st->execute([$nom, $email, $id]);
            }
        }

// =============================================
// 3. SUPPRESSION DEFINITIVE DU COMPTE
// =============================================

if ($action === 'supprimer_utilisateur') {

    // Vérification de la confirmation.
    if (($post['confirmation'] ?? null) !== '1') {
        throw new DomainException(
            'Veuillez confirmer la suppression.'
        );
    }

    // =========================================
    // A. LIBERATION DES DONS RESERVES
    // =========================================

    // Si le designer avait réservé un don sans
    // encore le récupérer, le don redevient
    // disponible pour les autres designers.

    $st = $pdo->prepare(
        "UPDATE dons
         SET statut = 'disponible',
             designer_id = NULL,
             reference_retrait = NULL,
             reservation_le = NULL
         WHERE designer_id = ?
         AND statut = 'reserve'"
    );

    $st->execute([$id]);


    // =========================================
    // B. SUPPRESSION DES ARTICLES DU PANIER
    // =========================================

    $st = $pdo->prepare(
        'DELETE FROM lignes_panier
         WHERE utilisateur_id = ?'
    );

    $st->execute([$id]);


    // =========================================
    // C. SUPPRESSION DU PANIER
    // =========================================

    $st = $pdo->prepare(
        'DELETE FROM paniers
         WHERE utilisateur_id = ?'
    );

    $st->execute([$id]);


    // =========================================
    // D. SUPPRESSION DU COMPTE
    // =========================================

    // Les nouvelles contraintes SQL permettent
    // de conserver les historiques commerciaux.
    //
    // SET NULL :
    // - Commandes
    // - Dons
    // - Créations
    // - Journal
    //
    // CASCADE :
    // - Notifications
    // - Messages associés
    // - Paniers

    $st = $pdo->prepare(
        'DELETE FROM utilisateurs
         WHERE id = ?'
    );

    $st->execute([$id]);

    // Vérification de la suppression effective.
    if ($st->rowCount() !== 1) {

        throw new DomainException(
            'Impossible de supprimer cet utilisateur.'
        );
    }
}
        // =============================================
        // 4. JOURNALISATION
        // =============================================

        $st = $pdo->prepare(
            'INSERT INTO journal (utilisateur_id, action)
             VALUES (?, ?)'
        );

        $st->execute([
            $acteurId,
            $action . ' #' . $id
        ]);

        // Validation définitive des modifications.
        $pdo->commit();

    } catch (Throwable $exception) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $exception;
    }
}
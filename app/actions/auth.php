<?php

/**
 * ==========================================================
 * REVOGUE - AUTHENTIFICATION
 * ==========================================================
 *
 * Connexion, déconnexion, inscription,
 * création des comptes professionnels
 * et envoi automatique des emails de bienvenue.
 */

require_once __DIR__ . '/../emails/bienvenue.php';


function action_auth(string $a): void
{
    global $u;


    // ==========================================
    // 1. CONNEXION
    // ==========================================

    if ($a === 'connexion') {

        $v = q(
            'SELECT * FROM utilisateurs
             WHERE email = ? AND actif = 1',
            [email_valide()]
        )->fetch();

        $mdp = is_string($_POST['mdp'] ?? null)
            ? $_POST['mdp']
            : '';

        verifier(
            $v && password_verify(
                $mdp,
                $v['mot_de_passe']
            ),
            'Identifiants incorrects.'
        );

        session_regenerate_id(true);

        $_SESSION['uid'] = $v['id'];

        unset($_SESSION['csrf']);

        go('compte');
    }


    // ==========================================
    // 2. DECONNEXION
    // ==========================================

    if ($a === 'deconnexion') {

        $_SESSION = [];

        session_destroy();

        go('accueil');
    }


    // ==========================================
    // 3. VERIFICATION DE L'ACTION
    // ==========================================

    verifier(
        in_array(
            $a,
            ['inscription', 'professionnel'],
            true
        ),
        'Action non autorisée.'
    );


    // ==========================================
    // 4. GESTION DES ROLES
    // ==========================================

    // Une inscription publique crée uniquement
    // un compte client.

    $role = 1;

    if ($a === 'professionnel') {

        // Seuls les administrateurs autorisés
        // peuvent créer des comptes professionnels.

        $admin = garde([3, 4]);

        $role = entier('role', 2, 3);

        // Un administrateur standard peut créer
        // uniquement des comptes designers.
        // Un super-administrateur peut également
        // créer des comptes administrateurs.

        verifier(
            $role === 2
            || (int) $admin['role_id'] === 4,
            'Rôle interdit.'
        );
    }


    // ==========================================
    // 5. VALIDATION DES INFORMATIONS
    // ==========================================

    $email = email_valide();

    $nom = champ('nom', 100);

    $mdp = is_string($_POST['mdp'] ?? null)
        ? $_POST['mdp']
        : '';

    verifier(
        strlen($mdp) >= 12
        && strlen($mdp) <= 72
        && !str_contains($mdp, "\0"),
        'Mot de passe de 12 à 72 octets requis.'
    );


    // Vérification de l'unicité de l'adresse email.

    verifier(
        !q(
            'SELECT id FROM utilisateurs WHERE email = ?',
            [$email]
        )->fetch(),
        'Adresse email déjà utilisée.'
    );


    // ==========================================
    // 6. CREATION DU COMPTE
    // ==========================================

    transaction(
        function () use (
            $nom,
            $email,
            $mdp,
            $role,
            $a
        ) {

            // Le mot de passe est toujours haché.

            $hash = password_hash(
                $mdp,
                PASSWORD_DEFAULT
            );

            q(
                'INSERT INTO utilisateurs
                (role_id, nom, email, mot_de_passe)
                VALUES (?, ?, ?, ?)',
                [
                    $role,
                    $nom,
                    $email,
                    $hash
                ]
            );


            // Journalisation des créations
            // de comptes professionnels.

            if ($a === 'professionnel') {

                audit(
                    'Création compte professionnel : '
                    . $email
                );

            }

        }
    );


    // ==========================================
    // 7. EMAIL AUTOMATIQUE DE BIENVENUE
    // ==========================================

    // L'email est envoyé uniquement après
    // l'enregistrement définitif du compte.
    //
    // Une panne de messagerie ne doit jamais
    // annuler la création du compte.

    $emailEnvoye = false;

    try {

        $emailEnvoye = email_bienvenue(
            $nom,
            $email,
            $role
        );

    } catch (Throwable $exception) {

        error_log(
            '[REVOGUE BIENVENUE] '
            . $exception->getMessage()
        );

    }


    // ==========================================
    // 8. MESSAGE DE CONFIRMATION
    // ==========================================

    if ($emailEnvoye) {

        flash(
            'Compte créé. Votre email de bienvenue '
            . 'a été transmis au serveur de messagerie.'
        );

    } else {

        flash(
            'Compte créé avec succès. '
            . 'L’email de bienvenue n’a pas pu être envoyé.'
        );

        error_log(
            '[REVOGUE MAIL] Échec de l’email de bienvenue.'
        );

    }


    // ==========================================
    // 9. REDIRECTION
    // ==========================================

    go(
        $a === 'professionnel'
            ? 'admin'
            : 'connexion'
    );
}
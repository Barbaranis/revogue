<?php

declare(strict_types=1);

// Autoriser uniquement l'exécution depuis le terminal.
// Empêche la création d'un administrateur depuis le navigateur.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Accès interdit.');
}

// Connexion à la base de données.
require_once __DIR__ . '/connexion.php';

try {

    // Récupération de la connexion PDO.
    $pdo = connexion();

    // Informations du super-administrateur.
    $nom = 'Adminadmin';
    $email = 'adminadmin@revogue.com';
    $roleId = 4;

    // Vérifier si le compte existe déjà.
    $verification = $pdo->prepare(
        'SELECT id FROM utilisateurs WHERE email = ?'
    );

    $verification->execute([$email]);

    // Empêcher la création de plusieurs comptes identiques.
    if ($verification->fetchColumn() !== false) {
        echo "Ce compte existe déjà.\n";
        echo "Aucune modification effectuée.\n";
        exit(0);
    }

    // Demander le mot de passe dans le terminal.
    echo "Choisissez un mot de passe (12 à 72 octets) : ";

    $saisie = fgets(STDIN);

    // Vérifier que la saisie a fonctionné.
    if ($saisie === false) {
        throw new RuntimeException(
            'Saisie du mot de passe impossible.'
        );
    }

    // Supprimer le retour à la ligne.
    $motDePasse = rtrim($saisie, "\r\n");

    // Vérifier la longueur du mot de passe.
    if (strlen($motDePasse) < 12 ||
        strlen($motDePasse) > 72) {

        throw new RuntimeException(
            'Le mot de passe doit contenir entre 12 et 72 octets.'
        );
    }

    // Hacher le mot de passe pour protéger le compte.
    $hash = password_hash(
        $motDePasse,
        PASSWORD_DEFAULT
    );

    // Préparer la requête SQL.
    $stmt = $pdo->prepare(
        'INSERT INTO utilisateurs
        (role_id, nom, email, mot_de_passe, actif)
        VALUES (?, ?, ?, ?, 1)'
    );

    // Enregistrer le super-administrateur.
    $stmt->execute([
        $roleId,
        $nom,
        $email,
        $hash
    ]);

    // Afficher la confirmation dans le terminal.
    echo "\nCompte super-administrateur créé avec succès !\n";
    echo 'ID : ' . $pdo->lastInsertId() . PHP_EOL;
    echo 'Email : ' . $email . PHP_EOL;
    echo 'Rôle : ' . $roleId . PHP_EOL;

} catch (Throwable $e) {

    // Afficher les erreurs dans le terminal.
    fwrite(
        STDERR,
        'Erreur : ' . $e->getMessage() . PHP_EOL
    );

    exit(1);
}
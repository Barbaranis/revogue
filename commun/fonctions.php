<?php

// ==========================================
// REVOGUE - Fonctions communes
// Base de données : revogue_final
// ==========================================

// 1. Démarrage de la session

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS'])
        && $_SERVER['HTTPS'] !== 'off'
]);

session_start();

// 2. Connexion à la base de données

require __DIR__ . '/../BDD/connexion.php';

// 3. Protection contre les injections HTML

function e($s)
{
    return htmlspecialchars(
        (string) $s,
        ENT_QUOTES,
        'UTF-8'
    );
}

// 4. Exécution des requêtes SQL

function q($sql, $args = [])
{
    global $pdo;

    $s = $pdo->prepare($sql);
    $s->execute($args);

    return $s;
}

// 5. Redirection vers une page

function go($page)
{
    header('Location: index.php?p=' . $page);
    exit;
}

// 6. Protection CSRF

function token()
{
    return $_SESSION['csrf'] ??=
        bin2hex(random_bytes(32));
}

function csrf()
{
    echo '<input type="hidden" name="csrf" value="'
        . e(token()) . '">';
}

// 7. Récupération de l'utilisateur connecté

function user()
{
    if (!isset($_SESSION['uid'])) {
        return false;
    }

    return q(
        'SELECT * FROM utilisateur WHERE id = ?',
        [$_SESSION['uid']]
    )->fetch();
}

// 8. Vérification des droits d'accès

function guard($roles)
{
    $u = user();

    if (!$u) {
        go('connexion');
    }

    if (!in_array((int) $u['role_id'], $roles, true)) {
        http_response_code(403);
        exit('Accès interdit.');
    }

    return $u;
}

// 9. Affichage des prix en euros

function money($n)
{
    return number_format(
        (float) $n,
        2,
        ',',
        ' '
    ) . ' €';
}

// 10. Gestion des erreurs

function fail($s)
{
    throw new RuntimeException($s);
}

// 11. Messages de confirmation

function flash($s)
{
    $_SESSION['flash'] = $s;
}

// 12. Récupération du panier

function cart($id)
{
    return q(
        'SELECT p.*, 1 AS quantite
         FROM panier pa
         INNER JOIN contenir c
             ON c.panier_id = pa.id
         INNER JOIN produit p
             ON p.id = c.produit_id
         WHERE pa.utilisateur_id = ?',
        [$id]
    )->fetchAll();
}

// 13. Promotion applicable à un produit

function promo($produitId)
{
    return (float) q(
        'SELECT COALESCE(MAX(pr.pourcentage), 0)
         FROM promotion pr
         INNER JOIN beneficier b
             ON b.promotion_id = pr.id
         WHERE b.produit_id = ?
         AND CURDATE() BETWEEN pr.date_debut
                           AND pr.date_fin',
        [$produitId]
    )->fetchColumn();
}

// 14. Calcul du total du panier en centimes

function total($items)
{
    $montant = 0;

    foreach ($items as $i) {
        $montant += (int) round($i['prix'] * 100)
            * ($i['quantite'] ?? 1);
    }

    return $montant;
}
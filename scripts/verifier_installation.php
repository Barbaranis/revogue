<?php
/**
 * Diagnostic local, sans écriture dans la base.
 * Utilisation : php scripts/verifier_installation.php
 * Permet de détecter une ancienne base avant de lancer Revogue.
 */
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require __DIR__ . '/../config/connexion.php';

$erreurs = 0;
function diagnostic(bool $ok, string $message): void {
    global $erreurs;
    echo ($ok ? '[OK] ' : '[ERREUR] ') . $message . PHP_EOL;
    if (!$ok) $erreurs++;
}
diagnostic(PHP_VERSION_ID >= 80100, 'PHP 8.1 minimum (version actuelle : '.PHP_VERSION.')');
diagnostic(extension_loaded('pdo_mysql'), 'Extension pdo_mysql');
diagnostic(extension_loaded('fileinfo'), 'Extension fileinfo');
diagnostic(is_writable(__DIR__.'/../stockage/photos'), 'Dossier de stockage accessible en écriture');
diagnostic(is_file(__DIR__.'/../config/local.php'), 'Configuration config/local.php présente');
if ($erreurs) exit(1);
try {
    $config = configuration();
    diagnostic(($config['database'] ?? '') === 'revogue_final', 'Nom de la base : revogue_final');
    if ($erreurs) exit(1);
    $pdo = connexion();
    diagnostic(true, 'Connexion MySQL/MariaDB');
    // Les colonnes discriminantes détectent le mélange entre anciens et nouveaux schémas.
    $attendu = [
        'roles'=>['id','nom'],
        'utilisateurs'=>['role_id','email','mot_de_passe','actif'],
        'categories'=>['id','nom'],
        'magasins'=>['adresse','code_postal','horaires','actif'],
        'relais'=>['adresse','actif'],
        'dons'=>['client_id','designer_id','reference_retrait','retrait_le','statut'],
        'creations'=>['don_id','designer_id','photo_avant','photo_apres','statut'],
        'produits'=>['creation_id','prix_centimes','stock','actif'],
        'paniers'=>['utilisateur_id'],
        'lignes_panier'=>['utilisateur_id','produit_id','quantite'],
        'promotions'=>['code','pourcentage','debut','fin','actif'],
        'commandes'=>['reference','reception','sous_total','total'],
        'lignes_commande'=>['commande_id','produit_id','prix_centimes'],
        'notifications'=>['utilisateur_id','commande_id','statut'],
        'messages'=>['contenu','traite'],
        'journal'=>['utilisateur_id','action','cree_le'],
    ];
    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    foreach ($attendu as $table => $colonnes) {
        if (!in_array($table,$tables,true)) { diagnostic(false,'Table absente : '.$table); continue; }
        // Le nom de table provient exclusivement de la liste constante ci-dessus.
        $presentes = $pdo->query('SHOW COLUMNS FROM `'.$table.'`')->fetchAll(PDO::FETCH_COLUMN);
        $manquantes = array_diff($colonnes,$presentes);
        diagnostic(!$manquantes,$table.($manquantes ? ' : colonnes absentes '.implode(', ',$manquantes) : ' : colonnes principales présentes'));
    }
    if (!$erreurs) {
        diagnostic((int)$pdo->query('SELECT COUNT(*) FROM roles WHERE id IN (1,2,3,4)')->fetchColumn()===4,'Quatre rôles initialisés');
        diagnostic((int)$pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn()>0,'Catégories présentes (seed.sql)');
        diagnostic((int)$pdo->query('SELECT COUNT(*) FROM magasins')->fetchColumn()>0,'Magasins présents (seed.sql)');
    }
} catch (Throwable $e) {
    // Ne jamais afficher le mot de passe de configuration.
    diagnostic(false,'Connexion ou lecture SQL impossible : vérifier MySQL, port, identifiants et imports.');
}
if ($erreurs) { echo "Consultez le README. Ne mélangez pas les anciens et nouveaux schémas.\n"; exit(1); }
echo "Installation contrôlée. Lancez les scénarios de recette pour vérifier les parcours métier.\n";

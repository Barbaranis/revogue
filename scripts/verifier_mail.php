<?php

$config = require dirname(__DIR__) . '/config/mail.php';

$mdp = str_replace(' ', '', $config['password']);

echo 'Longueur du mot de passe : ' . strlen($mdp) . PHP_EOL;

if (strlen($mdp) === 16) {
    echo "[OK] Longueur correcte.\n";
} else {
    echo "[ERREUR] Longueur incorrecte.\n";
}
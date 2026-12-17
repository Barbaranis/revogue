<?php
// Copier en local.php puis choisir les réglages de son ordinateur.
return [
    'host' => '127.0.0.1',
    'port' => 8889, // MAMP : généralement 8889 ; XAMPP : généralement 3306
    'database' => 'revogue_final',
    'user' => 'root',
    'password' => 'root', // XAMPP : souvent vide ; MAMP Windows : vérifier
    'mail' => false, // true : remettre les confirmations au transport mail() configuré
    'mail_from' => 'revogue@example.test',
];

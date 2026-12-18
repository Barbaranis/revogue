<?php
// Crée un premier super-administrateur sans données fictives. CLI uniquement.
if(PHP_SAPI!=='cli'){http_response_code(403);exit;}
require __DIR__.'/../config/connexion.php';
require __DIR__.'/../app/commun/fonctions.php';
try {
    $pdo=connexion(); $email=$argv[1]??''; $mdp=$argv[2]??'';
    verifier((bool)filter_var($email,FILTER_VALIDATE_EMAIL) && strlen($email)<=190 && strlen($mdp)>=12 && strlen($mdp)<=72 && !str_contains($mdp,"\0"),'Usage : php scripts/premier_admin.php email "mot-de-passe-de-12-caracteres"');
    verifier(!q('SELECT id FROM utilisateurs WHERE role_id=4')->fetch(),'Un super-administrateur existe déjà.');
    q('INSERT INTO utilisateurs(role_id,nom,email,mot_de_passe) VALUES (4,?,?,?)',['Super-administrateur',strtolower($email),password_hash($mdp,PASSWORD_DEFAULT)]);
    echo "Compte créé.\n";
}catch(Throwable $x){fwrite(STDERR,$x->getMessage().PHP_EOL);exit(1);}

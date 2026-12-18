<?php
// À lancer uniquement en local, en CLI, après les deux imports SQL.
// Aucun compte existant n'est modifié et le mot de passe n'est jamais stocké en clair dans la base.
if(PHP_SAPI!=='cli'){http_response_code(403);exit;}
require __DIR__.'/../config/connexion.php';
require __DIR__.'/../app/commun/fonctions.php';
try {
    $pdo=connexion();
    $mdp=$argv[1]??'';
    if(strlen($mdp)<12 || strlen($mdp)>72 || str_contains($mdp,"\0")) throw new RuntimeException('Usage : php scripts/initialiser_demo.php "VotreMotDePasseDeDemo!" (12 à 72 octets)');
    transaction(function()use($mdp){
        $ids=[];
        foreach([['Client Démo','client@revogue.test',1],['Designer Alice','designer@revogue.test',2],['Designer Camille','designer2@revogue.test',2],['Admin Démo','admin@revogue.test',3],['Super-admin Démo','superadmin@revogue.test',4]] as [$nom,$email,$role]){
            $v=q('SELECT id,role_id FROM utilisateurs WHERE email=?',[$email])->fetch();
            if(!$v){q('INSERT INTO utilisateurs(role_id,nom,email,mot_de_passe) VALUES (?,?,?,?)',[$role,$nom,$email,password_hash($mdp,PASSWORD_DEFAULT)]);$v=q('SELECT id,role_id FROM utilisateurs WHERE email=?',[$email])->fetch();}
            if((int)$v['role_id']!==$role)throw new RuntimeException('Compte déjà présent avec un rôle différent : '.$email);
            $ids[$email]=(int)$v['id']; echo $email." — rôle $role\n";
        }
        $client=$ids['client@revogue.test'];
        foreach([['Lot denim','Jeans usagés à valoriser',3,'Denim',1,'disponible'],['Chutes de coton','Tissus propres aux couleurs variées',5,'Coton',2,'disponible'],['Manteaux à transformer','Deux manteaux aux coutures à réparer',2,'Laine',3,'declare']] as [$titre,$desc,$qty,$mat,$mag,$etat]){
            if(!q('SELECT id FROM dons WHERE client_id=? AND titre=?',[$client,$titre])->fetch()) q('INSERT INTO dons(client_id,magasin_id,titre,description,quantite,matiere,statut,reception_le) VALUES (?,?,?,?,?,?,?,?)',[$client,$mag,$titre,$desc,$qty,$mat,$etat,$etat==='disponible'?date('Y-m-d H:i:s'):null]);
        }
    });
    echo "Démonstration initialisée. Les comptes déjà présents conservent leurs mots de passe.\n";
}catch(Throwable $x){fwrite(STDERR,$x->getMessage().PHP_EOL);exit(1);}

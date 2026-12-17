<?php
// Relance manuelle ciblée : aucun envoi massif des anciennes notifications.
if(PHP_SAPI!=='cli'){http_response_code(403);exit;}
require_once __DIR__.'/../config/connexion.php';
require_once __DIR__.'/../app/commun/fonctions.php';
require_once __DIR__.'/../app/services/file_emails.php';
try {
    $id=filter_var($argv[1]??null,FILTER_VALIDATE_INT);
    if(!$id || $id<1) throw new DomainException('Usage : php scripts/envoyer_emails.php ID_NOTIFICATION');
    $pdo=connexion();
    $ok=envoyer_notification_commande($id);
    echo $ok ? "Notification #$id : acceptée par le transport ou déjà envoyée.\n" : "Notification #$id : non envoyée. Vérifiez son statut.\n";
    exit($ok?0:1);
} catch(Throwable $x){fwrite(STDERR,$x->getMessage().PHP_EOL);exit(1);}

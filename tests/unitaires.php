<?php
// Tests indépendants de MySQL : calculs et transitions utilisés par les actions.
require __DIR__.'/../app/commun/fonctions.php';
function test(bool $ok,string $nom): void {if(!$ok){fwrite(STDERR,"ÉCHEC : $nom\n");exit(1);} echo "OK : $nom\n";}
test(prix('12,50')===1250,'conversion décimale');test(prix('9')===900,'conversion entière');test(prix('9.5')===950,'conversion à un chiffre');test(reduction(1235,10)===124,'arrondi promotion');test(frais('magasin')===0&&frais('relais')===399&&frais('domicile')===599,'frais');test(suite_commande(['statut'=>'preparation','reception'=>'magasin'])==='pret','retrait');test(suite_commande(['statut'=>'preparation','reception'=>'relais'])==='expedie','livraison');test(suite_commande(['statut'=>'livree','reception'=>'domicile'])===null,'état final');test(e('<script>')==='&lt;script&gt;','échappement HTML');try{prix('-1');test(false,'rejet prix');}catch(DomainException){test(true,'rejet prix négatif');}

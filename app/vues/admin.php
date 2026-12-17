<?php
if (!in_array((int)$role,[3,4],true)) { http_response_code(403); return; }
$role=(int)$role;
// Les actions POST restent dans le contrôleur existant.
$cats=q('SELECT id,nom FROM categories ORDER BY nom')->fetchAll();
$dons=q("SELECT d.*,m.nom AS magasin,COALESCE(u.nom, 'Compte supprimé') AS client,du.nom AS designer FROM dons d JOIN magasins m ON m.id=d.magasin_id LEFT JOIN utilisateurs u ON u.id=d.client_id LEFT JOIN utilisateurs du ON du.id=d.designer_id ORDER BY d.id DESC")->fetchAll();
$creations=q('SELECT c.*,COALESCE(u.nom, \'Designer supprimé\') AS auteur,p.id AS produit_id FROM creations c LEFT JOIN utilisateurs u ON u.id=c.designer_id LEFT JOIN produits p ON p.creation_id=c.id ORDER BY c.id DESC')->fetchAll();
$commandes=q('SELECT c.*,COALESCE(u.nom, \'Compte supprimé\') AS client FROM commandes c LEFT JOIN utilisateurs u ON u.id=c.utilisateur_id ORDER BY c.id DESC')->fetchAll();
$nav=['pilotage'=>'Vue d’ensemble','dons'=>'Dons et retraits','creations'=>'Créations','produits'=>'Produits et stocks','commandes'=>'Commandes','comptes'=>'Utilisateurs','parametres'=>'Référentiels','messages'=>'Messages'];
if($role===4) $nav['journal']='Journal d’administration';
$stats=['dons'=>['Dons à réceptionner',count(array_filter($dons,fn($d)=>$d['statut']==='declare'))],'retraits'=>['Retraits à confirmer',count(array_filter($dons,fn($d)=>$d['statut']==='reserve'))],'creations'=>['Créations à examiner',count(array_filter($creations,fn($c)=>$c['statut']==='soumise'))],'commandes'=>['Commandes',count($commandes)]];
?>
<link rel="stylesheet" href="css/admin_utilisateurs.css">
<link rel="stylesheet" href="css/admin_retraits.css?v=1">
<div class="ra-dashboard">
<aside class="ra-sidebar"><a href="<?=url('accueil')?>" class="ra-brand">revogue<span>.</span></a><p class="ra-kicker">ESPACE ADMINISTRATION</p><nav aria-label="Navigation administrative"><?php foreach($nav as $id=>$lib):?><a href="#<?=e($id)?>"><?=e($lib)?><span aria-hidden="true">›</span></a><?php endforeach;?></nav><div class="ra-profile"><strong><?=e($u['nom'])?></strong><small><?=$role===4?'Super-administrateur':'Administrateur'?></small><a href="<?=url('compte')?>">Mon compte →</a></div></aside>
<div class="ra-main"><section id="pilotage" class="ra-hero"><small>REVOGUE. / PILOTAGE</small><h1>Administration.</h1><p>Contrôlez les flux réels : réception des dons, retraits, créations et commercialisation.</p></section>
<div class="ra-stats"><?php foreach($stats as $id=>[$titre,$nombre]):?><a href="#<?=$id==='retraits'?'dons':e($id)?>"><small><?=e($titre)?></small><strong><?=$nombre?></strong><span>Consulter →</span></a><?php endforeach;?></div>
<section id="dons" class="ra-dons">
    <h2>01. Dons et retraits</h2>
    <p>Contrôlez les lots réceptionnés et confirmez uniquement les remises physiques en magasin.</p>
    <?php $etatsDons=['declare'=>'À réceptionner','disponible'=>'Disponibles','reserve'=>'Réservés','recupere'=>'Récupérés','transforme'=>'Transformés','refuse'=>'Refusés','annule'=>'Annulés']; ?>
    <div class="ra-don-stats">
        <?php foreach (array_slice($etatsDons,0,4,true) as $etat=>$libelle): ?>
        <button type="button" data-filtre-don="<?=e($etat)?>"><strong><?=count(array_filter($dons,fn($d)=>$d['statut']===$etat))?></strong><span><?=e($libelle)?></span></button>
        <?php endforeach; ?>
    </div>
    <div class="ra-don-filtres">
        <label>Rechercher un don<input type="search" id="ra-don-recherche" placeholder="N° du don, designer, client, magasin…"></label>
        <label>Statut<select id="ra-don-statut"><option value="">Tous les statuts</option><?php foreach($etatsDons as $etat=>$libelle):?><option value="<?=e($etat)?>"><?=e($libelle)?></option><?php endforeach;?></select></label>
        <button type="button" id="ra-don-reset" class="secondaire">Réinitialiser</button>
    </div>
    <p id="ra-don-resultats" aria-live="polite"><?=count($dons)?> don(s)</p>
    <div class="grille deux">
    <?php foreach($dons as $d): ?>
        <?php
        // Illustration choisie dans une liste fixe, jamais depuis un chemin utilisateur.
        $iconeDon='defaut';
        foreach(['mixte'=>'mixte','denim'=>'denim','jean'=>'denim','coton'=>'coton','cuir'=>'cuir','lin'=>'lin','laine'=>'laine','polyester'=>'polyester','soie'=>'soie'] as $mot=>$icone){if(preg_match('/\\b'.preg_quote($mot,'/').'s?\\b/iu',(string)$d['matiere'])){$iconeDon=$icone;break;}}
        ?>
        <article class="carte interieur ra-don-card" data-statut="<?=e($d['statut'])?>" data-recherche="<?=e(implode(' ',[$d['id'],$d['titre'],$d['description'],$d['matiere'],$d['client'],$d['designer'],$d['magasin']]))?>">
            <div class="ra-don-entete"><img src="images/designer/<?=e($iconeDon)?>.svg" alt="" loading="lazy"><div><small>DON #<?=(int)$d['id']?></small><h3><?=e($d['titre'])?></h3><?php badge($d['statut']);?></div></div>
            <p><?=e($d['description'])?></p><p><strong><?=e($d['matiere'])?></strong> · <?=(int)$d['quantite']?> article(s)</p>
            <dl class="ra-don-infos"><dt>Donateur</dt><dd><?=e($d['client'])?></dd><dt>Magasin</dt><dd><?=e($d['magasin'])?></dd><dt>Designer</dt><dd><?=e($d['designer']??(in_array($d['statut'],['recupere','transforme'],true)?'Designer supprimé':'Non attribué'))?></dd></dl>
            <details class="ra-don-historique"><summary>Historique du lot</summary><?php foreach(['reception_le'=>'Réception','reservation_le'=>'Réservation','retrait_le'=>'Retrait'] as $cle=>$lib):?><p><?=e($lib)?> : <?=e($d[$cle]??'Non enregistré')?></p><?php endforeach;?></details>
            <?php if($d['statut']==='declare'): ?>
                <?php form('reception_don',['id'=>$d['id']]); textarea('commentaire','Motif obligatoire en cas de refus','',false); ?>
                <div class="actions"><button type="submit" name="decision" value="accepter">Réceptionné et conforme</button><button type="submit" class="secondaire" name="decision" value="refuser">Refuser</button></div></form>
            <?php elseif($d['statut']==='reserve'): ?>
                <div class="ra-verification-retrait">
                    <small>CONTRÔLE DU RETRAIT</small><h3>Vérifier le bon de retrait</h3>
                    <p>Demandez au designer sa référence dans Studio créatif → Mes retraits. Ne confirmez qu'après remise du lot.</p>
                    <?php form('retrait_don',['id'=>$d['id']]); ?>
                    <label>Référence présentée par le designer<input class="ra-reference" name="reference" type="text" minlength="16" maxlength="16" pattern="[A-Fa-f0-9]{16}" placeholder="16 caractères hexadécimaux" autocomplete="off" spellcheck="false" required></label>
                    <small>Vous pouvez coller la référence copiée depuis son bon de retrait.</small>
                    <?php bouton('Vérifier et confirmer le retrait'); ?>
                </div>
                <?php form('liberer_reservation',['id'=>$d['id']]); bouton('Libérer la réservation','secondaire'); ?>
            <?php elseif(in_array($d['statut'],['recupere','transforme'],true)): ?>
                <p class="ra-don-remis">Remise physique confirmée.</p>
            <?php endif; ?>
            <?php if(!empty($d['commentaire'])): ?><p><?=e($d['commentaire'])?></p><?php endif; ?>
        </article>
    <?php endforeach; ?>
    </div>
    <p class="vide" id="ra-don-vide" <?=$dons?'hidden':''?>>Aucun don correspondant.</p>
</section>
<section id="creations"><h2>02. Contrôle et publication</h2><p>Vérifiez les deux photos et l’histoire avant publication.</p><div class="grille deux"><?php foreach($creations as $c):if($c['statut']==='brouillon')continue;?><article class="carte"><?php photos_creation($c);?><div class="interieur"><?php badge($c['statut']);?><h3><?=e($c['nom'])?></h3><small><?=e($c['auteur'].' · '.$c['matiere'])?></small><p><?=nl2br(e($c['description']))?></p><?php if($c['statut']==='soumise'):form('examiner_creation',['id'=>$c['id']]);textarea('commentaire','Consignes si correction','',false);?><div class="actions"><button name="decision" value="valider">Valider et exposer</button><button name="decision" value="corriger" class="secondaire">Demander une correction</button></div></form><?php elseif($c['statut']==='validee'&&!$c['produit_id']):form('publier',['id'=>$c['id']]);selecteur('categorie','Catégorie',$cats);input('prix','Prix de vente en euros');bouton('Mettre en vente (1 pièce)');elseif($c['produit_id']):?><p>Produit #<?=$c['produit_id']?> créé.</p><?php elseif($c['commentaire']):?><p><?=e($c['commentaire'])?></p><?php endif;?></div></article><?php endforeach;?></div></section>
<section id="produits"><h2>03. Catalogue et stocks</h2><details class="carte interieur"><summary>Ajouter un article de seconde main</summary><?php form('produit',['id'=>0,'actif'=>1],true);input('nom','Nom');textarea('description','Description');selecteur('categorie','Catégorie',$cats);input('etat','État','text','Très bon état');input('prix','Prix en euros');input('stock','Stock','number',1);?><label>Photo (facultative, 5 Mo max)<input type="file" name="photo_produit" accept="image/jpeg,image/png,image/webp"></label><?php bouton('Ajouter');?></details><?php foreach(q('SELECT * FROM produits ORDER BY id DESC') as $prod):?><details class="carte interieur"><summary><?=e($prod['nom'])?> · <?=argent((int)$prod['prix_centimes'])?> · <?=$prod['stock']?> en stock</summary><?php form('produit',['id'=>$prod['id']],true);if(!$prod['creation_id']):input('nom','Nom','text',$prod['nom']);textarea('description','Description',$prod['description']);selecteur('categorie','Catégorie',$cats,$prod['categorie_id']);input('etat','État','text',$prod['etat']);?><label>Remplacer la photo<input type="file" name="photo_produit" accept="image/jpeg,image/png,image/webp"></label><?php endif;input('prix','Prix en euros','text',number_format($prod['prix_centimes']/100,2,'.',''));input('stock','Stock','number',$prod['stock']);?><label class="check"><input type="checkbox" name="actif" value="1" <?=$prod['actif']?'checked':''?>> Visible dans le catalogue</label><?php bouton('Enregistrer');?></details><?php endforeach;?></section>
<section id="commandes"><h2>04. Commandes</h2><div class="grille deux"><?php foreach($commandes as $c):?><article class="carte interieur"><?php badge($c['statut']);?><h3>Commande #<?=$c['id']?> · <?=argent((int)$c['total'])?></h3><p><?=e($c['client'].' · '.$c['destination'])?></p><?php foreach(q('SELECT * FROM lignes_commande WHERE commande_id=?',[$c['id']]) as $l):?><p><?=e($l['nom'])?> × <?=$l['quantite']?></p><?php endforeach;if($next=suite_commande($c)){form('commande_statut',['id'=>$c['id'],'statut'=>$next]);bouton('Passer à : '.statut($next));}?></article><?php endforeach;?></div><?php if(!$commandes):?><p class="vide">Aucune commande.</p><?php endif;?></section>
<?php require __DIR__.'/admin_utilisateurs.php'; ?>
<section id="parametres"><h2>06. Référentiels</h2><div class="grille deux"><details class="carte interieur"><summary>Catégories (<?=count($cats)?>)</summary><?php foreach($cats as $c):?><p><?=e($c['nom'])?></p><?php endforeach;form('categorie');input('nom','Nouvelle catégorie');bouton('Ajouter');?></details><details class="carte interieur"><summary>Magasins</summary><?php foreach(q('SELECT * FROM magasins') as $m):?><p><?=e($m['nom'].' · '.$m['ville'])?></p><?php endforeach;form('magasin');foreach(['nom'=>'Nom','adresse'=>'Adresse','ville'=>'Ville','code_postal'=>'Code postal','horaires'=>'Horaires','telephone'=>'Téléphone'] as $k=>$l)input($k,$l);bouton('Ajouter');?></details><details class="carte interieur"><summary>Points relais</summary><?php foreach(q('SELECT * FROM relais') as $r):?><p><?=e($r['nom'])?></p><?php endforeach;form('relais');input('nom','Nom');input('adresse','Adresse');bouton('Ajouter');?></details><details class="carte interieur"><summary>Promotions</summary><?php foreach(q('SELECT * FROM promotions') as $pr):?><p><?=e($pr['code'])?> · <?=$pr['pourcentage']?> % · <?=e($pr['debut'].' / '.$pr['fin'])?></p><?php endforeach;form('promotion');input('code','Code');input('pourcentage','Pourcentage (1 à 80)','number');input('debut','Début','date');input('fin','Fin','date');bouton('Ajouter');?></details></div></section>
<section id="messages"><h2>07. Messages et confirmations</h2><?php foreach(q('SELECT * FROM messages ORDER BY id DESC') as $m):?><article class="carte interieur"><h3><?=e($m['nom'].' · '.$m['email'])?></h3><p><?=nl2br(e($m['contenu']))?></p><?php if(!$m['traite']){form('message_traite',['id'=>$m['id']]);bouton('Marquer comme traité');}else echo '<small>Traité</small>';?></article><?php endforeach;?><details class="carte interieur"><summary>Historique des notifications (50 dernières)</summary><?php foreach(q('SELECT * FROM notifications ORDER BY id DESC LIMIT 50') as $n):?><p><?=e($n['email'].' · '.$n['sujet'])?> <?php badge($n['statut']);?></p><?php endforeach;?></details></section><?php if($role===4):?><section id="journal"><h2>Journal d’administration</h2><div class="carte interieur"><?php foreach(q('SELECT j.*,u.nom FROM journal j LEFT JOIN utilisateurs u ON u.id=j.utilisateur_id ORDER BY j.id DESC LIMIT 50') as $j):?><p><?=e($j['cree_le'].' · '.($j['nom'] ?? 'Compte supprimé').' · '.$j['action'])?></p><?php endforeach;?></div></section><?php endif;?>
</div></div>

<script src="js/admin_retraits.js?v=1" defer></script>

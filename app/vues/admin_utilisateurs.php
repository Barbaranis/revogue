<section id="comptes" class="ra-users">
<h2>05. Gestion des utilisateurs</h2>
<p>Recherchez un compte, filtrez les résultats et gérez les accès.</p>
<details class="carte interieur"><summary>Créer un compte professionnel</summary><?php form('professionnel');input('nom','Nom');input('email','Email','email');input('mdp','Mot de passe (12 caractères minimum)','password');?><label>Rôle<select name="role"><option value="2">Designer</option><?php if($role===4):?><option value="3">Administrateur</option><?php endif;?></select></label><?php bouton('Créer le compte');?></details>
<?php
// Filtres GET : aucune modification de données.
$ug = static fn($k,$default='') => is_string($_GET[$k] ?? null) ? $_GET[$k] : $default;
$group = $ug('groupe','clients');
$groups = ['clients'=>['Clients','u.role_id = 1'], 'designers'=>['Designers','u.role_id = 2'], 'admins'=>['Administrateurs','u.role_id IN (3,4)']];
if (!isset($groups[$group])) $group='clients';
$search = trim($ug('utilisateur'));
$sort = $ug('tri') === 'desc' ? 'desc' : 'asc';
$state = $ug('etat_compte','tous');
if (!in_array($state,['tous','1','0'],true)) $state='tous';
$where = $groups[$group][1]; $params=[];
if ($search !== '') { $where .= ' AND (u.nom LIKE ? OR u.email LIKE ?)'; $params[]='%'.$search.'%'; $params[]='%'.$search.'%'; }
if ($state !== 'tous') { $where .= ' AND u.actif = ?'; $params[]=(int)$state; }
$total=(int)q('SELECT COUNT(*) FROM utilisateurs u WHERE '.$where,$params)->fetchColumn();
$pages=max(1,(int)ceil($total/20));
$page=max(1,min($pages,(int)$ug('page_utilisateurs','1'))); $offset=($page-1)*20;
$rows=q('SELECT u.id,u.nom,u.email,u.actif,u.role_id,r.nom AS role_nom FROM utilisateurs u JOIN roles r ON r.id=u.role_id WHERE '.$where.' ORDER BY u.nom '.($sort==='desc'?'DESC':'ASC').',u.id ASC LIMIT 20 OFFSET '.$offset,$params)->fetchAll();
$counts=[]; foreach($groups as $key=>$info) $counts[$key]=(int)q('SELECT COUNT(*) FROM utilisateurs u WHERE '.$info[1])->fetchColumn();
// Conserve la route existante et les filtres dans les liens.
$base=explode('#',url('admin'),2)[0];
$makeLink=static function($changes=[]) use($base,$group,$search,$sort,$state){return $base.(strpos($base,'?')===false?'?':'&').http_build_query(array_merge(['groupe'=>$group,'utilisateur'=>$search,'tri'=>$sort,'etat_compte'=>$state,'page_utilisateurs'=>1],$changes)).'#comptes';};
parse_str((string)parse_url($base,PHP_URL_QUERY),$routeParams);
?>
<nav class="ru-tabs" aria-label="Catégories de comptes">
<?php foreach($groups as $key=>$info): ?>
<a class="ru-tab <?=$group===$key?'ru-active':''?>" href="<?=e($makeLink(['groupe'=>$key,'utilisateur'=>'']))?>" <?=$group===$key?'aria-current="page"':''?>><strong><?=$counts[$key]?></strong><?=e($info[0])?></a>
<?php endforeach; ?>
</nav>
<form method="get" action="<?=e(explode('?',$base,2)[0])?>#comptes" class="ru-filters">
<?php foreach($routeParams as $k=>$val): if(is_scalar($val)&&!in_array($k,['groupe','utilisateur','tri','etat_compte','page_utilisateurs'],true)): ?>
<input type="hidden" name="<?=e($k)?>" value="<?=e((string)$val)?>">
<?php endif; endforeach; ?>
<input type="hidden" name="groupe" value="<?=e($group)?>">
<label>Rechercher<input type="search" name="utilisateur" value="<?=e($search)?>" placeholder="Nom ou adresse e-mail"></label>
<label>Ordre alphabétique<select name="tri"><option value="asc" <?=$sort==='asc'?'selected':''?>>A à Z</option><option value="desc" <?=$sort==='desc'?'selected':''?>>Z à A</option></select></label>
<label>Statut<select name="etat_compte"><?php foreach(['tous'=>'Tous','1'=>'Actifs','0'=>'Désactivés'] as $k=>$v):?><option value="<?=$k?>" <?=$state===(string)$k?'selected':''?>><?=e($v)?></option><?php endforeach;?></select></label>
<button type="submit">Rechercher</button><a href="<?=e($makeLink(['utilisateur'=>'','tri'=>'asc','etat_compte'=>'tous']))?>">Réinitialiser</a>
</form>
<p class="ru-count"><?=$total?> compte(s) trouvé(s)</p>
<div class="ru-table-wrap"><table class="ru-table"><thead><tr><th>Utilisateur</th><th>Rôle</th><th>Statut</th><th>Actions</th></tr></thead><tbody>
<?php foreach($rows as $v): ?>
<tr><td><strong><?=e($v['nom'])?></strong><small><?=e($v['email'])?></small></td><td><?=e($v['role_nom'])?></td><td><span class="ru-status <?=$v['actif']?'ru-on':'ru-off'?>"><?=$v['actif']?'Actif':'Désactivé'?></span></td><td class="ru-actions">
<?php $allowed=(int)$v['role_id']<$role && (int)$v['id']!==(int)$u['id']; ?>
<?php if($allowed): ?>
<a href="<?=e($makeLink(['profil'=>$v['id'],'page_utilisateurs'=>$page]))?>">Voir le profil</a>
<a href="<?=e($makeLink(['modifier'=>$v['id'],'page_utilisateurs'=>$page]))?>">Modifier</a>
<?php form('compte_etat',['id'=>$v['id']]); bouton($v['actif']?'Désactiver':'Réactiver','secondaire'); ?>
<a class="ru-danger" href="<?=e($makeLink(['supprimer'=>$v['id'],'page_utilisateurs'=>$page]))?>">Supprimer</a>
<?php else: ?><small>Compte protégé</small><?php endif; ?>
</td></tr>
<?php endforeach; if(!$rows): ?><tr><td colspan="4">Aucun utilisateur trouvé.</td></tr><?php endif; ?>
</tbody></table></div>
<nav class="ru-pages" aria-label="Pagination des utilisateurs"><?php if($page>1):?><a href="<?=e($makeLink(['page_utilisateurs'=>$page-1]))?>">← Précédent</a><?php endif;?><span>Page <?=$page?> sur <?=$pages?></span><?php if($page<$pages):?><a href="<?=e($makeLink(['page_utilisateurs'=>$page+1]))?>">Suivant →</a><?php endif;?></nav>
<?php
foreach(['profil'=>'admin_profil.php','modifier'=>'admin_modifier_utilisateur.php','supprimer'=>'admin_supprimer_utilisateur.php'] as $mode=>$file){
 if(!isset($_GET[$mode])) continue;
 $id=filter_var($_GET[$mode],FILTER_VALIDATE_INT);
 $cible=$id ? q('SELECT u.id,u.nom,u.email,u.actif,u.role_id,r.nom AS role_nom FROM utilisateurs u JOIN roles r ON r.id=u.role_id WHERE u.id=?',[$id])->fetch():false;
 if(!$cible || (int)$cible['role_id'] >= $role || (int)$cible['id']===(int)$u['id']) { echo '<p>Compte inaccessible.</p>'; break; }
 require __DIR__.'/'.$file; break;
}
?>
</section>

<?php
if (!defined('REVOGUE_ENTRY')) exit;
// Seules les commandes du client connecté sont consultées.
$cs = q('SELECT * FROM commandes WHERE utilisateur_id=? ORDER BY id DESC', [(int)$u['id']])->fetchAll();
$receptions = ['domicile'=>'Livraison à domicile','relais'=>'Point relais','magasin'=>'Retrait en magasin'];
?>
<link rel="stylesheet" href="css/commandes.css?v=1">
<section class="rv-commandes">
<nav class="ro-nav"><a href="<?=e(url('accueil'))?>">Accueil</a> / <a href="<?=e(url('compte'))?>">Mon compte</a> / Mes commandes</nav>
<header class="ro-header"><span class="ro-eyebrow">MON ESPACE REVOGUE</span><h1>Mes commandes.</h1><p>Retrouvez vos achats et suivez leur préparation, étape par étape.</p></header>
<div class="ro-layout"><div>
<?php if (!$cs): ?>
<div class="ro-card ro-empty"><h2>Aucune commande pour le moment.</h2><p>Découvrez nos pièces et donnez-leur une seconde vie.</p><a class="ro-btn" href="<?=e(url('catalogue'))?>">Explorer la boutique</a></div>
<?php endif; ?>
<?php foreach ($cs as $c):
// Les lignes conservent les prix et noms enregistrés lors de l'achat.
$lignes = q('SELECT * FROM lignes_commande WHERE commande_id=?', [(int)$c['id']])->fetchAll();
$retrait = ($c['reception'] ?? '') === 'magasin';
$etapes = ['confirmee'=>'Confirmée','preparation'=>'En préparation',($retrait?'pret':'expedie')=>($retrait?'Prête au retrait':'Expédiée'),'livree'=>'Terminée'];
$rang = array_search($c['statut'], array_keys($etapes), true);
$date = strtotime($c['cree_le']);
?>
<article class="ro-card">
<div class="ro-top"><div><span class="ro-eyebrow">COMMANDE N°<?= (int)$c['id'] ?></span><h2>Commande #<?= (int)$c['id'] ?></h2><p>Passée le <?=e($date !== false ? date('d/m/Y à H:i',$date) : $c['cree_le'])?></p></div><span class="ro-status" data-etat="<?=e($c['statut'])?>"><?=e(statut($c['statut']))?></span></div>
<?php if ($rang !== false): ?><ol class="ro-progress" aria-label="Suivi de la commande">
<?php foreach (array_values($etapes) as $n=>$libelle): ?><li class="<?= $n <= $rang ? 'ro-done' : '' ?>" <?= $n === $rang ? 'aria-current="step"' : '' ?>><span><?= $n <= $rang ? '✓' : $n+1 ?></span><small><?=e($libelle)?></small></li><?php endforeach; ?></ol><?php endif; ?>
<div class="ro-destination"><span class="ro-eyebrow">RÉCEPTION</span><h3><?=e($receptions[$c['reception'] ?? ''] ?? 'Destination')?></h3><p><?=e($c['destination'])?></p></div>
<h3 class="ro-heading">Articles commandés</h3>
<?php foreach ($lignes as $l): ?><div class="ro-item"><div class="ro-icon" aria-hidden="true">♻</div><div><strong><?=e($l['nom'])?></strong><small>Quantité : <?= (int)$l['quantite'] ?> · <?=argent((int)$l['prix_centimes'])?> / pièce</small></div><strong><?=argent((int)$l['prix_centimes']*(int)$l['quantite'])?></strong></div><?php endforeach; ?>
<div class="ro-totals"><div><span>Articles</span><strong><?=argent((int)$c['sous_total'])?></strong></div><div><span>Réduction</span><strong><?=argent((int)$c['reduction'])?></strong></div><div><span>Frais de réception</span><strong><?=argent((int)$c['frais'])?></strong></div><div class="ro-total"><span>Total</span><strong><?=argent((int)$c['total'])?></strong></div></div>
<div class="ro-note">Paiement simulé : aucun débit bancaire. Consultez vos notifications dans <a href="<?=e(url('compte'))?>">Mon compte</a>.</div>
</article>
<?php endforeach; ?>
</div><aside class="ro-card ro-side"><span class="ro-eyebrow">VOTRE HISTORIQUE</span><h2><?=count($cs)?> commande(s)</h2><p>Merci de participer à une mode plus circulaire.</p><hr><h3>Vos confirmations</h3><p>Adresse e-mail du compte :</p><strong class="ro-email"><?=e($u['email'])?></strong><p>Les confirmations disponibles sont consultables dans votre espace personnel.</p><a class="ro-btn" href="<?=e(url('compte'))?>">Mon compte</a><a class="ro-link" href="<?=e(url('catalogue'))?>">Continuer mes achats →</a></aside></div>
</section>

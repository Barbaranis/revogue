<?php
if (!defined('REVOGUE_ENTRY')) exit;
$items = panier((int)$u['id']);
$total = $items ? total_panier($items) : 0;
?>
<link rel="stylesheet" href="css/checkout.css?v=1">
<section class="rv-checkout" data-total="<?= (int)$total ?>">
<nav class="ck-fil"><a href="<?=e(url('accueil'))?>">Accueil</a> / <a href="<?=e(url('panier'))?>">Panier</a> / Commande</nav>
<span class="ck-eyebrow">VOTRE ACHAT RESPONSABLE</span>
<h1>Finaliser la commande.</h1>
<div class="ck-etapes"><a href="<?=e(url('panier'))?>">✓ Panier</a><span class="ck-active" aria-current="step">02 Réception et paiement</span><span>03 Confirmation</span></div>
<?php if (!$items): ?>
<div class="ck-card"><h2>Votre panier est vide.</h2><a href="<?=e(url('catalogue'))?>">Explorer la boutique →</a></div>
<?php else: ?>
<div class="ck-layout">
<div class="ck-main">
<?php form('checkout',['reference'=>bin2hex(random_bytes(16))]); ?>
<section class="ck-card"><span class="ck-eyebrow">ÉTAPE 01</span><h2>Mode de réception.</h2><p>Choisissez comment recevoir vos articles.</p>
<div class="ck-modes">
<?php foreach (['domicile'=>['⌂','À domicile','5,99 €'],'relais'=>['□','Point relais','3,99 €'],'magasin'=>['♧','En magasin','Gratuit']] as $mode=>$info): ?>
<label class="ck-mode"><input type="radio" name="reception" value="<?=e($mode)?>" <?=$mode==='domicile'?'checked':''?>><span class="ck-mode-icon" aria-hidden="true"><?=e($info[0])?></span><strong><?=e($info[1])?></strong><small><?=e($info[2])?></small></label>
<?php endforeach; ?>
</div>
<div class="ck-fields" data-ck-mode="domicile"><label for="ck-adresse">Adresse complète</label><textarea id="ck-adresse" name="adresse" rows="4" placeholder="Numéro, rue, code postal, ville, complément d’adresse" required></textarea></div>
<div class="ck-fields" data-ck-mode="relais" hidden><?php selecteur('relais','Choisissez votre point relais',q('SELECT id,nom FROM relais WHERE actif=1 ORDER BY nom')->fetchAll()); ?></div>
<div class="ck-fields" data-ck-mode="magasin" hidden><?php selecteur('magasin','Choisissez votre magasin',q('SELECT id,nom FROM magasins WHERE actif=1 ORDER BY nom')->fetchAll()); ?></div>
</section>
<section class="ck-card"><span class="ck-eyebrow">ÉTAPE 02</span><h2>Un avantage supplémentaire.</h2><p>Votre code promotionnel sera vérifié lors de la confirmation.</p><?php input('code','Code promotionnel (facultatif)','text','',false); ?></section>
<section class="ck-card"><span class="ck-eyebrow">ÉTAPE 03</span><h2>Paiement simulé.</h2><div class="ck-notice">Mode démonstration : aucun paiement réel, aucune donnée bancaire demandée.</div><label>Résultat de la simulation<select name="simulation"><option value="accepte">Simuler un paiement accepté</option><option value="refuse">Simuler un paiement refusé</option></select></label></section>
<button class="ck-submit" type="submit">Confirmer ma commande <span>→</span></button>
</form>
</div>
<aside class="ck-card ck-resume"><span class="ck-eyebrow">VOTRE SÉLECTION</span><h2>Récapitulatif.</h2>
<?php foreach($items as $i): ?>
<div class="ck-article"><img src="<?=e(image_produit($i))?>" alt="<?=e($i['nom'])?>"><div><strong><?=e($i['nom'])?></strong><small>Quantité : <?=(int)$i['quantite']?></small></div><b><?=argent((int)$i['prix_centimes']*(int)$i['quantite'])?></b></div>
<?php endforeach; ?>
<div class="ck-line"><span>Sous-total</span><strong><?=argent($total)?></strong></div>
<div class="ck-line"><span>Réception</span><strong id="ck-frais">5,99 €</strong></div>
<div class="ck-line ck-total"><span>Total estimé</span><strong id="ck-total"><?=argent($total+599)?></strong></div>
<p class="ck-muted">Hors éventuelle réduction. Le montant définitif est calculé par le serveur.</p>
<a href="<?=e(url('panier'))?>">← Modifier mon panier</a>
<div class="ck-notice">♻ Merci de donner une seconde vie à vos articles.</div>
</aside></div>
<script src="js/checkout.js?v=1" defer></script>
<?php endif; ?>
</section>

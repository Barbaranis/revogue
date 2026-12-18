<?php
/** Revogue - Finalisation de commande et aperçu des promotions. */
if (!defined('REVOGUE_ENTRY')) { http_response_code(403); exit; }
$items = panier((int)$u['id']);
$total = $items ? total_panier($items) : 0;

// Les offres sont lues en base, jamais codées en dur.
$ckPromotions = [];
$ckPromoDisponible = true;
if ($items) {
    try {
        $ckOffres = q('SELECT code, pourcentage FROM promotions WHERE actif=1 AND CURRENT_DATE BETWEEN debut AND fin AND pourcentage BETWEEN 1 AND 80')->fetchAll();
        foreach ($ckOffres as $ckOffre) {
            $ckPromotions[] = ['code' => strtoupper(trim((string)$ckOffre['code'])), 'pourcentage' => (int)$ckOffre['pourcentage']];
        }
    } catch (Throwable $x) {
        error_log('[Revogue checkout promotions] ' . $x->getMessage());
        $ckPromoDisponible = false;
    }
}
$ckFrais = ['domicile'=>frais('domicile'), 'relais'=>frais('relais'), 'magasin'=>frais('magasin')];
// Repérer les fichiers publics, y compris sur un hébergement Linux.
$ckRoots = [dirname($_SERVER['SCRIPT_FILENAME'] ?? ''), __DIR__ . '/../../public', rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/\\')];
$ckAsset = static function (array $paths) use ($ckRoots): array {
    foreach ($ckRoots as $root) {
        if ($root === '' || $root === '.') continue;
        foreach ($paths as $path) {
            $file = $root . '/' . $path;
            if (is_file($file)) return [$path, (string) filemtime($file)];
        }
    }
    return [$paths[0], 'promo-v3'];
};
[$ckCss, $ckCssVersion] = $ckAsset(['CSS/checkout.css', 'css/checkout.css']);
[$ckJs, $ckVersion] = $ckAsset(['JS/checkout.js', 'js/checkout.js']);
?>
<link rel="stylesheet" href="<?=e($ckCss)?>?v=<?=e($ckCssVersion)?>">
<style>
.rv-checkout .ck-promo-entry{display:flex;align-items:stretch;gap:12px;margin:10px 0}
.rv-checkout .ck-promo-entry input{flex:1;min-width:0;margin:0;text-transform:uppercase}
.rv-checkout .ck-promo-apply{flex:0 0 auto;min-height:48px;padding:12px 20px;border:1px solid #315e4d;border-radius:10px;background:#315e4d;color:#fff;font:600 14px/1.4 'DM Sans',Arial,sans-serif;cursor:pointer}
.rv-checkout .ck-promo-apply:hover{background:#24382e}
.rv-checkout .ck-promo-apply:focus-visible{outline:3px solid #ad654b;outline-offset:3px}
.rv-checkout .ck-promo-message{font-size:14px;min-height:1.5em;margin:8px 0;overflow-wrap:anywhere}
.rv-checkout .ck-promo-message[data-state="valid"]{color:#245b3c}
.rv-checkout .ck-promo-message[data-state="invalid"]{color:#a12727}
.rv-checkout .ck-promo-message[data-state="pending"]{color:#625341}
.rv-checkout #ck-remise-row{color:#245b3c}
.rv-checkout [hidden]{display:none!important}
@media(max-width:520px){.rv-checkout .ck-promo-entry{flex-direction:column}.rv-checkout .ck-promo-apply{width:100%}}
</style>
<section class="rv-checkout" data-total="<?= (int)$total ?>"
    data-promotions="<?= e(json_encode($ckPromotions, JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR)) ?>"
    data-promotions-ready="<?= $ckPromoDisponible ? '1' : '0' ?>"
    data-frais="<?= e(json_encode($ckFrais, JSON_THROW_ON_ERROR)) ?>">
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
            <section class="ck-card">
                <span class="ck-eyebrow">ÉTAPE 01</span><h2>Mode de réception.</h2><p>Choisissez comment recevoir vos articles.</p>
                <div class="ck-modes">
                <?php foreach (['domicile'=>['⌂','À domicile'],'relais'=>['□','Point relais'],'magasin'=>['♧','En magasin']] as $mode=>$info): ?>
                    <label class="ck-mode"><input type="radio" name="reception" value="<?=e($mode)?>" <?=$mode==='domicile'?'checked':''?>><span class="ck-mode-icon" aria-hidden="true"><?=e($info[0])?></span><strong><?=e($info[1])?></strong><small><?=$ckFrais[$mode] ? argent($ckFrais[$mode]) : 'Gratuit'?></small></label>
                <?php endforeach; ?>
                </div>
                <div class="ck-fields" data-ck-mode="domicile"><label for="ck-adresse">Adresse complète</label><textarea id="ck-adresse" name="adresse" rows="4" placeholder="Numéro, rue, code postal, ville, complément d’adresse" required></textarea></div>
                <div class="ck-fields" data-ck-mode="relais" hidden><?php selecteur('relais','Choisissez votre point relais',q('SELECT id,nom FROM relais WHERE actif=1 ORDER BY nom')->fetchAll()); ?></div>
                <div class="ck-fields" data-ck-mode="magasin" hidden><?php selecteur('magasin','Choisissez votre magasin',q('SELECT id,nom FROM magasins WHERE actif=1 ORDER BY nom')->fetchAll()); ?></div>
            </section>
            <section class="ck-card">
                <span class="ck-eyebrow">ÉTAPE 02</span><h2>Un avantage supplémentaire.</h2>
                <p>Un code par commande, valable sur les articles hors frais de réception.</p>
                <label for="ck-code">Code promotionnel (facultatif)</label>
                <div class="ck-promo-entry">
                    <input id="ck-code" name="code" type="text" maxlength="30" placeholder="Votre code promotionnel" autocomplete="off" autocapitalize="characters" spellcheck="false" aria-describedby="ck-promo-message">
                    <button class="ck-promo-apply" id="ck-appliquer" type="button">Appliquer</button>
                </div>
                <p class="ck-promo-message" id="ck-promo-message" role="status" aria-live="polite">Saisissez votre code : la réduction s’affiche automatiquement.</p>
                <noscript><p>La réduction sera calculée par le serveur lors de la confirmation. JavaScript est nécessaire pour l'aperçu et le choix dynamique de réception.</p></noscript>
            </section>
            <section class="ck-card"><span class="ck-eyebrow">ÉTAPE 03</span><h2>Paiement simulé.</h2><div class="ck-notice">Mode démonstration : aucun paiement réel, aucune donnée bancaire demandée.</div><label>Résultat de la simulation<select name="simulation"><option value="accepte">Simuler un paiement accepté</option><option value="refuse">Simuler un paiement refusé</option></select></label></section>
            <button class="ck-submit" type="submit">Confirmer ma commande <span>→</span></button>
            </form>
        </div>
        <aside class="ck-card ck-resume"><span class="ck-eyebrow">VOTRE SÉLECTION</span><h2>Récapitulatif.</h2>
            <?php foreach($items as $i): ?>
                <div class="ck-article"><img src="<?=e(image_produit($i))?>" alt="<?=e($i['nom'])?>"><div><strong><?=e($i['nom'])?></strong><small>Quantité : <?=(int)$i['quantite']?></small></div><b><?=argent((int)$i['prix_centimes']*(int)$i['quantite'])?></b></div>
            <?php endforeach; ?>
            <div class="ck-line"><span>Sous-total</span><strong><?=argent($total)?></strong></div>
            <div class="ck-line" id="ck-remise-row" hidden><span id="ck-remise-label">Réduction</span><strong id="ck-remise">0,00 €</strong></div>
            <div class="ck-line"><span>Réception</span><strong id="ck-frais"><?=$ckFrais['domicile']?argent($ckFrais['domicile']):'Gratuit'?></strong></div>
            <div class="ck-line ck-total"><span>Total estimé</span><strong id="ck-total"><?=argent($total+$ckFrais['domicile'])?></strong></div>
            <p class="ck-muted">Le serveur revérifie le code, les prix et les stocks à la confirmation. L'aperçu ne constitue pas une validation définitive.</p>
            <a href="<?=e(url('panier'))?>">← Modifier mon panier</a>
            <div class="ck-notice">♻ Merci de donner une seconde vie à vos articles.</div>
        </aside>
    </div>
    <script src="<?=e($ckJs)?>?v=<?=e((string)$ckVersion)?>" defer></script>
    <?php endif; ?>
</section>

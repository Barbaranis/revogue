<?php
/**
 * REVOGUE — Galerie des designers
 * Vue publique : lecture des créations validées, sans écriture en base.
 * Recherche, filtres, tri et comparaison avant/après.
 * À placer dans app/vues/galerie.php.
 */
if (!defined('REVOGUE_ENTRY')) {
    http_response_code(403);
    exit;
}

// 1. Récupération des créations et des éventuels produits associés.
$rvCreations = [];
$rvErreurGalerie = false;
try {
    $rvCreations = q(
        "SELECT c.*, COALESCE(u.nom, 'Designer non renseigné') AS auteur,
                p.id AS produit_id, p.stock, p.actif, p.prix_centimes
         FROM creations c
         LEFT JOIN utilisateurs u ON u.id = c.designer_id
         LEFT JOIN produits p ON p.creation_id = c.id
         WHERE c.statut = 'validee'
         ORDER BY c.modifie_le DESC, c.id DESC"
    )->fetchAll();
} catch (Throwable $rvException) {
    error_log('[Revogue galerie] ' . $rvException->getMessage());
    $rvErreurGalerie = true;
}

// 2. Une création est achetable uniquement si son produit est actif et en stock.
$rvAchetable = static function (array $creation): bool {
    return (int) ($creation['produit_id'] ?? 0) > 0
        && (int) ($creation['actif'] ?? 0) === 1
        && (int) ($creation['stock'] ?? 0) > 0;
};
$rvNombre = count($rvCreations);
$rvDisponibles = count(array_filter($rvCreations, $rvAchetable));
$rvPluriel = static fn(int $n): string => $n === 1 ? '' : 's';

// 3. Préparer les filtres à partir des données réelles de la galerie.
$rvOptions = static function (array $lignes, string $champ): array {
    $valeurs = [];
    foreach ($lignes as $ligne) {
        $valeur = trim((string) ($ligne[$champ] ?? ''));
        if ($valeur !== '') {
            $valeurs[] = $valeur;
        }
    }
    $valeurs = array_values(array_unique($valeurs));
    natcasesort($valeurs);
    return array_values($valeurs);
};
$rvDesigners = $rvOptions($rvCreations, 'auteur');
$rvMatieres = $rvOptions($rvCreations, 'matiere');

// Les paramètres GET ne sont jamais injectés dans une requête SQL.
$rvParam = static function (string $cle): string {
    $valeur = $_GET[$cle] ?? '';
    return is_string($valeur) && strlen($valeur) <= 500 && preg_match('//u', $valeur)
        ? trim($valeur) : '';
};
$rvRecherche = $rvParam('recherche');
$rvDesigner = $rvParam('designer');
$rvMatiere = $rvParam('matiere');
$rvDisponibilite = $rvParam('disponibilite');
$rvTri = $rvParam('tri');
if (!in_array($rvDesigner, $rvDesigners, true)) $rvDesigner = '';
if (!in_array($rvMatiere, $rvMatieres, true)) $rvMatiere = '';
if (!in_array($rvDisponibilite, ['vente', 'exposition'], true)) $rvDisponibilite = '';
if (!in_array($rvTri, ['recent', 'ancien', 'az', 'vente'], true)) $rvTri = 'recent';

// Recherche insensible aux accents français, sans extension PHP obligatoire.
$rvNormaliser = static function (string $texte): string {
    return strtolower(strtr($texte, [
        'À'=>'a','Â'=>'a','Ä'=>'a','à'=>'a','â'=>'a','ä'=>'a',
        'É'=>'e','È'=>'e','Ê'=>'e','Ë'=>'e','é'=>'e','è'=>'e','ê'=>'e','ë'=>'e',
        'Î'=>'i','Ï'=>'i','î'=>'i','ï'=>'i','Ô'=>'o','Ö'=>'o','ô'=>'o','ö'=>'o',
        'Ù'=>'u','Û'=>'u','Ü'=>'u','ù'=>'u','û'=>'u','ü'=>'u','Ç'=>'c','ç'=>'c',
        'Œ'=>'oe','œ'=>'oe','Æ'=>'ae','æ'=>'ae','’'=>"'", 'Ÿ'=>'y','ÿ'=>'y'
    ]));
};
$rvMots = preg_split('/\s+/u', $rvNormaliser($rvRecherche), -1, PREG_SPLIT_NO_EMPTY) ?: [];
$rvResultats = array_values(array_filter($rvCreations, static function (array $c) use (
    $rvDesigner, $rvMatiere, $rvDisponibilite, $rvMots, $rvNormaliser, $rvAchetable
): bool {
    if ($rvDesigner !== '' && trim((string) $c['auteur']) !== $rvDesigner) return false;
    if ($rvMatiere !== '' && trim((string) $c['matiere']) !== $rvMatiere) return false;
    if ($rvDisponibilite === 'vente' && !$rvAchetable($c)) return false;
    if ($rvDisponibilite === 'exposition' && $rvAchetable($c)) return false;
    $texte = $rvNormaliser(implode(' ', [
        $c['nom'] ?? '', $c['auteur'] ?? '', $c['matiere'] ?? '', $c['description'] ?? ''
    ]));
    foreach ($rvMots as $mot) {
        if (!str_contains($texte, $mot)) return false;
    }
    return true;
}));
if ($rvTri === 'ancien') {
    $rvResultats = array_reverse($rvResultats);
} elseif ($rvTri === 'az') {
    usort($rvResultats, static fn(array $a, array $b): int =>
        strnatcmp($rvNormaliser((string) $a['nom']), $rvNormaliser((string) $b['nom']))
        ?: ((int) $b['id'] <=> (int) $a['id']));
} elseif ($rvTri === 'vente') {
    usort($rvResultats, static fn(array $a, array $b): int =>
        ((int) $rvAchetable($b) <=> (int) $rvAchetable($a))
        ?: strcmp((string) $b['modifie_le'], (string) $a['modifie_le'])
        ?: ((int) $b['id'] <=> (int) $a['id']));
}
$rvFiltreActif = $rvRecherche !== '' || $rvDesigner !== '' || $rvMatiere !== '' || $rvDisponibilite !== '' || $rvTri !== 'recent';

// 4. Mettre à la une la création disponible la plus récente ayant deux photos.
// À défaut, prendre la dernière création illustrée, sans inventer de contenu.
$rvUne = null;
foreach ($rvCreations as $c) {
    if (empty($c['photo_avant']) || empty($c['photo_apres'])) continue;
    if ($rvUne === null) $rvUne = $c;
    if ($rvAchetable($c)) { $rvUne = $c; break; }
}

// 5. Les photos passent toujours par le contrôleur sécurisé déjà en place.
$rvPhoto = static fn(array $c, string $vue): string => url('photo', ['id' => (int) $c['id'], 'vue' => $vue]);
$rvAfficherPhotos = static function (array $c) use ($rvPhoto): void { ?>
    <div class="rvg-photos">
        <?php foreach (['avant' => 'Avant', 'apres' => 'Après'] as $vue => $label): ?>
            <figure class="rvg-photo">
                <?php if (!empty($c['photo_' . $vue])): ?>
                    <a href="<?= e($rvPhoto($c, $vue)) ?>" aria-label="<?= e('Agrandir la photo ' . strtolower($label) . ' : ' . $c['nom']) ?>">
                        <img src="<?= e($rvPhoto($c, $vue)) ?>" alt="<?= e($label . ' : ' . $c['nom']) ?>" loading="lazy" decoding="async">
                    </a>
                <?php else: ?>
                    <div class="rvg-photo-missing">Photo non disponible</div>
                <?php endif; ?>
                <figcaption><?= e($label) ?></figcaption>
            </figure>
        <?php endforeach; ?>
    </div>
<?php };
$rvPrix = static fn(array $c): string => number_format((int) ($c['prix_centimes'] ?? 0) / 100, 2, ',', ' ') . ' €';
?>
<style>
/* Styles isolés : aucun changement sur le header, le footer ou les autres pages. */
.rv-gallery{--forest:#254737;--deep:#183528;--cream:#f6f3eb;--paper:#fffdf8;--ink:#24362c;--muted:#607066;--line:#dce1d7;--clay:#a65f46;--serif:'Playfair Display',Georgia,serif;--sans:'DM Sans',system-ui,sans-serif;color:var(--ink);font-family:var(--sans);width:min(100%,1440px);margin:0 auto;padding:clamp(16px,3vw,44px);box-sizing:border-box;line-height:1.55}
.rv-gallery *, .rv-gallery *::before,.rv-gallery *::after{box-sizing:border-box}
.rv-gallery [hidden]{display:none!important}
.rv-gallery h1,.rv-gallery h2,.rv-gallery h3,.rv-gallery p,.rv-gallery figure{margin:0}
.rv-gallery h1,.rv-gallery h2,.rv-gallery h3{font-family:var(--serif);font-weight:500;line-height:1.13;color:inherit;letter-spacing:-.025em}
.rv-gallery a{color:inherit;text-decoration:none}
.rv-gallery :is(a,button,input,select):focus-visible{outline:3px solid #b66b4e;outline-offset:4px}
.rv-gallery .rvg-crumb{display:flex;align-items:center;gap:12px;font-size:.81rem;color:var(--muted);margin:0 0 22px}
.rv-gallery .rvg-crumb a:hover{text-decoration:underline}
.rv-gallery .rvg-kicker{display:block;font-size:.69rem;font-weight:750;letter-spacing:.17em;line-height:1.6;text-transform:uppercase}
.rv-gallery .rvg-hero{display:grid;grid-template-columns:1.1fr .9fr;min-height:400px;border-radius:22px;overflow:hidden;background:var(--deep);color:var(--paper)}
.rv-gallery .rvg-hero-copy{display:flex;flex-direction:column;justify-content:center;align-items:flex-start;padding:clamp(30px,5.2vw,82px);gap:22px}
.rv-gallery .rvg-hero-copy .rvg-kicker{color:#d5c6a9}
.rv-gallery .rvg-hero h1{font-size:clamp(2.8rem,5.6vw,5.6rem)}
.rv-gallery .rvg-hero h1 span{color:#d7ad8a}
.rv-gallery .rvg-hero-copy p{color:#e1e9df;max-width:49ch;font-size:clamp(.98rem,1.3vw,1.13rem)}
.rv-gallery .rvg-hero-art{background:var(--cream);color:var(--forest);display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;padding:clamp(22px,3.8vw,52px);gap:18px}
.rv-gallery .rvg-art-pair{display:grid;grid-template-columns:1fr auto 1fr;gap:12px;align-items:center;width:100%;max-width:500px}
.rv-gallery .rvg-art-pair>div{background:var(--paper);border:1px solid var(--line);border-radius:12px;padding:12px;min-width:0}
.rv-gallery .rvg-art-pair img{display:block;width:100%;height:clamp(90px,13vw,180px);object-fit:contain}
.rv-gallery .rvg-art-pair div span{display:block;font-size:.59rem;letter-spacing:.10em;font-weight:750;margin:8px 0 3px}
.rv-gallery .rvg-art-arrow{font-size:1.7rem;color:var(--clay)}
.rv-gallery .rvg-hero-art p{font:italic 1.2rem/1.35 var(--serif)}
.rv-gallery .rvg-hero-art small{font-size:.72rem;color:var(--muted)}
.rv-gallery .rvg-button,.rv-gallery .rvg-outline{display:inline-flex;align-items:center;justify-content:center;gap:12px;padding:12px 19px;border:1px solid var(--forest);border-radius:7px;min-height:44px;background:var(--forest);color:#fff;font:650 .83rem/1.4 var(--sans);text-align:center;cursor:pointer;transition:background .2s,transform .2s,color .2s;white-space:normal}
.rv-gallery .rvg-button:hover{background:var(--deep);transform:translateY(-2px)}
.rv-gallery .rvg-button.rvg-light{color:var(--deep);background:var(--paper);border-color:var(--paper)}
.rv-gallery .rvg-button.rvg-light:hover{background:#e8dfcc}
.rv-gallery .rvg-outline{background:transparent;color:inherit;border-color:currentColor}
.rv-gallery .rvg-outline:hover{background:rgba(127,127,127,.1)}
.rv-gallery .rvg-values{display:grid;grid-template-columns:repeat(3,1fr);gap:0;margin:30px 0 clamp(44px,6vw,80px);border-block:1px solid var(--line)}
.rv-gallery .rvg-values article{display:flex;gap:16px;align-items:flex-start;padding:26px clamp(14px,2.4vw,36px)}
.rv-gallery .rvg-values article+article{border-left:1px solid var(--line)}
.rv-gallery .rvg-values article>span{font-size:.78rem;color:var(--clay);font-weight:750;padding-top:4px}
.rv-gallery .rvg-values h2{font-size:1.36rem;margin-bottom:7px}
.rv-gallery .rvg-values p{font-size:.85rem;color:var(--muted)}
.rv-gallery .rvg-feature{display:grid;grid-template-columns:minmax(0,1.15fr) minmax(0,.85fr);border:1px solid var(--line);background:var(--paper);border-radius:18px;overflow:hidden;margin-bottom:clamp(48px,7vw,86px)}
.rv-gallery .rvg-feature-media{padding:clamp(16px,2.5vw,28px);background:#e9e9df;min-width:0;display:flex;flex-direction:column;justify-content:center;gap:12px}
.rv-gallery .rvg-feature-copy{padding:clamp(24px,4vw,54px);display:flex;flex-direction:column;align-items:flex-start;justify-content:center;gap:17px;min-width:0;overflow-wrap:anywhere}
.rv-gallery .rvg-feature-copy .rvg-kicker,.rv-gallery .rvg-heading .rvg-kicker{color:var(--clay)}
.rv-gallery .rvg-feature h2{font-size:clamp(2rem,3.4vw,3.2rem)}
.rv-gallery .rvg-feature-copy p{color:var(--muted);font-size:.95rem}
.rv-gallery .rvg-feature-copy .rvg-description{display:-webkit-box;-webkit-line-clamp:4;-webkit-box-orient:vertical;overflow:hidden}
.rv-gallery .rvg-feature .rvg-photos{gap:9px}
.rv-gallery .rvg-feature .rvg-photo{aspect-ratio:3/4}
.rv-gallery .rvg-feature .rvg-photo img{object-fit:contain}
.rv-gallery .rvg-compare-toggle{align-self:center;min-height:44px;font:650 .78rem var(--sans);color:var(--forest);background:var(--paper);border:1px solid #b4c3b4;border-radius:7px;padding:10px 15px;cursor:pointer}
.rv-gallery .rvg-compare-frame{--reveal:50%;aspect-ratio:5/4;position:relative;background:var(--paper);overflow:hidden;border-radius:10px}
.rv-gallery .rvg-compare-frame img{display:block;position:absolute;inset:0;width:100%;height:100%;object-fit:contain;background:var(--paper)}
.rv-gallery .rvg-compare-frame .rvg-compare-after{clip-path:inset(0 0 0 var(--reveal))}
.rv-gallery .rvg-compare-line{position:absolute;top:0;bottom:0;left:var(--reveal);width:3px;background:var(--forest);transform:translateX(-50%);box-shadow:0 0 0 1px #fff}
.rv-gallery .rvg-compare-label{position:absolute;top:10px;background:var(--deep);color:#fff;border-radius:5px;padding:5px 9px;font-size:.73rem;font-weight:700}
.rv-gallery .rvg-compare-label:first-of-type{left:10px}.rv-gallery .rvg-compare-label:last-of-type{right:10px}
.rv-gallery .rvg-range-label{display:block;margin-top:8px;font-size:.78rem;color:var(--forest);font-weight:650}
.rv-gallery .rvg-range{display:block;width:100%;min-height:44px;accent-color:var(--forest);cursor:ew-resize}
.rv-gallery .rvg-exposition{scroll-margin-top:100px}
.rv-gallery .rvg-heading{display:flex;justify-content:space-between;align-items:flex-end;gap:24px;margin-bottom:24px}
.rv-gallery .rvg-heading h2{font-size:clamp(2rem,3.8vw,3.6rem);margin:9px 0 10px}
.rv-gallery .rvg-heading p{color:var(--muted)}
.rv-gallery .rvg-counts{display:flex;flex-wrap:wrap;justify-content:flex-end;gap:8px;flex-shrink:0;max-width:100%}
.rv-gallery .rvg-counts span{font-size:.77rem;font-weight:650;color:var(--forest);border:1px solid #ccd9ca;border-radius:100px;background:#eef2e9;padding:8px 13px}
.rv-gallery .rvg-filters{background:var(--cream);border:1px solid var(--line);border-radius:12px;padding:clamp(16px,2.3vw,26px);margin:0 0 19px}
.rv-gallery .rvg-filter-grid{display:grid;grid-template-columns:1.25fr 1fr 1fr 1fr 1fr;gap:12px;align-items:end}
.rv-gallery .rvg-filters label{display:block;font-size:.76rem;font-weight:700;color:var(--forest);min-width:0}
.rv-gallery .rvg-filters input,.rv-gallery .rvg-filters select{display:block;width:100%;min-width:0;margin-top:6px;border:1px solid #c8d2c5;border-radius:7px;background:#fff;color:var(--ink);padding:11px 9px;height:44px;font:400 .84rem var(--sans);box-shadow:none}
.rv-gallery .rvg-filter-actions{display:flex;align-items:center;justify-content:flex-end;gap:12px;margin-top:14px;flex-wrap:wrap}
.rv-gallery .rvg-clear{font-size:.82rem;text-decoration:underline;text-underline-offset:3px;padding:10px;color:var(--forest)}
.rv-gallery .rvg-results{font-size:.84rem;color:var(--muted);margin:0 0 20px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.rv-gallery .rvg-results strong{color:var(--forest)}
.rv-gallery .rvg-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:clamp(16px,2.4vw,32px)}
.rv-gallery .rvg-card{background:var(--paper);border:1px solid var(--line);border-radius:14px;overflow:hidden;display:flex;flex-direction:column;min-width:0;transition:border-color .22s,box-shadow .22s;animation:rvg-arrive .45s ease both}
.rv-gallery .rvg-card:nth-child(2n){animation-delay:.06s}
.rv-gallery .rvg-card:hover{border-color:#b0c1ae;box-shadow:0 10px 30px #2547370c}
@keyframes rvg-arrive{from{opacity:0;transform:translateY(7px)}to{opacity:1;transform:translateY(0)}}
.rv-gallery .rvg-photo-head{display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;padding:16px 18px;font-size:.64rem;letter-spacing:.12em;font-weight:750;color:var(--muted)}
.rv-gallery .rvg-validated{color:var(--forest);letter-spacing:0;font-size:.72rem;font-weight:650}
.rv-gallery .rvg-photos{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:5px;min-width:0}
.rv-gallery .rvg-photo{position:relative;overflow:hidden;aspect-ratio:4/5;background:#eceee6;min-width:0}
.rv-gallery .rvg-photo a{display:block;width:100%;height:100%}
.rv-gallery .rvg-photo img{width:100%;height:100%;display:block;object-fit:contain;transition:transform .35s ease}
.rv-gallery .rvg-photo a:hover img{transform:scale(1.035)}
.rv-gallery .rvg-photo figcaption{position:absolute;bottom:10px;left:10px;background:var(--paper);color:var(--deep);font-size:.72rem;font-weight:700;border-radius:5px;padding:5px 10px;pointer-events:none}
.rv-gallery .rvg-photo-missing{display:grid;place-items:center;height:100%;text-align:center;color:var(--muted);font-size:.8rem;padding:10px}
.rv-gallery .rvg-card-body{display:flex;flex-direction:column;flex:1;padding:clamp(20px,2.6vw,32px);gap:15px;overflow-wrap:anywhere}
.rv-gallery .rvg-meta{display:flex;flex-wrap:wrap;gap:7px 12px;font-size:.77rem;font-weight:650;color:var(--muted);align-items:flex-start}
.rv-gallery .rvg-meta span+span{color:var(--forest);background:#e9eee5;padding:3px 8px;border-radius:4px;font-weight:500}
.rv-gallery .rvg-card h3{font-size:clamp(1.45rem,2.3vw,2.1rem)}
.rv-gallery .rvg-description{font-size:.9rem;line-height:1.75;color:#43554a}
.rv-gallery .rvg-story{font-size:.85rem;color:var(--forest)}
.rv-gallery .rvg-story summary{cursor:pointer;font-weight:700;padding:3px 0;text-decoration:underline;text-underline-offset:3px;min-height:32px}
.rv-gallery .rvg-story .rvg-description{margin-top:8px}
.rv-gallery .rvg-card-bottom{border-top:1px solid var(--line);margin-top:auto;padding-top:16px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.rv-gallery .rvg-stock,.rv-gallery .rvg-exhibited{display:flex;align-items:center;gap:6px;color:var(--muted);font-size:.77rem;font-weight:600}
.rv-gallery .rvg-stock{color:var(--forest)}
.rv-gallery .rvg-stock::before{content:'';width:8px;height:8px;flex:none;border-radius:50%;background:#477657}
.rv-gallery .rvg-price{display:block;color:var(--ink);font-size:1.12rem;font-weight:750;margin-top:3px}
.rv-gallery .rvg-empty{border:1px dashed #b6c4b5;border-radius:13px;background:var(--cream);padding:clamp(30px,6vw,70px) 20px;text-align:center;display:flex;flex-direction:column;align-items:center;gap:14px}
.rv-gallery .rvg-empty h3{font-size:1.7rem}.rv-gallery .rvg-empty p{color:var(--muted)}
.rv-gallery .rvg-community{margin-top:clamp(48px,7vw,90px);background:var(--forest);color:var(--paper);padding:clamp(26px,4vw,56px);border-radius:18px;display:flex;align-items:center;justify-content:space-between;gap:24px;flex-wrap:wrap}
.rv-gallery .rvg-community>div:first-child{max-width:65ch}
.rv-gallery .rvg-community .rvg-kicker{color:#d5c6a9}
.rv-gallery .rvg-community h2{font-size:clamp(1.8rem,3vw,2.9rem);margin:10px 0}
.rv-gallery .rvg-community p{color:#e0e9df;font-size:.92rem}
.rv-gallery .rvg-community-actions{display:flex;flex-wrap:wrap;gap:10px}
@media(max-width:1050px){.rv-gallery .rvg-filter-grid{grid-template-columns:repeat(3,minmax(0,1fr))}.rv-gallery .rvg-search-field{grid-column:span 2}}
@media(max-width:760px){.rv-gallery .rvg-hero,.rv-gallery .rvg-feature{grid-template-columns:1fr}.rv-gallery .rvg-hero{min-height:0}.rv-gallery .rvg-values{grid-template-columns:1fr}.rv-gallery .rvg-values article+article{border-left:0;border-top:1px solid var(--line)}.rv-gallery .rvg-heading{align-items:flex-start;flex-direction:column;gap:14px}.rv-gallery .rvg-counts{justify-content:flex-start}.rv-gallery .rvg-grid{grid-template-columns:1fr}.rv-gallery .rvg-feature .rvg-photo{aspect-ratio:4/5}.rv-gallery .rvg-filter-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:420px){.rv-gallery{padding:14px}.rv-gallery .rvg-hero-copy{padding:30px 21px}.rv-gallery .rvg-hero h1{font-size:2.55rem}.rv-gallery .rvg-filter-grid{grid-template-columns:1fr}.rv-gallery .rvg-search-field{grid-column:auto}.rv-gallery .rvg-filter-actions{justify-content:stretch}.rv-gallery .rvg-filter-actions>*{flex:1}.rv-gallery .rvg-card-bottom .rvg-button{width:100%}.rv-gallery .rvg-community-actions>*{width:100%}}
@media(prefers-reduced-motion:reduce){.rv-gallery *,.rv-gallery *::before,.rv-gallery *::after{animation:none!important;transition:none!important;scroll-behavior:auto!important}}
</style>

<div class="rv-gallery" data-version="galerie-foret-v2">
    <nav class="rvg-crumb" aria-label="Fil d’Ariane">
        <a href="<?= e(url('accueil')) ?>">Accueil</a><span aria-hidden="true">›</span><span aria-current="page">Les créations</span>
    </nav>
    <section class="rvg-hero" aria-labelledby="rvg-title">
        <div class="rvg-hero-copy">
            <span class="rvg-kicker">Les mains qui réinventent</span>
            <h1 id="rvg-title">La galerie des<br>designers<span>.</span></h1>
            <p>Chaque transformation raconte l’histoire d’une matière récupérée. Découvrez le savoir-faire de nos designers et la beauté d’une seconde vie.</p>
            <a class="rvg-button rvg-light" href="#rvg-creations">Explorer les créations <span aria-hidden="true">↓</span></a>
        </div>
        <div class="rvg-hero-art">
            <span class="rvg-kicker">L’art de transformer</span>
            <div class="rvg-art-pair" aria-hidden="true">
                <div><img src="Images/jean.svg" alt=""><span>01 · LA MATIÈRE</span></div>
                <span class="rvg-art-arrow">→</span>
                <div><img src="Images/sac.svg" alt=""><span>02 · L’INSPIRATION</span></div>
            </div>
            <p>Rien ne se perd. Tout se réinvente.</p><small>Illustrations de la démarche créative</small>
        </div>
    </section>
    <section class="rvg-values" aria-label="Notre démarche">
        <article><span aria-hidden="true">01</span><div><h2>Récupérer</h2><p>Donner une chance aux matières existantes.</p></div></article>
        <article><span aria-hidden="true">02</span><div><h2>Réinventer</h2><p>Imaginer une nouvelle forme, un nouveau style.</p></div></article>
        <article><span aria-hidden="true">03</span><div><h2>Valoriser</h2><p>Exposer les créations validées de nos ateliers.</p></div></article>
    </section>

    <?php if ($rvUne && !$rvFiltreActif): ?>
        <section class="rvg-feature" aria-labelledby="rvg-feature-title">
            <div class="rvg-feature-media">
                <div id="rvg-feature-pair"><?php $rvAfficherPhotos($rvUne); ?></div>
                <div id="rvg-feature-compare" hidden>
                    <div class="rvg-compare-frame" id="rvg-compare-frame">
                        <img src="<?= e($rvPhoto($rvUne, 'avant')) ?>" alt="<?= e('Avant : ' . $rvUne['nom']) ?>" loading="lazy" decoding="async">
                        <img class="rvg-compare-after" src="<?= e($rvPhoto($rvUne, 'apres')) ?>" alt="<?= e('Après : ' . $rvUne['nom']) ?>" loading="lazy" decoding="async">
                        <span class="rvg-compare-label">Avant</span><span class="rvg-compare-label">Après</span>
                        <span class="rvg-compare-line" aria-hidden="true"></span>
                    </div>
                    <label class="rvg-range-label" for="rvg-range">Déplacez le curseur pour comparer les deux photos.</label>
                    <input class="rvg-range" id="rvg-range" type="range" min="0" max="100" value="50" aria-valuetext="50 % avant, 50 % après">
                </div>
                <button class="rvg-compare-toggle" id="rvg-compare-toggle" type="button" aria-controls="rvg-feature-compare" aria-expanded="false" hidden>Comparer avant / après</button>
            </div>
            <div class="rvg-feature-copy">
                <span class="rvg-kicker">À la une · L’atelier en lumière</span>
                <h2 id="rvg-feature-title"><?= e($rvUne['nom']) ?></h2>
                <div class="rvg-meta"><span>Par <?= e($rvUne['auteur']) ?></span><span><?= e($rvUne['matiere']) ?></span></div>
                <p class="rvg-description"><?= nl2br(e($rvUne['description'])) ?></p>
                <?php if ($rvAchetable($rvUne)): ?>
                    <div><span class="rvg-stock">Disponible à l’achat</span><strong class="rvg-price"><?= e($rvPrix($rvUne)) ?></strong></div>
                    <a class="rvg-button" href="<?= e(url('produit', ['id' => (int) $rvUne['produit_id']])) ?>">Découvrir la pièce <span aria-hidden="true">→</span></a>
                <?php else: ?>
                    <span class="rvg-exhibited">Exposée · non disponible à l’achat</span>
                <?php endif; ?>
                <a class="rvg-clear" href="#rvg-creation-<?= (int) $rvUne['id'] ?>">Lire toute son histoire ↓</a>
            </div>
        </section>
    <?php endif; ?>

    <section class="rvg-exposition" id="rvg-creations" aria-labelledby="rvg-expo-title">
        <div class="rvg-heading">
            <div><span class="rvg-kicker">Les histoires de l’atelier</span><h2 id="rvg-expo-title">Des matières, de nouvelles histoires.</h2><p>Seules les créations validées sont exposées ici.</p></div>
            <?php if (!$rvErreurGalerie): ?>
                <div class="rvg-counts"><span><?= $rvNombre ?> création<?= $rvPluriel($rvNombre) ?></span><span><?= $rvDisponibles ?> disponible<?= $rvPluriel($rvDisponibles) ?> en boutique</span></div>
            <?php endif; ?>
        </div>
        <?php if ($rvErreurGalerie): ?>
            <div class="rvg-empty" role="status"><h3>La galerie est momentanément indisponible.</h3><p>Veuillez réessayer ultérieurement.</p><a class="rvg-button" href="<?= e(url('catalogue')) ?>">Découvrir la boutique →</a></div>
        <?php elseif (!$rvCreations): ?>
            <div class="rvg-empty"><h3>De belles histoires se préparent.</h3><p>Les premières créations seront exposées après validation.</p><a class="rvg-button" href="<?= e(url('catalogue')) ?>">Découvrir la collection →</a></div>
        <?php else: ?>
            <!-- Formulaire GET : utilisable même sans JavaScript. -->
            <form class="rvg-filters" method="get" action="index.php#rvg-creations" role="search" aria-label="Rechercher et filtrer les créations">
                <input type="hidden" name="p" value="galerie">
                <div class="rvg-filter-grid">
                    <label class="rvg-search-field">Rechercher<input type="search" name="recherche" value="<?= e($rvRecherche) ?>" placeholder="Nom, matière, designer…" maxlength="200"></label>
                    <label>Designer<select name="designer"><option value="">Tous les designers</option><?php foreach ($rvDesigners as $option): ?><option value="<?= e($option) ?>" <?= $rvDesigner === $option ? 'selected' : '' ?>><?= e($option) ?></option><?php endforeach; ?></select></label>
                    <label>Matière<select name="matiere"><option value="">Toutes les matières</option><?php foreach ($rvMatieres as $option): ?><option value="<?= e($option) ?>" <?= $rvMatiere === $option ? 'selected' : '' ?>><?= e($option) ?></option><?php endforeach; ?></select></label>
                    <label>Disponibilité<select name="disponibilite"><option value="">Toutes les créations</option><option value="vente" <?= $rvDisponibilite === 'vente' ? 'selected' : '' ?>>Disponibles à l’achat</option><option value="exposition" <?= $rvDisponibilite === 'exposition' ? 'selected' : '' ?>>Exposition uniquement</option></select></label>
                    <label>Trier par<select name="tri"><?php foreach (['recent'=>'Plus récentes','ancien'=>'Plus anciennes','az'=>'Nom A–Z','vente'=>'Disponibles en premier'] as $valeur=>$libelle): ?><option value="<?= e($valeur) ?>" <?= $rvTri === $valeur ? 'selected' : '' ?>><?= e($libelle) ?></option><?php endforeach; ?></select></label>
                </div>
                <div class="rvg-filter-actions"><a class="rvg-clear" href="<?= e(url('galerie')) ?>#rvg-creations">Réinitialiser</a><button type="submit" class="rvg-button">Afficher les résultats</button></div>
            </form>
            <div class="rvg-results"><span><strong><?= count($rvResultats) ?> création<?= $rvPluriel(count($rvResultats)) ?></strong> sur <?= $rvNombre ?></span><?php if ($rvFiltreActif): ?><span>Filtres ou tri appliqués</span><?php endif; ?></div>
            <?php if (!$rvResultats): ?>
                <div class="rvg-empty"><h3>Aucune création ne correspond.</h3><p>Essayez un autre mot-clé ou élargissez vos filtres.</p><a class="rvg-button" href="<?= e(url('galerie')) ?>#rvg-creations">Voir toutes les créations</a></div>
            <?php else: ?>
                <div class="rvg-grid">
                <?php foreach ($rvResultats as $rvCreation): ?>
                    <?php $rvEnVente = $rvAchetable($rvCreation); ?>
                    <article class="rvg-card" id="rvg-creation-<?= (int) $rvCreation['id'] ?>">
                        <div class="rvg-photo-head"><span>Le regard des designers</span><span class="rvg-validated"><span aria-hidden="true">✓</span> Création validée</span></div>
                        <?php $rvAfficherPhotos($rvCreation); ?>
                        <div class="rvg-card-body">
                            <div class="rvg-meta"><span>Par <?= e($rvCreation['auteur']) ?></span><span><?= e($rvCreation['matiere']) ?></span></div>
                            <h3><?= e($rvCreation['nom']) ?></h3>
                            <p class="rvg-description"><?= nl2br(e($rvCreation['description'])) ?></p>
                            <div class="rvg-card-bottom">
                                <?php if ($rvEnVente): ?>
                                    <div><span class="rvg-stock">Disponible à l’achat</span><strong class="rvg-price"><?= e($rvPrix($rvCreation)) ?></strong></div>
                                    <a class="rvg-button" href="<?= e(url('produit', ['id' => (int) $rvCreation['produit_id']])) ?>">Voir en boutique <span aria-hidden="true">→</span></a>
                                <?php else: ?>
                                    <span class="rvg-exhibited"><?= !empty($rvCreation['produit_id']) && (int) $rvCreation['actif'] === 1 && (int) $rvCreation['stock'] === 0 ? 'Exposée · pièce épuisée' : 'Exposée · non disponible à l’achat' ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </section>
    <section class="rvg-community" aria-labelledby="rvg-community-title">
        <div><span class="rvg-kicker">Chaque geste compte</span><h2 id="rvg-community-title">Et si la prochaine histoire commençait avec vous ?</h2><p>Offrez une seconde vie à vos articles ou découvrez les pièces qui attendent leur prochain chapitre.</p></div>
        <div class="rvg-community-actions"><a class="rvg-button rvg-light" href="<?= e(url('magasins')) ?>">Trouver une boutique →</a><a class="rvg-outline" href="<?= e(url('catalogue')) ?>">Explorer la collection →</a></div>
    </section>
</div>
<script>
/* Amélioration progressive : si JS est bloqué, les deux photos restent visibles. */
(function () {
    'use strict';
    const bouton = document.getElementById('rvg-compare-toggle');
    const paire = document.getElementById('rvg-feature-pair');
    const comparateur = document.getElementById('rvg-feature-compare');
    const cadre = document.getElementById('rvg-compare-frame');
    const curseur = document.getElementById('rvg-range');
    if (!bouton || !paire || !comparateur || !cadre || !curseur) return;
    bouton.hidden = false;
    bouton.addEventListener('click', function () {
        const ouvrir = comparateur.hidden;
        comparateur.hidden = !ouvrir;
        paire.hidden = ouvrir;
        bouton.setAttribute('aria-expanded', String(ouvrir));
        bouton.textContent = ouvrir ? 'Revenir aux deux photos' : 'Comparer avant / après';
    });
    curseur.addEventListener('input', function () {
        const avant = Math.max(0, Math.min(100, Number(curseur.value)));
        cadre.style.setProperty('--reveal', avant + '%');
        curseur.setAttribute('aria-valuetext', avant + ' % avant, ' + (100 - avant) + ' % après');
    });
})();
</script>

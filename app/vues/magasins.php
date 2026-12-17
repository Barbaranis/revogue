<?php
/** REVOGUE — Nos magasins | Forêt V1
 * Vue publique : lecture des magasins actifs, recherche et affichage.
 * Aucun changement dans la base de données ni dans les actions métier.
 */

// 1. Récupérer les boutiques actives. Une erreur SQL ne bloque pas le footer.
$rvMagasins = [];
$rvErreurMagasins = false;
try {
    $rvMagasins = q('SELECT * FROM magasins WHERE actif=1 ORDER BY ville, nom')->fetchAll();
} catch (Throwable $exception) {
    error_log('[Revogue magasins] ' . $exception->getMessage());
    $rvErreurMagasins = true;
}

// 2. Construire la liste des villes à partir des données réelles.
$rvVilles = [];
foreach ($rvMagasins as $rvMagasin) {
    $rvVille = trim((string) ($rvMagasin['ville'] ?? ''));
    if ($rvVille !== '') { $rvVilles[] = $rvVille; }
}
$rvVilles = array_values(array_unique($rvVilles));

// 3. Lire les paramètres GET. Les tableaux ou valeurs invalides sont ignorés.
$rvVilleChoisie = is_string($_GET['ville'] ?? null) ? trim($_GET['ville']) : '';
if (!in_array($rvVilleChoisie, $rvVilles, true)) { $rvVilleChoisie = ''; }
$rvRecherche = is_string($_GET['recherche'] ?? null) ? trim($_GET['recherche']) : '';
$rvRecherche = function_exists('mb_substr') ? mb_substr($rvRecherche, 0, 100, 'UTF-8') : substr($rvRecherche, 0, 100);

// 4. Filtrer la liste déjà chargée : aucune entrée utilisateur dans le SQL.
$rvResultats = array_values(array_filter($rvMagasins, static function (array $m) use ($rvVilleChoisie, $rvRecherche): bool {
    if ($rvVilleChoisie !== '' && trim((string) ($m['ville'] ?? '')) !== $rvVilleChoisie) { return false; }
    if ($rvRecherche === '') { return true; }
    $texte = implode(' ', [$m['nom'] ?? '', $m['adresse'] ?? '', $m['code_postal'] ?? '', $m['ville'] ?? '']);
    return function_exists('mb_stripos') ? mb_stripos($texte, $rvRecherche, 0, 'UTF-8') !== false : stripos($texte, $rvRecherche) !== false;
}));
$rvNombre = count($rvResultats);

// 5. Charger le CSS spécifique, avec version pour éviter un ancien cache.
$rvCss = __DIR__ . '/../../public/CSS/magasins.css';
$rvVersion = is_file($rvCss) ? filemtime($rvCss) : 1;
// Les liens utilisent le routeur de la version active du projet.
$rvRoleMagasin = (int) ($u['role_id'] ?? 0);
$rvLienDon = $rvRoleMagasin === 1 ? 'dons' : ($rvRoleMagasin === 0 ? 'connexion' : 'contact');
?>
<link rel="stylesheet" href="CSS/magasins.css?v=<?= (int) $rvVersion ?>">
<style>
/* REVOGUE | Navigation Google Maps, complément Forêt V2 */
.rv-stores .rvm-map-actions { display:grid; gap:10px; margin:18px 0; }
.rv-stores .rvm-map-link { display:flex; align-items:center; justify-content:center; gap:10px; min-height:48px; padding:12px; border:1px solid #34644d; border-radius:12px; font-size:14px; font-weight:600; text-align:center; text-decoration:none; transition:transform .25s,box-shadow .25s,background .25s; }
.rv-stores .rvm-map-outline { background:#eaf2ed; color:#24382e; }
.rv-stores .rvm-map-primary { background:linear-gradient(135deg,#24382e,#34644d); color:#fff; }
.rv-stores .rvm-address-link { text-decoration:underline; text-underline-offset:3px; }
@media (hover:hover) { .rv-stores .rvm-map-link:hover { transform:translateY(-3px); box-shadow:0 8px 20px #24382e22; } .rv-stores .rvm-map-primary:hover { color:#fff; background:#192e24; } }
@media (max-width:600px) { .rv-stores .rvm-map-link { font-size:13px; padding:12px 8px; } }
@media (prefers-reduced-motion:reduce) { .rv-stores .rvm-map-link { transition:none; transform:none; } }
</style>
<div class="rv-stores" data-version="magasins-foret-v2">
    <!-- 6. Fil d'Ariane et bannière éditoriale. -->
    <nav class="rvm-crumb" aria-label="Fil d’Ariane"><a href="?p=accueil">Accueil</a><span aria-hidden="true">›</span><span aria-current="page">Nos magasins</span></nav>
    <section class="rvm-hero" aria-labelledby="rvm-title">
        <div class="rvm-hero-copy">
            <span class="rvm-kicker">PRÈS DE VOUS · ÎLE-DE-FRANCE</span>
            <h1 id="rvm-title">Nos magasins<span>.</span></h1>
            <p>La mode circulaire se vit aussi en boutique. Découvrez nos espaces, déposez vos dons et retrouvez les points de retrait des lots.</p>
            <a class="rvm-btn rvm-light" href="#rvm-reseau">Explorer nos boutiques <span aria-hidden="true">↓</span></a>
        </div>
        <div class="rvm-hero-art">
            <span class="rvm-kicker">UN NOUVEAU REGARD SUR LA MODE</span>
            <!-- Illustration décorative intégrée : aucun fichier image supplémentaire. -->
            <svg viewBox="0 0 400 240" role="img" aria-label="Illustration d’une boutique Revogue" xmlns="http://www.w3.org/2000/svg">
                <rect x="12" y="12" width="376" height="216" rx="20" fill="#dce5d6"/><circle cx="322" cy="61" r="37" fill="#e6c6a9"/>
                <path d="M38 211H362" stroke="#9cae9c" stroke-width="2"/><rect x="79" y="64" width="242" height="144" rx="3" fill="#f8f5ee" stroke="#34644d" stroke-width="2"/>
                <rect x="98" y="46" width="204" height="39" rx="4" fill="#24382e"/><text x="200" y="72" text-anchor="middle" fill="#fff" font-family="Georgia,serif" font-size="26" font-weight="bold">revogue<tspan fill="#d49978">.</tspan></text>
                <path d="M74 89H326L344 124H56Z" fill="#34644d"/><path d="M106 89H137L128 124H96ZM169 89H200V124H160ZM231 89H262L272 124H240ZM294 89H326L344 124H312Z" fill="#f5f2eb"/>
                <rect x="96" y="137" width="113" height="57" rx="3" fill="#ccdccc" stroke="#34644d" stroke-width="2"/><path d="M108 153H197M134 153V161L115 175H153L134 161M171 153V161L152 175H190L171 161" stroke="#34644d" stroke-width="2" fill="none"/>
                <path d="M125 169L115 176L122 185L128 180V190H141V180L147 185L154 176L143 169L134 175Z" fill="#ad654b"/><path d="M163 171H180L185 190H174L171 179L168 190H157Z" fill="#647d77"/>
                <rect x="229" y="135" width="68" height="73" rx="3" fill="#34644d"/><rect x="237" y="143" width="52" height="45" rx="2" fill="#e6eee5"/><circle cx="284" cy="196" r="2.5" fill="#f5f2eb"/>
                <path d="M58 210L50 185H69L64 210ZM345 210L339 185H358L353 210Z" fill="#ad654b"/><path d="M59 185Q34 174 44 154Q61 156 59 185Q76 163 77 174Q70 185 59 185M348 185Q324 173 334 151Q349 157 348 185Q365 163 369 173Q361 185 348 185" fill="#34644d"/>
            </svg>
            <p>Une seconde vie, au coin de la rue.</p>
            <small>Illustration du concept de boutique</small>
        </div>
    </section>

    <!-- 7. Les usages du réseau, sans inventer des prestations par magasin. -->
    <section class="rvm-benefits" aria-label="Les services de notre réseau">
        <article><span class="rvm-icon" aria-hidden="true"><i class="fa-solid fa-store"></i><span>01</span></span><div><h2>Rencontrer</h2><p>Découvrir le réseau Revogue.</p></div></article>
        <article><span class="rvm-icon" aria-hidden="true"><i class="fa-solid fa-hand-holding-heart"></i><span>02</span></span><div><h2>Donner</h2><p>Offrir une seconde vie à vos articles.</p></div></article>
        <article><span class="rvm-icon" aria-hidden="true"><i class="fa-solid fa-box-open"></i><span>03</span></span><div><h2>Retirer</h2><p>Retrouver les points de retrait des lots.</p></div></article>
    </section>

    <!-- 8. Filtres accessibles sans JavaScript. -->
    <section class="rvm-network" id="rvm-reseau" aria-labelledby="rvm-network-title">
        <div class="rvm-heading"><div><span class="rvm-kicker">NOTRE RÉSEAU</span><h2 id="rvm-network-title">Trouvez votre boutique.</h2><p>Recherchez une ville, un code postal ou un nom de magasin.</p></div>
            <?php if (!$rvErreurMagasins): ?><div class="rvm-count"><strong><?= count($rvMagasins) ?></strong> boutique<?= count($rvMagasins) > 1 ? 's' : '' ?> <span>·</span> <strong><?= count($rvVilles) ?></strong> ville<?= count($rvVilles) > 1 ? 's' : '' ?></div><?php endif; ?>
        </div>
        <div class="rvm-demo"><strong>Réseau de démonstration</strong><span>Les adresses et coordonnées illustrent un projet pédagogique. Elles ne constituent pas une liste de boutiques réellement ouvertes.</span></div>
        <?php if (!$rvErreurMagasins): ?>
        <form class="rvm-filters" method="get" action="index.php">
            <input type="hidden" name="p" value="magasins">
            <div class="rvm-field"><label for="rvm-search">Rechercher</label><input id="rvm-search" type="search" name="recherche" maxlength="100" placeholder="Ex. Créteil, 94000…" value="<?= e($rvRecherche) ?>"></div>
            <div class="rvm-field"><label for="rvm-city">Ville</label><select id="rvm-city" name="ville"><option value="">Toutes les villes</option><?php foreach ($rvVilles as $rvVille): ?><option value="<?= e($rvVille) ?>" <?= $rvVille === $rvVilleChoisie ? 'selected' : '' ?>><?= e($rvVille) ?></option><?php endforeach; ?></select></div>
            <button type="submit" class="rvm-btn">Rechercher <span aria-hidden="true">→</span></button>
            <a class="rvm-reset" href="?p=magasins#rvm-reseau">Réinitialiser</a>
        </form>
        <div class="rvm-result-label"><h3><?= $rvNombre ?> boutique<?= $rvNombre > 1 ? 's' : '' ?> trouvée<?= $rvNombre > 1 ? 's' : '' ?></h3><span>Île-de-France</span></div>
        <?php endif; ?>

        <!-- 9. Cartes générées avec les colonnes existantes uniquement. -->
        <?php if ($rvErreurMagasins): ?>
            <div class="rvm-empty" role="status"><h3>Le réseau est momentanément indisponible.</h3><p>Veuillez réessayer ultérieurement.</p><a class="rvm-btn" href="?p=magasins">Réessayer →</a></div>
        <?php elseif (!$rvResultats): ?>
            <div class="rvm-empty"><span class="rvm-empty-symbol" aria-hidden="true">⌂</span><h3><?= $rvMagasins ? 'Aucune boutique ne correspond à votre recherche.' : 'Notre réseau se prépare.' ?></h3><p><?= $rvMagasins ? 'Essayez une autre ville ou un autre mot-clé.' : 'Les boutiques seront affichées ici dès leur activation.' ?></p><?php if ($rvMagasins): ?><a class="rvm-btn" href="?p=magasins#rvm-reseau">Voir toutes les boutiques →</a><?php endif; ?></div>
        <?php else: ?>
            <div class="rvm-grid">
                <?php foreach ($rvResultats as $rvMagasin): ?>
                    <?php
                    // Construire la destination à partir des données du magasin.
                    $rvRue = trim((string) ($rvMagasin['adresse'] ?? ''));
                    $rvLocalite = trim(($rvMagasin['code_postal'] ?? '') . ' ' . ($rvMagasin['ville'] ?? ''));
                    $rvAdresse = implode(', ', array_filter([$rvRue, $rvLocalite, 'France']));
                    $rvAdresseValide = $rvRue !== '' && $rvLocalite !== '';
                    $rvCarte = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($rvAdresse);
                    $rvItineraire = 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($rvAdresse);
                    $rvTelephone = preg_replace('/[^0-9+]/', '', (string) ($rvMagasin['telephone'] ?? ''));
                    ?>
                    <article class="rvm-card">
                        <div class="rvm-card-top"><span class="rvm-pin" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span class="rvm-city"><?= e($rvMagasin['ville'] ?? 'Ville non renseignée') ?></span></div>
                        <h3><?= e($rvMagasin['nom'] ?? 'Boutique Revogue') ?></h3>
                        <div class="rvm-detail"><span>ADRESSE</span><p><?php if ($rvAdresseValide): ?><a class="rvm-address-link" href="<?= e($rvCarte) ?>" target="_blank" rel="noopener noreferrer"><?= e($rvRue) ?><br><?= e($rvLocalite) ?></a><?php else: ?>Adresse incomplète<?php endif; ?></p></div>
                        <div class="rvm-detail"><span>HORAIRES</span><p><?= nl2br(e(($rvMagasin['horaires'] ?? '') ?: 'Horaires non renseignés')) ?></p></div>
                        <div class="rvm-detail"><span>TÉLÉPHONE</span><p><?php if ($rvTelephone !== ''): ?><a href="tel:<?= e($rvTelephone) ?>"><?= e($rvMagasin['telephone']) ?></a><?php else: ?>Non renseigné<?php endif; ?></p></div>
                        <?php if ($rvAdresseValide): ?>
                        <div class="rvm-map-actions">
                            <a class="rvm-map-link rvm-map-outline" href="<?= e($rvCarte) ?>" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-map-location-dot" aria-hidden="true"></i> Voir sur la carte</a>
                            <a class="rvm-map-link rvm-map-primary" href="<?= e($rvItineraire) ?>" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-route" aria-hidden="true"></i> Obtenir l’itinéraire</a>
                        </div>
                        <?php endif; ?>
                        <div class="rvm-card-foot"><span>Adresse de démonstration</span><span aria-hidden="true">⌂</span></div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
    <!-- 10. Invitation à découvrir les dons et la boutique en ligne. -->
    <section class="rvm-cta"><div><span class="rvm-kicker">CHAQUE GESTE COMPTE</span><h2>De belles histoires commencent ici.</h2><p>Découvrez comment participer à la démarche circulaire de Revogue.</p></div><div class="rvm-cta-actions"><a class="rvm-btn rvm-light" href="?p=<?= e($rvLienDon) ?>"><?= $rvRoleMagasin >= 2 ? 'Nous contacter' : 'Faire un don' ?> <span aria-hidden="true">→</span></a><a class="rvm-cta-link" href="?p=catalogue">Explorer la collection →</a></div></section>
</div>

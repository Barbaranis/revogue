<?php
if (!in_array((int)$role,[3,4],true)) { http_response_code(403); return; }
$role=(int)$role;
// La vue conserve les autorisations et les actions POST existantes.
// Les actions POST restent dans le contrôleur existant.
$cats=q('SELECT id,nom FROM categories ORDER BY nom')->fetchAll();
$dons=q("SELECT d.*,m.nom AS magasin,COALESCE(u.nom, 'Compte supprimé') AS client,du.nom AS designer FROM dons d JOIN magasins m ON m.id=d.magasin_id LEFT JOIN utilisateurs u ON u.id=d.client_id LEFT JOIN utilisateurs du ON du.id=d.designer_id ORDER BY d.id DESC")->fetchAll();
$creations=q('SELECT c.*,COALESCE(u.nom, \'Designer supprimé\') AS auteur,p.id AS produit_id FROM creations c LEFT JOIN utilisateurs u ON u.id=c.designer_id LEFT JOIN produits p ON p.creation_id=c.id ORDER BY c.id DESC')->fetchAll();
$commandes=q('SELECT c.*,COALESCE(u.nom, \'Compte supprimé\') AS client FROM commandes c LEFT JOIN utilisateurs u ON u.id=c.utilisateur_id ORDER BY c.id DESC')->fetchAll();
$nav=['pilotage'=>'Vue d’ensemble','dons'=>'Dons et retraits','creations'=>'Créations','produits'=>'Produits et stocks','commandes'=>'Commandes','comptes'=>'Utilisateurs','parametres'=>'Référentiels','messages'=>'Messages'];
$nav['notifications']='Notifications';
if($role===4) $nav['journal']='Journal d’administration';
$stats=['dons'=>['Dons à réceptionner',count(array_filter($dons,fn($d)=>$d['statut']==='declare'))],'retraits'=>['Retraits à confirmer',count(array_filter($dons,fn($d)=>$d['statut']==='reserve'))],'creations'=>['Créations à examiner',count(array_filter($creations,fn($c)=>$c['statut']==='soumise'))],'commandes'=>['Commandes',count($commandes)]];

// Prépare les catégories pour afficher leur nom dans les filtres du catalogue.
$adminCategories = array_column($cats, 'nom', 'id');

// Les filtres sont purement visuels : ils ne modifient ni les données ni les droits.
// Chaque rubrique possède ses propres filtres et sa propre pagination.
$adminFiltres = static function(string $id, array $champs = [], array $tris = [], array $bornes = []): void {
    ?>
    <div class="rv-admin-filtres" data-rv-controls hidden>
        <div class="rv-admin-search">
            <label for="<?=e($id)?>-search">Rechercher</label>
            <input id="<?=e($id)?>-search" type="search" data-rv-search placeholder="Nom, numéro, mot-clé…">
        </div>
        <?php foreach ($champs as $cle => $libelle): ?>
            <label><?=e($libelle)?>
                <select data-rv-filter="<?=e($cle)?>"><option value="">Tous</option></select>
            </label>
        <?php endforeach; ?>
        <?php foreach ($bornes as $cle => $libelle): ?>
            <label><?=e($libelle)?><input type="<?=$cle==='date-debut'||$cle==='date-fin'?'date':'number'?>" <?=str_starts_with($cle,'prix')?'min="0" step="0.01"':''?> data-rv-range="<?=e($cle)?>"></label>
        <?php endforeach; ?>
        <label>Trier par
            <select data-rv-sort>
                <option value="initial">Ordre initial</option>
                <?php foreach($tris as $valeur=>$libelle):?><option value="<?=e($valeur)?>"><?=e($libelle)?></option><?php endforeach;?>
            </select>
        </label>
        <button type="button" class="rv-admin-reset" data-rv-reset>Réinitialiser</button>
    </div>
    <?php
};
// Comptage, état vide et navigation entre les pages de résultats.
$adminDebutListe = static function(): void { ?>
    <div class="rv-admin-list-info" data-rv-info hidden>
        <span data-rv-count role="status" aria-live="polite"></span>
        <label>Afficher <select data-rv-size><option value="6">6</option><option value="12" selected>12</option><option value="24">24</option><option value="all">Tout</option></select></label>
    </div>
<?php };
$adminFinListe = static function(): void { ?>
    <p class="rv-admin-vide" data-rv-empty hidden>Aucun résultat correspondant.</p>
    <div class="rv-admin-pagination" data-rv-pagination hidden>
        <button type="button" data-rv-prev>← Précédent</button><span data-rv-page aria-live="polite"></span><button type="button" data-rv-next>Suivant →</button>
    </div>
<?php };
?>
<link rel="stylesheet" href="CSS/admin_utilisateurs.css">
<link rel="stylesheet" href="CSS/admin_retraits.css?v=1">
<link rel="stylesheet" href="CSS/admin-pilotage.css?v=2">
<div class="ra-dashboard rv-admin">
    <aside class="ra-sidebar rv-admin-sidebar">
        <a href="<?=e(url('accueil'))?>" class="ra-brand">revogue<span>.</span></a>
        <p class="ra-kicker">ESPACE ADMINISTRATION</p>
        <nav aria-label="Navigation administrative"><?php foreach($nav as $id=>$lib):?><a href="#<?=e($id)?>"><?=e($lib)?><span aria-hidden="true">›</span></a><?php endforeach;?></nav>
        <div class="ra-profile"><strong><?=e($u['nom'])?></strong><small><?=$role===4?'Super-administrateur':'Administrateur'?></small><a href="<?=e(url('compte'))?>">Mon compte →</a></div>
    </aside>
    <div class="ra-main rv-admin-main">
        <section id="pilotage" class="ra-hero rv-admin-hero">
            <small>REVOGUE / ADMINISTRATION</small>
            <h1>Tableau de bord</h1>
            <p>Bonjour <?=e($u['nom'])?>. Gérez les dons, créations, produits et commandes de Revogue.</p>
        </section>
        <div class="ra-stats rv-admin-stats">
        <?php foreach($stats as $id=>[$titre,$nombre]):?>
            <a href="#<?=$id==='retraits'?'dons':e($id)?>" <?=in_array($id,['dons','retraits','creations'],true)?'data-rv-shortcut="'.e(statut($id==='dons'?'declare':($id==='retraits'?'reserve':'soumise'))).'"':''?>><small><?=e($titre)?></small><strong><?=$nombre?></strong><span>Consulter →</span></a>
        <?php endforeach;?>
        </div>
<section id="dons" class="ra-dons rv-admin-section">
    <h2>Dons et retraits</h2>
    <p>Contrôlez les lots réceptionnés et confirmez uniquement les remises physiques en magasin.</p>
    <div data-rv-group>
    <?php $adminFiltres('dons',['statut'=>'Statut','magasin'=>'Magasin','matiere'=>'Matière'],['id-desc'=>'Plus récents','id-asc'=>'Plus anciens','nom-asc'=>'Titre A–Z','quantite-desc'=>'Quantité décroissante']); $adminDebutListe(); ?>
    <div class="grille deux rv-admin-grid" data-rv-list>
    <?php foreach($dons as $d): ?>
        <?php
        // Illustration choisie dans une liste fixe, jamais depuis un chemin utilisateur.
        $iconeDon='defaut';
        foreach(['mixte'=>'mixte','denim'=>'denim','jean'=>'denim','coton'=>'coton','cuir'=>'cuir','lin'=>'lin','laine'=>'laine','polyester'=>'polyester','soie'=>'soie'] as $mot=>$icone){if(preg_match('/\\b'.preg_quote($mot,'/').'s?\\b/iu',(string)$d['matiere'])){$iconeDon=$icone;break;}}
        ?>
        <article class="carte interieur ra-don-card" data-rv-item data-id="<?=(int)$d['id']?>" data-nom="<?=e($d['titre'])?>" data-statut="<?=e(statut($d['statut']))?>" data-magasin="<?=e($d['magasin'])?>" data-matiere="<?=e($d['matiere'])?>" data-quantite="<?=(int)$d['quantite']?>" data-search="<?=e(implode(' ',[$d['id'],$d['titre'],$d['description'],$d['matiere'],$d['client'],$d['designer'],$d['magasin']]))?>">
            <div class="ra-don-entete"><img src="<?=e(is_file(dirname(__DIR__,2).'/public/Images/designer/'.$iconeDon.'.svg') || is_file(dirname(__DIR__,2).'/Images/designer/'.$iconeDon.'.svg') ? 'Images' : 'images')?>/designer/<?=e($iconeDon)?>.svg" alt="" loading="lazy" data-rv-decoration><div><small>DON #<?=(int)$d['id']?></small><h3><?=e($d['titre'])?></h3><?php badge($d['statut']);?></div></div>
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
    <?php $adminFinListe(); ?>
    </div>
</section>

<!-- Créations : les brouillons restent privés, comme dans la version précédente. -->
<section id="creations" class="rv-admin-section">
    <style>
        #creations .rv-creation-actions { margin-top:16px; padding-top:14px; border-top:1px solid #e5e7e2; }
        #creations .rv-creation-actions form { display:block; margin:0; padding:0; border:0; background:none; }
        #creations .rv-creation-danger { width:100%; padding:12px 16px; border:1px solid #e8b6b6; border-radius:10px; background:#fff1f1; color:#a42626; font-weight:700; cursor:pointer; }
        #creations .rv-creation-danger:hover { background:#a42626; color:#fff; }
        #creations .rv-creation-danger:focus-visible { outline:3px solid #a42626; outline-offset:3px; }
    </style>
    <h2>Créations</h2>
    <p>Examinez les photos avant et après, puis validez ou demandez une correction.</p>
    <div data-rv-group>
        <?php $adminFiltres('creations',['statut'=>'Statut','designer'=>'Designer','vente'=>'Commercialisation'],['id-desc'=>'Plus récentes','id-asc'=>'Plus anciennes','nom-asc'=>'Nom A–Z']); $adminDebutListe(); ?>
        <div class="grille deux rv-admin-grid" data-rv-list>
        <?php foreach($creations as $c): if($c['statut']==='brouillon') continue;
            $vente=$c['produit_id']?'Produit publié':($c['statut']==='validee'?'À mettre en vente':'Non publiable');
        ?>
            <article class="carte rv-admin-creation" data-rv-item data-id="<?=(int)$c['id']?>" data-statut="<?=e(statut($c['statut']))?>" data-designer="<?=e($c['auteur'])?>" data-vente="<?=e($vente)?>" data-nom="<?=e($c['nom'])?>" data-search="<?=e(implode(' ',[$c['id'],$c['nom'],$c['auteur'],$c['matiere'],$c['description'],$vente]))?>">
                <?php photos_creation($c); ?>
                <div class="interieur">
                    <div class="rv-admin-meta"><small>Création #<?=(int)$c['id']?></small><?php badge($c['statut']); ?></div>
                    <h3><?=e($c['nom'])?></h3>
                    <p class="rv-admin-muted"><?=e($c['auteur'].' · '.$c['matiere'])?></p>
                    <p><?=nl2br(e($c['description']))?></p>
                    <?php if(!empty($c['commentaire'])): ?><p class="rv-admin-note">Retour administratif : <?=e($c['commentaire'])?></p><?php endif; ?>
                    <?php if($c['statut']==='soumise'):
                        form('examiner_creation',['id'=>$c['id']]); textarea('commentaire','Consignes si correction','',false); ?>
                        <div class="actions"><button type="submit" name="decision" value="valider">Valider et exposer</button><button type="submit" name="decision" value="corriger" class="secondaire">Demander une correction</button></div></form>
                    <?php elseif($c['statut']==='validee'&&!$c['produit_id']):
                        form('publier',['id'=>$c['id']]); selecteur('categorie','Catégorie',$cats); input('prix','Prix de vente en euros'); bouton('Mettre en vente (1 pièce)');
                    elseif($c['produit_id']): ?>
                        <p class="rv-admin-note">Produit #<?=(int)$c['produit_id']?> créé.</p>
                    <?php endif; ?>
                    <div class="rv-creation-actions">
                        <?php form('supprimer_creation', ['id' => $c['id']]); ?>
                        <button type="submit" class="rv-creation-danger"
                            onclick="return confirm('Supprimer définitivement cette création ? Son produit sera retiré de la vente. Les commandes existantes seront conservées.')">
                            Supprimer la création
                        </button>
                        </form>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
        </div>
        <?php $adminFinListe(); ?>
    </div>
</section>

<!-- Catalogue : modification par formulaire et actions POST sécurisées. -->
<section id="produits" class="rv-admin-section">
    <h2>Catalogue et stocks</h2>
    <p>Ajoutez, modifiez et retirez les articles directement depuis cet espace.</p>
    <?php
    $produitsAdmin = q('SELECT * FROM produits ORDER BY id DESC')->fetchAll();
    $editId = filter_var($_GET['modifier_produit'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
    $ajouterProduit = ($_GET['ajouter_produit'] ?? '') === '1';
    $produitEdit = null;
    if ($editId) {
        foreach ($produitsAdmin as $article) {
            if ((int)$article['id'] === $editId) { $produitEdit = $article; break; }
        }
    }
    $lienProduits = url('admin') . '#produits';
    ?>
    <style>
        #produits .rv-admin-product-actions { display:flex; flex-wrap:wrap; gap:10px; align-items:center; margin-top:16px; }
        #produits .rv-admin-product-actions form { display:block; margin:0; padding:0; border:0; background:none; flex:1 1 125px; }
        #produits .rv-product-link { display:inline-flex; align-items:center; justify-content:center; padding:12px 16px; border-radius:10px; background:#244b39; color:#fff; font-weight:700; text-decoration:none; line-height:1.35; }
        #produits .rv-admin-product-actions .rv-product-link { flex:1 1 125px; }
        #produits .rv-product-danger { width:100%; padding:12px 16px; border:1px solid #e8b6b6; border-radius:10px; background:#fff1f1; color:#a42626; font-weight:700; cursor:pointer; }
        #produits .rv-product-danger:hover { background:#a42626; color:#fff; }
        #produits .rv-product-editor { margin:20px 0; scroll-margin-top:100px; }
        #produits .rv-product-editor form { display:grid; gap:14px; margin-top:16px; }
        #produits .rv-product-editor img { width:120px; height:120px; object-fit:cover; border-radius:12px; }
        #produits .rv-product-card { display:block; }
        #produits [data-rv-item][hidden] { display:none !important; }
        #produits .rv-product-cancel { display:inline-block; margin-top:14px; color:#244b39; text-decoration:underline; }
    </style>
    <p><a class="rv-product-link" href="<?=e(url('admin',['ajouter_produit'=>1]).'#produit-editeur')?>">+ Ajouter un article de seconde main</a></p>
    <?php if ($editId && !$produitEdit): ?>
        <p>Produit introuvable.</p>
    <?php endif; ?>
    <?php if ($produitEdit || $ajouterProduit): ?>
        <?php $article = $produitEdit ?? ['id'=>0,'nom'=>'','description'=>'','categorie_id'=>0,'etat'=>'Très bon état','prix_centimes'=>0,'stock'=>1,'actif'=>1,'creation_id'=>null]; ?>
        <article class="carte interieur rv-product-editor" id="produit-editeur">
            <h3><?=$produitEdit ? 'Modifier le produit #'.(int)$article['id'] : 'Ajouter un article de seconde main'?></h3>
            <?php if ($produitEdit): ?>
                <img src="<?=e(image_produit($article))?>" alt="<?=e($article['nom'])?>">
            <?php endif; ?>
            <?php form('produit',['id'=>$article['id']],true); ?>
            <?php input('nom','Nom du produit','text',$article['nom']); ?>
            <?php textarea('description','Description',$article['description']); ?>
            <?php selecteur('categorie','Catégorie',$cats,$article['categorie_id']); ?>
            <?php input('etat','État','text',$article['etat']); ?>
            <?php input('prix','Prix en euros','text',number_format($article['prix_centimes']/100,2,'.','')); ?>
            <label>Quantité en stock
                <input type="number" name="stock" min="0" max="10000" step="1" value="<?=(int)$article['stock']?>" required>
            </label>
            <small>Indiquez le nombre réel de pièces disponibles à la vente.</small>
            <label>Photo (facultative, 5 Mo maximum)
                <input type="file" name="photo_produit" accept="image/jpeg,image/png,image/webp">
            </label>
            <label>Visibilité
                <select name="actif" required>
                    <option value="1" <?=$article['actif']?'selected':''?>>Visible</option>
                    <option value="0" <?=!$article['actif']?'selected':''?>>Masqué</option>
                </select>
            </label>
            <?php bouton($produitEdit ? 'Enregistrer les modifications' : 'Ajouter le produit'); ?>
            <a class="rv-product-cancel" href="<?=e($lienProduits)?>">Annuler et revenir à la liste</a>
        </article>
    <?php endif; ?>
    <div data-rv-group>
        <?php $adminFiltres('produits',['categorie'=>'Catégorie','stock'=>'Disponibilité','visibilite'=>'Visibilité','type'=>'Type'],['id-desc'=>'Plus récents','id-asc'=>'Plus anciens','nom-asc'=>'Nom A–Z','prix-asc'=>'Prix croissant','prix-desc'=>'Prix décroissant','quantite-asc'=>'Stock croissant','quantite-desc'=>'Stock décroissant'],['prix-min'=>'Prix minimum (€)','prix-max'=>'Prix maximum (€)']); $adminDebutListe(); ?>
        <div class="rv-admin-grid rv-admin-products" data-rv-list>
        <?php foreach($produitsAdmin as $prod):
            $categorie=$adminCategories[$prod['categorie_id']]??'Sans catégorie';
            $stock=(int)$prod['stock'];
            $dispo=$stock===0?'Épuisé':($stock<=2?'Stock faible':'En stock');
            $visible=$prod['actif']?'Visible':'Masqué';
            $type=$prod['creation_id']?'Création':'Seconde main';
        ?>
            <article class="carte interieur rv-admin-product rv-product-card" data-rv-item data-id="<?=(int)$prod['id']?>" data-nom="<?=e($prod['nom'])?>" data-categorie="<?=e($categorie)?>" data-stock="<?=e($dispo)?>" data-visibilite="<?=e($visible)?>" data-type="<?=e($type)?>" data-prix="<?=(int)$prod['prix_centimes']?>" data-quantite="<?=$stock?>" data-search="<?=e(implode(' ',[$prod['id'],$prod['nom'],$categorie,$prod['etat'],$type]))?>">
                <div class="rv-admin-product-info">
                    <small>#<?=(int)$prod['id']?> · <?=e($categorie)?></small>
                    <strong><?=e($prod['nom'])?></strong>
                    <span><?=argent((int)$prod['prix_centimes'])?> · <?=e($type)?></span>
                    <div class="rv-admin-tags"><span class="rv-admin-pill" data-tone="<?=$stock===0?'red':($stock<=2?'amber':'green')?>"><?=$stock?> en stock</span><span class="rv-admin-pill" data-tone="<?=$prod['actif']?'green':'neutral'?>"><?=e($visible)?></span></div>
                </div>
                <div class="rv-admin-product-actions">
                    <a class="rv-product-link" href="<?=e(url('admin',['modifier_produit'=>$prod['id']]).'#produit-editeur')?>">Modifier</a>
                    <?php if ($prod['actif']): ?>
                        <?php form('supprimer_produit',['id'=>$prod['id']]); ?>
                        <button type="submit" class="rv-product-danger" onclick="return confirm('Retirer ce produit du catalogue ?')">Retirer</button>
                        </form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
        </div>
        <?php $adminFinListe(); ?>
    </div>
</section>

<!-- Commandes : les transitions autorisées sont toujours calculées par suite_commande(). -->
<section id="commandes" class="rv-admin-section">
    <h2>Commandes</h2>
    <p>Suivez la préparation, les expéditions et les retraits.</p>
    <div data-rv-group>
        <?php $adminFiltres('commandes',['statut'=>'Statut','reception'=>'Réception'],['id-desc'=>'Plus récentes','id-asc'=>'Plus anciennes','prix-asc'=>'Total croissant','prix-desc'=>'Total décroissant','nom-asc'=>'Client A–Z'],['prix-min'=>'Total minimum (€)','prix-max'=>'Total maximum (€)']); $adminDebutListe(); ?>
        <div class="grille deux rv-admin-grid" data-rv-list>
        <?php foreach($commandes as $c):
            $mode=['domicile'=>'À domicile','relais'=>'Point relais','magasin'=>'En magasin'][$c['reception']]??$c['reception'];
            $lignes=q('SELECT * FROM lignes_commande WHERE commande_id=?',[$c['id']])->fetchAll();
        ?>
            <article class="carte interieur rv-admin-order" data-rv-item data-id="<?=(int)$c['id']?>" data-nom="<?=e($c['client'])?>" data-statut="<?=e(statut($c['statut']))?>" data-reception="<?=e($mode)?>" data-prix="<?=(int)$c['total']?>" data-search="<?=e(implode(' ',[$c['id'],$c['client'],$c['destination'],$mode,implode(' ',array_column($lignes,'nom'))]))?>">
                <div class="rv-admin-meta"><small>#<?=(int)$c['id']?></small><?php badge($c['statut']); ?></div>
                <h3>Commande #<?=(int)$c['id']?></h3>
                <p class="rv-admin-order-total"><?=argent((int)$c['total'])?></p>
                <dl class="rv-admin-keyval"><dt>Client</dt><dd><?=e($c['client'])?></dd><dt>Réception</dt><dd><?=e($mode)?></dd><dt>Destination</dt><dd><?=e($c['destination'])?></dd></dl>
                <details class="rv-admin-order-items"><summary>Articles (<?=count($lignes)?>)</summary><ul><?php foreach($lignes as $l):?><li><?=e($l['nom'])?> × <?=(int)$l['quantite']?></li><?php endforeach;?></ul></details>
                <?php if($next=suite_commande($c)){form('commande_statut',['id'=>$c['id'],'statut'=>$next]);bouton('Passer à : '.statut($next));} ?>
            </article>
        <?php endforeach; ?>
        </div>
        <?php $adminFinListe(); ?>
    </div>
</section>

<!-- Conserve la vraie gestion des utilisateurs et ses contrôles de droits. -->
<div class="rv-admin-users" data-rv-users>
    <?php require __DIR__.'/admin_utilisateurs.php'; ?>
</div>

<!-- Référentiels : chaque liste comporte sa recherche indépendante. -->
<section id="parametres" class="rv-admin-section">
    <h2>Référentiels</h2>
    <div class="rv-admin-reference-grid">
        <?php
        // Noms des tables et formulaires fixes, jamais saisis par le visiteur.
        $referentiels=[
            ['id'=>'categories','titre'=>'Catégories','lignes'=>$cats,'action'=>'categorie','champs'=>['nom'=>['Nouvelle catégorie','text']]],
            ['id'=>'magasins','titre'=>'Magasins','lignes'=>q('SELECT * FROM magasins')->fetchAll(),'action'=>'magasin','champs'=>['nom'=>['Nom','text'],'adresse'=>['Adresse','text'],'ville'=>['Ville','text'],'code_postal'=>['Code postal','text'],'horaires'=>['Horaires','text'],'telephone'=>['Téléphone','text']]],
            ['id'=>'relais','titre'=>'Points relais','lignes'=>q('SELECT * FROM relais')->fetchAll(),'action'=>'relais','champs'=>['nom'=>['Nom','text'],'adresse'=>['Adresse','text']]],
            ['id'=>'promotions','titre'=>'Promotions','lignes'=>q('SELECT * FROM promotions')->fetchAll(),'action'=>'promotion','champs'=>['code'=>['Code','text'],'pourcentage'=>['Pourcentage (1 à 80)','number'],'debut'=>['Début','date'],'fin'=>['Fin','date']]]
        ];
        foreach($referentiels as $ref): ?>
            <details class="carte interieur rv-admin-reference" data-rv-group>
                <summary><?=e($ref['titre'])?> (<?=count($ref['lignes'])?>)</summary>
                <?php $adminFiltres($ref['id'],[],['nom-asc'=>'Nom A–Z']); $adminDebutListe(); ?>
                <div class="rv-admin-ref-list" data-rv-list>
                    <?php foreach($ref['lignes'] as $r):
                        $nom=$r['nom']??$r['code'];
                        $lib=$ref['id']==='promotions'?$nom.' · '.$r['pourcentage'].' % · '.$r['debut'].' / '.$r['fin']:$nom.(!empty($r['ville'])?' · '.$r['ville']:'').(!empty($r['adresse'])?' · '.$r['adresse']:'');
                    ?>
                        <div data-rv-item data-nom="<?=e($nom)?>" data-search="<?=e($lib)?>"><?=e($lib)?></div>
                    <?php endforeach; ?>
                </div>
                <?php $adminFinListe(); ?>
                <details class="rv-admin-reference-create"><summary>+ Ajouter</summary>
                    <?php form($ref['action']);foreach($ref['champs'] as $cle=>[$label,$type])input($cle,$label,$type);bouton('Ajouter'); ?>
                </details>
            </details>
        <?php endforeach;?>
    </div>
</section>

<!-- Messages et notifications : aucune action d'envoi n'est déclenchée par les filtres. -->
<section id="messages" class="rv-admin-section">
    <h2>Messages</h2>
    <div data-rv-group>
        <?php $adminFiltres('messages',['statut'=>'Statut'],['id-desc'=>'Plus récents','id-asc'=>'Plus anciens','nom-asc'=>'Expéditeur A–Z']); $adminDebutListe(); ?>
        <div class="rv-admin-grid" data-rv-list>
        <?php foreach(q('SELECT * FROM messages ORDER BY id DESC') as $m): $etat=$m['traite']?'Traité':'À traiter'; ?>
            <article class="carte interieur" data-rv-item data-id="<?=(int)$m['id']?>" data-nom="<?=e($m['nom'])?>" data-statut="<?=e($etat)?>" data-search="<?=e(implode(' ',[$m['id'],$m['nom'],$m['email'],$m['contenu']]))?>">
                <div class="rv-admin-meta"><small>Message #<?=(int)$m['id']?></small><span class="rv-admin-pill" data-tone="<?=$m['traite']?'green':'amber'?>"><?=e($etat)?></span></div>
                <h3><?=e($m['nom'])?></h3><p class="rv-admin-muted"><?=e($m['email'])?></p><p><?=nl2br(e($m['contenu']))?></p>
                <?php if(!$m['traite']){form('message_traite',['id'=>$m['id']]);bouton('Marquer comme traité');} ?>
            </article>
        <?php endforeach; ?>
        </div>
        <?php $adminFinListe(); ?>
    </div>
</section>

<section id="notifications" class="rv-admin-section">
    <h2>Notifications</h2>
    <p>Historique des 50 dernières notifications enregistrées.</p>
    <div data-rv-group>
        <?php $adminFiltres('notifications',['statut'=>'Statut'],['id-desc'=>'Plus récentes','id-asc'=>'Plus anciennes','nom-asc'=>'Destinataire A–Z']); $adminDebutListe(); ?>
        <div class="rv-admin-table-wrap"><table class="rv-admin-table"><thead><tr><th scope="col">N°</th><th scope="col">Destinataire</th><th scope="col">Sujet</th><th scope="col">Statut</th></tr></thead><tbody data-rv-list>
        <?php foreach(q('SELECT * FROM notifications ORDER BY id DESC LIMIT 50') as $n): ?>
            <tr data-rv-item data-id="<?=(int)$n['id']?>" data-nom="<?=e($n['email'])?>" data-statut="<?=e(statut($n['statut']))?>" data-search="<?=e(implode(' ',[$n['id'],$n['email'],$n['sujet']]))?>"><td>#<?=(int)$n['id']?></td><td><?=e($n['email'])?></td><td><?=e($n['sujet'])?></td><td><?php badge($n['statut']); ?></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
        <?php $adminFinListe(); ?>
    </div>
</section>

<?php if($role===4): ?>
<!-- Le journal reste strictement réservé au super-administrateur. -->
<section id="journal" class="rv-admin-section">
    <h2>Journal d’administration</h2>
    <p>Les 50 dernières opérations enregistrées dans le journal.</p>
    <div data-rv-group>
        <?php $adminFiltres('journal',['auteur'=>'Utilisateur','type'=>'Type d’action'],['id-desc'=>'Plus récentes','id-asc'=>'Plus anciennes','nom-asc'=>'Utilisateur A–Z'],['date-debut'=>'Du','date-fin'=>'Au']); $adminDebutListe(); ?>
        <div class="rv-admin-table-wrap"><table class="rv-admin-table"><thead><tr><th scope="col">Date et heure</th><th scope="col">Utilisateur</th><th scope="col">Type</th><th scope="col">Action</th></tr></thead><tbody data-rv-list>
        <?php foreach(q('SELECT j.*,u.nom FROM journal j LEFT JOIN utilisateurs u ON u.id=j.utilisateur_id ORDER BY j.id DESC LIMIT 50') as $j):
            $auteur=$j['nom']??'Compte supprimé';
            // Classement visuel par mots-clés dans le texte existant, sans modifier le journal.
            $action=(string)$j['action'];
            $type=match(true){
                (bool)preg_match('/\b(commandes?|paiements?)\b/iu',$action)=>'Commande',
                (bool)preg_match('/\b(dons?|retraits?|réservation)\b/iu',$action)=>'Don et retrait',
                (bool)preg_match('/\b(créations?|designer)\b/iu',$action)=>'Création',
                (bool)preg_match('/\b(produits?|stocks?)\b/iu',$action)=>'Catalogue',
                (bool)preg_match('/\b(utilisateurs?|comptes?|rôles?)\b/iu',$action)=>'Compte',
                default=>'Autre'
            };
        ?>
            <tr data-rv-item data-id="<?=(int)$j['id']?>" data-nom="<?=e($auteur)?>" data-auteur="<?=e($auteur)?>" data-type="<?=e($type)?>" data-date="<?=e(substr((string)$j['cree_le'],0,10))?>" data-search="<?=e(implode(' ',[$j['cree_le'],$auteur,$type,$action]))?>"><td><time datetime="<?=e(str_replace(' ','T',$j['cree_le']))?>"><?=e($j['cree_le'])?></time></td><td><?=e($auteur)?></td><td><span class="rv-admin-pill"><?=e($type)?></span></td><td><?=e($action)?></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
        <?php $adminFinListe(); ?>
    </div>
</section>
<?php endif; ?>
    </div>
</div>
<script src="JS/admin-pilotage.js?v=2" defer></script>

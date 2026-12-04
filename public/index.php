<?php

require __DIR__ . '/../commun/fonctions.php';

$p = $_GET['p'] ?? 'accueil';
$u = user();
$err = '';

// ==========================================
// 1. TRAITEMENT DES FORMULAIRES
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        if (!hash_equals(token(), $_POST['csrf'] ?? '')) {
            fail('Formulaire expiré.');
        }

        $a = $_POST['action'] ?? '';

        switch ($a) {

            // CONNEXION

            case 'login':

                $v = q(
                    'SELECT * FROM utilisateur WHERE email = ?',
                    [$_POST['email']]
                )->fetch();

                if (!$v || !password_verify($_POST['mdp'], $v['mdp'])) {
                    fail('Identifiants incorrects.');
                }

                session_regenerate_id(true);
                $_SESSION['uid'] = $v['id'];

                go('compte');
                break;

            // DÉCONNEXION

            case 'logout':

                session_destroy();
                go('accueil');
                break;

            // INSCRIPTION ET CRÉATION DE COMPTE

            case 'register':
            case 'create_user':

                $role = 1;

                if ($a === 'create_user') {

                    guard([3]);
                    $role = (int) $_POST['role'];

                    if (!in_array($role, [2, 3], true)) {
                        fail('Rôle invalide.');
                    }
                }

                $nom = trim($_POST['nom'] ?? '');
                $prenom = trim($_POST['prenom'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $mdp = $_POST['mdp'] ?? '';

                if (
                    !$nom ||
                    !$prenom ||
                    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
                    strlen($mdp) < 12
                ) {
                    fail('Informations invalides. Mot de passe de 12 caractères minimum.');
                }

                q(
                    'INSERT INTO utilisateur
                    (nom, prenom, email, mdp, date_inscription, role_id)
                    VALUES (?, ?, ?, ?, CURDATE(), ?)',
                    [
                        $nom,
                        $prenom,
                        $email,
                        password_hash($mdp, PASSWORD_DEFAULT),
                        $role
                    ]
                );

                flash('Compte créé avec succès.');

                go($a === 'register' ? 'connexion' : 'admin');
                break;

            // GESTION DU PANIER

            case 'cart':

                $u = guard([1]);

                $id = (int) $_POST['id'];
                $quantite = (int) ($_POST['quantite'] ?? 1);

                if (!in_array($quantite, [0, 1], true)) {
                    fail('Quantité invalide.');
                }

                $produit = q(
                    'SELECT id FROM produit WHERE id = ?',
                    [$id]
                )->fetch();

                if (!$produit) {
                    fail('Produit introuvable.');
                }

                q(
                    'INSERT IGNORE INTO panier
                    (utilisateur_id, date_creation)
                    VALUES (?, NOW())',
                    [$u['id']]
                );

                $panierId = q(
                    'SELECT id FROM panier WHERE utilisateur_id = ?',
                    [$u['id']]
                )->fetchColumn();

                if ($quantite === 0) {

                    q(
                        'DELETE FROM contenir
                        WHERE panier_id = ? AND produit_id = ?',
                        [$panierId, $id]
                    );

                } else {

                    q(
                        'INSERT IGNORE INTO contenir
                        (panier_id, produit_id)
                        VALUES (?, ?)',
                        [$panierId, $id]
                    );
                }

                go('panier');
                break;

            // VALIDATION DE LA COMMANDE

            case 'checkout':

                $u = guard([1]);

                $pdo->beginTransaction();

                q(
                    'SELECT id FROM utilisateur WHERE id = ? FOR UPDATE',
                    [$u['id']]
                );

                $items = cart($u['id']);

                if (!$items) {
                    fail('Votre panier est vide.');
                }

                if (($_POST['simulation'] ?? '') !== 'accepte') {
                    fail('Paiement simulé refusé.');
                }

                $montant = 0;

                foreach ($items as $item) {

                    $reduction = promo($item['id']);

                    $montant += (int) round(
                        $item['prix'] * 100 *
                        (1 - $reduction / 100)
                    );
                }

                q(
                    'INSERT INTO commande
                    (
                        date_commande,
                        montant_total,
                        statut,
                        mode_de_paiement,
                        lieu_vente,
                        utilisateur_id
                    )
                    VALUES (NOW(), ?, ?, ?, ?, ?)',
                    [
                        $montant / 100,
                        'confirmee',
                        'paiement simule',
                        'en ligne',
                        $u['id']
                    ]
                );

                $commandeId = $pdo->lastInsertId();

                foreach ($items as $item) {

                    q(
                        'INSERT INTO pouvoir
                        (commande_id, produit_id)
                        VALUES (?, ?)',
                        [$commandeId, $item['id']]
                    );
                }

                q(
                    'DELETE c FROM contenir c
                    INNER JOIN panier p ON p.id = c.panier_id
                    WHERE p.utilisateur_id = ?',
                    [$u['id']]
                );

                $pdo->commit();

                flash('Commande confirmée avec succès.');

                go('commandes');
                break;

            // DÉCLARATION D'UN DON

            case 'don':

                $u = guard([1]);

                $quantite = (int) $_POST['quantite'];
                $description = trim($_POST['description']);

                if ($quantite < 1 || !$description) {
                    fail('Don invalide.');
                }

                q(
                    'INSERT INTO don
                    (
                        description,
                        quantite,
                        date_don,
                        statut,
                        utilisateur_id,
                        magasin_id
                    )
                    VALUES (?, ?, CURDATE(), ?, ?, ?)',
                    [
                        $description,
                        $quantite,
                        'declare',
                        $u['id'],
                        (int) $_POST['magasin']
                    ]
                );

                flash('Votre don a été enregistré.');

                go('dons');
                break;

            // NOUVELLE CRÉATION

            case 'creation':

                $u = guard([2]);

                $pdo->beginTransaction();

                $donId = (int) ($_POST['don'] ?? 0);

                $don = q(
                    'SELECT id FROM don
                    WHERE id = ? AND statut = ?',
                    [$donId, 'accepte']
                )->fetch();

                if (!$don) {
                    fail('Don indisponible.');
                }

                if (!trim($_POST['nom'] ?? '')) {
                    fail('Le nom est obligatoire.');
                }

                q(
                    'INSERT INTO creation
                    (
                        nom,
                        description,
                        date_creation,
                        statut,
                        type_matiere,
                        utilisateur_id
                    )
                    VALUES (?, ?, CURDATE(), ?, ?, ?)',
                    [
                        $_POST['nom'],
                        $_POST['description'],
                        'soumise',
                        $_POST['type_matiere'],
                        $u['id']
                    ]
                );

                $creationId = $pdo->lastInsertId();

                q(
                    'INSERT INTO transformer
                    (don_id, creation_id)
                    VALUES (?, ?)',
                    [$donId, $creationId]
                );

                $pdo->commit();

                flash('Création soumise à validation.');

                go('designer');
                break;

            // VALIDATION DES DONS ET CRÉATIONS

            case 'decision':

                guard([3]);

                $type = $_POST['type'] ?? '';

                if (!in_array($type, ['don', 'creation'], true)) {
                    fail('Type invalide.');
                }

                $statut = $_POST['decision'] === 'accepte'
                    ? 'accepte'
                    : 'refuse';

                $ancienStatut = $type === 'don'
                    ? 'declare'
                    : 'soumise';

                q(
                    "UPDATE $type SET statut = ?
                    WHERE id = ? AND statut = ?",
                    [
                        $statut,
                        (int) $_POST['id'],
                        $ancienStatut
                    ]
                );

                go('admin');
                break;

            // AJOUT OU MODIFICATION D'UN PRODUIT

            case 'product':

                guard([3]);

                $prix = filter_var(
                    $_POST['prix'],
                    FILTER_VALIDATE_FLOAT
                );

                if (
                    $prix === false ||
                    $prix < 0 ||
                    !trim($_POST['nom'] ?? '')
                ) {
                    fail('Produit invalide.');
                }

                $id = (int) ($_POST['id'] ?? 0);

                $donnees = [
                    $_POST['nom'],
                    $_POST['description'],
                    $_POST['taille'],
                    $prix,
                    $_POST['couleur'],
                    $_POST['lieu_disponibilite'],
                    (int) $_POST['categorie']
                ];

                if ($id) {

                    $donnees[] = $id;

                    q(
                        'UPDATE produit SET
                        nom = ?,
                        description = ?,
                        taille = ?,
                        prix = ?,
                        couleur = ?,
                        lieu_disponibilite = ?,
                        categorie_id = ?
                        WHERE id = ?',
                        $donnees
                    );

                } else {

                    q(
                        'INSERT INTO produit
                        (
                            nom,
                            description,
                            taille,
                            prix,
                            couleur,
                            lieu_disponibilite,
                            categorie_id,
                            date_ajout
                        )
                        VALUES (?, ?, ?, ?, ?, ?, ?, CURDATE())',
                        $donnees
                    );
                }

                flash('Produit enregistré.');

                go('admin');
                break;

            // SUIVI DES COMMANDES

            case 'status':

                guard([3]);

                $transitions = [
                    'confirmee' => 'preparation',
                    'preparation' => 'expediee',
                    'expediee' => 'livree'
                ];

                $commande = q(
                    'SELECT * FROM commande WHERE id = ?',
                    [(int) $_POST['id']]
                )->fetch();

                if (!$commande) {
                    fail('Commande introuvable.');
                }

                $suivant = $transitions[$commande['statut']] ?? null;

                if (!$suivant) {
                    fail('Modification impossible.');
                }

                q(
                    'UPDATE commande SET statut = ?
                    WHERE id = ? AND statut = ?',
                    [
                        $suivant,
                        $commande['id'],
                        $commande['statut']
                    ]
                );

                go('admin');
                break;

            // AJOUT DES CATÉGORIES, MAGASINS ET PROMOTIONS

            case 'entity':

                guard([3]);

                switch ($_POST['type']) {

                    case 'categorie':

                        q(
                            'INSERT INTO categorie (nom, type)
                            VALUES (?, ?)',
                            [$_POST['nom'], $_POST['categorie_type']]
                        );

                        break;

                    case 'magasin':

                        q(
                            'INSERT INTO magasin
                            (
                                nom,
                                ville,
                                adresse,
                                code_postal,
                                telephone,
                                horaire
                            )
                            VALUES (?, ?, ?, ?, ?, ?)',
                            [
                                $_POST['nom'],
                                $_POST['ville'],
                                $_POST['adresse'],
                                $_POST['code_postal'],
                                $_POST['telephone'],
                                $_POST['horaire']
                            ]
                        );

                        break;

                    case 'promo':

                        $pourcentage = filter_var(
                            $_POST['pourcentage'],
                            FILTER_VALIDATE_FLOAT
                        );

                        if (
                            $pourcentage === false ||
                            $pourcentage <= 0 ||
                            $pourcentage > 100 ||
                            $_POST['debut'] > $_POST['fin']
                        ) {
                            fail('Promotion invalide.');
                        }

                        $pdo->beginTransaction();

                        q(
                            'INSERT INTO promotion
                            (nom, pourcentage, date_debut, date_fin)
                            VALUES (?, ?, ?, ?)',
                            [
                                $_POST['nom'],
                                $pourcentage,
                                $_POST['debut'],
                                $_POST['fin']
                            ]
                        );

                        $promotionId = $pdo->lastInsertId();

                        q(
                            'INSERT INTO beneficier
                            (produit_id, promotion_id)
                            VALUES (?, ?)',
                            [
                                (int) $_POST['produit'],
                                $promotionId
                            ]
                        );

                        $pdo->commit();

                        break;

                    default:

                        fail('Type inconnu.');
                }

                flash('Enregistrement effectué.');

                go('admin');
                break;

            default:

                fail('Action inconnue.');
        }

    } catch (Throwable $ex) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $err = $ex instanceof PDOException
            ? 'Opération impossible. Vérifiez les données.'
            : $ex->getMessage();

        error_log($ex->getMessage());
    }
}

// ==========================================
// 2. FONCTIONS D'AFFICHAGE
// ==========================================

function form($action)
{
    echo '<form method="post">';

    csrf();

    echo '<input type="hidden" name="action" value="'
        . e($action) . '">';
}

function options($sql, $selection = null)
{
    foreach (q($sql) as $r) {

        $selected = (string) $selection === (string) $r['id']
            ? ' selected'
            : '';

        echo '<option value="' . e($r['id']) . '"'
            . $selected . '>'
            . e($r['nom']) . '</option>';
    }
}

function input($name, $label, $type = 'text', $value = '')
{
    echo '<label>' . e($label)
        . '<input required name="' . e($name)
        . '" type="' . e($type)
        . '" value="' . e($value)
        . '"></label>';
}

function imageProduit($produit)
{
    return !empty($produit['image'])
        ? basename($produit['image'])
        : 'illustration.svg';
}

function products($items)
{
    if (!$items) {
        echo '<p>Aucun produit disponible actuellement.</p>';
        return;
    }

    echo '<div class="grid">';

    foreach ($items as $i) {

        $reduction = promo($i['id']);

        echo '<article class="product">';

        echo '<a href="?p=produit&id=' . (int) $i['id'] . '">';

        echo '<img src="Images/' . e(imageProduit($i))
            . '" alt="' . e($i['nom']) . '">';

        echo '<h3>' . e($i['nom']) . '</h3></a>';

        echo '<span class="tag">'
            . e($i['taille'] ?? 'Seconde main')
            . '</span>';

        if ($reduction > 0) {

            echo '<p><del>' . money($i['prix']) . '</del> ';

            echo money(
                $i['prix'] * (1 - $reduction / 100)
            ) . '</p>';

        } else {

            echo '<p>' . money($i['prix']) . '</p>';
        }

        echo '</article>';
    }

    echo '</div>';
}

function montantPanier($items)
{
    $montant = 0;

    foreach ($items as $item) {

        $montant += (int) round(
            $item['prix'] * 100 *
            (1 - promo($item['id']) / 100)
        );
    }

    return $montant / 100;
}

function formulaireProduit($i = [])
{
    form('product');

    echo '<input type="hidden" name="id" value="'
        . (int) ($i['id'] ?? 0) . '">';

    input('nom', 'Nom', 'text', $i['nom'] ?? '');
    input('description', 'Description', 'text', $i['description'] ?? '');
    input('taille', 'Taille', 'text', $i['taille'] ?? '');
    input('couleur', 'Couleur', 'text', $i['couleur'] ?? '');

    echo '<label>Prix
        <input type="number" name="prix" min="0"
        step="0.01" required value="'
        . e($i['prix'] ?? '') . '">
        </label>';

    input(
        'lieu_disponibilite',
        'Lieu de disponibilité',
        'text',
        $i['lieu_disponibilite'] ?? ''
    );

    echo '<label>Catégorie<select name="categorie" required>';

    options(
        'SELECT id, nom FROM categorie ORDER BY nom',
        $i['categorie_id'] ?? null
    );

    echo '</select></label>';

    echo '<button>Enregistrer</button></form>';
}

// ==========================================
// 3. CONTRÔLE DES ACCÈS
// ==========================================

if (in_array($p, ['panier', 'checkout', 'commandes', 'dons'])) {
    $u = guard([1]);
}

if ($p === 'designer') {
    $u = guard([2]);
}

if ($p === 'admin') {
    $u = guard([3]);
}

if ($p === 'compte' && !$u) {
    go('connexion');
}

// ==========================================
// 4. EN-TÊTE
// ==========================================

require __DIR__ . '/../commun/entete.php';

if ($err) {
    echo '<div class="alert" role="alert">'
        . e($err) . '</div>';
}

if (isset($_SESSION['flash'])) {

    echo '<div class="notice">'
        . e($_SESSION['flash']) . '</div>';

    unset($_SESSION['flash']);
}

// ==========================================
// 5. PAGES DU SITE
// ==========================================

switch ($p):

case 'accueil':
?>

<section class="hero home-hero">

    <div>

        <span class="eyebrow">
            SECONDE MAIN · PREMIER CHOIX
        </span>

        <h1>Le style a plus d’une <em>vie.</em></h1>

        <p>
            Des pièces choisies, des histoires à continuer.
            Réinventez votre quotidien sans repartir de zéro.
        </p>

        <a class="button" href="?p=catalogue">
            Explorer la collection →
        </a>

    </div>

    <img src="Images/illustration.svg"
         alt="Illustration de la collection Revogue">

</section>

<section class="home-section">

    <span class="eyebrow">À CHACUN SON STYLE</span>

    <h2>Explorez nos univers.</h2>

    <div class="home-categories">

        <?php foreach (
            q('SELECT id, nom FROM categorie ORDER BY nom')
            as $categorie
        ): ?>

            <a href="?p=catalogue&amp;categorie=<?= (int) $categorie['id'] ?>">

                <?= e($categorie['nom']) ?>

                <span>→</span>

            </a>

        <?php endforeach; ?>

    </div>

</section>

<section class="home-section">

    <div class="home-heading">

        <div>

            <span class="eyebrow">LES NOUVEAUTÉS</span>

            <h2>Les dernières trouvailles.</h2>

        </div>

        <a href="?p=catalogue">
            Toute la collection →
        </a>

    </div>

    <?php

    products(
        q('SELECT * FROM produit ORDER BY id DESC LIMIT 8')
        ->fetchAll()
    );

    ?>

</section>

<section class="home-impact">

    <div>

        <span class="eyebrow">NOTRE ENGAGEMENT</span>

        <h2>Rien ne se perd. Tout se réinvente.</h2>

        <p>
            Donnez une seconde vie à vos articles et découvrez
            les créations issues de notre démarche circulaire.
        </p>

        <a class="button"
           href="?p=<?= !$u ? 'connexion' : ((int) $u['role_id'] === 1 ? 'dons' : 'magasins') ?>">

            Découvrir comment participer

        </a>

    </div>

    <img src="Images/sac.svg"
         alt="Illustration d’un sac">

</section>

<section class="home-section">

    <h2>À votre façon.</h2>

    <div class="home-services">

        <article>

            <i class="fa-solid fa-bag-shopping"></i>

            <h3>En ligne</h3>

            <p>Découvrez notre collection de seconde main.</p>

        </article>

        <article>

            <i class="fa-solid fa-recycle"></i>

            <h3>Faire un don</h3>

            <p>Participez à notre démarche circulaire.</p>

        </article>

        <article>

            <i class="fa-solid fa-store"></i>

            <h3>En boutique</h3>

            <p>Découvrez nos magasins Revogue.</p>

            <a href="?p=magasins">Nos boutiques →</a>

        </article>

    </div>

</section>

<?php
break;

// ==========================================
// CATALOGUE
// ==========================================

case 'catalogue':
?>

<h1>La collection.</h1>

<form method="get" class="filters">

    <input type="hidden" name="p" value="catalogue">

    <input name="recherche"
           placeholder="Rechercher une pièce"
           value="<?= e($_GET['recherche'] ?? '') ?>">

    <select name="categorie">

        <option value="0">Toutes les catégories</option>

        <?php

        options(
            'SELECT id, nom FROM categorie ORDER BY nom',
            $_GET['categorie'] ?? 0
        );

        ?>

    </select>

    <button>Filtrer</button>

</form>

<?php

$c = (int) ($_GET['categorie'] ?? 0);

products(
    q(
        'SELECT * FROM produit
        WHERE nom LIKE ?
        AND (? = 0 OR categorie_id = ?)
        ORDER BY id DESC',
        [
            '%' . ($_GET['recherche'] ?? '') . '%',
            $c,
            $c
        ]
    )->fetchAll()
);

break;

// ==========================================
// FICHE PRODUIT
// ==========================================

case 'produit':

$i = q(
    'SELECT * FROM produit WHERE id = ?',
    [(int) ($_GET['id'] ?? 0)]
)->fetch();

if (!$i) {

    echo '<h1>Produit introuvable.</h1>';
    break;
}

?>

<section class="hero">

    <img src="Images/<?= e(imageProduit($i)) ?>"
         alt="<?= e($i['nom']) ?>">

    <div>

        <h1><?= e($i['nom']) ?></h1>

        <p><?= e($i['description']) ?></p>

        <p>Taille : <?= e($i['taille']) ?></p>

        <p>Couleur : <?= e($i['couleur']) ?></p>

        <p>
            Disponibilité :
            <?= e($i['lieu_disponibilite']) ?>
        </p>

        <h2>

            <?= money(
                $i['prix'] * (1 - promo($i['id']) / 100)
            ) ?>

        </h2>

        <?php if (!$u): ?>

            <a class="button" href="?p=connexion">
                Se connecter pour acheter
            </a>

        <?php elseif ((int) $u['role_id'] === 1): ?>

            <?php form('cart'); ?>

            <input type="hidden" name="id"
                   value="<?= (int) $i['id'] ?>">

            <input type="hidden" name="quantite" value="1">

            <button>Ajouter au panier</button>

            </form>

        <?php endif; ?>

    </div>

</section>

<?php
break;

// ==========================================
// CONNEXION ET INSCRIPTION
// ==========================================

case 'connexion':
case 'inscription':
?>

<section class="panel narrow">

    <h1>

        <?= $p === 'connexion'
            ? 'Connexion'
            : 'Créer un compte' ?>

    </h1>

    <?php

    form($p === 'connexion' ? 'login' : 'register');

    if ($p === 'inscription') {

        input('nom', 'Nom');
        input('prenom', 'Prénom');
    }

    input('email', 'Email', 'email');
    input('mdp', 'Mot de passe', 'password');

    ?>

    <?php if ($p === 'inscription'): ?>

        <p>12 caractères minimum.</p>

    <?php endif; ?>

    <button>Continuer</button>

    </form>

    <a href="?p=inscription">Créer un compte client</a>

</section>

<?php
break;

// ==========================================
// ESPACE PERSONNEL
// ==========================================

case 'compte':
?>

<h1>Bonjour <?= e($u['prenom']) ?>.</h1>

<div class="panel">

    <p><?= e($u['email']) ?></p>

    <a class="button"
       href="?p=<?= (int) $u['role_id'] === 1
           ? 'commandes'
           : ((int) $u['role_id'] === 2 ? 'designer' : 'admin') ?>">

        Ouvrir mon espace

    </a>

    <?php form('logout'); ?>

    <button class="secondary">Déconnexion</button>

    </form>

</div>

<?php
break;

// ==========================================
// PANIER
// ==========================================

case 'panier':

$items = cart($u['id']);

?>

<h1>Votre panier.</h1>

<?php foreach ($items as $i): ?>

    <div class="panel line">

        <img src="Images/<?= e(imageProduit($i)) ?>"
             alt="<?= e($i['nom']) ?>">

        <div>

            <h3><?= e($i['nom']) ?></h3>

            <?= money(
                $i['prix'] * (1 - promo($i['id']) / 100)
            ) ?>

        </div>

        <?php form('cart'); ?>

        <input type="hidden" name="id"
               value="<?= (int) $i['id'] ?>">

        <input type="hidden" name="quantite" value="0">

        <button class="secondary">Supprimer</button>

        </form>

    </div>

<?php endforeach; ?>

<h2>Total : <?= money(montantPanier($items)) ?></h2>

<?php if ($items): ?>

    <a class="button" href="?p=checkout">
        Finaliser ma commande
    </a>

<?php else: ?>

    <p>Votre panier est vide.</p>

<?php endif; ?>

<?php
break;

// ==========================================
// PAIEMENT
// ==========================================

case 'checkout':

$items = cart($u['id']);

?>

<h1>Finaliser la commande.</h1>

<?php if (!$items): ?>

    <p>Votre panier est vide.</p>

<?php else: ?>

    <div class="checkout">

        <section class="panel">

            <?php form('checkout'); ?>

            <h2>Paiement de démonstration</h2>

            <p>Aucune carte bancaire réelle. Aucun débit.</p>

            <label>

                Résultat du paiement

                <select name="simulation">

                    <option value="accepte">
                        Simuler un paiement accepté
                    </option>

                    <option value="refuse">
                        Simuler un paiement refusé
                    </option>

                </select>

            </label>

            <button>Confirmer ma commande</button>

            </form>

        </section>

        <aside class="panel summary">

            <h2>Récapitulatif</h2>

            <?php foreach ($items as $i): ?>

                <p>

                    <?= e($i['nom']) ?> ·

                    <?= money(
                        $i['prix'] * (1 - promo($i['id']) / 100)
                    ) ?>

                </p>

            <?php endforeach; ?>

            <h2>Total : <?= money(montantPanier($items)) ?></h2>

        </aside>

    </div>

<?php endif; ?>

<?php
break;

// ==========================================
// HISTORIQUE DES COMMANDES
// ==========================================

case 'commandes':
?>

<h1>Mes commandes.</h1>

<?php foreach (
    q(
        'SELECT * FROM commande
        WHERE utilisateur_id = ?
        ORDER BY id DESC',
        [$u['id']]
    ) as $c
): ?>

    <article class="panel">

        <h2>

            Commande #<?= (int) $c['id'] ?> ·

            <?= money($c['montant_total']) ?>

        </h2>

        <span class="tag"><?= e($c['statut']) ?></span>

        <p><?= e($c['date_commande']) ?></p>

        <?php foreach (
            q(
                'SELECT p.nom FROM pouvoir po
                INNER JOIN produit p ON p.id = po.produit_id
                WHERE po.commande_id = ?',
                [$c['id']]
            ) as $l
        ): ?>

            <p><?= e($l['nom']) ?></p>

        <?php endforeach; ?>

    </article>

<?php endforeach; ?>

<?php
break;

// ==========================================
// MAGASINS
// ==========================================

case 'magasins':
?>

<h1>Nos boutiques.</h1>

<div class="grid">

    <?php foreach (q('SELECT * FROM magasin') as $m): ?>

        <article class="panel">

            <h2><?= e($m['nom']) ?></h2>

            <p><?= e($m['adresse']) ?></p>

            <p>
                <?= e($m['code_postal']) ?>
                <?= e($m['ville']) ?>
            </p>

            <p><?= e($m['telephone']) ?></p>

            <p><?= e($m['horaire']) ?></p>

        </article>

    <?php endforeach; ?>

</div>

<?php
break;

// ==========================================
// DONS
// ==========================================

case 'dons':
?>

<h1>Donner une seconde vie.</h1>

<section class="panel">

    <?php

    form('don');

    input('description', 'Description');
    input('quantite', 'Quantité', 'number');

    ?>

    <label>

        Boutique

        <select name="magasin" required>

            <?php options('SELECT id, nom FROM magasin'); ?>

        </select>

    </label>

    <button>Déclarer le don</button>

    </form>

</section>

<h2>Mes dons</h2>

<?php foreach (
    q(
        'SELECT * FROM don WHERE utilisateur_id = ?',
        [$u['id']]
    ) as $d
): ?>

    <article class="panel">

        <p><?= e($d['description']) ?></p>

        <p>Quantité : <?= (int) $d['quantite'] ?></p>

        <span class="tag"><?= e($d['statut']) ?></span>

    </article>

<?php endforeach; ?>

<?php
break;

// ==========================================
// ESPACE DESIGNER
// ==========================================

case 'designer':
?>

<h1>Atelier designer.</h1>

<section class="panel">

    <h2>Nouvelle création</h2>

    <?php

    form('creation');

    input('nom', 'Nom');
    input('description', 'Description');
    input('type_matiere', 'Type de matière');

    ?>

    <label>

        Don accepté

        <select name="don" required>

            <?php

            options(
                'SELECT id, description AS nom
                FROM don WHERE statut = "accepte"'
            );

            ?>

        </select>

    </label>

    <button>Soumettre</button>

    </form>

</section>

<h2>Mes créations</h2>

<?php foreach (
    q(
        'SELECT * FROM creation WHERE utilisateur_id = ?',
        [$u['id']]
    ) as $c
): ?>

    <article class="panel">

        <h3><?= e($c['nom']) ?></h3>

        <p><?= e($c['description']) ?></p>

        <p><?= e($c['type_matiere']) ?></p>

        <span class="tag"><?= e($c['statut']) ?></span>

    </article>

<?php endforeach; ?>

<?php
break;

// ==========================================
// ESPACE ADMINISTRATEUR
// ==========================================

case 'admin':
?>

<h1>Administration.</h1>

<div class="grid stats">

    <?php foreach (
        ['produit', 'commande', 'utilisateur', 'don']
        as $t
    ): ?>

        <div class="panel">

            <strong>

                <?= q('SELECT COUNT(*) FROM ' . $t)->fetchColumn() ?>

            </strong>

            <p><?= e(ucfirst($t)) ?></p>

        </div>

    <?php endforeach; ?>

</div>

<section class="panel">

    <h2>Créer un compte professionnel</h2>

    <?php

    form('create_user');

    input('nom', 'Nom');
    input('prenom', 'Prénom');
    input('email', 'Email', 'email');
    input('mdp', 'Mot de passe (12 caractères)', 'password');

    ?>

    <select name="role">

        <option value="2">Designer</option>
        <option value="3">Administrateur</option>

    </select>

    <button>Créer</button>

    </form>

</section>

<section class="panel">

    <h2>Utilisateurs</h2>

    <?php foreach (
        q(
            'SELECT u.*, r.nom AS role_nom
            FROM utilisateur u
            INNER JOIN role r ON r.id = u.role_id
            ORDER BY u.id'
        ) as $v
    ): ?>

        <div class="line">

            <?= e($v['prenom']) ?>
            <?= e($v['nom']) ?> ·
            <?= e($v['email']) ?> ·
            <?= e($v['role_nom']) ?>

        </div>

    <?php endforeach; ?>

</section>

<section class="panel">

    <h2>Ajouter un produit</h2>

    <?php formulaireProduit(); ?>

</section>

<details class="panel">

    <summary>Modifier les produits</summary>

    <?php foreach (q('SELECT * FROM produit') as $i): ?>

        <h3><?= e($i['nom']) ?></h3>

        <?php formulaireProduit($i); ?>

    <?php endforeach; ?>

</details>

<section class="panel">

    <h2>Commandes</h2>

    <?php foreach (
        q('SELECT * FROM commande ORDER BY id DESC')
        as $c
    ): ?>

        <p>

            #<?= (int) $c['id'] ?> ·
            <?= money($c['montant_total']) ?> ·
            <?= e($c['statut']) ?>

        </p>

        <?php

        $next = [
            'confirmee' => 'preparation',
            'preparation' => 'expediee',
            'expediee' => 'livree'
        ][$c['statut']] ?? null;

        ?>

        <?php if ($next): ?>

            <?php form('status'); ?>

            <input type="hidden" name="id"
                   value="<?= (int) $c['id'] ?>">

            <button>Passer à <?= e($next) ?></button>

            </form>

        <?php endif; ?>

    <?php endforeach; ?>

</section>

<?php foreach (['don', 'creation'] as $type): ?>

    <section class="panel">

        <h2>Validation : <?= e($type) ?></h2>

        <?php foreach (q('SELECT * FROM ' . $type) as $d): ?>

            <p>

                <?= e($d['description']) ?> ·
                <?= e($d['statut']) ?>

            </p>

            <?php if (
                in_array($d['statut'], ['declare', 'soumise'])
            ): ?>

                <?php form('decision'); ?>

                <input type="hidden" name="type"
                       value="<?= e($type) ?>">

                <input type="hidden" name="id"
                       value="<?= (int) $d['id'] ?>">

                <button name="decision" value="accepte">
                    Accepter
                </button>

                <button name="decision" value="refuse"
                        class="secondary">

                    Refuser

                </button>

                </form>

            <?php endif; ?>

        <?php endforeach; ?>

    </section>

<?php endforeach; ?>

<section class="panel">

    <h2>Ajouter une catégorie</h2>

    <?php form('entity'); ?>

    <input type="hidden" name="type" value="categorie">

    <?php

    input('nom', 'Nom');
    input('categorie_type', 'Type');

    ?>

    <button>Ajouter</button>

    </form>

</section>

<section class="panel">

    <h2>Ajouter un magasin</h2>

    <?php form('entity'); ?>

    <input type="hidden" name="type" value="magasin">

    <?php

    input('nom', 'Nom');
    input('ville', 'Ville');
    input('adresse', 'Adresse');
    input('code_postal', 'Code postal');
    input('telephone', 'Téléphone', 'tel');
    input('horaire', 'Horaires');

    ?>

    <button>Ajouter</button>

    </form>

</section>

<section class="panel">

    <h2>Ajouter une promotion</h2>

    <?php form('entity'); ?>

    <input type="hidden" name="type" value="promo">

    <?php

    input('nom', 'Nom de la promotion');
    input('pourcentage', 'Pourcentage', 'number');
    input('debut', 'Date de début', 'date');
    input('fin', 'Date de fin', 'date');

    ?>

    <label>

        Produit concerné

        <select name="produit" required>

            <?php options('SELECT id, nom FROM produit'); ?>

        </select>

    </label>

    <button>Ajouter</button>

    </form>

</section>

<?php
break;

// ==========================================
// PAGE INTROUVABLE
// ==========================================

default:

    http_response_code(404);

    echo '<h1>Page introuvable.</h1>';

endswitch;

// ==========================================
// 6. PIED DE PAGE
// ==========================================

require __DIR__ . '/../commun/footer.php';
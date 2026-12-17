<?php

/*
 * ============================================================
 * REVOGUE - FONCTIONS COMMUNES
 * ============================================================
 *
 * Ce fichier regroupe les fonctions utilisées dans le projet.
 *
 * 01. Base de données
 * 02. Sécurité et contrôle des accès
 * 03. Navigation et messages
 * 04. Validation des données
 * 05. Création des formulaires
 * 06. Affichage des statuts
 * 07. Journal et notifications
 * 08. Gestion des commandes
 * 09. Sécurité des images
 * 10. Affichage des produits et créations
 *
 */


/* ============================================================
   01. BASE DE DONNÉES
   ============================================================ */


/**
 * Exécute une requête SQL préparée.
 *
 * $sql : la requête SQL à exécuter.
 * $params : les valeurs à transmettre à la requête.
 *
 * Sécurité : les requêtes préparées permettent de séparer
 * les données des instructions SQL afin de limiter
 * les risques d'injection SQL.
 */
function q(string $sql, array $params = []): PDOStatement
{
    // Récupération de la connexion à la base de données.
    global $pdo;

    // Préparation de la requête SQL.
    $s = $pdo->prepare($sql);

    // Exécution avec les paramètres.
    $s->execute($params);

    // Retourne le résultat de la requête.
    return $s;
}


/**
 * Exécute plusieurs opérations dans une transaction SQL.
 *
 * Une transaction permet de valider toutes les opérations
 * ensemble ou de les annuler si une erreur survient.
 *
 * Exemple : création d'une commande et diminution du stock.
 */
function transaction(callable $fn)
{
    global $pdo;

    // Démarrage de la transaction.
    $pdo->beginTransaction();

    try {

        // Exécution des opérations.
        $r = $fn();

        // Validation des modifications dans la base.
        $pdo->commit();

        return $r;

    } catch (Throwable $x) {

        // En cas d'erreur, annulation des modifications.
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        // Transmission de l'erreur.
        throw $x;
    }
}


/* ============================================================
   02. SÉCURITÉ ET CONTRÔLE DES ACCÈS
   ============================================================ */


/**
 * Protège l'affichage des données dans le HTML.
 *
 * Sécurité : protection contre les attaques XSS.
 *
 * htmlspecialchars transforme certains caractères HTML
 * afin qu'ils soient affichés comme du texte.
 *
 * Exemple : empêcher un commentaire contenant une balise
 * script d'être interprété comme du code JavaScript.
 */
function e($v): string
{
    return htmlspecialchars(
        (string) $v,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}


/**
 * Récupère les informations de l'utilisateur connecté.
 *
 * La session contient son identifiant.
 * La base de données permet de vérifier que son compte
 * existe toujours et qu'il est actif.
 */
function utilisateur(): ?array
{
    // Vérification de la présence d'un identifiant en session.
    if (!isset($_SESSION['uid'])) {
        return null;
    }

    // Recherche de l'utilisateur actif dans la base.
    $utilisateur = q(
        'SELECT * FROM utilisateurs WHERE id=? AND actif=1',
        [(int) $_SESSION['uid']]
    )->fetch();

    // Retourne les informations ou null si le compte est absent.
    return $utilisateur ?: null;
}


/**
 * Vérifie les droits d'accès d'un utilisateur.
 *
 * Rôles de REVOGUE :
 *
 * 1 = Client
 * 2 = Designer
 * 3 = Administrateur
 * 4 = Super-administrateur
 *
 * Exemple :
 * garde([3, 4]) autorise uniquement les administrateurs
 * et les super-administrateurs.
 *
 * Sécurité : contrôle des accès côté serveur.
 */
function garde(array $roles = []): array
{
    // Récupération de l'utilisateur connecté.
    global $u;

    // Refuser l'accès si :
    // - l'utilisateur n'est pas connecté ;
    // - son rôle ne fait pas partie des rôles autorisés.
    if (
        !$u ||
        ($roles && !in_array((int) $u['role_id'], $roles, true))
    ) {

        // Code HTTP 403 : accès interdit.
        http_response_code(403);

        // Interruption du traitement normal.
        erreur('Accès réservé à un compte autorisé.');
    }

    // L'utilisateur est autorisé.
    return $u;
}


/**
 * Génère un jeton de sécurité CSRF.
 *
 * Un jeton CSRF est une valeur aléatoire associée à la session.
 *
 * Il est ajouté aux formulaires afin de permettre au serveur
 * de vérifier leur origine lors de leur traitement.
 *
 * La vérification du jeton reçu doit être effectuée
 * dans le code qui traite les formulaires.
 */
function csrf(): string
{
    // Création d'un jeton s'il n'existe pas déjà.
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}


/* ============================================================
   03. NAVIGATION ET MESSAGES
   ============================================================ */


/**
 * Génère l'adresse d'une page de REVOGUE.
 *
 * Exemple :
 * url('produit', ['id' => 5])
 *
 * Résultat :
 * index.php?p=produit&id=5
 */
function url(string $p, array $params = []): string
{
    return 'index.php?' . http_build_query(
        ['p' => $p] + $params
    );
}


/**
 * Redirige l'utilisateur vers une autre page.
 *
 * Le code HTTP 303 permet notamment de rediriger
 * après l'envoi d'un formulaire POST.
 */
function go(string $p, array $params = []): never
{
    header(
        'Location: ' . url($p, $params),
        true,
        303
    );

    exit;
}


/**
 * Enregistre un message temporaire dans la session.
 *
 * Exemple :
 * - Commande enregistrée.
 * - Produit ajouté au panier.
 * - Une erreur est survenue.
 *
 * $ok indique si l'opération a réussi.
 */
function flash(string $m, bool $ok = true): void
{
    $_SESSION['flash'] = [
        'message' => $m,
        'ok' => $ok
    ];
}


/**
 * Déclenche une erreur liée au fonctionnement de l'application.
 */
function erreur(string $m): never
{
    throw new DomainException($m);
}


/**
 * Vérifie qu'une condition est respectée.
 *
 * Si la condition est fausse, une erreur est déclenchée.
 */
function verifier(bool $condition, string $message): void
{
    if (!$condition) {
        erreur($message);
    }
}


/* ============================================================
   04. VALIDATION DES DONNÉES
   ============================================================ */


/**
 * Récupère une valeur envoyée par un formulaire POST.
 *
 * Vérifie que la valeur est bien une chaîne de caractères.
 * Supprime les espaces inutiles au début et à la fin.
 */
function post(string $cle): string
{
    $v = $_POST[$cle] ?? '';

    return is_string($v) ? trim($v) : '';
}


/**
 * Vérifie la longueur d'un champ de formulaire.
 *
 * $min : longueur minimale.
 * $max : longueur maximale.
 *
 * strlen mesure ici la longueur en octets.
 */
function champ(
    string $cle,
    int $max = 120,
    int $min = 1
): string
{
    $v = post($cle);

    verifier(
        strlen($v) >= $min && strlen($v) <= $max,
        "Champ invalide : $cle."
    );

    return $v;
}


/**
 * Vérifie qu'une valeur est un nombre entier
 * compris entre un minimum et un maximum.
 *
 * Exemple : quantité d'un produit ou d'un don.
 */
function entier(
    string $cle,
    int $min = 1,
    int $max = 1000000
): int
{
    $n = filter_var(
        post($cle),
        FILTER_VALIDATE_INT
    );

    verifier(
        $n !== false && $n >= $min && $n <= $max,
        "Nombre invalide : $cle."
    );

    return $n;
}


/**
 * Vérifie et convertit un prix en centimes.
 *
 * Exemple :
 * 19,99 euros devient 1999 centimes.
 *
 * Les prix sont manipulés sous forme de nombres entiers
 * afin de limiter les erreurs d'arrondi.
 */
function prix(string $s): int
{
    // Remplacement de la virgule par un point.
    $s = str_replace(',', '.', $s);

    // Vérification du format du prix.
    verifier(
        (bool) preg_match('/^\d{1,5}(\.\d{1,2})?$/D', $s),
        'Prix invalide.'
    );

    // Séparation des euros et des centimes.
    $p = explode('.', $s);

    return (int) $p[0] * 100
        + (int) str_pad($p[1] ?? '', 2, '0');
}


/**
 * Vérifie le format d'une adresse email.
 *
 * L'adresse est ensuite convertie en minuscules.
 */
function email_valide(): string
{
    // Longueur maximale : 190 octets.
    $v = champ('email', 190);

    // Vérification du format de l'adresse.
    verifier(
        (bool) filter_var($v, FILTER_VALIDATE_EMAIL),
        'Adresse email invalide.'
    );

    return strtolower($v);
}


/**
 * Convertit un montant en centimes vers un prix lisible.
 *
 * Exemple : 1999 devient 19,99 euros.
 */
function argent(int $c): string
{
    return number_format(
        $c / 100,
        2,
        ',',
        ' '
    ) . ' €';
}


/* ============================================================
   05. CRÉATION DES FORMULAIRES
   ============================================================ */


/**
 * Crée le début d'un formulaire HTML.
 *
 * Tous les formulaires utilisent la méthode POST.
 * Un jeton CSRF est ajouté automatiquement.
 *
 * $fichier permet d'autoriser l'envoi de fichiers.
 */
function form(
    string $action,
    array $champs = [],
    bool $fichier = false
): void
{
    // Ouverture du formulaire.
    echo '<form method="post"'
        . ($fichier ? ' enctype="multipart/form-data"' : '')
        . '>';

    // Ajout du jeton de sécurité CSRF.
    echo '<input type="hidden" name="csrf" value="'
        . e(csrf()) . '">';

    // Identification de l'action à effectuer.
    echo '<input type="hidden" name="action" value="'
        . e($action) . '">';

    // Ajout des champs cachés supplémentaires.
    foreach ($champs as $k => $v) {

        echo '<input type="hidden" name="'
            . e($k)
            . '" value="'
            . e($v)
            . '">';
    }
}


/**
 * Crée un champ de formulaire HTML.
 *
 * Exemple : nom, email, téléphone ou mot de passe.
 */
function input(
    string $nom,
    string $label,
    string $type = 'text',
    $valeur = '',
    bool $required = true
): void
{
    echo '<label>'
        . e($label)
        . '<input name="' . e($nom)
        . '" type="' . e($type)
        . '" value="' . e($valeur)
        . '"'
        . ($required ? ' required' : '')
        . '></label>';
}


/**
 * Crée une zone de texte sur plusieurs lignes.
 *
 * Exemple : description d'un produit ou d'un don.
 */
function textarea(
    string $nom,
    string $label,
    string $valeur = '',
    bool $required = true
): void
{
    echo '<label>'
        . e($label)
        . '<textarea name="' . e($nom)
        . '" rows="4"'
        . ($required ? ' required' : '')
        . '>'
        . e($valeur)
        . '</textarea></label>';
}


/**
 * Crée une liste déroulante à partir de données.
 *
 * Exemple : catégories, magasins ou rôles.
 */
function selecteur(
    string $nom,
    string $label,
    array $lignes,
    $choix = 0
): void
{
    echo '<label>'
        . e($label)
        . '<select name="' . e($nom) . '" required>'
        . '<option value="">Sélectionner</option>';

    // Création d'une option pour chaque élément.
    foreach ($lignes as $l) {

        echo '<option value="'
            . e($l['id'])
            . '"'
            . (
                (string) $choix === (string) $l['id']
                    ? ' selected'
                    : ''
            )
            . '>'
            . e($l['nom'])
            . '</option>';
    }

    echo '</select></label>';
}


/**
 * Crée un bouton de validation et ferme le formulaire.
 */
function bouton(string $texte, string $classe = ''): void
{
    echo '<button class="'
        . e($classe)
        . '" type="submit">'
        . e($texte)
        . '</button></form>';
}


/* ============================================================
   06. AFFICHAGE DES STATUTS
   ============================================================ */


/**
 * Transforme les statuts techniques de la base de données
 * en textes compréhensibles par les utilisateurs.
 */
function statut(string $s): string
{
    $statuts = [

        // Statuts des dons.
        'declare' => 'À déposer',
        'disponible' => 'Disponible',
        'reserve' => 'Réservé',
        'recupere' => 'Récupéré',
        'transforme' => 'Transformé',
        'refuse' => 'Refusé',
        'annule' => 'Annulé',

        // Statuts des créations.
        'brouillon' => 'Brouillon',
        'soumise' => 'En validation',
        'correction' => 'À corriger',
        'validee' => 'Validée',

        // Statuts des commandes.
        'confirmee' => 'Confirmée',
        'preparation' => 'En préparation',
        'pret' => 'Prête au retrait',
        'expedie' => 'Expédiée',
        'livree' => 'Terminée',

        // Statuts des emails.
        'local' => 'Copie locale',
        'en_attente' => 'À envoyer',
        'envoye' => 'Remis au transport mail',
        'echec' => 'Échec'
    ];

    // Retourne le texte correspondant au statut.
    return $statuts[$s] ?? $s;
}


/**
 * Affiche un badge représentant un statut.
 */
function badge(string $s): void
{
    echo '<span class="badge" data-etat="'
        . e($s)
        . '">'
        . e(statut($s))
        . '</span>';
}


/* ============================================================
   07. JOURNAL ET NOTIFICATIONS
   ============================================================ */


/**
 * Enregistre une action dans le journal de l'application.
 *
 * Permet de conserver une trace des actions effectuées
 * par les utilisateurs.
 */
function audit(string $m): void
{
    global $u;

    q(
        'INSERT INTO journal(utilisateur_id,action)
         VALUES (?,?)',
        [$u['id'], $m]
    );
}


/**
 * Enregistre une notification dans la base de données.
 *
 * $id : identifiant de l'utilisateur.
 * $s : sujet de la notification.
 * $m : contenu du message.
 * $commande : identifiant de la commande si nécessaire.
 *
 * Cette fonction prépare la notification.
 * L'envoi réel de l'email est géré séparément.
 */
function notification(
    int $id,
    string $s,
    string $m,
    ?int $commande = null
): void
{
    // Recherche de l'adresse email du destinataire.
    $email = q(
        'SELECT email FROM utilisateurs WHERE id=?',
        [$id]
    )->fetchColumn();

    // Vérification de l'activation du système d'envoi.
    $etat = configuration()['mail']
        ? 'en_attente'
        : 'local';

    // Enregistrement de la notification.
    q(
        'INSERT INTO notifications
        (utilisateur_id,commande_id,email,sujet,contenu,statut)
        VALUES (?,?,?,?,?,?)',
        [$id, $commande, $email, $s, $m, $etat]
    );
}


/* ============================================================
   08. GESTION DES COMMANDES
   ============================================================ */


/**
 * Détermine le prochain statut d'une commande.
 *
 * Les étapes dépendent du statut actuel
 * et du mode de réception choisi.
 */
function suite_commande(array $c): ?string
{
    return match ($c['statut']) {

        'confirmee' => 'preparation',

        'preparation' => $c['reception'] === 'magasin'
            ? 'pret'
            : 'expedie',

        'pret', 'expedie' => 'livree',

        default => null
    };
}


/**
 * Calcule le montant d'une réduction en centimes.
 *
 * $total : montant initial en centimes.
 * $pct : pourcentage de réduction.
 */
function reduction(int $total, int $pct): int
{
    return intdiv($total * $pct + 50, 100);
}


/**
 * Détermine les frais selon le mode de réception.
 *
 * Les montants sont exprimés en centimes.
 */
function frais(string $mode): int
{
    return match ($mode) {

        // Livraison à domicile : 5,99 euros.
        'domicile' => 599,

        // Livraison en point relais : 3,99 euros.
        'relais' => 399,

        // Retrait en magasin : gratuit.
        'magasin' => 0,

        // Refus d'un mode inconnu.
        default => throw new DomainException(
            'Mode de réception invalide.'
        )
    };
}


/* ============================================================
   09. SÉCURITÉ ET GESTION DES IMAGES
   ============================================================ */


/**
 * Retourne le chemin du dossier privé des photos.
 *
 * Les photos envoyées sont stockées en dehors de public/.
 * Elles ne sont donc pas directement accessibles par URL
 * lorsque public/ est la racine du serveur web.
 */
function dossier_photos(): string
{
    return dirname(__DIR__, 2) . '/stockage/photos';
}


/**
 * Vérifie et enregistre une image envoyée par un utilisateur.
 *
 * Protections :
 * - taille maximale de 5 Mo ;
 * - formats JPG, PNG et WebP uniquement ;
 * - vérification du type MIME ;
 * - vérification des dimensions ;
 * - nom de fichier généré aléatoirement ;
 * - stockage dans un dossier privé.
 */
function photo_upload(string $champ): ?string
{
    // Récupération du fichier envoyé.
    $f = $_FILES[$champ] ?? null;

    // Aucun fichier envoyé.
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    // Vérification de l'envoi et de la taille.
    verifier(
        $f['error'] === UPLOAD_ERR_OK
        && $f['size'] <= 5 * 1024 * 1024
        && is_uploaded_file($f['tmp_name']),
        'Photo invalide (5 Mo maximum).'
    );

    // Détection du véritable type MIME du fichier.
    $mime = (new finfo(FILEINFO_MIME_TYPE))
        ->file($f['tmp_name']);

    // Liste des formats autorisés.
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $ext = $extensions[$mime] ?? null;

    // Vérification des dimensions de l'image.
    $dimensions = @getimagesize($f['tmp_name']);

    verifier(
        $ext !== null
        && $dimensions !== false
        && $dimensions[0] * $dimensions[1] <= 25000000,
        'Image JPG, PNG ou WebP valide requise (25 mégapixels max).'
    );

    // Création d'un nom aléatoire de 48 caractères.
    $nom = bin2hex(random_bytes(24)) . '.' . $ext;

    // Déplacement vers le dossier privé.
    verifier(
        move_uploaded_file(
            $f['tmp_name'],
            dossier_photos() . '/' . $nom
        ),
        'Impossible de stocker la photo.'
    );

    return $nom;
}


/**
 * Détermine l'adresse de l'image d'un produit.
 *
 * Une image peut provenir :
 * - d'une création de designer ;
 * - d'une photo enregistrée ;
 * - d'une illustration SVG prévue dans le projet.
 */
function image_produit(array $p): string
{
    // Image provenant d'une création.
    if ($p['creation_id']) {

        return url('photo', [
            'id' => $p['creation_id'],
            'vue' => 'apres'
        ]);
    }

    // Vérification du nom d'une photo enregistrée.
    if (
        preg_match(
            '/^[a-f0-9]{48}\.(jpg|png|webp)$/D',
            $p['image'] ?? ''
        )
    ) {

        return url('photo_produit', [
            'id' => $p['id']
        ]);
    }

    // Utilisation d'une illustration autorisée.
    return 'Images/' . (
        preg_match(
            '/^[a-z0-9_-]+\.svg$/D',
            $p['image'] ?? ''
        )
            ? $p['image']
            : 'article.svg'
    );
}


/**
 * Affiche la photo d'un produit après vérification des droits.
 *
 * Un produit inactif est uniquement accessible
 * aux administrateurs et super-administrateurs.
 */
function servir_photo_produit(): never
{
    global $u;

    // Recherche du produit dans la base.
    $p = q(
        'SELECT image,actif FROM produits
         WHERE id=? AND creation_id IS NULL',
        [(int) ($_GET['id'] ?? 0)]
    )->fetch();

    // Vérification du rôle administrateur.
    $admin = $u
        && in_array((int) $u['role_id'], [3, 4], true);

    // Autorisation selon le statut du produit.
    $nom = $p && ($p['actif'] || $admin)
        ? $p['image']
        : null;

    // Vérification du nom et de l'existence du fichier.
    if (
        !$nom
        || !preg_match('/^[a-f0-9]{48}\.(jpg|png|webp)$/D', $nom)
        || !is_file(dossier_photos() . '/' . $nom)
    ) {

        // Code HTTP 404 : ressource introuvable.
        http_response_code(404);
        exit;
    }

    // Définition des types d'images autorisés.
    $types = [
        'jpg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp'
    ];

    // Indication du type de contenu au navigateur.
    header(
        'Content-Type: '
        . $types[pathinfo($nom, PATHINFO_EXTENSION)]
    );

    // Évite la mise en cache de la photo.
    header('Cache-Control: private, no-store');

    // Empêche le navigateur de deviner un autre type de fichier.
    header('X-Content-Type-Options: nosniff');

    // Transmission de l'image au navigateur.
    readfile(dossier_photos() . '/' . $nom);

    exit;
}


/**
 * Affiche une photo avant ou après transformation.
 *
 * Une création validée peut être consultée publiquement.
 *
 * Une création non validée est uniquement accessible :
 * - au designer propriétaire ;
 * - aux administrateurs ;
 * - aux super-administrateurs.
 */
function servir_photo(): never
{
    global $u;

    // Vérification de l'identifiant reçu.
    $id = filter_var(
        $_GET['id'] ?? null,
        FILTER_VALIDATE_INT
    );

    // Choix de la photo avant ou après transformation.
    $vue = $_GET['vue'] ?? '';

    // Recherche de la création.
    $c = q(
        'SELECT * FROM creations WHERE id=?',
        [$id ?: 0]
    )->fetch();

    // Vérification des autorisations.
    $autorise = $c && (

        // Création validée : accessible publiquement.
        $c['statut'] === 'validee'

        ||

        // Sinon, vérification de l'utilisateur connecté.
        (
            $u && (

                // Designer propriétaire de la création.
                (int) $u['id'] === (int) $c['designer_id']

                ||

                // Administrateur ou super-administrateur.
                in_array((int) $u['role_id'], [3, 4], true)
            )
        )
    );

    // Sélection de la photo si l'accès est autorisé.
    $nom = $autorise
        ? (
            $vue === 'avant'
                ? $c['photo_avant']
                : (
                    $vue === 'apres'
                        ? $c['photo_apres']
                        : null
                )
        )
        : null;

    // Vérification du nom et de l'existence de l'image.
    if (
        !$nom
        || !preg_match('/^[a-f0-9]{48}\.(jpg|png|webp)$/D', $nom)
        || !is_file(dossier_photos() . '/' . $nom)
    ) {

        http_response_code(404);
        exit;
    }

    // Types MIME autorisés.
    $types = [
        'jpg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp'
    ];

    // Envoi des informations au navigateur.
    header(
        'Content-Type: '
        . $types[pathinfo($nom, PATHINFO_EXTENSION)]
    );

    header('Cache-Control: private, no-store');
    header('X-Content-Type-Options: nosniff');

    // Affichage de l'image.
    readfile(dossier_photos() . '/' . $nom);

    exit;
}


/* ============================================================
   10. AFFICHAGE DES PRODUITS ET CRÉATIONS
   ============================================================ */


/**
 * Affiche une carte produit dans le catalogue.
 *
 * Informations affichées :
 * - photo ;
 * - état ;
 * - nom ;
 * - prix ;
 * - disponibilité.
 *
 * La fonction e() protège l'affichage des données HTML.
 */
function carte_produit(array $p): void
{
    ?>

    <article class="carte produit">

        <a href="<?= e(url('produit', ['id' => $p['id']])) ?>">

            <img
                src="<?= e(image_produit($p)) ?>"
                alt="<?= e($p['nom']) ?>"
                loading="lazy"
            >

            <div class="interieur">

                <small>
                    <?= e($p['etat']) ?>
                </small>

                <h3>
                    <?= e($p['nom']) ?>
                </h3>

                <div class="ligne">

                    <strong>
                        <?= argent((int) $p['prix_centimes']) ?>
                    </strong>

                    <small>
                        <?= $p['stock'] ? 'En stock' : 'Épuisé' ?>
                    </small>

                </div>

            </div>

        </a>

    </article>

    <?php
}


/**
 * Affiche les photos avant et après transformation.
 *
 * Si une photo est absente, un message est affiché.
 */
function photos_creation(array $c): void
{
    ?>

    <div class="comparaison">

        <?php foreach (['avant', 'apres'] as $vue): ?>

            <figure>

                <?php if ($c['photo_' . $vue]): ?>

                    <img
                        src="<?= e(url('photo', [
                            'id' => $c['id'],
                            'vue' => $vue
                        ])) ?>"
                        alt="<?= e(ucfirst($vue) . ' : ' . $c['nom']) ?>"
                        loading="lazy"
                    >

                <?php else: ?>

                    <div class="photo-vide">
                        Photo à ajouter
                    </div>

                <?php endif; ?>

                <figcaption>
                    <?= ucfirst($vue) ?>
                </figcaption>

            </figure>

        <?php endforeach; ?>

    </div>

    <?php
}
<?php

if (!defined('REVOGUE_ENTRY')) exit;

// ==========================================================
// REVOGUE - ESPACE DESIGNER
// ==========================================================

// Protection de l'espace designer.
if ((int) ($u['role_id'] ?? 0) !== 2) {
    http_response_code(403);
    return;
}

$uid = (int) $u['id'];


// ==========================================================
// 1. ILLUSTRATIONS DES MATIÈRES
// ==========================================================

$image_matiere = static function (?string $matiere): string {

    $matiere = strtolower(trim($matiere ?? ''));

    $images = [
        'mixte'     => 'mixte',
        'denim'     => 'denim',
        'jean'      => 'denim',
        'coton'     => 'coton',
        'cuir'      => 'cuir',
        'lin'       => 'lin',
        'laine'     => 'laine',
        'polyester' => 'polyester',
        'soie'      => 'soie'
    ];

    foreach ($images as $mot => $image) {

        if (preg_match('/\b' . preg_quote($mot, '/') . 's?\b/u', $matiere)) {

            return 'images/designer/' . $image . '.svg';
        }
    }

    return 'images/designer/defaut.svg';
};


// ==========================================================
// 2. RÉCUPÉRATION DES DONNÉES
// ==========================================================

// Lots disponibles pour tous les designers.

$lots = q(
    "SELECT d.*, m.nom AS magasin, m.ville
     FROM dons d
     JOIN magasins m ON m.id = d.magasin_id
     WHERE d.statut = 'disponible'
     ORDER BY d.id DESC"
)->fetchAll();


// Réservations du designer connecté.

$retraits = q(
    "SELECT d.*,
            m.nom AS magasin,
            m.adresse,
            m.ville,
            m.code_postal,
            m.horaires,
            m.telephone
     FROM dons d
     JOIN magasins m ON m.id = d.magasin_id
     WHERE d.designer_id = ?
     AND d.statut = 'reserve'
     ORDER BY d.id DESC",
    [$uid]
)->fetchAll();


// Lots physiquement récupérés.

$travaux = q(
    "SELECT d.*,
            c.id AS creation_id,
            c.nom AS creation_nom,
            c.description AS creation_description,
            c.matiere AS creation_matiere,
            c.statut AS creation_statut,
            c.commentaire AS retour,
            c.photo_avant,
            c.photo_apres
     FROM dons d
     LEFT JOIN creations c ON c.don_id = d.id
     WHERE d.designer_id = ?
     AND d.statut = 'recupere'
     ORDER BY d.id DESC",
    [$uid]
)->fetchAll();


// Portfolio personnel du designer.

$creations = q(
    "SELECT c.*,
            p.id AS produit_id,
            p.actif,
            p.stock
     FROM creations c
     LEFT JOIN produits p ON p.creation_id = c.id
     WHERE c.designer_id = ?
     ORDER BY c.modifie_le DESC",
    [$uid]
)->fetchAll();


// Matières disponibles pour les filtres.

$matieres = array_unique(
    array_column($lots, 'matiere')
);

sort($matieres);


// Statistiques du tableau de bord.

$stats = [
    'Lots disponibles' => count($lots),

    'Retraits à effectuer' => count($retraits),

    'Lots en atelier' => count($travaux),

    'Créations validées' => count(
        array_filter(
            $creations,
            fn($c) => $c['statut'] === 'validee'
        )
    )
];


// Illustrations des statistiques.

$icones = [
    'Lots disponibles' => 'defaut',
    'Retraits à effectuer' => 'retrait',
    'Lots en atelier' => 'atelier',
    'Créations validées' => 'creation'
];

?>

<link rel="stylesheet" href="css/designer.css?v=5">

<div class="rv-designer">


    <!-- ==================================================
         3. BANNIÈRE DE BIENVENUE
    =================================================== -->

    <header class="studio">

        <img
            class="rd-hero-icon"
            src="images/designer/atelier.svg"
            alt=""
            aria-hidden="true"
        >

        <span class="eyebrow">
            REVOGUE. / STUDIO CRÉATIF
        </span>

        <h1>Bonjour <?= e($u['nom']) ?>.</h1>

        <p>
            De la matière oubliée à la pièce unique.
            Imaginez, transformez et partagez vos créations.
        </p>

        <a class="btn" href="#bourse">
            Explorer les matières →
        </a>

    </header>


    <!-- Navigation -->

    <nav class="onglets" aria-label="Atelier">

        <a href="#bourse">01 · Bourse aux dons</a>

        <a href="#retraits">
            02 · Mes retraits (<?= count($retraits) ?>)
        </a>

        <a href="#atelier">03 · Mon atelier</a>

        <a href="#portfolio">04 · Mon portfolio</a>

    </nav>


    <!-- ==================================================
         4. STATISTIQUES
    =================================================== -->

    <div class="stats">

        <?php foreach ($stats as $titre => $nombre): ?>

            <div class="carte interieur">

                <img
                    class="rd-stat-icon"
                    src="images/designer/<?= e($icones[$titre]) ?>.svg"
                    alt=""
                >

                <strong><?= $nombre ?></strong>

                <small><?= e($titre) ?></small>

            </div>

        <?php endforeach; ?>

    </div>


    <!-- ==================================================
         5. BOURSE AUX DONS
    =================================================== -->

    <section id="bourse">

        <span class="eyebrow">01 / CHOISIR</span>

        <h2>Bourse aux dons.</h2>

        <p>
            Découvrez les matières réceptionnées par Revogue.
            Réservez gratuitement les lots nécessaires
            à vos prochaines créations.
        </p>


        <!-- Filtres de recherche -->

        <div class="ds-filtres">

            <label>

                Rechercher un lot

                <input
                    type="search"
                    id="ds-recherche"
                    placeholder="Titre, matière, magasin…"
                >

            </label>

            <label>

                Matière

                <select id="ds-matiere">

                    <option value="">
                        Toutes les matières
                    </option>

                    <?php foreach ($matieres as $m): ?>

                        <option value="<?= e($m) ?>">
                            <?= e($m) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </label>

        </div>


        <!-- Liste des lots disponibles -->

        <div class="grille trois" id="ds-lots">

            <?php foreach ($lots as $d): ?>

                <article
                    class="carte interieur ds-lot"
                    data-matiere="<?= e($d['matiere']) ?>"
                    data-recherche="<?= e(
                        $d['titre'] . ' ' .
                        $d['description'] . ' ' .
                        $d['matiere'] . ' ' .
                        $d['magasin'] . ' ' .
                        $d['ville']
                    ) ?>"
                >

                    <div class="rd-illustration">

                        <img
                            src="<?= e($image_matiere($d['matiere'])) ?>"
                            alt=""
                            loading="lazy"
                        >

                    </div>

                    <?php badge($d['statut']); ?>

                    <h3><?= e($d['titre']) ?></h3>

                    <p><?= e($d['description']) ?></p>

                    <p>

                        <strong>
                            <?= e($d['matiere']) ?>
                        </strong>

                        · <?= (int) $d['quantite'] ?> article(s)

                    </p>

                    <p class="ds-lieu">

                        <?= e($d['magasin']) ?>

                        · <?= e($d['ville']) ?>

                    </p>

                    <?php

                    form('reserver', [
                        'id' => $d['id']
                    ]);

                    bouton('Réserver le lot');

                    ?>

                </article>

            <?php endforeach; ?>

        </div>

        <p
            class="vide"
            id="ds-aucun"
            <?= $lots ? 'hidden' : '' ?>
        >

            <img
                class="rd-empty-icon"
                src="images/designer/defaut.svg"
                alt=""
            >

            Aucun lot correspondant.

        </p>

    </section>


    <!-- ==================================================
         6. MES RETRAITS ET BONS DE RETRAIT
    =================================================== -->

    <section id="retraits">

        <span class="eyebrow">02 / RÉCUPÉRER</span>

        <h2>Mes retraits en magasin.</h2>

        <p>
            Retrouvez vos réservations et vos références
            personnelles de retrait.
        </p>

        <div class="grille trois">

            <?php foreach ($retraits as $d): ?>

                <article class="carte interieur rd-retrait">

                    <div class="rd-illustration">

                        <img
                            src="<?= e($image_matiere($d['matiere'])) ?>"
                            alt=""
                            loading="lazy"
                        >

                    </div>

                    <?php badge($d['statut']); ?>

                    <h3><?= e($d['titre']) ?></h3>

                    <p>
                        <?= e($d['matiere']) ?>
                        · <?= (int) $d['quantite'] ?> article(s)
                    </p>


                    <!-- BON DE RETRAIT PERSONNEL -->

                    <div class="rd-ticket">

                        <span class="rd-ticket-label">
                            REVOGUE. / BON DE RETRAIT
                        </span>

                        <img
                            src="images/designer/retrait.svg"
                            alt=""
                            class="rd-ticket-icon"
                        >

                        <h3>Réservation confirmée</h3>

                        <p>
                            Votre référence personnelle
                        </p>

                        <div class="rd-ticket-reference">

                            <?= e($d['reference_retrait']) ?>

                        </div>

                        <button
                            type="button"
                            class="rd-copy"
                            data-reference="<?= e($d['reference_retrait']) ?>"
                        >
                            Copier ma référence
                        </button>

                        <p>
                            Présentez cette référence au personnel
                            lors de votre passage en magasin.
                        </p>

                        <small>
                            Don n° <?= (int) $d['id'] ?>
                        </small>

                    </div>


                    <!-- Informations du magasin -->

                    <div class="rd-magasin">

                        <span class="eyebrow">
                            VOTRE MAGASIN DE RETRAIT
                        </span>

                        <h3><?= e($d['magasin']) ?></h3>

                        <p>

                            <?= e($d['adresse']) ?>

                            <br>

                            <?= e(
                                $d['code_postal'] . ' ' . $d['ville']
                            ) ?>

                        </p>

                        <p>

                            <strong>Horaires :</strong>

                            <br>

                            <?= e($d['horaires']) ?>

                        </p>

                        <p>

                            <strong>Téléphone :</strong>

                            <br>

                            <?= e($d['telephone']) ?>

                        </p>

                        <a
                            class="rd-itineraire"
                            href="https://www.google.com/maps/search/?api=1&amp;query=<?= e(rawurlencode(
                                $d['adresse'] . ' ' .
                                $d['code_postal'] . ' ' .
                                $d['ville']
                            )) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Voir l'adresse sur Google Maps →
                        </a>

                    </div>


                    <p class="note">
                        Seule l'administration peut confirmer
                        la remise physique du lot.
                    </p>


                    <!-- Annulation de la réservation -->

                    <?php form('annuler_reservation', [
                        'id' => $d['id']
                    ]); ?>

                    <button
                        type="submit"
                        class="secondaire rd-annuler"
                    >
                        Annuler la réservation
                    </button>

                    </form>

                </article>

            <?php endforeach; ?>

        </div>


        <!-- Aucun retrait -->

        <?php if (!$retraits): ?>

            <div class="vide">

                <img
                    class="rd-empty-icon"
                    src="images/designer/retrait.svg"
                    alt=""
                >

                <h3>Aucun retrait en attente.</h3>

                <p>
                    Réservez un lot pour commencer
                    votre prochaine création.
                </p>

                <a class="btn" href="#bourse">
                    Découvrir les matières
                </a>

            </div>

        <?php endif; ?>

    </section>


    <!-- ==================================================
         7. MON ATELIER
    =================================================== -->

    <section id="atelier">

        <span class="eyebrow">03 / TRANSFORMER</span>

        <h2>Mon atelier.</h2>

        <p>
            Transformez les matières récupérées en pièces uniques.
            Enregistrez votre progression et soumettez
            vos créations à l'administration.
        </p>

        <?php foreach ($travaux as $d): ?>

            <article class="carte interieur ds-travail">

                <div class="ligne">

                    <h3><?= e($d['titre']) ?></h3>

                    <?php badge(
                        $d['creation_statut'] ?? 'recupere'
                    ); ?>

                </div>


                <!-- Retour administratif -->

                <?php if (!empty($d['retour'])): ?>

                    <p class="alerte danger">

                        Retour administratif :

                        <?= e($d['retour']) ?>

                    </p>

                <?php endif; ?>


                <?php if ($d['creation_statut'] === 'soumise'): ?>

                    <p>
                        Votre création est en cours d'examen.
                    </p>


                <?php elseif ($d['creation_statut'] === 'validee'): ?>

                    <p>
                        Votre création est validée.
                        Retrouvez-la dans votre portfolio.
                    </p>


                <?php else: ?>

                    <details
                        <?= $d['creation_statut'] === 'correction'
                            ? 'open'
                            : '' ?>
                    >

                        <summary>

                            <?= $d['creation_id']
                                ? 'Modifier mon travail'
                                : 'Commencer ma création' ?>

                        </summary>


                        <!-- Photos existantes -->

                        <?php

                        if ($d['creation_id']) {

                            photos_creation([
                                'id' => $d['creation_id'],
                                'nom' => $d['creation_nom'],
                                'photo_avant' => $d['photo_avant'],
                                'photo_apres' => $d['photo_apres']
                            ]);
                        }


                        form(
                            'enregistrer_creation',
                            ['id' => $d['id']],
                            true
                        );


                        input(
                            'nom',
                            'Nom de la création',
                            'text',
                            $d['creation_nom'] ?? ''
                        );


                        input(
                            'matiere',
                            'Matières utilisées',
                            'text',
                            $d['creation_matiere'] ?? $d['matiere']
                        );


                        textarea(
                            'description',
                            'Histoire, technique et résultat',
                            $d['creation_description'] ?? ''
                        );

                        ?>


                        <!-- Importation des photos -->

                        <div class="colonnes">

                            <label>

                                Photo avant transformation

                                <input
                                    name="photo_avant"
                                    type="file"
                                    accept="image/jpeg,image/png,image/webp"
                                >

                            </label>

                            <label>

                                Photo après transformation

                                <input
                                    name="photo_apres"
                                    type="file"
                                    accept="image/jpeg,image/png,image/webp"
                                >

                            </label>

                        </div>

                        <p class="note">

                            Formats JPG, PNG ou WEBP.
                            Maximum 5 Mo par image.

                            Les photos existantes sont conservées
                            si vous ne les remplacez pas.

                        </p>


                        <div class="actions">

                            <button
                                type="submit"
                                class="secondaire"
                                name="mode"
                                value="brouillon"
                            >
                                Enregistrer le brouillon
                            </button>

                            <button
                                type="submit"
                                name="mode"
                                value="soumettre"
                            >
                                Soumettre pour validation
                            </button>

                        </div>

                        </form>

                    </details>

                <?php endif; ?>

            </article>

        <?php endforeach; ?>


        <?php if (!$travaux): ?>

            <div class="vide">

                <img
                    class="rd-empty-icon"
                    src="images/designer/atelier.svg"
                    alt=""
                >

                <h3>Votre atelier vous attend.</h3>

                <p>
                    Récupérez votre premier lot en magasin
                    pour commencer une création.
                </p>

                <a class="btn" href="#retraits">
                    Consulter mes retraits
                </a>

            </div>

        <?php endif; ?>

    </section>


    <!-- ==================================================
         8. MON PORTFOLIO
    =================================================== -->

    <section id="portfolio">

        <span class="eyebrow">04 / EXPOSER</span>

        <h2>Mon portfolio.</h2>

        <p>
            Retrouvez vos réalisations et suivez leur validation,
            leur exposition et leur commercialisation.
        </p>

        <div class="grille deux">

            <?php foreach ($creations as $c): ?>

                <article class="carte">

                    <?php photos_creation($c); ?>

                    <div class="interieur">

                        <?php badge($c['statut']); ?>

                        <h3><?= e($c['nom']) ?></h3>

                        <p>

                            <strong>
                                <?= e($c['matiere']) ?>
                            </strong>

                        </p>

                        <p>
                            <?= nl2br(e($c['description'])) ?>
                        </p>

                        <?php if (!empty($c['commentaire'])): ?>

                            <p>
                                <?= e($c['commentaire']) ?>
                            </p>

                        <?php endif; ?>


                        <?php if ($c['statut'] === 'validee'): ?>

                            <a href="<?= e(url('galerie')) ?>">
                                Visible en galerie →
                            </a>

                            <p>

                                <?php

                                if (!$c['produit_id']) {

                                    echo 'Pas encore commercialisée';

                                } elseif (!$c['stock']) {

                                    echo 'Épuisée';

                                } elseif (!$c['actif']) {

                                    echo 'Retirée de la vente';

                                } else {

                                    echo 'En vente';
                                }

                                ?>

                            </p>

                        <?php endif; ?>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>


        <?php if (!$creations): ?>

            <div class="vide">

                <img
                    class="rd-empty-icon"
                    src="images/designer/creation.svg"
                    alt=""
                >

                <h3>Votre histoire commence ici.</h3>

                <p>
                    Vos futures réalisations apparaîtront
                    dans votre portfolio.
                </p>

            </div>

        <?php endif; ?>

    </section>

</div>

<script src="js/designer.js?v=5" defer></script>
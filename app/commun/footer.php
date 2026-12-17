</main>
<?php
// Pied de page partagé : index.php l'inclut après chaque vue.
// Le rôle et les routes viennent du routeur, sans requête SQL supplémentaire.
$roleFooter = (int) ($u['role_id'] ?? 0);
$liensJuridiques = [
    'mentions-legales' => 'Mentions légales', 'cgu' => 'CGU', 'cgv' => 'CGV',
    'confidentialite' => 'Confidentialité', 'cookies' => 'Cookies',
    'retractation' => 'Retours et rétractation',
];
// Ne pas afficher un lien si sa route ou sa vue n'est pas encore installée.
$routes = $routes ?? [];
$liensJuridiques = array_filter($liensJuridiques, static function ($route) use ($routes) {
    return isset($routes[$route]) && is_file(__DIR__ . '/../vues/' . $route . '.php');
}, ARRAY_FILTER_USE_KEY);
if (!isset($liensJuridiques['mentions-legales']) && isset($routes['mentions']) && is_file(__DIR__ . '/../vues/mentions.php')) {
    $liensJuridiques = ['mentions' => 'Mentions légales'] + $liensJuridiques;
}
?>
<footer class="revogue-footer" data-version="footer-foret-v4">
    <div class="footer-container">
        <div>
            <a class="logo" href="?p=accueil" aria-label="Revogue, accueil">revogue<span>.</span></a>
            <p>Une seconde vie, un nouveau style.</p>
            <p>Des pièces choisies et une consommation plus responsable.</p>
        </div>
        <div>
            <h3>Explorer</h3>
            <a href="?p=catalogue">Notre collection</a>
            <a href="?p=galerie">Nos créations</a>
            <a href="?p=magasins">Nos boutiques</a>
            <a href="?p=<?= $roleFooter === 1 ? 'dons' : ($roleFooter === 0 ? 'connexion' : 'magasins') ?>">Faire un don</a>
        </div>
        <div>
            <h3>Mon espace</h3>
            <a href="?p=<?= $roleFooter ? 'compte' : 'connexion' ?>">Mon compte</a>
            <?php if ($roleFooter === 0 || $roleFooter === 1): ?>
                <a href="?p=panier">Mon panier</a>
                <a href="?p=commandes">Mes commandes</a>
            <?php elseif ($roleFooter === 2): ?>
                <a href="?p=designer">Atelier designer</a>
            <?php elseif (in_array($roleFooter, [3, 4], true)): ?>
                <a href="?p=admin">Administration</a>
            <?php endif; ?>
        </div>
        <div>
            <h3>Nos engagements</h3>
            <p>Mode circulaire</p><p>Livraison flexible</p><p>Seconde main</p>
            <a href="?p=contact">Nous contacter</a>
        </div>
    </div>
    <?php if ($liensJuridiques): ?>
        <nav class="rv-footer-legal" aria-label="Informations juridiques">
            <?php foreach ($liensJuridiques as $route => $libelle): ?>
                <a href="?p=<?= htmlspecialchars($route, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($libelle, ENT_QUOTES, 'UTF-8') ?></a>
            <?php endforeach; ?>
        </nav>
    <?php endif; ?>
    <div class="footer-bottom">
        <small>© <?= date('Y') ?> Revogue · Projet pédagogique CDA</small>
        <a href="#contenu-principal">↑ Retour en haut</a>
    </div>
</footer>
</body>
</html>

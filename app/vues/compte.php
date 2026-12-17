<?php
// REVOGUE : espace personnel. Les autorisations restent contrôlées côté serveur.
$roleCompte = (int) $role;
$nomCompte = (string) $u['nom'];
$nomRole = q('SELECT nom FROM roles WHERE id=?', [$roleCompte])->fetchColumn();
$notificationsCompte = q('SELECT * FROM notifications WHERE utilisateur_id=? ORDER BY id DESC', [$u['id']])->fetchAll();
$initialeCompte = function_exists('mb_substr') ? mb_substr($nomCompte, 0, 1) : substr($nomCompte, 0, 1);
// Raccourcis propres à chaque rôle.
$liensCompte = match ($roleCompte) {
    1 => ['commandes'=>['Mes commandes','Retrouvez et suivez vos achats.','bag-shopping'], 'dons'=>['Mes dons','Suivez vos contributions.','hand-holding-heart'], 'panier'=>['Mon panier','Retrouvez vos articles.','cart-shopping'], 'magasins'=>['Nos magasins','Découvrez nos boutiques.','store']],
    2 => ['designer'=>['Mon atelier','Accédez à vos créations.','palette']],
    3 => ['admin'=>['Administration','Accédez à votre espace de gestion.','gear']],
    default => []
};
?>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
<link rel="stylesheet" href="css/compte.css">
<section class="rv-compte">
    <nav class="rvc-fil" aria-label="Fil d’Ariane"><a href="<?=url('accueil')?>">Accueil</a><i class="fa-solid fa-chevron-right" aria-hidden="true"></i><span aria-current="page">Mon compte</span></nav>
    <header class="rvc-intro"><span class="rvc-eyebrow">MON ESPACE REVOGUE</span><h1>Bonjour <?=e($nomCompte)?>.</h1><p>Bienvenue dans votre espace personnel Revogue.</p></header>
    <div class="rvc-layout">
        <!-- Profil et navigation selon les droits de l'utilisateur. -->
        <aside class="rvc-profil">
            <div class="rvc-identite"><div class="rvc-avatar" aria-hidden="true"><?=e($initialeCompte)?></div><h2><?=e($nomCompte)?></h2><p><?=e($u['email'])?></p><span class="rvc-role"><?=e((string)$nomRole)?></span></div>
            <nav class="rvc-nav" aria-label="Navigation personnelle">
                <a href="<?=url('compte')?>" aria-current="page"><i class="fa-regular fa-user" aria-hidden="true"></i>Mon compte</a>
                <?php foreach($liensCompte as $route=>$lien): ?>
                    <a href="<?=url($route)?>"><i class="fa-solid fa-<?=e($lien[2])?>" aria-hidden="true"></i><?=e($lien[0])?></a>
                <?php endforeach; ?>
                <a href="#rvc-notifications"><i class="fa-regular fa-bell" aria-hidden="true"></i>Notifications</a>
            </nav>
            <div class="rvc-sortie"><?php form('deconnexion'); bouton('Déconnexion','secondaire'); ?></div>
        </aside>
        <div class="rvc-contenu">
            <section class="rvc-carte"><h2>Mon espace personnel</h2><p>Retrouvez toutes vos activités en un seul endroit.</p>
                <div class="rvc-grille">
                    <?php foreach($liensCompte as $route=>$lien): ?>
                        <a class="rvc-action" href="<?=url($route)?>"><span class="rvc-icone"><i class="fa-solid fa-<?=e($lien[2])?>" aria-hidden="true"></i></span><h3><?=e($lien[0])?></h3><p><?=e($lien[1])?></p><i class="fa-solid fa-arrow-right rvc-fleche" aria-hidden="true"></i></a>
                    <?php endforeach; ?>
                </div>
            </section>
            <!-- Seules les notifications du compte connecté sont affichées. -->
            <section class="rvc-carte" id="rvc-notifications">
                <div class="rvc-titre-notif"><h2>Mes notifications</h2><span class="rvc-nombre"><?=count($notificationsCompte)?></span></div>
                <?php if (!$notificationsCompte): ?>
                    <div class="rvc-vide"><i class="fa-regular fa-bell-slash" aria-hidden="true"></i><h3>Aucune notification</h3><p>Vos prochaines notifications apparaîtront ici.</p></div>
                <?php else: foreach($notificationsCompte as $n): ?>
                    <article class="rvc-notif"><small><?=e($n['cree_le'])?></small><h3><?=e($n['sujet'])?></h3><p><?=nl2br(e($n['contenu']))?></p><?php badge($n['statut']); ?></article>
                <?php endforeach; endif; ?>
            </section>
        </div>
    </div>
    <div class="rvc-engagement"><i class="fa-solid fa-leaf" aria-hidden="true"></i>Merci de contribuer à une mode plus responsable. Chaque geste compte.</div>
</section>

<article class="ru-panel">

    <span class="eyebrow">
        GESTION DES UTILISATEURS
    </span>

    <h2>Supprimer définitivement un compte.</h2>

    <div class="ru-delete-info">

        <p>
            <strong>Identifiant :</strong>
            #<?= (int) $cible['id'] ?>
        </p>

        <p>
            <strong>Nom :</strong>
            <?= e($cible['nom']) ?>
        </p>

        <p>
            <strong>Email :</strong>
            <?= e($cible['email']) ?>
        </p>

        <p>
            <strong>Rôle :</strong>
            <?= e($cible['role_nom']) ?>
        </p>

    </div>

    <div class="ru-delete-warning">

        <h3>Attention : action irréversible</h3>

        <p>
            Cette opération supprimera définitivement
            le compte de la base de données Revogue.
        </p>

        <p>
            Si cet utilisateur possède un historique
            à conserver, la suppression sera refusée.
            Vous pourrez désactiver son compte.
        </p>

    </div>

    <?php form(
        'supprimer_utilisateur',
        ['id' => $cible['id']]
    ); ?>

    <label class="ru-confirmation">

        <input
            type="checkbox"
            name="confirmation"
            value="1"
            required
        >

        Je confirme la suppression définitive
        de cet utilisateur.

    </label>

    <?php bouton(
        'Supprimer définitivement',
        'ru-delete-button'
    ); ?>

    <a class="ru-cancel"
       href="<?= e($makeLink([
           'page_utilisateurs' => $page
       ])) ?>">

        Annuler et revenir aux utilisateurs

    </a>

</article>
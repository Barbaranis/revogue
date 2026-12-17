<article class="ru-panel ru-edit-panel">

    <!-- En-tête de la page -->
    <span class="eyebrow">
        GESTION DES UTILISATEURS
    </span>

    <h2>Modifier <?= e($cible['nom']) ?></h2>

    <p>
        Gérez les informations personnelles
        et la sécurité de cet utilisateur.
    </p>

    <?php

    // Ouverture du formulaire sécurisé.
    form('modifier_utilisateur', [
        'id' => $cible['id']
    ]);

    ?>

    <!-- Informations personnelles -->
    <section class="ru-edit-section">

        <span class="ru-section-number">01</span>

        <h3>Informations personnelles</h3>

        <div class="ru-edit-grid">

            <?php

            input(
                'nom',
                'Nom et prénom',
                'text',
                $cible['nom']
            );

            input(
                'email',
                'Adresse e-mail',
                'email',
                $cible['email']
            );

            ?>

        </div>

    </section>

    <!-- Modification du mot de passe -->
    <section class="ru-edit-section">

        <span class="ru-section-number">02</span>

        <h3>Sécurité du compte</h3>

        <p>
            Laissez les champs vides pour conserver
            le mot de passe actuel.
        </p>

        <div class="ru-edit-grid">

            <div class="ru-field">

                <label for="nouveau_mdp">
                    Nouveau mot de passe
                </label>

                <input
                    type="password"
                    id="nouveau_mdp"
                    name="nouveau_mdp"
                    minlength="12"
                    maxlength="72"
                    autocomplete="new-password"
                    placeholder="12 caractères minimum"
                >

            </div>

            <div class="ru-field">

                <label for="confirmation_mdp">
                    Confirmer le mot de passe
                </label>

                <input
                    type="password"
                    id="confirmation_mdp"
                    name="confirmation_mdp"
                    minlength="12"
                    maxlength="72"
                    autocomplete="new-password"
                    placeholder="Confirmation"
                >

            </div>

        </div>

        <!-- Affichage du nouveau mot de passe -->
        <div class="ru-password-visibility">

            <input
                type="checkbox"
                id="afficher_mdp"
            >

            <label for="afficher_mdp">
                Afficher les mots de passe
            </label>

        </div>

        <!-- Informations de sécurité -->
        <div class="ru-security-notice">

            <strong>Protection du compte</strong>

            <p>
                Le mot de passe actuel ne peut pas être
                consulté. Le rôle de cet utilisateur
                ne peut pas être modifié ici.
            </p>

        </div>

    </section>

    <!-- Enregistrement du formulaire -->
    <?php bouton('Enregistrer les modifications'); ?>

    <a
        class="ru-cancel"
        href="<?= e($makeLink([
            'page_utilisateurs' => $page
        ])) ?>"
    >
        Annuler les modifications
    </a>

</article>

<script>

// Afficher ou masquer les nouveaux mots de passe.
document.getElementById('afficher_mdp')
    .addEventListener('change', function () {

        const type = this.checked
            ? 'text'
            : 'password';

        document.getElementById('nouveau_mdp')
            .type = type;

        document.getElementById('confirmation_mdp')
            .type = type;

    });

</script>
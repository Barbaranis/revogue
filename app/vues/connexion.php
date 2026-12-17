
<!-- =========================================================
     REVOGUE - PAGE DE CONNEXION
     Projet pédagogique CDA
     
     Fonctionnalités :
     - Connexion à un compte utilisateur
     - Redirection vers l'inscription
     - Présentation des engagements Revogue
     - Interface responsive
     - Conservation du système PHP existant
========================================================== -->

<!-- Importation des polices d'écriture -->
<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect"
      href="https://fonts.gstatic.com"
      crossorigin>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap"
      rel="stylesheet">

<!-- Bibliothèque d'icônes -->
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">


<style>

/* =========================================================
   1. VARIABLES ET IDENTITÉ VISUELLE
========================================================== */

.revogue-connexion {
    --foret: #23372d;
    --vert: #315e4d;
    --vert-clair: #e7f0eb;
    --creme: #f5f2eb;
    --blanc: #ffffff;
    --texte: #263a30;
    --gris: #758078;
    --bordure: #e1e6df;
    --bleu: #e7eefb;
    --terre-cuite: #ad654b;

    width: 90%;
    max-width: 1440px;

    margin: 0 auto;
    padding: 55px 0 110px;

    font-family: "DM Sans", Arial, sans-serif;
    color: var(--texte);
}

.revogue-connexion * {
    box-sizing: border-box;
}

.revogue-connexion a {
    text-decoration: none;
}


/* =========================================================
   2. FIL D'ARIANE
========================================================== */

.rc-breadcrumb {
    display: flex;
    align-items: center;
    gap: 14px;

    margin-bottom: 30px;

    font-size: 14px;
    color: var(--gris);
}

.rc-breadcrumb a {
    color: var(--vert);
}

.rc-breadcrumb a:hover {
    text-decoration: underline;
}

.rc-breadcrumb i {
    font-size: 11px;
}


/* =========================================================
   3. CONTENEUR PRINCIPAL

   La partie gauche occupe 45 %.
   La partie droite occupe 55 %.
========================================================== */

.rc-container {
    display: grid;
    grid-template-columns: 45% 55%;

    min-height: 850px;

    background: var(--blanc);

    border: 1px solid var(--bordure);
    border-radius: 22px;

    overflow: hidden;

    box-shadow: 0 20px 50px rgba(35, 55, 45, 0.06);
}


/* =========================================================
   4. PANNEAU GAUCHE
========================================================== */

.rc-presentation {
    display: flex;
    flex-direction: column;

    min-width: 0;
    padding: 52px;

    background: linear-gradient(
        145deg,
        #20362b 0%,
        #284737 50%,
        #315e4b 100%
    );

    color: var(--blanc);
}


/* =========================================================
   5. LOGO REVOGUE
========================================================== */

.rc-logo {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 220px;
    height: 115px;

    margin-bottom: 60px;

    background: var(--creme);
    border-radius: 15px;
}

.rc-logo img {
    display: block;

    width: 135px;
    max-width: 80%;
    max-height: 90px;

    object-fit: contain;
}


/* =========================================================
   6. PETITS TITRES EN MAJUSCULES
========================================================== */

.rc-eyebrow {
    display: block;

    margin: 0;

    font-size: 12px;
    font-weight: 700;

    letter-spacing: 2.5px;
    line-height: 1.6;

    color: var(--vert);
}

.rc-presentation .rc-eyebrow {
    color: #dce8da;
}


/* =========================================================
   7. TITRE DU PANNEAU GAUCHE
========================================================== */

.rc-presentation h2 {
    margin: 24px 0 20px;

    font-family: "Playfair Display", Georgia, serif;

    font-size: clamp(36px, 3.7vw, 58px);
    font-weight: 400;

    line-height: 1.18;
    letter-spacing: -0.5px;

    color: var(--blanc);
}

.rc-description {
    margin: 0;

    font-size: 16px;
    font-weight: 400;
    line-height: 1.8;

    color: #d7e4d8;
}


/* =========================================================
   8. AVANTAGES ET ENGAGEMENTS REVOGUE
========================================================== */

.rc-avantages {
    display: flex;
    flex-direction: column;

    gap: 28px;

    margin-top: 40px;
    margin-bottom: 60px;
}

.rc-avantage {
    display: flex;
    align-items: center;

    gap: 18px;
}

.rc-icone {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 52px;
    height: 52px;

    flex-shrink: 0;

    background: rgba(255, 255, 255, 0.12);

    border-radius: 13px;

    color: #e0ebdc;
    font-size: 23px;

    transition: background 0.3s ease,
                transform 0.3s ease;
}

.rc-avantage:hover .rc-icone {
    background: rgba(255, 255, 255, 0.20);
    transform: translateY(-2px);
}

.rc-avantage h3 {
    margin: 0 0 5px;

    font-family: "DM Sans", Arial, sans-serif;

    font-size: 17px;
    font-weight: 700;
    line-height: 1.4;

    color: var(--blanc);
}

.rc-avantage p {
    margin: 0;

    font-size: 14px;
    line-height: 1.6;

    color: #d7e4d8;
}


/* =========================================================
   9. MESSAGE EN BAS DU PANNEAU VERT
========================================================== */

.rc-engagement {
    display: flex;
    align-items: center;

    gap: 12px;

    margin-top: auto;
    padding-top: 28px;

    border-top: 1px solid rgba(255, 255, 255, 0.15);

    color: #dce8da;
    font-size: 15px;
}

.rc-engagement i {
    font-size: 17px;
}


/* =========================================================
   10. PANNEAU DROIT
========================================================== */

.rc-contenu {
    min-width: 0;
    padding: 52px;

    background: var(--blanc);
}


/* =========================================================
   11. ONGLETS CONNEXION ET INSCRIPTION
========================================================== */

.rc-onglets {
    display: grid;
    grid-template-columns: 1fr 1fr;

    gap: 5px;

    padding: 5px;
    margin-bottom: 40px;

    background: var(--creme);
    border-radius: 13px;
}

.rc-onglet {
    display: flex;
    align-items: center;
    justify-content: center;

    min-height: 56px;
    padding: 15px 10px;

    border-radius: 9px;

    font-size: 15px;
    font-weight: 600;

    color: var(--gris);

    transition: background 0.25s ease,
                color 0.25s ease;
}

.rc-onglet.actif {
    background: var(--blanc);
    color: var(--vert);

    box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
}

.rc-onglet:hover {
    color: var(--vert);
    background: rgba(255, 255, 255, 0.65);
}


/* =========================================================
   12. INTRODUCTION DU FORMULAIRE
========================================================== */

.rc-introduction {
    margin-bottom: 38px;
}

.rc-introduction h1 {
    margin: 18px 0 12px;

    font-family: "Playfair Display", Georgia, serif;

    font-size: clamp(30px, 3vw, 46px);
    font-weight: 400;

    line-height: 1.2;
    letter-spacing: -1.5px;

    color: var(--texte);
}

.rc-introduction p {
    margin: 0;

    font-size: 16px;
    line-height: 1.7;

    color: var(--gris);
}


/* =========================================================
   13. FORMULAIRE DE CONNEXION
========================================================== */

.rc-formulaire {
    width: 100%;
}

.rc-formulaire form {
    display: block;

    width: 100%;

    margin: 0;
    padding: 0;

    background: transparent;
    border: none;
    box-shadow: none;
}


/* =========================================================
   14. CHAMPS DE SAISIE
========================================================== */

.rc-champ {
    position: relative;

    width: 100%;

    margin-bottom: 25px;
}

.rc-champ label {
    display: block;

    margin: 0 0 10px;

    font-family: "DM Sans", Arial, sans-serif;

    font-size: 14px;
    font-weight: 600;

    color: var(--texte);
}

.rc-champ input {
    display: block;

    width: 100%;
    height: 60px;

    margin: 0;
    padding: 15px 20px 15px 51px;

    background: var(--bleu);

    border: 1px solid #dfe5e0;
    border-radius: 10px;

    font-family: "DM Sans", Arial, sans-serif;
    font-size: 15px;

    color: #202b25;

    transition: border-color 0.25s ease,
                box-shadow 0.25s ease;
}

.rc-champ input:focus {
    outline: none;

    border-color: var(--vert);

    box-shadow: 0 0 0 4px rgba(49, 94, 77, 0.10);
}

.rc-champ input::placeholder {
    color: #89938e;
}


/* Icônes à l'intérieur des champs */

.rc-champ > i {
    position: absolute;

    left: 19px;
    bottom: 30px;

    transform: translateY(50%);

    color: #75867e;
    font-size: 17px;

    pointer-events: none;
}


/* Gestion du remplissage automatique du navigateur */

.rc-champ input:-webkit-autofill,
.rc-champ input:-webkit-autofill:hover,
.rc-champ input:-webkit-autofill:focus {
    -webkit-box-shadow: 0 0 0 1000px #e7eefb inset;
    -webkit-text-fill-color: #202b25;
}


/* =========================================================
   15. BOUTON SE CONNECTER
========================================================== */

.rc-validation {
    position: relative;

    width: 100%;
}

.rc-validation button,
.rc-validation input[type="submit"],
.rc-validation .button,
.rc-validation .btn {
    display: block;

    width: 100%;
    min-height: 62px;

    margin: 0;
    padding: 18px 52px 18px 26px;

    background: var(--vert);

    border: none;
    border-radius: 10px;

    color: var(--blanc);

    font-family: "DM Sans", Arial, sans-serif;
    font-size: 16px;
    font-weight: 700;
    text-align: left;

    cursor: pointer;

    transition: background 0.25s ease,
                box-shadow 0.25s ease;
}

.rc-validation button:hover,
.rc-validation input[type="submit"]:hover,
.rc-validation .button:hover,
.rc-validation .btn:hover {
    background: #234637;

    transform: none;

    box-shadow: 0 5px 15px rgba(35, 70, 55, 0.15);
}

.rc-validation > i {
    position: absolute;

    top: 50%;
    right: 25px;

    transform: translateY(-50%);

    color: var(--blanc);
    font-size: 17px;

    pointer-events: none;
}


/* =========================================================
   16. LIEN VERS L'INSCRIPTION
========================================================== */

.rc-inscription {
    margin-top: 28px;
    padding-top: 28px;

    border-top: 1px solid #e8ebe6;

    text-align: center;
}

.rc-inscription p {
    margin: 0;

    font-size: 14px;
    line-height: 1.7;

    color: var(--gris);
}

.rc-inscription a {
    margin-left: 5px;

    color: var(--vert);
    font-weight: 700;
}

.rc-inscription a:hover {
    text-decoration: underline;
}


/* =========================================================
   17. PROTECTION DES DONNÉES PERSONNELLES
========================================================== */

.rc-confidentialite {
    display: flex;
    align-items: center;
    justify-content: center;

    gap: 12px;

    margin-top: 30px;
    padding: 17px 14px;

    background: var(--vert-clair);

    border-radius: 10px;

    color: #527366;

    font-size: 12px;
    line-height: 1.6;
    text-align: center;

    transition: background 0.25s ease;
}

.rc-confidentialite i {
    flex-shrink: 0;

    font-size: 20px;
    color: var(--vert);
}

.rc-confidentialite:hover {
    background: #dce9e0;
}


/* =========================================================
   18. RETOUR VERS LA BOUTIQUE
========================================================== */

.rc-retour {
    display: flex;
    align-items: center;
    justify-content: center;

    gap: 10px;

    margin-top: 28px;

    font-size: 14px;

    color: var(--gris);

    transition: color 0.25s ease;
}

.rc-retour:hover {
    color: var(--vert);
}

.rc-retour i {
    transition: transform 0.25s ease;
}

.rc-retour:hover i {
    transform: translateX(-4px);
}


/* =========================================================
   19. RESPONSIVE - ORDINATEURS PORTABLES
========================================================== */

@media screen and (max-width: 1200px) {

    .rc-container {
        min-height: 760px;
    }

    .rc-presentation,
    .rc-contenu {
        padding: 38px;
    }

    .rc-logo {
        width: 190px;
        height: 100px;

        margin-bottom: 45px;
    }

    .rc-avantages {
        gap: 24px;
        margin-bottom: 40px;
    }

    .rc-avantage {
        gap: 14px;
    }

    .rc-avantage p {
        font-size: 13px;
    }

    .rc-introduction h1 {
        font-size: 36px;
    }
}


/* =========================================================
   20. RESPONSIVE - TABLETTES
========================================================== */

@media screen and (max-width: 950px) {

    .revogue-connexion {
        width: 94%;
        padding: 35px 0 70px;
    }

    .rc-presentation,
    .rc-contenu {
        padding: 28px;
    }

    .rc-presentation h2 {
        font-size: 36px;
    }

    .rc-introduction h1 {
        font-size: 32px;
    }

    .rc-avantage h3 {
        font-size: 15px;
    }

    .rc-icone {
        width: 45px;
        height: 45px;

        font-size: 19px;
    }

    .rc-confidentialite {
        font-size: 11px;
    }
}


/* =========================================================
   21. RESPONSIVE - TÉLÉPHONES
========================================================== */

@media screen and (max-width: 768px) {

    .revogue-connexion {
        width: 92%;
        padding: 25px 0 60px;
    }

    .rc-breadcrumb {
        margin-bottom: 20px;
        font-size: 12px;
    }

    .rc-container {
        grid-template-columns: 1fr;

        min-height: auto;

        border-radius: 16px;
    }

    .rc-presentation {
        padding: 30px;
    }

    .rc-logo {
        width: 150px;
        height: 80px;

        margin-bottom: 25px;
    }

    .rc-logo img {
        width: 105px;
    }

    .rc-presentation h2 {
        margin-top: 15px;

        font-size: 36px;
    }

    .rc-description {
        font-size: 14px;
    }

    /* Les avantages sont masqués sur téléphone
       pour faciliter l'accès au formulaire. */

    .rc-avantages {
        display: none;
    }

    .rc-engagement {
        margin-top: 25px;
        padding-top: 20px;

        font-size: 13px;
    }

    .rc-contenu {
        padding: 30px 24px;
    }

    .rc-onglets {
        margin-bottom: 30px;
    }

    .rc-onglet {
        min-height: 48px;
        font-size: 14px;
    }

    .rc-introduction {
        margin-bottom: 28px;
    }

    .rc-introduction h1 {
        font-size: 32px;
        letter-spacing: -1px;
    }

    .rc-introduction p {
        font-size: 14px;
    }

    .rc-champ input {
        height: 56px;
        font-size: 16px;
    }

    .rc-champ > i {
        bottom: 28px;
    }

    .rc-validation button,
    .rc-validation input[type="submit"],
    .rc-validation .button,
    .rc-validation .btn {
        min-height: 56px;
    }

    .rc-inscription a {
        display: block;
        margin: 7px 0 0;
    }

    .rc-confidentialite {
        font-size: 11px;
    }

    .rc-retour {
        font-size: 13px;
    }
}


/* =========================================================
   22. TRÈS PETITS ÉCRANS
========================================================== */

@media screen and (max-width: 380px) {

    .rc-presentation,
    .rc-contenu {
        padding: 22px;
    }

    .rc-presentation h2 {
        font-size: 30px;
    }

    .rc-introduction h1 {
        font-size: 28px;
    }

    .rc-eyebrow {
        font-size: 10px;
        letter-spacing: 2px;
    }
}


/* =========================================================
   23. ACCESSIBILITÉ
========================================================== */

.revogue-connexion a:focus-visible,
.revogue-connexion button:focus-visible {
    outline: 3px solid var(--terre-cuite);
    outline-offset: 4px;
}

@media (prefers-reduced-motion: reduce) {

    .revogue-connexion * {
        animation: none !important;
        transition: none !important;
    }
}

</style>


<!-- =========================================================
     DÉBUT DE LA PAGE DE CONNEXION
========================================================== -->

<section class="revogue-connexion">


    <!-- FIL D'ARIANE -->

    <nav class="rc-breadcrumb"
         aria-label="Fil d'Ariane">

        <a href="<?= url('accueil') ?>">
            Accueil
        </a>

        <i class="fa-solid fa-chevron-right"
           aria-hidden="true"></i>

        <span aria-current="page">
            Connexion
        </span>

    </nav>


    <!-- CONTENEUR PRINCIPAL -->

    <div class="rc-container">


        <!-- =================================================
             PANNEAU GAUCHE : PRÉSENTATION DE REVOGUE
        ================================================== -->

        <aside class="rc-presentation">


            <!-- Logo de l'entreprise -->

            <div class="rc-logo">

                <img src="Images/logo/logo.png"
                     alt="Logo de Revogue">

            </div>


            <!-- Slogan -->

            <span class="rc-eyebrow">
                LA MODE AUTREMENT
            </span>

            <h2>
                Une seconde vie, un nouveau style.
            </h2>

            <p class="rc-description">
                Rejoignez une communauté engagée pour une
                mode plus responsable.
            </p>


            <!-- Présentation des engagements -->

            <div class="rc-avantages">


                <!-- Premier avantage -->

                <div class="rc-avantage">

                    <div class="rc-icone">

                        <i class="fa-solid fa-shirt"
                           aria-hidden="true"></i>

                    </div>

                    <div>

                        <h3>Des pièces uniques</h3>

                        <p>
                            Découvrez notre collection de seconde main.
                        </p>

                    </div>

                </div>


                <!-- Deuxième avantage -->

                <div class="rc-avantage">

                    <div class="rc-icone">

                        <i class="fa-solid fa-hand-holding-heart"
                           aria-hidden="true"></i>

                    </div>

                    <div>

                        <h3>Donnez une seconde vie</h3>

                        <p>
                            Participez au recyclage de vos articles.
                        </p>

                    </div>

                </div>


                <!-- Troisième avantage -->

                <div class="rc-avantage">

                    <div class="rc-icone">

                        <i class="fa-solid fa-leaf"
                           aria-hidden="true"></i>

                    </div>

                    <div>

                        <h3>Consommez autrement</h3>

                        <p>
                            Adoptez un mode plus responsable.
                        </p>

                    </div>

                </div>

            </div>


            <!-- Engagement environnemental -->

            <div class="rc-engagement">

                <i class="fa-solid fa-recycle"
                   aria-hidden="true"></i>

                <span>
                    Chaque geste compte.
                </span>

            </div>

        </aside>


        <!-- =================================================
             PANNEAU DROIT : CONNEXION UTILISATEUR
        ================================================== -->

        <div class="rc-contenu">


            <!-- Navigation connexion / inscription -->

            <nav class="rc-onglets"
                 aria-label="Accès à votre compte">

                <a href="<?= url('connexion') ?>"
                   class="rc-onglet actif"
                   aria-current="page">

                    Connexion

                </a>

                <a href="<?= url('inscription') ?>"
                   class="rc-onglet">

                    Inscription

                </a>

            </nav>


            <!-- Introduction -->

            <div class="rc-introduction">

                <span class="rc-eyebrow">
                    MON ESPACE REVOGUE
                </span>

                <h1>
                    Heureux de vous retrouver.
                </h1>

                <p>
                    Connectez-vous pour accéder à votre espace personnel.
                </p>

            </div>


            <!-- =============================================
                 FORMULAIRE DE CONNEXION

                 Les fonctions PHP existantes sont conservées.
                 Le traitement de la connexion reste inchangé.
            ============================================== -->

            <div class="rc-formulaire">
                <form method="post" action="<?= e(url('connexion')) ?>">
                    <!-- Protection CSRF et action du contrôleur -->
                    <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
                    <input type="hidden" name="action" value="connexion">

                    <!-- Adresse e-mail -->
                    <div class="rc-champ">
                        <label for="connexion-email">Adresse e-mail</label>
                        <input id="connexion-email" name="email" type="email" autocomplete="username" required>
                        <i class="fa-regular fa-envelope" aria-hidden="true"></i>
                    </div>

                    <!-- Mot de passe -->
                    <div class="rc-champ">
                        <label for="connexion-mdp">Mot de passe</label>
                        <input id="connexion-mdp" name="mdp" type="password" autocomplete="current-password" required>
                        <i class="fa-solid fa-lock" aria-hidden="true"></i>
                    </div>

                    <!-- Validation du formulaire -->
                    <div class="rc-validation">
                        <button type="submit">Se connecter</button>
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </div>
                </form>
            </div>

            <!-- Création d'un compte -->

            <div class="rc-inscription">

                <p>

                    Vous n'avez pas encore de compte ?

                    <a href="<?= url('inscription') ?>">
                        Créer mon compte
                    </a>

                </p>

            </div>


            <!-- Protection des données personnelles -->

            <a href="<?= url('confidentialite') ?>"
               class="rc-confidentialite">

                <i class="fa-solid fa-shield-halved"
                   aria-hidden="true"></i>

                <span>

                    Consultez notre politique de protection
                    des données personnelles.

                </span>

            </a>


            <!-- Retour vers le catalogue -->

            <a href="<?= url('catalogue') ?>"
               class="rc-retour">

                <i class="fa-solid fa-arrow-left"
                   aria-hidden="true"></i>

                Continuer vers la boutique

            </a>

        </div>

    </div>

</section>

<!-- =========================================================
     FIN DE LA PAGE DE CONNEXION
========================================================== -->

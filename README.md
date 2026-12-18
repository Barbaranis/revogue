# revogue. — Une seconde vie, un nouveau style

**Boutique de seconde main · Valorisation des dons textiles · Créations upcyclées**

Projet pédagogique réalisé dans le cadre de la formation **CDA — No Code & IA** au CFA INSTA, du 2 au 18 décembre 2026.

[Découvrir Revogue](https://revogue.page.gd/index.php?p=accueil) · [Dépôt GitHub](https://github.com/Barbaranis/revogue)

| Équipe | Encadrement | Technologies principales |
| :--- | :--- | :--- |
| Barbara, Olivia et Youssef | M. Shan Shapeche | PHP, MySQL, HTML, CSS, JavaScript |

---

## Sommaire

- [Présentation](#présentation)
- [Fonctionnalités](#fonctionnalités)
- [Technologies et architecture](#technologies-et-architecture)
- [Structure du projet](#structure-du-projet)
- [Base de données](#base-de-données)
- [Installation](#installation)
- [Démarrage quotidien](#démarrage-quotidien)
- [Comptes et démonstration](#comptes-et-démonstration)
- [Gestion des promotions, images et notifications](#gestion-des-promotions-images-et-notifications)
- [Sécurité et protection des données](#sécurité-et-protection-des-données)
- [Tests et dépannage](#tests-et-dépannage)
- [Collaboration et documentation](#collaboration-et-documentation)
- [Limites et perspectives](#limites-et-perspectives)
- [Équipe et remerciements](#équipe-et-remerciements)

## Présentation

**Revogue** est une plateforme de mode circulaire qui donne une seconde vie aux vêtements, aux accessoires et aux matières textiles. Elle réunit une boutique de seconde main, un système de dons et un atelier de création.

Le projet répond à une problématique simple : comment récupérer des articles inutilisés, les valoriser et les remettre en circulation auprès de nouveaux utilisateurs ?

Les objectifs sont de :

- faciliter l'achat d'articles de seconde main ;
- organiser la collecte et le suivi des dons ;
- permettre aux designers de transformer les matières récupérées ;
- présenter les créations avec leurs photos avant et après transformation ;
- centraliser la gestion des produits, des utilisateurs et des commandes dans un espace d'administration.

## Fonctionnalités

### Les espaces utilisateurs

| Profil | Fonctionnalités principales |
| :--- | :--- |
| Visiteur | Consulter la boutique, rechercher des articles, découvrir la galerie et les magasins, créer un compte. |
| Client — rôle 1 | Gérer son compte et son panier, passer une commande simulée, choisir son mode de réception, déclarer un don, consulter son suivi. |
| Designer — rôle 2 | Consulter les dons disponibles, réserver un lot, suivre son retrait, préparer une création, ajouter des photos avant/après et la soumettre à validation. |
| Administrateur — rôle 3 | Réceptionner les dons, confirmer les retraits, valider ou demander une correction des créations, gérer le catalogue, les stocks, les commandes, les promotions et les référentiels. |
| Super-administrateur — rôle 4 | Accéder aux fonctions d'administration, gérer les comptes administrateurs et consulter le journal des opérations. |

### Le cycle de vie d'un don

```mermaid
flowchart LR
    A[Don déclaré] --> B[Réception en magasin]
    B --> C[Don disponible]
    C --> D[Réservation par un designer]
    D --> E[Retrait confirmé]
    E --> F[Transformation]
    F --> G[Création soumise]
    G --> H{Validation administrative}
    H -->|Correction| F
    H -->|Validée| I[Galerie publique]
    I -->|Mise en vente décidée| J[Boutique]
```

Une création validée peut être exposée dans la galerie sans être disponible à l'achat. Sa commercialisation dépend de l'administration et de la disponibilité du produit associé.

### Le parcours d'achat

1. Le client sélectionne un article et l'ajoute à son panier.
2. Il choisit une livraison à domicile, un point relais ou un retrait en magasin.
3. Il peut saisir un code promotionnel.
4. Il confirme sa commande via un paiement simulé.
5. Il consulte le suivi de sa commande depuis son compte.

## Technologies et architecture

| Technologie / outil | Utilisation dans Revogue |
| :--- | :--- |
| HTML5 | Structure des pages. |
| CSS3 | Mise en page, identité visuelle et adaptation aux écrans. |
| JavaScript | Interactions, navigation mobile et estimations visuelles du panier. |
| PHP 8.1+ (8.3 recommandé) | Logique applicative, authentification, traitements et accès aux données. |
| SQL | Langage utilisé pour interroger et modifier les données. |
| MySQL / MariaDB | Système de gestion de la base de données relationnelle. |
| PDO | Interface intégrée à PHP permettant de communiquer avec la base et d'utiliser des requêtes préparées. |
| MAMP / XAMPP | Environnement de développement local. |
| phpMyAdmin | Interface d'administration de la base de données. |
| Visual Studio Code | Éditeur de code. |
| Git / GitHub | Gestion de versions et collaboration. |
| Looping / Merise | Modélisation de la base de données. |
| Jira | Organisation et suivi des tâches. |
| Composer / PHPMailer / SMTP | Gestion des dépendances et envoi des emails pour les versions configurées avec PHPMailer. |

### Architecture client-serveur

Revogue utilise une architecture **client-serveur**, organisée en une application PHP modulaire sans framework.

```mermaid
flowchart LR
    A[Client : navigateur HTML CSS JS] -->|Requête HTTP| B[Serveur : PHP]
    B -->|PDO / SQL| C[(Base de données MySQL)]
    C -->|Données| B
    B -->|Réponse HTTP| A
```

Lorsqu'un utilisateur consulte un produit, son navigateur envoie une requête HTTP au serveur. PHP traite cette requête et interroge MySQL via PDO. Le serveur renvoie ensuite la page HTML à afficher.

- **Front-end :** la partie visible avec laquelle l'utilisateur interagit.
- **Back-end :** les traitements, contrôles et règles de gestion exécutés sur le serveur.
- **Base de données :** le stockage persistant des comptes, produits, dons, créations et commandes.

## Structure du projet

Organisation générale de la version décrite dans la documentation technique :

```text
Revogue/
├── app/
│   ├── actions/          # Traitements métier et actions des utilisateurs
│   ├── commun/           # Fonctions et composants partagés
│   └── vues/             # Pages PHP
├── BDD/
│   ├── script.sql        # Structure de la base de données
│   └── seed.sql          # Données initiales de démonstration
├── config/
│   ├── connexion.php     # Connexion à MySQL via PDO
│   ├── exemple.php       # Modèle de configuration
│   └── local.php         # Configuration privée, non versionnée
├── public/
│   ├── index.php         # Point d'entrée et routage des pages
│   ├── CSS/              # Feuilles de style
│   ├── JS/               # Scripts JavaScript
│   └── Images/           # Ressources visuelles publiques
├── stockage/
│   └── photos/           # Photos protégées, hors racine publique
├── scripts/             # Initialisation et maintenance CLI
├── documentation/       # Conception et recette fonctionnelle
├── tests/               # Tests PHP
├── .gitignore           # Fichiers à exclure du dépôt Git
└── README.md
```

> Les versions du projet peuvent utiliser `css`, `js` et `images` en minuscules plutôt que `CSS`, `JS` et `Images`. Respecter exactement les noms présents dans le dépôt, notamment sur un hébergement Linux. Les scripts et dossiers optionnels doivent également être vérifiés avant utilisation.

La racine publique du serveur doit être le dossier `public/`, et non le dossier complet du projet. Les paramètres privés et les fichiers de stockage ne doivent pas être accessibles directement depuis le navigateur.

## Base de données

La base décrite dans le schéma `revogue_final` comporte 16 tables. Elle repose sur un modèle relationnel, avec des clés primaires et des clés étrangères.

| Domaine | Tables |
| :--- | :--- |
| Utilisateurs et droits | `roles`, `utilisateurs` |
| Catalogue et implantation | `categories`, `produits`, `magasins`, `relais` |
| Dons et atelier | `dons`, `creations` |
| Panier et commandes | `paniers`, `lignes_panier`, `commandes`, `lignes_commande` |
| Réductions | `promotions` |
| Communication et traçabilité | `notifications`, `messages`, `journal` |

Le MCD (modèle conceptuel de données) sert à représenter les entités et leurs relations. Le MLD (modèle logique de données) traduit cette conception en tables, attributs et clés.

Les transactions InnoDB contribuent à maintenir la cohérence des opérations sensibles, notamment les réservations et les stocks.

> **Attention :** la structure d'une ancienne version peut être différente. Si une base Revogue existe déjà, effectuer un export de sauvegarde et vérifier la compatibilité des scripts. Ne jamais supprimer ni réimporter une base utilisée par un site opérationnel pour résoudre une simple erreur de configuration. Le schéma SQL de la version utilisée reste la référence.

## Installation

### Prérequis

- PHP 8.1 minimum, PHP 8.3 recommandé ;
- MySQL 8 ou MariaDB 10.4 ou supérieur ;
- extensions PHP `pdo_mysql` et `fileinfo` activées ;
- MAMP ou XAMPP pour lancer MySQL localement ;
- Git, si le projet est récupéré depuis GitHub ;
- Composer, si la version téléchargée contient un `composer.json` et nécessite ses dépendances.

### 1. Récupérer le projet

Depuis un terminal, cloner le dépôt si l'on dispose des droits d'accès :

```bash
git clone https://github.com/Barbaranis/revogue.git Revogue
cd Revogue
```

Il est également possible de télécharger le projet au format ZIP, puis de l'extraire dans le dossier souhaité. Les exemples ci-dessous utilisent `C:\MAMP\htdocs\Projet\Revogue` sous Windows.

### 2. Initialiser la base de données

1. Démarrer MySQL dans MAMP ou XAMPP.
2. Ouvrir phpMyAdmin.
3. Pour une installation neuve, importer `BDD/script.sql` dans une instance contenant une base `revogue_final` vide ou absente (selon les instructions du script).
4. Importer ensuite `BDD/seed.sql` pour ajouter les données de démonstration.
5. Vérifier les tables créées et le nom de la base.

Si la base existe déjà et fonctionne, ne pas refaire cette étape. Les données de démonstration ne sont pas destinées à être importées dans une boutique en production.

### 3. Configurer la connexion

Copier `config/exemple.php` vers `config/local.php`, puis compléter les paramètres MySQL selon l'environnement.

| Paramètre | Valeur typique |
| :--- | :--- |
| Hôte | `127.0.0.1` |
| Nom de la base | `revogue_final` |
| Port MySQL | `3306` (XAMPP et certaines installations MAMP) ou `8889` (certaines installations MAMP) |
| Utilisateur | Compte MySQL local, souvent `root` |
| Mot de passe | Celui configuré dans MySQL |

Ne jamais publier le fichier `config/local.php`, un mot de passe MySQL ou des identifiants SMTP dans GitHub.

### 4. Installer les dépendances éventuelles

Si un fichier `composer.json` est présent à la racine du projet et que les dépendances ne sont pas installées :

```bash
composer install
```

Les versions utilisant uniquement les fonctions natives de PHP n'ont pas besoin de cette étape.

### 5. Vérifier PHP

Dans PowerShell sous Windows :

```powershell
cd "C:\MAMP\htdocs\Projet\Revogue"
$php = "C:\MAMP\bin\php\php8.3.1\php.exe"
& $php -v
& $php -m
```

Vérifier que `pdo_mysql` et `fileinfo` apparaissent dans la liste des modules. Si le script `scripts/verifier_installation.php` est présent, lancer également :

```powershell
& $php scripts/verifier_installation.php
```

## Démarrage quotidien

> Si le projet est déjà installé, cette section suffit. Il n'est pas nécessaire de réimporter la base ni de recréer les utilisateurs chaque jour.

### Windows — MAMP (PowerShell)

1. Ouvrir MAMP et démarrer MySQL.
2. Ouvrir le dossier du projet dans VS Code.
3. Copier les commandes suivantes dans le terminal :

```powershell
cd "C:\MAMP\htdocs\Projet\Revogue"
$php = "C:\MAMP\bin\php\php8.3.1\php.exe"
& $php -d upload_max_filesize=5M -d post_max_size=16M -S localhost:8000 -t public
```

### Windows — XAMPP (PowerShell)

```powershell
cd "C:\xampp\htdocs\PROJET\Revogue"
$php = "C:\xampp\php\php.exe"
& $php -d upload_max_filesize=5M -d post_max_size=16M -S localhost:8000 -t public
```

### macOS — MAMP (Terminal)

```bash
cd /Applications/MAMP/htdocs/Revogue
PHP=/Applications/MAMP/bin/php/php8.3.1/bin/php
"$PHP" -d upload_max_filesize=5M -d post_max_size=16M -S localhost:8000 -t public
```

Adapter le chemin du projet et la version de PHP à l'ordinateur utilisé. À chaque nouveau terminal, redéfinir la variable `$php` (Windows) ou `PHP` (macOS).

**Adresse locale : [http://localhost:8000/](http://localhost:8000/)**

Pour arrêter le serveur, utiliser `Ctrl+C` dans le terminal. Le serveur PHP intégré est réservé au développement local, pas à l'hébergement public.

## Comptes et démonstration

### Créer les comptes locaux (facultatif)

Si `scripts/initialiser_demo.php` est disponible, il permet d'initialiser des comptes fictifs pour une démonstration. Depuis PowerShell, après avoir défini `$php` :

```powershell
& $php scripts/initialiser_demo.php "VotreMotDePasseDeDemo"
```

Remplacer le mot de passe d'exemple par un mot de passe réservé à la démonstration locale. Ne pas utiliser cette commande sur un site public. Les comptes décrits dans la documentation initiale sont :

| Rôle | Email de démonstration |
| :--- | :--- |
| Client | `client@revogue.test` |
| Designer | `designer@revogue.test` |
| Designer 2 | `designer2@revogue.test` |
| Administrateur | `admin@revogue.test` |
| Super-administrateur | `superadmin@revogue.test` |

Les adresses en `.test` sont fictives et ne réceptionnent pas d'emails réels.

Pour créer un premier administrateur sans comptes fictifs, si `scripts/premier_admin.php` est disponible :

```powershell
& $php scripts/premier_admin.php "admin@revogue.test" "VotreMotDePasseUnique"
```

Ces scripts doivent être exécutés uniquement en ligne de commande et une seule fois si nécessaire. Les identifiants réels sont communiqués séparément et ne figurent pas dans le dépôt.

### Scénario de soutenance

| Étape | Utilisateur | Démonstration |
| :--- | :--- | :--- |
| 1 | Client | Déclarer un don, consulter la boutique et ajouter un produit au panier. |
| 2 | Administration | Confirmer la réception du don. |
| 3 | Designer | Réserver le lot et consulter sa référence de retrait. |
| 4 | Administration | Confirmer le retrait. |
| 5 | Designer | Préparer une création, ajouter les photos avant/après et soumettre le résultat. |
| 6 | Administration | Demander une correction si nécessaire, valider et éventuellement commercialiser. |
| 7 | Visiteur / client | Consulter la galerie, retrouver le produit disponible et réaliser une commande simulée. |

## Gestion des promotions, images et notifications

### Promotions

L'administration gère les codes, les pourcentages de réduction et leurs dates de validité. Le client saisit un code au moment de finaliser sa commande, par exemple `REVOGUE10` si ce code de démonstration est actif.

Le calcul définitif doit être effectué côté serveur : une estimation JavaScript ne remplace jamais la vérification du code, des dates et du montant.

### Images

Les créations sont présentées avec des photos avant et après transformation. Les images téléversées sont contrôlées par l'application (formats JPG, PNG ou WebP, limite de 5 Mo dans la documentation technique).

Le dossier `stockage/photos/` doit être accessible en écriture au processus PHP ; les photos privées ne doivent pas être servies directement depuis ce dossier. Les photos et ressources publiques doivent être utilisées avec les autorisations nécessaires.

### Notifications et emails

Les notifications sont enregistrées dans la base pour conserver un historique des événements : commande, changement de statut, réception d'un don, retrait et validation d'une création.

Selon la configuration utilisée, elles peuvent rester consultables dans l'application ou être envoyées par email. Pour une version avec PHPMailer, configurer Composer et le transport SMTP dans les paramètres privés. Pour la version native décrite dans le README d'origine, configurer le transport PHP `mail()` puis activer l'envoi dans la configuration locale.

Si le script de traitement des notifications est présent, il peut être lancé manuellement :

```powershell
& $php scripts/envoyer_emails.php
```

Un statut « Remis au transport mail » signifie que le transport a accepté le message, pas que le destinataire l'a nécessairement reçu. Ne pas utiliser de données personnelles réelles dans les tests publics.

## Sécurité et protection des données

| Mesure | Utilité |
| :--- | :--- |
| Hachage des mots de passe | Éviter de stocker les mots de passe en clair. |
| Requêtes préparées PDO | Séparer les instructions SQL des données et prévenir les injections SQL lorsque les paramètres sont correctement utilisés. |
| Contrôle des rôles côté serveur | Restreindre les traitements aux utilisateurs autorisés, même lorsque l'URL est saisie manuellement. |
| Jetons CSRF | Protéger les formulaires sensibles contre les requêtes forgées. |
| Échappement HTML | Réduire les risques d'injection HTML et de scripts malveillants. |
| Contrôle des fichiers | Vérifier les images téléversées et limiter les risques liés aux uploads. |
| Transactions et verrous | Maintenir la cohérence des opérations concurrentes sur les stocks et les réservations. |
| Journal d'administration | Assurer la traçabilité des principales opérations administratives. |
| Configuration privée | Séparer les secrets du code versionné et limiter la surface d'exposition. |

Revogue prévoit également des pages d'information liées aux mentions légales, aux conditions d'utilisation et de vente, à la confidentialité, aux cookies et aux retours. Ces éléments s'inscrivent dans une démarche de sensibilisation au RGPD ; ils ne constituent pas une certification de conformité.

Avant une mise en production réelle, un audit de sécurité, une configuration HTTPS, une politique de sauvegardes, un contrôle des accès et une vérification des obligations légales doivent être réalisés.

## Tests et dépannage

### Vérifier le code

Dans un terminal Windows où `$php` est défini, utiliser les commandes disponibles dans la version du projet :

```powershell
& $php -l public/index.php
& $php tests/unitaires.php
& $php scripts/verifier_installation.php
```

La première commande vérifie la syntaxe du point d'entrée ; les deux suivantes nécessitent les fichiers correspondants.

### Recette fonctionnelle

| Test | Résultat attendu |
| :--- | :--- |
| Inscription et connexion | L'utilisateur accède à son espace avec les bons droits. |
| Accès direct à l'administration en tant que client | L'accès est refusé. |
| Catalogue et recherche | Les articles visibles correspondent aux filtres. |
| Promotion activée et valide | La réduction est prise en compte lors du calcul serveur. |
| Code promotionnel invalide ou expiré | Aucune réduction non autorisée n'est appliquée. |
| Paiement simulé accepté / refusé | Le traitement respecte le résultat choisi. |
| Stock insuffisant | La commande concernée est refusée ou bloquée. |
| Réservation concurrente d'un don | Une réservation non autorisée est empêchée. |
| Création non validée | Elle ne figure pas dans la galerie publique. |
| Création validée sans produit actif en stock | Elle est exposée sans lien d'achat disponible. |
| Photo avec type ou taille non autorisés | Le téléversement est refusé. |
| Notification d'événement | Une trace est enregistrée selon la configuration. |

Cette liste décrit les résultats attendus. Pour prouver leur réussite, compléter le plan de recette avec les résultats constatés, la date, l'environnement et les preuves de test.

### Erreurs fréquentes

| Erreur | Vérification ou solution |
| :--- | :--- |
| `BadExpression` dans PowerShell | Redéfinir `$php` et vérifier son chemin avec `Test-Path $php`. |
| `Address already in use` | Arrêter l'ancien serveur ou remplacer `localhost:8000` par `localhost:8001`. |
| `Could not find driver` | Vérifier que `pdo_mysql` est activé dans le PHP utilisé. |
| `Connection refused` | Démarrer MySQL et vérifier son hôte et son port. |
| `Access denied` | Vérifier le compte MySQL, son mot de passe et ses autorisations. |
| `Unknown database` | Vérifier le nom de la base dans `config/local.php`. |
| Table introuvable | Vérifier que le schéma correspond à la version du code, sans effacer les données existantes. |
| CSS ou images absents | Respecter la casse des dossiers et vérifier la racine publique `public/`. |
| Photo refusée | Vérifier `fileinfo`, le format, la taille et les droits du dossier de stockage. |
| `Headers already sent` | Vérifier qu'aucune sortie, espace ou marque BOM ne précède l'initialisation des sessions et des en-têtes HTTP. |

Pour identifier le PHP réellement utilisé :

```powershell
Get-ChildItem C:\MAMP\bin\php
Test-Path $php
& $php -v
& $php --ini
& $php -m
```

Si le port 8000 est déjà occupé :

```powershell
& $php -d upload_max_filesize=5M -d post_max_size=16M -S localhost:8001 -t public
```

Ouvrir alors [http://localhost:8001/](http://localhost:8001/). Le port du serveur PHP et celui de MySQL sont distincts.

## Collaboration et documentation

Le projet utilise Git et GitHub pour versionner le code et Jira pour organiser les tâches. La documentation technique regroupe, selon les fichiers disponibles dans le dépôt, les éléments suivants :

- cahier des charges et règles de gestion ;
- MCD, MLD et dictionnaire de données ;
- maquettes et charte graphique ;
- organisation du code et installation ;
- plan de recette fonctionnelle ;
- dossier de présentation et support de soutenance.

Pour proposer une modification :

```bash
git switch -c feature/nom-de-la-fonctionnalite
git status
# Modifier et tester les fichiers concernés.
git add chemin/du/fichier
git commit -m "Description claire de la modification"
git push -u origin feature/nom-de-la-fonctionnalite
```

Ouvrir ensuite une pull request pour faire relire les changements avant leur fusion. Vérifier que les fichiers privés et les données de test sensibles sont bien exclus des commits.

## Limites et perspectives

Revogue est un **prototype pédagogique**, et non un service commercial prêt à recevoir de véritables paiements.

### Périmètre actuel

- Paiement et suivi logistique simulés.
- Données d'implantation et de démonstration à vérifier avant tout usage réel.
- Aucun système de caisse physique ni service de remboursement réel.
- Tests fonctionnels et audit à compléter avant une utilisation en production.

### Évolutions possibles

- intégrer un prestataire de paiement sécurisé ;
- développer une gestion avancée des stocks par magasin ;
- connecter les transporteurs et points relais réels ;
- ajouter la récupération sécurisée du mot de passe et améliorer les notifications ;
- automatiser les tests et le déploiement ;
- poursuivre les améliorations d'accessibilité et de sécurité.

## Équipe et remerciements

Projet réalisé par **Barbara, Olivia et Youssef**, dans le cadre de la formation CDA — No Code & IA du **CFA INSTA**.

Nous remercions notre encadrant, **M. Shan Shapeche**, pour son accompagnement durant la conception et la réalisation du projet.

Ce travail nous a permis de mettre en pratique la conception d'une application web, la modélisation d'une base de données, le développement front-end et back-end, la sécurisation des traitements et le travail en équipe.

---

**revogue.** · Une seconde vie, un nouveau style.

Projet pédagogique — décembre 2026.

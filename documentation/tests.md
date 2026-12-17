# Plan de recette Revogue

## Vérifications réellement effectuées lors de la livraison

- Analyse syntaxique PHP : `php -l` sur tous les fichiers PHP.
- Tests unitaires indépendants de la base : `php tests/unitaires.php`.
- Syntaxe JavaScript : `node --check public/js/interface.js`.
- Vérification de l'archive et de l'arborescence.

L'environnement de création ne dispose ni du pilote PDO MySQL ni d'un serveur MySQL/MariaDB. Les scénarios ci-dessous sont donc à exécuter sur votre MAMP/XAMPP ; aucun succès de test d'intégration n'est revendiqué.

## Scénarios de recette à exécuter

| ID | Action | Résultat attendu |
|---|---|---|
| T01 | Inscription client, connexion, déconnexion | Compte client ; session renouvelée ; routes privées bloquées après déconnexion |
| T02 | Client tente de visiter admin ou designer | HTTP 403 |
| T03 | Client déclare un lot | Visible dans Mes dons et administration ; absent de la bourse |
| T04 | Admin refuse un don avec motif | Client voit motif et statut ; lot non réservable |
| T05 | Admin confirme réception d'un autre don | Lot visible dans la bourse |
| T06 | Designer A réserve le lot ; designer B recharge | Lot retiré de la bourse B ; référence visible uniquement pour A |
| T07 | Annuler avant retrait | Lot de nouveau disponible |
| T08 | Réserver ; admin saisit une référence erronée | Refus de la confirmation |
| T09 | Admin confirme le bon code de retrait | Lot accessible dans Mon atelier |
| T10 | Enregistrer brouillon, une photo seulement puis soumettre | Brouillon conservé ; soumission refusée sans les deux photos |
| T11 | Ajouter deuxième photo, soumettre | État En validation ; image inaccessible sans connexion |
| T12 | Admin demande une correction motivée | Designer peut modifier et soumettre à nouveau |
| T13 | Admin valide | Création publique ; don Transformé ; édition bloquée |
| T14 | Admin fixe prix et catégorie, publie | Produit unique, stock 1 ; deuxième publication refusée |
| T15 | Client achète avec paiement refusé | Pas de commande ni diminution du stock |
| T16 | Client paie simulé avec REVOGUE10 et retrait magasin | Commande confirmée, remise 10 %, frais 0, stock diminué, notification créée |
| T17 | Deux clients achètent la même pièce unique | Une seule commande réussit pour la dernière unité |
| T18 | Admin traite la commande | Confirmée → préparation → prête/expédiée → terminée |
| T19 | Client tente de modifier une réservation ou un autre panier via POST | Action refusée ou limitée à son propre compte |
| T20 | Téléverser un fichier PHP renommé en JPG | Rejet MIME/image |
| T21 | Écran 375 px et 1440 px, clavier | Menus, cartes, formulaires lisibles ; focus visible |
| T22 | Transport mail désactivé | Confirmation locale, aucun envoi présenté comme effectué |
| T23 | Activer transport de test puis exécuter script email | Statut reflète le retour de mail(), réception à vérifier |

## Données pour tester

Utilisez les cinq comptes créés par `scripts/initialiser_demo.php`. Deux designers permettent de contrôler les droits et la réservation exclusive. N'utilisez aucune donnée personnelle réelle. Conservez des captures des tests sur vos machines et complétez une colonne résultat/date/testeur.

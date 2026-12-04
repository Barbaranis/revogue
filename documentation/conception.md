# Conception Revogue
Contexte : entreprise fictive de réemploi en France, vente en ligne et en magasin. Objectif : catalogue, panier, commande, stock partagé, trois niveaux d'accès.
## MLD (PK=id, FK indiquées)
roles → utilisateurs (role_id) ; categories → produits (categorie_id) ; magasins → produits (magasin_id facultatif) ; utilisateurs → commandes (utilisateur_id) ; commandes → lignes_commande (commande_id) ; produits → lignes_commande (produit_id) ; commandes → notifications (commande_id). messages indépendant. Chaque relation est 1 à N, sauf magasin facultatif côté produit.
## Cas d'utilisation
Visiteur : catalogue, contact, inscription. Client : panier, commande, historique. Vendeur : client + gestion des produits et commandes, canal magasin. Administrateur : vendeur + consultation utilisateurs et messages.
## Organisation proposée
3–7 décembre : conception et charte ; 8–12 : développement ; 13–16 : tests ; 17–18 : dossier et présentation. Coût local : 0 € hors matériel et hébergement éventuel. Technologies : PHP, MySQL, HTML, CSS, JS, Git, Jira.
## Répartition
Backend et responsive : responsable technique. Autres membres : contenu HTML, CSS, charte, tests et documentation. À valider en équipe.

## Extension V2
Stocks_magasins : clé primaire composée (produit_id, magasin_id), quantité positive ou nulle. Un produit peut être présent dans plusieurs magasins et inversement. Commandes.magasin_id est nullable pour les commandes web. Produits.stock représente uniquement le stock web. Produits.magasin_id hérité de V1 reste facultatif et inutilisé par les stocks V2.

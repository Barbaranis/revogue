# Conception fonctionnelle et technique

## Règles de gestion

- Un visiteur n'a aucun rôle enregistré. L'inscription publique produit exclusivement un client (1).
- Un administrateur (3) crée les designers (2) ; le super-administrateur (4) crée aussi les administrateurs. Les permissions sont contrôlées dans les actions, indépendamment de la navigation.
- Le client déclare un lot indivisible et choisit son magasin. Il peut l'annuler tant qu'il n'a pas été réceptionné. La validation administrative atteste le dépôt physique et l'état conforme.
- Le lot disponible ne peut appartenir qu'à un seul designer à la fois. La réservation est exclusive (verrou InnoDB), et annulable avant retrait. L'administrateur peut libérer une réservation non retirée. La remise physique exige la référence.
- Le designer travaille sur un lot récupéré. Un lot donne lieu à une création unique dans cette version ; une correction ne crée pas une deuxième ligne. Les brouillons et photos ne sont pas publics. La soumission exige deux images. L'administration valide ou demande une correction motivée. Après validation, le lot est transformé et la création est visible dans la galerie.
- Une création validée peut être exposée sans être vendue. L'administrateur définit sa catégorie et son prix. Le produit lié est unique et son stock ne peut pas être reconstitué après vente.
- Le panier n'est pas une réservation de stock. La commande verrouille les produits et vérifie leur stock et le prix au moment du paiement simulé. Le montant est calculé en centimes. Une référence unique empêche le double enregistrement d'une même soumission. Les lignes de commande conservent le nom et le prix au moment de l'achat.
- Une commande confirmée génère une notification persistante. En local elle est consultable dans le compte ; l'envoi réel exige un transport mail configuré.

## MCD simplifié (cardinalités)

```mermaid
erDiagram
 ROLES ||--o{ UTILISATEURS : attribue
 UTILISATEURS ||--o{ DONS : declare
 MAGASINS ||--o{ DONS : receptionne
 UTILISATEURS o|--o{ DONS : reserve
 DONS ||--o| CREATIONS : donne_lieu
 UTILISATEURS ||--o{ CREATIONS : realise
 CREATIONS o|--o| PRODUITS : commercialise
 CATEGORIES ||--o{ PRODUITS : classe
 UTILISATEURS ||--o| PANIERS : possede
 PANIERS ||--o{ LIGNES_PANIER : contient
 PRODUITS ||--o{ LIGNES_PANIER : figure
 UTILISATEURS ||--o{ COMMANDES : passe
 COMMANDES ||--|{ LIGNES_COMMANDE : contient
 PRODUITS ||--o{ LIGNES_COMMANDE : figure
 UTILISATEURS ||--o{ NOTIFICATIONS : recoit
 COMMANDES o|--o| NOTIFICATIONS : confirme
 UTILISATEURS o|--o{ MESSAGES : redige
 UTILISATEURS ||--o{ JOURNAL : effectue
```

Les promotions sont des codes globaux validés au paiement ; relais et magasins fournissent l'adresse copiée dans la commande (historique). Le modèle physique exact, y compris les clés, est dans `BDD/script.sql`.

## Cycle de vie du don et de la création

```mermaid
flowchart TD
 A[Déclaration client] --> B{Dépôt conforme ?}
 A --> X[Annulé avant dépôt]
 B -->|Non| R[Refus motivé]
 B -->|Oui| D[Disponible]
 D --> E[Réservé]
 E -->|Annulation avant retrait| D
 E --> F[Retrait confirmé]
 F --> G[Brouillon]
 G --> H[Soumise avec photos]
 H -->|Correction| G
 H -->|Validation| I[Don transformé et galerie publique]
 I -->|Prix et catégorie| J[Produit unique en boutique]
 J --> K[Commande simulée et stock diminué]
```

## Architecture

`public/index.php` initialise session et PDO, vérifie la route, contrôle le CSRF et distribue l'action. `app/actions/` contient les règles métier. `app/vues/` lit les données et génère le HTML. Les fonctions partagées sont dans `app/commun/`. Ce découpage PHP procédural modulaire, inspiré MVC, reste accessible aux étudiants sans framework ni Composer. Les vues ne modifient jamais la base.

## Limites assumées

Le projet ne gère pas le partage d'un lot entre plusieurs designers, les rendez-vous de collecte, les stocks physiques séparés, les ventes en caisse, le transport réel, les retours et remboursements, la récupération de mot de passe ou la rémunération des designers. Les codes promotionnels sont globaux, pas par produit. Les illustrations initiales du catalogue sont des SVG de démonstration ; les administrateurs peuvent téléverser une photo pour les articles ordinaires. Le prototype n'est pas prêt pour production (audit de sécurité, protection anti-abus, conformité, SMTP et tests d'intégration restent nécessaires).

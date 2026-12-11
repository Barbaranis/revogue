-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 09 déc. 2026 à 09:50
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `revogue_final`
--

-- --------------------------------------------------------

--
-- Structure de la table `beneficier`
--

CREATE TABLE `beneficier` (
  `produit_id` int(11) NOT NULL,
  `promotion_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

CREATE TABLE `categorie` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `type` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `categorie`
--

INSERT INTO `categorie` (`id`, `nom`, `type`) VALUES
(1, 'Femme', 'Vêtements'),
(2, 'Homme', 'Vêtements'),
(3, 'Enfant', 'Vêtements'),
(4, 'Chaussures', 'Mode'),
(5, 'Sacs', 'Accessoires'),
(6, 'Bijoux', 'Accessoires'),
(7, 'Accessoires', 'Mode'),
(8, 'Maison et décoration', 'Objets'),
(9, 'Créations upcyclées', 'Recyclage');

-- --------------------------------------------------------

--
-- Structure de la table `commande`
--

CREATE TABLE `commande` (
  `id` int(11) NOT NULL,
  `date_commande` datetime DEFAULT current_timestamp(),
  `montant_total` decimal(10,2) NOT NULL,
  `statut` varchar(50) DEFAULT NULL,
  `mode_de_paiement` varchar(50) DEFAULT NULL,
  `lieu_vente` varchar(50) DEFAULT NULL,
  `utilisateur_id` int(11) DEFAULT NULL,
  `magasin_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `contenir`
--

CREATE TABLE `contenir` (
  `panier_id` int(11) NOT NULL,
  `produit_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `creation`
--

CREATE TABLE `creation` (
  `id` int(11) NOT NULL,
  `nom` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `date_creation` date NOT NULL,
  `statut` varchar(50) DEFAULT NULL,
  `type_matiere` varchar(100) DEFAULT NULL,
  `utilisateur_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `designer_don`
--

CREATE TABLE `designer_don` (
  `don_id` int(11) NOT NULL,
  `designer_id` int(11) NOT NULL,
  `decision` enum('accepte','refuse') NOT NULL,
  `date_decision` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `don`
--

CREATE TABLE `don` (
  `id` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `quantite` int(11) NOT NULL,
  `date_don` date NOT NULL,
  `statut` varchar(50) DEFAULT NULL,
  `utilisateur_id` int(11) NOT NULL,
  `magasin_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `magasin`
--

CREATE TABLE `magasin` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `ville` varchar(100) DEFAULT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `code_postal` varchar(10) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `horaire` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `magasin`
--

INSERT INTO `magasin` (`id`, `nom`, `ville`, `adresse`, `code_postal`, `telephone`, `horaire`) VALUES
(1, 'Revogue Paris', 'Paris', '12 rue de Rivoli', '75004', '0100000001', 'Lundi au samedi : 10h - 19h'),
(2, 'Revogue Créteil', 'Créteil', 'Avenue de la France Libre', '94000', '0100000002', 'Lundi au samedi : 10h - 20h'),
(3, 'Revogue Lyon', 'Lyon', '25 rue de la République', '69002', '0100000003', 'Lundi au samedi : 10h - 19h'),
(4, 'Revogue Bordeaux', 'Bordeaux', '18 rue Sainte-Catherine', '33000', '0100000004', 'Lundi au samedi : 10h - 19h'),
(5, 'Revogue Marseille', 'Marseille', '15 rue Saint-Ferréol', '13001', '0100000005', 'Lundi au samedi : 10h - 19h');

-- --------------------------------------------------------

--
-- Structure de la table `panier`
--

CREATE TABLE `panier` (
  `id` int(11) NOT NULL,
  `date_creation` datetime DEFAULT current_timestamp(),
  `utilisateur_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `pouvoir`
--

CREATE TABLE `pouvoir` (
  `commande_id` int(11) NOT NULL,
  `produit_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `produit`
--

CREATE TABLE `produit` (
  `id` int(11) NOT NULL,
  `nom` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `taille` varchar(30) DEFAULT NULL,
  `prix` decimal(10,2) NOT NULL,
  `couleur` varchar(50) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `date_ajout` date NOT NULL,
  `lieu_disponibilite` varchar(100) DEFAULT NULL,
  `categorie_id` int(11) NOT NULL,
  `creation_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `produit`
--

INSERT INTO `produit` (`id`, `nom`, `description`, `taille`, `prix`, `couleur`, `image`, `date_ajout`, `lieu_disponibilite`, `categorie_id`, `creation_id`) VALUES
(1, 'Pull vintage', 'Un pull beige au style vintage, idéal pour les journées fraîches. Sa couleur neutre permet de l\'associer facilement avec différentes tenues.', 'M', 9.90, ' beige', 'femme/pull-vintage.webp', '2026-12-04', 'site', 1, NULL),
(2, 'Veste en jean', 'Une veste en jean classique qui apporte une touche décontractée à votre tenue. Facile à porter en toute saison.', 'L', 15.90, 'bleu', 'femme/veste-en-jean.webp', '2026-12-04', 'site', 1, NULL),
(3, 'Jean bleu droit', 'Un jean bleu à coupe droite, confortable et polyvalent. Un indispensable du dressing qui s\'adapte à de nombreux styles.', 'M', 12.90, 'bleu', 'femme/jean-bleu-droit.webp', '2026-12-04', 'site', 1, NULL),
(4, 'Pantalon cargo ', 'Un pantalon cargo noir au style urbain. Sa coupe décontractée en fait une pièce idéale pour composer une tenue moderne.', 'M', 14.90, 'noir', 'homme/pantalon-cargo.webp', '2026-12-04', 'site', 2, NULL),
(5, 'Sac à main', 'Un sac à main marron au style élégant et intemporel. Pratique pour transporter vos essentiels au quotidien.', 'Unique', 11.90, 'Marron', 'sacs/sac-a-main.webp', '2026-12-04', 'site', 5, NULL),
(6, 'Casquette', 'Une casquette noire simple et moderne qui apporte une touche sportive et décontractée à votre look.', 'unique', 5.90, 'noir', 'accessoires/casquette.webp', '2026-12-04', 'site', 7, NULL),
(7, 'Ceinture', 'Une ceinture marron classique qui complète facilement une tenue. Un accessoire pratique et facile à associer.', 'Unique', 4.90, 'Marron', 'accessoires/ceinture.webp', '2026-12-04', 'site', 7, NULL),
(8, 'Blazer beige', 'Veste de ville à coupe droite', 'M', 24.90, 'Beige', 'femme/blazer-beige.webp', '2026-12-07', 'En ligne', 1, NULL),
(9, 'Robe fleurie', 'Robe légère à motifs floraux', 'S', 22.90, 'Multicolore', 'femme/robe-fleurie.webp', '2026-12-07', 'En ligne', 1, NULL),
(10, 'Chemisier blanc', 'Chemisier classique à boutons', 'M', 14.90, 'Blanc', 'femme/chemisier-blanc.webp', '2026-12-07', 'En ligne', 1, NULL),
(11, 'Trench camel', 'Manteau ceinturé de mi-saison', 'L', 39.90, 'Camel', 'femme/trench-camel.webp', '2026-12-07', 'En ligne', 1, NULL),
(12, 'Jupe satinée', 'Jupe fluide mi-longue', 'S', 18.90, 'Champagne', 'femme/jupe-satinee.webp', '2026-12-07', 'En ligne', 1, NULL),
(13, 'Cardigan crème', 'Gilet en maille boutonné', 'M', 19.90, 'Crème', 'femme/cardigan-creme.webp', '2026-12-07', 'En ligne', 1, NULL),
(14, 'Pantalon noir', 'Pantalon de ville droit', '38', 21.90, 'Noir', 'femme/pantalon-noir.webp', '2026-12-07', 'En ligne', 1, NULL),
(15, 'Pull bleu marine', 'Pull classique en maille', 'L', 19.90, 'Bleu marine', 'homme/pull-bleu-marine.webp', '2026-12-07', 'En ligne', 2, NULL),
(16, 'Chemise blanche', 'Chemise à manches longues', 'M', 14.90, 'Blanc', 'homme/chemise-blanche.webp', '2026-12-07', 'En ligne', 2, NULL),
(17, 'Jean brut', 'Jean droit en denim brut', '42', 24.90, 'Bleu foncé', 'homme/jean-brut.webp', '2026-12-07', 'En ligne', 2, NULL),
(18, 'Polo vert olive', 'Polo à manches courtes', 'M', 12.90, 'Olive', 'homme/polo-vert-olive.webp', '2026-12-07', 'En ligne', 2, NULL),
(19, 'Veste en cuir', 'Veste courte style vintage', 'L', 49.90, 'Noir', 'homme/veste-en-cuir.webp', '2026-12-07', 'En ligne', 2, NULL),
(20, 'Sweat gris', 'Sweat confortable à col rond', 'L', 17.90, 'Gris', 'homme/sweat-gris.webp', '2026-12-07', 'En ligne', 2, NULL),
(21, 'Pantalon chino', 'Pantalon casual en toile', '40', 22.90, 'Beige', 'homme/pantalon-chino.webp', '2026-12-07', 'En ligne', 2, NULL),
(22, 'Gilet moutarde', 'Gilet enfant en maille', '6 ans', 9.90, 'Moutarde', 'enfant/gilet-moutarde.webp', '2026-12-07', 'En ligne', 3, NULL),
(23, 'Salopette en jean', 'Salopette à bretelles réglables', '8 ans', 14.90, 'Bleu', 'enfant/salopette-en-jean.webp', '2026-12-07', 'En ligne', 3, NULL),
(24, 'Robe rose poudré', 'Robe enfant légère', '5 ans', 12.90, 'Rose', 'enfant/robe-rose-poudre.webp', '2026-12-07', 'En ligne', 3, NULL),
(25, 'Sweat à capuche', 'Sweat enfant confortable', '10 ans', 11.90, 'Gris', 'enfant/sweat-a-capuche.webp', '2026-12-07', 'En ligne', 3, NULL),
(26, 'Manteau beige', 'Manteau enfant de mi-saison', '8 ans', 19.90, 'Beige', 'enfant/manteau-beige.webp', '2026-12-07', 'En ligne', 3, NULL),
(27, 'Baskets blanches', 'Baskets basses classiques', '38', 29.90, 'Blanc', 'chaussures/baskets-blanches.webp', '2026-12-07', 'En ligne', 4, NULL),
(28, 'Bottines noires', 'Bottines à petit talon', '39', 34.90, 'Noir', 'chaussures/bottines-noires.webp', '2026-12-07', 'En ligne', 4, NULL),
(29, 'Mocassins marron', 'Mocassins de ville', '42', 24.90, 'Marron', 'chaussures/mocassins-marron.webp', '2026-12-07', 'En ligne', 4, NULL),
(30, 'Sandales camel', 'Sandales à brides', '38', 16.90, 'Camel', 'chaussures/sandales-camel.webp', '2026-12-07', 'En ligne', 4, NULL),
(31, 'Escarpins noirs', 'Escarpins à talon moyen', '39', 22.90, 'Noir', 'chaussures/escarpins-noirs.webp', '2026-12-07', 'En ligne', 4, NULL),
(32, 'Baskets en toile', 'Baskets légères en toile', '40', 19.90, 'Beige', 'chaussures/baskets-en-toile.webp', '2026-12-07', 'En ligne', 4, NULL),
(33, 'Sac bandoulière noir', 'Sac compact à bandoulière', 'Unique', 24.90, 'Noir', 'sacs/sac-bandouliere-noir.webp', '2026-12-07', 'En ligne', 5, NULL),
(34, 'Cabas beige', 'Grand sac pour le quotidien', 'Unique', 19.90, 'Beige', 'sacs/cabas-beige.webp', '2026-12-07', 'En ligne', 5, NULL),
(35, 'Pochette dorée', 'Pochette de soirée', 'Unique', 12.90, 'Doré', 'sacs/pochette-doree.webp', '2026-12-07', 'En ligne', 5, NULL),
(36, 'Sac à dos kaki', 'Sac à dos à poches', 'Unique', 22.90, 'Kaki', 'sacs/sac-a-dos-kaki.webp', '2026-12-07', 'En ligne', 5, NULL),
(37, 'Collier doré', 'Collier fin fantaisie', 'Unique', 12.90, 'Doré', 'bijoux/collier-dore.webp', '2026-12-07', 'En ligne', 6, NULL),
(38, 'Bracelet argenté', 'Bracelet fantaisie discret', 'Unique', 9.90, 'Argenté', 'bijoux/bracelet-argente.webp', '2026-12-07', 'En ligne', 6, NULL),
(39, 'Boucles créoles', 'Paire de boucles rondes', 'Unique', 8.90, 'Doré', 'bijoux/boucles-creoles.webp', '2026-12-07', 'En ligne', 6, NULL),
(40, 'Bague vintage', 'Bague fantaisie rétro', '54', 14.90, 'Doré', 'bijoux/bague-vintage.webp', '2026-12-07', 'En ligne', 6, NULL),
(41, 'Lunettes de soleil', 'Monture style écaille', 'Unique', 14.90, 'Marron', 'accessoires/lunettes-de-soleil.webp', '2026-12-07', 'En ligne', 7, NULL),
(42, 'Foulard fleuri', 'Foulard léger imprimé', 'Unique', 8.90, 'Multicolore', 'accessoires/foulard-fleuri.webp', '2026-12-07', 'En ligne', 7, NULL),
(43, 'Vase en céramique', 'Vase décoratif sobre', 'Unique', 16.90, 'Beige', 'maison/vase-en-ceramique.webp', '2026-12-07', 'En ligne', 8, NULL),
(44, 'Panier en osier', 'Panier de rangement tressé', 'Unique', 14.90, 'Naturel', 'maison/panier-en-osier.webp', '2026-12-07', 'En ligne', 8, NULL),
(45, 'Miroir vintage', 'Miroir décoratif rétro', 'Unique', 24.90, 'Doré', 'maison/miroir-vintage.webp', '2026-12-07', 'En ligne', 8, NULL),
(46, 'Coussin décoratif', 'Coussin pour canapé', '40 x 40 cm', 9.90, 'Crème', 'maison/coussin-decoratif.webp', '2026-12-07', 'En ligne', 8, NULL),
(47, 'Cabas en jean recyclé', 'Cabas réalisé en denim récupéré', 'Unique', 29.90, 'Bleu', 'creations/cabas-en-jean-recycle.webp', '2026-12-07', 'En ligne', 9, NULL),
(48, 'Veste patchwork', 'Veste assemblée en textiles récupérés', 'M', 44.90, 'Multicolore', 'creations/veste-patchwork.webp', '2026-12-07', 'En ligne', 9, NULL),
(49, 'Pochette en tissu recyclé', 'Pochette en chutes de tissu', 'Unique', 14.90, 'Multicolore', 'creations/pochette-en-tissu-recycle.webp', '2026-12-07', 'En ligne', 9, NULL),
(50, 'Coussin en textile récupéré', 'Coussin en textile réemployé', '40 x 40 cm', 19.90, 'Beige', 'creations/coussin-en-textile-recupere.webp', '2026-12-07', 'En ligne', 9, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `promotion`
--

CREATE TABLE `promotion` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `pourcentage` decimal(5,2) NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `role`
--

CREATE TABLE `role` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `role`
--

INSERT INTO `role` (`id`, `nom`, `description`) VALUES
(1, 'client', 'Consulter et acheter des produits'),
(2, 'designer', 'Transformer les dons et réaliser des créations'),
(3, 'administrateur', 'Gérer le site et ses utilisateurs');

-- --------------------------------------------------------

--
-- Structure de la table `transformer`
--

CREATE TABLE `transformer` (
  `don_id` int(11) NOT NULL,
  `creation_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(190) NOT NULL,
  `numero` varchar(20) DEFAULT NULL,
  `date_de_naissance` date DEFAULT NULL,
  `mdp` varchar(255) NOT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `date_inscription` date NOT NULL,
  `role_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id`, `nom`, `prenom`, `email`, `numero`, `date_de_naissance`, `mdp`, `adresse`, `date_inscription`, `role_id`) VALUES
(3, 'ANIS', 'Barbara', 'admin@revogue.fr', NULL, NULL, '$2y$10$yu.UIp1mUfxjO8VjC2C5turKLStrY3FEHxNgfdiK5rXyh6O5mag5q', NULL, '2026-12-04', 3),
(6, 'abouadss', 'youssef', 'yabouadss@gmail.com', NULL, NULL, '$2y$10$bwQMRBAVlbGq5rvNnvYWqOgksJbMw.LkZxAWe9OmjhzhR.GTUVw9S', NULL, '2026-12-07', 3),
(7, 'abou', 'youssef', 'youssef@gmail.com', NULL, NULL, '$2y$10$UUOBsyBN7Sghjeofa4BPauCSPLti0TrRmVOOrdV4.MHkmOK3E6CS2', NULL, '2026-12-07', 2);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `beneficier`
--
ALTER TABLE `beneficier`
  ADD PRIMARY KEY (`produit_id`,`promotion_id`),
  ADD UNIQUE KEY `promotion_id` (`promotion_id`);

--
-- Index pour la table `categorie`
--
ALTER TABLE `categorie`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `commande`
--
ALTER TABLE `commande`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`),
  ADD KEY `magasin_id` (`magasin_id`);

--
-- Index pour la table `contenir`
--
ALTER TABLE `contenir`
  ADD PRIMARY KEY (`panier_id`,`produit_id`),
  ADD KEY `produit_id` (`produit_id`);

--
-- Index pour la table `creation`
--
ALTER TABLE `creation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`);

--
-- Index pour la table `designer_don`
--
ALTER TABLE `designer_don`
  ADD PRIMARY KEY (`don_id`,`designer_id`),
  ADD KEY `designer_id` (`designer_id`);

--
-- Index pour la table `don`
--
ALTER TABLE `don`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`),
  ADD KEY `magasin_id` (`magasin_id`);

--
-- Index pour la table `magasin`
--
ALTER TABLE `magasin`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `panier`
--
ALTER TABLE `panier`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `utilisateur_id` (`utilisateur_id`);

--
-- Index pour la table `pouvoir`
--
ALTER TABLE `pouvoir`
  ADD PRIMARY KEY (`commande_id`,`produit_id`),
  ADD KEY `produit_id` (`produit_id`);

--
-- Index pour la table `produit`
--
ALTER TABLE `produit`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categorie_id` (`categorie_id`),
  ADD KEY `creation_id` (`creation_id`);

--
-- Index pour la table `promotion`
--
ALTER TABLE `promotion`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `transformer`
--
ALTER TABLE `transformer`
  ADD PRIMARY KEY (`don_id`,`creation_id`),
  ADD UNIQUE KEY `creation_id` (`creation_id`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `categorie`
--
ALTER TABLE `categorie`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `commande`
--
ALTER TABLE `commande`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `creation`
--
ALTER TABLE `creation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `don`
--
ALTER TABLE `don`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `magasin`
--
ALTER TABLE `magasin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `panier`
--
ALTER TABLE `panier`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `produit`
--
ALTER TABLE `produit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT pour la table `promotion`
--
ALTER TABLE `promotion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `role`
--
ALTER TABLE `role`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `beneficier`
--
ALTER TABLE `beneficier`
  ADD CONSTRAINT `beneficier_ibfk_1` FOREIGN KEY (`produit_id`) REFERENCES `produit` (`id`),
  ADD CONSTRAINT `beneficier_ibfk_2` FOREIGN KEY (`promotion_id`) REFERENCES `promotion` (`id`);

--
-- Contraintes pour la table `commande`
--
ALTER TABLE `commande`
  ADD CONSTRAINT `commande_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateur` (`id`),
  ADD CONSTRAINT `commande_ibfk_2` FOREIGN KEY (`magasin_id`) REFERENCES `magasin` (`id`);

--
-- Contraintes pour la table `contenir`
--
ALTER TABLE `contenir`
  ADD CONSTRAINT `contenir_ibfk_1` FOREIGN KEY (`panier_id`) REFERENCES `panier` (`id`),
  ADD CONSTRAINT `contenir_ibfk_2` FOREIGN KEY (`produit_id`) REFERENCES `produit` (`id`);

--
-- Contraintes pour la table `creation`
--
ALTER TABLE `creation`
  ADD CONSTRAINT `creation_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateur` (`id`);

--
-- Contraintes pour la table `designer_don`
--
ALTER TABLE `designer_don`
  ADD CONSTRAINT `designer_don_ibfk_1` FOREIGN KEY (`don_id`) REFERENCES `don` (`id`),
  ADD CONSTRAINT `designer_don_ibfk_2` FOREIGN KEY (`designer_id`) REFERENCES `utilisateur` (`id`);

--
-- Contraintes pour la table `don`
--
ALTER TABLE `don`
  ADD CONSTRAINT `don_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateur` (`id`),
  ADD CONSTRAINT `don_ibfk_2` FOREIGN KEY (`magasin_id`) REFERENCES `magasin` (`id`);

--
-- Contraintes pour la table `panier`
--
ALTER TABLE `panier`
  ADD CONSTRAINT `panier_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateur` (`id`);

--
-- Contraintes pour la table `pouvoir`
--
ALTER TABLE `pouvoir`
  ADD CONSTRAINT `pouvoir_ibfk_1` FOREIGN KEY (`commande_id`) REFERENCES `commande` (`id`),
  ADD CONSTRAINT `pouvoir_ibfk_2` FOREIGN KEY (`produit_id`) REFERENCES `produit` (`id`);

--
-- Contraintes pour la table `produit`
--
ALTER TABLE `produit`
  ADD CONSTRAINT `produit_ibfk_1` FOREIGN KEY (`categorie_id`) REFERENCES `categorie` (`id`),
  ADD CONSTRAINT `produit_ibfk_2` FOREIGN KEY (`creation_id`) REFERENCES `creation` (`id`);

--
-- Contraintes pour la table `transformer`
--
ALTER TABLE `transformer`
  ADD CONSTRAINT `transformer_ibfk_1` FOREIGN KEY (`don_id`) REFERENCES `don` (`id`),
  ADD CONSTRAINT `transformer_ibfk_2` FOREIGN KEY (`creation_id`) REFERENCES `creation` (`id`);

--
-- Contraintes pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD CONSTRAINT `utilisateur_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `role` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

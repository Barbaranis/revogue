-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:8889
-- Généré le : mar. 15 déc. 2026 à 08:57
-- Version du serveur : 5.7.24
-- Version de PHP : 8.3.1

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
-- Structure de la table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id`, `nom`) VALUES
(5, 'Accessoires'),
(4, 'Chaussures'),
(7, 'Créations upcyclées'),
(3, 'Enfant'),
(1, 'Femme'),
(2, 'Homme'),
(6, 'Maison');

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

CREATE TABLE `commandes` (
  `id` int(10) UNSIGNED NOT NULL,
  `utilisateur_id` int(10) UNSIGNED DEFAULT NULL,
  `reference` char(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `statut` enum('confirmee','preparation','pret','expedie','livree') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'confirmee',
  `reception` enum('domicile','relais','magasin') COLLATE utf8mb4_unicode_ci NOT NULL,
  `destination` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sous_total` int(10) UNSIGNED NOT NULL,
  `reduction` int(10) UNSIGNED NOT NULL,
  `frais` int(10) UNSIGNED NOT NULL,
  `total` int(10) UNSIGNED NOT NULL,
  `cree_le` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `commandes`
--

INSERT INTO `commandes` (`id`, `utilisateur_id`, `reference`, `statut`, `reception`, `destination`, `sous_total`, `reduction`, `frais`, `total`, `cree_le`) VALUES
(1, NULL, 'b6f4bdc38169850ce5f4b6d1b8ff7ba7', 'confirmee', 'magasin', 'Revogue Massy — Adresse de démonstration — quartier Atlantis Massy', 400, 0, 0, 400, '2026-12-10 15:48:47'),
(2, NULL, '3706e2ea6fbd3274921dee12ff44eb18', 'confirmee', 'magasin', 'Revogue Créteil — Adresse de démonstration — centre-ville Créteil', 700, 0, 0, 700, '2026-12-10 15:51:56'),
(3, NULL, '8ff1ceea71b60a55763e0e4352714ee0', 'confirmee', 'magasin', 'Revogue Massy — Adresse de démonstration — quartier Atlantis Massy', 1200, 0, 0, 1200, '2026-12-10 16:50:02'),
(4, 7, '81c2f5e44f376f2989ee306d87e450bb', 'preparation', 'magasin', 'Revogue Créteil — Adresse de démonstration — centre-ville Créteil', 1200, 0, 0, 1200, '2026-12-10 16:55:03'),
(5, 7, '4e2d5951e7f4dad1d88e11ed5bc3617c', 'confirmee', 'magasin', 'Revogue Créteil — Adresse de démonstration — centre-ville Créteil', 700, 0, 0, 700, '2026-12-11 15:24:02'),
(6, 7, '5ce1cc2e9357a86e0e50243941986a8a', 'livree', 'magasin', 'Revogue Créteil — Adresse de démonstration — centre-ville Créteil', 1500, 0, 0, 1500, '2026-12-11 15:37:44'),
(7, 7, '2156245d6e457941627e7e1bb5fb10ae', 'livree', 'domicile', '30 rue soleil', 500, 0, 599, 1099, '2026-12-11 15:58:47'),
(8, 7, 'fb194d2f595a0b6bd006e4a22ba5ebfb', 'livree', 'magasin', 'Revogue Créteil — Adresse de démonstration — centre-ville Créteil', 2500, 0, 0, 2500, '2026-12-11 16:15:07');

-- --------------------------------------------------------

--
-- Structure de la table `creations`
--

CREATE TABLE `creations` (
  `id` int(10) UNSIGNED NOT NULL,
  `don_id` int(10) UNSIGNED NOT NULL,
  `designer_id` int(10) UNSIGNED DEFAULT NULL,
  `nom` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `matiere` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo_avant` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_apres` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `statut` enum('brouillon','soumise','correction','validee') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'brouillon',
  `commentaire` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cree_le` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modifie_le` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `taille` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `creations`
--

INSERT INTO `creations` (`id`, `don_id`, `designer_id`, `nom`, `description`, `matiere`, `photo_avant`, `photo_apres`, `statut`, `commentaire`, `cree_le`, `modifie_le`, `taille`) VALUES
(1, 2, 6, 'Tote Bag Renaissance', 'Le Tote Bag Renaissance est né de chutes de coton récupérées auprès du réseau Revogue. Les tissus ont été soigneusement triés, nettoyés, découpés puis assemblés selon la technique du patchwork.\r\n\r\nCette création associe des nuances naturelles de beige et de vert sauge. Les coutures renforcées permettent une utilisation quotidienne.', 'Coton recyclé, chutes de tissu et fil de couture', 'c00c291da56b6f444037bebbf4bed828a49cdde43d513688.png', '4ff2192eb665f6146064cd94489050729df6e33b7a9be508.png', 'validee', NULL, '2026-12-10 16:23:58', '2026-12-10 16:24:41', NULL),
(2, 4, 6, 'Satin style', 'zucvilgazdjokefnù bt\'guo,', 'satin', '441d20fd563c629d02e4a76d62e9961a7e0a0b1b47564549.png', '1181555a344e6f7e3f2ff730449ce153fcf0af72b5505852.png', 'soumise', NULL, '2026-12-10 16:37:53', '2026-12-10 16:37:53', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `dons`
--

CREATE TABLE `dons` (
  `id` int(10) UNSIGNED NOT NULL,
  `client_id` int(10) UNSIGNED DEFAULT NULL,
  `magasin_id` int(10) UNSIGNED NOT NULL,
  `designer_id` int(10) UNSIGNED DEFAULT NULL,
  `titre` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantite` int(10) UNSIGNED NOT NULL,
  `matiere` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `statut` enum('declare','disponible','reserve','recupere','transforme','refuse','annule') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'declare',
  `reference_retrait` char(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `commentaire` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cree_le` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `reception_le` datetime DEFAULT NULL,
  `reservation_le` datetime DEFAULT NULL,
  `retrait_le` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `dons`
--

INSERT INTO `dons` (`id`, `client_id`, `magasin_id`, `designer_id`, `titre`, `description`, `quantite`, `matiere`, `statut`, `reference_retrait`, `commentaire`, `cree_le`, `reception_le`, `reservation_le`, `retrait_le`) VALUES
(1, NULL, 1, NULL, 'Lot denim', 'Jeans usagés à valoriser', 3, 'Denim', 'disponible', NULL, NULL, '2026-12-09 16:10:17', '2026-12-09 15:10:17', NULL, NULL),
(2, NULL, 2, 6, 'Chutes de coton', 'Tissus propres aux couleurs variées', 5, 'Coton', 'transforme', '0312D0D7A49A504E', NULL, '2026-12-09 16:10:17', '2026-12-09 15:10:17', '2026-12-10 16:04:57', '2026-12-10 16:20:41'),
(3, NULL, 3, NULL, 'Manteaux à transformer', 'Deux manteaux aux coutures à réparer', 2, 'Laine', 'disponible', NULL, NULL, '2026-12-09 16:10:17', '2026-12-10 16:05:57', NULL, NULL),
(4, NULL, 1, 6, 'vetement satin 2', 'BIEN', 2, 'satin', 'recupere', '1997E5BDE756E1F3', NULL, '2026-12-10 16:32:22', '2026-12-10 16:33:19', '2026-12-10 16:34:29', '2026-12-10 16:35:54');

-- --------------------------------------------------------

--
-- Structure de la table `journal`
--

CREATE TABLE `journal` (
  `id` int(10) UNSIGNED NOT NULL,
  `utilisateur_id` int(10) UNSIGNED DEFAULT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cree_le` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `journal`
--

INSERT INTO `journal` (`id`, `utilisateur_id`, `action`, `cree_le`) VALUES
(1, 5, 'modifier_utilisateur #1', '2026-12-10 14:30:31'),
(2, 5, 'modifier_utilisateur #2', '2026-12-10 14:33:36'),
(3, 5, 'modifier_utilisateur #1', '2026-12-10 14:35:40'),
(4, 5, 'modifier_utilisateur #1', '2026-12-10 15:34:28'),
(5, 5, 'Création compte professionnel : designer32@revogue.test', '2026-12-10 15:54:07'),
(6, 5, 'Réception du don #3', '2026-12-10 16:05:57'),
(7, 5, 'Remise physique du don #2', '2026-12-10 16:20:41'),
(8, 5, 'Examen création #1', '2026-12-10 16:24:41'),
(9, 5, 'Publication création #1', '2026-12-10 16:24:58'),
(10, 5, 'Réception du don #4', '2026-12-10 16:33:19'),
(11, 6, 'Réservation du don #4', '2026-12-10 16:34:29'),
(12, 5, 'Remise physique du don #4', '2026-12-10 16:35:54'),
(13, 5, 'Commande #4 : preparation', '2026-12-10 16:56:24'),
(14, 5, 'supprimer_utilisateur #8', '2026-12-11 11:08:07'),
(15, 5, 'supprimer_utilisateur #1', '2026-12-11 14:51:46'),
(16, 5, 'Création compte professionnel : designer-test@revogue.test', '2026-12-11 15:00:50'),
(17, NULL, 'Réservation du don #3', '2026-12-11 15:03:38'),
(18, 5, 'supprimer_utilisateur #9', '2026-12-11 15:05:21'),
(19, 5, 'Commande #6 : preparation', '2026-12-11 15:47:35'),
(20, 5, 'Commande #6 : pret', '2026-12-11 15:49:49'),
(21, 5, 'Commande #6 : livree', '2026-12-11 15:55:10'),
(22, 5, 'Commande #7 : preparation', '2026-12-11 15:59:27'),
(23, 5, 'Commande #7 : expedie', '2026-12-11 15:59:33'),
(24, 5, 'Commande #7 : livree', '2026-12-11 16:01:25'),
(25, 5, 'Commande #8 : preparation', '2026-12-11 16:17:12'),
(26, 5, 'Commande #8 : pret', '2026-12-11 16:17:26'),
(27, 5, 'Commande #8 : livree', '2026-12-11 16:17:38'),
(28, 5, 'Gestion produit #8', '2026-12-14 16:06:42');

-- --------------------------------------------------------

--
-- Structure de la table `lignes_commande`
--

CREATE TABLE `lignes_commande` (
  `commande_id` int(10) UNSIGNED NOT NULL,
  `produit_id` int(10) UNSIGNED NOT NULL,
  `nom` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantite` int(10) UNSIGNED NOT NULL,
  `prix_centimes` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `lignes_commande`
--

INSERT INTO `lignes_commande` (`commande_id`, `produit_id`, `nom`, `quantite`, `prix_centimes`) VALUES
(1, 7, 'Pochette textile', 1, 400),
(2, 6, 'Jean enfant', 1, 700),
(3, 1, 'Jean droit vintage', 1, 1200),
(4, 8, 'Tote Bag Renaissance', 1, 1200),
(5, 6, 'Jean enfant', 1, 700),
(6, 4, 'Baskets écrues', 1, 1500),
(7, 5, 'T-shirt sauge', 1, 500),
(8, 3, 'Manteau sable', 1, 2500);

-- --------------------------------------------------------

--
-- Structure de la table `lignes_panier`
--

CREATE TABLE `lignes_panier` (
  `utilisateur_id` int(10) UNSIGNED NOT NULL,
  `produit_id` int(10) UNSIGNED NOT NULL,
  `quantite` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `magasins`
--

CREATE TABLE `magasins` (
  `id` int(10) UNSIGNED NOT NULL,
  `nom` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `adresse` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ville` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code_postal` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `horaires` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `actif` tinyint(4) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `magasins`
--

INSERT INTO `magasins` (`id`, `nom`, `adresse`, `ville`, `code_postal`, `horaires`, `telephone`, `actif`) VALUES
(1, 'Revogue Créteil', 'Adresse de démonstration — centre-ville', 'Créteil', '94000', 'Lun–sam : 10h–19h', 'Non attribué', 1),
(2, 'Revogue Paris', 'Adresse de démonstration — quartier Bastille', 'Paris', '75011', 'Mar–sam : 10h–19h', 'Non attribué', 1),
(3, 'Revogue Massy', 'Adresse de démonstration — quartier Atlantis', 'Massy', '91300', 'Lun–sam : 10h–18h', 'Non attribué', 1);

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `id` int(10) UNSIGNED NOT NULL,
  `utilisateur_id` int(10) UNSIGNED DEFAULT NULL,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contenu` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `traite` tinyint(4) NOT NULL DEFAULT '0',
  `cree_le` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(10) UNSIGNED NOT NULL,
  `utilisateur_id` int(10) UNSIGNED NOT NULL,
  `commande_id` int(10) UNSIGNED DEFAULT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sujet` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contenu` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `statut` enum('local','en_attente','envoye','echec') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'local',
  `cree_le` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `notifications`
--

INSERT INTO `notifications` (`id`, `utilisateur_id`, `commande_id`, `email`, `sujet`, `contenu`, `statut`, `cree_le`) VALUES
(4, 6, NULL, 'designer32@revogue.test', 'Retrait confirmé - Revogue', 'Votre retrait du lot « Chutes de coton » a été confirmé. Vous pouvez maintenant commencer votre création depuis votre atelier.', 'local', '2026-12-10 16:20:41'),
(5, 6, NULL, 'designer32@revogue.test', 'Création #1', 'Votre création est validée et visible dans la galerie.', 'local', '2026-12-10 16:24:41'),
(7, 6, NULL, 'designer32@revogue.test', 'Réservation confirmée - Revogue', 'Bonjour,\n\nVotre réservation Revogue est confirmée.\n\nNuméro du don : #4\nLot : vetement satin 2\nMatière : satin\nQuantité : 2 article(s)\n\nRÉFÉRENCE DE RETRAIT\n1997E5BDE756E1F3\n\nMAGASIN DE RETRAIT\nRevogue Créteil\nAdresse de démonstration — centre-ville\n94000 Créteil\n\nHoraires : Lun–sam : 10h–19h\nTéléphone : Non attribué\n\nPrésentez cette référence au personnel lors de votre passage en magasin.\n\nVous pouvez également retrouver votre référence dans votre espace Designer, rubrique Mes retraits.\n\nÀ bientôt,\nL\'équipe Revogue.', 'local', '2026-12-10 16:34:29'),
(8, 6, NULL, 'designer32@revogue.test', 'Retrait confirmé - Revogue', 'Votre retrait du lot « vetement satin 2 » a été confirmé. Vous pouvez maintenant commencer votre création depuis votre atelier.', 'local', '2026-12-10 16:35:54'),
(10, 7, 4, 'barbara.champigny@gmail.com', 'Revogue : confirmation commande #4', 'Commande #4 confirmée. Total : 12,00 €. Réception : Revogue Créteil — Adresse de démonstration — centre-ville Créteil. Paiement simulé, aucun débit.', 'local', '2026-12-10 16:55:03'),
(12, 7, 5, 'barbara.champigny@gmail.com', 'Revogue : confirmation commande #5', 'Commande #5 confirmée. Total : 7,00 €. Réception : Revogue Créteil — Adresse de démonstration — centre-ville Créteil. Paiement simulé, aucun débit.', 'envoye', '2026-12-11 15:24:02'),
(13, 7, 6, 'barbara.champigny@gmail.com', 'Revogue : confirmation commande #6', 'Commande #6 confirmée. Total : 15,00 €. Réception : Revogue Créteil — Adresse de démonstration — centre-ville Créteil. Paiement simulé, aucun débit.', 'envoye', '2026-12-11 15:37:44'),
(14, 7, 6, 'barbara.champigny@gmail.com', 'Revogue : suivi commande #6 : preparation', 'Commande #6 : En préparation. Notre équipe prend soin de vos articles avant leur remise.', 'envoye', '2026-12-11 15:47:35'),
(15, 7, 6, 'barbara.champigny@gmail.com', 'Revogue : suivi commande #6 : pret', 'Commande #6 : Prête au retrait. Vous pouvez récupérer votre commande dans le magasin sélectionné.', 'envoye', '2026-12-11 15:49:49'),
(16, 7, 6, 'barbara.champigny@gmail.com', 'Revogue : suivi commande #6 : livree', 'Commande #6 : Terminée. Votre commande est terminée. Merci de participer à une mode plus responsable.', 'envoye', '2026-12-11 15:55:10'),
(17, 7, 7, 'barbara.champigny@gmail.com', 'Revogue : confirmation commande #7', 'Commande #7 confirmée. Total : 10,99 €. Réception : 30 rue soleil. Paiement simulé, aucun débit.', 'envoye', '2026-12-11 15:58:47'),
(18, 7, 7, 'barbara.champigny@gmail.com', 'Revogue : suivi commande #7 : preparation', 'Commande #7 : En préparation. Notre équipe prend soin de vos articles avant leur remise.', 'envoye', '2026-12-11 15:59:27'),
(19, 7, 7, 'barbara.champigny@gmail.com', 'Revogue : suivi commande #7 : expedie', 'Commande #7 : Expédiée. Votre commande a été expédiée vers la destination choisie.', 'envoye', '2026-12-11 15:59:33'),
(20, 7, 7, 'barbara.champigny@gmail.com', 'Revogue : suivi commande #7 : livree', 'Commande #7 : Terminée. Votre commande est terminée. Merci de participer à une mode plus responsable.', 'envoye', '2026-12-11 16:01:25'),
(21, 7, 8, 'barbara.champigny@gmail.com', 'Revogue : confirmation commande #8', 'Commande #8 confirmée. Total : 25,00 €. Réception : Revogue Créteil — Adresse de démonstration — centre-ville Créteil. Paiement simulé, aucun débit.', 'envoye', '2026-12-11 16:15:07'),
(22, 7, 8, 'barbara.champigny@gmail.com', 'Revogue : suivi commande #8 : preparation', 'Commande #8 : En préparation. Notre équipe prend soin de vos articles avant leur remise.', 'envoye', '2026-12-11 16:17:12'),
(23, 7, 8, 'barbara.champigny@gmail.com', 'Revogue : suivi commande #8 : pret', 'Commande #8 : Prête au retrait. Vous pouvez récupérer votre commande dans le magasin sélectionné.', 'envoye', '2026-12-11 16:17:27'),
(24, 7, 8, 'barbara.champigny@gmail.com', 'Revogue : suivi commande #8 : livree', 'Commande #8 : Terminée. Votre commande est terminée. Merci de participer à une mode plus responsable.', 'envoye', '2026-12-11 16:17:38');

-- --------------------------------------------------------

--
-- Structure de la table `paniers`
--

CREATE TABLE `paniers` (
  `utilisateur_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `paniers`
--

INSERT INTO `paniers` (`utilisateur_id`) VALUES
(7);

-- --------------------------------------------------------

--
-- Structure de la table `produits`
--

CREATE TABLE `produits` (
  `id` int(10) UNSIGNED NOT NULL,
  `categorie_id` int(10) UNSIGNED NOT NULL,
  `creation_id` int(10) UNSIGNED DEFAULT NULL,
  `nom` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `prix_centimes` int(10) UNSIGNED NOT NULL,
  `stock` int(10) UNSIGNED NOT NULL,
  `etat` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `actif` tinyint(4) NOT NULL DEFAULT '1',
  `cree_le` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `taille` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Taille unique'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `produits`
--

INSERT INTO `produits` (`id`, `categorie_id`, `creation_id`, `nom`, `description`, `prix_centimes`, `stock`, `etat`, `image`, `actif`, `cree_le`, `taille`) VALUES
(1, 1, NULL, 'Jean droit vintage', 'Denim bleu, coupe droite. Illustration de démonstration.', 1200, 20, 'Très bon état', 'jean.svg', 1, '2026-12-09 16:08:45', 'Taille unique'),
(2, 5, NULL, 'Sac camel', 'Sac de ville, format pratique. Illustration de démonstration.', 950, 2, 'Bon état', 'sac.svg', 1, '2026-12-09 16:08:45', 'Taille unique'),
(3, 2, NULL, 'Manteau sable', 'Manteau mi-long, couleur naturelle. Illustration de démonstration.', 2500, 2, 'Très bon état', 'manteau.svg', 1, '2026-12-09 16:08:45', 'Taille unique'),
(4, 4, NULL, 'Baskets écrues', 'Baskets de seconde main. Illustration de démonstration.', 1500, 2, 'Bon état', 'chaussures.svg', 1, '2026-12-09 16:08:45', 'Taille unique'),
(5, 1, NULL, 'T-shirt sauge', 'T-shirt en coton. Illustration de démonstration.', 500, 3, 'Très bon état', 'article.svg', 1, '2026-12-09 16:08:45', 'Taille unique'),
(6, 3, NULL, 'Jean enfant', 'Denim confortable. Illustration de démonstration.', 700, 2, 'Bon état', 'jean.svg', 1, '2026-12-09 16:08:45', 'Taille unique'),
(7, 6, NULL, 'Pochette textile', 'Pochette de rangement. Illustration de démonstration.', 400, 1, 'Bon état', 'sac.svg', 1, '2026-12-09 16:08:45', 'Taille unique'),
(8, 5, 1, 'Tote Bag Renaissance', 'Le Tote Bag Renaissance est né de chutes de coton récupérées auprès du réseau Revogue. Les tissus ont été soigneusement triés, nettoyés, découpés puis assemblés selon la technique du patchwork.\r\n\r\nCette création associe des nuances naturelles de beige et de vert sauge. Les coutures renforcées permettent une utilisation quotidienne.', 1200, 0, 'Création unique', NULL, 1, '2026-12-10 16:24:58', 'Taille unique');

-- --------------------------------------------------------

--
-- Structure de la table `promotions`
--

CREATE TABLE `promotions` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pourcentage` tinyint(3) UNSIGNED NOT NULL,
  `debut` date NOT NULL,
  `fin` date NOT NULL,
  `actif` tinyint(4) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `promotions`
--

INSERT INTO `promotions` (`id`, `code`, `pourcentage`, `debut`, `fin`, `actif`) VALUES
(1, 'REVOGUE10', 10, '2026-01-01', '2099-12-31', 1);

-- --------------------------------------------------------

--
-- Structure de la table `relais`
--

CREATE TABLE `relais` (
  `id` int(10) UNSIGNED NOT NULL,
  `nom` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `adresse` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `actif` tinyint(4) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `relais`
--

INSERT INTO `relais` (`id`, `nom`, `adresse`, `actif`) VALUES
(1, 'Relais Créteil (démo)', 'Créteil, 94000 — adresse fictive', 1),
(2, 'Relais Paris (démo)', 'Paris, 75013 — adresse fictive', 1);

-- --------------------------------------------------------

--
-- Structure de la table `roles`
--

CREATE TABLE `roles` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `nom` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `roles`
--

INSERT INTO `roles` (`id`, `nom`) VALUES
(3, 'Administrateur'),
(1, 'Client'),
(2, 'Designer'),
(4, 'Super-administrateur');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(10) UNSIGNED NOT NULL,
  `role_id` tinyint(3) UNSIGNED NOT NULL DEFAULT '1',
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mot_de_passe` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `actif` tinyint(4) NOT NULL DEFAULT '1',
  `cree_le` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `role_id`, `nom`, `email`, `mot_de_passe`, `actif`, `cree_le`) VALUES
(2, 2, 'Designer LOL', 'designer@revogue.test', '$2y$10$15NqHOHeDx32rUEvB4I0duicCYyZQ2i.roWXZVQBUsQO3e0HmKOCy', 1, '2026-12-09 16:10:16'),
(3, 2, 'Designer Camille', 'designer2@revogue.test', '$2y$10$dbrGhF1AbwGZGEGVO6fwD./aetq2SV63sPqAJnPuu5juYL1iaiPWC', 1, '2026-12-09 16:10:16'),
(4, 3, 'Admin Démo', 'admin@revogue.test', '$2y$10$xowIgpXiSMquzIaE56hdqOukBCSPrjTnuV2VnZ/yDZLyObAWVkfru', 1, '2026-12-09 16:10:17'),
(5, 4, 'Super-admin Démo', 'superadmin@revogue.test', '$2y$10$d38YCXf5rTkRv2hGljZqQeU6M0Y89RmPKCy/qmds4SyLEdyhsL1oa', 1, '2026-12-09 16:10:17'),
(6, 2, 'Designer32', 'designer32@revogue.test', '$2y$10$zUAcyecdacxFoShl9A4veuHXrOLuFV2caK7SbFUbkDx1Gq9hRQOOm', 1, '2026-12-10 15:54:07'),
(7, 1, 'ANIS Barbara', 'barbara.champigny@gmail.com', '$2y$10$7eQHYllKMg8a6jMNX4KdluH9ph9F4crAXPLDwSqrD/QkLSP75iuGq', 1, '2026-12-10 16:54:39'),
(8, 4, 'ANIS Barbara', 'admin@revogue.fr', '$2y$10$FgX.ItT.XAhIhZKUL4ZGaOqDRr7SKzaDQE1nAjDpDuNaQ1.ZBJaMu', 1, '2026-12-14 11:04:36');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nom` (`nom`);

--
-- Index pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reference` (`reference`),
  ADD KEY `commandes_ibfk_1` (`utilisateur_id`);

--
-- Index pour la table `creations`
--
ALTER TABLE `creations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `don_id` (`don_id`),
  ADD KEY `statut` (`statut`),
  ADD KEY `creations_ibfk_2` (`designer_id`);

--
-- Index pour la table `dons`
--
ALTER TABLE `dons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reference_retrait` (`reference_retrait`),
  ADD KEY `magasin_id` (`magasin_id`),
  ADD KEY `statut` (`statut`,`magasin_id`),
  ADD KEY `designer_id` (`designer_id`,`statut`),
  ADD KEY `dons_ibfk_1` (`client_id`);

--
-- Index pour la table `journal`
--
ALTER TABLE `journal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `journal_ibfk_1` (`utilisateur_id`);

--
-- Index pour la table `lignes_commande`
--
ALTER TABLE `lignes_commande`
  ADD PRIMARY KEY (`commande_id`,`produit_id`),
  ADD KEY `produit_id` (`produit_id`);

--
-- Index pour la table `lignes_panier`
--
ALTER TABLE `lignes_panier`
  ADD PRIMARY KEY (`utilisateur_id`,`produit_id`),
  ADD KEY `produit_id` (`produit_id`);

--
-- Index pour la table `magasins`
--
ALTER TABLE `magasins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nom` (`nom`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `messages_ibfk_1` (`utilisateur_id`);

--
-- Index pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_ibfk_1` (`utilisateur_id`),
  ADD KEY `idx_notifications_commande` (`commande_id`);

--
-- Index pour la table `paniers`
--
ALTER TABLE `paniers`
  ADD PRIMARY KEY (`utilisateur_id`);

--
-- Index pour la table `produits`
--
ALTER TABLE `produits`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `creation_id` (`creation_id`),
  ADD KEY `categorie_id` (`categorie_id`);

--
-- Index pour la table `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Index pour la table `relais`
--
ALTER TABLE `relais`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nom` (`nom`);

--
-- Index pour la table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nom` (`nom`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `commandes`
--
ALTER TABLE `commandes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `creations`
--
ALTER TABLE `creations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `dons`
--
ALTER TABLE `dons`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `journal`
--
ALTER TABLE `journal`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT pour la table `magasins`
--
ALTER TABLE `magasins`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT pour la table `produits`
--
ALTER TABLE `produits`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `promotions`
--
ALTER TABLE `promotions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `relais`
--
ALTER TABLE `relais`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD CONSTRAINT `commandes_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `creations`
--
ALTER TABLE `creations`
  ADD CONSTRAINT `creations_ibfk_1` FOREIGN KEY (`don_id`) REFERENCES `dons` (`id`),
  ADD CONSTRAINT `creations_ibfk_2` FOREIGN KEY (`designer_id`) REFERENCES `utilisateurs` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `dons`
--
ALTER TABLE `dons`
  ADD CONSTRAINT `dons_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `utilisateurs` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `dons_ibfk_2` FOREIGN KEY (`designer_id`) REFERENCES `utilisateurs` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `dons_ibfk_3` FOREIGN KEY (`magasin_id`) REFERENCES `magasins` (`id`);

--
-- Contraintes pour la table `journal`
--
ALTER TABLE `journal`
  ADD CONSTRAINT `journal_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `lignes_commande`
--
ALTER TABLE `lignes_commande`
  ADD CONSTRAINT `lignes_commande_ibfk_1` FOREIGN KEY (`commande_id`) REFERENCES `commandes` (`id`),
  ADD CONSTRAINT `lignes_commande_ibfk_2` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`);

--
-- Contraintes pour la table `lignes_panier`
--
ALTER TABLE `lignes_panier`
  ADD CONSTRAINT `lignes_panier_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `paniers` (`utilisateur_id`),
  ADD CONSTRAINT `lignes_panier_ibfk_2` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`);

--
-- Contraintes pour la table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`commande_id`) REFERENCES `commandes` (`id`);

--
-- Contraintes pour la table `paniers`
--
ALTER TABLE `paniers`
  ADD CONSTRAINT `paniers_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `produits`
--
ALTER TABLE `produits`
  ADD CONSTRAINT `produits_ibfk_1` FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `produits_ibfk_2` FOREIGN KEY (`creation_id`) REFERENCES `creations` (`id`);

--
-- Contraintes pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD CONSTRAINT `utilisateurs_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

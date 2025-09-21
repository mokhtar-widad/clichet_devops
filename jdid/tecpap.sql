-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 08 août 2024 à 11:35
-- Version du serveur : 10.4.28-MariaDB
-- Version de PHP : 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `tecpap`
--

-- --------------------------------------------------------

--
-- Structure de la table `article`
--

CREATE TABLE `article` (
  `codearticle` varchar(50) NOT NULL,
  `designation` varchar(50) NOT NULL,
  `type` varchar(50) NOT NULL,
  `format` varchar(50) NOT NULL,
  `version` varchar(50) NOT NULL,
  `code_pere` varchar(50) DEFAULT NULL,
  `observation` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `article`
--

INSERT INTO `article` (`codearticle`, `designation`, `type`, `format`, `version`, `code_pere`, `observation`) VALUES
('c11', 'n', 'cliche', 's', 'hh', '', '');

-- --------------------------------------------------------

--
-- Structure de la table `machine`
--

CREATE TABLE `machine` (
  `codemachine` varchar(50) NOT NULL,
  `designation` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `stj`
--

CREATE TABLE `stj` (
  `codearticle` varchar(50) NOT NULL,
  `tiers` varchar(50) NOT NULL,
  `typemvt` varchar(50) NOT NULL,
  `machine` varchar(50) NOT NULL,
  `prixmvt` decimal(10,2) NOT NULL,
  `nummvt` int(11) NOT NULL,
  `datemvt` date NOT NULL,
  `dimension` varchar(50) NOT NULL,
  `numbl` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `observation` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `stj`
--

INSERT INTO `stj` (`codearticle`, `tiers`, `typemvt`, `machine`, `prixmvt`, `nummvt`, `datemvt`, `dimension`, `numbl`, `quantite`, `observation`) VALUES
('c11', '', 'entree', '', 12.00, 1, '2024-08-07', '30*19', 999, 1, 'TECPAP');

-- --------------------------------------------------------

--
-- Structure de la table `stock`
--

CREATE TABLE `stock` (
  `codearticle` varchar(50) NOT NULL,
  `designation` varchar(50) NOT NULL,
  `format` varchar(50) NOT NULL,
  `version` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `non_conforme` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `stock`
--

INSERT INTO `stock` (`codearticle`, `designation`, `format`, `version`, `quantite`, `non_conforme`) VALUES
('c11', 'n', 's', 0, 1, '');

-- --------------------------------------------------------

--
-- Structure de la table `tiers`
--

CREATE TABLE `tiers` (
  `type` varchar(50) NOT NULL,
  `codetiers` varchar(50) NOT NULL,
  `raison_social` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `typemvp`
--

CREATE TABLE `typemvp` (
  `codemvt` int(50) NOT NULL,
  `designation` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `typemvp`
--

INSERT INTO `typemvp` (`codemvt`, `designation`) VALUES
(1, 'entree'),
(2, 'sortie'),
(3, 'non conforme');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `username`, `password`) VALUES
(2, 'admin', 'admin');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `article`
--
ALTER TABLE `article`
  ADD PRIMARY KEY (`codearticle`);

--
-- Index pour la table `machine`
--
ALTER TABLE `machine`
  ADD PRIMARY KEY (`codemachine`);

--
-- Index pour la table `stj`
--
ALTER TABLE `stj`
  ADD PRIMARY KEY (`nummvt`);

--
-- Index pour la table `stock`
--
ALTER TABLE `stock`
  ADD PRIMARY KEY (`codearticle`);

--
-- Index pour la table `tiers`
--
ALTER TABLE `tiers`
  ADD PRIMARY KEY (`codetiers`);

--
-- Index pour la table `typemvp`
--
ALTER TABLE `typemvp`
  ADD PRIMARY KEY (`codemvt`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `stj`
--
ALTER TABLE `stj`
  MODIFY `nummvt` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 20 mars 2026 à 16:55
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
-- Base de données : `ma_collection_jeux`
--

-- --------------------------------------------------------

--
-- Structure de la table `jeux`
--

CREATE TABLE `jeux` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `studio_id` int(11) NOT NULL,
  `annee_sortie` int(11) NOT NULL,
  `plateforme` varchar(100) NOT NULL,
  `genre` varchar(100) NOT NULL,
  `note` decimal(2,1) DEFAULT NULL CHECK (`note` >= 0 and `note` <= 5),
  `description` text DEFAULT NULL,
  `date_ajout` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `jeux`
--

INSERT INTO `jeux` (`id`, `titre`, `studio_id`, `annee_sortie`, `plateforme`, `genre`, `note`, `description`, `date_ajout`) VALUES
(1, 'Chrono Voyage', 1, 2015, 'PC', 'RPG', 4.5, 'Une aventure temporelle épique aux graphismes rétro.', '2026-03-20 14:19:09'),
(2, 'Cyber Blade', 2, 2020, 'PS5', 'Action / Hack \'n\' Slash', 2.4, 'Des combats de katanas intenses dans un Tokyo cyberpunk.', '2026-03-20 14:19:09'),
(3, 'Frostbite Survival', 3, 2010, 'Xbox 360, PC', 'Survie', 4.2, 'Gestion de ressources au cœur d\'un hiver nucléaire impitoyable.', '2026-03-20 14:19:09'),
(4, 'Aurora\'s Light', 3, 2023, 'Xbox Series, PS5, PC', 'Aventure narrative', 4.9, 'Exploration de paysages oniriques avec une bande-son envoûtante.', '2026-03-20 14:19:09'),
(5, 'Void Drifters', 4, 2022, 'Nintendo Switch', 'Course', 3.8, 'Compétitions de vaisseaux anti-gravité multijoueur.', '2026-03-20 14:19:09'),
(6, 'Lumière Perdue', 1, 2019, 'PC, Switch', 'Puzzle', 4.1, 'Résolution d\'énigmes basées sur la réfraction de la lumière.', '2026-03-20 14:19:09');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `jeux`
--
ALTER TABLE `jeux`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_jeux_studios` (`studio_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `jeux`
--
ALTER TABLE `jeux`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `jeux`
--
ALTER TABLE `jeux`
  ADD CONSTRAINT `fk_jeux_studios` FOREIGN KEY (`studio_id`) REFERENCES `studios` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

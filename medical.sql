-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mar. 03 mars 2026 à 18:56
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `medical`
--

-- --------------------------------------------------------

--
-- Structure de la table `docteur`
--

DROP TABLE IF EXISTS `docteur`;
CREATE TABLE IF NOT EXISTS `docteur` (
  `id_docteur` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `specialite` varchar(100) NOT NULL,
  PRIMARY KEY (`id_docteur`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf32;

--
-- Déchargement des données de la table `docteur`
--

INSERT INTO `docteur` (`id_docteur`, `nom`, `prenom`, `specialite`) VALUES
(1, 'HOUNDJO', 'Aimé', 'Cardiologue'),
(2, 'ADANKON', 'Marcel', 'Pédiatre'),
(3, 'YEYE', 'Carine', 'Gynécologue');

-- --------------------------------------------------------

--
-- Structure de la table `medicament`
--

DROP TABLE IF EXISTS `medicament`;
CREATE TABLE IF NOT EXISTS `medicament` (
  `id_medicament` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(150) NOT NULL,
  `forme` varchar(100) NOT NULL,
  PRIMARY KEY (`id_medicament`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf32;

--
-- Déchargement des données de la table `medicament`
--

INSERT INTO `medicament` (`id_medicament`, `nom`, `forme`) VALUES
(1, 'Aspirine', 'Comprimé'),
(2, 'Sirop pour la toux', 'Sirop'),
(3, 'Amoxicilline', 'Gélule');

-- --------------------------------------------------------

--
-- Structure de la table `patient`
--

DROP TABLE IF EXISTS `patient`;
CREATE TABLE IF NOT EXISTS `patient` (
  `id_patient` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `ville` varchar(150) NOT NULL,
  PRIMARY KEY (`id_patient`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf32;

--
-- Déchargement des données de la table `patient`
--

INSERT INTO `patient` (`id_patient`, `nom`, `prenom`, `ville`) VALUES
(1, 'HOUINSOU', 'Rodrigue', 'Abomey-Calavi, Bénin'),
(2, 'KPATCHA', 'Nadine', 'Lokossa, Bénin'),
(3, 'AZON', 'Franck', 'Djougou, Bénin');

-- --------------------------------------------------------

--
-- Structure de la table `prescription`
--

DROP TABLE IF EXISTS `prescription`;
CREATE TABLE IF NOT EXISTS `prescription` (
  `id_prescription` int NOT NULL AUTO_INCREMENT,
  `posologie` varchar(255) NOT NULL,
  `id_visite` int NOT NULL,
  `id_medicament` int NOT NULL,
  PRIMARY KEY (`id_prescription`),
  KEY `fk_presc_visite` (`id_visite`),
  KEY `fk_presc_medic` (`id_medicament`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf32;

--
-- Déchargement des données de la table `prescription`
--

INSERT INTO `prescription` (`id_prescription`, `posologie`, `id_visite`, `id_medicament`) VALUES
(1, 'fgcgghgh', 1, 1);

-- --------------------------------------------------------

--
-- Structure de la table `visite`
--

DROP TABLE IF EXISTS `visite`;
CREATE TABLE IF NOT EXISTS `visite` (
  `id_visite` int NOT NULL AUTO_INCREMENT,
  `date_visite` date NOT NULL,
  `symptomes` text NOT NULL,
  `id_docteur` int NOT NULL,
  `id_patient` int NOT NULL,
  PRIMARY KEY (`id_visite`),
  KEY `fk_visite_docteur` (`id_docteur`),
  KEY `fk_visite_patient` (`id_patient`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf32;

--
-- Déchargement des données de la table `visite`
--

INSERT INTO `visite` (`id_visite`, `date_visite`, `symptomes`, `id_docteur`, `id_patient`) VALUES
(1, '2026-03-03', 'fggcghv', 1, 3);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `prescription`
--
ALTER TABLE `prescription`
  ADD CONSTRAINT `fk_presc_medic` FOREIGN KEY (`id_medicament`) REFERENCES `medicament` (`id_medicament`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_presc_visite` FOREIGN KEY (`id_visite`) REFERENCES `visite` (`id_visite`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `visite`
--
ALTER TABLE `visite`
  ADD CONSTRAINT `fk_visite_docteur` FOREIGN KEY (`id_docteur`) REFERENCES `docteur` (`id_docteur`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_visite_patient` FOREIGN KEY (`id_patient`) REFERENCES `patient` (`id_patient`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

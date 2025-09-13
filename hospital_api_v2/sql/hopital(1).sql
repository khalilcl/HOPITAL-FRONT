-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:3306
-- Généré le : sam. 13 sep. 2025 à 18:01
-- Version du serveur : 5.7.39
-- Version de PHP : 8.2.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `hopital`
--

-- --------------------------------------------------------

--
-- Structure de la table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `jour` varchar(30) NOT NULL,
  `appointment_datetime` datetime DEFAULT NULL,
  `reason` text,
  `status` enum('nouveau','valide','annule') DEFAULT 'nouveau',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `doctor_id`, `jour`, `appointment_datetime`, `reason`, `status`, `created_at`) VALUES
(1, 7, 3, '2025-09-16 03:00', NULL, NULL, 'nouveau', '2025-09-13 16:18:07');

-- --------------------------------------------------------

--
-- Structure de la table `schedules`
--

CREATE TABLE `schedules` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `weekday` tinyint(4) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `specialite` varchar(100) DEFAULT NULL,
  `role` enum('patient','doctor','admin') NOT NULL DEFAULT 'patient',
  `api_token` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `prenom`, `nom`, `phone`, `specialite`, `role`, `api_token`, `created_at`) VALUES
(1, 'patient@test.com', '$2y$10$IWXo9dl7CYCQBRTPVJ410.uao4Z.UhX1fHcOLkIBW5imjNIoFHwxu', 'secret', 'secret', '777777777', NULL, 'patient', '4bbd8b7e3990a260de0717a1a28f3d95c2438e7dc6dfd0d686414a300f4a4dc0', '2025-09-07 13:20:55'),
(2, 'admin@test.com', '$2y$10$eTsmuasgY1u2tAtCTsQFeuy5mG.1MQyWkHDHJcILNPZ/ApT.tuw0a', 'Abdou', 'Fall', '777777777', NULL, 'admin', '3f7f2d9eb49322160403a53a7947a6e99f41b3a96c664731554233e67a21a551', '2025-09-07 17:55:49'),
(3, 'faye@test.com', '$2y$10$OtBs7eZaJLdaXD7PcmXGHONiMmnGDFdd5Uj6317bfzBpP2n06TG32', 'TONTON', 'FAYE', '778888888', 'DENTIST', 'doctor', 'ee5e08071eef3d0d1bf194de1c2a5c4dbfd5e155cc089c12c705dabec22b6966', '2025-09-07 18:43:48'),
(4, 'faye2@test.com', '$2y$10$PHbvds9yTgXJv4EV7JwSsO4PzbzedKdgSoO1v.z9Y.a3Majec8qru', 'TONTON2', 'FAYE2', '778888888', 'DENTIST', 'doctor', 'c1aca53ea967beebd4281accafef894c3e71d92411404b99048e3ac838c15ce0', '2025-09-07 19:51:48'),
(5, 'faye3@test.com', '$2y$10$WLFw5DQZVmeAoiSjVXXjzObmi3TOeXiRSR1RcncHUNBZ6hbdWRBrS', 'TONTON2', 'FAYE2', '778888888', 'DENTIST', 'doctor', 'f118af783d04aa9fed45cb2e862c8008c090a75517def19ffe128da763ba42bf', '2025-09-07 19:54:33'),
(6, 'afall656@gmail.com', '$2y$10$xyzLa.jNAcexW3Q.MPCmJ.chHAtcryz2hYoKoNcEp1A7WxKDe2suW', 'ABDOU', 'DIOP', '', NULL, 'patient', '4371fafa3d0e736cec51192e1e8b73bcae9c1e48cfd72ce784f7931935df4fb5', '2025-09-07 23:29:47'),
(7, 'patient2@test.com', '$2y$10$CaE7uQLYElbddfRyuOng.OnycIlCkkT.jMcpWkvXZnRofDa/xReAC', 'ABY', 'FALL', '999990099', NULL, 'patient', 'b184949d4774ce05dc4c76de88e8e4aa314b08a8642ec5f3834b5e9a26bdf3cd', '2025-09-07 23:34:42'),
(8, 'afall656@gmail.comm', '$2y$10$EXXj0nP/bd73uuCB2hRjh.ciFkssuP0ehxJ5ojPDRKa/MqlCSVORG', 'TONTON2', 'FAYE3', '778888888', NULL, 'admin', 'e86582443ec6ae2c0a444ae189b164a658ef279211123cbc85c1365f987bb734', '2025-09-08 00:58:02');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Index pour la table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

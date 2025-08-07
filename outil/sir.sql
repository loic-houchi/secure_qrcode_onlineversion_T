-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 18 avr. 2025 à 18:12
-- Version du serveur : 10.4.27-MariaDB
-- Version de PHP : 8.1.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `sir`
--

-- --------------------------------------------------------

--
-- Structure de la table `autre`
--

CREATE TABLE `autre` (
  `iddocument` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `carte_etudiant`
--

CREATE TABLE `carte_etudiant` (
  `idcarte` int(11) NOT NULL,
  `iddocument` int(11) NOT NULL,
  `date_expiration` date DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `certificat_scolarite`
--

CREATE TABLE `certificat_scolarite` (
  `id_certificat` int(11) NOT NULL,
  `iddocument` int(11) NOT NULL,
  `anne_scolaire` date DEFAULT NULL,
  `etablissement` varchar(32) DEFAULT NULL,
  `date_emission` date DEFAULT NULL,
  `statut` varchar(32) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `departement`
--

CREATE TABLE `departement` (
  `iddepartement` int(11) NOT NULL,
  `nom_departement` varchar(32) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `departement`
--

INSERT INTO `departement` (`iddepartement`, `nom_departement`) VALUES
(1, 'Genie informatique'),
(2, 'Genie culinaire'),
(3, 'Genie mécanique'),
(4, 'Travaux_publique');

-- --------------------------------------------------------

--
-- Structure de la table `diplome`
--

CREATE TABLE `diplome` (
  `id_diplome` int(11) NOT NULL,
  `iddocument` int(11) NOT NULL,
  `numero_diplome` int(11) DEFAULT NULL,
  `intitule` varchar(32) DEFAULT NULL,
  `date_obtention` date DEFAULT NULL,
  `etablissement` varchar(32) DEFAULT NULL,
  `mention` varchar(32) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `document`
--

CREATE TABLE `document` (
  `iddocument` int(11) NOT NULL,
  `idqrcode` int(11) NOT NULL,
  `idetudiant` int(11) NOT NULL,
  `iduser` int(11) NOT NULL,
  `id_historique` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `etudiant`
--

CREATE TABLE `etudiant` (
  `idetudiant` int(11) NOT NULL,
  `iddepartement` mediumint(9) NOT NULL,
  `matricule` varchar(32) NOT NULL,
  `nom` varchar(32) DEFAULT NULL,
  `prenom` varchar(32) DEFAULT NULL,
  `id_specialite` int(11) DEFAULT NULL,
  `date_naissance` date DEFAULT NULL,
  `sexe` char(12) DEFAULT NULL,
  `lieu_naissance` varchar(50) DEFAULT NULL,
  `image` longblob DEFAULT NULL,
  `iduser` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `etudiant`
--

INSERT INTO `etudiant` (`idetudiant`, `iddepartement`, `matricule`, `nom`, `prenom`, `id_specialite`, `date_naissance`, `sexe`, `lieu_naissance`, `image`, `iduser`) VALUES
(14, 1, 'CM-UDS-24IUT6741', 'lado', 'dilan', 1, '2025-04-11', 'Masculin', 'bafoussam', 0x2e2e2f75706c6f6164732f703471372e706e67, 0),
(15, 1, 'CM-UDS-24IUT3238', 'houchi', 'houchi', 1, '2025-04-24', 'Masculin', 'bda', 0x2e2e2f75706c6f6164732f706172746965635f73776966312e706e67, 0),
(16, 1, 'CM-UDS-24IUT6427', 'houchi', 'houchi', 2, '2025-04-15', 'Feminin', 'bda', 0x2e2e2f75706c6f6164732f703471352d737769302e706e67, 0),
(17, 1, 'CM-UDS-24IUT7800', 'ewfwef', 'wefwef', 1, '2025-05-03', 'Masculin', 'wefrwef', 0x2e2e2f75706c6f6164732f703571362e706e67, 0),
(19, 1, 'CM-UDS-24IUT4341', 'papa', 'papa', 1, '2025-04-23', 'Masculin', 'bafoussam', 0x2e2e2f75706c6f6164732f703471352d7377312e706e67, 15);

-- --------------------------------------------------------

--
-- Structure de la table `historique`
--

CREATE TABLE `historique` (
  `id_historique` int(11) NOT NULL,
  `action` varchar(32) DEFAULT NULL,
  `heure` varchar(32) DEFAULT NULL,
  `date` varchar(32) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `qrcode`
--

CREATE TABLE `qrcode` (
  `idqrcode` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `releve`
--

CREATE TABLE `releve` (
  `id_releve` varchar(32) NOT NULL,
  `iddocument` int(11) NOT NULL,
  `matiere` varchar(32) DEFAULT NULL,
  `note` float(5,2) DEFAULT NULL,
  `moyen` float(5,2) DEFAULT NULL,
  `date_publication` date DEFAULT NULL,
  `moyenne_generale` float(5,2) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `specialite`
--

CREATE TABLE `specialite` (
  `id_specialite` int(11) NOT NULL,
  `nom_specialite` varchar(50) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `specialite`
--

INSERT INTO `specialite` (`id_specialite`, `nom_specialite`) VALUES
(1, 'CDRI'),
(2, 'MECA');

-- --------------------------------------------------------

--
-- Structure de la table `support_cours`
--

CREATE TABLE `support_cours` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `nom_fichier` varchar(255) NOT NULL,
  `chemin_fichier` varchar(255) NOT NULL,
  `date_upload` timestamp NULL DEFAULT current_timestamp(),
  `iduser` int(11) NOT NULL,
  `acces` tinyint(1) DEFAULT 1
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `support_cours`
--

INSERT INTO `support_cours` (`id`, `titre`, `description`, `nom_fichier`, `chemin_fichier`, `date_upload`, `iduser`, `acces`) VALUES
(6, 'francais', 'pmq50', 'talla.pdf', 'uploads/supports/talla.pdf', '2025-04-11 18:17:13', 2, 0),
(10, 'maths', 'analyse fonctionnel', 'Ok_rapport web.pdf', 'uploads/supports/Ok_rapport web.pdf', '2025-04-17 14:38:29', 1, 0);

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `iduser` int(11) NOT NULL,
  `username` varchar(32) DEFAULT NULL,
  `password` varchar(32) DEFAULT NULL,
  `role` varchar(32) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`iduser`, `username`, `password`, `role`) VALUES
(1, 'admin', 'admin6', 'Admin'),
(2, 'mares', 'mares', 'Personnel'),
(15, 'papa', 'papa', 'Etudiant');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `autre`
--
ALTER TABLE `autre`
  ADD PRIMARY KEY (`iddocument`);

--
-- Index pour la table `carte_etudiant`
--
ALTER TABLE `carte_etudiant`
  ADD PRIMARY KEY (`idcarte`),
  ADD KEY `fk_carte_etudiant_document` (`iddocument`);

--
-- Index pour la table `certificat_scolarite`
--
ALTER TABLE `certificat_scolarite`
  ADD PRIMARY KEY (`id_certificat`),
  ADD KEY `fk_certificat_scolarite_document` (`iddocument`);

--
-- Index pour la table `departement`
--
ALTER TABLE `departement`
  ADD PRIMARY KEY (`iddepartement`);

--
-- Index pour la table `diplome`
--
ALTER TABLE `diplome`
  ADD PRIMARY KEY (`id_diplome`),
  ADD KEY `fk_diplome_document` (`iddocument`);

--
-- Index pour la table `document`
--
ALTER TABLE `document`
  ADD PRIMARY KEY (`iddocument`),
  ADD KEY `fk_document_qrcode` (`idqrcode`),
  ADD KEY `fk_document_etudiant` (`idetudiant`),
  ADD KEY `fk_document_user` (`iduser`),
  ADD KEY `fk_document_historique` (`id_historique`);

--
-- Index pour la table `etudiant`
--
ALTER TABLE `etudiant`
  ADD PRIMARY KEY (`idetudiant`),
  ADD KEY `fk_etudiant_departement` (`iddepartement`),
  ADD KEY `fk_idspecialite` (`id_specialite`),
  ADD KEY `iduser` (`iduser`);

--
-- Index pour la table `historique`
--
ALTER TABLE `historique`
  ADD PRIMARY KEY (`id_historique`);

--
-- Index pour la table `qrcode`
--
ALTER TABLE `qrcode`
  ADD PRIMARY KEY (`idqrcode`);

--
-- Index pour la table `releve`
--
ALTER TABLE `releve`
  ADD PRIMARY KEY (`id_releve`),
  ADD KEY `fk_releve_document` (`iddocument`);

--
-- Index pour la table `specialite`
--
ALTER TABLE `specialite`
  ADD PRIMARY KEY (`id_specialite`);

--
-- Index pour la table `support_cours`
--
ALTER TABLE `support_cours`
  ADD PRIMARY KEY (`id`),
  ADD KEY `iduser` (`iduser`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`iduser`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `autre`
--
ALTER TABLE `autre`
  MODIFY `iddocument` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `carte_etudiant`
--
ALTER TABLE `carte_etudiant`
  MODIFY `idcarte` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `certificat_scolarite`
--
ALTER TABLE `certificat_scolarite`
  MODIFY `id_certificat` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `departement`
--
ALTER TABLE `departement`
  MODIFY `iddepartement` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `diplome`
--
ALTER TABLE `diplome`
  MODIFY `id_diplome` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `document`
--
ALTER TABLE `document`
  MODIFY `iddocument` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `etudiant`
--
ALTER TABLE `etudiant`
  MODIFY `idetudiant` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT pour la table `historique`
--
ALTER TABLE `historique`
  MODIFY `id_historique` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `qrcode`
--
ALTER TABLE `qrcode`
  MODIFY `idqrcode` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `specialite`
--
ALTER TABLE `specialite`
  MODIFY `id_specialite` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `support_cours`
--
ALTER TABLE `support_cours`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `iduser` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

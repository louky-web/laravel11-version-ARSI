-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3308
-- Generation Time: Aug 28, 2026 at 10:10 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `attendance_iit`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendances`
--

CREATE TABLE `attendances` (
  `id` bigint UNSIGNED NOT NULL,
  `student_id` bigint UNSIGNED NOT NULL,
  `session_id` bigint UNSIGNED NOT NULL,
  `status` enum('present','late','absent','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'present',
  `arrival_time` time DEFAULT NULL,
  `points_earned` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendances`
--

INSERT INTO `attendances` (`id`, `student_id`, `session_id`, `status`, `arrival_time`, `points_earned`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'present', '09:05:00', 10, '2026-07-31 20:05:00', NULL),
(2, 1, 2, 'late', '14:10:00', 5, '2026-08-02 01:10:00', NULL),
(3, 1, 3, 'absent', NULL, 0, '2026-08-02 21:00:00', NULL),
(4, 1, 14, 'absent', NULL, -1, '2026-08-12 03:23:19', '2026-08-12 03:23:19'),
(5, 2, 14, 'absent', NULL, -1, '2026-08-12 03:23:19', '2026-08-12 03:23:19'),
(6, 3, 14, 'absent', NULL, -1, '2026-08-12 03:23:19', '2026-08-12 03:23:19'),
(7, 4, 14, 'absent', NULL, -1, '2026-08-12 03:23:19', '2026-08-12 03:23:19'),
(8, 5, 14, 'absent', NULL, -1, '2026-08-12 03:23:19', '2026-08-12 03:23:19'),
(9, 6, 14, 'absent', NULL, -1, '2026-08-12 03:23:19', '2026-08-12 03:23:19');

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `min_score` int NOT NULL DEFAULT '0',
  `type` enum('interne','externe') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'interne',
  `category` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `level` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duration` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `skills` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `utility` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `career_benefits` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `external_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `certificates`
--

INSERT INTO `certificates` (`id`, `name`, `description`, `min_score`, `type`, `category`, `provider`, `level`, `duration`, `color`, `skills`, `utility`, `career_benefits`, `external_url`, `icon`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Zend Certified PHP Engineer (ZCE)', 'Certification officielle attestant d\'une maîtrise solide du langage PHP : syntaxe avancée, programmation orientée objet, sécurité, gestion des bases de données et bonnes pratiques — le socle sur lequel repose Laravel.', 50, 'externe', 'Développement Web', 'Zend by Perforce', 'Professionnel', '2 à 4 mois de préparation', '#8892BF', 'PHP orienté objet,Sécurité des applications web,Gestion de bases de données,Bonnes pratiques de développement,Débogage et tests', 'Cette certification valide une maîtrise professionnelle du langage PHP, le langage sur lequel repose Laravel. Elle prouve que vous comprenez les fondations du framework, pas seulement son utilisation en surface.', 'Reconnue par les recruteurs dans l\'écosystème PHP, cette certification renforce votre crédibilité pour des postes de développeur PHP/Laravel junior à confirmé, et démontre une maîtrise du langage qui dépasse un simple framework.', 'https://www.zend.com/certification', 'fa-code', 1, NULL, '2026-08-05 01:39:58'),
(2, 'Oracle Database SQL Certified Associate', 'Certification officielle Oracle validant une maîtrise complète du langage SQL : requêtes complexes, jointures, sous-requêtes, fonctions, gestion des transactions et conception de schémas relationnels.', 100, 'externe', 'Bases de données', 'Oracle', 'Associate', '2 à 3 mois de préparation', '#F80000', 'Requêtes SQL avancées,Jointures et sous-requêtes,Conception de schémas relationnels,Gestion des transactions,Optimisation de requêtes', 'Cette certification atteste d\'une maîtrise rigoureuse et normée du SQL, reconnue indépendamment du système de gestion de base de données utilisé (MySQL, PostgreSQL, Oracle...).', 'Le SQL reste une compétence incontournable dans quasiment tous les métiers techniques. Cette certification Oracle, très reconnue, valorise votre profil pour des postes de développeur backend, data analyst ou administrateur de bases de données.', 'https://education.oracle.com/oracle-database-sql-certified-associate/pexam_1Z0-071', 'fa-database', 1, NULL, '2026-08-05 01:39:58'),
(3, 'Meta Full-Stack Developer Certificate', 'Certification professionnelle délivrée par Meta, couvrant l\'ensemble du développement web moderne : frontend (React), backend (API, bases de données), contrôle de version et principes UX/UI.', 200, 'externe', 'Développement Fullstack', 'Meta (via Coursera)', 'Professionnel', '5 à 7 mois de préparation', '#0866FF', 'React.js,Développement backend et API,Bases de données relationnelles,Git et contrôle de version,Principes UX/UI', 'Cette certification valide une compétence complète, du frontend au backend, avec des technologies modernes largement utilisées en entreprise, et une méthodologie de développement professionnelle.', 'Délivrée par Meta, cette certification bénéficie d\'une forte reconnaissance internationale. Elle constitue un excellent argument pour décrocher un stage ou un premier poste de développeur fullstack, en France comme à l\'international.', 'https://www.coursera.org/professional-certificates/meta-full-stack-developer', 'fa-layer-group', 1, NULL, '2026-08-05 01:39:58'),
(4, 'DELF B2', 'Diplôme d\'Études en Langue Française reconnu internationalement, attestant d\'une maîtrise avancée du français permettant de suivre des études supérieures ou de travailler en environnement francophone.', 150, 'externe', 'Langue', 'France Éducation International', 'B2 - Avancé', '3 à 6 mois de préparation', '#0EA5E9', 'Compréhension orale avancée,Expression écrite argumentée,Production orale structurée,Compréhension de textes complexes,Argumentation et débat', 'Le DELF B2 atteste d\'un niveau de français avancé : vous êtes capable de comprendre des textes complexes, d\'argumenter clairement sur des sujets variés et de vous exprimer avec aisance à l\'oral comme à l\'écrit, y compris dans un contexte académique ou professionnel exigeant.', 'Diplôme reconnu à vie par les ministères de l\'Éducation dans le monde entier, le DELF B2 est souvent exigé pour intégrer une université francophone (France, Belgique, Canada, Suisse) ou pour candidater à des postes dans des entreprises francophones. C\'est aussi un atout majeur pour les métiers de la relation client, du support international ou de la coopération.', 'https://www.france-education-international.fr/diplome/delf-tout-public', 'fa-language', 1, '2026-08-04 20:27:38', '2026-08-04 20:27:38'),
(5, 'CCNA', 'Cisco Certified Network Associate — certification professionnelle de référence dans le domaine des réseaux informatiques, couvrant les fondamentaux du réseau, la sécurité, l\'automatisation et la programmabilité.', 250, 'externe', 'Réseaux & Infrastructure', 'Cisco Systems', 'Associate', '4 à 6 mois de préparation', '#1E3A8A', 'Fondamentaux réseau (LAN/WAN),Configuration de routeurs et switchs,Sécurité réseau,IP Services,Automatisation et programmabilité', 'La certification CCNA valide une compréhension solide des réseaux informatiques : configuration de routeurs et switchs, adressage IP, sécurité réseau de base et principes d\'automatisation. C\'est la porte d\'entrée reconnue vers les métiers du réseau.', 'Le CCNA est l\'une des certifications les plus reconnues au monde dans le domaine des réseaux, exigée ou fortement valorisée pour des postes de technicien réseau, administrateur systèmes et réseaux, ou support IT. Elle constitue également un tremplin vers des certifications Cisco plus avancées (CCNP) et ouvre des opportunités dans les grandes entreprises télécoms et infrastructures IT.', 'https://www.cisco.com/site/us/en/learn/training-certifications/certifications/enterprise/ccna/index.html', 'fa-network-wired', 1, '2026-08-04 20:27:38', '2026-08-04 20:27:38'),
(6, 'TensorFlow Developer Certificate', 'Certification délivrée par Google attestant de votre capacité à concevoir, entraîner et déployer des modèles de deep learning avec TensorFlow, sur des problématiques de vision par ordinateur, traitement du langage naturel et séries temporelles.', 180, 'externe', 'Intelligence Artificielle', 'Google', 'Professionnel', '3 à 5 mois de préparation', '#F97316', 'Réseaux de neurones,Vision par ordinateur,Traitement du langage naturel,Optimisation de modèles,Déploiement de modèles ML', 'Cette certification valide des compétences pratiques en machine learning et deep learning, au-delà de la théorie : vous savez concrètement construire et entraîner des modèles fonctionnels avec l\'un des frameworks IA les plus utilisés au monde.', 'L\'intelligence artificielle est l\'un des domaines les plus porteurs actuellement. Cette certification Google est reconnue par les entreprises tech et constitue un excellent point d\'entrée vers des postes de Machine Learning Engineer, Data Scientist junior ou Développeur IA.', 'https://www.tensorflow.org/certificate', 'fa-brain', 1, '2026-08-05 01:31:06', '2026-08-05 01:31:06'),
(7, 'CompTIA Security+', 'Certification internationale de référence pour les fondamentaux de la cybersécurité : gestion des risques, cryptographie, sécurité réseau, gestion des identités et réponse aux incidents.', 200, 'externe', 'Cybersécurité', 'CompTIA', 'Fondamental', '3 à 4 mois de préparation', '#DC2626', 'Gestion des risques,Cryptographie,Sécurité réseau,Gestion des identités et accès,Réponse aux incidents', 'Security+ atteste d\'une compréhension solide des principes fondamentaux de la cybersécurité et de votre capacité à identifier, évaluer et répondre aux menaces informatiques courantes en entreprise.', 'Reconnue dans le monde entier et souvent exigée dans les offres d\'emploi en cybersécurité, cette certification ouvre les portes de postes comme analyste sécurité junior, technicien SOC, ou administrateur systèmes orienté sécurité. C\'est aussi un prérequis fréquent avant des certifications plus avancées.', 'https://www.comptia.org/certifications/security', 'fa-shield-halved', 1, '2026-08-05 01:31:06', '2026-08-05 01:31:06'),
(8, 'Certified Ethical Hacker (CEH)', 'Certification internationalement reconnue formant aux techniques utilisées par les hackers, dans un cadre légal et éthique, afin de mieux évaluer et renforcer la sécurité des systèmes d\'information.', 300, 'externe', 'Cybersécurité', 'EC-Council', 'Avancé', '5 à 8 mois de préparation', '#7C3AED', 'Tests d\'intrusion,Analyse de vulnérabilités,Ingénierie sociale,Sécurité des applications web,Cryptographie appliquée', 'Le CEH forme à penser comme un attaquant pour mieux défendre : reconnaissance, scan de vulnérabilités, exploitation contrôlée et rédaction de rapports d\'audit de sécurité selon une méthodologie professionnelle reconnue.', 'Certification prestigieuse et très recherchée dans le secteur de la cybersécurité offensive. Elle ouvre la voie à des postes de pentester, auditeur en sécurité informatique ou consultant cybersécurité, avec une forte valorisation salariale à l\'international.', 'https://www.eccouncil.org/train-certify/certified-ethical-hacker-ceh/', 'fa-user-secret', 1, '2026-08-05 01:31:06', '2026-08-05 01:31:06'),
(9, 'CompTIA Network+', 'Certification couvrant les fondamentaux des réseaux informatiques : architectures réseau, protocoles, dépannage, sécurité de base et technologies cloud, indépendamment du matériel constructeur.', 150, 'externe', 'Réseaux & Infrastructure', 'CompTIA', 'Fondamental', '2 à 4 mois de préparation', '#0284C7', 'Architecture réseau,Protocoles TCP/IP,Dépannage réseau,Sécurité réseau de base,Technologies cloud', 'Contrairement au CCNA centré sur les équipements Cisco, Network+ valide une compréhension généraliste des réseaux, indépendante du constructeur — un socle solide avant de se spécialiser.', 'Certification idéale pour démarrer une carrière dans l\'IT et les réseaux. Elle est reconnue par de nombreux employeurs comme prérequis pour des postes de technicien support réseau ou technicien informatique, et complète parfaitement une certification CCNA.', 'https://www.comptia.org/certifications/network', 'fa-diagram-project', 1, '2026-08-05 01:31:06', '2026-08-05 01:31:06');

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `department` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `level` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `campus` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'ons, mharza',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `name`, `department`, `level`, `campus`, `created_at`, `updated_at`) VALUES
(1, 'L3 - Informatique', 'STIC', 'Licence 3', 'ons', NULL, NULL),
(2, 'L1 - Informatique', 'STIC', 'Licence 1', 'ons', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(3, 'L2 - Informatique', 'STIC', 'Licence 2', 'ons', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(4, 'M1 - Informatique', 'STIC', 'Master 1', 'mharza', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(5, 'M2 - Informatique', 'STIC', 'Master 2', 'mharza', '2026-08-11 11:22:49', '2026-08-11 11:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `professors`
--

CREATE TABLE `professors` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `first_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `specialty` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `department` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `professors`
--

INSERT INTO `professors` (`id`, `user_id`, `first_name`, `last_name`, `specialty`, `department`, `created_at`, `updated_at`) VALUES
(1, 2, 'Dr.', 'frikha', 'Informatique', 'STIC', NULL, NULL),
(2, 8, 'Sonia', 'Mejri', 'Réseaux & Sécurité', 'Informatique', '2026-08-08 12:35:27', '2026-08-08 12:35:27'),
(3, 9, 'Walid', 'Chaabane', 'Intelligence Artificielle', 'Informatique', '2026-08-08 12:35:27', '2026-08-08 12:35:27');

-- --------------------------------------------------------

--
-- Table structure for table `professor_subjects`
--

CREATE TABLE `professor_subjects` (
  `professor_id` bigint UNSIGNED NOT NULL,
  `subject_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `professor_subjects`
--

INSERT INTO `professor_subjects` (`professor_id`, `subject_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(1, 10);

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `campus` enum('ons','mharza') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `capacity` int DEFAULT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `name`, `campus`, `capacity`, `type`, `created_at`, `updated_at`) VALUES
(1, 'A-01', 'ons', 30, 'salle', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(2, 'A-02', 'ons', 30, 'salle', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(3, 'A-03', 'ons', 30, 'salle', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(4, 'B-01', 'ons', 25, 'salle', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(5, 'B-02', 'ons', 25, 'salle', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(6, 'Salle 102', 'ons', 40, 'salle', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(7, 'Amphi A', 'ons', 150, 'amphithéâtre', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(8, 'Laboratoire 1', 'ons', 20, 'laboratoire', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(9, 'Laboratoire 2', 'ons', 20, 'laboratoire', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(10, 'Salle Labo B', 'mharza', 20, 'laboratoire', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(11, 'C-01', 'mharza', 30, 'salle', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(12, 'C-02', 'mharza', 30, 'salle', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(13, 'Amphi B', 'mharza', 120, 'amphithéâtre', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(14, 'Laboratoire Réseaux', 'mharza', 18, 'laboratoire', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(15, 'Salle Informatique 1', 'mharza', 22, 'laboratoire', '2026-08-11 11:22:49', '2026-08-11 11:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` bigint UNSIGNED NOT NULL,
  `class_id` bigint UNSIGNED NOT NULL,
  `subject_id` bigint UNSIGNED NOT NULL,
  `professor_id` bigint UNSIGNED DEFAULT NULL,
  `room` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `campus` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date` date DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `duration` int DEFAULT NULL COMMENT 'Durée en minutes',
  `status` enum('pending','active','completed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `cancellation_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `class_id`, `subject_id`, `professor_id`, `room`, `campus`, `date`, `start_time`, `end_time`, `duration`, `status`, `cancellation_reason`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'Amphi A', 'ons', '2026-08-01', '09:00:00', '11:00:00', 120, 'completed', NULL, NULL, NULL),
(2, 1, 2, 1, 'Salle 102', 'ons', '2026-08-02', '14:00:00', '16:00:00', 120, 'completed', NULL, NULL, NULL),
(3, 1, 1, 1, 'Labo B', 'mharza', '2026-08-03', '10:00:00', '12:00:00', 120, 'completed', NULL, NULL, '2026-08-10 10:22:56'),
(4, 1, 2, 1, 'B-01', 'ons', '2026-08-10', '08:48:00', '10:48:00', 120, 'pending', NULL, '2026-08-10 06:49:00', '2026-08-10 06:49:00'),
(5, 1, 1, 1, 'B-01', 'ons', '2026-08-10', '08:54:00', '10:54:00', 120, 'pending', NULL, '2026-08-10 06:53:14', '2026-08-10 06:53:14'),
(6, 1, 1, 1, 'A-02', 'ons', '2026-08-10', '11:58:00', '13:58:00', 120, 'pending', NULL, '2026-08-10 09:57:12', '2026-08-10 09:57:12'),
(7, 1, 1, 1, 'A-02', 'ons', '2026-08-10', '11:58:00', '13:58:00', 120, 'pending', NULL, '2026-08-10 09:59:39', '2026-08-10 09:59:39'),
(8, 1, 1, 1, 'A-02', 'ons', '2026-08-10', '12:11:00', '14:11:00', 120, 'pending', NULL, '2026-08-10 10:10:44', '2026-08-10 10:10:44'),
(9, 1, 2, 1, 'A-02', 'ons', '2026-08-10', '12:21:00', '14:21:00', 120, 'pending', NULL, '2026-08-10 10:20:17', '2026-08-10 10:20:17'),
(10, 2, 8, 1, 'Laboratoire 1', 'ons', '2026-08-11', '00:35:00', '02:35:00', 120, 'completed', NULL, '2026-08-10 22:34:25', '2026-08-10 22:37:43'),
(11, 4, 4, 1, 'B-02', 'ons', '2026-08-11', '00:39:00', '02:09:00', 90, 'completed', NULL, '2026-08-10 22:38:48', '2026-08-10 22:39:05'),
(12, 5, 5, 1, 'Amphi A', 'ons', '2026-08-11', '00:55:00', '03:55:00', 180, 'completed', NULL, '2026-08-10 22:54:54', '2026-08-10 22:55:16'),
(13, 2, 3, 2, 'A-01', 'ons', '2026-08-12', '01:50:00', '03:50:00', 120, 'completed', NULL, '2026-08-11 23:50:04', '2026-08-11 23:50:29'),
(14, 1, 1, 1, 'Amphi A', 'ons', '2026-08-12', '01:01:00', '03:01:00', 120, 'completed', NULL, '2026-08-12 03:23:18', '2026-08-12 03:24:37');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `class_id` bigint UNSIGNED DEFAULT NULL,
  `matricule` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `first_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `score` int NOT NULL DEFAULT '0',
  `total_presence` int NOT NULL DEFAULT '0',
  `total_absence` int NOT NULL DEFAULT '0',
  `total_late` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `user_id`, `class_id`, `matricule`, `first_name`, `last_name`, `score`, `total_presence`, `total_absence`, `total_late`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'STU-2026-001', 'lokman', 'hajji', -1, 5, 1, 2, NULL, '2026-08-12 03:23:19'),
(2, 3, 1, 'STU-2026-002', 'Amine', 'Ben Salah', -1, 0, 0, 0, '2026-08-08 12:35:26', '2026-08-12 03:23:19'),
(3, 4, 1, 'STU-2026-003', 'Yasmine', 'Trabelsi', -1, 0, 0, 0, '2026-08-08 12:35:27', '2026-08-12 03:23:19'),
(4, 5, 1, 'STU-2026-004', 'Karim', 'Jaziri', -1, 0, 0, 0, '2026-08-08 12:35:27', '2026-08-12 03:23:19'),
(5, 6, 1, 'STU-2026-005', 'Nour', 'Haddad', -1, 0, 0, 0, '2026-08-08 12:35:27', '2026-08-12 03:23:19'),
(6, 7, 1, 'STU-2026-006', 'Mehdi', 'Ayari', -1, 0, 0, 0, '2026-08-08 12:35:27', '2026-08-12 03:23:19');

-- --------------------------------------------------------

--
-- Table structure for table `student_certificates`
--

CREATE TABLE `student_certificates` (
  `id` bigint UNSIGNED NOT NULL,
  `student_id` bigint UNSIGNED NOT NULL,
  `certificate_id` bigint UNSIGNED NOT NULL,
  `unlocked_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_certificates`
--

INSERT INTO `student_certificates` (`id`, `student_id`, `certificate_id`, `unlocked_at`, `created_at`, `updated_at`) VALUES
(3, 1, 2, NULL, '2026-08-08 08:37:23', '2026-08-08 08:37:23');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Développement Web Laravel', NULL, NULL),
(2, 'Base de données SQL', NULL, NULL),
(3, 'Algorithmique et Structures de Données', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(4, 'Programmation Orientée Objet', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(5, 'Réseaux Informatiques', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(6, 'Systèmes d\'Exploitation', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(7, 'Intelligence Artificielle', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(8, 'Cybersécurité', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(9, 'Génie Logiciel', '2026-08-11 11:22:49', '2026-08-11 11:22:49'),
(10, 'Mathématiques pour l\'Informatique', '2026-08-11 11:22:49', '2026-08-11 11:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'student',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Lokman ', 'louki@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', NULL, NULL),
(2, 'Dr. Frikha', 'tarek@univ.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'professor', NULL, NULL),
(3, 'Amine Ben Salah', 'amine.bensalah@student.com', '$2b$12$ewH.tWaJtvLRCNTBAM3pFOEK8V9ECse8CPtFA/Q1SfXB7Wk2HSOsi', 'student', '2026-08-08 12:35:26', '2026-08-08 12:35:26'),
(4, 'Yasmine Trabelsi', 'yasmine.trabelsi@student.com', '$2b$12$ewH.tWaJtvLRCNTBAM3pFOEK8V9ECse8CPtFA/Q1SfXB7Wk2HSOsi', 'student', '2026-08-08 12:35:27', '2026-08-08 12:35:27'),
(5, 'Karim Jaziri', 'karim.jaziri@student.com', '$2b$12$ewH.tWaJtvLRCNTBAM3pFOEK8V9ECse8CPtFA/Q1SfXB7Wk2HSOsi', 'student', '2026-08-08 12:35:27', '2026-08-08 12:35:27'),
(6, 'Nour Haddad', 'nour.haddad@student.com', '$2b$12$ewH.tWaJtvLRCNTBAM3pFOEK8V9ECse8CPtFA/Q1SfXB7Wk2HSOsi', 'student', '2026-08-08 12:35:27', '2026-08-08 12:35:27'),
(7, 'Mehdi Ayari', 'mehdi.ayari@student.com', '$2b$12$ewH.tWaJtvLRCNTBAM3pFOEK8V9ECse8CPtFA/Q1SfXB7Wk2HSOsi', 'student', '2026-08-08 12:35:27', '2026-08-08 12:35:27'),
(8, 'Sonia Mejri', 'sonia.mejri@univ.edu', '$2b$12$ewH.tWaJtvLRCNTBAM3pFOEK8V9ECse8CPtFA/Q1SfXB7Wk2HSOsi', 'professor', '2026-08-08 12:35:27', '2026-08-08 12:35:27'),
(9, 'Walid Chaabane', 'walid.chaabane@univ.edu', '$2b$12$ewH.tWaJtvLRCNTBAM3pFOEK8V9ECse8CPtFA/Q1SfXB7Wk2HSOsi', 'professor', '2026-08-08 12:35:27', '2026-08-08 12:35:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendances`
--
ALTER TABLE `attendances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `session_id` (`session_id`);

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `professors`
--
ALTER TABLE `professors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `professor_subjects`
--
ALTER TABLE `professor_subjects`
  ADD PRIMARY KEY (`professor_id`,`subject_id`),
  ADD KEY `subject_id` (`subject_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rooms_name_campus_unique` (`name`,`campus`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_id` (`class_id`),
  ADD KEY `subject_id` (`subject_id`),
  ADD KEY `professor_id` (`professor_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `class_id` (`class_id`);

--
-- Indexes for table `student_certificates`
--
ALTER TABLE `student_certificates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `certificate_id` (`certificate_id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendances`
--
ALTER TABLE `attendances`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `professors`
--
ALTER TABLE `professors`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `sessions`
--
ALTER TABLE `sessions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `student_certificates`
--
ALTER TABLE `student_certificates`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendances`
--
ALTER TABLE `attendances`
  ADD CONSTRAINT `attendances_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendances_ibfk_2` FOREIGN KEY (`session_id`) REFERENCES `sessions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `professors`
--
ALTER TABLE `professors`
  ADD CONSTRAINT `professors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `professor_subjects`
--
ALTER TABLE `professor_subjects`
  ADD CONSTRAINT `professor_subjects_ibfk_1` FOREIGN KEY (`professor_id`) REFERENCES `professors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `professor_subjects_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sessions`
--
ALTER TABLE `sessions`
  ADD CONSTRAINT `sessions_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sessions_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sessions_ibfk_3` FOREIGN KEY (`professor_id`) REFERENCES `professors` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `students_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `student_certificates`
--
ALTER TABLE `student_certificates`
  ADD CONSTRAINT `student_certificates_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_certificates_ibfk_2` FOREIGN KEY (`certificate_id`) REFERENCES `certificates` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

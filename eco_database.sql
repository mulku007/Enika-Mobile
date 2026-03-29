-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 23 août 2023 à 19:15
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
-- Base de données : `eco_database`
--

-- --------------------------------------------------------

--
-- Structure de la table `actualities`
--

CREATE TABLE `actualities` (
  `id_actuality` varchar(50) NOT NULL,
  `titre` varchar(50) NOT NULL,
  `date` date NOT NULL,
  `images` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `groupe_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `actualities`
--

INSERT INTO `actualities` (`id_actuality`, `titre`, `date`, `images`, `description`, `groupe_id`, `created_at`, `updated_at`) VALUES
('64de4dbfc7bf8', 'Actu 1', '2023-08-15', '64de4dbfc7bf8.jpg', 'Description test', '64bfbf02427cd', '2023-08-17 14:41:36', '2023-08-17 14:41:36');

-- --------------------------------------------------------

--
-- Structure de la table `adhesions`
--

CREATE TABLE `adhesions` (
  `id_adhesion` varchar(50) NOT NULL,
  `noms` varchar(50) NOT NULL,
  `phone_number` int(11) NOT NULL,
  `message` longtext NOT NULL,
  `groupe_id` varchar(50) DEFAULT NULL,
  `statut` varchar(255) NOT NULL DEFAULT 'en attente',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `adhesions`
--

INSERT INTO `adhesions` (`id_adhesion`, `noms`, `phone_number`, `message`, `groupe_id`, `statut`, `created_at`, `updated_at`) VALUES
('64c8d5b4c2178', 'kouakou', 585653816, 'Je  veux integrer votre groupe', '64bfbf02427cd', 'approuvé', '2023-08-01 07:51:48', '2023-08-01 07:51:48'),
('64c8d66fe789c', 'kouakou marius', 585653810, 'Je veux', '64', 'en attente', '2023-08-01 07:54:55', '2023-08-01 07:54:55'),
('64c92eac6c54a', 'Kissia', 565370089, 'JE suis un message', '64bfbf02427cd', 'approuvé', '2023-08-01 14:11:24', '2023-08-02 12:48:19'),
('64c93b9e56034', 'Kouakou Yann', 585653816, 'Je veux etre membre du groupe', '64c10c450c053', 'en attente', '2023-08-01 15:06:38', '2023-08-01 15:06:38'),
('64ca685f69080', 'Kone', 123456767, 'je veux faire partie de votre equipe de choque', '64bfbf02427cd', 'approuvé', '2023-08-02 12:29:51', '2023-08-02 12:57:10');

-- --------------------------------------------------------

--
-- Structure de la table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `date_naiss` date NOT NULL,
  `sexe` varchar(255) NOT NULL,
  `localisation` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `statut` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `admins`
--

INSERT INTO `admins` (`id`, `nom`, `prenom`, `date_naiss`, `sexe`, `localisation`, `role`, `email`, `password`, `remember_token`, `statut`, `created_at`, `updated_at`) VALUES
(6456, 'kouakou', 'hugor', '2023-07-18', 'Homme', 'Abidjan yop', 'Super Admin', 'dev@gmail.com', '$2y$10$37016PY90Rg1Kd2ReNzVKeDDmcpSkQDNh3ZUWGUNwV.jITheH6fsu', NULL, 'exclu', '2023-07-26 09:34:59', '2023-08-08 13:49:55'),
(8764, 'kouakou', 'K. Marius', '2001-07-25', 'Homme', 'Abidjan yop', 'Super Admin', 'arrow2maruis@gmail.com', '$2y$10$DM2VFtL9VLtFAyUNpA4UZ.nTOrRagRysANKiAdps9KfhueHX6lsei', '', 'active', '2023-07-26 08:24:33', '2023-08-08 09:11:26'),
(8765, 'Dev Event', 'M1', '2023-06-28', 'Homme', 'Abidjan yop', 'Super Admin', 'arrow1maruis@gmail.com', '$2y$10$ba8Vns2YUf/k2Wt2hiAcROTnAedGA527GnITHv0cd2mx2lcZwlMx2', NULL, 'active', '2023-07-31 12:56:27', '2023-07-31 12:56:27');

-- --------------------------------------------------------

--
-- Structure de la table `alertes`
--

CREATE TABLE `alertes` (
  `id_alertes` varchar(50) NOT NULL,
  `type_alerte` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `files` varchar(255) NOT NULL,
  `geo_pointer` varchar(50) NOT NULL,
  `groupe_id` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `statut` varchar(255) NOT NULL DEFAULT 'en attente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `alertes`
--

INSERT INTO `alertes` (`id_alertes`, `type_alerte`, `message`, `files`, `geo_pointer`, `groupe_id`, `created_at`, `updated_at`, `statut`) VALUES
('64ca72766c170', 'Eaux des Regards', NULL, '[\"64ca72766c1e7.jpg\",\"64ca7277b0d04.jpg\"]', '5.3912402,-3.8572473', NULL, '2023-08-02 13:12:55', '2023-08-09 09:31:28', 'delete'),
('64cb77570af35', 'Autres', NULL, '[\"64cb77570afda.jpg\"]', '5.3906481303962145,-3.950789608811354', NULL, '2023-08-03 07:46:07', '2023-08-03 07:46:07', 'en attente'),
('64cb77af343a4', 'Ordures', NULL, '[\"64cb77af34434.jpg\"]', '5.3756481303962145,-3.950789608811354', NULL, '2023-08-03 07:47:27', '2023-08-03 07:47:27', 'en attente'),
('64cb7d62ad95f', 'Caniveaux bouchés', 'ce caniveaux est bouché depuis des semaines', '[\"64cb7d62ada93.jpg\"]', '5.365447769291132,-3.9507897692911325', '64bfbf02427cd', '2023-08-03 08:11:53', '2023-08-17 13:26:17', 'en attente'),
('64cbd9cff08e3', 'Eaux des Regards', 'au de regards dans la cité de sipim 4', '[\"64cbd9cff0958.jpg\"]', '5.3962162,-3.9507154', '64bfbf02427cd', '2023-08-03 14:46:09', '2023-08-17 13:10:38', 'traitée'),
('64cbdb32ad339', 'Eaux des Regards', 'eau de regard', '[\"64cbdb32ad398.jpg\"]', '5.3862062,-3.9537154', NULL, '2023-08-03 14:52:02', '2023-08-03 14:52:02', 'en attente'),
('64d226f85cfdf', 'Ordures', 'cela fait plusieurs semaine que nous souffrons de ce mal', '[\"64d226f85d03f.png\"]', '5.3856481303962145,-3.950789608811354', NULL, '2023-08-08 09:28:57', '2023-08-08 09:28:57', 'en attente'),
('64d5109080d97', 'Eaux des Regards', 'je suis un signalement', '[\"64d5109080e69.png\"]', '5.384654690557153,-3.900784462987182', NULL, '2023-08-10 14:30:08', '2023-08-10 14:30:08', 'en attente'),
('64d5156ae8957', 'Ordures', 'Rien à signaler', '[\"64d5156ae89cd.jpg\"]', '5.3856481303962145,-3.950789608811354', NULL, '2023-08-10 14:50:51', '2023-08-10 14:50:51', 'en attente');

-- --------------------------------------------------------

--
-- Structure de la table `alert_lauchers`
--

CREATE TABLE `alert_lauchers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `statut` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `alert_lauchers`
--

INSERT INTO `alert_lauchers` (`id`, `phone_number`, `statut`, `created_at`, `updated_at`) VALUES
(1, '0585653816', 'active', '2023-07-31 14:48:38', '2023-08-08 13:27:14');

-- --------------------------------------------------------

--
-- Structure de la table `alert_launchers`
--

CREATE TABLE `alert_launchers` (
  `id_alertLauncher` varchar(50) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `auth_keys`
--

CREATE TABLE `auth_keys` (
  `id` bigint(20) NOT NULL,
  `key` varchar(255) NOT NULL,
  `device` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `auth_keys`
--

INSERT INTO `auth_keys` (`id`, `key`, `device`, `created_at`, `updated_at`) VALUES
(6, 'eEq2r4AdlzyPaBql59G3bWDPa14A1MMOL3I0xhPbiaxAsDRaRh', '127.0.0.1', '2023-08-21 13:50:21', '2023-08-21 13:50:21');

-- --------------------------------------------------------

--
-- Structure de la table `demandes`
--

CREATE TABLE `demandes` (
  `id_demandes` varchar(50) NOT NULL,
  `noms` varchar(50) NOT NULL,
  `phone_number` int(11) NOT NULL,
  `localisation` varchar(50) NOT NULL,
  `message` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `demandes`
--

INSERT INTO `demandes` (`id_demandes`, `noms`, `phone_number`, `localisation`, `message`, `created_at`, `updated_at`) VALUES
('64cb962c90fd5', 'kouakou marius', 585653816, 'Yopougon', 'J\'aimerai cree un groupe eco dans mon quertier', '2023-08-03 09:57:33', '2023-08-03 09:57:33');

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `groupes`
--

CREATE TABLE `groupes` (
  `id_groupe` varchar(50) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `taches` varchar(100) NOT NULL,
  `id_prestataire` varchar(255) NOT NULL,
  `statut` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `localite` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `groupes`
--

INSERT INTO `groupes` (`id_groupe`, `nom`, `taches`, `id_prestataire`, `statut`, `created_at`, `updated_at`, `localite`) VALUES
('64bfbf02427cd', 'Dev Event', 'Caniveaux bouchés', 'jhfvhfhfhey', 'active', '2023-07-25 10:24:34', '2023-08-08 13:41:35', 'Cocody Angré'),
('64c10c450c053', 'Yop eco', 'Eaux des Regards', '452G738J9', 'active', '2023-07-26 10:06:29', '2023-08-17 09:18:13', 'Yopougon Complexe'),
('64d225779c38b', 'Groupe test', 'Ordures', '009', 'active', '2023-08-08 09:22:31', '2023-08-08 09:22:31', 'Bouake');

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(12, '2014_10_12_000000_create_users_table', 1),
(13, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(14, '2019_08_19_000000_create_failed_jobs_table', 1),
(15, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(16, '2023_07_19_143559_create_alert_lauchers_table', 1),
(17, '2023_07_19_153837_create_alert_lauchers_table', 1),
(18, '2023_07_20_144918_create_demandes_table', 1),
(19, '2023_07_20_162158_create_admins_table', 1),
(20, '2023_07_24_085344_create_alertes_table', 1),
(21, '2023_07_24_095654_type_alerte', 1),
(22, '2023_07_25_081552_add_statut_to_alertes_table', 1),
(23, '2023_07_25_114032_create_groupes_table', 2),
(24, '2023_07_25_114932_add_localite_to_groupes_table', 3),
(25, '2023_07_25_145450_create_moderateurs_table', 4),
(26, '2023_07_25_153152_create_actualities_table', 5),
(27, '2023_07_26_112253_add_remember_token_to_admins', 6),
(28, '2023_07_31_085624_rename_id_admin_column_in_admins_table', 7),
(29, '2023_08_01_155205_add_statut_to_adhesions_table', 8),
(30, '2023_08_01_155755_add_groupes_to_actualities_table', 9),
(31, '2023_08_03_095413_add_message_and_groupe_id_to_alertes_table', 10),
(32, '2023_08_08_143400_add_statut_to_table_alert_lauchers', 11),
(33, '2023_08_08_153518_add_statut_to_groupes', 12),
(34, '2023_08_08_154701_add_statut_to_admins', 13),
(35, '2023_08_08_155427_add_statut_to_moderateurs', 14),
(36, '2023_08_21_114313_auth_keys', 15),
(37, '2023_08_21_115034_drop_auth_keys_table', 16),
(38, '2023_08_21_115118_auth_keys', 17);

-- --------------------------------------------------------

--
-- Structure de la table `moderateurs`
--

CREATE TABLE `moderateurs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `noms` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `groupe_id` varchar(50) DEFAULT NULL,
  `statut` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `moderateurs`
--

INSERT INTO `moderateurs` (`id`, `noms`, `phone_number`, `password`, `groupe_id`, `statut`, `created_at`, `updated_at`) VALUES
(65, 'kouakou M.', '0585653816', '$2y$10$59AuSSbfuC18Rlw66fBhgu6enpoONX0ZPxL4UNkM.KoN5IommO47m', '64bfbf02427cd', 'active', '2023-08-01 12:55:37', '2023-08-08 13:57:58'),
(66, 'Prestataire test', '0500000000', '$2y$10$FoCRDaVPgQQudBSIpAKR0OtfFFT87aY4Y8ofvgRiGOj/AhA1kR2NO', '64d225779c38b', 'active', '2023-08-08 09:23:46', '2023-08-08 09:23:46');

-- --------------------------------------------------------

--
-- Structure de la table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\admins', 8764, 'api-token', 'd372baba6c0215e731e528e80818dc8e6e84ff7a3bfdad8edf169e51883b9709', '[\"server:admin\"]', NULL, '2023-07-31 10:29:26', '2023-07-31 09:29:26', '2023-07-31 09:29:26'),
(2, 'App\\Models\\admins', 8764, 'api-token', 'c6e2dd922f211141bcb1aabd5b8abe026df2ac5a6f61d8eba4984236c8cb9d98', '[\"server:admin\"]', NULL, '2023-07-31 10:33:59', '2023-07-31 09:33:59', '2023-07-31 09:33:59'),
(3, 'App\\Models\\admins', 8764, 'api-token', '1e7e1236a1096a94d07c18403fe57f9a6e6bd09f4f3ab7c0e6612b4446058485', '[\"server:admin\"]', NULL, '2023-07-31 10:38:29', '2023-07-31 09:38:29', '2023-07-31 09:38:29'),
(4, 'App\\Models\\admins', 8764, 'api-token', 'ce5a96b5bdedb2bc0d1a35f0cf5596e8e5cb06a2ba4c771c5a17bc01bee60e88', '[\"server:admin\"]', NULL, '2023-07-31 10:54:28', '2023-07-31 09:54:28', '2023-07-31 09:54:28'),
(5, 'App\\Models\\admins', 8764, 'api-token', '571739c1ef2be366f736ab971402cc02020c92ba8d1e2bd082ef9111c81d23fd', '[\"server:admin\"]', NULL, '2023-07-31 10:56:05', '2023-07-31 09:56:04', '2023-07-31 09:56:05'),
(6, 'App\\Models\\admins', 8764, 'api-token', '92ce120c071165d1c413adb15e07ab440d86ae1fd43d92f8ce90298437b84077', '[\"server:admin\"]', NULL, '2023-07-31 11:18:00', '2023-07-31 10:17:59', '2023-07-31 10:18:00'),
(7, 'App\\Models\\admins', 8764, 'api-token', 'b24838948429dac07a7f99c671f0887c49ef86160cd19144561c4e2df680288c', '[\"server:admin\"]', NULL, '2023-07-31 11:24:23', '2023-07-31 10:24:23', '2023-07-31 10:24:23'),
(8, 'App\\Models\\admins', 8764, 'api-token', 'bb450e73dfcb7d72c9b71f30b33e926bca7eb1657b85f374aa5d2f195063c35a', '[\"server:admin\"]', NULL, '2023-07-31 13:42:41', '2023-07-31 12:42:41', '2023-07-31 12:42:41'),
(9, 'App\\Models\\admins', 8764, 'api-token', 'c36ffb8eca3cbe29efd56f4251bb6122d3fb2863d951cc5dcd5dd8892c11b6d9', '[\"server:admin\"]', NULL, '2023-07-31 13:43:12', '2023-07-31 12:43:12', '2023-07-31 12:43:12'),
(10, 'App\\Models\\admins', 8764, 'api-token', 'c1b9147fcdde2a44bf260a9761088ce31e886e72eeedf28656355ccc5c64db66', '[\"server:admin\"]', NULL, '2023-07-31 13:48:21', '2023-07-31 12:48:21', '2023-07-31 12:48:21'),
(11, 'App\\Models\\moderateurs', 64, 'api-token', '31f4e1928a5a6252ae3d4fafdef1fff50d7e30f6f3e763d6505ad3503c8acb9f', '[\"server:moderateur\"]', NULL, '2023-07-31 14:25:38', '2023-07-31 13:25:38', '2023-07-31 13:25:38'),
(12, 'App\\Models\\admins', 8764, 'api-token', 'd06965cc4dca3bd92edbdc0634394e0ffeac97b5ccaea37188ca466d3427e986', '[\"server:admin\"]', NULL, '2023-07-31 14:40:18', '2023-07-31 13:40:18', '2023-07-31 13:40:18'),
(13, 'App\\Models\\admins', 8764, 'api-token', 'a859242f4578471e0b08abaa72e5ca1c97b0639913cb95e8e02f6f9bc8fef2f4', '[\"server:admin\"]', NULL, '2023-07-31 14:40:39', '2023-07-31 13:40:39', '2023-07-31 13:40:39'),
(14, 'App\\Models\\moderateurs', 64, 'api-token', 'c6f17bcd2aea08e26e4844d57df2d8ec289a4b2d3b1879a35761abb452a0146d', '[\"server:moderateur\"]', NULL, '2023-07-31 14:48:45', '2023-07-31 13:48:45', '2023-07-31 13:48:45'),
(15, 'App\\Models\\moderateurs', 64, 'api-token', '17bec162843f5ed8b97d6f9f5ca82691e38cf4e68792e1ea7feecf3921611928', '[\"server:moderateur\"]', NULL, '2023-07-31 14:49:20', '2023-07-31 13:49:20', '2023-07-31 13:49:20'),
(16, 'App\\Models\\moderateurs', 64, 'api-token', 'ee8256a5abd8fb796d53e96d63e6153eabb29fa7ef2b801f9df4325997370cb3', '[\"server:moderateur\"]', NULL, '2023-07-31 14:52:46', '2023-07-31 13:52:46', '2023-07-31 13:52:46'),
(17, 'App\\Models\\moderateurs', 64, 'api-token', 'b779c672ce6204a8599fe7da086ec0217ffbb4261840c285692d9f9e8d034e62', '[\"server:moderateur\"]', NULL, '2023-07-31 15:06:42', '2023-07-31 14:06:42', '2023-07-31 14:06:42'),
(18, 'App\\Models\\moderateurs', 64, 'api-token', 'b2c54c9db748ecef451d585f620f1347c87a1b2d538cdf2d002c04304e1504f6', '[\"server:moderateur\"]', NULL, '2023-07-31 15:12:40', '2023-07-31 14:12:40', '2023-07-31 14:12:40'),
(19, 'App\\Models\\alertLauchers', 1, 'api-token', '0089f03e5e24a2141751499ae0503044b4e2206c5083b8553512f9a803d9debe', '[\"server:alertLaucher\"]', NULL, '2023-07-31 16:07:48', '2023-07-31 15:07:48', '2023-07-31 15:07:49'),
(20, 'App\\Models\\moderateurs', 64, 'api-token', '3dd1f78b36b8c62847afdc0f37a27362c8835a8d4f770062770c2b0c11c44a6b', '[\"server:moderateur\"]', NULL, '2023-08-01 09:27:48', '2023-08-01 08:27:48', '2023-08-01 08:27:48'),
(21, 'App\\Models\\admins', 8764, 'api-token', '1c6beaeba8dbb52e9d3506d6f5aaee9de80cc7c9a4ec9ad6afb1c84fdf5323b7', '[\"server:admin\"]', NULL, '2023-08-01 13:36:04', '2023-08-01 12:36:04', '2023-08-01 12:36:04'),
(22, 'App\\Models\\moderateurs', 65, 'api-token', 'c171badd4c9dbd6ee70fdcf14dfa277daff0daf8367231aab486a0c0b73e7341', '[\"server:moderateur\"]', NULL, '2023-08-01 14:10:43', '2023-08-01 13:10:43', '2023-08-01 13:10:43'),
(23, 'App\\Models\\admins', 8764, 'api-token', 'f9f43e2270e1f568d23fec26645bcc59bbf69833355d858d0909b68b0f50db58', '[\"server:admin\"]', NULL, '2023-08-02 08:22:07', '2023-08-02 07:22:06', '2023-08-02 07:22:07'),
(24, 'App\\Models\\alertLauchers', 1, 'api-token', 'a562c1eae16ee4dadab9cde0faa966fbd55eff59fb94172ed67f4b92da7a3a69', '[\"server:alertLaucher\"]', NULL, '2023-08-02 08:55:21', '2023-08-02 07:55:21', '2023-08-02 07:55:21'),
(25, 'App\\Models\\alertLauchers', 1, 'api-token', '9dbca8d8d92f53e979be3730bfe16dbe0be93a279e16cde8bdebad31d8e7235b', '[\"server:alertLaucher\"]', NULL, '2023-08-02 10:10:28', '2023-08-02 09:10:27', '2023-08-02 09:10:28'),
(26, 'App\\Models\\alertLauchers', 1, 'api-token', '5be0a44edfefa520f36224e70c0abb18c561484c0cd5fd7b4a0b93f2372fa85b', '[\"server:alertLaucher\"]', NULL, '2023-08-02 10:42:07', '2023-08-02 09:42:07', '2023-08-02 09:42:07'),
(27, 'App\\Models\\alertLauchers', 1, 'api-token', '80786cbf2cad10ff4b9e303d920b80d31684d4317d21bc82df1b6af5ac29873a', '[\"server:alertLaucher\"]', NULL, '2023-08-02 10:42:44', '2023-08-02 09:42:44', '2023-08-02 09:42:44'),
(28, 'App\\Models\\alertLauchers', 1, 'api-token', '86e9beda57c27a64ea5f5e7ef2fd8e26efb69edd840e09958b82e7a0de1f7def', '[\"server:alertLaucher\"]', NULL, '2023-08-02 10:43:29', '2023-08-02 09:43:29', '2023-08-02 09:43:29'),
(29, 'App\\Models\\alertLauchers', 1, 'api-token', 'f81e1c86aa31d24efb3a32f472fb28974a3c57edd2973e6152df878ca543d3ce', '[\"server:alertLaucher\"]', NULL, '2023-08-02 10:46:03', '2023-08-02 09:46:03', '2023-08-02 09:46:03'),
(30, 'App\\Models\\alertLauchers', 1, 'api-token', '63a737edd3c0ed167a2d052eaaaf0bd4470488efc76f38647086558377a06210', '[\"server:alertLaucher\"]', NULL, '2023-08-02 10:49:06', '2023-08-02 09:49:06', '2023-08-02 09:49:06'),
(31, 'App\\Models\\alertLauchers', 1, 'api-token', 'a7da45ca275cc02e39c1c584fef9893ab9f15b409674d1bb1b50cdcb6337bc13', '[\"server:alertLaucher\"]', NULL, '2023-08-02 10:49:41', '2023-08-02 09:49:41', '2023-08-02 09:49:41'),
(32, 'App\\Models\\alertLauchers', 1, 'api-token', 'd0b80cfdfa604054663de3cc4601d2124d0f4ad03fc5baa79c43f7c720ca6c37', '[\"server:alertLaucher\"]', NULL, '2023-08-02 10:50:04', '2023-08-02 09:50:04', '2023-08-02 09:50:04'),
(33, 'App\\Models\\moderateurs', 65, 'api-token', 'd9b1de37583f4b39ecc5e0c8f5df5287931b644d9c0669c43378b50f8ccef7b9', '[\"server:moderateur\"]', NULL, '2023-08-02 10:51:04', '2023-08-02 09:51:04', '2023-08-02 09:51:04'),
(34, 'App\\Models\\moderateurs', 65, 'api-token', '0c82469fc025b8c2523ea239e9d7deec135f51c6121bd3ef60ddf473c4d24c63', '[\"server:moderateur\"]', NULL, '2023-08-02 11:02:08', '2023-08-02 10:02:08', '2023-08-02 10:02:08'),
(35, 'App\\Models\\moderateurs', 65, 'api-token', '60992160c08834fa212445c0fb21ce55771e533e6e5101a562cda12491a5bd38', '[\"server:moderateur\"]', NULL, '2023-08-02 13:34:55', '2023-08-02 12:34:55', '2023-08-02 12:34:55'),
(36, 'App\\Models\\moderateurs', 65, 'api-token', '7f814888ccd1c593771bd069c367fbe2ef120f82dc078f1f5595bba35e2093b7', '[\"server:moderateur\"]', NULL, '2023-08-02 13:35:06', '2023-08-02 12:35:06', '2023-08-02 12:35:06'),
(37, 'App\\Models\\alertLauchers', 1, 'api-token', '22885aa013903bc7da15aef10da4a30374e083289a84123a8d98be09166de6e9', '[\"server:alertLaucher\"]', NULL, '2023-08-02 14:11:12', '2023-08-02 13:11:12', '2023-08-02 13:11:12'),
(38, 'App\\Models\\admins', 8764, 'api-token', 'd9ebbea8683ee1ce9f559b6f0b564eda6883ba33250b86d50c55e89b1c3726de', '[\"server:admin\"]', NULL, '2023-08-02 15:54:49', '2023-08-02 14:54:49', '2023-08-02 14:54:50'),
(39, 'App\\Models\\moderateurs', 65, 'api-token', '7355fe92476fd876df24efb94b6b296167da2341b64944cbb0a65e4e6c81c69d', '[\"server:moderateur\"]', NULL, '2023-08-03 07:40:10', '2023-08-03 06:40:09', '2023-08-03 06:40:10'),
(40, 'App\\Models\\moderateurs', 65, 'api-token', '616cc33dbfffd8c03cef7448c04ec86834696c77073ea02096fcb10bfaf09321', '[\"server:moderateur\"]', NULL, '2023-08-03 07:41:05', '2023-08-03 06:41:05', '2023-08-03 06:41:05'),
(41, 'App\\Models\\admins', 8764, 'api-token', 'b9503b64ef1ad58614555b4fabe779a938635bac422d6048b3d1d7611e270dae', '[\"server:admin\"]', NULL, '2023-08-03 07:54:28', '2023-08-03 06:54:28', '2023-08-03 06:54:28'),
(42, 'App\\Models\\admins', 8764, 'api-token', '8fe8f9d5fb46f9fe3c70e0c689b3ee8630bbd8f81ed9e6e0bd079d5b164bbc84', '[\"server:admin\"]', NULL, '2023-08-03 07:57:49', '2023-08-03 06:57:49', '2023-08-03 06:57:49'),
(43, 'App\\Models\\admins', 8764, 'api-token', '151414673366247edc2de18279df3dae7edbb21458c833b216ec90ed79a7d066', '[\"server:admin\"]', NULL, '2023-08-03 08:00:07', '2023-08-03 07:00:07', '2023-08-03 07:00:07'),
(44, 'App\\Models\\admins', 8764, 'api-token', 'ad4233a93f3777bbe600d0d976d07fa470656c60625937d56ef20fcd797d75bd', '[\"server:admin\"]', NULL, '2023-08-03 08:05:16', '2023-08-03 07:05:16', '2023-08-03 07:05:16'),
(45, 'App\\Models\\admins', 8764, 'api-token', 'f081068901111651b38ba6d5672fdd74c8ddda05a68bff0b282081e585dc3e92', '[\"server:admin\"]', NULL, '2023-08-03 08:06:01', '2023-08-03 07:06:00', '2023-08-03 07:06:01'),
(46, 'App\\Models\\moderateurs', 65, 'api-token', '05b403c0747583d6a50852db42a743a70311e8f8e2656b6b3af673f94750ef14', '[\"server:moderateur\"]', NULL, '2023-08-03 08:09:27', '2023-08-03 07:09:26', '2023-08-03 07:09:27'),
(47, 'App\\Models\\admins', 8764, 'api-token', '19e1ce39c48a85e6ec2a206b08aef70c439cf4f010ac332523786fdfe37f0060', '[\"server:admin\"]', NULL, '2023-08-03 08:10:16', '2023-08-03 07:10:16', '2023-08-03 07:10:16'),
(48, 'App\\Models\\moderateurs', 65, 'api-token', 'd07be647bbec17af5f1cad437cb727bd6f3f18e29e6edc57c419c0a23acf631d', '[\"server:moderateur\"]', NULL, '2023-08-03 08:18:23', '2023-08-03 07:18:22', '2023-08-03 07:18:23'),
(49, 'App\\Models\\alertLauchers', 1, 'api-token', '9c552f85ed608d056441923918f143b61d1e3f6746291119b8b87c6ea4402b76', '[\"server:alertLaucher\"]', NULL, '2023-08-03 08:21:57', '2023-08-03 07:21:57', '2023-08-03 07:21:57'),
(50, 'App\\Models\\alertLauchers', 1, 'api-token', 'b7458f8f3f1bb15a2372664d2d92cbab4495fe374b90835251670942fa4d1263', '[\"server:alertLaucher\"]', NULL, '2023-08-03 08:44:54', '2023-08-03 07:44:53', '2023-08-03 07:44:54'),
(51, 'App\\Models\\alertLauchers', 1, 'api-token', '9e550e2a816162739471451a27a4f3e2835fb6dd80ff233d33a62f6d831a4364', '[\"server:alertLaucher\"]', NULL, '2023-08-03 09:07:06', '2023-08-03 08:07:06', '2023-08-03 08:07:06'),
(52, 'App\\Models\\moderateurs', 65, 'api-token', 'e4897699fbe838afc46f255ed2b268d123c9673035357e1798a0f188b435b103', '[\"server:moderateur\"]', NULL, '2023-08-03 09:20:29', '2023-08-03 08:20:29', '2023-08-03 08:20:30'),
(53, 'App\\Models\\alertLauchers', 1, 'api-token', 'ff5dc2889ac615d5cada5bc09f5f37500b88553cc435ce11aa281ded82d66647', '[\"server:alertLaucher\"]', NULL, '2023-08-03 10:23:59', '2023-08-03 09:23:59', '2023-08-03 09:23:59'),
(54, 'App\\Models\\alertLauchers', 1, 'api-token', 'f736b28f1e0a01b323bbee3014883ad193dad88f720f7beb4e6c119a2bd343ad', '[\"server:alertLaucher\"]', NULL, '2023-08-03 10:25:13', '2023-08-03 09:25:13', '2023-08-03 09:25:13'),
(55, 'App\\Models\\admins', 8764, 'api-token', '7063508eaed8768031fb73da31e1a50b12b64c83eb69c545c4fd43497602bc33', '[\"server:admin\"]', NULL, '2023-08-03 10:26:05', '2023-08-03 09:26:05', '2023-08-03 09:26:05'),
(56, 'App\\Models\\alertLauchers', 1, 'api-token', '3e733e0da41978d39fb9a09d6b3e1509a060afa5672baf46999be7c81f766868', '[\"server:alertLaucher\"]', NULL, '2023-08-03 15:45:34', '2023-08-03 14:45:33', '2023-08-03 14:45:34'),
(57, 'App\\Models\\moderateurs', 65, 'api-token', '8601a3b6cac44d34bf56fe4632918003d0d260678c05e1425685231962222e73', '[\"server:moderateur\"]', NULL, '2023-08-03 15:48:04', '2023-08-03 14:48:04', '2023-08-03 14:48:04'),
(58, 'App\\Models\\admins', 8764, 'api-token', 'c9e1a7a65c03d8828c52e83645b932bf49d46c1e09ab991f04a01f1296c7d180', '[\"server:admin\"]', NULL, '2023-08-03 16:09:30', '2023-08-03 15:09:30', '2023-08-03 15:09:30'),
(59, 'App\\Models\\admins', 8764, 'api-token', '0d1f1da19414e73f02f805a316193e0807d48a009047162d2a7b18a970f9ffba', '[\"server:admin\"]', NULL, '2023-08-08 09:17:41', '2023-08-08 08:17:38', '2023-08-08 08:17:42'),
(60, 'App\\Models\\moderateurs', 66, 'api-token', '3eb8482d609cf15f945fc2d3748ec80bd21b09c46b442e40054dbd0c2593e854', '[\"server:moderateur\"]', NULL, '2023-08-08 10:24:46', '2023-08-08 09:24:46', '2023-08-08 09:24:46'),
(61, 'App\\Models\\alertLauchers', 1, 'api-token', 'd9917f5201adcd99ca3c981096c379687fe5e2e641924478518331bf9d10267e', '[\"server:alertLaucher\"]', NULL, '2023-08-08 10:27:31', '2023-08-08 09:27:31', '2023-08-08 09:27:31'),
(62, 'App\\Models\\admins', 8764, 'api-token', '93e4a844f54f6a187a4f4f83c6db33ad7a3059b88220a0c63bdb85a33078f0af', '[\"server:admin\"]', NULL, '2023-08-08 13:29:35', '2023-08-08 12:29:35', '2023-08-08 12:29:35'),
(63, 'App\\Models\\admins', 8764, 'api-token', '93709627bd3b8121c599c1af4d231fd3d3e4b8e7b1f59f73de1ec810b9560acf', '[\"server:admin\"]', NULL, '2023-08-09 09:18:43', '2023-08-09 08:18:43', '2023-08-09 08:18:43'),
(64, 'App\\Models\\alertLauchers', 1, 'api-token', 'ed20bafbcb69efc5ec5f088abf7dcb85ae8409c025051b2fa5c8060dd234dd9b', '[\"server:alertLaucher\"]', NULL, '2023-08-10 15:29:13', '2023-08-10 14:29:13', '2023-08-10 14:29:13'),
(65, 'App\\Models\\moderateurs', 65, 'api-token', '22c90a0c0d8f9eac18ffd5094b790be845792530dc875df26d927507bce9beaa', '[\"server:moderateur\"]', NULL, '2023-08-17 09:40:02', '2023-08-17 08:40:02', '2023-08-17 08:40:02'),
(66, 'App\\Models\\admins', 8764, 'api-token', '6fdf512e53149d69cb02780ced5b51d96458706d640c3cccc03bb887e1cb5680', '[\"server:admin\"]', NULL, '2023-08-17 10:16:51', '2023-08-17 09:16:51', '2023-08-17 09:16:51'),
(67, 'App\\Models\\admins', 8764, 'api-token', '34416bf20c9a94c1d68ed959e71bcb5d9660f97276089616fdc0cc2971640245', '[\"server:admin\"]', NULL, '2023-08-17 14:09:53', '2023-08-17 13:09:52', '2023-08-17 13:09:53'),
(68, 'App\\Models\\moderateurs', 65, 'api-token', '426ac65094c0f7a5123a18412610edc17b81aad092e84df822e67a391c0bdfba', '[\"server:moderateur\"]', NULL, '2023-08-17 14:28:42', '2023-08-17 13:28:42', '2023-08-17 13:28:42'),
(69, 'App\\Models\\admins', 8764, 'api-token', '7dfe90dceb2ae9ee4bda1e1d81a6560ee7a21e677982a41889914de0075b2686', '[\"server:admin\"]', NULL, '2023-08-17 16:05:49', '2023-08-17 15:05:48', '2023-08-17 15:05:49'),
(70, 'App\\Models\\moderateurs', 65, 'api-token', '6cd3dc4a7b1133243167a41a62205232e87c6818640a183ff8db288c32623f88', '[\"server:moderateur\"]', NULL, '2023-08-21 08:25:10', '2023-08-21 07:25:10', '2023-08-21 07:25:10'),
(71, 'App\\Models\\moderateurs', 65, 'api-token', '7acf155aea535aab830c0a52b88e1ba3979686efe4f66768750b4b1bb7fc372b', '[\"server:moderateur\"]', NULL, '2023-08-21 08:42:50', '2023-08-21 07:42:50', '2023-08-21 07:42:50'),
(72, 'App\\Models\\admins', 8764, 'api-token', '287c3f02b334c128eaf3b019c5422ae79817c1a930d5a5ef70a7c72c094c1879', '[\"server:admin\"]', NULL, '2023-08-21 08:49:07', '2023-08-21 07:49:07', '2023-08-21 07:49:07'),
(73, 'App\\Models\\admins', 8764, 'api-token', 'f4ef03a34becac9d9ba64b131cd1a3338ee852ecca7616a9ffd06ae75bdfa4ff', '[\"server:admin\"]', NULL, '2023-08-21 08:56:20', '2023-08-21 07:56:19', '2023-08-21 07:56:20'),
(74, 'App\\Models\\moderateurs', 65, 'api-token', 'cd9b66901b0afbc78a4c0163d1f2872c83e7482736b5ef30866596477687d414', '[\"server:moderateur\"]', NULL, '2023-08-21 09:18:02', '2023-08-21 08:18:02', '2023-08-21 08:18:02'),
(75, 'App\\Models\\moderateurs', 65, 'api-token', '8e0f944dff1597ee221d54f61308b27c79401ce457f42def21871e81d141a332', '[\"server:moderateur\"]', NULL, '2023-08-21 09:18:10', '2023-08-21 08:18:10', '2023-08-21 08:18:10'),
(76, 'App\\Models\\moderateurs', 65, 'api-token', '76f636cbdfe90b8f71ed1956c31214d98b4776a8de335f4b39d569ec859e72b8', '[\"server:moderateur\"]', NULL, '2023-08-21 09:33:36', '2023-08-21 08:33:36', '2023-08-21 08:33:36'),
(77, 'App\\Models\\moderateurs', 65, 'api-token', '381cde4525049f2d2d2e2d38af0c6e6c107da0355f04b5e5a17749d5143200df', '[\"server:moderateur\"]', NULL, '2023-08-21 09:44:52', '2023-08-21 08:44:52', '2023-08-21 08:44:52'),
(78, 'App\\Models\\moderateurs', 65, 'api-token', 'f503f61f18ff2a837d9a057d7f4a77c691a5a0acfc6e09737a3a2952bbb22759', '[\"server:moderateur\"]', NULL, '2023-08-21 09:50:40', '2023-08-21 08:50:39', '2023-08-21 08:50:40'),
(79, 'App\\Models\\moderateurs', 65, 'api-token', 'd52ad869e5f0abd36b96078ac98f38b9cd05937e4844a4676081b93735d431af', '[\"server:moderateur\"]', NULL, '2023-08-21 10:04:33', '2023-08-21 09:04:33', '2023-08-21 09:04:33'),
(80, 'App\\Models\\moderateurs', 65, 'api-token', '6f3f187b504ed16016f8cfcc61688b076a5da419e0af1949c8fbacf22a1a857d', '[\"server:moderateur\"]', NULL, '2023-08-21 10:16:06', '2023-08-21 09:16:06', '2023-08-21 09:16:06'),
(81, 'App\\Models\\admins', 8764, 'api-token', '33021ab781c496383ed64b3384a8cf1592f1cb1d90926608739d2bb4b3961144', '[\"server:admin\"]', NULL, '2023-08-21 10:31:24', '2023-08-21 09:31:23', '2023-08-21 09:31:24');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `actualities`
--
ALTER TABLE `actualities`
  ADD PRIMARY KEY (`id_actuality`);

--
-- Index pour la table `adhesions`
--
ALTER TABLE `adhesions`
  ADD PRIMARY KEY (`id_adhesion`);

--
-- Index pour la table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `alertes`
--
ALTER TABLE `alertes`
  ADD PRIMARY KEY (`id_alertes`);

--
-- Index pour la table `alert_lauchers`
--
ALTER TABLE `alert_lauchers`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `alert_launchers`
--
ALTER TABLE `alert_launchers`
  ADD PRIMARY KEY (`id_alertLauncher`),
  ADD UNIQUE KEY `alert_launchers_id_alertlauncher_unique` (`id_alertLauncher`);

--
-- Index pour la table `auth_keys`
--
ALTER TABLE `auth_keys`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `demandes`
--
ALTER TABLE `demandes`
  ADD PRIMARY KEY (`phone_number`);

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Index pour la table `groupes`
--
ALTER TABLE `groupes`
  ADD PRIMARY KEY (`id_groupe`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `moderateurs`
--
ALTER TABLE `moderateurs`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Index pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8766;

--
-- AUTO_INCREMENT pour la table `alert_lauchers`
--
ALTER TABLE `alert_lauchers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `auth_keys`
--
ALTER TABLE `auth_keys`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `demandes`
--
ALTER TABLE `demandes`
  MODIFY `phone_number` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=585653817;

--
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT pour la table `moderateurs`
--
ALTER TABLE `moderateurs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: gestion_installation
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clients`
--

DROP TABLE IF EXISTS `clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `clients` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `telephone` varchar(255) DEFAULT NULL,
  `fax` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clients`
--

LOCK TABLES `clients` WRITE;
/*!40000 ALTER TABLE `clients` DISABLE KEYS */;
INSERT INTO `clients` VALUES (1,'Clinique Demo Tunis','Avenue de la sante, Tunis','demo-clinic@example.com','+216 70 000 000',NULL,'2026-06-10 07:37:37','2026-06-10 07:37:37',NULL);
/*!40000 ALTER TABLE `clients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `document_installations`
--

DROP TABLE IF EXISTS `document_installations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `document_installations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `installation_id` bigint(20) unsigned NOT NULL,
  `categorie` varchar(255) NOT NULL,
  `type_rapport` varchar(255) DEFAULT NULL,
  `version` varchar(255) NOT NULL,
  `statut` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `est_bloquant` tinyint(1) NOT NULL DEFAULT 0,
  `reference_dms` varchar(255) DEFAULT NULL,
  `reference_fichier` varchar(255) DEFAULT NULL,
  `fichier_path` varchar(255) DEFAULT NULL,
  `fichier_original_name` varchar(255) DEFAULT NULL,
  `fichier_mime_type` varchar(255) DEFAULT NULL,
  `profil_concerne` enum('IRM','CATHETERISME','COMMUN') NOT NULL DEFAULT 'COMMUN',
  `est_version_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `document_installations_installation_id_foreign` (`installation_id`),
  CONSTRAINT `document_installations_installation_id_foreign` FOREIGN KEY (`installation_id`) REFERENCES `installations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `document_installations`
--

LOCK TABLES `document_installations` WRITE;
/*!40000 ALTER TABLE `document_installations` DISABLE KEYS */;
INSERT INTO `document_installations` VALUES (1,1,'Rapport installation generale','installation_generale','1.9','Valide','Document demo pour PV installation',1,'DMS-CATH-PV-INSTALLATION',NULL,'installation-reports/nD6lHQA6mS6ve1qBkv2uV9xcUlWlFV0j6R5dqbte.pdf','projet1_Restoration_using_Image_Fi.pdf','application/pdf','IRM',0,'2026-06-10 07:37:37','2026-06-12 07:15:40'),(2,1,'Rapport installation generale','document_requis','1.8','Valide','Document demo pour Validation securite',0,'DMS-CATH-VALIDATION-SECURITE',NULL,'installation-reports/xfRm4bMoLXF2UjO8WqGUvHjmOTqFSM4WIWgm3VSN.png','raw.png','image/png','IRM',1,'2026-06-10 07:37:37','2026-06-12 07:15:40'),(3,1,'Radioprotection','document_requis','1.0','Valide','Document demo pour Radioprotection',1,'DMS-CATH-RADIOPROTECTION',NULL,NULL,NULL,NULL,'CATHETERISME',1,'2026-06-10 07:37:37','2026-06-10 07:37:37'),(4,1,'Plan salle CathLab','document_requis','1.0','Valide','Document demo pour Plan salle CathLab',0,'DMS-CATH-PLAN-SALLE-CATHLAB',NULL,NULL,NULL,NULL,'CATHETERISME',1,'2026-06-10 07:37:37','2026-06-10 07:37:37'),(5,1,'Rapport des tests','rapport_tests','1.0','Valide','Tests qualite, securite interventionnelle et validation technique de la salle.',1,'DMS-CATH-RAPPORT-TESTS',NULL,NULL,NULL,NULL,'CATHETERISME',1,'2026-06-10 07:37:37','2026-06-10 07:37:37'),(6,1,'Rapport installation generale',NULL,'1.9','Valide',NULL,0,NULL,NULL,'installation-reports/YmND88HRqdq8d09wMlFNnbWP8T9tz0rTAcHP1eih.pdf','Les Prothèses.pdf','application/pdf','COMMUN',0,'2026-06-11 15:49:14','2026-06-12 12:12:19'),(7,1,'Rapport installation generale',NULL,'1.0','Valide',NULL,0,NULL,NULL,'installation-reports/bM5gK4JXecdbZSoHh3zETcC2fuKv8vrQqWBUncpD.png','main_prothese-bionique-deus-ex-a-bras-raccourci-_060723.PNG','image/png','COMMUN',1,'2026-06-12 12:12:19','2026-06-12 12:12:19'),(8,6,'Rapport installation generale','installation_generale','1.0','Valide',NULL,0,NULL,NULL,'installation-reports/A2yl49pV8YuQF2nhrI5zAlZpc25kX0K4a5nzYjTj.png','raw.png','image/png','COMMUN',1,'2026-06-12 12:14:57','2026-06-12 12:14:57'),(9,6,'Rapport installation generale','rapport_tests','1.8','Valide',NULL,1,NULL,NULL,NULL,NULL,NULL,'COMMUN',0,'2026-06-12 12:18:50','2026-06-12 12:18:50'),(10,6,'Rapport des tests','rapport_tests','1.0','Valide',NULL,0,NULL,NULL,'installation-reports/DcEO9pEaM2xaNn1lnsplFnM2Dzl9mq9PD4eNvB2v.jpg','ampli-d-instrumentation-3-amplis-l.jpg','image/jpeg','IRM',1,'2026-06-12 12:31:40','2026-06-12 12:31:40'),(11,6,'Documents radioprotection','rapport_technique','1.7','Valide',NULL,1,NULL,NULL,'installation-reports/guglZMVYIN0r93NSJyhbY5hytSCNNwuzSGfMeaEd.pdf','Les Prothèses.pdf','application/pdf','IRM',1,'2026-06-12 12:46:07','2026-06-12 12:46:07'),(12,6,'Controle qualite',NULL,'1.0','Valide',NULL,0,NULL,NULL,NULL,NULL,NULL,'CATHETERISME',0,'2026-06-12 12:53:12','2026-06-12 12:54:01'),(13,6,'Controle qualite',NULL,'1.0','Valide',NULL,0,NULL,NULL,NULL,NULL,NULL,'CATHETERISME',1,'2026-06-12 12:54:01','2026-06-12 12:54:01'),(14,6,'Plan de prevention',NULL,'1.0','Valide',NULL,0,NULL,NULL,NULL,NULL,NULL,'IRM',0,'2026-06-12 13:05:24','2026-06-12 13:06:11'),(15,6,'Rapports techniques',NULL,'1.0','Valide',NULL,0,NULL,NULL,NULL,NULL,NULL,'IRM',1,'2026-06-12 13:05:47','2026-06-12 13:05:47'),(16,6,'Plan de prevention',NULL,'1.0','Valide',NULL,0,NULL,NULL,NULL,NULL,NULL,'IRM',1,'2026-06-12 13:06:11','2026-06-12 13:06:11'),(17,6,'Rapport de reception',NULL,'1.0','Valide',NULL,0,NULL,NULL,NULL,NULL,NULL,'IRM',1,'2026-06-12 13:06:38','2026-06-12 13:06:38');
/*!40000 ALTER TABLE `document_installations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `equipements`
--

DROP TABLE IF EXISTS `equipements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `equipements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) NOT NULL,
  `numero_equipement` varchar(255) NOT NULL,
  `modele` varchar(255) NOT NULL,
  `marque` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `numero_serie` varchar(255) NOT NULL,
  `modalite_id` bigint(20) unsigned DEFAULT NULL,
  `client_id` bigint(20) unsigned NOT NULL,
  `software` varchar(255) NOT NULL,
  `date_installation` date NOT NULL,
  `date_debut_garantie` date NOT NULL,
  `plan_prev` int(11) NOT NULL,
  `garantie` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `equipements_client_id_foreign` (`client_id`),
  CONSTRAINT `equipements_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `equipements`
--

LOCK TABLES `equipements` WRITE;
/*!40000 ALTER TABLE `equipements` DISABLE KEYS */;
INSERT INTO `equipements` VALUES (1,'EQ-CATH-00100','NE-CATH-001O9','Azurion 7','Philips','Systeme angiographie principal','SN-CATH-001',1,1,'R2.1','2026-06-10','2026-06-10',12,'24 mois','2026-06-10 07:37:37','2026-06-11 17:29:30'),(2,'EQ-INJ-0017test','NE-INJ-001','Mark 7','Medrad','Injecteur de contraste','SN-INJ-001',1,1,'1.0','2026-06-10','2026-06-10',12,'12 mois','2026-06-10 07:37:37','2026-06-11 18:08:46'),(6,'EQ-CATH-0010027','NE-CATH-001','Azurion 7','Philips','Systeme angiographie principal','SN-CATH-001',3,1,'R2.1','2026-07-03','2026-06-17',3,'12 mois','2026-06-11 18:08:23','2026-06-12 07:13:58'),(7,'EQ-CATH-0010023','NE-CATH-001','Azurion 7','airliquide','Systeme angiographie principal','SN-CATH-001',3,1,'R2.1','2026-07-03','2026-06-17',4,'12 mois','2026-06-17 07:06:53','2026-06-17 07:06:53');
/*!40000 ALTER TABLE `equipements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `historique_statut_installations`
--

DROP TABLE IF EXISTS `historique_statut_installations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `historique_statut_installations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `installation_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `ancien_statut` varchar(255) NOT NULL,
  `nouveau_statut` varchar(255) NOT NULL,
  `commentaire` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `historique_statut_installations`
--

LOCK TABLES `historique_statut_installations` WRITE;
/*!40000 ALTER TABLE `historique_statut_installations` DISABLE KEYS */;
INSERT INTO `historique_statut_installations` VALUES (1,4,1,'','Installe','Creation de l installation','2026-06-12 08:31:04','2026-06-12 08:31:04'),(2,5,1,'','En validation','Creation de l installation','2026-06-12 08:34:50','2026-06-12 08:34:50'),(3,6,1,'','Installe','Creation de l installation','2026-06-12 08:45:38','2026-06-12 08:45:38'),(4,6,1,'Installe','Archive','Changement de statut via modification','2026-06-12 08:46:41','2026-06-12 08:46:41'),(5,7,1,'','Installe','Creation de l installation','2026-06-17 12:52:55','2026-06-17 12:52:55');
/*!40000 ALTER TABLE `historique_statut_installations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `installations`
--

DROP TABLE IF EXISTS `installations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `installations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code_installation` varchar(255) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `type_profil` enum('IRM','CATHETERISME') NOT NULL,
  `statut` varchar(255) NOT NULL DEFAULT 'pending',
  `criticite` varchar(255) DEFAULT NULL,
  `proprietaire_interne_id` bigint(20) unsigned DEFAULT NULL,
  `client_id` bigint(20) unsigned DEFAULT NULL,
  `equipement_principal_id` bigint(20) unsigned DEFAULT NULL,
  `planned_start_date` date DEFAULT NULL,
  `planned_end_date` date DEFAULT NULL,
  `actual_start_date` date DEFAULT NULL,
  `actual_end_date` date DEFAULT NULL,
  `calendar_note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `installations_code_installation_unique` (`code_installation`),
  KEY `installations_proprietaire_interne_id_foreign` (`proprietaire_interne_id`),
  KEY `installations_client_id_foreign` (`client_id`),
  KEY `installations_equipement_principal_id_foreign` (`equipement_principal_id`),
  CONSTRAINT `installations_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `installations_equipement_principal_id_foreign` FOREIGN KEY (`equipement_principal_id`) REFERENCES `equipements` (`id`) ON DELETE SET NULL,
  CONSTRAINT `installations_proprietaire_interne_id_foreign` FOREIGN KEY (`proprietaire_interne_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `installations`
--

LOCK TABLES `installations` WRITE;
/*!40000 ALTER TABLE `installations` DISABLE KEYS */;
INSERT INTO `installations` VALUES (1,'INST-CATH-0017689','Salle Catheterisme 1','CATHETERISME','Brouillon','Haute',1,1,2,'2026-06-09','2026-06-11',NULL,NULL,'Reception salle, controle radioprotection et tests qualite.','2026-06-10 07:37:37','2026-06-12 08:48:29',NULL),(3,'TEST-001','Test Installation','IRM','Brouillon','Basse',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-12 08:21:57','2026-06-12 08:44:26',NULL),(4,'424234m','SALLE A','IRM','Installe','Moyenne',1,1,6,'2026-06-18','2026-07-01','2026-07-03','2026-07-10','JKH','2026-06-12 08:31:04','2026-06-12 08:31:04',NULL),(5,'424234mLK','SALLE A','CATHETERISME','En validation','Haute',1,1,6,'2026-06-18','2026-07-01','2026-07-03','2026-07-10',NULL,'2026-06-12 08:34:50','2026-06-12 08:34:50',NULL),(6,'424234testtest','SALLE A','IRM','Archive','Critique',1,1,6,'2026-06-18','2026-07-01','2026-07-03','2026-07-10',NULL,'2026-06-12 08:45:38','2026-06-12 08:46:41',NULL),(7,'424234ABNEW','SALLE A','CATHETERISME','Installe','Moyenne',1,1,6,'2026-06-18','2026-07-01','2026-07-03','2026-07-10',NULL,'2026-06-17 12:52:55','2026-06-17 12:52:55',NULL);
/*!40000 ALTER TABLE `installations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lien_equipement_installation`
--

DROP TABLE IF EXISTS `lien_equipement_installation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lien_equipement_installation` (
  `installation_id` bigint(20) unsigned NOT NULL,
  `equipement_id` bigint(20) unsigned NOT NULL,
  `role` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  UNIQUE KEY `lien_equipement_installation_unique` (`installation_id`,`equipement_id`,`role`),
  KEY `lien_equipement_installation_equipement_id_foreign` (`equipement_id`),
  CONSTRAINT `lien_equipement_installation_equipement_id_foreign` FOREIGN KEY (`equipement_id`) REFERENCES `equipements` (`id`) ON DELETE CASCADE,
  CONSTRAINT `lien_equipement_installation_installation_id_foreign` FOREIGN KEY (`installation_id`) REFERENCES `installations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lien_equipement_installation`
--

LOCK TABLES `lien_equipement_installation` WRITE;
/*!40000 ALTER TABLE `lien_equipement_installation` DISABLE KEYS */;
INSERT INTO `lien_equipement_installation` VALUES (4,2,'secondaire','2026-06-12 08:31:04','2026-06-12 08:31:04'),(5,1,'secondaire','2026-06-12 08:34:50','2026-06-12 08:34:50'),(7,7,'secondaire','2026-06-17 12:52:55','2026-06-17 12:52:55');
/*!40000 ALTER TABLE `lien_equipement_installation` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_06_04_000000_create_clients_table',1),(5,'2026_06_05_103946_create_installations_table',1),(6,'2026_06_08_093401_create_historique_statut_installations_table',1),(7,'2026_06_08_093402_create_equipements_table',1),(8,'2026_06_08_093402_create_lien_equipement_installation_table',1),(9,'2026_06_08_093402_create_sous_equipements_table',1),(10,'2026_06_08_093403_create_profil_cat_labs_table',1),(11,'2026_06_08_093420_create_document_installations_table',1),(12,'2026_06_08_101809_create_profil_irms_table',1),(13,'2026_06_10_000001_add_report_files_and_calendar_notes',1),(14,'2026_06_10_000002_expand_cathlab_profile_prd_fields',2),(16,'2026_06_10_000001_add_role_to_users_table',3),(17,'2026_06_17_105510_add_cathlab_readiness_fields_to_profil_cat_labs_table',4),(18,'2026_06_17_124724_make_profil_cat_labs_optional_fields_nullable',5),(19,'2026_06_17_130152_make_equipements_modalite_id_nullable',6),(20,'2026_06_19_101735_schemachange',7),(21,'2026_06_19_101755_schema_change',7);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `profil_cat_labs`
--

DROP TABLE IF EXISTS `profil_cat_labs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `profil_cat_labs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `installation_id` bigint(20) unsigned NOT NULL,
  `departement` varchar(255) DEFAULT NULL,
  `batiment` varchar(255) DEFAULT NULL,
  `etage` varchar(255) DEFAULT NULL,
  `systeme_angiographie` varchar(255) NOT NULL,
  `station_controle` varchar(255) DEFAULT NULL,
  `radioprotection` varchar(255) NOT NULL,
  `alimentation` varchar(255) DEFAULT NULL,
  `reseau` varchar(255) DEFAULT NULL,
  `ventilation` varchar(255) DEFAULT NULL,
  `protection_murale` varchar(255) DEFAULT NULL,
  `stockage_consommables` varchar(255) DEFAULT NULL,
  `injecteur` varchar(255) DEFAULT NULL,
  `moniteurs` varchar(255) DEFAULT NULL,
  `controle_acces` tinyint(1) NOT NULL DEFAULT 0,
  `signalisation_rayonnement` varchar(255) DEFAULT NULL,
  `conformite_salle_interventionnelle` varchar(255) DEFAULT NULL,
  `dispositifs_securite` varchar(255) DEFAULT NULL,
  `table_patient` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `angio_manufacturer` varchar(255) DEFAULT NULL,
  `angio_model` varchar(255) DEFAULT NULL,
  `angio_serial` varchar(255) DEFAULT NULL,
  `radiation_shielding_status` enum('conforme','a_verifier','non_conforme') DEFAULT NULL,
  `lead_glass_status` enum('conforme','a_verifier','non_conforme') DEFAULT NULL,
  `ceiling_support_status` enum('conforme','a_verifier','non_conforme') DEFAULT NULL,
  `emergency_equipment_status` enum('conforme','a_verifier','non_conforme') DEFAULT NULL,
  `access_control_status` enum('conforme','a_verifier','non_conforme') DEFAULT NULL,
  `dose_monitoring_available` tinyint(1) NOT NULL DEFAULT 0,
  `hvac_info` varchar(255) DEFAULT NULL,
  `acceptance_test_status` enum('conforme','a_verifier','non_conforme') DEFAULT NULL,
  `installation_date` date DEFAULT NULL,
  `warranty_end_date` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `profil_cat_labs_installation_id_unique` (`installation_id`),
  CONSTRAINT `profil_cat_labs_installation_id_foreign` FOREIGN KEY (`installation_id`) REFERENCES `installations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profil_cat_labs`
--

LOCK TABLES `profil_cat_labs` WRITE;
/*!40000 ALTER TABLE `profil_cat_labs` DISABLE KEYS */;
INSERT INTO `profil_cat_labs` VALUES (1,1,'AAA','AAA','34','Azurion 7 C20','AZERTI','Controle plombage conforme','4','6','9','FGH','87','Injecteur Medrad Mark 7','2 moniteurs salle + 1 console',1,'HK','KL','JH','Table flottante motorisee','2026-06-10 07:37:37','2026-06-11 17:32:53',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,NULL),(2,5,'AAA','AAA','34','Azurion 7 C20','AZERTI','Controle plombage conforme','4','6','9','FGH','87','Injecteur Medrad Mark 7','2 moniteurs salle + 1 console',1,'HK','KL','JH','Table flottante motorisee','2026-06-12 08:34:50','2026-06-12 08:34:50',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,NULL),(3,7,'AAA','AAA','34','Azurion 7 C20','AZERTI','Controle plombage conforme','4','6','9','FGH','87','Injecteur Medrad Mark 7','2 moniteurs salle + 1 console',1,'HK','KL','JH','Table flottante motorisee','2026-06-17 12:52:55','2026-06-17 12:52:55',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `profil_cat_labs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `profil_irms`
--

DROP TABLE IF EXISTS `profil_irms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `profil_irms` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `installation_id` bigint(20) unsigned NOT NULL,
  `champ_magnetique` varchar(255) DEFAULT NULL,
  `blindage` varchar(255) DEFAULT NULL,
  `atelier` varchar(255) DEFAULT NULL,
  `confinement_ferromagnetique` tinyint(1) NOT NULL DEFAULT 0,
  `arret_urgence` tinyint(1) NOT NULL DEFAULT 0,
  `batiment` varchar(255) DEFAULT NULL,
  `etage` varchar(255) DEFAULT NULL,
  `zone` varchar(255) DEFAULT NULL,
  `zone_controlee` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `profil_irms_installation_id_unique` (`installation_id`),
  CONSTRAINT `profil_irms_installation_id_foreign` FOREIGN KEY (`installation_id`) REFERENCES `installations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profil_irms`
--

LOCK TABLES `profil_irms` WRITE;
/*!40000 ALTER TABLE `profil_irms` DISABLE KEYS */;
INSERT INTO `profil_irms` VALUES (3,3,'test','test',NULL,0,0,'test','test','test',0,'2026-06-12 08:24:35','2026-06-12 08:24:35'),(4,4,'1.5T','RF','JJK',0,0,'JHK','8','ZONE CONTROLEE',1,'2026-06-12 08:31:04','2026-06-12 08:31:04'),(5,6,'1.5T','RF','JJK',0,0,'JHK','8','ZONE CONTROLEE',0,'2026-06-12 08:45:38','2026-06-12 08:45:38');
/*!40000 ALTER TABLE `profil_irms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('296ycG6MwnaaCunfD1i0rpqkQzxVzSSMqCxOZsLY',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiT0lUU2hwZDNEWGpWT0NLWlVidks2eVlvVUhEVjIzcWdsaWFMeTRZYiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9pbnN0YWxsYXRpb25zIjtzOjU6InJvdXRlIjtzOjE5OiJpbnN0YWxsYXRpb25zLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1781864415);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sous_equipements`
--

DROP TABLE IF EXISTS `sous_equipements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sous_equipements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `identifiant` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `marque` varchar(255) NOT NULL,
  `modele` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `equipement_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sous_equipements_equipement_id_foreign` (`equipement_id`),
  CONSTRAINT `sous_equipements_equipement_id_foreign` FOREIGN KEY (`equipement_id`) REFERENCES `equipements` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sous_equipements`
--

LOCK TABLES `sous_equipements` WRITE;
/*!40000 ALTER TABLE `sous_equipements` DISABLE KEYS */;
INSERT INTO `sous_equipements` VALUES (1,'SE-MON-001','Moniteur salle','Philips','FlexVision','Moniteur rattache au systeme principal',1,'2026-06-10 07:37:37','2026-06-10 07:37:37',NULL),(2,'AJKJ23','Systeme angiographie principal','Philips','Azurion 7','SJDJ',2,'2026-06-12 07:14:38','2026-06-12 07:14:38',NULL);
/*!40000 ALTER TABLE `sous_equipements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'biomedical',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Biomedical Demo','biomedical@example.com','2026-06-10 07:37:36','$2y$12$TBY9361q7Xil1ZSoS2vnrO6UTfi8CxAXzjhAuUbzgPcFBshxSlcry','biomedical','TnvSbfShBo','2026-06-10 07:37:37','2026-06-10 07:37:37');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-06-19 11:55:37

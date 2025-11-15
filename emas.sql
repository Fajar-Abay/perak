/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.8.3-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: emas
-- ------------------------------------------------------
-- Server version	11.8.3-MariaDB-0+deb13u1 from Debian

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
set autocommit=0;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `hargas`
--

DROP TABLE IF EXISTS `hargas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `hargas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kategori_id` varchar(255) NOT NULL,
  `gram` varchar(255) NOT NULL,
  `harga_beli` double NOT NULL,
  `harga_jual` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hargas`
--

LOCK TABLES `hargas` WRITE;
/*!40000 ALTER TABLE `hargas` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `hargas` VALUES
(1,'1','10',100000,400000,'2025-11-11 17:15:50','2025-11-13 10:27:24'),
(3,'1','1',10000,20000,'2025-11-11 17:57:58','2025-11-11 17:57:58');
/*!40000 ALTER TABLE `hargas` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
set autocommit=0;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
set autocommit=0;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `kategoris`
--

DROP TABLE IF EXISTS `kategoris`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kategoris` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategoris`
--

LOCK TABLES `kategoris` WRITE;
/*!40000 ALTER TABLE `kategoris` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `kategoris` VALUES
(1,'mas muda','2025-11-11 17:14:08','2025-11-11 17:14:08'),
(2,'emas tua','2025-11-11 18:34:29','2025-11-11 18:34:29');
/*!40000 ALTER TABLE `kategoris` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
set autocommit=0;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2025_11_11_044643_create_kategoris_table',1),
(5,'2025_11_11_081550_create_hargas_table',1),
(6,'2025_11_11_081608_create_riwayats_table',1),
(7,'2025_11_11_094647_create_products_table',1),
(16,'2025_11_12_024346_create_orders_table',2),
(17,'2025_11_12_024804_create_order_items_table',2),
(19,'2025_11_14_031527_create_pembayarans_table',3),
(21,'2025_11_14_083348_create_profiles_table',4);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `harga` int(11) NOT NULL,
  `qr_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `order_items` VALUES
(1,1,1,400000,'qrcodes/items/order_1_item_1.png','2025-11-13 12:26:03','2025-11-13 12:26:05'),
(2,1,1,400000,'qrcodes/items/order_1_item_2.png','2025-11-13 12:26:05','2025-11-13 12:26:06'),
(3,1,2,400000,'qrcodes/items/order_1_item_3.png','2025-11-13 12:26:06','2025-11-13 12:26:08'),
(4,2,2,400000,'qrcodes/items/order_2_item_4.png','2025-11-13 12:27:41','2025-11-13 12:27:43'),
(5,2,2,400000,'qrcodes/items/order_2_item_5.png','2025-11-13 12:27:43','2025-11-13 12:27:45'),
(6,2,1,400000,'qrcodes/items/order_2_item_6.png','2025-11-13 12:27:45','2025-11-13 12:27:46'),
(7,3,1,400000,'qrcodes/items/order_3_item_7.png','2025-11-13 12:32:08','2025-11-13 12:32:09'),
(8,3,1,400000,'qrcodes/items/order_3_item_8.png','2025-11-13 12:32:09','2025-11-13 12:32:11'),
(9,3,2,400000,'qrcodes/items/order_3_item_9.png','2025-11-13 12:32:11','2025-11-13 12:32:12'),
(10,4,2,400000,'qrcodes/items/order_4_item_10.png','2025-11-14 00:53:05','2025-11-14 00:53:06'),
(11,4,2,400000,'qrcodes/items/order_4_item_11.png','2025-11-14 00:53:06','2025-11-14 00:53:07'),
(12,9,3,20000,'qrcodes/items/order_9_item_12.png','2025-11-14 07:35:34','2025-11-14 07:35:36'),
(13,9,3,20000,'qrcodes/items/order_9_item_13.png','2025-11-14 07:35:36','2025-11-14 07:35:37'),
(14,9,1,400000,'qrcodes/items/order_9_item_14.png','2025-11-14 07:35:37','2025-11-14 07:35:39'),
(15,10,4,400000,'qrcodes/items/order_10_item_15.png','2025-11-14 11:16:21','2025-11-14 11:16:22'),
(16,10,4,400000,'qrcodes/items/order_10_item_16.png','2025-11-14 11:16:22','2025-11-14 11:16:24'),
(17,10,1,400000,'qrcodes/items/order_10_item_17.png','2025-11-14 11:16:24','2025-11-14 11:16:25'),
(18,10,3,20000,'qrcodes/items/order_10_item_18.png','2025-11-14 11:16:25','2025-11-14 11:16:26');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `no_hp` varchar(255) NOT NULL,
  `qr_customer_path` varchar(255) DEFAULT NULL,
  `status` enum('pending','proses','selesai') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `orders` VALUES
(1,'dawda','1234567890qwertyuio','dawda@example.com','089123456789',NULL,'pending','2025-11-13 12:26:03','2025-11-13 12:26:03'),
(2,'fajar','afghjkl;eadwsbnm','fajar@example.com','089877788',NULL,'selesai','2025-11-13 12:27:41','2025-11-14 00:38:31'),
(3,'fajar','qrwtyuiowpdhcsjakp','fajar@example.com','089456789','qrcodes/customers/order_3_customer.png','pending','2025-11-13 12:32:08','2025-11-14 00:38:26'),
(4,'bayu','qwertyuiop[asdfhjklzxcvbnm,','bayu@example.com','089234567890','qrcodes/customers/order_4_customer.png','selesai','2025-11-14 00:53:05','2025-11-14 00:56:54'),
(9,'fajar','wertyuiopdfghjkl','fajar@example.com','08934567890','qrcodes/customers/order_9_customer.png','selesai','2025-11-14 07:35:34','2025-11-14 09:27:44'),
(10,'putri faiqah salma','jatihurip','putricantik@gmail.com','089786756464','qrcodes/customers/order_10_customer.png','selesai','2025-11-14 11:16:21','2025-11-14 11:17:47');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
set autocommit=0;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `pembayarans`
--

DROP TABLE IF EXISTS `pembayarans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pembayarans` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `metode_pembayaran` varchar(255) NOT NULL,
  `nominal` int(11) NOT NULL,
  `bukti_pembayaran` varchar(255) NOT NULL,
  `kode_pembayaran` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pembayarans_kode_pembayaran_unique` (`kode_pembayaran`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pembayarans`
--

LOCK TABLES `pembayarans` WRITE;
/*!40000 ALTER TABLE `pembayarans` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `pembayarans` VALUES
(1,9,'transfer',440000,'bukti_pembayaran/Dz8MTmpA8HHAdLafMhsht4qlDjaiswlOzqIfpwu6.png','Order001','2025-11-14 08:43:48','2025-11-14 08:43:48'),
(2,9,'transfer',440000,'bukti_pembayaran/MEhXxkcATE1dEG0PBIIcrqpTnnTf3V25OEsTDuNq.jpg','Order002','2025-11-14 08:43:57','2025-11-14 08:43:57'),
(3,9,'transfer',440000,'bukti_pembayaran/XNekE5WGUqbHFjtIjrvdLUSdTRhtXcnIUNsQPYbY.jpg','Order003','2025-11-14 08:44:31','2025-11-14 08:44:31'),
(4,9,'transfer',440000,'bukti_pembayaran/7OnEVVIIe3wfX8jfNxoqNBU4zOUfYB4jredyAhRP.jpg','Order004','2025-11-14 08:44:40','2025-11-14 08:44:40'),
(5,10,'transfer',1220000,'bukti_pembayaran/e6ad1746WFW2DxpYsQuLTrgEPXZVThRmN46XZfDz.jpg','Order005','2025-11-14 11:17:08','2025-11-14 11:17:08');
/*!40000 ALTER TABLE `pembayarans` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `harga_id` bigint(20) unsigned NOT NULL,
  `stok` varchar(255) NOT NULL,
  `kategori_id` varchar(255) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `products` VALUES
(1,'mas lover',1,'20','1','dadwa','produk/9cU9Vq5j3jZ5zzvFdC1pA7YZFppDjPuTLvyYAxGe.jpg','2025-11-11 17:17:47','2025-11-11 17:17:47'),
(2,'1000',1,'0','1','awaw','produk/YwBcJmkX37kmeA6ngoIgyAcYvQ5hyNwgPCUvxxK5.jpg','2025-11-11 17:34:43','2025-11-14 01:06:27'),
(3,'adwa',3,'5','1','adaww','produk/819uZ56R4HyHC9sjgFP6y14Oa2bBa0aiVX99AyvP.jpg','2025-11-11 17:58:26','2025-11-11 17:58:26'),
(4,'emas 10g',1,'10','2','mas asli','produk/6XrqRRcsxcyPm4REO9jeG3Ew3rz1fumzRspHeuyq.jpg','2025-11-14 07:43:22','2025-11-14 07:43:22');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `profiles`
--

DROP TABLE IF EXISTS `profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `profiles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `tentang_kami` varchar(255) NOT NULL,
  `logo` varchar(255) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `no_hp` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profiles`
--

LOCK TABLES `profiles` WRITE;
/*!40000 ALTER TABLE `profiles` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `profiles` VALUES
(1,'Nama Perusahaan','Deskripsi singkat perusahaan.','1763110895_6916efefc709d.jpg','Jl. Contoh No. 123','contact@contoh.com','1234567890','2025-11-14 13:53:28','2025-11-14 14:01:35');
/*!40000 ALTER TABLE `profiles` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `riwayats`
--

DROP TABLE IF EXISTS `riwayats`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `riwayats` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `harga_id` bigint(20) unsigned NOT NULL,
  `harga_beli` double NOT NULL,
  `harga_jual` double NOT NULL,
  `tanggal` date NOT NULL,
  `bulan` int(11) NOT NULL,
  `tahun` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `riwayats_harga_id_foreign` (`harga_id`),
  CONSTRAINT `riwayats_harga_id_foreign` FOREIGN KEY (`harga_id`) REFERENCES `hargas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `riwayats`
--

LOCK TABLES `riwayats` WRITE;
/*!40000 ALTER TABLE `riwayats` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `riwayats` VALUES
(2,3,10000,20000,'2025-11-11',11,2025,'2025-11-11 17:57:58','2025-11-11 17:57:58'),
(3,1,95398,295836,'2025-11-06',11,2025,'2025-11-11 18:11:08','2025-11-11 18:11:08'),
(4,1,98303,303691,'2025-11-07',11,2025,'2025-11-11 18:11:08','2025-11-11 18:11:08'),
(5,1,99377,293279,'2025-11-08',11,2025,'2025-11-11 18:11:08','2025-11-11 18:11:08'),
(6,1,97774,309224,'2025-11-09',11,2025,'2025-11-11 18:11:08','2025-11-11 18:11:08'),
(7,1,101965,306324,'2025-11-10',11,2025,'2025-11-11 18:11:08','2025-11-11 18:11:08'),
(8,1,104986,309676,'2025-11-11',11,2025,'2025-11-11 18:11:08','2025-11-11 18:11:08'),
(9,1,95000,290000,'2025-08-15',8,2025,'2025-11-11 18:19:33','2025-11-11 18:19:33'),
(10,1,97000,295000,'2025-09-15',9,2025,'2025-11-11 18:19:33','2025-11-11 18:19:33'),
(11,1,99000,298000,'2025-10-15',10,2025,'2025-11-11 18:19:33','2025-11-11 18:19:33'),
(12,1,95000,290000,'2025-01-15',1,2025,'2025-11-11 18:21:22','2025-11-11 18:21:22'),
(13,1,97000,295000,'2025-02-15',2,2025,'2025-11-11 18:21:22','2025-11-11 18:21:22'),
(14,1,99000,298000,'2025-03-15',3,2025,'2025-11-11 18:21:22','2025-11-11 18:21:22'),
(15,1,105000,312000,'2025-04-15',4,2025,'2025-11-11 18:21:22','2025-11-11 18:21:22'),
(16,1,100000,300000,'2025-11-13',11,2025,'2025-11-13 10:27:24','2025-11-13 10:27:24');
/*!40000 ALTER TABLE `riwayats` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
set autocommit=0;
INSERT INTO `sessions` VALUES
('bTx9aRrsxQnSfi6d8qKLk8YKAXqZ5ssklpe1S8VT',6,'127.0.0.1','Mozilla/5.0 (X11; Linux x86_64; rv:140.0) Gecko/20100101 Firefox/140.0','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiUnV2VFMzM05pSDIxQ2tac21JMGYwZ3kxNFI5cURPTkkyMTY2TURxMSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi9wcm9maWxlIjtzOjU6InJvdXRlIjtzOjEzOiJhZG1pbi5wcm9maWxlIjt9czozOiJ1cmwiO2E6MDp7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjY7fQ==',1763114391);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `users` VALUES
(4,'cas','cas@gmail.com',NULL,'$2y$12$B/oc0iVv3u./a.LL.ESCRu9JFGHIZQxp8G4CXwcTGvWdGQ5TfbaYy',NULL,'2025-11-14 14:43:52','2025-11-14 14:43:52'),
(6,'Admin','admin@gmail.com',NULL,'$2y$12$SPsNFZGmaYzt9zMGGkShwefFLf.TY9gN/LskElZLsgI5w.JQnpz/K',NULL,'2025-11-14 14:47:18','2025-11-14 14:49:46');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
commit;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2025-11-14  5:02:38


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `tugas_rekayasa_web` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `tugas_rekayasa_web`;
DROP TABLE IF EXISTS `artikels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `artikels` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ringkasan` text COLLATE utf8mb4_unicode_ci,
  `isi` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `artikels_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `artikels` WRITE;
/*!40000 ALTER TABLE `artikels` DISABLE KEYS */;
INSERT INTO `artikels` VALUES (1,'5 Tanda Laptopmu Butuh Deep Clean Segera','5-tanda-laptopmu-butuh-deep-clean-segera','Tips & Trik','Laptop panas, kipas berisik, dan performa menurun bisa jadi tandanya debu sudah menumpuk di dalam.','Laptop yang jarang dibersihkan bagian dalamnya lama-lama bermasalah. Berikut lima tanda paling umum:\n\n1. Suhu processor sering di atas 80 derajat Celsius walau dipakai ringan.\n2. Kipas berputar kencang dan berisik hampir setiap saat.\n3. Performa menurun karena thermal throttling.\n4. Keyboard dan lubang angin terlihat kusam karena debu menumpuk.\n5. Laptop mati sendiri saat dipakai berat.\n\nJika dua tanda atau lebih muncul, sebaiknya laptopmu langsung kami periksa. Deep clean rutin setiap 6 sampai 12 bulan membuat perangkat jauh lebih awet.',NULL,'publikasi','2026-12-07 02:03:00','2026-12-07 02:03:00','2026-12-07 02:03:00'),(2,'Kapan Sebaiknya Ganti Thermal Paste?','kapan-sebaiknya-ganti-thermal-paste','Tips & Trik','Thermal paste yang mengering membuat panas processor tidak tersalurkan sempurna ke heatsink.','Thermal paste adalah penghubung panas antara processor dan heatsink. Seiring waktu, kualitasnya menurun.\n\nUmumnya thermal paste perlu diganti setiap 1 sampai 2 tahun, atau lebih cepat untuk laptop yang dipakai harian untuk kerja berat. Setelah penggantian, suhu processor bisa turun 10 sampai 20 derajat Celsius.\n\nDi Fuadi Tech Care, penggantian thermal paste sekaligus pembersihan kipas dan heatsink dikerjakan dengan pasta berkualitas dan disertai garansi.',NULL,'publikasi','2026-12-07 02:03:00','2026-12-07 02:03:00','2026-12-07 02:03:00'),(3,'Upgrade SSD: Perubahan Paling Terasa untuk Laptop Lama','upgrade-ssd-perubahan-paling-terasa-untuk-laptop-lama','Promo & Info','Booting hitungan detik dan aplikasi terbuka jauh lebih cepat hanya dengan berpindah ke SSD.','Masih memakai HDD? Inilah penyebab utama laptop terasa lambat.\n\nMengganti HDD dengan SSD NVMe atau SATA membuat waktu booting turun dari menit menjadi detik. Aplikasi berat seperti browser dengan banyak tab juga terasa jauh lebih responsif.\n\nKami menyediakan jasa pemasangan SSD sekaligus pemindahan data lama tanpa perlu instal ulang. Datamu aman, kerjaanmu tidak terganggu.',NULL,'publikasi','2026-12-07 02:03:00','2026-12-07 02:03:00','2026-12-07 02:03:00');
/*!40000 ALTER TABLE `artikels` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `galeris`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `galeris` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `galeris` WRITE;
/*!40000 ALTER TABLE `galeris` DISABLE KEYS */;
INSERT INTO `galeris` VALUES (1,'Deep Clean Keyboard','Cleaning','Membongkar dan membersihkan sela keyboard satu per satu.','gambar/galeri/cuci-keyboard.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(2,'Ganti Thermal Paste','Hardware','Mengganti pasta thermal lama yang sudah mengering.','gambar/galeri/ganti-thermal-paste.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(3,'Upgrade SSD','Hardware','Pemasangan SSD NVMe untuk booting lebih cepat.','gambar/galeri/upgrade-ssd.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(4,'Instal Ulang Sistem','Software','Pemasangan ulang OS beserta driver resmi.','gambar/galeri/instal-ulang-os.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(5,'Perbaikan Engsel','Hardware','Engsel patah diperkuat dan dirapikan kembali.','gambar/galeri/repair-body-laptop.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(6,'Cuci Casing','Cleaning','Casing dibersihkan dengan cairan khusus anti gores.','gambar/galeri/ganti-housing-smartphone.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(7,'Ganti Baterai','Hardware','Penggantian baterai original dengan pengujian siklus.','gambar/galeri/ganti-baterai-laptop.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(8,'Recovery Data','Software','Menyelamatkan data dari drive yang bermasalah.','gambar/galeri/recovery-data.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(9,'Ganti LCD Smartphone','Hardware','Pemasangan LCD baru dengan hasil tanpa celah.','gambar/galeri/ganti-lcd-smartphone.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(10,'Servis Kipas & Heatsink','Cleaning','Membersihkan kipas dan heatsink dari tumpukan debu.','gambar/galeri/servis-kipas-heatsink.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(11,'Upgrade RAM','Hardware','Menambah kapasitas RAM sesuai kebutuhan kerja.','gambar/galeri/upgrade-ram.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(12,'Tune-up & Optimasi','Software','Membersihkan bloatware dan menyetel ulang performa.','gambar/galeri/tune-up-optimasi.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00');
/*!40000 ALTER TABLE `galeris` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `layanans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `layanans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `durasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `layanans` WRITE;
/*!40000 ALTER TABLE `layanans` DISABLE KEYS */;
INSERT INTO `layanans` VALUES (1,'Cuci Keyboard','Deskripsi uji coba update layanan',35000.00,'2 jam','hardware','gambar/layanan/cuci-keyboard.jpg','2026-12-07 02:03:00','2026-12-07 02:22:26'),(2,'Ganti Thermal Paste','Mengganti pasta thermal yang sudah mengering agar suhu processor kembali adem.',50000.00,'45 menit','hardware','gambar/layanan/ganti-thermal-paste.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(3,'Upgrade RAM','Menambah kapasitas memori supaya multitasking dan aplikasi berat berjalan lancar.',100000.00,'1 jam','hardware','gambar/layanan/upgrade-ram.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(4,'Upgrade SSD','Memasang SSD NVMe/SATA agar booting dan buka aplikasi terasa jauh lebih cepat.',100000.00,'1 jam','hardware','gambar/layanan/upgrade-ssd.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(5,'Ganti Baterai Laptop','Penggantian baterai yang sudah drop, lengkap dengan pengujian siklus pengisian.',100000.00,'1 jam','hardware','gambar/layanan/ganti-baterai-laptop.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(6,'Repair Body Laptop','Perbaikan body, engsel, atau casing yang retak dan patah agar rapi kembali.',150000.00,'2 jam','hardware','gambar/layanan/repair-body-laptop.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(7,'Ganti Layar Laptop','Penggantian LCD/LED laptop yang pecah atau bergaris dengan panel berkualitas.',200000.00,'2 jam','hardware','gambar/layanan/ganti-layar-laptop.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(8,'Servis Kipas & Heatsink','Membersihkan kipas dan heatsink dari tumpukan debu penyebab panas berlebih.',75000.00,'1 jam','hardware','gambar/layanan/servis-kipas-heatsink.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(9,'Ganti Housing Smartphone','Penggantian full housing smartphone agar tampilan kembali mulus seperti baru.',50000.00,'45 menit','hardware','gambar/layanan/ganti-housing-smartphone.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(10,'Ganti LCD Smartphone','Pemasangan LCD baru dengan hasil tanpa celah, tersedia pilihan ori maupun KW.',175000.00,'1 jam','hardware','gambar/layanan/ganti-lcd-smartphone.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(11,'Instal Ulang OS','Pasang ulang sistem operasi beserta driver resmi, bersih tanpa sampah bawaan.',75000.00,'1 jam','software','gambar/layanan/instal-ulang-os.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(12,'Flash BIOS','Memperbarui firmware BIOS untuk kompatibilitas dan stabilitas perangkat.',50000.00,'45 menit','software','gambar/layanan/flash-bios.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(13,'Custom ROM Smartphone','Memasang custom ROM agar performa dan fitur smartphone lebih segar.',50000.00,'45 menit','software','gambar/layanan/custom-rom-smartphone.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(14,'Root Smartphone','Akses penuh ke sistem Android untuk kebutuhan aplikasi dan kustomisasi lanjutan.',50000.00,'45 menit','software','gambar/layanan/root-smartphone.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(15,'Recovery Data','Menyelamatkan data penting dari drive atau memori yang bermasalah.',125000.00,'2 jam','software','gambar/layanan/recovery-data.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00'),(16,'Tune-up & Optimasi','Membersihkan bloatware dan menyetel ulang performa agar perangkat kembali ngebut.',60000.00,'45 menit','software','gambar/layanan/tune-up-optimasi.jpg','2026-12-07 02:03:00','2026-12-07 02:03:00');
/*!40000 ALTER TABLE `layanans` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_10_08_125252_create_layanans_table',1),(5,'2026_10_12_074607_create_pesans_table',1),(6,'2026_12_01_000001_create_artikels_table',1),(7,'2026_12_01_000002_create_galeris_table',1),(8,'2026_12_01_000003_create_profil_perusahaans_table',1),(9,'2026_12_01_000004_make_layanans_gambar_nullable',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `pesans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pesans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `perangkat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pesan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baru',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `pesans` WRITE;
/*!40000 ALTER TABLE `pesans` DISABLE KEYS */;
INSERT INTO `pesans` VALUES (1,'fitran','rraflich@gmail.com','085643584675',NULL,'panas banget kalo nyala','baru','2026-10-12 01:46:03','2026-10-12 01:46:03');
/*!40000 ALTER TABLE `pesans` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `profil_perusahaans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `profil_perusahaans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tagline` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telepon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jam_operasional` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `profil_perusahaans` WRITE;
/*!40000 ALTER TABLE `profil_perusahaans` DISABLE KEYS */;
INSERT INTO `profil_perusahaans` VALUES (1,'Fuadi Tech Care','Service & Maintenance — cepat, rapi, dan bergaransi.','Fuadi Tech Care adalah jasa cleaning & perawatan laptop dan smartphone. Kami menangani berbagai merk perangkat dengan teknisi berpengalaman dan peralatan profesional. Setiap pekerjaan bergaransi hingga 30 hari.','Jl. Pean No. 1, Kota Tangerang, Banten, Indonesia','0851-7171-8105','fuaditechcare@gmail.com','6285171718105','https://instagram.com/fithranfuadi','Senin – Sabtu, 09.00 – 17.00 WIB',NULL,'2026-12-07 02:03:00','2026-12-07 02:03:00');
/*!40000 ALTER TABLE `profil_perusahaans` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('3wiR4XFhNancEkbW6lNWxpnWLhKmsFyN2Vrg2TJk',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJZb2FDWFRwNzFsVloyVTVRNXI4ZDYwQ0VXV0M3WWZqZDE0RlJTNlFpIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==',1796635788);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin Fuadi Tech Care','admin@fuaditechcare.com',NULL,'$2y$12$ByeMK252USvdgyasNeoy7OVdZIbFH/ZC22g8/ueNBlywCn1SWb2BW',NULL,'2026-12-07 02:03:00','2026-12-07 02:03:00');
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


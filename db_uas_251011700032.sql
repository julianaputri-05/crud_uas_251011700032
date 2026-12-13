-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 13, 2026 at 05:31 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_uas_251011700032`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('saung-lembayung-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:1;', 1797180427),
('saung-lembayung-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1797180427;', 1797180427);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint UNSIGNED NOT NULL,
  `whatsapp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `instagram` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `google_maps` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telepon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jam_buka_weekday` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jam_buka_weekend` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `whatsapp`, `instagram`, `google_maps`, `alamat`, `email`, `telepon`, `jam_buka_weekday`, `jam_buka_weekend`, `created_at`, `updated_at`) VALUES
(1, '083835743695', 'https://www.instagram.com/saungkuringsholehiskandar?lqvp=MWdwbnk1Z25lNTl5Zg==', '[GANTI_DENGAN_LINK_GOOGLE_MAPS]', 'Jl. Raya Parahyangan No. 12, Bandung, Jawa Barat', 'halo@saunglembayung.id', '(022) 700-1234', 'Senin - Jumat: 10.00 - 22.00 WIB', 'Sabtu - Minggu: 09.00 - 23.00 WIB', '2026-12-11 21:55:47', '2026-12-11 21:55:47');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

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
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id_menu` bigint UNSIGNED NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_menu` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` int UNSIGNED NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_rekomendasi` tinyint(1) NOT NULL DEFAULT '0',
  `level_pedas` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id_menu`, `gambar`, `nama_menu`, `kategori`, `harga`, `deskripsi`, `is_rekomendasi`, `level_pedas`, `created_at`, `updated_at`) VALUES
(1, 'menu/ZfbTzJpGh7oQyBX1G80tkyMTGPT2kFuMaPOETw5j.jpg', 'Nasi Liwet Sunda Komplit', 'Makanan Utama', 35000, 'Nasi liwet pulen dimasak dengan santan, serai, dan daun salam, disajikan komplit bersama ayam goreng, tahu, tempe, ikan asin, lalapan, dan sambal dadak segar.', 1, 1, '2026-12-11 21:55:47', '2026-12-13 08:12:49'),
(2, 'menu/lpNHk9GTElOd7F7mL7BwrDlYZ900e4sIDW2V4X2l.jpg', 'Nasi Timbel Komplit', 'Makanan Utama', 32000, 'Nasi hangat dibungkus daun pisang harum, disajikan dengan ayam goreng lengkuas, tahu tempe, sayur asem, lalapan, dan sambal terasi.', 1, 1, '2026-12-11 21:55:47', '2026-12-13 08:15:01'),
(3, 'menu/3ixzK6S8E7bv4DWSZzZoRubZF4cLzj6tfYjGE81t.jpg', 'Ayam Goreng Lengkuas', 'Lauk Pauk', 28000, 'Ayam kampung digoreng renyah dengan taburan serundeng lengkuas berbumbu rempah khas Sunda yang gurih dan wangi.', 1, 0, '2026-12-11 21:55:47', '2026-12-13 08:08:08'),
(4, 'menu/XFpp72qLKydH1foAxSDO8KcFLU0SZB3adbAYsM1s.jpg', 'Gurame Bakar Kecap', 'Lauk Pauk', 65000, 'Ikan gurame segar dibakar perlahan dengan olesan kecap manis pedas, disajikan dengan sambal kecap dan lalapan mentimun.', 1, 2, '2026-12-11 21:55:47', '2026-12-13 08:15:31'),
(5, 'menu/lzb68ZagyAdJlX72bizjtgDiXh26X9obsuDw52is.jpg', 'Pepes Ikan Mas', 'Lauk Pauk', 30000, 'Ikan mas berbumbu rempah komplet, dibungkus daun pisang lalu dikukus dan dibakar hingga bumbu meresap sempurna.', 0, 2, '2026-12-11 21:55:47', '2026-12-13 08:07:29'),
(6, 'menu/UOyT7svZAlgGojcsQfmkRA3mAFw49RPk4uYmHD9f.jpg', 'Sayur Asem Sunda', 'Sayur & Lalap', 15000, 'Sayur asem segar dengan isian labu siam, kacang panjang, jagung manis, melinjo, dan daun melinjo dalam kuah asam yang menyegarkan.', 0, 0, '2026-12-11 21:55:47', '2026-12-13 08:07:42'),
(7, 'menu/Z23IuIZBftxEh6jvSYPDY9q17M8CQNdE2eDcRlNQ.jpg', 'Karedok Leunca', 'Sayur & Lalap', 18000, 'Salad khas Sunda dari sayuran mentah segar seperti kacang panjang, timun, tauge, dan leunca yang disiram bumbu kacang kencur.', 0, 1, '2026-12-11 21:55:47', '2026-12-13 08:06:53'),
(8, 'menu/GiEG4ij8NgKg8k3yB4YtZwpWzdmJdmpkBoHt4rKK.jpg', 'Lalapan Sambal Dadak', 'Sayur & Lalap', 12000, 'Aneka lalapan segar pilihan (timun, kol, kemangi, leunca) disajikan dengan sambal dadak terasi yang ditumbuk dadakan.', 0, 3, '2026-12-11 21:55:47', '2026-12-13 08:05:57'),
(9, 'menu/5h7UbqfwbSG3TUS8XHmT99nk7MXvDY6JJ96NDhCI.jpg', 'Tahu Sumedang Goreng', 'Camilan', 10000, 'Tahu Sumedang asli dengan kulit renyah dan isi lembut kopong, disajikan hangat bersama cabai rawit hijau dan sambal kecap.', 0, 0, '2026-12-11 21:55:47', '2026-12-13 08:06:24'),
(10, 'menu/X2IkzdkqCvmzprmNAYRm4TKJ8l4sV1Quph2Lg1HU.jpg', 'Colenak', 'Camilan', 16000, 'Tape singkong bakar khas Bandung yang dicocol ke dalam saus gula merah kelapa kental, manis legit menggugah selera.', 1, 0, '2026-12-11 21:55:47', '2026-12-13 08:16:04'),
(11, 'menu/ERKCRBO2mkVNeMOYnt7gz5FGbWCWoSIkOacaWRoa.jpg', 'Es Cendol Elizabeth', 'Minuman', 14000, 'Minuman segar cendol tepung beras pandan dengan santan, gula aren cair, dan es serut, manis sejuk khas kaki lima legendaris.', 1, 0, '2026-12-11 21:55:47', '2026-12-13 08:08:34'),
(12, 'menu/CGi3Uh7tp82vLwCjcjCXGc0WDN8Soh07jDPvhFZk.jpg', 'Bandrek Susu Jahe', 'Minuman', 13000, 'Minuman hangat tradisional dari jahe bakar, gula aren, dan susu kental manis dengan aroma rempah kayu manis dan pandan.', 0, 1, '2026-12-11 21:55:47', '2026-12-13 08:08:48'),
(13, 'menu/7yxzi8PakJ4q2J20Zd1DXObZsAwx135C4A9fvicu.jpg', 'Es Goyobod', 'Dessert', 15000, 'Es campur khas Garut berisi hunkwe, alpukat, kelapa muda, dan roti tawar dalam kuah santan gula aren yang creamy.', 0, 0, '2026-12-11 21:55:47', '2026-12-13 08:09:09'),
(14, 'menu/9h2CI2tclipD94vSelSsmcFWckHyaZnuoJXWSsxT.jpg', 'Surabi Oncom', 'Dessert', 12000, 'Surabi adonan tepung beras yang dimasak di tungku tanah liat, topping oncom pedas gurih.', 0, 1, '2026-12-11 21:55:47', '2026-12-13 08:09:42');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_04_04_000003_create_menus_table', 1),
(5, '2026_04_05_000001_create_promo_table', 1),
(6, '2026_04_05_000002_create_ulasan_table', 1),
(7, '2026_12_12_031559_create_contacts_table', 1),
(8, '2026_04_05_000003_add_balasan_admin_to_ulasan_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `promo`
--

CREATE TABLE `promo` (
  `id` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_promo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `diskon_label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `berlaku_sampai` date DEFAULT NULL,
  `is_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promo`
--

INSERT INTO `promo` (`id`, `judul`, `deskripsi`, `gambar`, `kode_promo`, `diskon_label`, `berlaku_sampai`, `is_aktif`, `created_at`, `updated_at`) VALUES
(1, 'Paket Nasi Liwet Saung', 'Paket makan bareng untuk 5 orang dengan 5 porsi Nasi Liwet Sunda Komplit. Harga normal Rp175.000, kini cukup Rp145.000, hemat Rp30.000. Berlaku untuk makan di tempat, selama persediaan masih ada.', 'promo/g2VfpqIFn4iIZbEF7uGJ9i72Q7J7X1ghFftmRsbf.jpg', 'LIWETHEMAT', 'Hemat Rp30.000', '2027-01-12', 1, '2026-12-11 21:55:47', '2026-12-13 09:14:04'),
(2, 'Ngopi Sore Sunda', 'Diskon 20% untuk teman soremu: Es Cendol Elizabeth dari Rp14.000 jadi Rp11.200, Bandrek Susu Jahe dari Rp13.000 jadi Rp10.400, dan Colenak dari Rp16.000 jadi Rp12.800. Berlaku setiap hari pukul 14.00 sampai 17.00 WIB.', 'promo/C3uGYss7k3rZOnaDwKiWqjoSEnXfDTamEFPu4FjH.jpg', 'SOREMANIS', 'Diskon 20%', '2026-12-27', 1, '2026-12-11 21:55:47', '2026-12-13 09:14:04'),
(3, 'Paket Sambal Dadak', 'Beli 2 porsi menu utama apa saja, gratis 1 Lalapan Sambal Dadak senilai Rp12.000. Contoh: 2 Nasi Liwet Sunda Komplit seharga Rp70.000 sudah termasuk bonus sambal dadak dan lalapan. Berlaku untuk makan di tempat dan tidak dapat digabung dengan promo lain.', 'promo/BPHfrzoP4HQElypZQuxMAt8aNfhhqByRQpGmwlbB.jpg', 'DADAKSEGAR', 'Beli 2 Gratis 1', '2027-01-27', 1, '2026-12-11 21:55:47', '2026-12-13 09:14:04'),
(4, 'Weekend Keluarga', 'Diskon 15% untuk total transaksi minimal Rp150.000 setiap Sabtu dan Minggu. Contoh: Gurame Bakar Kecap Rp65.000, 2 Nasi Liwet Sunda Komplit Rp70.000, dan Sayur Asem Sunda Rp15.000 (total Rp150.000) cukup dibayar Rp127.500, hemat Rp22.500.', 'promo/ujlZ2vp5ftN6q2CEybmyEt1RZjDv6uVPdxEYoxZc.jpg', 'KELUARGASUNDA', 'Diskon 15%', '2027-02-11', 1, '2026-12-11 21:55:47', '2026-12-13 09:14:04');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('0zYdKt2IzQUJuS9e2u1Q3ACSG8AJgBK8j9BWc1Td', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiWkVjdkJZcTNuVVlGa2JHTmhIMnllcE5LTkJLSFJNM3dHOGZPSXF4VCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9tZW51IjtzOjU6InJvdXRlIjtzOjE2OiJhZG1pbi5tZW51LmluZGV4Ijt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiOGY4ZTNmYmI5MmI4ZWRhMjNkOGQ2MzE2NjNkMWNiOGU3NDUyZTQyYjhhMWRmN2EzYWM0ZTE1MjE3MjdmYjVjNyI7fQ==', 1797182989),
('lkcvhuz1TPE36jGXolN5ggUPhhduvv8W2g5eQLr4', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.150.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZ3E4TUZsWmVYRmJKVWtMcXBJMWdsQXBqN2xXdkJZUTdQTkt6MzNRSyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1797175812);

-- --------------------------------------------------------

--
-- Table structure for table `ulasan`
--

CREATE TABLE `ulasan` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_pelanggan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` tinyint UNSIGNED NOT NULL,
  `komentar` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_tampil` tinyint(1) NOT NULL DEFAULT '1',
  `balasan_admin` text COLLATE utf8mb4_unicode_ci,
  `dibalas_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ulasan`
--

INSERT INTO `ulasan` (`id`, `nama_pelanggan`, `rating`, `komentar`, `is_tampil`, `balasan_admin`, `dibalas_pada`, `created_at`, `updated_at`) VALUES
(1, 'Rina Marlina', 5, 'Nasi liwetnya wangi banget, sambal dadaknya segar. Suasananya bikin betah kayak makan di kampung sendiri.', 1, NULL, NULL, '2026-12-11 21:55:47', '2026-12-11 21:55:47'),
(2, 'Dedi Saputra', 5, 'Ayam bakarnya empuk dan bumbunya meresap. Porsi pas, harga masih ramah di kantong.', 1, NULL, NULL, '2026-12-11 21:55:47', '2026-12-11 21:55:47'),
(3, 'Ayu Puspita', 4, 'Tempatnya nyaman buat kumpul keluarga. Es cendolnya manisnya pas, segar banget siang-siang.', 1, NULL, NULL, '2026-12-11 21:55:47', '2026-12-11 21:55:47'),
(4, 'Fajar Ramdani', 5, 'Suka sama karedoknya, sayurnya fresh dan bumbu kacangnya gurih. Pelayanannya juga ramah.', 1, NULL, NULL, '2026-12-11 21:55:48', '2026-12-11 21:55:48'),
(5, 'Siti Nurhaliza', 4, 'Menu Sundanya lengkap dan rasanya otentik. Bakal balik lagi buat coba pepes ikan jambal.', 1, NULL, NULL, '2026-12-11 21:55:48', '2026-12-11 21:55:48'),
(6, 'lia', 5, 'enak makanannya', 1, 'terimakasih', '2026-12-11 22:10:42', '2026-12-11 21:56:36', '2026-12-11 22:10:42');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'juliana', 'admin@saunglembayung.test', NULL, '$2y$12$Xl4bCYHW0lMxfClUJsQTbOfiQ.9A4Upbi79OhzkYstculQovlDUnu', NULL, '2026-12-11 21:55:47', '2026-12-13 09:51:15'),
(2, 'putri', 'putri', 'putri345@gmail.com', NULL, '$2y$12$lWooX7rbc89Iyrj/NPgp7uxkRWMop8rK9alW9kOuxJNl9XW/NWOwS', NULL, '2026-12-13 09:50:45', '2026-12-13 09:50:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id_menu`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `promo`
--
ALTER TABLE `promo`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id_menu` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `promo`
--
ALTER TABLE `promo`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

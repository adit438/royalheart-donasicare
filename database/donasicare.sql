-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 07, 2026 at 02:58 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `donasicare`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_activities`
--

CREATE TABLE `admin_activities` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `module` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_activities`
--

INSERT INTO `admin_activities` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`, `updated_at`) VALUES
(1, 1, 'Verifikasi Donasi', 'Donasi', 'Memverifikasi donasi DNC-20261106 senilai Rp 25.000.000 dari PT Berkah Sejahtera Mandiri.', '127.0.0.1', '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(2, 1, 'Buat Kampanye', 'Kampanye', 'Menerbitkan kampanye baru: Beasiswa & Seragam Sekolah untuk 100 Anak Pesisir.', '127.0.0.1', '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(3, 2, 'Update Status Kampanye', 'Kampanye', 'Mengubah status kampanye Bantu Operasi Jantung Dek Alif menjadi Completed.', '127.0.0.1', '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(4, 1, 'Update Status Donasi', 'Donasi', 'Mengubah status donasi DNC-20261101 menjadi rejected', '127.0.0.1', '2026-12-06 22:30:22', '2026-12-06 22:30:22'),
(5, 1, 'Update Status Donasi', 'Donasi', 'Mengubah status donasi DNC-20261101 menjadi verified', '127.0.0.1', '2026-12-06 22:30:43', '2026-12-06 22:30:43');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `campaigns`
--

CREATE TABLE `campaigns` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` text COLLATE utf8mb4_unicode_ci,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `target_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `collected_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `banner_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `campaigns`
--

INSERT INTO `campaigns` (`id`, `category_id`, `user_id`, `title`, `slug`, `short_description`, `description`, `target_amount`, `collected_amount`, `start_date`, `end_date`, `banner_image`, `status`, `is_featured`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Beasiswa & Seragam Sekolah untuk 100 Anak Pesisir', 'beasiswa-seragam-sekolah-anak-pesisir', 'Wujudkan mimpi ratusan anak nelayan untuk tetap bisa melanjutkan pendidikan layak.', 'Program pendidikan DonasiCare berfokus membantu anak-anak di daerah pesisir yang terancam putus sekolah. Donasi yang terkumpul akan dialokasikan untuk SPP, perlengkapan alat tulis, sepatu, dan seragam.', 50000000.00, 38500000.00, '2026-11-17', '2027-01-16', 'landing/images/causes1.jpg', 'active', 1, '2026-12-06 21:40:22', '2026-12-06 22:30:43'),
(2, 3, 1, 'Bangun Sumur Bor untuk Warga Dusun Kekeringan Gunungkidul', 'bangun-sumur-bor-gunungkidul', 'Air bersih adalah hak dasar. Mari bantu ratusan KK yang harus berjalan 3 km demi air bersih.', 'Setiap musim kemarau, sumber mata air di dusun kering kerontang. Melalui kampanye ini, kita akan melakukan pengeboran sedalam 90 meter dan membangun toren penampungan air untuk dinikmati seluruh warga.', 75000000.00, 62100000.00, '2026-11-07', '2027-01-06', 'landing/images/causes2.jpg', 'active', 1, '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(3, 2, 2, 'Bantu Operasi Jantung Dek Alif untuk Tersenyum Kembali', 'bantu-operasi-jantung-dek-alif', 'Dek Alif (4 tahun) butuh tindakan operasi segera agar katup jantungnya kembali normal.', 'Dek Alif lahir dari keluarga buruh tani yang tidak memiliki simpanan biaya pengobatan non-BPJS dan akomodasi rumah sakit rujukan di provinsi. Uluran tangan Anda sangat berarti bagi kesembuhannya.', 45000000.00, 45000000.00, '2026-10-23', '2026-12-05', 'landing/images/causes3.jpg', 'completed', 0, '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(4, 4, 1, 'Bantuan Logistik Cepat Tanggap Korban Erupsi & Lahar', 'bantuan-logistik-cepat-tanggap-korban-erupsi', 'Pengadaan selimut, masker medis, makanan siap saji, dan posko kesehatan di pengungsian.', 'Ratusan jiwa mengungsi akibat peningkatan aktivitas vulkanik. DonasiCare mengirimkan tim relawan dan paket logistik langsung ke titik pengungsian.', 100000000.00, 84250000.00, '2026-11-27', '2026-12-27', 'landing/images/causes4.jpg', 'active', 1, '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(5, 5, 2, 'Santunan Pangan & Kasih Sayang 50 Anak Panti Asuhan Kasih Bunda', 'santunan-pangan-kasih-sayang-panti-asuhan', 'Penuhi kebutuhan nutrisi dan perlengkapan asrama adik-adik yatim piatu.', 'Setiap rupiah donasi Anda akan diwujudkan dalam paket beras, susu, lauk bergizi, dan kasur tidur yang layak di panti asuhan.', 30000000.00, 18900000.00, '2026-12-02', '2027-01-31', 'landing/images/causes5.jpg', 'active', 0, '2026-12-06 21:40:22', '2026-12-06 21:40:22');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `icon`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Pendidikan', 'pendidikan', 'Bantuan perlengkapan sekolah, beasiswa, dan renovasi madrasah/sekolah.', 'bi-book-half', 1, '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(2, 'Kesehatan', 'kesehatan', 'Bantuan operasi, obat-obatan, dan perawatan medis keluarga dhuafa.', 'bi-heart-pulse-fill', 1, '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(3, 'Air Bersih', 'air-bersih', 'Pembangunan sumur bor dan instalasi filtrasi air bersih di pelosok desa.', 'bi-droplet-fill', 1, '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(4, 'Tanggap Bencana', 'tanggap-bencana', 'Bantuan tanggap darurat, tenda, makanan pokok, dan obat untuk korban bencana.', 'bi-shield-exclamation', 1, '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(5, 'Yatim & Dhuafa', 'yatim-dhuafa', 'Santunan rutin dan pemberdayaan anak-anak yatim piatu di panti asuhan.', 'bi-people-fill', 1, '2026-12-06 21:40:22', '2026-12-06 21:40:22');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unread',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `phone`, `subject`, `message`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Bambang Soediro', 'bambang.s@perusahaan.co.id', '081234445555', 'Kolaborasi Program CSR Yayasan', 'Halo tim DonasiCare, kami dari perwakilan CSR perusahaan ingin mendiskusikan peluang kerja sama penyaluran beasiswa pendidikan tahun 2026.', 'unread', '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(2, 'Wulandari', 'wulan.dari@gmail.com', '087799991111', 'Pertanyaan Menjadi Relawan Lapangan', 'Apakah mahasiswa tingkat akhir bisa mendaftar menjadi relawan tetap untuk program respon darurat bencana?', 'read', '2026-12-06 21:40:22', '2026-12-06 21:40:22');

-- --------------------------------------------------------

--
-- Table structure for table `donations`
--

CREATE TABLE `donations` (
  `id` bigint UNSIGNED NOT NULL,
  `donation_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `campaign_id` bigint UNSIGNED DEFAULT NULL,
  `donor_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `donor_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `donor_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` decimal(15,2) NOT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'transfer',
  `payment_proof` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `message` text COLLATE utf8mb4_unicode_ci,
  `is_anonymous` tinyint(1) NOT NULL DEFAULT '0',
  `verified_at` timestamp NULL DEFAULT NULL,
  `verified_by` bigint UNSIGNED DEFAULT NULL,
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `donations`
--

INSERT INTO `donations` (`id`, `donation_code`, `campaign_id`, `donor_name`, `donor_email`, `donor_phone`, `amount`, `payment_method`, `payment_proof`, `status`, `message`, `is_anonymous`, `verified_at`, `verified_by`, `rejection_reason`, `created_at`, `updated_at`) VALUES
(1, 'DNC-20261101', 1, 'Budi Santoso', 'budi.santoso@gmail.com', '081211112222', 1500000.00, 'BCA Transfer', 'admin/images/gallery/01.png', 'verified', 'Semoga adik-adik bisa sekolah dengan semangat!', 0, '2026-12-06 22:30:43', 1, NULL, '2026-12-06 21:40:22', '2026-12-06 22:30:43'),
(2, 'DNC-20261102', 1, 'Hamba Allah', 'anonymous1@gmail.com', '081233334444', 5000000.00, 'Mandiri Transfer', 'admin/images/gallery/01.png', 'verified', 'Ikhlas lillahi ta\'ala', 1, '2026-11-19 21:40:22', 1, NULL, '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(3, 'DNC-20261103', 2, 'Ahmad Fauzi', 'ahmad.fauzi@yahoo.com', '081355556666', 2500000.00, 'BRI Transfer', 'admin/images/gallery/01.png', 'verified', 'Semoga sumur bor lekas mengalirkan air jernih', 0, '2026-11-21 21:40:22', 1, NULL, '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(4, 'DNC-20261104', 2, 'Dewi Lestari', 'dewi.lestari@gmail.com', '081277778888', 1000000.00, 'BNI Transfer', 'admin/images/gallery/01.png', 'verified', 'Sehat selalu untuk seluruh warga dusun', 0, '2026-11-24 21:40:22', 1, NULL, '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(5, 'DNC-20261105', 3, 'Dr. Hendra Gunawan', 'hendra.gunawan@medika.org', '081199990000', 10000000.00, 'BCA Transfer', 'admin/images/gallery/01.png', 'verified', 'Semoga operasi dek Alif berjalan sukses dan lancar', 0, '2026-11-26 21:40:22', 1, NULL, '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(6, 'DNC-20261106', 4, 'PT Berkah Sejahtera Mandiri', 'csr@berkahmandiri.co.id', '081288889999', 25000000.00, 'Mandiri Transfer', 'admin/images/gallery/01.png', 'verified', 'Bantuan CSR kepedulian erupsi untuk warga terdampak', 0, '2026-11-28 21:40:22', 1, NULL, '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(7, 'DNC-20261107', 4, 'Rina Anggraini', 'rina.anggraini@gmail.com', '085712345678', 750000.00, 'QRIS', 'admin/images/gallery/01.png', 'verified', 'Doa terbaik untuk saudara di pengungsian', 0, '2026-11-30 21:40:22', 1, NULL, '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(8, 'DNC-20261108', 5, 'Indra Pratama', 'indra.pratama@gmail.com', '081987654321', 2000000.00, 'BSI Transfer', 'admin/images/gallery/01.png', 'verified', 'Semoga berkah untuk panti asuhan', 0, '2026-12-03 21:40:22', 1, NULL, '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(9, 'DNC-20261109', 1, 'Maya Safitri', 'maya.safitri@gmail.com', '082122223333', 1000000.00, 'BCA Transfer', 'admin/images/gallery/01.png', 'pending', 'Sudah transfer via m-BCA mohon dicek admin', 0, NULL, NULL, NULL, '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(10, 'DNC-20261110', 2, 'Rahmat Hidayat', 'rahmat.h@gmail.com', '085644445555', 1500000.00, 'Mandiri Transfer', 'admin/images/gallery/01.png', 'pending', 'Bukti transfer terlampir mohon verifikasi', 0, NULL, NULL, NULL, '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(11, 'DNC-20261111', 4, 'Siti Khodijah', 'siti.k@gmail.com', '087811113333', 500000.00, 'BRI Transfer', 'admin/images/gallery/01.png', 'pending', 'Semoga segera sampai ke posko', 0, NULL, NULL, NULL, '2026-12-06 21:40:22', '2026-12-06 21:40:22');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event_date` datetime DEFAULT NULL,
  `banner_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `target_volunteers` int NOT NULL DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'upcoming',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `slug`, `description`, `location`, `event_date`, `banner_image`, `target_volunteers`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Bakti Sosial & Pemeriksaan Kesehatan Gratis Lansia', 'bakti-sosial-pemeriksaan-kesehatan-lansia', 'Pemeriksaan tensi, gula darah, kolesterol, dan konsultasi dokter umum gratis untuk warga lansia.', 'Balai Warga RW 05, Desa Sukamaju', '2026-12-21 08:00:00', 'landing/images/events1.jpg', 30, 'upcoming', '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(2, 'Aksi Tanam 1.000 Pohon Mangrove di Pesisir Utara', 'aksi-tanam-mangrove-pesisir-utara', 'Cegah abrasi pantai dan rawat ekosistem laut bersama komunitas relawan DonasiCare.', 'Pantai Tirang, Semarang', '2027-01-04 06:30:00', 'landing/images/events2.jpg', 50, 'upcoming', '2026-12-06 21:40:22', '2026-12-06 21:40:22');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `attempts` smallint UNSIGNED NOT NULL,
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
(4, '2026_11_30_000001_create_categories_table', 1),
(5, '2026_11_30_000002_create_campaigns_table', 1),
(6, '2026_11_30_000003_create_donations_table', 1),
(7, '2026_11_30_000004_create_events_table', 1),
(8, '2026_11_30_000005_create_contacts_table', 1),
(9, '2026_11_30_000006_create_admin_activities_table', 1),
(10, '2026_11_30_000007_create_website_settings_table', 1),
(11, '2026_11_30_000008_add_role_to_users_table', 1),
(12, '2026_12_06_043613_update_role_default_in_users_table', 1),
(13, '2026_12_06_111409_add_avatar_to_users_table', 1);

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
('u7hkDt2skncl4U3mjF3yXEBmUAUFjKmv1mw4otqA', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJYWkliaWFkSkxLQ2dBa2Y0QVdpeEJMbXZpMkNucFRLTEFhcEdiTFNKIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==', 1796622087),
('zKYmHeBYIHnJBPURuitN0Mlw9cc8XAWsOev06tah', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJzQWFvTUZoZHFHRmlSc0NFVTdnWE5QZ3YyY3hNUG1EZGRlZGd0TlVBIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2Rhc2hib2FyZCIsInJvdXRlIjoiZGFzaGJvYXJkIn0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6ImQ3ZGY1M2QxYzI2MWE4OTk4MWVmODZjOWYzMWNjMmIwMzU2YTg5MDYwNTc4Yzg5YjI0ZDk2Y2E4ZmY2NzFhOGYifQ==', 1796653125);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `avatar`, `status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin DonasiCare', 'admin@donasicare.com', NULL, '$2y$12$hWaOtKbVpK1ZLgWc.pdE5e3A2Knlf0ZUNx1s.KC.ghlSPrRjkf5vy', 'admin', '081234567890', 'admin/images/avatars/01.png', 'active', NULL, '2026-12-06 21:40:22', '2026-12-06 22:07:41'),
(2, 'Siti Nurhaliza', 'siti@donasicare.com', NULL, '$2y$12$V4SSb.0lYopmIghIjfcSn.EO8V7YZ69t8ZdFN64YCD3lNlmwUB5N.', 'user', '089876543210', 'admin/images/avatars/02.png', 'active', NULL, '2026-12-06 21:40:22', '2026-12-06 22:35:17');

-- --------------------------------------------------------

--
-- Table structure for table `website_settings`
--

CREATE TABLE `website_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `group` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `website_settings`
--

INSERT INTO `website_settings` (`id`, `key`, `value`, `group`, `created_at`, `updated_at`) VALUES
(1, 'app_name', 'DonasiCare', 'general', '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(2, 'app_tagline', 'Platform Donasi & Kebaikan Terpercaya', 'general', '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(3, 'app_email', 'info@donasicare.com', 'general', '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(4, 'app_phone', '+62 812-3456-7890', 'general', '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(5, 'app_address', 'Jl. Kebaikan Bersama No. 45, Jakarta Selatan', 'general', '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(6, 'about_title', 'Membangun Harapan Melalui Kebaikan Nyata', 'about', '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(7, 'about_description', 'DonasiCare adalah platform filantropi digital modern yang menghubungkan jutaan orang baik dengan mereka yang membutuhkan secara amanah, transparan, dan terukur.', 'about', '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(8, 'vision', 'Menjadi lembaga filantropi digital terdepan di Indonesia yang mewujudkan pemerataan kesejahteraan sosial dan kemanusiaan.', 'about', '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(9, 'mission', '1. Memudahkan masyarakat berdonasi dengan cepat, aman, dan transparan.\\n2. Menyalurkan bantuan tepat sasaran kepada penerima manfaat.\\n3. Mengembangkan program pemberdayaan berkelanjutan di bidang pendidikan, kesehatan, dan bencana.', 'about', '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(10, 'bank_name', 'Bank Central Asia (BCA)', 'payment', '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(11, 'bank_account_number', '123-456-7890', 'payment', '2026-12-06 21:40:22', '2026-12-06 21:40:22'),
(12, 'bank_account_name', 'Yayasan DonasiCare Indonesia', 'payment', '2026-12-06 21:40:22', '2026-12-06 21:40:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_activities`
--
ALTER TABLE `admin_activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_activities_user_id_foreign` (`user_id`);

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
-- Indexes for table `campaigns`
--
ALTER TABLE `campaigns`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `campaigns_slug_unique` (`slug`),
  ADD KEY `campaigns_category_id_foreign` (`category_id`),
  ADD KEY `campaigns_user_id_foreign` (`user_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `donations`
--
ALTER TABLE `donations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `donations_donation_code_unique` (`donation_code`),
  ADD KEY `donations_campaign_id_foreign` (`campaign_id`),
  ADD KEY `donations_verified_by_foreign` (`verified_by`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `events_slug_unique` (`slug`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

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
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `website_settings`
--
ALTER TABLE `website_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `website_settings_key_unique` (`key`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_activities`
--
ALTER TABLE `admin_activities`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `campaigns`
--
ALTER TABLE `campaigns`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `donations`
--
ALTER TABLE `donations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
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
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `website_settings`
--
ALTER TABLE `website_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_activities`
--
ALTER TABLE `admin_activities`
  ADD CONSTRAINT `admin_activities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `campaigns`
--
ALTER TABLE `campaigns`
  ADD CONSTRAINT `campaigns_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `campaigns_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `donations`
--
ALTER TABLE `donations`
  ADD CONSTRAINT `donations_campaign_id_foreign` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `donations_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

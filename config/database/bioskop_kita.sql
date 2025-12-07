-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2025 at 01:55 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bioskop_kita`
--

-- --------------------------------------------------------

--
-- Table structure for table `booked_seats`
--

CREATE TABLE `booked_seats` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `film_id` int(11) NOT NULL,
  `seat_number` varchar(10) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `film_id` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `kursi` varchar(255) DEFAULT NULL,
  `bukti` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `film_id` int(11) NOT NULL,
  `seats_json` text NOT NULL,
  `seats_count` int(11) NOT NULL,
  `nomor_order` varchar(100) DEFAULT NULL,
  `bukti_filename` varchar(255) DEFAULT NULL,
  `total` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `film`
--

CREATE TABLE `film` (
  `id` int(11) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `genre` varchar(50) DEFAULT NULL,
  `durasi` int(11) DEFAULT NULL,
  `poster` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `status` enum('sedang_tayang','akan_datang') NOT NULL DEFAULT 'sedang_tayang'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `film`
--

INSERT INTO `film` (`id`, `judul`, `genre`, `durasi`, `poster`, `deskripsi`, `status`) VALUES
(1, 'Avatar 2', 'Action, Sci-Fi', 190, 'avatar 2.jpg', 'Petualangan baru di dunia Pandora dengan visual menakjubkan.', 'sedang_tayang'),
(2, 'Bad Boy', 'Action, Drama', 135, 'badboy.webp', 'Film laga yang penuh aksi dan emosi antara sahabat sejati.', 'sedang_tayang'),
(3, 'Deadpool & Wolverine', 'Action, Comedy', 128, 'Deadpool & Wolverine.webp', 'Kolaborasi kocak antara dua pahlawan antihero Marvel.', 'akan_datang'),
(4, 'Dune Part 2', 'Adventure, Sci-Fi', 166, 'dune part2.jpg', 'Kisah lanjutan Paul Atreides dalam dunia gurun planet Arrakis.', 'akan_datang'),
(5, 'Inside Out 2', 'Animation, Family', 120, 'insideout 2.webp', 'Petualangan emosi baru saat Riley tumbuh dewasa.', 'sedang_tayang'),
(6, 'Moana 2', 'Animation, Adventure', 115, 'moana 2.jpg', 'Petualangan Moana melintasi lautan kembali dimulai.', 'akan_datang'),
(7, 'Venom 3', 'Action', 120, 'Venom 3.jpg', 'Kisah terbaru Venom yang penuh aksi dan ketegangan.', 'sedang_tayang'),
(8, 'Wicked', 'Fantasi, Musikal, Keluarga', 145, 'wicked.jpg', 'Kisah yang belum terungkap dari penyihir hijau Elphaba dan penyihir baik Glinda, menceritakan persaingan dan persahabatan mereka di Negeri Oz, diadaptasi dari musikal Broadway.', 'sedang_tayang'),
(9, 'Mission: Impossible - The Final Reckoning', 'Aksi, Petualangan, Thriller', 165, 'mission-impossible-reckoning.jpg', 'Ethan Hunt kembali dalam puncak aksinya, menghadapi ancaman ekstrem dan menjalankan misi tanpa CGI yang mencengangkan.', 'sedang_tayang'),
(10, 'Thunderbolts*', 'Aksi, Drama, Fiksi Ilmiah', 132, 'thunderbolts.jpg', 'Film antihero Marvel yang edgy, berfokus pada drama psikologis dan dinamika karakter tim yang terdiri dari Yelena Belova, Bucky Barnes, dan anggota lainnya.', 'sedang_tayang'),
(11, 'The Fantastic Four: First Steps', 'Aksi, Petualangan, Fiksi Ilmiah', 120, 'fantastic-four.jpg', 'Kisah superhero keluarga di era retro-futuristik 1960-an yang berhadapan dengan ancaman Galactus.', 'sedang_tayang'),
(12, 'The Substance', 'Horor, Fiksi Ilmiah, Thriller', 140, 'the-substance.jpg', 'Seorang selebriti menggunakan obat pasar gelap untuk mendapatkan penampilan yang lebih muda, namun harus menghadapi konsekuensi gelap dari tindakannya.', 'sedang_tayang'),
(13, 'Beetlejuice Beetlejuice', 'Fantasi, Komedi, Horor', 115, 'beetlejuice-beetlejuice.jpg', 'Tiga generasi keluarga Deetz kembali ke Winter River dan secara tidak sengaja memicu kembalinya sosok Beetlejuice dari Alam Setelah Mati.', 'sedang_tayang'),
(14, 'Civil War', 'Aksi, Drama, Thriller', 109, 'civil-war.jpg', 'Di masa depan Amerika yang dystopian, sebuah tim jurnalis militer berusaha melintasi negara yang dilanda pemberontakan untuk mencapai Washington D.C.', 'sedang_tayang'),
(15, 'Detective Conan: The Million-Dollar Pentagram', 'Anime, Aksi, Misteri', 110, 'detective-conan.jpg', 'Conan Edogawa dan Kaito Kid kembali berhadapan dalam kasus pencurian yang melibatkan sebuah pentagram dan harta karun tersembunyi di Hakodate.', 'sedang_tayang'),
(16, 'Spider-Man: Brand New Day', 'Aksi, Fiksi Ilmiah, Petualangan', 135, 'spiderman-brand-new-day.jpg', 'Film ini melanjutkan kisah Peter Parker (Tom Holland) setelah peristiwa dramatis di No Way Home. Peter harus membangun kembali hidupnya tanpa dikenali siapa pun, menghadapi ancaman baru, dan mengeksplorasi sisi psikologisnya yang lebih dalam.', 'akan_datang'),
(17, 'Oppenheimer', 'Biografi, Drama, Sejarah', 180, 'oppenheimer.jpg', 'Kisah J. Robert Oppenheimer, bapak bom atom, fokus pada drama psikologis di balik Proyek Manhattan dan dilema moral dari penciptaan senjata yang mengubah dunia.', 'akan_datang'),
(18, 'Alien: Romulus', 'Horor, Fiksi Ilmiah, Thriller', 100, 'alien-romulus.jpg', 'Sekelompok anak muda di dunia yang jauh menemukan diri mereka dalam konfrontasi dengan Xenomorph, makhluk paling menakutkan di alam semesta.', 'akan_datang'),
(19, 'Borderlands', 'Aksi, Komedi, Fiksi Ilmiah', 102, 'borderlands.jpg', 'Lilith, seorang pemburu hadiah terkenal dengan masa lalu yang misterius, kembali ke planet asalnya, Pandora, untuk mencari putri dari Atlas, pria paling kuat di alam semesta.', 'akan_datang'),
(20, 'Challengers', 'Drama, Roman, Olahraga', 131, 'challengers.jpg', 'Kisah tentang mantan pemain tenis Tashi, yang kini menjadi pelatih dan istri dari seorang juara yang sedang dalam rangkaian kekalahan, yang mendaftarkannya ke turnamen yang mempertemukannya kembali dengan mantan kekasihnya.', 'akan_datang'),
(21, 'Deadpool & Wolverine', 'Action, Comedy', 127, 'deadpool.jpg', NULL, ''),
(22, 'Inside Out 2', 'Animation, Family', 96, 'insideout2.jpg', NULL, '');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `film` varchar(255) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `kursi` varchar(255) NOT NULL,
  `total` int(11) NOT NULL,
  `metode` enum('Kartu','Bank Virtual Account','Pembayaran Instan','E-wallet') NOT NULL,
  `nomor_kartu` varchar(20) DEFAULT NULL,
  `exp_date` varchar(10) DEFAULT NULL,
  `cvv` varchar(5) DEFAULT NULL,
  `bank` varchar(50) DEFAULT NULL,
  `instan` varchar(50) DEFAULT NULL,
  `ewallet` varchar(50) DEFAULT NULL,
  `ewallet_phone` varchar(20) DEFAULT NULL,
  `va_number` varchar(30) DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'MENUNGGU_PEMBAYARAN',
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp(),
  `voucher_code` varchar(50) DEFAULT NULL,
  `discount_amount` decimal(12,2) DEFAULT 0.00,
  `payment_deadline` datetime DEFAULT NULL,
  `qris_code` text DEFAULT NULL,
  `confirmed_at` datetime DEFAULT NULL,
  `proof_filename` varchar(255) DEFAULT NULL,
  `bukti_file` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `nama`, `film`, `jumlah`, `kursi`, `total`, `metode`, `nomor_kartu`, `exp_date`, `cvv`, `bank`, `instan`, `ewallet`, `ewallet_phone`, `va_number`, `status`, `tanggal`, `voucher_code`, `discount_amount`, `payment_deadline`, `qris_code`, `confirmed_at`, `proof_filename`, `bukti_file`) VALUES
(1, 'Alexander Axl', 'Bad Boys 4', 5, 'A1, A2, A3, B2, B4', 250000, 'Kartu', '8877774747477474774', '2025-07', '344', '', 'QRIS', '', NULL, NULL, 'pending', '2025-11-08 07:40:43', NULL, 0.00, NULL, NULL, NULL, NULL, NULL),
(2, 'Alexander Axl', 'Venom 3', 2, 'A3, B3', 100000, 'Bank Virtual Account', '', '', '', 'BRI', 'QRIS', '', NULL, NULL, 'pending', '2025-11-08 07:41:12', NULL, 0.00, NULL, NULL, NULL, NULL, NULL),
(3, 'Rendy Putra Pratama Herwanto', 'Venom 3', 3, 'A3, B3, C3', 150000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', NULL, NULL, 'pending', '2025-11-08 07:41:41', NULL, 0.00, NULL, NULL, NULL, NULL, NULL),
(4, 'Jona', 'Inside Out 2', 5, 'A3, B3, C3, D3, E3', 250000, 'E-wallet', '', '', '', '', 'QRIS', '', NULL, NULL, 'pending', '2025-11-08 07:46:45', NULL, 0.00, NULL, NULL, NULL, NULL, NULL),
(5, 'Jona', 'Inside Out 2', 5, 'A3, B3, C3, D3, E3', 250000, '', '4778390073562277', '', '', '', 'QRIS', '', NULL, NULL, 'pending', '2025-11-08 07:48:13', NULL, 0.00, NULL, NULL, NULL, NULL, NULL),
(6, 'Jona', 'Inside Out 2', 5, 'A3, B3, C3, D3, E3', 250000, 'Kartu', '3627638634972736', '12/98', '345', '', 'QRIS', '', NULL, NULL, 'pending', '2025-11-08 07:55:22', NULL, 0.00, NULL, NULL, NULL, NULL, NULL),
(7, 'Jona', 'Inside Out 2', 5, 'A3, B3, C3, D3, E3', 250000, 'Bank Virtual Account', '3627638634972736', '12/98', '', 'BCA', 'QRIS', '', NULL, NULL, 'pending', '2025-11-08 07:55:58', NULL, 0.00, NULL, NULL, NULL, NULL, NULL),
(8, 'Alexander Axl', 'Venom 3', 3, 'A3, B3, C3', 150000, 'Pembayaran Instan', '', '', '', 'BNI', 'QRIS', '', NULL, NULL, 'pending', '2025-11-08 08:09:20', NULL, 0.00, NULL, NULL, NULL, NULL, NULL),
(9, 'Alexander Axl', 'Venom 3', 3, 'A3, B3, C3', 150000, 'Pembayaran Instan', '', '', '', 'BNI', 'QRIS', '', '', NULL, 'pending', '2025-11-08 08:13:43', NULL, 0.00, NULL, NULL, NULL, NULL, NULL),
(10, 'Rendy Putra Pratama', 'Inside Out 2', 16, 'A2, B2, C3, C6, D3, D4, D5, D6, D7, D8, E3, E4, E5, E6, E7, E8', 800000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', '', NULL, 'pending', '2025-11-09 11:11:12', NULL, 0.00, NULL, NULL, NULL, NULL, NULL),
(11, 'Rendy Putra Pratama Herwanto', 'Inside Out 2', 1, 'E5', 50000, '', '', '', '', '', 'QRIS', '', '', NULL, 'pending', '2025-11-10 02:08:04', NULL, 0.00, NULL, NULL, NULL, NULL, NULL),
(12, 'Alexander Axl', 'Inside Out 2', 1, 'A4', 50000, 'Kartu', '4889593964727029', '11/07', '909', '', 'QRIS', '', '', NULL, 'pending', '2025-11-10 02:46:14', NULL, 0.00, '2025-11-10 11:46:14', NULL, NULL, NULL, NULL),
(13, 'Jona', 'Inside Out 2', 3, 'B6, C5, D4', 150000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', '', NULL, 'pending', '2025-11-10 02:54:10', NULL, 0.00, '2025-11-10 11:54:10', NULL, NULL, NULL, NULL),
(14, 'Rendy', 'Avatar 2', 19, 'B7, C3, C4, C5, C6, C7, C8, D3, D4, D5, D6, D7, D8, E3, E4, E5, E6, E7, E8', 950000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', '', NULL, 'pending', '2025-11-10 03:27:07', NULL, 0.00, '2025-11-10 12:27:07', NULL, NULL, NULL, NULL),
(15, 'Rendy Putra Pratama Herwanto', 'Beetlejuice Beetlejuice', 5, 'A4, B4, C4, D4, E4', 250000, 'Kartu', '4889273812038345', '11/24', '377', '', 'QRIS', '', '', NULL, 'pending', '2025-11-10 04:40:09', NULL, 0.00, '2025-11-10 13:40:09', NULL, NULL, NULL, NULL),
(16, 'Rendy Putra Pratama Herwanto', 'Beetlejuice Beetlejuice', 5, 'A4, B4, C4, D4, E4', 250000, 'Bank Virtual Account', '4889273812038345', '11/24', '', 'BCA', 'QRIS', '', '', NULL, 'pending', '2025-11-10 04:40:40', NULL, 0.00, '2025-11-10 13:40:40', NULL, NULL, NULL, NULL),
(17, 'Jona', 'Beetlejuice Beetlejuice', 9, 'A3, A4, A5, B3, B4, B5, C3, C4, C5', 450000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', '', NULL, 'pending', '2025-11-10 04:42:17', NULL, 0.00, '2025-11-10 13:42:17', NULL, NULL, NULL, NULL),
(18, 'Jona', 'Venom 3', 2, 'E3, B6', 100000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', '', NULL, 'pending', '2025-11-10 10:20:45', NULL, 0.00, '2025-11-10 19:20:45', NULL, NULL, NULL, NULL),
(19, 'Jona', 'Venom 3', 2, 'A5, A6', 100000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', '', NULL, 'pending', '2025-11-10 10:23:08', NULL, 0.00, '2025-11-10 19:23:08', NULL, NULL, NULL, NULL),
(20, 'Rendy Putra Pratama Herwanto', 'Venom 3', 1, 'A3', 50000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', '', NULL, 'pending', '2025-11-10 10:40:04', NULL, 0.00, '2025-11-10 19:40:04', NULL, NULL, NULL, NULL),
(21, 'Rendy', 'Venom 3', 1, 'A3', 50000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', '', NULL, 'pending', '2025-11-10 10:40:43', NULL, 0.00, '2025-11-10 19:40:43', NULL, NULL, NULL, NULL),
(22, 'Rendy', 'Venom 3', 1, 'C4', 50000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', '', NULL, 'pending', '2025-11-10 10:41:41', NULL, 0.00, '2025-11-10 19:41:41', NULL, NULL, NULL, NULL),
(23, 'jona', 'Venom 3', 1, 'A6', 50000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-19 08:20:44', NULL, 0.00, '2025-11-19 17:20:44', NULL, NULL, NULL, NULL),
(24, 'jona', 'Venom 3', 1, 'D3', 50000, 'Bank Virtual Account', '', '', '', 'BNI', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-19 08:24:38', NULL, 0.00, '2025-11-19 17:24:38', NULL, NULL, NULL, NULL),
(25, 'jona', 'Venom 3', 1, 'D3', 50000, 'Bank Virtual Account', '', '', '', 'BNI', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-19 08:25:08', NULL, 0.00, '2025-11-19 17:25:08', NULL, NULL, NULL, NULL),
(26, 'jona', 'Venom 3', 2, 'A2, D3', 100000, 'Bank Virtual Account', '', '', '', 'BCA', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-19 08:37:36', NULL, 0.00, '2025-11-19 17:37:36', NULL, NULL, NULL, NULL),
(27, 'k', 'Venom 3', 1, 'D2', 50000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-19 08:45:36', NULL, 0.00, '2025-11-19 17:45:36', NULL, NULL, NULL, NULL),
(28, 'jona', 'Venom 3', 1, 'D3', 50000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-20 07:52:35', NULL, 0.00, '2025-11-20 16:52:35', NULL, NULL, NULL, NULL),
(29, 'jona', 'Venom 3', 1, 'C6', 50000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-20 07:53:18', NULL, 0.00, '2025-11-20 16:53:18', NULL, NULL, NULL, NULL),
(30, 'jona', 'Venom 3', 2, 'A6, D6', 100000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-20 07:54:09', NULL, 0.00, '2025-11-20 16:54:09', NULL, NULL, NULL, NULL),
(31, 'jona', 'Venom 3', 2, 'A6, D6', 100000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-20 08:02:57', NULL, 0.00, '2025-11-20 17:02:57', NULL, NULL, NULL, NULL),
(32, 'k', 'Venom 3', 1, 'A3', 50000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-20 08:03:18', NULL, 0.00, '2025-11-20 17:03:18', NULL, NULL, NULL, NULL),
(33, 'k', 'Venom 3', 1, 'A6', 50000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-20 08:10:50', NULL, 0.00, '2025-11-20 17:10:50', NULL, NULL, NULL, NULL),
(34, 'jona', 'Inside Out 2', 3, 'A1, B2, C3', 150000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-20 08:18:25', NULL, 0.00, '2025-11-20 17:18:25', NULL, NULL, NULL, NULL),
(35, 'Rendy', 'Inside Out 2', 2, 'E3, D3', 100000, 'Bank Virtual Account', '', '', '', 'BCA', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-21 03:50:31', NULL, 0.00, '2025-11-21 12:50:31', NULL, NULL, NULL, NULL),
(36, 'Rendy', 'Inside Out 2', 2, 'E3, D3', 100000, 'Bank Virtual Account', '', '', '', 'BCA', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-21 03:50:59', NULL, 0.00, '2025-11-21 12:50:59', NULL, NULL, NULL, NULL),
(37, 'Rendy', 'Inside Out 2', 2, 'E3, D3', 100000, 'Bank Virtual Account', '', '', '', 'BCA', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-21 03:51:10', NULL, 0.00, '2025-11-21 12:51:10', NULL, NULL, NULL, NULL),
(38, 'Rendy', 'Inside Out 2', 2, 'E3, D3', 100000, 'Bank Virtual Account', '', '', '', 'BCA', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-21 03:51:38', NULL, 0.00, '2025-11-21 12:51:38', NULL, NULL, NULL, NULL),
(39, 'Rendy', 'Inside Out 2', 2, 'E3, D3', 100000, 'Bank Virtual Account', '', '', '', 'BCA', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-21 03:52:01', NULL, 0.00, '2025-11-21 12:52:01', NULL, NULL, NULL, NULL),
(40, 'Rendy', 'Inside Out 2', 2, 'E3, D3', 100000, 'Bank Virtual Account', '', '', '', 'BCA', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-21 03:52:16', NULL, 0.00, '2025-11-21 12:52:16', NULL, NULL, NULL, NULL),
(41, 'Rendy', 'Inside Out 2', 2, 'E3, D3', 100000, 'Bank Virtual Account', '', '', '', 'BCA', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-21 03:52:29', NULL, 0.00, '2025-11-21 12:52:29', NULL, NULL, NULL, NULL),
(42, 'Rendy', 'Inside Out 2', 2, 'E3, D3', 100000, 'Bank Virtual Account', '', '', '', 'BCA', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-21 03:52:36', NULL, 0.00, '2025-11-21 12:52:36', NULL, NULL, NULL, NULL),
(43, 'Rendy', 'Inside Out 2', 2, 'E3, D3', 100000, 'Pembayaran Instan', '', '', '', 'BCA', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-21 03:53:16', NULL, 0.00, '2025-11-21 12:53:16', NULL, NULL, NULL, NULL),
(44, 'Rendy', 'Inside Out 2', 2, 'E3, D3', 100000, 'Pembayaran Instan', '', '', '', 'BCA', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-21 03:54:07', NULL, 0.00, '2025-11-21 12:54:07', NULL, NULL, NULL, NULL),
(45, 'Rendy', 'Inside Out 2', 2, 'E5, E3', 100000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-21 08:01:04', NULL, 0.00, '2025-11-21 17:01:04', NULL, NULL, NULL, NULL),
(46, 'Rendy', 'Inside Out 2', 2, 'E5, E3', 100000, 'Bank Virtual Account', '', '', '', 'BNI', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-21 08:01:12', NULL, 0.00, '2025-11-21 17:01:12', NULL, NULL, NULL, NULL),
(47, 'Rendy', 'Inside Out 2', 4, 'A3, A2, B2, B3', 200000, 'E-wallet', '', '', '', '', 'QRIS', 'GoPay', '089524021659', NULL, 'MENUNGGU_PEMBAYARAN', '2025-11-27 09:23:28', NULL, 0.00, '2025-11-27 18:23:28', NULL, NULL, NULL, NULL),
(48, 'Rendy', 'Avatar 2', 1, 'A4', 50000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-12-06 07:07:28', NULL, 0.00, '2025-12-06 16:07:28', NULL, NULL, NULL, NULL),
(49, 'jon', 'Avatar 2', 1, 'E1', 50000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-12-06 07:09:01', NULL, 0.00, '2025-12-06 16:09:01', NULL, NULL, NULL, NULL),
(50, 'Rendy Putra Pratama Herwanto', 'Inside Out 2', 1, 'E1', 50000, 'Bank Virtual Account', '', '', '', 'BRI', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-12-06 10:07:58', NULL, 0.00, '2025-12-06 19:07:58', NULL, NULL, NULL, NULL),
(51, 'Rendy Putra Pratama Herwanto', 'Inside Out 2', 1, 'E1', 50000, 'Bank Virtual Account', '', '', '', 'BRI', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-12-06 10:08:27', NULL, 0.00, '2025-12-06 19:08:27', NULL, NULL, NULL, NULL),
(52, 'Rendy Putra Pratama Herwanto', 'Inside Out 2', 1, 'E1', 50000, 'Bank Virtual Account', '', '', '', 'BNI', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-12-06 10:13:21', NULL, 0.00, '2025-12-06 19:13:21', NULL, NULL, NULL, NULL),
(53, 'Rendy Putra Pratama Herwanto', 'Inside Out 2', 1, 'A3', 50000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-12-06 10:39:07', NULL, 0.00, '2025-12-06 19:39:07', NULL, NULL, NULL, NULL),
(54, 'Elgan Sevi Pramudita', 'Avatar 2', 1, 'E1', 50000, 'Pembayaran Instan', '', '', '', '', 'QRIS', '', '', NULL, 'MENUNGGU_PEMBAYARAN', '2025-12-07 00:16:12', NULL, 0.00, '2025-12-07 09:16:12', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `film` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `rating` tinyint(4) NOT NULL CHECK (`rating` between 1 and 5),
  `komentar` text DEFAULT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp(),
  `tampilan` varchar(100) DEFAULT NULL,
  `warna` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `film`, `nama`, `rating`, `komentar`, `tanggal`, `tampilan`, `warna`) VALUES
(1, 'Venom 3', 'Andi', 5, 'Aksi dan efeknya mantap, dialog lucu juga. Recomended!', '2025-09-12 12:23:00', NULL, NULL),
(2, 'Venom 3', 'Rina', 4, 'Seru, tapi plot beberapa bagian terasa terburu-buru.', '2025-09-13 07:05:00', NULL, NULL),
(3, 'Inside Out 2', 'Dewi', 5, 'Bikin baper & kocak sekaligus. Cocok ditonton keluarga.', '2025-08-20 04:12:00', NULL, NULL),
(4, 'Inside Out 2', 'Budi', 4, 'Visualnya indah, beberapa joke ngena.', '2025-08-21 02:40:00', NULL, NULL),
(5, 'Avatar 2', 'Sari', 5, 'Pengalaman IMAX yang luar biasa — scenery menakjubkan.', '2025-07-01 13:01:00', NULL, NULL),
(6, 'Avatar 2', 'Tono', 4, 'Efek keren tapi durasi agak panjang untuk saya.', '2025-07-02 09:33:00', NULL, NULL),
(7, 'Bad Boys 4', 'Rafi', 5, 'Action non-stop! Humor khas duo ini masih kocak.', '2025-06-18 15:10:00', NULL, NULL),
(8, 'Bad Boys 4', 'Maya', 3, 'Seru di beberapa adegan, tapi alur terlalu klise.', '2025-06-19 06:55:00', NULL, NULL),
(9, 'Mission: Impossible - The Final Reckoning', 'Eka', 5, 'Stunt terbaik tahun ini. Cruise masih jawara!', '2025-05-05 11:22:00', NULL, NULL),
(10, 'Mission: Impossible - The Final Reckoning', 'Riska', 4, 'Keren tapi agak membingungkan di beberapa bagian.', '2025-05-06 05:11:00', NULL, NULL),
(11, 'Wicked', 'Lina', 5, 'Musikal yang mengharukan dan penampilan vokal luar biasa.', '2025-04-10 08:45:00', NULL, NULL),
(12, 'Wicked', 'Ivan', 4, 'Musik bagus, beberapa bagian teatrikal berlebihan.', '2025-04-11 03:08:00', NULL, NULL),
(13, 'Thunderbolts', 'Gilang', 3, 'Karakter baru menarik tapi tempo film lambat.', '2025-03-02 14:05:00', NULL, NULL),
(14, 'Thunderbolts', 'Nina', 4, 'Aksi solid, akhir yang mengejutkan.', '2025-03-03 07:20:00', NULL, NULL),
(15, 'The Fantastic Four: First Steps', 'Yusuf', 4, 'Origin story yang seru, cocok untuk pecinta komik.', '2025-02-14 10:30:00', NULL, NULL),
(16, 'The Fantastic Four: First Steps', 'Fitri', 3, 'Beberapa efek kurang maksimal, tapi enjoy.', '2025-02-15 04:02:00', NULL, NULL),
(17, 'The Substance', 'Arman', 2, 'Ide menarik tapi eksekusi membingungkan.', '2025-01-20 12:45:00', NULL, NULL),
(18, 'The Substance', 'Citra', 3, 'Visual OK tapi tempo melempem.', '2025-01-21 02:55:00', NULL, NULL),
(19, 'Beetlejuice Beetlejuice', 'Riko', 5, 'Gila, kocak, penuh gaya. Nostalgia terbaik!', '2024-12-05 13:30:00', NULL, NULL),
(20, 'Beetlejuice Beetlejuice', 'Sinta', 4, 'Seru dan unik, tapi beberapa joke kurang kena.', '2024-12-06 06:10:00', NULL, NULL),
(21, 'Civil War', 'Agus', 5, 'Konflik intens dan adegan perang epik. Wajib tonton.', '2024-11-15 11:00:00', NULL, NULL),
(22, 'Civil War', 'Nadia', 4, 'Bagus, meskipun beberapa subplot terasa dipaksakan.', '2024-11-16 03:22:00', NULL, NULL),
(23, 'Detective Conan: The Million-Dollar Pentagram', 'Hendra', 5, 'Mystery yang cerdas dan pacingnya pas.', '2024-10-02 13:05:00', NULL, NULL),
(24, 'Detective Conan: The Million-Dollar Pentagram', 'Rina', 4, 'Seru untuk fans Conan, ending memuaskan.', '2024-10-03 02:44:00', NULL, NULL),
(25, 'Venom 3', 'Bagas', 5, 'Chemistry antara Eddie dan Venom makin lucu, ngakak terus!', '2025-09-14 05:15:00', NULL, NULL),
(26, 'Venom 3', 'Intan', 4, 'Aksi padat tapi ada beberapa CGI yang kurang halus.', '2025-09-15 03:42:00', NULL, NULL),
(27, 'Venom 3', 'Joko', 3, 'Ceritanya seru tapi terlalu singkat.', '2025-09-16 14:10:00', NULL, NULL),
(28, 'Venom 3', 'Silvi', 5, 'Soundtrack-nya keren banget, cocok sama atmosfer film.', '2025-09-17 07:25:00', NULL, NULL),
(29, 'Venom 3', 'Rio', 4, 'Lucu, seru, tapi endingnya terlalu cepat.', '2025-09-18 12:10:00', NULL, NULL),
(30, 'Venom 3', 'Hana', 2, 'Agak bosan di tengah film, kurang klimaks.', '2025-09-19 04:33:00', NULL, NULL),
(31, 'Venom 3', 'Rendy', 5, 'Venom makin gokil, suka banget sama karakternya!', '2025-09-20 06:02:00', NULL, NULL),
(32, 'Venom 3', 'Melati', 4, 'Komedinya pas, tapi sisi emosionalnya kurang terasa.', '2025-09-21 09:45:00', NULL, NULL),
(33, 'Venom 3', 'Kevin', 3, 'Lumayan, tapi bisa lebih baik dari film kedua.', '2025-09-22 08:00:00', NULL, NULL),
(34, 'Venom 3', 'Agnes', 1, 'Cerita berantakan dan terlalu banyak dialog aneh.', '2025-09-23 03:30:00', NULL, NULL),
(35, 'Inside Out 2', 'Aulia', 5, 'Bener-bener nyentuh, hampir nangis di akhir.', '2025-08-22 06:40:00', NULL, NULL),
(36, 'Inside Out 2', 'Taufik', 4, 'Anak-anak suka banget, lucu dan penuh makna.', '2025-08-23 09:22:00', NULL, NULL),
(37, 'Inside Out 2', 'Yani', 5, 'Pesan moralnya keren banget, apalagi soal remaja.', '2025-08-24 02:50:00', NULL, NULL),
(38, 'Inside Out 2', 'Vina', 3, 'Visual bagus tapi pacing agak lambat.', '2025-08-25 12:05:00', NULL, NULL),
(39, 'Inside Out 2', 'Dodi', 5, 'Animasinya detail dan emosionalnya kuat.', '2025-08-26 14:12:00', NULL, NULL),
(40, 'Inside Out 2', 'Wulan', 2, 'Kurang seru dibanding film pertamanya.', '2025-08-27 04:05:00', NULL, NULL),
(41, 'Inside Out 2', 'Jefri', 4, 'Ide baru menarik, apalagi karakter Anxiety.', '2025-08-28 11:33:00', NULL, NULL),
(42, 'Inside Out 2', 'Rara', 5, 'Suka banget sama pesan tentang penerimaan diri.', '2025-08-29 08:22:00', NULL, NULL),
(43, 'Inside Out 2', 'Iqbal', 3, 'Sedikit membosankan di tengah film.', '2025-08-30 02:19:00', NULL, NULL),
(44, 'Inside Out 2', 'Gina', 1, 'Kurang lucu, terlalu banyak dialog serius.', '2025-08-31 07:55:00', NULL, NULL),
(45, 'Avatar 2', 'Andre', 5, 'Visual lautnya gila sih, keren banget!', '2025-07-03 02:35:00', NULL, NULL),
(46, 'Avatar 2', 'Mega', 4, 'Cerita bagus tapi terlalu panjang.', '2025-07-04 10:10:00', NULL, NULL),
(47, 'Avatar 2', 'Reza', 5, '3 jam terasa cepat, world-building luar biasa.', '2025-07-05 05:15:00', NULL, NULL),
(48, 'Avatar 2', 'Nana', 3, 'Bagus tapi kurang dramatis dibanding yang pertama.', '2025-07-06 12:30:00', NULL, NULL),
(49, 'Avatar 2', 'Omar', 5, 'Karya sinematik yang luar biasa, wajib nonton di bioskop.', '2025-07-07 09:55:00', NULL, NULL),
(50, 'Avatar 2', 'Fina', 2, 'Ceritanya terlalu standar, cuma visual aja yang oke.', '2025-07-08 04:20:00', NULL, NULL),
(51, 'Avatar 2', 'Yoga', 5, 'Efek visual terbaik tahun ini!', '2025-07-09 06:42:00', NULL, NULL),
(52, 'Avatar 2', 'Kiki', 4, 'Sound design-nya imersif banget.', '2025-07-10 11:23:00', NULL, NULL),
(53, 'Avatar 2', 'Bima', 3, 'Kurang greget di bagian konflik keluarga.', '2025-07-11 03:45:00', NULL, NULL),
(54, 'Avatar 2', 'Tata', 1, 'Bosan, plotnya bisa ditebak.', '2025-07-12 01:30:00', NULL, NULL),
(55, 'Bad Boys 4', 'Dian', 5, 'Will Smith masih karismatik, pasangan terbaik!', '2025-06-20 08:40:00', NULL, NULL),
(56, 'Bad Boys 4', 'Ferry', 4, 'Lelucon khasnya masih bikin ngakak.', '2025-06-21 03:10:00', NULL, NULL),
(57, 'Bad Boys 4', 'Sinta', 5, 'Sinematografi dan pacing-nya pas banget.', '2025-06-22 13:05:00', NULL, NULL),
(58, 'Bad Boys 4', 'Rangga', 3, 'Biasa aja, plotnya standar.', '2025-06-23 02:40:00', NULL, NULL),
(59, 'Bad Boys 4', 'Dewi', 4, 'Fun, tapi terlalu banyak ledakan ga perlu.', '2025-06-24 09:18:00', NULL, NULL),
(60, 'Bad Boys 4', 'Dedi', 2, 'Chemistry-nya mulai menurun, agak maksa.', '2025-06-25 07:45:00', NULL, NULL),
(61, 'Bad Boys 4', 'Putra', 5, 'Suka banget bagian kejar-kejaran mobil!', '2025-06-26 11:55:00', NULL, NULL),
(62, 'Bad Boys 4', 'Eka', 4, 'Plot twist-nya lumayan mengejutkan.', '2025-06-27 05:20:00', NULL, NULL),
(63, 'Bad Boys 4', 'Roni', 3, 'Aksi seru tapi dialog terlalu banyak bercanda.', '2025-06-28 02:12:00', NULL, NULL),
(64, 'Bad Boys 4', 'Mila', 1, 'Garing, terlalu banyak humor receh.', '2025-06-29 12:45:00', NULL, NULL),
(65, 'Civil War', 'Yoga', 5, 'Film perang modern yang intens banget!', '2024-11-17 11:40:00', NULL, NULL),
(66, 'Civil War', 'Putri', 4, 'Bagus banget tapi endingnya sedih.', '2024-11-18 08:25:00', NULL, NULL),
(67, 'Civil War', 'Adi', 5, 'Realistis dan bikin tegang sepanjang film.', '2024-11-19 13:30:00', NULL, NULL),
(68, 'Civil War', 'Clara', 3, 'Visual keren tapi ceritanya agak berat.', '2024-11-20 03:50:00', NULL, NULL),
(69, 'Civil War', 'Bayu', 5, 'Soundtrack-nya powerful banget.', '2024-11-21 10:18:00', NULL, NULL),
(70, 'Civil War', 'Tari', 4, 'Ceritanya padat, tapi emosional.', '2024-11-22 12:15:00', NULL, NULL),
(71, 'Civil War', 'Rico', 3, 'Banyak adegan perang yang terlalu panjang.', '2024-11-23 06:05:00', NULL, NULL),
(72, 'Civil War', 'Novi', 2, 'Sulit diikuti, terlalu serius.', '2024-11-24 04:25:00', NULL, NULL),
(73, 'Civil War', 'Rama', 5, 'Film politik terbaik tahun ini!', '2024-11-25 07:33:00', NULL, NULL),
(74, 'Civil War', 'Lala', 1, 'Bosan, terlalu banyak dialog berat.', '2024-11-26 02:22:00', NULL, NULL),
(75, 'Mission: Impossible - The Final Reckoning', 'Dian', 5, 'Aksi Tom Cruise di sini gila sih, luar biasa!', '2025-05-07 07:10:00', NULL, NULL),
(76, 'Mission: Impossible - The Final Reckoning', 'Wawan', 4, 'Ceritanya makin kompleks tapi tetap seru.', '2025-05-08 12:15:00', NULL, NULL),
(77, 'Mission: Impossible - The Final Reckoning', 'Salsa', 5, 'Soundtrack dan tension filmnya dapet banget.', '2025-05-09 06:50:00', NULL, NULL),
(78, 'Mission: Impossible - The Final Reckoning', 'Yudi', 3, 'Bagus tapi terlalu panjang durasinya.', '2025-05-10 03:40:00', NULL, NULL),
(79, 'Mission: Impossible - The Final Reckoning', 'Tina', 5, 'Film spionase paling keren yang pernah saya tonton.', '2025-05-11 04:25:00', NULL, NULL),
(80, 'Mission: Impossible - The Final Reckoning', 'Adit', 4, 'Action mantap tapi endingnya agak gantung.', '2025-05-12 02:35:00', NULL, NULL),
(81, 'Mission: Impossible - The Final Reckoning', 'Novi', 2, 'Kebanyakan adegan lari-lari, agak membosankan.', '2025-05-13 08:30:00', NULL, NULL),
(82, 'Mission: Impossible - The Final Reckoning', 'Bagus', 5, 'Setiap misi bikin tegang, sinematografinya keren.', '2025-05-14 10:10:00', NULL, NULL),
(83, 'Mission: Impossible - The Final Reckoning', 'Rani', 4, 'Film padat aksi, tapi dialognya agak bertele-tele.', '2025-05-15 12:40:00', NULL, NULL),
(84, 'Mission: Impossible - The Final Reckoning', 'Edo', 1, 'Kurang greget, sekuel ini tidak sebagus yang lalu.', '2025-05-16 05:00:00', NULL, NULL),
(85, 'Wicked', 'Mira', 5, 'Musikalnya indah banget, bikin merinding.', '2025-04-12 09:40:00', NULL, NULL),
(86, 'Wicked', 'Yoga', 4, 'Visual dan kostumnya mewah sekali.', '2025-04-13 03:10:00', NULL, NULL),
(87, 'Wicked', 'Tasya', 5, 'Aktor utamanya keren, suaranya powerful.', '2025-04-14 07:22:00', NULL, NULL),
(88, 'Wicked', 'Fahri', 3, 'Ceritanya agak bertele tapi masih enjoyable.', '2025-04-15 11:05:00', NULL, NULL),
(89, 'Wicked', 'Santi', 4, 'Pesan moralnya bagus, terutama soal persahabatan.', '2025-04-16 04:00:00', NULL, NULL),
(90, 'Wicked', 'Rafi', 2, 'Terlalu panjang dan banyak nyanyiannya.', '2025-04-17 12:50:00', NULL, NULL),
(91, 'Wicked', 'Nina', 5, 'Koreografi panggungnya luar biasa.', '2025-04-18 14:00:00', NULL, NULL),
(92, 'Wicked', 'Bimo', 4, 'Alur ceritanya manis, cocok untuk keluarga.', '2025-04-19 08:15:00', NULL, NULL),
(93, 'Wicked', 'Lili', 3, 'Beberapa bagian terasa lambat.', '2025-04-20 10:30:00', NULL, NULL),
(94, 'Wicked', 'Arga', 1, 'Bosan banget, tidak sesuai ekspektasi.', '2025-04-21 05:40:00', NULL, NULL),
(95, 'Thunderbolts', 'Tono', 5, 'Konsep antihero-nya keren banget.', '2025-03-04 04:20:00', NULL, NULL),
(96, 'Thunderbolts', 'Maya', 4, 'Chemistry antar karakter kuat.', '2025-03-05 07:30:00', NULL, NULL),
(97, 'Thunderbolts', 'Dedi', 5, 'Aksi dan efek spesialnya keren abis.', '2025-03-06 12:40:00', NULL, NULL),
(98, 'Thunderbolts', 'Novi', 3, 'Bagus tapi agak sulit diikuti di awal.', '2025-03-07 02:15:00', NULL, NULL),
(99, 'Thunderbolts', 'Rio', 4, 'Plot twist-nya nggak ketebak.', '2025-03-08 11:10:00', NULL, NULL),
(100, 'Thunderbolts', 'Lina', 2, 'Banyak adegan datar, pacing lambat.', '2025-03-09 06:05:00', NULL, NULL),
(101, 'Thunderbolts', 'Imam', 4, 'Visual dan tone-nya bagus.', '2025-03-10 09:45:00', NULL, NULL),
(102, 'Thunderbolts', 'Vera', 3, 'Kurang pengembangan karakter.', '2025-03-11 13:20:00', NULL, NULL),
(103, 'Thunderbolts', 'Reno', 5, 'Superhero team-up yang fresh!', '2025-03-12 05:35:00', NULL, NULL),
(104, 'Thunderbolts', 'Tika', 1, 'Cerita membingungkan dan datar.', '2025-03-13 04:10:00', NULL, NULL),
(105, 'The Fantastic Four: First Steps', 'Yudha', 5, 'Akhirnya versi yang bagus setelah sekian lama!', '2025-02-16 06:00:00', NULL, NULL),
(106, 'The Fantastic Four: First Steps', 'Lina', 4, 'Ceritanya solid, karakter lebih hidup.', '2025-02-17 04:40:00', NULL, NULL),
(107, 'The Fantastic Four: First Steps', 'Agung', 5, 'CGI-nya jauh lebih baik dari film sebelumnya.', '2025-02-18 08:50:00', NULL, NULL),
(108, 'The Fantastic Four: First Steps', 'Vina', 3, 'Masih banyak celah tapi lumayan menghibur.', '2025-02-19 11:20:00', NULL, NULL),
(109, 'The Fantastic Four: First Steps', 'Reza', 4, 'Cocok banget buat nonton bareng keluarga.', '2025-02-20 13:15:00', NULL, NULL),
(110, 'The Fantastic Four: First Steps', 'Reno', 2, 'Villain-nya kurang menarik.', '2025-02-21 02:10:00', NULL, NULL),
(111, 'The Fantastic Four: First Steps', 'Mila', 5, 'Bagus banget! Akhirnya reboot yang sukses.', '2025-02-22 10:00:00', NULL, NULL),
(112, 'The Fantastic Four: First Steps', 'Dodi', 4, 'Ceritanya kuat, akting solid.', '2025-02-23 12:25:00', NULL, NULL),
(113, 'The Fantastic Four: First Steps', 'Gita', 3, 'Cukup menghibur tapi terlalu cepat selesai.', '2025-02-24 03:40:00', NULL, NULL),
(114, 'The Fantastic Four: First Steps', 'Fadil', 1, 'Terlalu datar dan mudah ditebak.', '2025-02-25 07:30:00', NULL, NULL),
(115, 'The Substance', 'Fani', 5, 'Plot psikologis yang mind-blowing!', '2025-01-22 11:30:00', NULL, NULL),
(116, 'The Substance', 'Eka', 4, 'Menegangkan dari awal sampai akhir.', '2025-01-23 04:00:00', NULL, NULL),
(117, 'The Substance', 'Rama', 3, 'Ceritanya agak lambat tapi tetap menarik.', '2025-01-24 07:40:00', NULL, NULL),
(118, 'The Substance', 'Sari', 5, 'Film horror dengan twist luar biasa.', '2025-01-25 13:10:00', NULL, NULL),
(119, 'The Substance', 'Vito', 4, 'Visual disturbing tapi unik.', '2025-01-26 05:50:00', NULL, NULL),
(120, 'The Substance', 'Caca', 2, 'Terlalu aneh dan bikin bingung.', '2025-01-27 02:30:00', NULL, NULL),
(121, 'The Substance', 'Bayu', 5, 'Film yang bikin mikir dalam.', '2025-01-28 06:25:00', NULL, NULL),
(122, 'The Substance', 'Nana', 3, 'Ceritanya berat, tidak semua orang suka.', '2025-01-29 12:10:00', NULL, NULL),
(123, 'The Substance', 'Rio', 4, 'Ending-nya tidak terduga sama sekali.', '2025-01-30 03:05:00', NULL, NULL),
(124, 'The Substance', 'Tomi', 1, 'Gak ngerti ceritanya, membingungkan banget.', '2025-01-31 09:50:00', NULL, NULL),
(125, 'Beetlejuice Beetlejuice', 'Rina', 5, 'Humor dan atmosfernya keren banget.', '2024-12-07 03:15:00', NULL, NULL),
(126, 'Beetlejuice Beetlejuice', 'Rizal', 4, 'Penuh gaya khas Tim Burton.', '2024-12-08 05:20:00', NULL, NULL),
(127, 'Beetlejuice Beetlejuice', 'Dewi', 5, 'Nostalgia dan lucu sekaligus spooky.', '2024-12-09 11:00:00', NULL, NULL),
(128, 'Beetlejuice Beetlejuice', 'Rafi', 3, 'Cukup menghibur, meski alur agak lambat.', '2024-12-10 07:30:00', NULL, NULL),
(129, 'Beetlejuice Beetlejuice', 'Fira', 4, 'Sinematik dan unik.', '2024-12-11 10:25:00', NULL, NULL),
(130, 'Beetlejuice Beetlejuice', 'Tomi', 2, 'Banyak lelucon yang gak lucu.', '2024-12-12 04:45:00', NULL, NULL),
(131, 'Beetlejuice Beetlejuice', 'Nana', 5, 'Kreatif banget! Anak-anak suka.', '2024-12-13 12:10:00', NULL, NULL),
(132, 'Beetlejuice Beetlejuice', 'Aldo', 3, 'Beberapa bagian terlalu absurd.', '2024-12-14 09:40:00', NULL, NULL),
(133, 'Beetlejuice Beetlejuice', 'Sinta', 4, 'Visualnya keren banget.', '2024-12-15 13:30:00', NULL, NULL),
(134, 'Beetlejuice Beetlejuice', 'Rama', 1, 'Garing dan aneh, tidak cocok dengan saya.', '2024-12-16 02:50:00', NULL, NULL),
(135, 'Detective Conan: The Million-Dollar Pentagram', 'Andra', 5, 'Kasusnya seru banget, plot twist gila!', '2024-10-04 02:20:00', NULL, NULL),
(136, 'Detective Conan: The Million-Dollar Pentagram', 'Dita', 4, 'Mystery yang solid, ending memuaskan.', '2024-10-05 11:15:00', NULL, NULL),
(137, 'Detective Conan: The Million-Dollar Pentagram', 'Tegar', 5, 'Ceritanya menarik dan bikin mikir.', '2024-10-06 07:00:00', NULL, NULL),
(138, 'Detective Conan: The Million-Dollar Pentagram', 'Lulu', 3, 'Kurang aksi, tapi teka-teki bagus.', '2024-10-07 03:40:00', NULL, NULL),
(139, 'Detective Conan: The Million-Dollar Pentagram', 'Gilang', 4, 'Pengungkapan kasusnya keren banget.', '2024-10-08 12:25:00', NULL, NULL),
(140, 'Detective Conan: The Million-Dollar Pentagram', 'Benny', 2, 'Terlalu banyak dialog, jadi agak bosan.', '2024-10-09 06:30:00', NULL, NULL),
(141, 'Detective Conan: The Million-Dollar Pentagram', 'Vera', 5, 'Suka banget! Conan makin pintar aja.', '2024-10-10 08:50:00', NULL, NULL),
(142, 'Detective Conan: The Million-Dollar Pentagram', 'Wina', 3, 'Bagus tapi bisa lebih singkat.', '2024-10-11 04:45:00', NULL, NULL),
(143, 'Detective Conan: The Million-Dollar Pentagram', 'Ardi', 4, 'Alurnya smooth dan menarik.', '2024-10-12 09:10:00', NULL, NULL),
(144, 'Detective Conan: The Million-Dollar Pentagram', 'Rika', 1, 'Monoton dan terlalu panjang.', '2024-10-13 02:00:00', NULL, NULL),
(145, 'Inside Out 2', 'Rendi', 5, 'Tidak Tahu', '2025-11-21 05:32:27', 'Buram', 'Merah');

-- --------------------------------------------------------

--
-- Table structure for table `riwayatbooking`
--

CREATE TABLE `riwayatbooking` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `film` varchar(100) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `kursi` varchar(100) DEFAULT NULL,
  `nomorpesanan` varchar(50) DEFAULT NULL,
  `nomor_pesanan` varchar(50) DEFAULT NULL,
  `bukti` varchar(255) DEFAULT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `riwayatbooking`
--

INSERT INTO `riwayatbooking` (`id`, `nama`, `film`, `jumlah`, `kursi`, `nomorpesanan`, `nomor_pesanan`, `bukti`, `tanggal`) VALUES
(19, 'Rendy Putra Pratama Herwanto', 'Inside Out 2', 1, 'A3', NULL, 'BK000053', NULL, '2025-12-06 10:39:07'),
(20, 'Elgan Sevi Pramudita', 'Avatar 2', 1, 'E1', NULL, 'BK000054', NULL, '2025-12-07 00:16:12');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `created_at`) VALUES
(1, 'Rendy Putra Pratama Herwanto', '672024074@student.uksw.edu', '$2y$10$Gh2km7apGB8VEWDqJ7/K.uMnGeHINFlQULT/56023AeoNQnm34THS', '2025-12-06 14:42:11'),
(2, 'M Jonatra Ardyansyah', '672024065@student.uksw.edu', '$2y$10$i7gMxm.Pw1gh5D/3CfVjUui5IPQ6FYczb1bMKraUysQ15WrCpoGMK', '2025-12-06 17:40:41'),
(3, 'Elgan Sevi Pramudita', '672024097@student.uksw.edu', '$2y$10$/M/ckXyfaDfsQH17sW5.4.MTD2a/7fw./PkjfX5SWG1/K1E81mOhi', '2025-12-06 17:43:06'),
(4, 'Abram Ary Setia Budi', '672024059@student.uksw.edu', '$2y$10$z/L6EWSU4c0VJ6.B42NUou2WvhQKiEJ62EIgd6G1a8TK8ULMCu7Hq', '2025-12-06 17:44:25'),
(5, 'Atabik Maulana Firdaus', '672024062@student.uksw.edu', '$2y$10$IgDVDQzvIeNxMXatqUtEv.M72xb4YV.2Gj4FXFDOocDd7JYiW77zm', '2025-12-06 17:46:13');

-- --------------------------------------------------------

--
-- Table structure for table `vouchers`
--

CREATE TABLE `vouchers` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `type` enum('percent','fixed') NOT NULL,
  `value` decimal(10,2) NOT NULL,
  `min_total` decimal(12,2) DEFAULT 0.00,
  `expire_at` datetime DEFAULT NULL,
  `usage_limit` int(11) DEFAULT NULL,
  `used_count` int(11) DEFAULT 0,
  `active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vouchers`
--

INSERT INTO `vouchers` (`id`, `code`, `type`, `value`, `min_total`, `expire_at`, `usage_limit`, `used_count`, `active`, `created_at`) VALUES
(1, 'BIOSKOP10', 'percent', 10.00, 50000.00, '2025-12-31 23:59:59', NULL, 0, 1, '2025-11-10 08:50:44'),
(2, 'FIX5000', 'fixed', 5000.00, 0.00, '2025-12-31 23:59:59', 1000, 0, 1, '2025-11-10 08:50:44'),
(3, 'QR50', 'percent', 50.00, 100000.00, '2025-11-30 23:59:59', 100, 0, 1, '2025-11-10 08:50:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booked_seats`
--
ALTER TABLE `booked_seats`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_film_seat` (`film_id`,`seat_number`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`),
  ADD KEY `film_id` (`film_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `film_id` (`film_id`);

--
-- Indexes for table `film`
--
ALTER TABLE `film`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_voucher_code` (`voucher_code`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_deadline` (`payment_deadline`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `riwayatbooking`
--
ALTER TABLE `riwayatbooking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booked_seats`
--
ALTER TABLE `booked_seats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `film`
--
ALTER TABLE `film`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=146;

--
-- AUTO_INCREMENT for table `riwayatbooking`
--
ALTER TABLE `riwayatbooking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booked_seats`
--
ALTER TABLE `booked_seats`
  ADD CONSTRAINT `booked_seats_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `booked_seats_ibfk_2` FOREIGN KEY (`film_id`) REFERENCES `film` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`film_id`) REFERENCES `film` (`id`);

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`film_id`) REFERENCES `film` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

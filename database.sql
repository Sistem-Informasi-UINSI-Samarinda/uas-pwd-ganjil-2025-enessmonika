-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2025 at 09:24 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `caffe_notes`
--

-- --------------------------------------------------------

--
-- Table structure for table `cafes`
--

CREATE TABLE `cafes` (
  `cafe_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `address` text DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `rating` decimal(3,2) DEFAULT NULL,
  `price_range` varchar(50) DEFAULT NULL,
  `gambar_cafe` varchar(225) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cafes`
--

INSERT INTO `cafes` (`cafe_id`, `name`, `address`, `location`, `description`, `rating`, `price_range`, `gambar_cafe`, `created_at`) VALUES
(12, 'Filosofi Kopi', 'JL. Melawai 6 No.8, Jakarta Selatan ', 'Jakarta', 'Café ikonik dengan konsep cerita di setiap racikan kopi. Suasananya hangat, artistik, dan cocok untuk ngobrol santai maupun refleksi pribadi.', 9.00, '60.000', '693f33dd51866_cafe1 (2).jpeg', '2025-12-14 22:02:05'),
(13, 'Kopi Kalyan', 'JL. Cikajang No, 61, Kebayoran Baru, Jakarta Selatan', 'Jakarta', 'Specialty coffe dengan kualitas biji kopi tinggi dan interior minimalis. Favorit pecinta manual brew dan kopi serius', 9.20, '65.000', '693f376c4c89d_cafe3.jpeg', '2025-12-14 22:17:16'),
(14, 'Two Hands Full', 'JL. Cimanuk No.17, Bandung', 'Bandung', 'Cafe cozy dengan suasana tenang, terkenal dengan kopi dan brunch. Cocok untuk kerja santai dan nongkrong lama ', 9.00, '70.000', '693f3bac6db45_cafe4.jpeg', '2025-12-14 22:35:24'),
(16, 'Sejiwa Coffe', 'JL. Progo No.15, Bandung', 'Bandung', 'Cafe modern dengan desain clean dan menu kopi serta pastry yang konsisten. Banyak dikunjungi anak muda dan pekerja kreatif', 9.10, '55.000', '693f4a47e5f96_cafe6.jpeg', '2025-12-14 23:37:43'),
(17, 'Revolver Espresso', 'JL. Kayu Aya No.3, Seminyak, Bali', 'Bali', 'Cafe populer di kawasan wisata dengan cita rasa kopi kuat dan interior unik. Sering jadi tujuan turis lokal maupaun mancanegara ', 9.30, '85.000', '6940089803d59_Revolver1.jpeg', '2025-12-15 13:09:44'),
(18, 'Seniman Coffe Studio', 'JL. Sriwedari No.5, Ubud, Bali', 'Bali', 'Coffe studio dengan konsep edukasi kopi dan roasting sendiri. Suasana artistik dan sangat fokus pada kualitas kopi', 9.40, '80.000', '69400c0ff2082_bali4.jpeg', '2025-12-15 13:24:31'),
(19, 'Klinik Kopi ', 'JL. Kaliurang Km 7, yogyakarta ', 'Yogyakarta', 'cafe kecil dengan konsep edukasi kopi. pengunjung diajak memahami kopi secara mendalam, suasana sangat tenang dan khas jogja', 9.50, '50.000', '69400e7d3b46f_Jogja.jpeg', '2025-12-15 13:34:53'),
(20, 'Blanco Coffe & Books', 'JL. Kranggan No. 30, Yogyakarta', 'Yogyakarta', 'Perpaduan cafe dan toko buku dengan nuansa santai. Cocok untuk membaca, diskusi, dan ngopi ringin', 8.80, '45.000', '69401170f1539_kopi.jpeg', '2025-12-15 13:47:28'),
(21, 'Pot O Tiam', 'JL. Gamelan No.7, Samarinda', 'Samarinda', 'cafe begaya kopitiam klasik dengan suasana hangat dan santai, cocok untuk nongkrong ringan dan menikmati kopi sehari-hari tanpa suasana yang terlalu formal', 8.60, '45.000', '69401aceeda8f_WhatsApp Image 2025-12-15 at 22.22.24.jpeg', '2025-12-15 14:27:26'),
(22, 'Aming Coffe ', 'Jl. Gajah Mada, Pontianak', 'Pontianak', 'Kedai kopi lagendaris Pontianak yang terkenal dengan kopi tradisional khasnya. Suasana sederhana namun autentik', 9.00, '30.000', '694020d76c1bd_WhatsApp Image 2025-12-15 at 22.52.26.jpeg', '2025-12-15 14:53:11'),
(23, 'Kedai Lopay', 'Muara Kedang, Kalimantan Timur', 'Muara Kedang', 'Kedai kopi kecil khas kampung yang sederhana dan apa adanya. Fokus untuk tempat ngopi santai warga sekitar, tanpa menu makanan berat, lebih ke kopi, teh, dan jajanan ringan.', 7.80, '20.000', '6940238c477a9_WhatsApp Image 2025-12-15 at 23.00.11 (2).jpeg', '2025-12-15 15:04:44'),
(24, 'Titik Koma ', 'Jl. Pangeran Antasari No.20B, Samarinda', 'Samarinda', 'Cafe modern dengan konsep minimalis yang cocok untuk nongkrong, kerja ringan, atau meeting santai. Tempatnya cukup tenang dengan pilihan kopi dan minuman kekinian.', 8.00, '50.000', '6940fcc264e5f_WhatsApp Image 2025-12-16 at 14.27.16.jpeg', '2025-12-16 06:31:30'),
(26, 'Popolo Coffe', 'Jl. Binamarga, Bogor', 'Bogor', 'Cafe dengan suasana nyaman dan menu kopi berkualitas. Sering dijadikan tempat kerja dan diskusi santai.', 9.10, '55.000', '694104d673992_popolo.jpeg', '2025-12-16 07:05:58'),
(27, 'Dacoffe', 'Jl. Bung Tomo No.16, Samarinda', 'Samarinda', 'Cafe yang berada di dekat Sungai Mahakam dengan pemandangan langsung ke arah Jembatan Kembar Samarinda. Suasananya santai dan sejuk, cocok untuk nongkrong sore atau malam sambil menikmati kopi dengan view sungai dan lalu lintas kapal', 8.30, '45.000', '69410a0e25723_WhatsApp Image 2025-12-16 at 15.24.34.jpeg', '2025-12-16 07:28:14');

-- --------------------------------------------------------

--
-- Table structure for table `cafe_photos`
--

CREATE TABLE `cafe_photos` (
  `photo_id` int(11) NOT NULL,
  `cafe_id` int(11) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cafe_photos`
--

INSERT INTO `cafe_photos` (`photo_id`, `cafe_id`, `photo`, `created_at`) VALUES
(7, 12, '1765749773_0_cafe2.jpeg', '2025-12-14 22:02:53'),
(8, 12, '1765749788_0_menu1.jpeg', '2025-12-14 22:03:08'),
(9, 12, '1765749804_0_menu2.jpeg', '2025-12-14 22:03:24'),
(10, 13, '1765750671_0_cafe2.jpeg', '2025-12-14 22:17:51'),
(11, 13, '1765750685_0_menu3.jpeg', '2025-12-14 22:18:05'),
(12, 13, '1765750699_0_menu4.jpeg', '2025-12-14 22:18:19'),
(13, 14, '1765751746_0_menu.jpeg', '2025-12-14 22:35:46'),
(14, 14, '1765751763_0_WhatsApp Image 2025-12-15 at 06.29.32.jpeg', '2025-12-14 22:36:03'),
(15, 14, '1765751776_0_WhatsApp Image 2025-12-15 at 06.29.33.jpeg', '2025-12-14 22:36:16'),
(20, 16, '1765755487_0_WhatsApp Image 2025-12-15 at 07.30.28.jpeg', '2025-12-14 23:38:07'),
(21, 16, '1765755503_0_WhatsApp Image 2025-12-15 at 07.30.28 (1).jpeg', '2025-12-14 23:38:23'),
(22, 16, '1765755518_0_download.jpeg', '2025-12-14 23:38:38'),
(23, 17, '1765804218_0_Revolver espresso.jpeg', '2025-12-15 13:10:18'),
(24, 17, '1765804232_0_revolver2.jpeg', '2025-12-15 13:10:32'),
(25, 17, '1765804245_0_revolver3.jpeg', '2025-12-15 13:10:45'),
(26, 18, '1765805092_0_bali1.jpeg', '2025-12-15 13:24:52'),
(27, 18, '1765805105_0_bali3.jpeg', '2025-12-15 13:25:05'),
(28, 18, '1765805175_0_bali2.jpeg', '2025-12-15 13:26:15'),
(29, 19, '1765805767_0_download (1).jpeg', '2025-12-15 13:36:07'),
(30, 19, '1765805908_0_📍Kopi Klotok, Yogyakarta, Jawa Timur.jpeg', '2025-12-15 13:38:28'),
(31, 19, '1765805920_0_Hazelnut Latte.jpeg', '2025-12-15 13:38:40'),
(32, 20, '1765806469_0_download (2).jpeg', '2025-12-15 13:47:49'),
(33, 20, '1765806687_0_download (3).jpeg', '2025-12-15 13:51:27'),
(34, 20, '1765806700_0_Kopi, buku, shopping.jpeg', '2025-12-15 13:51:40'),
(35, 21, '1765808898_0_WhatsApp Image 2025-12-15 at 22.22.25.jpeg', '2025-12-15 14:28:18'),
(36, 21, '1765808928_0_WhatsApp Image 2025-12-15 at 22.22.24 (1).jpeg', '2025-12-15 14:28:48'),
(37, 21, '1765808965_0_WhatsApp Image 2025-12-15 at 22.22.23.jpeg', '2025-12-15 14:29:25'),
(38, 22, '1765810412_0_Aming cofee Pontianak.jpeg', '2025-12-15 14:53:32'),
(39, 22, '1765810427_0_WhatsApp Image 2025-12-15 at 22.52.25.jpeg', '2025-12-15 14:53:47'),
(40, 22, '1765810441_0_WhatsApp Image 2025-12-15 at 22.52.25 (1).jpeg', '2025-12-15 14:54:01'),
(41, 23, '1765811117_0_WhatsApp Image 2025-12-15 at 23.00.11 (1).jpeg', '2025-12-15 15:05:17'),
(42, 23, '1765811142_0_WhatsApp Image 2025-12-15 at 23.00.11.jpeg', '2025-12-15 15:05:42'),
(43, 23, '1765811247_0_WhatsApp Image 2025-12-15 at 23.01.24.jpeg', '2025-12-15 15:07:27'),
(44, 24, '1765866729_0_after lunch snacks (1).jpeg', '2025-12-16 06:32:09'),
(45, 24, '1765866750_0_WhatsApp Image 2025-12-16 at 14.27.17.jpeg', '2025-12-16 06:32:30'),
(46, 24, '1765866770_0_WhatsApp Image 2025-12-16 at 14.27.16 (1).jpeg', '2025-12-16 06:32:50'),
(47, 26, '1765868788_0_cafe.jpeg', '2025-12-16 07:06:28'),
(48, 26, '1765868802_0_download (4).jpeg', '2025-12-16 07:06:42'),
(49, 26, '1765868818_0_download (5).jpeg', '2025-12-16 07:06:58'),
(50, 27, '1765870118_0_kwn.jpeg', '2025-12-16 07:28:38'),
(51, 27, '1765870136_0_WhatsApp Image 2025-12-16 at 15.24.35.jpeg', '2025-12-16 07:28:56'),
(52, 27, '1765870158_0_WhatsApp Image 2025-12-16 at 15.24.35 (1).jpeg', '2025-12-16 07:29:18');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `cafe_id` int(11) NOT NULL,
  `pros` text DEFAULT NULL,
  `cons` text DEFAULT NULL,
  `rating` decimal(3,2) DEFAULT NULL,
  `reviewer` varchar(100) DEFAULT 'Owner',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`review_id`, `cafe_id`, `pros`, `cons`, `rating`, `reviewer`, `created_at`) VALUES
(6, 12, 'Rasa kopi konsisten, konsep cerita kopinya kuat, suasana hangat dan ikonik', 'Tempat kadang ramai, kurang cocok kalau mau kerja', 9.00, 'Andi Pratama', '2025-12-14 22:06:53'),
(7, 13, 'Kualitas kopi serius, barista informatif, interior minimalis nyaman.', 'Harga sedikit lebih mahal untuk pengunjung casual', 9.20, 'Rina Wulandari', '2025-12-14 22:20:14'),
(8, 14, 'Tempat tenang, cocok kerja lama, kopi dan makanan seimbang kualitasnya', 'parkiran terbatas di jam ramai', 9.00, 'Fajar Nugroho', '2025-12-14 22:38:03'),
(9, 16, 'Desain modern, kopi ringan mudah dinikmati, suasana bersih.', 'Menu makanan tidak terlalu banyak variasi', 9.10, 'Nadya Putri', '2025-12-14 23:40:30'),
(10, 17, 'Rasa kopi kuat dan khas, ambience unik, cocok buat nongkrong santai', 'Sering penuh dan harus antri', 9.30, 'Kevin Santoso ', '2025-12-15 13:12:45'),
(11, 18, 'Edukatif, kopi berkualitas tinggi, konsep roating sendiri menarik', 'Tidak terlalu cocok untuk pengunjung yang ingin cepat', 9.40, 'Maya Lestari', '2025-12-15 13:30:44'),
(12, 19, 'Edukasi kopi mendalam, suasana tenang, pengalaman ngopi berbeda', 'Tidak menerima banyak pengunjung', 9.50, 'Dimas Saputra', '2025-12-15 13:53:39'),
(13, 20, 'Nyaman untuk membaca, suasana santai, harga ramah.', 'Kopi tidak terlalu fokus ke specialty', 8.80, 'Siska Rahma', '2025-12-15 13:55:13'),
(14, 21, 'Suasana nyaman, harga terjangkau, konsep kopitiam klasik, pelayanan ramah.', 'Tempat duduk terbatas, pilihan menu kopi specialty masih sedikit', 8.60, 'Moni', '2025-12-15 14:37:26'),
(15, 23, 'Harga sangat terjangkau, suasana kampung yang tenang, cocok untuk ngobrol santai, terasa akrab.', 'Tidak tersedia makanan berat, fasilitas terbatas, pilihan menu masih sedikit.', 7.80, 'Nabila Putri', '2025-12-15 15:14:38'),
(16, 24, 'Tempat nyaman dan bersih, interior estetik, WiFi cukup stabil, cocok untuk WFC', 'Harga relatif lebih mahal dibanding cafe kecil, saat jam ramai agak berisik', 8.40, 'Siska ', '2025-12-16 06:34:49'),
(17, 26, 'Suasana nyaman, kopi enak, cocok kerja atau ngobrol santai.', 'Area Indoor agak terbatas', 9.00, 'Intan Permata', '2025-12-16 07:08:37'),
(18, 27, 'Pemandangan sungai dan Jembatan Kembar yang menarik, suasana tenang, cocok untuk bersantai dan ngobrol lama.', 'Bisa cukup ramai di jam tertentu, area parkir bebas', 8.30, 'Zulfa', '2025-12-16 07:31:38');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `nama_lengkap`, `created_at`) VALUES
(1, 'monika', 'admin@admin.com', '$2y$10$NzEgL7ytVyIg.iY.8//c4ugAZpfVvRslxQb/jWjwOHnXFCltbbHEO', 'Administrator Website', '2025-12-13 12:10:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cafes`
--
ALTER TABLE `cafes`
  ADD PRIMARY KEY (`cafe_id`);

--
-- Indexes for table `cafe_photos`
--
ALTER TABLE `cafe_photos`
  ADD PRIMARY KEY (`photo_id`),
  ADD KEY `cafe_id` (`cafe_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `cafe_id` (`cafe_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cafes`
--
ALTER TABLE `cafes`
  MODIFY `cafe_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `cafe_photos`
--
ALTER TABLE `cafe_photos`
  MODIFY `photo_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cafe_photos`
--
ALTER TABLE `cafe_photos`
  ADD CONSTRAINT `cafe_photos_ibfk_1` FOREIGN KEY (`cafe_id`) REFERENCES `cafes` (`cafe_id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`cafe_id`) REFERENCES `cafes` (`cafe_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

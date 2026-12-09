-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 09, 2026 at 06:42 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pnc_lost_and_found`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED DEFAULT NULL,
  `actor_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `actor_role` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `action_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_report_code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `details` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `actor_name`, `actor_role`, `action_type`, `target_report_code`, `details`, `ip_address`, `created_at`) VALUES
(1, 3, 'Siti Aminah', 'mahasiswa', 'CREATE_REPORT', '#LF-1004', 'Melaporkan temuan KTM Mahasiswa NIM 202601009 di Meja Kantin Utama Kampus.', '127.0.0.1', '2026-12-09 04:48:21'),
(2, 2, 'Bripka Suhartono (Pos Utama)', 'satpam', 'VERIFY_HANDOVER', '#LF-1004', 'Verifikasi SOP & serah terima barang #LF-1004 kepada Nadia Putri (202601009). Nomor BA: BA/LF-PNC/2026/09/001.', '127.0.0.1', '2026-12-09 04:48:21'),
(3, 2, 'Bripka Suhartono (Pos Barat)', 'satpam', 'VERIFY_HANDOVER', '#LF-1007', 'Verifikasi SOP & serah terima barang #LF-1007 kepada Raka Wijaya (202601045). Nomor BA: BA/LF-PNC/2026/09/002.', '127.0.0.1', '2026-12-09 04:48:21'),
(4, 2, 'Bripka Suhartono (Pos Utama)', 'satpam', 'VERIFY_HANDOVER', '#LF-1009', 'Verifikasi SOP & serah terima barang #LF-1009 kepada Dimas Saputra (202601077). Nomor BA: BA/LF-PNC/2026/09/003.', '127.0.0.1', '2026-12-09 04:48:21'),
(5, 1, 'Administrator Sistem PNC', 'admin', 'LOGIN', NULL, 'Pengguna berhasil login ke sistem.', '::1', '2026-12-09 05:26:27'),
(6, 1, 'Administrator Sistem PNC', 'admin', 'LOGOUT', NULL, 'Pengguna keluar dari sistem.', '::1', '2026-12-09 05:26:35'),
(7, 1, 'Administrator Sistem PNC', 'admin', 'LOGIN', NULL, 'Pengguna berhasil login ke sistem.', '::1', '2026-12-09 05:27:30'),
(8, 1, 'Administrator Sistem PNC', 'admin', 'LOGOUT', NULL, 'Pengguna keluar dari sistem.', '::1', '2026-12-09 05:27:59'),
(9, 1, 'Administrator Sistem PNC', 'admin', 'LOGIN', NULL, 'Pengguna berhasil login ke sistem.', '::1', '2026-12-09 06:15:43'),
(10, 1, 'Administrator Sistem PNC', 'admin', 'LOGOUT', NULL, 'Pengguna keluar dari sistem.', '::1', '2026-12-09 06:16:08'),
(11, 1, 'Administrator Sistem PNC', 'admin', 'LOGIN', NULL, 'Pengguna berhasil login ke sistem.', '::1', '2026-12-09 06:18:04'),
(12, 1, 'Administrator Sistem PNC', 'admin', 'LOGOUT', NULL, 'Pengguna keluar dari sistem.', '::1', '2026-12-09 06:18:27'),
(13, 3, 'Mahasiswa PNC', 'mahasiswa', 'LOGIN', NULL, 'Pengguna berhasil login ke sistem.', '::1', '2026-12-09 06:18:39'),
(14, 3, 'Mahasiswa PNC', 'mahasiswa', 'LOGOUT', NULL, 'Pengguna keluar dari sistem.', '::1', '2026-12-09 06:19:29'),
(15, 1, 'Administrator Sistem PNC', 'admin', 'LOGIN', NULL, 'Pengguna berhasil login ke sistem.', '::1', '2026-12-09 06:19:39');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int UNSIGNED NOT NULL,
  `slug` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '?',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `slug`, `name`, `icon`, `description`) VALUES
(1, 'elektronik', 'Elektronik & Gadget', '💻', 'Laptop, smartphone, flashdisk, charger'),
(2, 'dokumen', 'Dokumen & Identitas', '🪪', 'KTM, KTP, SIM, STNK, kartu ATM'),
(3, 'pribadi', 'Tas, Pakaian & Aksesoris', '🎒', 'Dompet, tas ransel, jaket almamater, tumbler, kacamata'),
(4, 'kunci', 'Kunci & Kendaraan', '🔑', 'Kunci motor/mobil, helm, perlengkapan kendaraan'),
(5, 'lainnya', 'Lain-lain', '📦', 'Barang temuan lainnya di area kampus');

-- --------------------------------------------------------

--
-- Table structure for table `handovers`
--

CREATE TABLE `handovers` (
  `id` int UNSIGNED NOT NULL,
  `ba_number` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `item_id` int UNSIGNED NOT NULL,
  `verified_by_user_id` int UNSIGNED DEFAULT NULL,
  `officer_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_name_nim` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `handover_date` date NOT NULL,
  `identity_photo_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `handover_photo_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `verification_notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `handovers`
--

INSERT INTO `handovers` (`id`, `ba_number`, `item_id`, `verified_by_user_id`, `officer_name`, `recipient_name_nim`, `handover_date`, `identity_photo_path`, `handover_photo_path`, `verification_notes`, `created_at`) VALUES
(1, 'BA/LF-PNC/2026/09/001', 4, 2, 'Bripka Suhartono (Pos Utama)', 'Nadia Putri (202601009)', '2026-09-15', 'assets/images/default-item.svg', 'assets/images/default-item.svg', 'Foto wajah & NIM pada KTM cocok dengan identitas pengambil.', '2026-12-09 04:48:21'),
(2, 'BA/LF-PNC/2026/09/002', 7, 2, 'Bripka Suhartono (Pos Barat)', 'Raka Wijaya (202601045)', '2026-09-14', 'assets/images/default-item.svg', 'assets/images/default-item.svg', 'Pemilik menyebutkan ciri khusus pin di kerah jaket almamater.', '2026-12-09 04:48:21'),
(3, 'BA/LF-PNC/2026/09/003', 9, 2, 'Bripka Suhartono (Pos Utama)', 'Dimas Saputra (202601077)', '2026-09-13', 'assets/images/default-item.svg', 'assets/images/default-item.svg', 'Pemilik membuka folder tugas akhir di dalam flashdisk sebagai bukti.', '2026-12-09 04:48:21');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int UNSIGNED NOT NULL,
  `report_code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` int UNSIGNED NOT NULL,
  `reported_by_user_id` int UNSIGNED DEFAULT NULL,
  `item_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `found_date` date NOT NULL,
  `found_time` time DEFAULT NULL,
  `found_location` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `custody_location` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pos Satpam Gedung Utama',
  `photo_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'assets/images/default-item.svg',
  `finder_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `finder_nim_nidn` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `finder_email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `finder_phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('diamankan','dikembalikan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diamankan',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `report_code`, `category_id`, `reported_by_user_id`, `item_name`, `description`, `found_date`, `found_time`, `found_location`, `custody_location`, `photo_path`, `finder_name`, `finder_nim_nidn`, `finder_email`, `finder_phone`, `status`, `created_at`, `updated_at`) VALUES
(1, '#LF-1001', 3, 3, 'Dompet Kulit Cokelat', 'Berisi KTM atas nama Ahmad Rizky, kartu ATM, dan sejumlah uang tunai.', '2026-09-16', '10:15:00', 'Area Gedung Perpustakaan Lantai 2', 'Pos Satpam Gedung Utama', 'https://images.unsplash.com/photo-1627123424574-724758594e93?w=700&auto=format&fit=crop&q=80', 'Ahmad Rizky', '202601001', 'ahmad@pnc.ac.id', '081211110001', 'diamankan', '2026-12-09 04:48:21', '2026-12-09 04:48:21'),
(2, '#LF-1002', 4, 2, 'Kunci Motor Honda Vario', 'Kunci kontak motor matic Honda hitam dengan gantungan kunci akrilik.', '2026-09-15', '14:30:00', 'Parkiran Barat Kampus (Dekat Tiang B-3)', 'Pos Satpam Parkir Barat', 'https://images.unsplash.com/photo-1582139329536-e7284fece509?w=700&auto=format&fit=crop&q=80', 'Satpam Gedung B', 'SATPAM-02', 'satpam.barat@pnc.ac.id', '081211110002', 'diamankan', '2026-12-09 04:48:21', '2026-12-09 04:48:21'),
(3, '#LF-1003', 4, 3, 'Helm KYT TT Course Hitam', 'Helm full-face hitam doff, visor smoke, ada stiker logo fakultas teknik.', '2026-09-17', '16:00:00', 'Parkiran Sepeda Motor Kuliah Terpadu', 'Pos Satpam Gedung Utama', 'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?w=700&auto=format&fit=crop&q=80', 'Budi Santoso', '202601003', 'budi@pnc.ac.id', '081211110003', 'diamankan', '2026-12-09 04:48:21', '2026-12-09 04:48:21'),
(4, '#LF-1004', 2, 3, 'KTM Mahasiswa NIM 202601009', 'Kartu Tanda Mahasiswa PNC atas nama Nadia Putri jurusan Teknik Informatika.', '2026-09-14', '12:20:00', 'Meja Kantin Utama Kampus', 'Telah Diambil Pemilik (Pos Utama)', 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=600&auto=format&fit=crop&q=80', 'Siti Aminah', '202601004', 'siti@pnc.ac.id', '081211110004', 'dikembalikan', '2026-12-09 04:48:21', '2026-12-09 04:48:21'),
(5, '#LF-1005', 1, 1, 'Laptop ASUS Vivobook 14 Silver', 'Dilengkapi charger original, terdapat stiker GitHub di cover belakang.', '2026-09-18', '15:45:00', 'Lab Komputer Jaringan 3 Gedung C', 'Pos Satpam Pusat', 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=700&auto=format&fit=crop&q=80', 'Dosen TI', '198505052012121002', 'dosen.ti@pnc.ac.id', '081211110005', 'diamankan', '2026-12-09 04:48:21', '2026-12-09 04:48:21'),
(6, '#LF-1006', 3, 2, 'Tumbler Corkcicle Biru Navy', 'Tumbler stainless Corkcicle biru gelap, tutup transparan hitam.', '2026-09-19', '09:10:00', 'Ruang Baca Perpustakaan Kampus', 'Pos Satpam Gedung Utama', 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?w=700&auto=format&fit=crop&q=80', 'Petugas Kebersihan', 'STAFF-06', 'kebersihan@pnc.ac.id', '081211110006', 'diamankan', '2026-12-09 04:48:21', '2026-12-09 04:48:21'),
(7, '#LF-1007', 3, 3, 'Jaket Almamater PNC Ukuran L', 'Jaket almamater biru dongker Politeknik Negeri Cilacap ukuran L.', '2026-09-13', '17:10:00', 'Tribun Olahraga Kampus', 'Telah Diambil Pemilik (Pos Barat)', 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=600&auto=format&fit=crop&q=80', 'Hendra Pratama', '202601007', 'hendra@pnc.ac.id', '081211110007', 'dikembalikan', '2026-12-09 04:48:21', '2026-12-09 04:48:21'),
(8, '#LF-1008', 3, 3, 'Kacamata Minus Frame Titanium', 'Frame titanium hitam doff, lensa minus sekitar -2.50 dalam kotak abu-abu.', '2026-09-20', '13:05:00', 'Musholla Gedung Teknik Elektro', 'Pos Satpam Gedung Elektro', 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=700&auto=format&fit=crop&q=80', 'Nur Aini', '202601008', 'nuraini@pnc.ac.id', '081211110008', 'diamankan', '2026-12-09 04:48:21', '2026-12-09 04:48:21'),
(9, '#LF-1009', 1, 1, 'Flashdisk SanDisk 64GB Merah', 'Flashdisk Cruzer Blade 64GB warna merah hitam berisi file proyek.', '2026-09-12', '11:40:00', 'Lab Multimedia Komputer', 'Telah Diambil Pemilik (Pos Utama)', 'https://images.unsplash.com/photo-1624823183493-5f2575298a03?w=600&auto=format&fit=crop&q=80', 'Laboran TI', 'STAFF-09', 'laboran@pnc.ac.id', '081211110009', 'dikembalikan', '2026-12-09 04:48:21', '2026-12-09 04:48:21'),
(10, '#LF-1010', 3, 2, 'Tas Ransel Eiger Hitam Abu', 'Tas ransel backpack Eiger 25L berisi buku catatan kuliah informatika dan kotak pensil.', '2026-09-21', '14:15:00', 'Gazebo Utama Depan Rektorat', 'Pos Satpam Gedung Utama', 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=700&auto=format&fit=crop&q=80', 'Satpam Pos Barat', 'SATPAM-03', 'satpam.pos@pnc.ac.id', '081211110010', 'diamankan', '2026-12-09 04:48:21', '2026-12-09 04:48:21');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int UNSIGNED NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nim_nidn` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `full_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','satpam','mahasiswa') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'mahasiswa',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `nim_nidn`, `full_name`, `email`, `phone`, `password_hash`, `role`, `created_at`) VALUES
(1, 'admin', '198801012015041001', 'Administrator Sistem PNC', 'admin@pnc.ac.id', '081234567801', '$2y$10$8YgfGx3s2UDUtP/15CXe..NkNEGyhvnq2QZXPtFxT9zCcvun9swnW', 'admin', '2026-12-09 04:48:21'),
(2, 'satpam', 'SATPAM-01', 'Bripka Suhartono (Pos Utama)', 'satpam@pnc.ac.id', '081234567802', '$2y$10$ncNqLNteOVNBQiyZYk5.VuEbnZ0VqJt1dWhGPepn1IbV3yxImoWDK', 'satpam', '2026-12-09 04:48:21'),
(3, 'mhs', '2026019928', 'Mahasiswa PNC', 'mahasiswa@pnc.ac.id', '081234567803', '$2y$10$cm/r.XRnSWLUPHhG0BLx0uv69VXapI1PqQs//sOAwtNqKaIMeIFti', 'mahasiswa', '2026-12-09 04:48:21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_audit_user` (`user_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `handovers`
--
ALTER TABLE `handovers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ba_number` (`ba_number`),
  ADD UNIQUE KEY `item_id` (`item_id`),
  ADD KEY `fk_handovers_officer` (`verified_by_user_id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `report_code` (`report_code`),
  ADD KEY `fk_items_category` (`category_id`),
  ADD KEY `fk_items_user` (`reported_by_user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `handovers`
--
ALTER TABLE `handovers`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `handovers`
--
ALTER TABLE `handovers`
  ADD CONSTRAINT `fk_handovers_item` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_handovers_officer` FOREIGN KEY (`verified_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `fk_items_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_items_user` FOREIGN KEY (`reported_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

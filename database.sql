-- =====================================================
-- DATABASE: Padel Court Booking System
-- Compatible: InfinityFree (MySQL 5.x / MariaDB)
-- =====================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+07:00";

-- =====================================================
-- Tabel: lapangan
-- =====================================================
CREATE TABLE IF NOT EXISTS `lapangan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_lapangan` varchar(100) NOT NULL,
  `jenis` enum('indoor','outdoor') NOT NULL DEFAULT 'indoor',
  `harga_per_jam` decimal(10,2) NOT NULL DEFAULT '0.00',
  `status` enum('tersedia','tidak_tersedia') NOT NULL DEFAULT 'tersedia',
  `fasilitas` text,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- =====================================================
-- Tabel: pelanggan
-- PERBAIKAN: Hapus UNIQUE KEY di email karena email bisa kosong/null
-- =====================================================
CREATE TABLE IF NOT EXISTS `pelanggan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `no_hp` varchar(20) NOT NULL,
  `alamat` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- =====================================================
-- Tabel: booking
-- =====================================================
CREATE TABLE IF NOT EXISTS `booking` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_booking` varchar(20) NOT NULL,
  `pelanggan_id` int(11) NOT NULL,
  `lapangan_id` int(11) NOT NULL,
  `tanggal_main` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `durasi_jam` int(11) NOT NULL DEFAULT '1',
  `total_bayar` decimal(10,2) NOT NULL DEFAULT '0.00',
  `status` enum('pending','dikonfirmasi','dibatalkan','selesai') NOT NULL DEFAULT 'pending',
  `catatan` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_booking` (`kode_booking`),
  KEY `pelanggan_id` (`pelanggan_id`),
  KEY `lapangan_id` (`lapangan_id`),
  CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `booking_ibfk_2` FOREIGN KEY (`lapangan_id`) REFERENCES `lapangan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- =====================================================
-- Data Sample: Lapangan
-- =====================================================
INSERT INTO `lapangan` (`nama_lapangan`, `jenis`, `harga_per_jam`, `status`, `fasilitas`) VALUES
('Lapangan A - Premium', 'indoor', 150000.00, 'tersedia', 'AC, Lampu LED, Karpet Premium, Loker'),
('Lapangan B - Standard', 'indoor', 100000.00, 'tersedia', 'Lampu LED, Karpet Standard, Toilet'),
('Lapangan C - Outdoor', 'outdoor', 75000.00, 'tersedia', 'Tribun Penonton, Parkir Luas, Kantin'),
('Lapangan D - VIP', 'indoor', 200000.00, 'tersedia', 'AC, Lampu LED, Karpet Premium, Loker, Shower, Pantry');

-- =====================================================
-- Data Sample: Pelanggan
-- =====================================================
INSERT INTO `pelanggan` (`nama`, `email`, `no_hp`, `alamat`) VALUES
('Budi Santoso', 'budi@email.com', '081234567890', 'Jl. Merdeka No. 10, Pekanbaru'),
('Siti Rahayu', 'siti@email.com', '082345678901', 'Jl. Sudirman No. 25, Pekanbaru'),
('Ahmad Fauzi', 'ahmad@email.com', '083456789012', 'Jl. Diponegoro No. 5, Pekanbaru');

-- =====================================================
-- Data Sample: Booking
-- =====================================================
INSERT INTO `booking` (`kode_booking`, `pelanggan_id`, `lapangan_id`, `tanggal_main`, `jam_mulai`, `jam_selesai`, `durasi_jam`, `total_bayar`, `status`, `catatan`) VALUES
('BK-20240701-001', 1, 1, '2024-07-01', '08:00:00', '10:00:00', 2, 300000.00, 'selesai', 'Booking pertama'),
('BK-20240702-002', 2, 2, '2024-07-02', '14:00:00', '16:00:00', 2, 200000.00, 'dikonfirmasi', ''),
('BK-20240703-003', 3, 3, '2024-07-03', '09:00:00', '11:00:00', 2, 150000.00, 'pending', 'Tolong siapkan bola');

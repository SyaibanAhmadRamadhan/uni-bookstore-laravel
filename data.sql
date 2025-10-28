-- Database: uni_bookstore
-- Generated: 2025-10-28

-- --------------------------------------------------------
-- Struktur Tabel: penerbit
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `penerbit` (
  `id` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` varchar(200) NOT NULL,
  `kota` varchar(50) NOT NULL,
  `telepon` varchar(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Data Tabel: penerbit
-- --------------------------------------------------------

INSERT INTO `penerbit` (`id`, `nama`, `alamat`, `kota`, `telepon`, `created_at`, `updated_at`) VALUES
('SP01', 'Penerbit Informatika', 'Jl. Buah Batu No. 121', 'Bandung', '0813-2220-1946', NOW(), NOW()),
('SP02', 'Andi Offset', 'Jl. Suryalaya IX No.3', 'Bandung', '0878-3903-0688', NOW(), NOW()),
('SP03', 'Danendra', 'Jl Moch. Toha 44', 'Bandung', '022-5201215', NOW(), NOW());

-- --------------------------------------------------------
-- Struktur Tabel: buku
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `buku` (
  `id` varchar(10) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `nama_buku` varchar(200) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `stok` int(11) NOT NULL,
  `penerbit_id` varchar(10) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `buku_penerbit_id_foreign` (`penerbit_id`),
  CONSTRAINT `buku_penerbit_id_foreign` FOREIGN KEY (`penerbit_id`) REFERENCES `penerbit` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Data Tabel: buku
-- --------------------------------------------------------

INSERT INTO `buku` (`id`, `kategori`, `nama_buku`, `harga`, `stok`, `penerbit_id`, `created_at`, `updated_at`) VALUES
('K1001', 'Keilmuan', 'Analisis & Perancangan Sistem Informasi', 50000.00, 60, 'SP01', NOW(), NOW()),
('K1002', 'Keilmuan', 'Artifical Intelligence', 45000.00, 60, 'SP01', NOW(), NOW()),
('K2003', 'Keilmuan', 'Autocad 3 Dimensi', 40000.00, 25, 'SP01', NOW(), NOW()),
('B1001', 'Bisnis', 'Bisnis Online', 75000.00, 9, 'SP01', NOW(), NOW()),
('K3004', 'Keilmuan', 'Cloud Computing Technology', 85000.00, 15, 'SP01', NOW(), NOW()),
('B1002', 'Bisnis', 'Etika Bisnis dan Tanggung Jawab Sosial', 67500.00, 20, 'SP01', NOW(), NOW()),
('N1001', 'Novel', 'Cahaya Di Penjuru Hati', 68000.00, 10, 'SP02', NOW(), NOW()),
('N1002', 'Novel', 'Aku Ingin Cerita', 48000.00, 12, 'SP03', NOW(), NOW());

-- --------------------------------------------------------
-- End of SQL Script
-- --------------------------------------------------------

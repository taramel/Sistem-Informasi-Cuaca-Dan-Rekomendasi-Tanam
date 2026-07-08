-- =====================================================================
-- SICUAT - Sistem Informasi Cuaca dan Rekomendasi Tanam
-- Database Schema
-- Engine: MySQL / MariaDB
-- =====================================================================

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

CREATE DATABASE IF NOT EXISTS `sicuat` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sicuat`;

-- ---------------------------------------------------------------------
-- Tabel: users
-- Menyimpan akun pengguna lintas peran (admin, penyuluh, petani)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','petani') NOT NULL DEFAULT 'petani',
  `no_telepon` VARCHAR(20) DEFAULT NULL,
  `foto` VARCHAR(255) DEFAULT NULL,
  `wilayah_id` INT UNSIGNED DEFAULT NULL,
  `status` ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `reset_token` VARCHAR(64) DEFAULT NULL,
  `reset_token_expired_at` DATETIME DEFAULT NULL,
  `last_login` DATETIME DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_username` (`username`),
  UNIQUE KEY `uq_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tabel: wilayah
-- Master wilayah/kecamatan/desa cakupan pemantauan cuaca
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `wilayah`;
CREATE TABLE `wilayah` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_wilayah` VARCHAR(100) NOT NULL,
  `kabupaten` VARCHAR(100) NOT NULL,
  `provinsi` VARCHAR(100) NOT NULL,
  `latitude` DECIMAL(10,7) DEFAULT NULL,
  `longitude` DECIMAL(10,7) DEFAULT NULL,
  `ketinggian_mdpl` INT DEFAULT NULL,
  `jenis_tanah_dominan` VARCHAR(100) DEFAULT NULL,
  `keterangan` TEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_nama_kabupaten` (`nama_wilayah`, `kabupaten`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_wilayah` FOREIGN KEY (`wilayah_id`) REFERENCES `wilayah`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;

-- ---------------------------------------------------------------------
-- Tabel: data_cuaca
-- Catatan kondisi cuaca harian per wilayah (input manual / sinkron API)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `data_cuaca`;
CREATE TABLE `data_cuaca` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `wilayah_id` INT UNSIGNED NOT NULL,
  `tanggal` DATE NOT NULL,
  `suhu_min` DECIMAL(5,2) NOT NULL COMMENT 'Celcius',
  `suhu_max` DECIMAL(5,2) NOT NULL COMMENT 'Celcius',
  `suhu_rata` DECIMAL(5,2) NOT NULL COMMENT 'Celcius',
  `kelembapan` DECIMAL(5,2) NOT NULL COMMENT 'persen',
  `curah_hujan` DECIMAL(6,2) NOT NULL DEFAULT 0 COMMENT 'mm per hari',
  `kecepatan_angin` DECIMAL(5,2) DEFAULT NULL COMMENT 'km per jam',
  `kondisi_langit` ENUM('cerah','cerah_berawan','berawan','hujan_ringan','hujan_sedang','hujan_lebat','badai') NOT NULL DEFAULT 'cerah',
  `intensitas_uv` DECIMAL(4,2) DEFAULT NULL,
  `sumber_data` ENUM('manual','bmkg_api','openweather_api') NOT NULL DEFAULT 'manual',
  `dicatat_oleh` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_wilayah_tanggal` (`wilayah_id`, `tanggal`),
  KEY `idx_tanggal` (`tanggal`),
  CONSTRAINT `fk_cuaca_wilayah` FOREIGN KEY (`wilayah_id`) REFERENCES `wilayah`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cuaca_user` FOREIGN KEY (`dicatat_oleh`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tabel: kategori_tanaman
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `kategori_tanaman`;
CREATE TABLE `kategori_tanaman` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_kategori` VARCHAR(50) NOT NULL,
  `icon` VARCHAR(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_nama_kategori` (`nama_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tabel: komoditas
-- Master tanaman beserta syarat tumbuh ideal, dipakai engine rekomendasi
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `komoditas`;
CREATE TABLE `komoditas` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kategori_id` INT UNSIGNED DEFAULT NULL,
  `nama_komoditas` VARCHAR(100) NOT NULL,
  `nama_latin` VARCHAR(100) DEFAULT NULL,
  `gambar` VARCHAR(255) DEFAULT NULL,
  `suhu_min_ideal` DECIMAL(5,2) NOT NULL,
  `suhu_max_ideal` DECIMAL(5,2) NOT NULL,
  `curah_hujan_min_ideal` DECIMAL(6,2) NOT NULL COMMENT 'mm per bulan',
  `curah_hujan_max_ideal` DECIMAL(6,2) NOT NULL COMMENT 'mm per bulan',
  `kelembapan_min_ideal` DECIMAL(5,2) NOT NULL,
  `kelembapan_max_ideal` DECIMAL(5,2) NOT NULL,
  `jenis_tanah_cocok` VARCHAR(150) DEFAULT NULL,
  `ph_tanah_min` DECIMAL(3,1) DEFAULT NULL,
  `ph_tanah_max` DECIMAL(3,1) DEFAULT NULL,
  `lama_masa_tanam_hari` INT DEFAULT NULL,
  `musim_tanam_ideal` ENUM('musim_hujan','musim_kemarau','sepanjang_tahun') NOT NULL DEFAULT 'sepanjang_tahun',
  `kebutuhan_sinar_matahari` ENUM('penuh','sebagian','rendah') NOT NULL DEFAULT 'penuh',
  `deskripsi` TEXT DEFAULT NULL,
  `tips_perawatan` TEXT DEFAULT NULL,
  `status` ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_nama_komoditas` (`nama_komoditas`),
  KEY `idx_kategori` (`kategori_id`),
  CONSTRAINT `fk_komoditas_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_tanaman`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tabel: rekomendasi
-- Hasil perhitungan engine rekomendasi (skor kesesuaian per wilayah/tanggal)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `rekomendasi`;
CREATE TABLE `rekomendasi` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `wilayah_id` INT UNSIGNED NOT NULL,
  `komoditas_id` INT UNSIGNED NOT NULL,
  `data_cuaca_id` INT UNSIGNED NOT NULL,
  `tanggal_rekomendasi` DATE NOT NULL,
  `skor_suhu` DECIMAL(5,2) NOT NULL,
  `skor_curah_hujan` DECIMAL(5,2) NOT NULL,
  `skor_kelembapan` DECIMAL(5,2) NOT NULL,
  `skor_total` DECIMAL(5,2) NOT NULL COMMENT 'rata-rata tertimbang 0 sampai 100',
  `kategori_kesesuaian` ENUM('sangat_sesuai','sesuai','cukup_sesuai','tidak_sesuai') NOT NULL,
  `catatan_analisis` TEXT DEFAULT NULL,
  `dibuat_oleh` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_wilayah_tanggal` (`wilayah_id`, `tanggal_rekomendasi`),
  KEY `idx_komoditas` (`komoditas_id`),
  CONSTRAINT `fk_rekom_wilayah` FOREIGN KEY (`wilayah_id`) REFERENCES `wilayah`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rekom_komoditas` FOREIGN KEY (`komoditas_id`) REFERENCES `komoditas`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rekom_cuaca` FOREIGN KEY (`data_cuaca_id`) REFERENCES `data_cuaca`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rekom_user` FOREIGN KEY (`dibuat_oleh`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tabel: lahan_petani
-- Lahan milik petani yang dipantau, terhubung ke wilayah
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `lahan_petani`;
CREATE TABLE `lahan_petani` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `wilayah_id` INT UNSIGNED NOT NULL,
  `nama_lahan` VARCHAR(100) NOT NULL,
  `luas_lahan` DECIMAL(8,2) DEFAULT NULL COMMENT 'meter persegi',
  `jenis_tanah` VARCHAR(100) DEFAULT NULL,
  `komoditas_aktif_id` INT UNSIGNED DEFAULT NULL,
  `tanggal_tanam` DATE DEFAULT NULL,
  `estimasi_panen` DATE DEFAULT NULL,
  `status_lahan` ENUM('persiapan','ditanami','panen','istirahat') NOT NULL DEFAULT 'persiapan',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_lahan_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_lahan_wilayah` FOREIGN KEY (`wilayah_id`) REFERENCES `wilayah`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_lahan_komoditas` FOREIGN KEY (`komoditas_aktif_id`) REFERENCES `komoditas`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tabel: peringatan_cuaca
-- Notifikasi cuaca ekstrem yang berpotensi merugikan tanaman
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `peringatan_cuaca`;
CREATE TABLE `peringatan_cuaca` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `wilayah_id` INT UNSIGNED NOT NULL,
  `judul` VARCHAR(150) NOT NULL,
  `jenis_peringatan` ENUM('banjir','kekeringan','angin_kencang','suhu_ekstrem','hama_potensial') NOT NULL,
  `tingkat_bahaya` ENUM('rendah','sedang','tinggi','darurat') NOT NULL DEFAULT 'sedang',
  `deskripsi` TEXT NOT NULL,
  `rekomendasi_tindakan` TEXT DEFAULT NULL,
  `tanggal_mulai` DATE NOT NULL,
  `tanggal_selesai` DATE DEFAULT NULL,
  `status` ENUM('aktif','berakhir') NOT NULL DEFAULT 'aktif',
  `dibuat_oleh` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_wilayah_status` (`wilayah_id`, `status`),
  CONSTRAINT `fk_peringatan_wilayah` FOREIGN KEY (`wilayah_id`) REFERENCES `wilayah`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_peringatan_user` FOREIGN KEY (`dibuat_oleh`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tabel: artikel
-- Konten edukasi pertanian dan cuaca
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `artikel`;
CREATE TABLE `artikel` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(220) NOT NULL,
  `kategori` ENUM('edukasi_cuaca','teknik_tanam','hama_penyakit','umum') NOT NULL DEFAULT 'umum',
  `gambar_sampul` VARCHAR(255) DEFAULT NULL,
  `ringkasan` VARCHAR(300) DEFAULT NULL,
  `konten` LONGTEXT NOT NULL,
  `penulis_id` INT UNSIGNED DEFAULT NULL,
  `status` ENUM('draft','terbit') NOT NULL DEFAULT 'draft',
  `dilihat` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_slug` (`slug`),
  CONSTRAINT `fk_artikel_user` FOREIGN KEY (`penulis_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tabel: catatan_panen
-- Riwayat panen aktual untuk evaluasi akurasi rekomendasi
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `catatan_panen`;
CREATE TABLE `catatan_panen` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `lahan_id` INT UNSIGNED NOT NULL,
  `tanggal_panen` DATE NOT NULL,
  `hasil_kg` DECIMAL(10,2) DEFAULT NULL,
  `kualitas` ENUM('sangat_baik','baik','cukup','buruk') DEFAULT NULL,
  `catatan` TEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_panen_lahan` FOREIGN KEY (`lahan_id`) REFERENCES `lahan_petani`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tabel: activity_log
-- Audit trail aktivitas pengguna
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `activity_log`;
CREATE TABLE `activity_log` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `aktivitas` VARCHAR(255) NOT NULL,
  `modul` VARCHAR(50) DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_log_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
-- DATA AWAL (SEED)
-- =====================================================================

-- Wilayah contoh (Kalimantan Barat, sesuai konteks pengguna)
INSERT INTO `wilayah` (`nama_wilayah`,`kabupaten`,`provinsi`,`latitude`,`longitude`,`ketinggian_mdpl`,`jenis_tanah_dominan`,`keterangan`) VALUES
('Sambas Kota','Sambas','Kalimantan Barat',1.3667,109.3167,15,'Aluvial','Pusat kota dan dataran rendah'),
('Pemangkat','Sambas','Kalimantan Barat',1.1667,108.9667,10,'Gambut','Wilayah pesisir'),
('Teluk Keramat','Sambas','Kalimantan Barat',1.4833,109.7167,20,'Aluvial','Dataran rendah pertanian'),
('Sajingan Besar','Sambas','Kalimantan Barat',1.6500,109.6167,150,'Latosol','Dataran tinggi perbatasan'),
('Singkawang Tengah','Singkawang','Kalimantan Barat',0.9000,108.9833,25,'Podsolik','Wilayah transisi pesisir-dataran');

-- Kategori tanaman
INSERT INTO `kategori_tanaman` (`nama_kategori`,`icon`) VALUES
('Padi dan Serealia','grain'),
('Sayuran','leaf'),
('Buah-buahan','fruit'),
('Palawija','sprout'),
('Perkebunan','tree');

-- Komoditas dengan syarat tumbuh lengkap
INSERT INTO `komoditas`
(`kategori_id`,`nama_komoditas`,`nama_latin`,`suhu_min_ideal`,`suhu_max_ideal`,`curah_hujan_min_ideal`,`curah_hujan_max_ideal`,`kelembapan_min_ideal`,`kelembapan_max_ideal`,`jenis_tanah_cocok`,`ph_tanah_min`,`ph_tanah_max`,`lama_masa_tanam_hari`,`musim_tanam_ideal`,`kebutuhan_sinar_matahari`,`deskripsi`,`tips_perawatan`) VALUES
(1,'Padi Sawah','Oryza sativa',22,32,150,300,70,90,'Aluvial, Lempung',5.5,7.0,120,'musim_hujan','penuh','Tanaman pangan utama yang membutuhkan air melimpah dan suhu hangat sepanjang masa tanam.','Pastikan irigasi tergenang pada fase vegetatif, kurangi air saat mendekati panen.'),
(2,'Cabai Rawit','Capsicum frutescens',20,30,60,120,60,80,'Lempung berpasir, Aluvial',5.5,6.8,90,'sepanjang_tahun','penuh','Tanaman hortikultura bernilai ekonomi tinggi, rentan terhadap kelembapan berlebih yang memicu busuk buah.','Gunakan mulsa plastik dan jaga drainase agar tidak tergenang saat hujan tinggi.'),
(2,'Bayam','Amaranthus',18,28,80,180,65,85,'Lempung, Gambut matang',6.0,7.0,30,'sepanjang_tahun','sebagian','Sayuran daun cepat panen, cocok untuk lahan sempit dan rotasi tanam singkat.','Panen pada usia muda untuk kualitas daun terbaik, hindari kelebihan air.'),
(3,'Jeruk Siam','Citrus nobilis',20,30,100,200,60,80,'Latosol, Podsolik',5.5,6.5,730,'sepanjang_tahun','penuh','Tanaman buah tahunan yang memerlukan drainase baik dan distribusi hujan merata.','Pangkas tunas air secara rutin, beri pupuk berimbang menjelang musim berbunga.'),
(4,'Jagung','Zea mays',20,32,100,200,55,75,'Lempung, Aluvial',5.6,7.5,100,'sepanjang_tahun','penuh','Palawija dengan toleransi kekeringan moderat, peka terhadap kelebihan air di fase awal.','Lakukan penyiangan gulma intensif pada 30 hari pertama setelah tanam.'),
(4,'Kedelai','Glycine max',20,30,100,180,60,80,'Lempung berpasir',6.0,7.0,85,'musim_kemarau','penuh','Tanaman polong yang sensitif terhadap genangan air berkepanjangan.','Pastikan lahan tidak tergenang, gunakan bedengan tinggi di lahan basah.'),
(5,'Kelapa Sawit','Elaeis guineensis',24,33,150,260,75,90,'Gambut, Latosol',4.5,6.0,365,'sepanjang_tahun','penuh','Tanaman perkebunan jangka panjang yang membutuhkan curah hujan tinggi dan merata.','Buat rorak pada lahan miring untuk menahan limpasan air saat hujan deras.'),
(5,'Karet','Hevea brasiliensis',24,32,150,250,70,90,'Podsolik, Latosol',4.5,6.0,365,'sepanjang_tahun','penuh','Tanaman penghasil lateks yang optimal pada kelembapan tinggi dan suhu stabil.','Hindari penyadapan saat hujan untuk mencegah penyakit pada bidang sadap.');

-- Pengguna contoh
-- Password seluruh akun contoh: password123
INSERT INTO `users` (`nama_lengkap`,`username`,`email`,`password`,`role`,`no_telepon`,`wilayah_id`,`status`) VALUES
('Administrator Sistem','admin','admin@sicuat.id','$2y$10$Gkbk/1IdyesCV7fGKLFIWO8agT/xZlk.cp7OrLX6nKJV.WaIQRgla','admin',NULL,1,'aktif'),
('Hasanudin','petani1','hasanudin@sicuat.id','$2y$10$Gkbk/1IdyesCV7fGKLFIWO8agT/xZlk.cp7OrLX6nKJV.WaIQRgla','petani','081234567002',1,'aktif'),
('Siti Aminah','petani2','siti.aminah@sicuat.id','$2y$10$Gkbk/1IdyesCV7fGKLFIWO8agT/xZlk.cp7OrLX6nKJV.WaIQRgla','petani','081234567003',3,'aktif');

-- Data cuaca contoh 14 hari terakhir untuk wilayah Sambas Kota (id 1)
INSERT INTO `data_cuaca` (`wilayah_id`,`tanggal`,`suhu_min`,`suhu_max`,`suhu_rata`,`kelembapan`,`curah_hujan`,`kecepatan_angin`,`kondisi_langit`,`intensitas_uv`,`sumber_data`) VALUES
(1, CURDATE() - INTERVAL 13 DAY, 24.5, 31.2, 27.8, 78.5, 12.4, 9.2, 'cerah_berawan', 7.2, 'manual'),
(1, CURDATE() - INTERVAL 12 DAY, 25.0, 32.0, 28.5, 75.0, 0.0, 8.5, 'cerah', 8.1, 'manual'),
(1, CURDATE() - INTERVAL 11 DAY, 24.0, 29.5, 26.7, 85.2, 35.6, 12.0, 'hujan_sedang', 5.0, 'manual'),
(1, CURDATE() - INTERVAL 10 DAY, 23.8, 28.0, 25.9, 88.0, 48.2, 14.5, 'hujan_lebat', 4.2, 'manual'),
(1, CURDATE() - INTERVAL 9 DAY, 24.2, 30.1, 27.1, 80.0, 8.0, 10.0, 'berawan', 6.5, 'manual'),
(1, CURDATE() - INTERVAL 8 DAY, 25.5, 32.5, 29.0, 72.0, 0.0, 7.8, 'cerah', 8.8, 'manual'),
(1, CURDATE() - INTERVAL 7 DAY, 25.8, 33.0, 29.4, 70.5, 0.0, 7.0, 'cerah', 9.0, 'manual'),
(1, CURDATE() - INTERVAL 6 DAY, 24.6, 30.8, 27.7, 79.0, 15.2, 9.5, 'cerah_berawan', 7.0, 'manual'),
(1, CURDATE() - INTERVAL 5 DAY, 23.9, 28.4, 26.1, 86.5, 42.0, 13.2, 'hujan_sedang', 4.8, 'manual'),
(1, CURDATE() - INTERVAL 4 DAY, 23.5, 27.8, 25.6, 90.0, 55.4, 16.0, 'hujan_lebat', 3.5, 'manual'),
(1, CURDATE() - INTERVAL 3 DAY, 24.0, 29.0, 26.5, 84.0, 28.6, 11.5, 'hujan_ringan', 5.5, 'manual'),
(1, CURDATE() - INTERVAL 2 DAY, 24.8, 31.5, 28.1, 76.5, 5.2, 9.0, 'cerah_berawan', 7.5, 'manual'),
(1, CURDATE() - INTERVAL 1 DAY, 25.2, 32.2, 28.7, 73.0, 0.0, 8.2, 'cerah', 8.5, 'manual'),
(1, CURDATE(), 25.0, 31.8, 28.4, 74.5, 2.0, 8.8, 'cerah_berawan', 7.9, 'manual');

INSERT INTO `data_cuaca` (`wilayah_id`,`tanggal`,`suhu_min`,`suhu_max`,`suhu_rata`,`kelembapan`,`curah_hujan`,`kecepatan_angin`,`kondisi_langit`,`intensitas_uv`,`sumber_data`) VALUES
(3, CURDATE() - INTERVAL 2 DAY, 23.5, 30.0, 26.8, 82.0, 18.5, 10.5, 'cerah_berawan', 6.8, 'manual'),
(3, CURDATE() - INTERVAL 1 DAY, 23.8, 30.5, 27.2, 80.0, 10.2, 9.8, 'berawan', 7.0, 'manual'),
(3, CURDATE(), 24.0, 31.0, 27.5, 79.5, 6.0, 9.0, 'cerah_berawan', 7.4, 'manual');

-- Lahan petani contoh
INSERT INTO `lahan_petani` (`user_id`,`wilayah_id`,`nama_lahan`,`luas_lahan`,`jenis_tanah`,`komoditas_aktif_id`,`tanggal_tanam`,`estimasi_panen`,`status_lahan`) VALUES
(3,1,'Lahan Belakang Rumah',1200.00,'Aluvial',2, CURDATE() - INTERVAL 20 DAY, CURDATE() + INTERVAL 70 DAY,'ditanami'),
(4,3,'Sawah Blok B',5000.00,'Aluvial',1, CURDATE() - INTERVAL 35 DAY, CURDATE() + INTERVAL 85 DAY,'ditanami');

-- Peringatan cuaca contoh
INSERT INTO `peringatan_cuaca` (`wilayah_id`,`judul`,`jenis_peringatan`,`tingkat_bahaya`,`deskripsi`,`rekomendasi_tindakan`,`tanggal_mulai`,`tanggal_selesai`,`status`,`dibuat_oleh`) VALUES
(1,'Potensi Hujan Lebat Berkepanjangan','banjir','tinggi','Curah hujan dalam tiga hari terakhir tercatat tinggi dan berpotensi menyebabkan genangan pada lahan dataran rendah.','Pastikan saluran drainase lahan terbuka, hindari penanaman komoditas yang sensitif genangan dalam dua minggu ke depan.', CURDATE() - INTERVAL 1 DAY, CURDATE() + INTERVAL 3 DAY,'aktif',2);

-- Artikel edukasi contoh
INSERT INTO `artikel` (`judul`,`slug`,`kategori`,`ringkasan`,`konten`,`penulis_id`,`status`,`dilihat`) VALUES
('Memahami Pengaruh Curah Hujan terhadap Masa Tanam','memahami-pengaruh-curah-hujan-terhadap-masa-tanam','edukasi_cuaca','Curah hujan adalah salah satu faktor utama penentu keberhasilan masa tanam. Artikel ini membahas cara membaca data curah hujan untuk perencanaan tanam.','<p>Curah hujan yang tercatat setiap hari memberikan gambaran penting bagi petani dalam menentukan waktu tanam yang tepat. Setiap komoditas memiliki kebutuhan air yang berbeda, sehingga pemantauan data cuaca secara berkala sangat membantu mengurangi risiko gagal panen.</p><p>Pada musim hujan dengan intensitas tinggi, komoditas yang toleran terhadap genangan seperti padi sawah menjadi pilihan yang lebih aman dibandingkan tanaman hortikultura yang rentan busuk akar.</p>',2,'terbit',45),
('Strategi Bertani Menghadapi Musim Kemarau','strategi-bertani-menghadapi-musim-kemarau','teknik_tanam','Musim kemarau membawa tantangan tersendiri bagi petani, terutama dalam menjaga ketersediaan air bagi tanaman.','<p>Pada musim kemarau, pemilihan komoditas yang memiliki toleransi kekeringan moderat seperti jagung dan kedelai dapat menjadi solusi untuk menjaga produktivitas lahan.</p><p>Penggunaan mulsa organik serta pengaturan jadwal penyiraman yang efisien juga membantu mempertahankan kelembapan tanah dalam kondisi minim hujan.</p>',2,'terbit',32);

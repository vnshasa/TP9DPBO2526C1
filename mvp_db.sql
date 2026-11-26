-- Database: mvp_kandidat_db
-- Tabel kandidat mengikuti struktur starter Modul 10.
-- Tabel lowongan merupakan modul tambahan bertema HR.

CREATE DATABASE IF NOT EXISTS `mvp_kandidat_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `mvp_kandidat_db`;

CREATE TABLE IF NOT EXISTS `kandidat` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `posisi` VARCHAR(100) NOT NULL,
  `domisili` VARCHAR(100) NOT NULL,
  `skorTes` INT(11) NOT NULL DEFAULT 0,
  `pengalamanTahun` INT(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `lowongan` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `namaPosisi` VARCHAR(100) NOT NULL,
  `departemen` VARCHAR(100) NOT NULL,
  `lokasi` VARCHAR(100) NOT NULL,
  `tipePekerjaan` VARCHAR(30) NOT NULL,
  `batasLamaran` DATE NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data awal dari starter project. INSERT IGNORE mencegah duplikasi saat file diimpor ulang.
INSERT IGNORE INTO `kandidat` (`id`, `nama`, `posisi`, `domisili`, `skorTes`, `pengalamanTahun`) VALUES
(1, 'Raka Pratama', 'Backend Developer', 'Bandung', 92, 3),
(2, 'Sinta Maharani', 'UI/UX Designer', 'Jakarta', 88, 2),
(3, 'Dimas Nugroho', 'Data Analyst', 'Yogyakarta', 85, 1),
(4, 'Nadia Kusuma', 'Frontend Developer', 'Surabaya', 90, 2),
(5, 'Bagas Setiawan', 'QA Engineer', 'Bandung', 81, 1);

-- Data awal untuk modul Lowongan.
INSERT IGNORE INTO `lowongan` (`id`, `namaPosisi`, `departemen`, `lokasi`, `tipePekerjaan`, `batasLamaran`) VALUES
(1, 'Backend Developer', 'Technology', 'Bandung', 'Full-time', '2026-12-20'),
(2, 'UI/UX Designer', 'Product', 'Jakarta', 'Full-time', '2026-12-25'),
(3, 'HR Recruitment Intern', 'Human Resources', 'Bandung', 'Internship', '2027-01-05');

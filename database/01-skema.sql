CREATE DATABASE IF NOT EXISTS teatri CHARACTER SET utf8mb4;
USE teatri;
CREATE TABLE IF NOT EXISTS `perdoruesit` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `emri_plote` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `fjalekalimi_hash` varchar(255) NOT NULL,
  `roli` enum('perdorues','admin') NOT NULL DEFAULT 'perdorues',
  `aktiv` tinyint(1) NOT NULL DEFAULT 1,
  `data_krijimit` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `pjeset` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulli` varchar(150) NOT NULL,
  `pershkrimi` text NOT NULL,
  `zhanri` varchar(50) NOT NULL,
  `kohezgjatja_min` smallint(5) unsigned NOT NULL,
  `posteri` varchar(255) DEFAULT NULL,
  `data_krijimit` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `titulli` (`titulli`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `shfaqjet` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pjesa_id` int(11) NOT NULL,
  `salla` varchar(80) NOT NULL,
  `data_ora` datetime NOT NULL,
  `cmimi` decimal(8,2) NOT NULL,
  `totali_ulseve` smallint(5) unsigned NOT NULL,
  `ulset_e_lira` smallint(5) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_shfaqjet_data` (`data_ora`),
  KEY `fk_shfaqjet_pjeset` (`pjesa_id`),
  CONSTRAINT `fk_shfaqjet_pjeset` FOREIGN KEY (`pjesa_id`) REFERENCES `pjeset` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ck_ulset` CHECK (`ulset_e_lira` <= `totali_ulseve`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `rezervimet` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `perdoruesi_id` int(11) NOT NULL,
  `shfaqja_id` int(11) NOT NULL,
  `sasia` tinyint(3) unsigned NOT NULL,
  `totali` decimal(10,2) NOT NULL,
  `kodi_biletes` varchar(255) NOT NULL,
  `statusi` enum('konfirmuar','anuluar') NOT NULL DEFAULT 'konfirmuar',
  `data_rezervimit` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_rezervimet_perdoruesi` (`perdoruesi_id`),
  KEY `fk_rezervimet_shfaqjet` (`shfaqja_id`),
  CONSTRAINT `fk_rezervimet_perdoruesit` FOREIGN KEY (`perdoruesi_id`) REFERENCES `perdoruesit` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rezervimet_shfaqjet` FOREIGN KEY (`shfaqja_id`) REFERENCES `shfaqjet` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ck_sasia` CHECK (`sasia` between 1 and 10)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `auditi_rezervimeve` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rezervimi_id` int(11) NOT NULL,
  `veprimi` enum('INSERT','UPDATE','DELETE') NOT NULL,
  `statusi_i_vjeter` varchar(20) DEFAULT NULL,
  `statusi_i_ri` varchar(20) DEFAULT NULL,
  `sasia_e_vjeter` tinyint(3) unsigned DEFAULT NULL,
  `sasia_e_re` tinyint(3) unsigned DEFAULT NULL,
  `data_ndryshimit` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_auditi_rezervimi` (`rezervimi_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

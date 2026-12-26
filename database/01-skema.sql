CREATE DATABASE IF NOT EXISTS teatri CHARACTER SET utf8mb4;
USE teatri;

CREATE TABLE IF NOT EXISTS `perdoruesit` (
  `id`                INT(11)      NOT NULL AUTO_INCREMENT,
  `emri_plote`        VARCHAR(100) NOT NULL,
  `emri_perdoruesit`  VARCHAR(32)  NULL,
  `email`             VARCHAR(150) NOT NULL,
  `fjalekalimi_hash`  VARCHAR(255) NOT NULL,
  `roli`              ENUM('perdorues','admin') NOT NULL DEFAULT 'perdorues',
  `aktiv`             TINYINT(1)   NOT NULL DEFAULT 1,
  `datelindja`        DATE         NULL,
  `data_krijimit`     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `username_unique` (`emri_perdoruesit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pjeset` (
  `id`               INT(11)              NOT NULL AUTO_INCREMENT,
  `titulli`          VARCHAR(150)         NOT NULL,
  `pershkrimi`       TEXT                 NOT NULL,
  `zhanri`           VARCHAR(50)          NOT NULL,
  `kohezgjatja_min`  SMALLINT(5) UNSIGNED NOT NULL,
  `mosha_min`        TINYINT UNSIGNED     NULL,
  `posteri`          VARCHAR(255)         DEFAULT NULL,
  `data_krijimit`    TIMESTAMP            NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `titulli` (`titulli`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `shfaqjet` (
  `id`             INT(11)              NOT NULL AUTO_INCREMENT,
  `pjesa_id`       INT(11)              NOT NULL,
  `salla`          VARCHAR(80)          NOT NULL,
  `data_ora`       DATETIME             NOT NULL,
  `cmimi`          DECIMAL(8,2)         NOT NULL,
  `totali_ulseve`  SMALLINT(5) UNSIGNED NOT NULL,
  `ulset_e_lira`   SMALLINT(5) UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_shfaqjet_data` (`data_ora`),
  KEY `fk_shfaqjet_pjeset` (`pjesa_id`),
  CONSTRAINT `fk_shfaqjet_pjeset` FOREIGN KEY (`pjesa_id`) REFERENCES `pjeset` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ck_ulset` CHECK (`ulset_e_lira` <= `totali_ulseve`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ofertat` (
  `shfaqja_id`  INT          NOT NULL,
  `zbritja`     TINYINT UNSIGNED NOT NULL CHECK (`zbritja` BETWEEN 1 AND 90),
  PRIMARY KEY (`shfaqja_id`),
  CONSTRAINT `fk_ofertat_shfaqjet` FOREIGN KEY (`shfaqja_id`) REFERENCES `shfaqjet` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `rezervimet` (
  `id`               INT(11)             NOT NULL AUTO_INCREMENT,
  `perdoruesi_id`    INT(11)             NOT NULL,
  `shfaqja_id`       INT(11)             NOT NULL,
  `sasia`            TINYINT(3) UNSIGNED NOT NULL,
  `totali`           DECIMAL(10,2)       NOT NULL,
  `kodi_biletes`     VARCHAR(255)        NOT NULL,
  `statusi`          ENUM('konfirmuar','anuluar') NOT NULL DEFAULT 'konfirmuar',
  `data_rezervimit`  TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_rezervimet_perdoruesi` (`perdoruesi_id`),
  KEY `fk_rezervimet_shfaqjet` (`shfaqja_id`),
  CONSTRAINT `fk_rezervimet_perdoruesit` FOREIGN KEY (`perdoruesi_id`) REFERENCES `perdoruesit` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rezervimet_shfaqjet`    FOREIGN KEY (`shfaqja_id`)    REFERENCES `shfaqjet` (`id`)    ON DELETE CASCADE,
  CONSTRAINT `ck_sasia` CHECK (`sasia` BETWEEN 1 AND 10)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `uleset_rezervuara` (
  `rezervimi_id`  INT            NOT NULL,
  `shfaqja_id`    INT            NOT NULL,
  `numri`         SMALLINT UNSIGNED NOT NULL,
  `vip`           TINYINT(1)     NOT NULL DEFAULT 0,
  `aktive`        TINYINT        DEFAULT 1 CHECK (`aktive` IS NULL OR `aktive` = 1),
  PRIMARY KEY (`rezervimi_id`, `numri`),
  UNIQUE KEY `vend_unik` (`shfaqja_id`, `numri`, `aktive`),
  CONSTRAINT `fk_uleset_rezervimet` FOREIGN KEY (`rezervimi_id`) REFERENCES `rezervimet` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_uleset_shfaqjet`   FOREIGN KEY (`shfaqja_id`)   REFERENCES `shfaqjet` (`id`)  ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `vleresimet` (
  `pjesa_id`         INT          NOT NULL,
  `perdoruesi_id`    INT          NOT NULL,
  `yje`              TINYINT UNSIGNED NOT NULL CHECK (`yje` BETWEEN 1 AND 5),
  `komenti`          VARCHAR(1000) NOT NULL DEFAULT '',
  `publik`           TINYINT(1)   NOT NULL DEFAULT 1,
  `data_ndryshimit`  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`pjesa_id`, `perdoruesi_id`),
  CONSTRAINT `fk_vleresimet_pjeset`     FOREIGN KEY (`pjesa_id`)      REFERENCES `pjeset` (`id`)      ON DELETE CASCADE,
  CONSTRAINT `fk_vleresimet_perdoruesit` FOREIGN KEY (`perdoruesi_id`) REFERENCES `perdoruesit` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `auditi_rezervimeve` (
  `id`                INT(11)   NOT NULL AUTO_INCREMENT,
  `rezervimi_id`      INT(11)   NOT NULL,
  `veprimi`           ENUM('INSERT','UPDATE','DELETE') NOT NULL,
  `statusi_i_vjeter`  VARCHAR(20) DEFAULT NULL,
  `statusi_i_ri`      VARCHAR(20) DEFAULT NULL,
  `sasia_e_vjeter`    TINYINT(3) UNSIGNED DEFAULT NULL,
  `sasia_e_re`        TINYINT(3) UNSIGNED DEFAULT NULL,
  `data_ndryshimit`   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_auditi_rezervimi` (`rezervimi_id`)
  -- Pa çelës të huaj qëllimisht: historiku mbijetojnë fshirjes.
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

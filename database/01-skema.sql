-- 01-skema.sql
-- Krijon databazën dhe tabelat. Ekzekutoni në phpMyAdmin -> SQL (ose Import).
-- Emrat e tabelave dhe kolonave janë në shqip (pa ë/ç në identifikues).

CREATE DATABASE IF NOT EXISTS teatri
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE teatri;

-- Përdoruesit e sistemit (roli: perdorues ose admin)
CREATE TABLE IF NOT EXISTS perdoruesit (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  emri_plote       VARCHAR(100) NOT NULL,
  email            VARCHAR(150) NOT NULL UNIQUE,
  fjalekalimi_hash VARCHAR(255) NOT NULL,
  roli             ENUM('perdorues','admin') NOT NULL DEFAULT 'perdorues',
  aktiv            TINYINT(1) NOT NULL DEFAULT 1,
  data_krijimit    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Pjesët teatrale (titulli, përshkrimi, posteri)
CREATE TABLE IF NOT EXISTS pjeset (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  titulli        VARCHAR(150) NOT NULL UNIQUE,
  pershkrimi     TEXT NOT NULL,
  zhanri         VARCHAR(50) NOT NULL,
  kohezgjatja_min SMALLINT UNSIGNED NOT NULL,
  posteri        VARCHAR(255) NULL,
  data_krijimit  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Shfaqjet e planifikuara të një pjese (data, salla, çmimi, ulëset)
CREATE TABLE IF NOT EXISTS shfaqjet (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  pjesa_id      INT NOT NULL,
  salla         VARCHAR(80) NOT NULL,
  data_ora      DATETIME NOT NULL,
  cmimi         DECIMAL(8,2) NOT NULL,
  totali_ulseve SMALLINT UNSIGNED NOT NULL,
  ulset_e_lira  SMALLINT UNSIGNED NOT NULL,
  INDEX idx_shfaqjet_data (data_ora),
  CONSTRAINT fk_shfaqjet_pjeset FOREIGN KEY (pjesa_id)
    REFERENCES pjeset(id) ON DELETE CASCADE,
  CONSTRAINT ck_ulset CHECK (ulset_e_lira <= totali_ulseve)
) ENGINE=InnoDB;

-- Rezervimet e biletave
CREATE TABLE IF NOT EXISTS rezervimet (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  perdoruesi_id   INT NOT NULL,
  shfaqja_id      INT NOT NULL,
  sasia           TINYINT UNSIGNED NOT NULL,
  totali          DECIMAL(10,2) NOT NULL,
  kodi_biletes    VARCHAR(255) NOT NULL,          -- kodi i enkriptuar (shih includes/crypto.php)
  statusi         ENUM('konfirmuar','anuluar') NOT NULL DEFAULT 'konfirmuar',
  data_rezervimit TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_rezervimet_perdoruesi (perdoruesi_id),
  CONSTRAINT fk_rezervimet_perdoruesit FOREIGN KEY (perdoruesi_id)
    REFERENCES perdoruesit(id) ON DELETE CASCADE,
  CONSTRAINT fk_rezervimet_shfaqjet FOREIGN KEY (shfaqja_id)
    REFERENCES shfaqjet(id) ON DELETE CASCADE,
  CONSTRAINT ck_sasia CHECK (sasia BETWEEN 1 AND 10)
) ENGINE=InnoDB;

-- Historiku automatik i ndryshimeve te rezervimet (plotësohet nga trigger-at)
-- Pa foreign key me qëllim: historiku mbetet edhe pasi rezervimi të fshihet.
CREATE TABLE IF NOT EXISTS auditi_rezervimeve (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  rezervimi_id     INT NOT NULL,
  veprimi          ENUM('INSERT','UPDATE','DELETE') NOT NULL,
  statusi_i_vjeter VARCHAR(20) NULL,
  statusi_i_ri     VARCHAR(20) NULL,
  sasia_e_vjeter   TINYINT UNSIGNED NULL,
  sasia_e_re       TINYINT UNSIGNED NULL,
  data_ndryshimit  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_auditi_rezervimi (rezervimi_id)
) ENGINE=InnoDB;

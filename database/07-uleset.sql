USE teatri;
CREATE TABLE IF NOT EXISTS uleset_rezervuara (
  rezervimi_id INT NOT NULL,
  shfaqja_id INT NOT NULL,
  numri SMALLINT UNSIGNED NOT NULL,
  aktive TINYINT DEFAULT 1 CHECK (aktive IS NULL OR aktive=1),
  PRIMARY KEY(rezervimi_id,numri),
  UNIQUE KEY vend_unik(shfaqja_id,numri,aktive),
  FOREIGN KEY(rezervimi_id) REFERENCES rezervimet(id) ON DELETE CASCADE,
  FOREIGN KEY(shfaqja_id) REFERENCES shfaqjet(id) ON DELETE CASCADE
) ENGINE=InnoDB;

DELIMITER $$
CREATE OR REPLACE TRIGGER liro_uleset AFTER UPDATE ON rezervimet
FOR EACH ROW BEGIN
  IF NEW.statusi='anuluar' AND OLD.statusi='konfirmuar' THEN
    UPDATE uleset_rezervuara SET aktive=NULL WHERE rezervimi_id=NEW.id;
  END IF;
END$$

CREATE OR REPLACE PROCEDURE sp_rezervo_uleset(
  IN  p_perdoruesi_id INT,
  IN  p_shfaqja_id    INT,
  IN  p_vendet        TEXT,
  IN  p_cmimi        DECIMAL(8,2),
  IN  p_kodi          VARCHAR(255),
  OUT p_statusi       VARCHAR(30),
  OUT p_totali        DECIMAL(10,2),
  OUT p_rezervimi_id  INT
)
proc: BEGIN
  DECLARE p_sasia INT;
  DECLARE v_max INT;
  DECLARE v_cmimi DECIMAL(8,2) DEFAULT NULL;
  DECLARE v_ulset INT DEFAULT NULL;
  DECLARE v_data  DATETIME DEFAULT NULL;

  -- Çdo gabim i papritur: kthe transaksionin mbrapsht
  DECLARE EXIT HANDLER FOR SQLEXCEPTION
  BEGIN
    ROLLBACK;
    SET p_statusi = 'gabim';
  END;

  SET p_totali = 0;
  SET p_rezervimi_id = 0;

  SET p_sasia = JSON_LENGTH(p_vendet);
  IF p_sasia IS NULL OR JSON_TYPE(p_vendet) <> 'ARRAY' OR p_sasia < 1 OR p_sasia > 10 THEN
    SET p_statusi = 'sasi_e_pavlefshme';
    LEAVE proc;
  END IF;

  START TRANSACTION;

  -- FOR UPDATE: bllokon rreshtin që dy blerje njëkohësisht të mos shesin të njëjtat ulëse
  SELECT totali_ulseve, cmimi, ulset_e_lira, data_ora INTO v_max, v_cmimi, v_ulset, v_data
  FROM programi_me_oferta WHERE id = p_shfaqja_id FOR UPDATE;

  IF v_cmimi IS NULL THEN
    ROLLBACK;
    SET p_statusi = 'shfaqja_nuk_ekziston';
    LEAVE proc;
  END IF;

  IF v_data <= NOW() THEN
    ROLLBACK;
    SET p_statusi = 'shfaqja_ka_kaluar';
    LEAVE proc;
  END IF;

  IF p_cmimi IS NULL OR p_cmimi <> v_cmimi THEN
    ROLLBACK;
    SET p_statusi = 'cmimi_ndryshoi';
    LEAVE proc;
  END IF;

  IF v_ulset < p_sasia THEN
    ROLLBACK;
    SET p_statusi = 'nuk_ka_ulese';
    LEAVE proc;
  END IF;

  IF (SELECT COUNT(DISTINCT n) FROM JSON_TABLE(p_vendet,'$[*]'
      COLUMNS(n INT PATH '$')) AS seats WHERE n BETWEEN 1 AND v_max) <> p_sasia THEN
    ROLLBACK;
    SET p_statusi = 'ulese_pavlefshme';
    LEAVE proc;
  END IF;

  IF EXISTS (SELECT 1 FROM uleset_rezervuara
      WHERE shfaqja_id=p_shfaqja_id AND aktive=1
      AND numri IN (SELECT n FROM JSON_TABLE(p_vendet,'$[*]' COLUMNS(n INT PATH '$')) AS seats)
      FOR UPDATE) THEN
    ROLLBACK;
    SET p_statusi = 'ulese_zene';
    LEAVE proc;
  END IF;

  SET p_totali = v_cmimi * p_sasia;
  INSERT INTO rezervimet (perdoruesi_id, shfaqja_id, sasia, totali, kodi_biletes)
  VALUES (p_perdoruesi_id, p_shfaqja_id, p_sasia, p_totali, p_kodi);
  SET p_rezervimi_id = LAST_INSERT_ID();
  INSERT INTO uleset_rezervuara(rezervimi_id,shfaqja_id,numri)
  SELECT p_rezervimi_id,p_shfaqja_id,n FROM JSON_TABLE(p_vendet,'$[*]' COLUMNS(n INT PATH '$')) AS seats;

  UPDATE shfaqjet SET ulset_e_lira = ulset_e_lira - p_sasia WHERE id = p_shfaqja_id;
  COMMIT;
  SET p_statusi = 'ok';
END$$
DELIMITER ;


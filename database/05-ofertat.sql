USE teatri;
CREATE TABLE IF NOT EXISTS ofertat (
    shfaqja_id INT PRIMARY KEY,
    zbritja TINYINT UNSIGNED NOT NULL CHECK (zbritja BETWEEN 1 AND 90),
    FOREIGN KEY (shfaqja_id) REFERENCES shfaqjet(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE OR REPLACE VIEW programi_me_oferta AS
SELECT s.id,s.pjesa_id,s.salla,s.data_ora,s.totali_ulseve,s.ulset_e_lira,
       s.cmimi AS cmimi_baze,COALESCE(o.zbritja,0) AS zbritja,
       ROUND(s.cmimi*(100-COALESCE(o.zbritja,0))/100,2) AS cmimi
FROM shfaqjet s LEFT JOIN ofertat o ON o.shfaqja_id=s.id;

DELIMITER $$
CREATE OR REPLACE PROCEDURE sp_rezervo_me_cmim(
  IN  p_perdoruesi_id INT,
  IN  p_shfaqja_id    INT,
  IN  p_sasia         INT,
  IN  p_cmimi        DECIMAL(8,2),
  IN  p_kodi          VARCHAR(255),
  OUT p_statusi       VARCHAR(30),
  OUT p_totali        DECIMAL(10,2),
  OUT p_rezervimi_id  INT
)
proc: BEGIN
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

  IF p_sasia < 1 OR p_sasia > 10 THEN
    SET p_statusi = 'sasi_e_pavlefshme';
    LEAVE proc;
  END IF;

  START TRANSACTION;

  -- FOR UPDATE: bllokon rreshtin që dy blerje njëkohësisht të mos shesin të njëjtat ulëse
  SELECT cmimi, ulset_e_lira, data_ora INTO v_cmimi, v_ulset, v_data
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

  SET p_totali = v_cmimi * p_sasia;

  INSERT INTO rezervimet (perdoruesi_id, shfaqja_id, sasia, totali, kodi_biletes)
  VALUES (p_perdoruesi_id, p_shfaqja_id, p_sasia, p_totali, p_kodi);
  SET p_rezervimi_id = LAST_INSERT_ID();

  UPDATE shfaqjet SET ulset_e_lira = ulset_e_lira - p_sasia WHERE id = p_shfaqja_id;

  COMMIT;
  SET p_statusi = 'ok';
END$$
DELIMITER ;

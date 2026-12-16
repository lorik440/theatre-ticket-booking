-- 02-procedurat.sql
-- Stored procedures (me parametra IN dhe OUT). Ekzekutohet pas 01-skema.sql.
-- Në phpMyAdmin përdorni tabin SQL ose Import; DELIMITER mbështetet.
USE teatri;

DELIMITER $$

-- Lista e shfaqjeve të ardhshme (pa parametra)
DROP PROCEDURE IF EXISTS sp_shfaqjet_e_ardhshme$$
CREATE PROCEDURE sp_shfaqjet_e_ardhshme()
BEGIN
  SELECT s.id, p.id AS pjesa_id, p.titulli, p.zhanri, p.kohezgjatja_min, p.posteri,
         s.salla, s.data_ora, s.cmimi, s.ulset_e_lira
  FROM shfaqjet s
  JOIN pjeset p ON p.id = s.pjesa_id
  WHERE s.data_ora > NOW()
  ORDER BY s.data_ora;
END$$

-- Rezervimet e një përdoruesi (IN: id e përdoruesit)
DROP PROCEDURE IF EXISTS sp_rezervimet_e_perdoruesit$$
CREATE PROCEDURE sp_rezervimet_e_perdoruesit(IN p_perdoruesi_id INT)
BEGIN
  SELECT r.id, p.titulli, s.salla, s.data_ora, r.sasia, r.totali,
         r.kodi_biletes, r.statusi, r.data_rezervimit
  FROM rezervimet r
  JOIN shfaqjet s ON s.id = r.shfaqja_id
  JOIN pjeset p ON p.id = s.pjesa_id
  WHERE r.perdoruesi_id = p_perdoruesi_id
  ORDER BY r.data_rezervimit DESC;
END$$

-- Numri i ulëseve të lira (IN: shfaqja, OUT: ulset)
DROP PROCEDURE IF EXISTS sp_ulset_e_lira$$
CREATE PROCEDURE sp_ulset_e_lira(IN p_shfaqja_id INT, OUT p_ulset INT)
BEGIN
  SELECT ulset_e_lira INTO p_ulset FROM shfaqjet WHERE id = p_shfaqja_id;
  SET p_ulset = IFNULL(p_ulset, 0);
END$$

-- Blerja e biletave brenda një transaksioni.
-- IN : përdoruesi, shfaqja, sasia, kodi i biletës (enkriptuar nga PHP)
-- OUT: statusi ('ok' ose arsyeja e dështimit), totali, id e rezervimit
DROP PROCEDURE IF EXISTS sp_bli_bileta$$
CREATE PROCEDURE sp_bli_bileta(
  IN  p_perdoruesi_id INT,
  IN  p_shfaqja_id    INT,
  IN  p_sasia         INT,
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
  FROM shfaqjet WHERE id = p_shfaqja_id FOR UPDATE;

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

-- Anulimi i rezervimit dhe kthimi i ulëseve.
-- p_perdoruesi_id = 0 përdoret vetëm nga PHP pasi të jetë verifikuar roli admin.
DROP PROCEDURE IF EXISTS sp_anulo_rezervimin$$
CREATE PROCEDURE sp_anulo_rezervimin(
  IN  p_rezervimi_id  INT,
  IN  p_perdoruesi_id INT,
  OUT p_statusi       VARCHAR(30)
)
proc: BEGIN
  DECLARE v_pronari INT DEFAULT NULL;
  DECLARE v_statusi VARCHAR(20) DEFAULT NULL;
  DECLARE v_sasia   INT DEFAULT NULL;
  DECLARE v_shfaqja INT DEFAULT NULL;
  DECLARE v_data    DATETIME DEFAULT NULL;

  DECLARE EXIT HANDLER FOR SQLEXCEPTION
  BEGIN
    ROLLBACK;
    SET p_statusi = 'gabim';
  END;

  START TRANSACTION;

  SELECT r.perdoruesi_id, r.statusi, r.sasia, r.shfaqja_id, s.data_ora
  INTO v_pronari, v_statusi, v_sasia, v_shfaqja, v_data
  FROM rezervimet r JOIN shfaqjet s ON s.id = r.shfaqja_id
  WHERE r.id = p_rezervimi_id FOR UPDATE;

  IF v_pronari IS NULL THEN
    ROLLBACK;
    SET p_statusi = 'rezervimi_nuk_ekziston';
    LEAVE proc;
  END IF;

  IF p_perdoruesi_id <> 0 AND v_pronari <> p_perdoruesi_id THEN
    ROLLBACK;
    SET p_statusi = 'nuk_lejohet';
    LEAVE proc;
  END IF;

  IF v_statusi = 'anuluar' THEN
    ROLLBACK;
    SET p_statusi = 'tashme_anuluar';
    LEAVE proc;
  END IF;

  IF v_data <= NOW() THEN
    ROLLBACK;
    SET p_statusi = 'shfaqja_ka_kaluar';
    LEAVE proc;
  END IF;

  UPDATE rezervimet SET statusi = 'anuluar' WHERE id = p_rezervimi_id;
  UPDATE shfaqjet SET ulset_e_lira = ulset_e_lira + v_sasia WHERE id = v_shfaqja;

  COMMIT;
  SET p_statusi = 'ok';
END$$

DELIMITER ;

USE teatri;

-- Pamja: bashkon shfaqjet me ofertat për të llogaritur çmimin pas zbritjes.
-- Shënim: pamja krijohet PARA ndryshimit të delimiter-it, sepse nuk ka BEGIN...END.
CREATE OR REPLACE VIEW programi_me_oferta AS
SELECT
    s.id,
    s.pjesa_id,
    s.salla,
    s.data_ora,
    s.totali_ulseve,
    s.ulset_e_lira,
    s.cmimi                                                     AS cmimi_baze,
    COALESCE(o.zbritja, 0)                                      AS zbritja,
    ROUND(s.cmimi * (100 - COALESCE(o.zbritja, 0)) / 100, 2)   AS cmimi
FROM shfaqjet s
LEFT JOIN ofertat o ON o.shfaqja_id = s.id;

-- ─────────────────────────────────────────────────────────────────────────────

DELIMITER $$

-- Procedura: rezervo ulëse të zgjedhura (blerja kryesore).
--
-- p_vendet: numrat e ulëseve të ndara me presje, p.sh. "3,7,12"
-- MariaDB 10.4 nuk e mbështet JSON_TABLE, prandaj ulëset kalon si CSV
-- dhe iterohen me SUBSTRING_INDEX brenda një laku WHILE.
--
DROP PROCEDURE IF EXISTS sp_rezervo_uleset$$
CREATE PROCEDURE sp_rezervo_uleset(
    IN  p_perdoruesi_id INT,
    IN  p_shfaqja_id    INT,
    IN  p_vendet        TEXT,           -- ulëset si CSV: "3,7,12"
    IN  p_cmimi         DECIMAL(8,2),
    IN  p_kodi          VARCHAR(255),
    OUT p_statusi       VARCHAR(30),
    OUT p_totali        DECIMAL(10,2),
    OUT p_rezervimi_id  INT
)
proc: BEGIN
    DECLARE v_max      INT;
    DECLARE v_standard INT;
    DECLARE v_ulset    SMALLINT      DEFAULT NULL;
    DECLARE v_data     DATETIME      DEFAULT NULL;
    DECLARE v_cmimi    DECIMAL(8,2)  DEFAULT NULL;
    DECLARE p_sasia    INT           DEFAULT 0;
    DECLARE v_vip      INT           DEFAULT 0;
    DECLARE v_i        INT           DEFAULT 1;
    DECLARE v_seat     SMALLINT;
    DECLARE v_zene     INT           DEFAULT 0;

    -- Çdo gabim i papritur: kthe transaksionin mbrapsht dhe raporto gabim.
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        SET p_statusi = 'gabim';
    END;

    SET p_totali       = 0;
    SET p_rezervimi_id = 0;

    -- Numëro ulëset nga CSV (numri i presjevë + 1, ose 0 nëse string bosh).
    IF p_vendet IS NULL OR p_vendet = '' THEN
        SET p_statusi = 'sasi_e_pavlefshme';
        LEAVE proc;
    END IF;
    SET p_sasia = LENGTH(p_vendet) - LENGTH(REPLACE(p_vendet, ',', '')) + 1;
    IF p_sasia < 1 OR p_sasia > 10 THEN
        SET p_statusi = 'sasi_e_pavlefshme';
        LEAVE proc;
    END IF;

    START TRANSACTION;

    -- Kyç rreshtin e shfaqjes drejtpërdrejt në tabelën bazë.
    -- (FOR UPDATE nuk funksionon mbi pamje në MariaDB.)
    SELECT totali_ulseve, ulset_e_lira, data_ora
    INTO   v_max, v_ulset, v_data
    FROM   shfaqjet
    WHERE  id = p_shfaqja_id
    FOR UPDATE;

    IF v_max IS NULL THEN
        ROLLBACK; SET p_statusi = 'shfaqja_nuk_ekziston'; LEAVE proc;
    END IF;

    IF v_data <= NOW() THEN
        ROLLBACK; SET p_statusi = 'shfaqja_ka_kaluar'; LEAVE proc;
    END IF;

    -- Lexo çmimin e llogaritur nga pamja (pasi kemi kyçur rreshtin bazë).
    SELECT cmimi INTO v_cmimi FROM programi_me_oferta WHERE id = p_shfaqja_id;

    -- Kontrollo që çmimi i dërguar nga PHP përputhet me çmimin aktual.
    IF v_cmimi IS NULL OR p_cmimi <> v_cmimi THEN
        ROLLBACK; SET p_statusi = 'cmimi_ndryshoi'; LEAVE proc;
    END IF;

    IF v_ulset < p_sasia THEN
        ROLLBACK; SET p_statusi = 'nuk_ka_ulese'; LEAVE proc;
    END IF;

    -- Llogarit kufirin VIP: dy rreshtat e fundit (nga dhjetë ulëse secili).
    SET v_standard = GREATEST(0, CEIL(v_max / 10) - 2) * 10;

    -- Itero mbi CSV-në e ulëseve: validizo numrin dhe kontrollo konfliktete.
    SET v_i = 1;
    WHILE v_i <= p_sasia DO
        SET v_seat = CAST(
            TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(p_vendet, ',', v_i), ',', -1))
            AS UNSIGNED
        );

        -- Kontrollo që ulësja është brenda kapacitetit.
        IF v_seat < 1 OR v_seat > v_max THEN
            ROLLBACK; SET p_statusi = 'ulese_pavlefshme'; LEAVE proc;
        END IF;

        -- Kontrollo nëse ulësja është tashmë e zënë.
        SELECT COUNT(*) INTO v_zene
        FROM   uleset_rezervuara
        WHERE  shfaqja_id = p_shfaqja_id
          AND  numri      = v_seat
          AND  aktive     = 1;

        IF v_zene > 0 THEN
            ROLLBACK; SET p_statusi = 'ulese_zene'; LEAVE proc;
        END IF;

        -- Numëro ulëset VIP.
        IF v_seat > v_standard THEN
            SET v_vip = v_vip + 1;
        END IF;

        SET v_i = v_i + 1;
    END WHILE;

    -- Llogarit totalin: standard + VIP (+50%), me ROUND() për saktësi decimale.
    SET p_totali = ROUND(v_cmimi * (p_sasia - v_vip), 2)
                + ROUND(v_cmimi * 1.50, 2) * v_vip;

    -- Fut rezervimin.
    INSERT INTO rezervimet (perdoruesi_id, shfaqja_id, sasia, totali, kodi_biletes)
    VALUES (p_perdoruesi_id, p_shfaqja_id, p_sasia, p_totali, p_kodi);
    SET p_rezervimi_id = LAST_INSERT_ID();

    -- Fut ulëset një e nga një (CSV-ja iterohet sërish).
    SET v_i = 1;
    WHILE v_i <= p_sasia DO
        SET v_seat = CAST(
            TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(p_vendet, ',', v_i), ',', -1))
            AS UNSIGNED
        );
        INSERT INTO uleset_rezervuara (rezervimi_id, shfaqja_id, numri, vip)
        VALUES (p_rezervimi_id, p_shfaqja_id, v_seat, v_seat > v_standard);
        SET v_i = v_i + 1;
    END WHILE;

    -- Zvogëlo numrin e ulëseve të lira.
    UPDATE shfaqjet
    SET    ulset_e_lira = ulset_e_lira - p_sasia
    WHERE  id = p_shfaqja_id;

    COMMIT;
    SET p_statusi = 'ok';
END$$

-- ─────────────────────────────────────────────────────────────────────────────

-- Procedura: anulo rezervimin dhe kthe ulëset.
DROP PROCEDURE IF EXISTS sp_anulo_rezervimin$$
CREATE PROCEDURE sp_anulo_rezervimin(
    IN  p_rezervimi_id  INT,
    IN  p_perdoruesi_id INT,
    OUT p_statusi       VARCHAR(30)
)
proc: BEGIN
    DECLARE v_pronari  INT              DEFAULT NULL;
    DECLARE v_statusi  VARCHAR(20)      DEFAULT NULL;
    DECLARE v_sasia    TINYINT UNSIGNED DEFAULT NULL;
    DECLARE v_shfaqja  INT              DEFAULT NULL;
    DECLARE v_data     DATETIME         DEFAULT NULL;

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        SET p_statusi = 'gabim';
    END;

    START TRANSACTION;

    SELECT r.perdoruesi_id, r.statusi, r.sasia, r.shfaqja_id, s.data_ora
    INTO   v_pronari, v_statusi, v_sasia, v_shfaqja, v_data
    FROM   rezervimet r
    JOIN   shfaqjet   s ON s.id = r.shfaqja_id
    WHERE  r.id = p_rezervimi_id
    FOR UPDATE;

    IF v_pronari IS NULL THEN
        ROLLBACK; SET p_statusi = 'rezervimi_nuk_ekziston'; LEAVE proc;
    END IF;

    -- p_perdoruesi_id = 0 do të thotë admin; kalon kontrollin e pronësisë.
    IF p_perdoruesi_id <> 0 AND v_pronari <> p_perdoruesi_id THEN
        ROLLBACK; SET p_statusi = 'nuk_lejohet'; LEAVE proc;
    END IF;

    IF v_statusi = 'anuluar' THEN
        ROLLBACK; SET p_statusi = 'tashme_anuluar'; LEAVE proc;
    END IF;

    IF v_data <= NOW() THEN
        ROLLBACK; SET p_statusi = 'shfaqja_ka_kaluar'; LEAVE proc;
    END IF;

    UPDATE rezervimet SET statusi = 'anuluar' WHERE id = p_rezervimi_id;
    UPDATE shfaqjet SET ulset_e_lira = ulset_e_lira + v_sasia WHERE id = v_shfaqja;

    COMMIT;
    SET p_statusi = 'ok';
END$$

-- ─────────────────────────────────────────────────────────────────────────────

-- Procedura: rezervimet e një përdoruesi (për faqen "Biletat e mia").
DROP PROCEDURE IF EXISTS sp_rezervimet_e_perdoruesit$$
CREATE PROCEDURE sp_rezervimet_e_perdoruesit(IN p_perdoruesi_id INT)
BEGIN
    SELECT
        r.id,
        p.titulli,
        s.salla,
        s.data_ora,
        r.sasia,
        r.totali,
        r.kodi_biletes,
        r.statusi,
        r.data_rezervimit
    FROM  rezervimet r
    JOIN  shfaqjet   s ON s.id = r.shfaqja_id
    JOIN  pjeset     p ON p.id = s.pjesa_id
    WHERE r.perdoruesi_id = p_perdoruesi_id
    ORDER BY r.data_rezervimit DESC;
END$$

DELIMITER ;

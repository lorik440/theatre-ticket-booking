USE teatri;
DELIMITER $$

-- ── Auditimi i rezervimeve ───────────────────────────────────────────────────
-- Të tre triggerat shkruajnë në auditi_rezervimeve pas çdo ndryshimi.
-- Tabela nuk ka çelës të huaj qëllimisht: historiku mbijetojnë fshirjes.

DROP TRIGGER IF EXISTS trg_rezervimet_ai$$
CREATE TRIGGER trg_rezervimet_ai
AFTER INSERT ON rezervimet
FOR EACH ROW
BEGIN
    INSERT INTO auditi_rezervimeve (rezervimi_id, veprimi, statusi_i_ri, sasia_e_re)
    VALUES (NEW.id, 'INSERT', NEW.statusi, NEW.sasia);
END$$

DROP TRIGGER IF EXISTS trg_rezervimet_au$$
CREATE TRIGGER trg_rezervimet_au
AFTER UPDATE ON rezervimet
FOR EACH ROW
BEGIN
    -- Regjistro ndryshimin në historik.
    INSERT INTO auditi_rezervimeve
        (rezervimi_id, veprimi, statusi_i_vjeter, statusi_i_ri, sasia_e_vjeter, sasia_e_re)
    VALUES
        (NEW.id, 'UPDATE', OLD.statusi, NEW.statusi, OLD.sasia, NEW.sasia);

    -- Liro ulëset kur rezervimi kalon nga 'konfirmuar' në 'anuluar'.
    -- Kjo bëhet brenda të njëjtit trigger që bën auditimin, duke shmangur
    -- çështjet e renditjes mes dy triggerave AFTER UPDATE mbi të njëjtën tabelë.
    IF NEW.statusi = 'anuluar' AND OLD.statusi = 'konfirmuar' THEN
        UPDATE uleset_rezervuara
        SET    aktive = NULL
        WHERE  rezervimi_id = NEW.id;
    END IF;
END$$

DROP TRIGGER IF EXISTS trg_rezervimet_ad$$
CREATE TRIGGER trg_rezervimet_ad
AFTER DELETE ON rezervimet
FOR EACH ROW
BEGIN
    INSERT INTO auditi_rezervimeve (rezervimi_id, veprimi, statusi_i_vjeter, sasia_e_vjeter)
    VALUES (OLD.id, 'DELETE', OLD.statusi, OLD.sasia);
END$$

-- ── Kontrolli i moshës para rezervimit ──────────────────────────────────────
-- Siguri shtesë në nivel DB; PHP e kontrollon gjithashtu para INSERT.

DROP TRIGGER IF EXISTS liro_uleset$$      -- triggeri i vjetër i ndarë, zëvendësohet nga trg_rezervimet_au
DROP TRIGGER IF EXISTS kontrollo_moshen$$

CREATE TRIGGER kontrollo_moshen
BEFORE INSERT ON rezervimet
FOR EACH ROW
trig: BEGIN
    DECLARE lindja    DATE;
    DECLARE dita      DATE;
    DECLARE minimumi  TINYINT UNSIGNED;

    -- Ngarko datën e lindjes, datën e shfaqjes dhe moshën minimale.
    SELECT u.datelindja, DATE(s.data_ora), COALESCE(p.mosha_min, 0)
    INTO   lindja, dita, minimumi
    FROM   shfaqjet     s
    JOIN   pjeset       p ON p.id = s.pjesa_id
    JOIN   perdoruesit  u ON u.id = NEW.perdoruesi_id
    WHERE  s.id = NEW.shfaqja_id;

    -- Nëse shfaqja nuk u gjet, lejo çelësin e huaj të ndërhyjë me mesazhin e vet.
    IF dita IS NULL THEN
        LEAVE trig;
    END IF;

    -- Nëse datëlindja mungon ose mosha nuk plotësohet, refuzo rezervimin.
    IF lindja IS NULL OR TIMESTAMPDIFF(YEAR, lindja, dita) < minimumi THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Mosha nuk lejon rezervimin';
    END IF;
END$$

DELIMITER ;

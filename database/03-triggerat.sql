-- 03-triggerat.sql
-- Trigger-at për INSERT, UPDATE dhe DELETE te rezervimet.
-- Çdo ndryshim regjistrohet automatikisht te auditi_rezervimeve.
USE teatri;

DELIMITER $$

DROP TRIGGER IF EXISTS trg_rezervimet_ai$$
CREATE TRIGGER trg_rezervimet_ai AFTER INSERT ON rezervimet
FOR EACH ROW
BEGIN
  INSERT INTO auditi_rezervimeve (rezervimi_id, veprimi, statusi_i_ri, sasia_e_re)
  VALUES (NEW.id, 'INSERT', NEW.statusi, NEW.sasia);
END$$

DROP TRIGGER IF EXISTS trg_rezervimet_au$$
CREATE TRIGGER trg_rezervimet_au AFTER UPDATE ON rezervimet
FOR EACH ROW
BEGIN
  INSERT INTO auditi_rezervimeve
    (rezervimi_id, veprimi, statusi_i_vjeter, statusi_i_ri, sasia_e_vjeter, sasia_e_re)
  VALUES (NEW.id, 'UPDATE', OLD.statusi, NEW.statusi, OLD.sasia, NEW.sasia);
END$$

DROP TRIGGER IF EXISTS trg_rezervimet_ad$$
CREATE TRIGGER trg_rezervimet_ad AFTER DELETE ON rezervimet
FOR EACH ROW
BEGIN
  INSERT INTO auditi_rezervimeve (rezervimi_id, veprimi, statusi_i_vjeter, sasia_e_vjeter)
  VALUES (OLD.id, 'DELETE', OLD.statusi, OLD.sasia);
END$$

DELIMITER ;

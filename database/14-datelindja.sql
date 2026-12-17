USE teatri;
ALTER TABLE perdoruesit ADD COLUMN IF NOT EXISTS datelindja DATE NULL;

DELIMITER $$
CREATE OR REPLACE TRIGGER kontrollo_moshen BEFORE INSERT ON rezervimet
FOR EACH ROW
BEGIN
    DECLARE lindja DATE;
    DECLARE dita DATE;
    DECLARE minimumi INT;
    SELECT u.datelindja, DATE(s.data_ora), COALESCE(p.mosha_min,0)
    INTO lindja, dita, minimumi
    FROM shfaqjet s JOIN pjeset p ON p.id=s.pjesa_id
    JOIN perdoruesit u ON u.id=NEW.perdoruesi_id
    WHERE s.id=NEW.shfaqja_id;
    IF lindja IS NULL OR lindja > CURDATE() OR TIMESTAMPDIFF(YEAR,lindja,dita)<minimumi THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Mosha nuk lejon rezervimin';
    END IF;
END$$
DELIMITER ;

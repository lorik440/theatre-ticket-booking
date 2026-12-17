USE teatri;
SET NAMES utf8mb4;
INSERT IGNORE INTO pjeset(titulli,zhanri,pershkrimi,kohezgjatja_min) VALUES('Hamleti','Dramë','Tragjedia klasike e Shekspirit për princin e Danimarkës dhe hakmarrjen.',150);
INSERT INTO shfaqjet(pjesa_id,salla,data_ora,cmimi,totali_ulseve,ulset_e_lira)
SELECT id,'Salla e Madhe',TIMESTAMP(CURDATE()+INTERVAL 7 DAY,'19:30:00'),8,60,60 FROM pjeset p
WHERE titulli='Hamleti' AND NOT EXISTS(SELECT 1 FROM shfaqjet WHERE pjesa_id=p.id);
INSERT IGNORE INTO pjeset(titulli,zhanri,pershkrimi,kohezgjatja_min) VALUES('Shkaba','Komedi','Komedi e lehtë me situata të papritura nga jeta e përditshme.',105);
INSERT INTO shfaqjet(pjesa_id,salla,data_ora,cmimi,totali_ulseve,ulset_e_lira)
SELECT id,'Salla e Vogël',TIMESTAMP(CURDATE()+INTERVAL 10 DAY,'19:30:00'),5,40,40 FROM pjeset p
WHERE titulli='Shkaba' AND NOT EXISTS(SELECT 1 FROM shfaqjet WHERE pjesa_id=p.id);
INSERT IGNORE INTO pjeset(titulli,zhanri,pershkrimi,kohezgjatja_min) VALUES('Liqeni i Mjellmave','Balet','Balet klasik në tre akte me muzikën e Çajkovskit.',120);
INSERT INTO shfaqjet(pjesa_id,salla,data_ora,cmimi,totali_ulseve,ulset_e_lira)
SELECT id,'Salla e Madhe',TIMESTAMP(CURDATE()+INTERVAL 21 DAY,'19:30:00'),12,60,60 FROM pjeset p
WHERE titulli='Liqeni i Mjellmave' AND NOT EXISTS(SELECT 1 FROM shfaqjet WHERE pjesa_id=p.id);
INSERT IGNORE INTO pjeset(titulli,zhanri,pershkrimi,kohezgjatja_min) VALUES('Rigoleto','Operë','Opera e Verdit për hakmarrjen dhe dashurinë.',165);
INSERT INTO shfaqjet(pjesa_id,salla,data_ora,cmimi,totali_ulseve,ulset_e_lira)
SELECT id,'Salla e Madhe',TIMESTAMP(CURDATE()+INTERVAL 35 DAY,'19:30:00'),15,60,60 FROM pjeset p
WHERE titulli='Rigoleto' AND NOT EXISTS(SELECT 1 FROM shfaqjet WHERE pjesa_id=p.id);

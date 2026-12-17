USE teatri;
SET NAMES utf8mb4;
INSERT IGNORE INTO pjeset (titulli,zhanri,pershkrimi,kohezgjatja_min) VALUES
('Matilda','Muzikal','Një vajzë me imagjinatë të jashtëzakonshme sfidon padrejtësitë në shkollë.',145),
('Mamma Mia!','Muzikal','Një dasmë në një ishull grek sjell bashkë tri histori të së kaluarës dhe këngët e ABBA-s.',150),
('The Lion King','Muzikal','Simba niset në një udhëtim për të gjetur vendin e tij në mbretëri.',150),
('Wicked','Muzikal','Dy studente në Oz krijojnë një miqësi që ndryshon fatin e tyre.',165),
('Les Misérables','Muzikal','Në Francën e shekullit XIX, Zhan Valzhani përpiqet të ndërtojë një jetë të re.',170),
('Kurthi i miut','Mister','Një stuhi dëbore izolon bujtinën ku secili mysafir fsheh një sekret.',135),
('Dëshmitari i akuzës','Dramë','Një dëshmi e papritur përmbys një gjyq për vrasje në Londër.',140);

INSERT INTO shfaqjet(pjesa_id,salla,data_ora,cmimi,totali_ulseve,ulset_e_lira)
SELECT p.id,d.salla,TIMESTAMP(CURDATE()+INTERVAL d.dita DAY,'19:30:00'),d.cmimi,d.vende,d.vende
FROM pjeset p JOIN (
  SELECT 'Matilda' AS titulli, 4 AS dita, 9 AS cmimi, 'Salla e Madhe' AS salla, 60 AS vende
  UNION ALL
  SELECT 'Mamma Mia!' AS titulli, 6 AS dita, 11 AS cmimi, 'Salla e Madhe' AS salla, 60 AS vende
  UNION ALL
  SELECT 'The Lion King' AS titulli, 9 AS dita, 12 AS cmimi, 'Salla e Madhe' AS salla, 60 AS vende
  UNION ALL
  SELECT 'Wicked' AS titulli, 11 AS dita, 10 AS cmimi, 'Salla e Madhe' AS salla, 60 AS vende
  UNION ALL
  SELECT 'Les Misérables' AS titulli, 13 AS dita, 14 AS cmimi, 'Salla e Madhe' AS salla, 60 AS vende
  UNION ALL
  SELECT 'Kurthi i miut' AS titulli, 15 AS dita, 8 AS cmimi, 'Salla e Vogël' AS salla, 40 AS vende
  UNION ALL
  SELECT 'Dëshmitari i akuzës' AS titulli, 16 AS dita, 9 AS cmimi, 'Salla e Vogël' AS salla, 40 AS vende
) d ON d.titulli=p.titulli
WHERE NOT EXISTS (SELECT 1 FROM shfaqjet WHERE pjesa_id=p.id);

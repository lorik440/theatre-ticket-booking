USE teatri;
SET NAMES utf8mb4;

-- Pjesët demo (idempotente me INSERT IGNORE).
INSERT IGNORE INTO pjeset (titulli, zhanri, pershkrimi, kohezgjatja_min, mosha_min) VALUES
('Hamleti',       'Dramë',   'Pas vdekjes së të atit, Hamleti kthehet në Danimarkë dhe gjen xhaxhain në fron. Kur fantazma e mbretit i kërkon hakmarrje, princi vë në skenë një pjesë teatrale për të zbuluar të vërtetën.',  150, 14),
('Shkaba',        'Komedi',  'Një keqkuptim i vogël përhapet nga njëri fqinj te tjetri. Secili përpiqet ta rregullojë situatën sipas mënyrës së vet, derisa versionet e tyre të ngjarjes përplasen në një takim plot humor.',   105, 10),
('Liqeni i Mjellmave', 'Balet', 'Pranë liqenit, princi Zigfrid takon Odetën, një princeshë që magjia e kthen në mjellmë gjatë ditës. Në ballo, një mashtrim vë në provë premtimin e tij të dashurisë. Baleti shoqërohet nga muzika e Çajkovskit.', 120,  6),
('Rigoleto',      'Operë',   'Në oborrin e Dukës së Mantovës, Rigoleto argëton fisnikët me talljet e tij. Kur vajza e tij, Xhilda, bie në dashuri me Dukën, përpjekja e të atit për ta mbrojtur merr një kthesë tragjike në operën e Verdit.', 165, 14),
('Matilda',       'Muzikal', 'Matilda gjen strehë te librat dhe te mësuesja e saj, zonjusha Hani. Me zgjuarsi dhe një aftësi të pazakontë, ajo mbledh guximin për të sfiduar drejtoreshën që frikëson gjithë shkollën.',              145,  6),
('Mamma Mia!',    'Muzikal', 'Në prag të dasmës, Sofi fton fshehurazi tre burra nga e kaluara e së ëmës. Ajo shpreson të zbulojë cili është babai i saj. Ritmet e ABBA-s shoqërojnë takimet e papritura në ishullin grek.',          150,  8),
('The Lion King', 'Muzikal', 'Pas humbjes së të atit, Simba largohet nga mbretëria dhe krijon miqësi të reja. Një takim me Nalën e shtyn të vendosë nëse është gati të kthehet. Maskat, kukullat skenike dhe këngët sjellin në skenë savanën afrikane.', 150, 6),
('Wicked',        'Muzikal', 'Shumë kohë para mbërritjes së Dorotisë në Oz, Elfaba dhe Glinda ndajnë një dhomë në universitet. Nga rivaliteti lind një miqësi që vihet në provë kur të dyja takojnë Magjistarin.',                   165,  8),
('Les Misérables','Muzikal', 'Pas vitesh në burg, Zhan Valzhani nis një jetë të re dhe merr përsipër të kujdeset për Kozetën. Ndërsa inspektori Zhaver e ndjek, rrugët e tyre kryqëzohen mes barrikadave të Parisit.',               170, 12),
('Kurthi i miut', 'Mister',  'Dëbora izolon një grup të panjohurish në një bujtinë. Një polic mbërrin me lajmin e një vrasjeje dhe nis të marrë në pyetje mysafirët. Në misterin e Agatha Christie-t, edhe një këngë fëmijësh mund të jetë provë.', 135, 12),
('Dëshmitari i akuzës', 'Dramë', 'Leonard Voul akuzohet për vrasjen e një gruaje të pasur që i ka lënë trashëgiminë. Kur e shoqja thirret si dëshmitare e akuzës, çdo hollësi e historisë së tij vihet në dyshim.',              140, 12);

-- Oraret demo — një shfaqje për secilën pjesë, datat relative ndaj sotit (idempotente).
INSERT INTO shfaqjet (pjesa_id, salla, data_ora, cmimi, totali_ulseve, ulset_e_lira)
SELECT p.id, d.salla,
       TIMESTAMP(CURDATE() + INTERVAL d.dita DAY, '19:30:00'),
       d.cmimi, d.vende, d.vende
FROM pjeset p
JOIN (
  SELECT 'Hamleti'              AS titulli,  7 AS dita,  8 AS cmimi, 'Salla e Madhe' AS salla, 60 AS vende
  UNION ALL SELECT 'Shkaba',              10,  5, 'Salla e Vogël', 40
  UNION ALL SELECT 'Liqeni i Mjellmave', 21, 12, 'Salla e Madhe', 60
  UNION ALL SELECT 'Rigoleto',           35, 15, 'Salla e Madhe', 60
  UNION ALL SELECT 'Matilda',             4,  9, 'Salla e Madhe', 60
  UNION ALL SELECT 'Mamma Mia!',          6, 11, 'Salla e Madhe', 60
  UNION ALL SELECT 'The Lion King',       9, 12, 'Salla e Madhe', 60
  UNION ALL SELECT 'Wicked',             11, 10, 'Salla e Madhe', 60
  UNION ALL SELECT 'Les Misérables',     13, 14, 'Salla e Madhe', 60
  UNION ALL SELECT 'Kurthi i miut',      15,  8, 'Salla e Vogël', 40
  UNION ALL SELECT 'Dëshmitari i akuzës',16,  9, 'Salla e Vogël', 40
) d ON d.titulli = p.titulli
WHERE NOT EXISTS (SELECT 1 FROM shfaqjet WHERE pjesa_id = p.id);

-- Ofertat demo — zbritje për tre pjesë (idempotente).
INSERT IGNORE INTO ofertat (shfaqja_id, zbritja)
SELECT MIN(s.id),
       CASE p.titulli WHEN 'Shkaba' THEN 20 WHEN 'Hamleti' THEN 25 ELSE 15 END
FROM shfaqjet s
JOIN pjeset p ON p.id = s.pjesa_id
WHERE p.titulli IN ('Hamleti', 'Shkaba', 'Liqeni i Mjellmave')
  AND s.data_ora > NOW()
GROUP BY p.id, p.titulli;

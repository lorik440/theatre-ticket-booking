-- 04-te-dhenat-demo.sql
-- Të dhëna demo për pjesët dhe shfaqjet. Mund të ekzekutohet disa herë pa dublikime.
-- Datat llogariten nga sot, kështu shfaqjet janë gjithmonë në të ardhmen.
-- Përdoruesit NUK krijohen këtu (pa fjalëkalime në SQL): përdorni tools/create-user.php.
USE teatri;

INSERT IGNORE INTO pjeset (titulli, pershkrimi, zhanri, kohezgjatja_min) VALUES
('Hamleti', 'Tragjedia klasike e Shekspirit për princin e Danimarkës dhe hakmarrjen.', 'Dramë', 150),
('Shkaba', 'Komedi e lehtë me situata të papritura nga jeta e përditshme.', 'Komedi', 105),
('Liqeni i Mjellmave', 'Balet klasik në tre akte me muzikën e Çajkovskit.', 'Balet', 120),
('Rigoleto', 'Opera e Verdit për gjyqtarin, hakmarrjen dhe dashurinë.', 'Operë', 165);

-- Një shfaqje për secilën pjesë, vetëm nëse pjesa nuk ka shfaqje ende
INSERT INTO shfaqjet (pjesa_id, salla, data_ora, cmimi, totali_ulseve, ulset_e_lira)
SELECT p.id, 'Salla e Madhe', DATE_ADD(NOW(), INTERVAL 7 DAY), 8.00, 60, 60
FROM pjeset p
WHERE p.titulli = 'Hamleti'
  AND NOT EXISTS (SELECT 1 FROM shfaqjet s WHERE s.pjesa_id = p.id);

INSERT INTO shfaqjet (pjesa_id, salla, data_ora, cmimi, totali_ulseve, ulset_e_lira)
SELECT p.id, 'Salla e Vogël', DATE_ADD(NOW(), INTERVAL 10 DAY), 5.00, 40, 40
FROM pjeset p
WHERE p.titulli = 'Shkaba'
  AND NOT EXISTS (SELECT 1 FROM shfaqjet s WHERE s.pjesa_id = p.id);

INSERT INTO shfaqjet (pjesa_id, salla, data_ora, cmimi, totali_ulseve, ulset_e_lira)
SELECT p.id, 'Salla e Madhe', DATE_ADD(NOW(), INTERVAL 21 DAY), 12.00, 60, 60
FROM pjeset p
WHERE p.titulli = 'Liqeni i Mjellmave'
  AND NOT EXISTS (SELECT 1 FROM shfaqjet s WHERE s.pjesa_id = p.id);

INSERT INTO shfaqjet (pjesa_id, salla, data_ora, cmimi, totali_ulseve, ulset_e_lira)
SELECT p.id, 'Salla e Madhe', DATE_ADD(NOW(), INTERVAL 35 DAY), 15.00, 60, 60
FROM pjeset p
WHERE p.titulli = 'Rigoleto'
  AND NOT EXISTS (SELECT 1 FROM shfaqjet s WHERE s.pjesa_id = p.id);

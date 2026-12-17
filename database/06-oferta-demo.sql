USE teatri;
INSERT IGNORE INTO ofertat(shfaqja_id,zbritja)
SELECT MIN(s.id),CASE p.titulli WHEN 'Shkaba' THEN 20 WHEN 'Hamleti' THEN 25 ELSE 15 END
FROM shfaqjet s JOIN pjeset p ON p.id=s.pjesa_id
WHERE p.titulli IN ('Hamleti','Shkaba','Liqeni i Mjellmave') AND s.data_ora>NOW()
GROUP BY p.id,p.titulli;

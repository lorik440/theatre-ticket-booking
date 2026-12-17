<?php
// Eksporti shkon në dalje standarde. Skriptet e instalimit mbeten të paprekura.
if(PHP_SAPI!=='cli') exit;
$pdo=require __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';
echo "SET NAMES utf8mb4;\n";
foreach(['perdoruesit','pjeset','shfaqjet','rezervimet','auditi_rezervimeve',
         'ofertat','uleset_rezervuara','vleresimet'] as $table){
    $ddl=sql("SHOW CREATE TABLE $table")->fetchColumn(1);
    echo preg_replace('/ AUTO_INCREMENT=\d+/','',$ddl),";\n";
}
function withoutDefiner($ddl){
    return preg_replace('/DEFINER=\S+ /','',$ddl);
}
echo withoutDefiner(sql('SHOW CREATE VIEW programi_me_oferta')->fetchColumn(1)),";\nDELIMITER $$\n";
foreach(['PROCEDURE'=>'SHOW PROCEDURE STATUS WHERE Db=DATABASE()','TRIGGER'=>'SHOW TRIGGERS'] as $type=>$query){
    foreach(rows($query) as $item){
        $name=$item['Name']??$item['Trigger'];
        if(!preg_match('/^[a-z_0-9]+$/i',$name)) throw new RuntimeException('Identifikues i papritur.');
        echo withoutDefiner(sql("SHOW CREATE $type $name")->fetchColumn(2)),"$$\n";
    }
}
echo "DELIMITER ;\n";

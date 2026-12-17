<?php
// Autori merret vetëm nga sesioni.
if($post){
    requireUser();
    $return="show-details.php?id=$id#reviews";
    if(field('action')==='delete'){
        sql('DELETE FROM vleresimet WHERE pjesa_id=? AND perdoruesi_id=?',[$id,$user['id']]);
        go($return,tr('Vlerësimi u fshi.'));
    }

    $stars=number(field('stars'),5);
    $comment=field('comment');
    if(!$stars || mb_strlen($comment)>1000){
        go($return,tr('Zgjidh 1–5 yje dhe shkruaj deri në 1000 karaktere.'));
    }
    sql('INSERT INTO vleresimet (pjesa_id,perdoruesi_id,yje,komenti)
         VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE yje=VALUES(yje),komenti=VALUES(komenti)',
         [$id,$user['id'],$stars,$comment]);
    go($return,tr('Vlerësimi u ruajt.'));
}

$reviews=rows('SELECT v.*,p.emri_plote FROM vleresimet v
    JOIN perdoruesit p ON p.id=v.perdoruesi_id
    WHERE v.pjesa_id=? AND v.publik=1 ORDER BY v.data_ndryshimit DESC',[$id]);
$mine=$user?sql('SELECT * FROM vleresimet WHERE pjesa_id=? AND perdoruesi_id=?',[$id,$user['id']])->fetch():null;
$count=count($reviews);
$average=$count?number_format(array_sum(array_column($reviews,'yje'))/$count,1):null;

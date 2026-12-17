<?php
function futureDate($value){
    if(!preg_match('/^\d{4}-\d\d-\d\dT\d\d:\d\d$/D',$value)) return null;
    $date=DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$value);
    if(!$date || $date->format('Y-m-d\TH:i')!==$value || $date->getTimestamp()<=time()) return null;
    return $date;
}

// Dy shfaqje mund të takohen në të njëjtën minutë, por nuk mund të mbivendosen.
function hallBusy($hall,$date,$minutes,$except=0){
    $start=$date->format('Y-m-d H:i:s');
    $end=$date->modify("+$minutes minutes")->format('Y-m-d H:i:s');
    return (bool)sql('SELECT 1 FROM shfaqjet s JOIN pjeset p ON p.id=s.pjesa_id
        WHERE s.salla=? AND s.id<>? AND s.data_ora<?
        AND TIMESTAMPADD(MINUTE,p.kohezgjatja_min,s.data_ora)>? LIMIT 1',
        [$hall,$except,$end,$start])->fetchColumn();
}

function durationConflict($playId,$minutes){
    return (bool)sql('SELECT 1 FROM shfaqjet a JOIN shfaqjet b ON a.salla=b.salla
        WHERE a.pjesa_id=? AND a.id<>b.id AND b.data_ora>=a.data_ora
        AND b.data_ora<TIMESTAMPADD(MINUTE,?,a.data_ora) AND b.data_ora>NOW() LIMIT 1',
        [$playId,$minutes])->fetchColumn();
}

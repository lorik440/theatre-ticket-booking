<?php
function field($key,$source=null){
    $v=($source??$_POST)[$key]??'';
    return is_string($v)?trim($v):'';
}
function number($value,$max=2147483647){
    if(!is_string($value) && !is_int($value)) return 0;
    return filter_var($value,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>$max]]) ?: 0;
}
function validPassword($password){
    return is_string($password) && mb_strlen($password)>=8 &&
        strlen($password)<=72 && !str_contains($password,"\0");
}
function validBirth($date){
    return preg_match('/^([1-9][0-9]{3})-([0-9]{2})-([0-9]{2})$/D',$date,$parts)
        && checkdate((int)$parts[2],(int)$parts[3],(int)$parts[1])
        && $date<=date('Y-m-d');
}
function oldEnough($birth,$show){
    if(!$birth || !validBirth($birth)) return false;
    $day=new DateTimeImmutable(substr($show['data_ora'],0,10));
    return (new DateTimeImmutable($birth))->diff($day)->y >= (int)$show['mosha_min'];
}
function emailValid($email){
    return strlen($email)<=150 && filter_var($email,FILTER_VALIDATE_EMAIL);
}
function validText($value,$limit){
    return $value!=='' && mb_strlen($value)<=$limit;
}

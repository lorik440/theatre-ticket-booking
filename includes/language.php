<?php
$lang=($_COOKIE['skena_lang']??'')==='en'?'en':'sq';
if(isset($_GET['lang']) && in_array($_GET['lang'],['sq','en'],true)){
    $lang=$_GET['lang'];
    setcookie('skena_lang',$lang,['expires'=>time()+31536000,'path'=>defined('BASE')?BASE:'/','samesite'=>'Lax','httponly'=>true]);
}
function tr($text){
    global $lang;
    static $translations;
    if($lang!=='en') return $text;
    $translations??=require __DIR__.'/en.php';
    return $translations[$text]??$text;
}
function languageUrl($code){
    return '?'.http_build_query(['lang'=>$code]+$_GET);
}

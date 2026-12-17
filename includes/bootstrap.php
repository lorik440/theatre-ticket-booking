<?php
require_once __DIR__.'/error-handler.php';
date_default_timezone_set('Europe/Berlin');
$levels=basename(dirname($_SERVER['SCRIPT_NAME']))==='admin'?2:1;
define('BASE',rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME'],$levels)),'/').'/');
require_once __DIR__.'/language.php';
require_once __DIR__.'/functions.php';
require_once __DIR__.'/filters.php';
$pdo=require __DIR__.'/../config/database.php';
require_once __DIR__.'/auth.php';
$id=number($_GET['id']??0);
$theme=($_COOKIE['theme']??'')==='light'?'light':'dark';

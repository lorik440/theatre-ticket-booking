<?php
if(PHP_SAPI!=='cli') exit;
require_once __DIR__.'/../includes/filters.php';
if($argc!==4||!validText($argv[1],100)||!emailValid($argv[2])||!in_array($argv[3],['admin','perdorues'],true)) exit("Jep emrin, emailin dhe rolin.\n");
$pdo=require __DIR__.'/../config/database.php';
$password=bin2hex(random_bytes(10));
$pdo->prepare('INSERT INTO perdoruesit(emri_plote,email,fjalekalimi_hash,roli) VALUES(?,?,?,?)')->execute([$argv[1],$argv[2],password_hash($password,PASSWORD_DEFAULT),$argv[3]]);
echo $password,PHP_EOL;

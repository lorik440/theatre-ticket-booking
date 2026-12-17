<?php
require_once __DIR__.'/includes/bootstrap.php';
if(!$post) stopPage(403);
$_SESSION=[];
setcookie(session_name(),'',time()-3600,BASE);
session_destroy();
header('Location: '.BASE,true,303);

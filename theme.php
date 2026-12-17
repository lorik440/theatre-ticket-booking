<?php
require_once __DIR__.'/includes/bootstrap.php';
if(!$post) stopPage(403);
setcookie('theme',$theme==='light'?'dark':'light',time()+2592000,BASE);
go('index.php');

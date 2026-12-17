<?php
session_name('skena');
session_set_cookie_params(['path'=>BASE,'httponly'=>true,'samesite'=>'Lax','secure'=>isset($_SERVER['HTTPS'])]);
session_start();
if(time()-($_SESSION['active']??time())>1800){
    $_SESSION=[];
    session_regenerate_id(true);
}
$_SESSION['active']=time();
$_SESSION['token']??=bin2hex(random_bytes(32));
function token(){
    echo '<input type="hidden" name="token" value="'.e($_SESSION['token']).'">';
}
$post=$_SERVER['REQUEST_METHOD']==='POST';
if($post && !hash_equals($_SESSION['token'],field('token'))) stopPage(403);
$user=isset($_SESSION['user_id']) ? sql('SELECT id,emri_plote,roli,datelindja FROM perdoruesit WHERE id=? AND aktiv=1',[$_SESSION['user_id']])->fetch():null;
if(isset($_SESSION['user_id']) && !$user){
    unset($_SESSION['user_id'],$_SESSION['role'],$_SESSION['orders']);
    session_regenerate_id(true);
}
$admin=($user['roli']??'')==='admin';
function requireUser(){
    global $user;
    if(!$user) go('login.php',tr('Hyr në llogari për të vazhduar.'));
}
function requireAdmin(){
    global $admin;
    requireUser();
    if(!$admin) stopPage(403);
}

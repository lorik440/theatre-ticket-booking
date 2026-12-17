<?php
require_once __DIR__.'/includes/bootstrap.php';
$title=tr('Hyr');
if($post){
    $login=field('login') ?: field('email');
    $password=$_POST['password']??null;
    $account=sql('SELECT * FROM perdoruesit WHERE aktiv=1 AND (email=? OR emri_perdoruesit=?)',[$login,$login])->fetch();
    if($account && is_string($password) && password_verify($password,$account['fjalekalimi_hash'])){
        $next=number($_SESSION['next']??0);
        session_regenerate_id(true);
        $_SESSION=['user_id'=>$account['id'],'role'=>$account['roli']];
        $review=number($_GET['review']??0);
        if($review) go("show-details.php?id=$review#reviews");
        go($next?'buy-ticket.php?id='.$next:($account['roli']==='admin'?'admin/dashboard.php':'index.php'));
    }
    $error=tr('Kontrollo emrin e përdoruesit, emailin ose fjalëkalimin.');
}
require __DIR__.'/includes/account-form.php';

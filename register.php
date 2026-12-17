<?php
require_once __DIR__.'/includes/bootstrap.php';
$title=tr('Regjistrohu');
$register=true;
if($post){
    $name=field('name');
    $username=field('username');
    $email=field('email');
    $password=$_POST['password']??'';
    $birth=field('birth');
    if(!validBirth($birth)){
        $error=tr('Shkruaj një datë lindjeje të vlefshme deri sot.');
    }elseif(!preg_match('/^[a-zA-Z0-9._-]{3,32}$/D',$username)){
        $error=tr('Emri i përdoruesit duhet të ketë 3–32 shkronja latine, numra ose shenjat . _ -');
    }elseif(!validText($name,100)||!emailValid($email)||!validPassword($password)){
        $error=tr('Kontrollo emrin, emailin dhe fjalëkalimin (8–72 bajte).');
    }else{
        try{
            sql("INSERT INTO perdoruesit(emri_plote,emri_perdoruesit,email,datelindja,fjalekalimi_hash,roli) VALUES(?,?,?,?,?,'perdorues')",[$name,$username,$email,$birth,password_hash($password,PASSWORD_DEFAULT)]);
            go('login.php',tr('Llogaria u krijua. Tani mund të hysh.'));
        }catch(PDOException $ex){
            if($ex->getCode()!=='23000') throw $ex;
            $error=tr('Ky email ose emër përdoruesi është në përdorim.');
        }
    }
}
require __DIR__.'/includes/account-form.php';

<?php
require_once __DIR__.'/includes/bootstrap.php';
requireUser();
$return=$id?'buy-ticket.php?id='.$id:'profile.php';
if($user['datelindja']) go($return);
if($post){
    $birth=field('birth');
    if(validBirth($birth)){
        sql('UPDATE perdoruesit SET datelindja=? WHERE id=? AND datelindja IS NULL',[$birth,$user['id']]);
        go($return);
    }
    $error=tr('Shkruaj një datë lindjeje të vlefshme deri sot.');
}
$title=tr('Data e lindjes');
require __DIR__.'/includes/header.php'; ?>
<form class="panel" method="post">
<?php token() ?>
<h2><?=tr('Plotëso datëlindjen')?></h2>
<p><?=tr('Datëlindja përdoret për të kontrolluar moshën në ditën e shfaqjes. Kontrolloje para ruajtjes, sepse plotësohet vetëm një herë.')?></p>
<?php require __DIR__.'/includes/birth-field.php'; ?>
<button><?=tr('Ruaj dhe vazhdo')?></button>
</form>
<?php require __DIR__.'/includes/footer.php'; ?>

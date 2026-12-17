<?php
require_once __DIR__.'/includes/bootstrap.php';
$play=sql('SELECT * FROM pjeset WHERE id=?',[$id])->fetch();
if(!$play) stopPage(404);
require __DIR__.'/includes/reviews.php';
$title=tr($play['titulli']);
$last=sql('SELECT id,titulli FROM pjeset WHERE id=? AND id<>?',[number($_COOKIE['last']??0),$id])->fetch();
setcookie('last',(string)$id,time()+2592000,BASE);
$times=rows('SELECT * FROM programi_me_oferta WHERE pjesa_id=? AND data_ora>NOW() ORDER BY data_ora',[$id]);
require __DIR__.'/includes/header.php';
?>
<section class="detail"><img src="<?=e(poster($play))?>" alt=""><div>
<small><?=e(tr($play['zhanri']))?> · <?=$play['kohezgjatja_min']?> min</small>
<h1><?=e($title)?></h1>
<a href="#reviews"><?=$count?"★ $average / 5 · $count ".($count===1?tr('vlerësim'):tr('vlerësime')):tr('Vlerëso këtë pjesë')?></a><p><?=e(tr($play['pershkrimi']))?></p>
<?php if($title==='Shkaba'&&!$play['posteri']): ?><p><?=tr('Foto ilustruese nga “The Play That Goes Wrong”.')?></p><?php endif ?>
<b><?=tr('Mosha e lejuar ·')?> <?=e(ageLabel($play['mosha_min']))?></b>
<h2><?=tr('Zgjidh orarin')?></h2>
<?php if(!$times) echo tr('Nuk ka orare të ardhshme.');
foreach($times as $show): ?>
<article id="show-<?=$show['id']?>"><strong><?=schedule($show['data_ora'],$play['kohezgjatja_min'])?></strong>
<p><?=e(tr($show['salla']))?> · <?=$show['ulset_e_lira']?> <?=tr('vende të lira')?></p>
<?php if($user && $user['datelindja'] && !oldEnough($user['datelindja'],$show+$play)): ?>
<p><?=tr('Rezervimi nuk lejohet. Në datën e shfaqjes duhet të kesh mbushur')?> <?=$play['mosha_min']?> <?=tr('vjeç.')?></p>
<?php elseif($show['ulset_e_lira']): ?><a class="btn" href="buy-ticket.php?id=<?=$show['id']?>"><?=tr('Bli bileta ·')?> <?=priceLabel($show)?></a><?php else: ?><?=tr('Shitur')?><?php endif ?></article>
<?php endforeach ?></div></section>
<?php require __DIR__.'/includes/review-section.php'; ?>
<?php if($last): ?><a href="?id=<?=$last['id']?>"><?=tr('Shikuar së fundmi ·')?> <?=e(tr($last['titulli']))?></a><?php endif ?>
<?php require __DIR__.'/includes/footer.php'; ?>

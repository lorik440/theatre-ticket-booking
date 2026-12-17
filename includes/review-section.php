<section id="reviews">
<h2><?=tr('Vlerësimet e publikut')?></h2>
<?php if($count): ?>
<b>★ <?=$average?> / 5</b> · <?=$count?> <?=$count===1?tr('vlerësim'):tr('vlerësime')?>
<?php else: ?><p><?=tr('Ende nuk ka vlerësime. Jep mendimin e parë për këtë pjesë.')?></p><?php endif ?>
<?php if(!$user): ?>
<a class="btn" href="login.php?review=<?=$id?>"><?=tr('Hyr për të vlerësuar')?></a>
<?php else: ?>
<form class="review-form" method="post" action="show-details.php?id=<?=$id?>#reviews">
<?php token() ?>
<fieldset><legend><?=$mine?tr('Ndrysho vlerësimin tënd'):tr('Si të është dukur shfaqja?')?></legend>
<div class="stars">
<?php for($n=1;$n<=5;$n++): ?>
<label><input type="radio" name="stars" value="<?=$n?>" aria-label="<?=$n?> <?=$n===1?tr('yll'):tr('yje')?>" required <?=($mine['yje']??0)==$n?'checked':''?>><span aria-hidden="true">★</span></label>
<?php endfor ?>
</div></fieldset>
<label><?=tr('Koment (opsional)')?><textarea name="comment" maxlength="1000" rows="3" placeholder="<?=tr('Çfarë të mbeti në mendje?')?>"><?=e($mine['komenti']??'')?></textarea></label>
<p><?=$mine&&!$mine['publik']?tr('Ky vlerësim është fshehur nga administratori. Ndryshimet mbeten private.'):tr('Vlerësimi shfaqet publikisht me emrin tënd.')?></p>
<button><?=$mine?tr('Ruaj ndryshimet'):tr('Publiko vlerësimin')?></button>
<?php if($mine): ?><details><summary><?=tr('Fshi vlerësimin tim')?></summary>
<button formnovalidate name="action" value="delete"><?=tr('Konfirmo fshirjen')?></button></details><?php endif ?>
</form>
<?php endif ?>
<?php foreach($reviews as $review): ?>
<article><strong><?=e($review['emri_plote'])?></strong> · <?=when($review['data_ndryshimit'])?>
<div><b aria-label="<?=$review['yje']?> <?=tr('nga 5')?>"><?=str_repeat('★',$review['yje']).str_repeat('☆',5-$review['yje'])?></b></div>
<?php if($review['komenti']!==''): ?><p><?=nl2br(e($review['komenti']))?></p><?php endif ?>
</article>
<?php endforeach ?>
</section>

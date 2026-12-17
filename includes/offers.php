<section id="ofertat">
<div class="line"><h2><?=tr('Ofertat aktuale')?></h2><small><?=tr('Zbritje për orare të zgjedhura')?></small></div>
<div class="deals">
<?php $count=0; foreach($shows as $deal):
if(!$deal['zbritja']||!$deal['ulset_e_lira']) continue;
$count++; ?>
<a class="deal" href="show-details.php?id=<?=$deal['pjesa_id']?>#show-<?=$deal['id']?>">
<img src="<?=e(poster($deal))?>" alt="">
<div><small>−<?=$deal['zbritja']?>% &nbsp; · &nbsp; <?=e(tr($deal['zhanri']))?> · <?=e(ageLabel($deal['mosha_min']))?></small>
<h3><?=e(tr($deal['titulli']))?></h3>
<p><?=schedule($deal['data_ora'],$deal['kohezgjatja_min'])?></p>
<b><?=priceLabel($deal)?> &nbsp; →</b></div></a>
<?php endforeach; if(!$count): ?><p><?=tr('Aktualisht nuk ka oferta.')?> <a href="shows.php"><?=tr('Shiko programin')?></a></p><?php endif ?>
</div></section>

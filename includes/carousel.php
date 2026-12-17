<?php
$slides=[];
foreach($shows as $show){
    if($show['ulset_e_lira']) $slides[$show['zhanri']]??=$show;
}
if(count($slides)<3) $slides=$shows;
// Publikimi më i ri me foto hap ballinën.
$latest=null;
foreach($shows as $candidate){
    if($candidate['posteri'] && $candidate['ulset_e_lira'] && $candidate['pjesa_id']>($latest['pjesa_id']??0)){
        $latest=$candidate;
    }
}
if($latest){
    $slides=array_filter($slides,fn($item)=>$item['pjesa_id']!=$latest['pjesa_id']);
    array_unshift($slides,$latest);
}
$slides=array_slice(array_values($slides),0,6);
?>
<?php if($slides): ?>
<section class="carousel" aria-label="<?=tr('Shfaqje të përzgjedhura')?>">
<?php foreach($slides as $i=>$featured): ?>
<section class="hero" <?=$i?'hidden':''?>>
<img src="<?=e(poster($featured))?>" alt="">
<div><small><?=tr('SKENA PREZANTON ·')?> <?=e(tr($featured['zhanri']))?> · <?=e(ageLabel($featured['mosha_min']))?></small>
<h1><?=e(tr($featured['titulli']))?></h1>
<p><?=e(mb_strimwidth(tr($featured['pershkrimi']),0,165,'…'))?></p>
<p><?=schedule($featured['data_ora'],$featured['kohezgjatja_min'])?> · <?=e(tr($featured['salla']))?></p>
<a class="btn" href="show-details.php?id=<?=$featured['pjesa_id']?>"><?=tr('Shiko oraret →')?></a>
<b><?=priceLabel($featured)?></b></div></section>
<?php endforeach ?>
<?php if(count($slides)>1): ?>
<div class="controls" data-pause="<?=tr('Pauzë')?>" data-resume="<?=tr('Vazhdo')?>" hidden>
<button aria-label="<?=tr('Shfaqja paraprake')?>">←</button>
<span>1 / <?=count($slides)?></span>
<button aria-label="<?=tr('Shfaqja tjetër')?>">→</button>
<button><?=tr('Pauzë')?></button>
</div><?php endif ?>
</section><?php else: ?><h1><?=tr('Mirë se erdhe në Skena')?></h1><?php endif ?>

<?php
require_once __DIR__.'/includes/bootstrap.php';
$shows=upcoming();
require __DIR__.'/includes/header.php';
require __DIR__.'/includes/carousel.php'; require __DIR__.'/includes/search.php';
require __DIR__.'/includes/offers.php';
require __DIR__.'/includes/genres.php'; ?>
<?php
$categories=[];
foreach($shows as $show) $categories[$show['zhanri']][]=$show;
foreach($categories as $category=>$shows): ?>
<section><div class="line"><h2><?=e(tr($category))?></h2>
<a href="shows.php?genre=<?=rawurlencode($category)?>"><?=tr('Shiko të gjitha (')?><?=count($shows)?>) →</a></div>
<?php require __DIR__.'/includes/cards.php'; ?></section>
<?php endforeach ?>
<section class="intro"><small><?=tr('Pas perdes')?></small><h2><?=tr('Si funksionon Skena?')?></h2>
<p><?=tr('Zgjidh pjesën, kontrollo vendet e lira dhe konfirmo rezervimin. Kodi i biletës të pret në llogarinë tënde.')?></p>
<a href="about.php"><?=tr('Më shumë për ne →')?></a></section>
<?php require __DIR__.'/includes/faq.php'; require __DIR__.'/includes/footer.php'; ?>

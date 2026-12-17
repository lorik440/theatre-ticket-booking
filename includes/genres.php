<section class="genres"><h2><?=tr('Çfarë dëshiron të shohësh?')?></h2>
<?php foreach(array_unique(array_column($shows,'zhanri')) as $genreName): ?>
<a class="chip" href="shows.php?genre=<?=rawurlencode($genreName)?>"><?=e(tr($genreName))?> ↗</a>
<?php endforeach ?></section>

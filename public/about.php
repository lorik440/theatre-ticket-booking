<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$title = tr('Rreth nesh');
require __DIR__ . '/../includes/header.php';
?>

<section class="intro">
    <small><?= tr('Rreth nesh') ?></small>
    <h1><?= tr('Teatri më pranë teje') ?></h1>
    <p><?= e(tr(trim(file_get_contents(__DIR__ . '/../data/about.txt')))) ?></p>
    <a class="btn" href="shows.php"><?= tr('Shfleto programin →') ?></a>
</section>

<h2><?= tr('Nga programi te bileta') ?></h2>
<div class="deals">
    <article>
        <small><?= tr('01 / Zbulo') ?></small>
        <h3><?= tr('Gjej një pjesë') ?></h3>
        <p><?= tr('Nga dramat e Shekspirit te baleti klasik, kërko sipas titullit, zhanrit ose datës. Kontrollo kohëzgjatjen për të planifikuar mbrëmjen.') ?></p>
    </article>
    <article>
        <small><?= tr('02 / Planifiko') ?></small>
        <h3><?= tr('Zgjidh orarin') ?></h3>
        <p><?= tr('Shiko sallën, vendet e lira dhe çmimin për person. Kur ka ofertë, sheh edhe çmimin e mëparshëm.') ?></p>
    </article>
    <article>
        <small><?= tr('03 / Rezervo') ?></small>
        <h3><?= tr('Mbaje biletën me vete') ?></h3>
        <p><?= tr('Pas konfirmimit, kodi ruhet në llogari. Mund ta hapësh nga telefoni ose kompjuteri dhe të kontrollosh statusin e rezervimit.') ?></p>
    </article>
</div>

<h2><?= tr('Kush qëndron pas Skenës?') ?></h2>
<p><?= tr('Skena është projekt i Lorik Bajramit dhe Olant Ibrahimit për lëndën Dizajnimi i Avancuar i Ueb-it. Me këtë platformë demonstrojmë si një teatër mund të publikojë programin, të menaxhojë kapacitetin e sallave dhe t\'i ndjekë rezervimet. Shfaqjet dhe ofertat shërbejnë për demonstrim. Nuk kryhen pagesa bankare.') ?></p>

<section class="faq">
    <small><?= tr('Para se të vish') ?></small>
    <h2><?= tr('Pyetje të shpeshta') ?></h2>
    <details>
        <summary><?= tr('Ku e gjej biletën pas rezervimit?') ?></summary>
        <p><?= tr('Hyr te "Biletat e mia". Aty gjen kodin, sallën, orarin, sasinë dhe totalin për çdo rezervim.') ?></p>
    </details>
    <details>
        <summary><?= tr('Si përfitoj nga ofertat?') ?></summary>
        <p><?= tr('Zbritja zbatohet automatikisht për orarin e shënuar. Çmimi i ri vlen për çdo biletë, pa kod promocional.') ?></p>
    </details>
    <details>
        <summary><?= tr('A mund ta anuloj rezervimin?') ?></summary>
        <p><?= tr('Po, para fillimit të shfaqjes. Te "Biletat e mia" zgjidh rezervimin dhe konfirmo anulimin. Vendet bëhen sërish të lira.') ?></p>
    </details>
    <details>
        <summary><?= tr('A mund të zgjedh ulësen?') ?></summary>
        <p><?= tr('Zgjidh ulëset e lira në hartë. Sasia dhe totali ndryshojnë me çdo zgjedhje. Mund të rezervosh deri në 10 bileta njëherësh.') ?></p>
    </details>
</section>

<h2><?= tr('Ke një pyetje?') ?></h2>
<a class="btn" href="contact.php"><?= tr('Na shkruaj →') ?></a>

<p>
    <?= tr('Fotot ilustruese vijnë nga London Theatre Direct.') ?>
    <a href="https://www.londontheatredirect.com/news/james-norton-to-play-hamlet-in-thomas-ostermeiers-new-west-end-production">Hamlet</a> ·
    <a href="https://www.londontheatredirect.com/dance/swan-lake-london-tickets">Swan Lake</a> ·
    <a href="https://www.londontheatredirect.com/opera/rigoletto-tickets">Rigoletto</a> ·
    <a href="https://www.londontheatredirect.com/play/the-play-that-goes-wrong-tickets"><?= tr('The Play That Goes Wrong (për Shkaba)') ?></a> ·
    <a href="https://www.londontheatredirect.com/musical/matilda-the-musical-tickets">Matilda</a> ·
    <a href="https://www.londontheatredirect.com/musical/mamma-mia-tickets">Mamma Mia!</a> ·
    <a href="https://www.londontheatredirect.com/musical/the-lion-king-tickets">The Lion King</a> ·
    <a href="https://www.londontheatredirect.com/musical/wicked-tickets">Wicked</a> ·
    <a href="https://www.londontheatredirect.com/musical/les-miserables-tickets">Les Misérables</a> ·
    <a href="https://www.londontheatredirect.com/play/the-mousetrap-tickets"><?= tr('Kurthi i miut') ?></a> ·
    <a href="https://www.londontheatredirect.com/play/witness-for-the-prosecution-tickets"><?= tr('Dëshmitari i akuzës') ?></a>
    <?= tr('. Skena nuk përfaqëson produksionet londineze.') ?>
</p>

<?php require __DIR__ . '/../includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$shows = upcoming();

require __DIR__ . '/../includes/header.php';

// ── Karusel ─────────────────────────────────────────────────────────────────
// Zgjidh deri në 6 shfaqje: një nga çdo zhanër, shfaqja me poster vjen e para.

$slides = [];
foreach ($shows as $show) {
    if ($show['ulset_e_lira']) {
        $slides[$show['zhanri']] ??= $show;
    }
}

// Nëse ka pak zhanre, plotëso me shfaqjet e tjera.
if (count($slides) < 3) {
    $slides = $shows;
}

// Shfaqja me posterin më të ri vjen gjithmonë e para.
$latest = null;
foreach ($shows as $candidate) {
    if ($candidate['posteri'] && $candidate['ulset_e_lira']
            && $candidate['pjesa_id'] > ($latest['pjesa_id'] ?? 0)) {
        $latest = $candidate;
    }
}
if ($latest) {
    $slides = array_filter($slides, fn($item) => $item['pjesa_id'] != $latest['pjesa_id']);
    array_unshift($slides, $latest);
}

$slides = array_slice(array_values($slides), 0, 6);
?>

<?php if ($slides): ?>
<section class="carousel" aria-label="<?= tr('Shfaqje të përzgjedhura') ?>">

    <?php foreach ($slides as $i => $featured): ?>
    <section class="hero" <?= $i ? 'hidden' : '' ?>>
        <img src="<?= e(poster($featured)) ?>" alt="">
        <div>
            <small>
                <?= tr('SKENA PREZANTON ·') ?>
                <?= e(tr($featured['zhanri'])) ?> ·
                <?= e(ageLabel($featured['mosha_min'])) ?>
            </small>
            <h1><?= e(tr($featured['titulli'])) ?></h1>
            <p><?= e(mb_strimwidth(tr($featured['pershkrimi']), 0, 165, '…')) ?></p>
            <p>
                <?= schedule($featured['data_ora'], $featured['kohezgjatja_min']) ?> ·
                <?= e(tr($featured['salla'])) ?>
            </p>
            <a class="btn" href="show-details.php?id=<?= $featured['pjesa_id'] ?>">
                <?= tr('Shiko oraret →') ?>
            </a>
            <b><?= priceLabel($featured) ?></b>
        </div>
    </section>
    <?php endforeach ?>

    <?php if (count($slides) > 1): ?>
    <div class="controls"
         data-pause="<?= tr('Pauzë') ?>"
         data-resume="<?= tr('Vazhdo') ?>"
         hidden>
        <button aria-label="<?= tr('Shfaqja paraprake') ?>">←</button>
        <span>1 / <?= count($slides) ?></span>
        <button aria-label="<?= tr('Shfaqja tjetër') ?>">→</button>
        <button><?= tr('Pauzë') ?></button>
    </div>
    <?php endif ?>

</section>
<?php else: ?>
<h1><?= tr('Mirë se erdhe në Skena') ?></h1>
<?php endif ?>

<?php require __DIR__ . '/../includes/search.php'; ?>

<!-- ── Ofertat aktuale ───────────────────────────────────────────────────── -->
<section id="ofertat">
    <div class="line">
        <h2><?= tr('Ofertat aktuale') ?></h2>
        <small><?= tr('Zbritje për orare të zgjedhura') ?></small>
    </div>
    <div class="deals">
    <?php
    $dealCount = 0;
    foreach ($shows as $deal):
        if (!$deal['zbritja'] || !$deal['ulset_e_lira']) continue;
        $dealCount++;
    ?>
        <a class="deal" href="show-details.php?id=<?= $deal['pjesa_id'] ?>#show-<?= $deal['id'] ?>">
            <img src="<?= e(poster($deal)) ?>" alt="">
            <div>
                <small>
                    −<?= $deal['zbritja'] ?>% &nbsp; · &nbsp;
                    <?= e(tr($deal['zhanri'])) ?> · <?= e(ageLabel($deal['mosha_min'])) ?>
                </small>
                <h3><?= e(tr($deal['titulli'])) ?></h3>
                <p><?= schedule($deal['data_ora'], $deal['kohezgjatja_min']) ?></p>
                <b><?= priceLabel($deal) ?> &nbsp; →</b>
            </div>
        </a>
    <?php endforeach ?>
    <?php if (!$dealCount): ?>
        <p>
            <?= tr('Aktualisht nuk ka oferta.') ?>
            <a href="shows.php"><?= tr('Shiko programin') ?></a>
        </p>
    <?php endif ?>
    </div>
</section>

<!-- ── Zhanret ───────────────────────────────────────────────────────────── -->
<section class="genres">
    <h2><?= tr('Çfarë dëshiron të shohësh?') ?></h2>
    <?php foreach (array_unique(array_column($shows, 'zhanri')) as $genreName): ?>
    <a class="chip" href="shows.php?genre=<?= rawurlencode($genreName) ?>">
        <?= e(tr($genreName)) ?> ↗
    </a>
    <?php endforeach ?>
</section>

<!-- ── Shfaqjet e grupuara sipas zhanrit ────────────────────────────────── -->
<?php
$categories = [];
foreach ($shows as $show) {
    $categories[$show['zhanri']][] = $show;
}
?>

<?php foreach ($categories as $category => $shows): ?>
<section>
    <div class="line">
        <h2><?= e(tr($category)) ?></h2>
        <a href="shows.php?genre=<?= rawurlencode($category) ?>">
            <?= tr('Shiko të gjitha (') ?><?= count($shows) ?>) →
        </a>
    </div>
    <?php require __DIR__ . '/../includes/cards.php'; ?>
</section>
<?php endforeach ?>

<!-- ── Si funksionon ─────────────────────────────────────────────────────── -->
<section class="intro">
    <small><?= tr('Pas perdes') ?></small>
    <h2><?= tr('Si funksionon Skena?') ?></h2>
    <p><?= tr('Zgjidh pjesën, kontrollo vendet e lira dhe konfirmo rezervimin. Kodi i biletës të pret në llogarinë tënde.') ?></p>
    <a href="about.php"><?= tr('Më shumë për ne →') ?></a>
</section>

<!-- ── Pyetje të shpeshta ────────────────────────────────────────────────── -->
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

<?php require __DIR__ . '/../includes/footer.php'; ?>
